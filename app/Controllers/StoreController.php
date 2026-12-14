<?php

namespace App\Controllers;

use App\Models\KuponModel;
use App\Models\ProdukModel;
use App\Models\UserModel;

class StoreController extends BaseController
{
    protected ProdukModel $produkModel;
    protected KuponModel $kuponModel;
    protected UserModel $userModel;

    public function __construct()
    {
        helper(['url', 'form']);
        $this->produkModel = new ProdukModel();
        $this->kuponModel  = new KuponModel();
        $this->userModel   = new UserModel();
    }

    /**
     * Halaman utama pelanggan (Storefront Publik).
     */
    public function index()
    {
        $produk   = $this->produkModel->orderBy('id', 'DESC')->findAll();
        $kategori = $this->produkModel->getKategoriList();
        $kupon    = $this->kuponModel->getKuponAktif();

        $member = null;
        if (session()->get('logged_in') && session()->get('id')) {
            $member = $this->userModel->find((int) session()->get('id'));
        }

        return view('pelanggan/home', [
            'title'    => 'DMBotzZ',
            'produk'   => $produk,
            'kategori' => $kategori,
            'kupon'    => $kupon,
            'member'   => $member,
        ]);
    }

    /**
     * Halaman detail produk publik.
     */
    public function detail(int $id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk dengan ID {$id} tidak ditemukan.");
        }

        $member     = null;
        $multiplier = 1.0;
        if (session()->get('logged_in') && session()->get('id')) {
            $member     = $this->userModel->find((int) session()->get('id'));
            $multiplier = $this->userModel->getMultiplierTier($member['tier'] ?? 'Bronze');
        }

        $estimasiPoin  = (int) floor(((int) $produk['harga'] / 1000) * $multiplier);
        $produkTerkait = $this->produkModel->getProdukTerkait((string) $produk['kategori'], $id, 4);

        return view('pelanggan/detail_produk', [
            'title'         => $produk['nmproduk'] . ' — DMBotzZ',
            'produk'        => $produk,
            'estimasiPoin'  => $estimasiPoin,
            'produkTerkait' => $produkTerkait,
            'member'        => $member,
        ]);
    }
}
