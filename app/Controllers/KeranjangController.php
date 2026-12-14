<?php

namespace App\Controllers;

use App\Models\ProdukModel;

class KeranjangController extends BaseController
{
    protected ProdukModel $produkModel;

    public function __construct()
    {
        helper(['url']);
        $this->produkModel = new ProdukModel();
    }

    /**
     * Menyusun payload keranjang dari session agar konsisten untuk Alpine.js dan halaman checkout.
     */
    private function buildCartResponse(string $message = '', bool $success = true): array
    {
        $cart     = session()->get('cart') ?? [];
        $items    = array_values($cart);
        $totalQty = 0;
        $subtotal = 0;

        foreach ($items as $item) {
            $totalQty += (int) $item['qty'];
            $subtotal += (int) $item['harga'] * (int) $item['qty'];
        }

        return [
            'success'   => $success,
            'message'   => $message,
            'items'     => $items,
            'total_qty' => $totalQty,
            'subtotal'  => $subtotal,
            'csrf_name' => csrf_token(),
            'csrf_hash' => csrf_hash(),
        ];
    }

    /**
     * Mengambil data keranjang saat ini dalam format JSON.
     */
    public function data()
    {
        return $this->response->setJSON($this->buildCartResponse());
    }

    /**
     * Menambahkan produk ke keranjang session.
     */
    public function tambah()
    {
        $produkId = (int) ($this->request->getPost('produk_id') ?? 0);
        $qty      = max(1, (int) ($this->request->getPost('qty') ?? 1));

        $produk = $this->produkModel->find($produkId);
        if (!$produk) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(404)->setJSON($this->buildCartResponse('Produk tidak ditemukan.', false));
            }
            return redirect()->back()->with('gagal', ['Produk tidak ditemukan.']);
        }

        $stok = (int) $produk['stok'];
        if ($stok <= 0) {
            if ($this->request->isAJAX()) {
                return $this->response->setStatusCode(422)->setJSON($this->buildCartResponse('Stok produk sedang habis.', false));
            }
            return redirect()->back()->with('gagal', ['Stok produk sedang habis.']);
        }

        $cart       = session()->get('cart') ?? [];
        $qtySaatIni = isset($cart[$produkId]) ? (int) $cart[$produkId]['qty'] : 0;
        $qtyBaru    = min($stok, $qtySaatIni + $qty);

        $cart[$produkId] = [
            'id'       => (int) $produk['id'],
            'kdproduk' => $produk['kdproduk'],
            'nmproduk' => $produk['nmproduk'],
            'kategori' => $produk['kategori'],
            'harga'    => (int) $produk['harga'],
            'stok'     => $stok,
            'satuan'   => $produk['satuan'],
            'gambar'   => $produk['gambar'] ?: 'noimage.jpg',
            'qty'      => $qtyBaru,
        ];

        session()->set('cart', $cart);

        $msg = $qtySaatIni + $qty > $stok
            ? "Produk ditambahkan (maksimal sesuai sisa stok: {$stok} {$produk['satuan']})."
            : "{$produk['nmproduk']} berhasil ditambahkan ke keranjang.";

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($this->buildCartResponse($msg, true));
        }

        return redirect()->to('/checkout')->with('pesan', $msg);
    }

    /**
     * Mengubah jumlah (qty) salah satu item di keranjang.
     */
    public function ubah()
    {
        $produkId = (int) ($this->request->getPost('produk_id') ?? 0);
        $qty      = (int) ($this->request->getPost('qty') ?? 1);
        $cart     = session()->get('cart') ?? [];

        if (!isset($cart[$produkId])) {
            return $this->response->setStatusCode(404)->setJSON($this->buildCartResponse('Item tidak ada di keranjang.', false));
        }

        if ($qty <= 0) {
            unset($cart[$produkId]);
            session()->set('cart', $cart);
            return $this->response->setJSON($this->buildCartResponse('Produk dihapus dari keranjang.', true));
        }

        $produk  = $this->produkModel->find($produkId);
        $stokMax = $produk ? max(1, (int) $produk['stok']) : (int) $cart[$produkId]['stok'];
        $qtyFix  = min($qty, $stokMax);

        $cart[$produkId]['qty']   = $qtyFix;
        $cart[$produkId]['stok']  = $stokMax;
        $cart[$produkId]['harga'] = $produk ? (int) $produk['harga'] : (int) $cart[$produkId]['harga'];
        session()->set('cart', $cart);

        $msg = $qty > $stokMax
            ? "Jumlah disesuaikan ke batas stok ({$stokMax})."
            : 'Jumlah produk diperbarui.';

        return $this->response->setJSON($this->buildCartResponse($msg, true));
    }

    /**
     * Menghapus item produk dari keranjang.
     */
    public function hapus()
    {
        $produkId = (int) ($this->request->getPost('produk_id') ?? 0);
        $cart     = session()->get('cart') ?? [];

        if (isset($cart[$produkId])) {
            unset($cart[$produkId]);
            session()->set('cart', $cart);
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON($this->buildCartResponse('Produk dihapus dari keranjang.', true));
        }

        return redirect()->to('/checkout')->with('pesan', 'Produk dihapus dari keranjang.');
    }
}
