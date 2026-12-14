<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use CodeIgniter\HTTP\ResponseInterface;

class ProdukController extends BaseController
{
    protected $produkModel;

    public function __construct()
    {
        //buat objek dari model
        $this->produkModel = new ProdukModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Data Produk',
            'subtitle' => 'Daftar Semua Produk',
            'produk' => $this->produkModel->findAll(),
        ];
        return view('produk/tampil', $data);
    }

    public function add()
    {
        $data = [
            'title' => 'Data Produk',
            'subtitle' => 'Daftar Semua Produk',
            'produk' => $this->produkModel->findAll(),
        ];
        return view('produk/tambah', $data);
    }

    public function prosesAdd()
    {
        // validasi data inputan
        if (! $this->validate([
            'kode' => [
                'rules' => 'required|max_length[10]',
                'errors' => [
                    'required' => 'Kolom Kode Produk Wajib Diisi',
                    'max_length' => 'Kode Produk Maksimal 10 Karakter'
                ]
            ],
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kolom Nama Produk Wajib Diisi'
                ]
            ],
            'kategori' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kolom Kategori Produk Wajib Diisi'
                ]
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kolom Deskripsi Produk Wajib Diisi'
                ]
            ],
            'stok' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kolom Stok Produk Wajib Diisi'
                ]
            ],
            'satuan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kolom Satuan Produk Wajib Diisi'
                ]
            ],
            'harga' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Kolom Harga Produk Wajib Diisi',
                    'numeric' => 'Harga Produk Ditulis dengan angka',
                ]
            ],
        ])) {
            // The validation failed.
            return redirect()->to('tambah-produk')->withInput()->with('gagal', $this->validator->getErrors());
        }

        $data = [
            'kdproduk' => $this->request->getPost('kode'),
            'nmproduk' => $this->request->getPost('nama'),
            'kategori' => $this->request->getPost('kategori'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'stok' => $this->request->getPost('stok'),
            'satuan' => $this->request->getPost('satuan'),
            'harga' => $this->request->getPost('harga'),
            'gambar' => 'noimage.jpg',
        ];
        //kirim data ke tabel database
        $this->produkModel->insert($data);
        return redirect()->to('produk')->with('pesan', 'Data Berhasil diTambahkan!');
    }

    public function update($id)
    {
        //Ambil data berdasarkan ID
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk dengan ID $id tidak ditemukan.");
        }
        $data = [
            'title' => 'Master Data',
            'produk' => $produk
        ];
        return view('produk/ubah', $data);
    }

    public function prosesUpdate($id)
    {
        // validasi data inputan
        if (! $this->validate([
            'kode' => [
                'rules' => 'required|max_length[10]',
                'errors' => [
                    'required' => 'Kolom Kode Produk Wajib Diisi',
                    'max_length' => 'Kode Produk Maksimal 10 Karakter'
                ]
            ],
            'nama' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kolom Nama Produk Wajib Diisi'
                ]
            ],
            'kategori' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kolom Kategori Produk Wajib Diisi'
                ]
            ],
            'deskripsi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kolom Deskripsi Produk Wajib Diisi'
                ]
            ],
            'stok' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kolom Stok Produk Wajib Diisi'
                ]
            ],
            'satuan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kolom Satuan Produk Wajib Diisi'
                ]
            ],
            'harga' => [
                'rules' => 'required|numeric',
                'errors' => [
                    'required' => 'Kolom Harga Produk Wajib Diisi',
                    'numeric' => 'Harga Produk Ditulis dengan angka',
                ]
            ],
        ])) {
            // The validation failed.
            return redirect()->to('ubah-produk/' . $id)->withInput()->with('gagal', $this->validator->getErrors());
        }

        // Gambar tidak diubah di sini (diganti lewat halaman Upload)
        $data = [
            'kdproduk' => $this->request->getPost('kode'),
            'nmproduk' => $this->request->getPost('nama'),
            'kategori' => $this->request->getPost('kategori'),
            'deskripsi' => $this->request->getPost('deskripsi'),
            'stok' => $this->request->getPost('stok'),
            'satuan' => $this->request->getPost('satuan'),
            'harga' => $this->request->getPost('harga'),
        ];
        //kirim data ke tabel database
        $this->produkModel->update($id, $data);
        return redirect()->to('produk')->with('pesan', 'Data Berhasil diubah!');
    }

    public function delete($id)
    {
        //Ambil data berdasarkan ID
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk dengan ID $id tidak ditemukan.");
        }
        $this->produkModel->delete($id);
        return redirect()->to('produk')->with('pesan', 'Data Produk Berhasil Dihapus');
    }

    public function upload($id)
    {
        // Ambil data berdasarkan ID
        $produk = $this->produkModel->find($id);

        if (!$produk) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk dengan ID $id tidak ditemukan.");
        }
        $data = [
            'title' => 'Upload Gambar Produk',
            'produk' => $produk
        ];
        return view('produk/upload', $data);
    }

    public function prosesUploadProduk($id)
    {
        // Ambil data produk berdasarkan ID
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException("Produk dengan ID $id tidak ditemukan.");
        }

        // Validasi form input
        $valid = $this->validate([
            'gambar' => [
                'rules' => 'uploaded[gambar]|mime_in[gambar,image/png,image/jpeg,image/jpg,image/webp]|max_size[gambar,2048]',
                'errors' => [
                    'uploaded' => 'Pilih gambar terlebih dahulu.',
                    'mime_in' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                    'max_size' => 'Ukuran gambar maksimal 2 MB.',
                ],
            ],
        ]);

        if (!$valid) {
            return redirect()->to('upload-produk/' . $id)
                ->withInput()
                ->with('gagal', $this->validator->getErrors());
        }

        // File berhasil lolos validasi
        $uploadDir = FCPATH . 'uploads/produk';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $file = $this->request->getFile('gambar');
        $newName = $file->getRandomName();
        $file->move($uploadDir, $newName);

        // Optimasi & konversi otomatis ke WebP jika ekstensi GD WebP tersedia
        $finalName = $this->convertUploadToWebp($uploadDir, $newName);

        // Hapus file lama jika ada (gambar bawaan noimage.jpg tidak dihapus)
        $lama = $produk['gambar'] ?? '';
        if ($lama !== '' && $lama !== 'noimage.jpg' && $lama !== $finalName && is_file($uploadDir . DIRECTORY_SEPARATOR . $lama)) {
            unlink($uploadDir . DIRECTORY_SEPARATOR . $lama);
        }

        // Update data produk dengan gambar baru
        $this->produkModel->update($id, [
            'gambar' => $finalName
        ]);

        return redirect()->to('produk')->with('pesan', 'Gambar produk berhasil diunggah & dioptimasi.');
    }

    /**
     * Mengonversi file gambar hasil upload (PNG/JPG/JPEG/WEBP) menjadi format .webp
     * berukuran optimal (maks. 1200px) dengan fallback aman ke file asli.
     */
    private function convertUploadToWebp(string $dir, string $filename): string
    {
        if (!function_exists('imagewebp')) {
            return $filename;
        }

        $dir = rtrim($dir, '/\\');
        $sourcePath = $dir . DIRECTORY_SEPARATOR . $filename;
        if (!is_file($sourcePath)) {
            return $filename;
        }

        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        $webpName = $baseName . '.webp';
        $webpPath = $dir . DIRECTORY_SEPARATOR . $webpName;

        try {
            $image = \Config\Services::image('gd')->withFile($sourcePath);
            $info  = @getimagesize($sourcePath);
            if (is_array($info) && ($info[0] > 1200 || $info[1] > 1200)) {
                $image->resize(1200, 1200, true, 'width');
            }

            $image->convert(IMAGETYPE_WEBP)->save($webpPath, 82);

            if (is_file($webpPath) && filesize($webpPath) > 0) {
                if ($webpPath !== $sourcePath && is_file($sourcePath)) {
                    @unlink($sourcePath);
                }
                return $webpName;
            }
        } catch (\Throwable $e) {
            log_message('warning', 'Gagal konversi WebP untuk {file}: {msg}', [
                'file' => $filename,
                'msg'  => $e->getMessage(),
            ]);
        }

        return $filename;
    }

    /**
     * Inline edit stok, harga, atau kategori produk dari tabel via AJAX.
     */
    public function inlineUpdate(int $id)
    {
        $produk = $this->produkModel->find($id);
        if (!$produk) {
            return $this->response->setStatusCode(404)->setJSON([
                'success'   => false,
                'message'   => 'Produk tidak ditemukan.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $field = (string) ($this->request->getPost('field') ?? '');
        $value = $this->request->getPost('value');

        if (!in_array($field, ['stok', 'harga', 'kategori'], true)) {
            return $this->response->setStatusCode(422)->setJSON([
                'success'   => false,
                'message'   => 'Kolom tidak diizinkan untuk edit langsung.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        if ($field === 'stok') {
            $valClean = max(0, (int) $value);
        } elseif ($field === 'harga') {
            $valClean = max(0, (int) $value);
        } else {
            $valClean = trim((string) $value);
            if ($valClean === '') {
                return $this->response->setStatusCode(422)->setJSON([
                    'success'   => false,
                    'message'   => 'Kategori tidak boleh kosong.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }
        }

        $this->produkModel->update($id, [$field => $valClean]);

        return $this->response->setJSON([
            'success'   => true,
            'message'   => 'Perubahan berhasil disimpan.',
            'field'     => $field,
            'value'     => $valClean,
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Aksi massal (bulk delete / bulk update kategori) produk via AJAX.
     */
    public function bulkAction()
    {
        $action = (string) ($this->request->getPost('action') ?? '');
        $idsRaw = $this->request->getPost('ids');
        $ids    = is_array($idsRaw) ? array_values(array_filter(array_map('intval', $idsRaw))) : [];

        if (empty($ids)) {
            return $this->response->setStatusCode(422)->setJSON([
                'success'   => false,
                'message'   => 'Pilih minimal satu produk terlebih dahulu.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        if ($action === 'delete') {
            $this->produkModel->whereIn('id', $ids)->delete();
            return $this->response->setJSON([
                'success'   => true,
                'message'   => count($ids) . ' produk berhasil dihapus.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        if ($action === 'kategori') {
            $kategori = trim((string) ($this->request->getPost('kategori') ?? ''));
            if ($kategori === '') {
                return $this->response->setStatusCode(422)->setJSON([
                    'success'   => false,
                    'message'   => 'Pilih kategori tujuan.',
                    'csrf_hash' => csrf_hash(),
                ]);
            }
            $this->produkModel->whereIn('id', $ids)->set(['kategori' => $kategori])->update();
            return $this->response->setJSON([
                'success'   => true,
                'message'   => count($ids) . ' produk dipindahkan ke kategori ' . $kategori . '.',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        return $this->response->setStatusCode(422)->setJSON([
            'success'   => false,
            'message'   => 'Aksi tidak dikenal.',
            'csrf_hash' => csrf_hash(),
        ]);
    }
}
