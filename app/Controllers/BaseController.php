<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
use APP\Models\ProdukModel;


abstract class BaseController extends Controller {
    
    public function _construct()
    {
        $this->produkModel = new ProdukModel();
    }

    public function index()
    {
        $data = [
            'title'=>'Master Data',
            'produk' => $this->produkModel->findAll()
        ];
        return view('produk/tanpil', $data);
    }
}
