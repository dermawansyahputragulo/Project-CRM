<?php
namespace App\Controllers;
use App\Libraries\CrmWarungService;
use App\Models\TransaksiDetailModel;
use App\Models\TransaksiModel;
use App\Models\UserModel;

class PelangganCrmController extends BaseController
{
    private CrmWarungService $crm;
    public function __construct(){ $this->crm=new CrmWarungService(); }

    public function index()
    {
        $userId=(int)session()->get('id'); $logged=(bool)session()->get('logged_in');
        $user=$logged ? (new UserModel())->find($userId) : null;
        $transaksi=[]; $detail=[];
        if ($user) {
            $transaksi=(new TransaksiModel())->where('user_id',$userId)->orderBy('id','DESC')->findAll(20);
            foreach($transaksi as $t) $detail[$t['id']]=(new TransaksiDetailModel())->where('transaksi_id',$t['id'])->findAll();
        }
        return view('crm/pelanggan',[
            'title'=>'Warung Bakso Gangsar — Menu, Promo, Point & Voucher',
            'menus'=>$this->crm->menuDenganPromo(),'promos'=>$this->crm->promoAktif(),
            'aturan'=>$this->crm->aturan(),'user'=>$user,
            'vouchers'=>$user ? $this->crm->voucherUser($userId) : [],
            'transaksi'=>$transaksi,'detail'=>$detail,
        ]);
    }

    public function tukarPoin()
    {
        try { $v=$this->crm->tukarPoin((int)session()->get('id')); }
        catch (\Throwable $e) { return redirect()->to('/pelanggan#point')->with('gagal',[$e->getMessage()]); }
        return redirect()->to('/pelanggan#point')->with('pesan','Voucher '.$v['kode'].' berhasil dibuat dan berlaku sampai '.$v['berlaku_sampai'].'.');
    }

    public function updateProfil()
    {
        if (!$this->validate(['nama'=>'required|max_length[100]','no_hp'=>'permit_empty|max_length[20]'])) {
            return redirect()->back()->withInput()->with('gagal',$this->validator->getErrors());
        }
        (new UserModel())->update((int)session()->get('id'),[
            'nama'=>$this->request->getPost('nama'),'no_hp'=>$this->request->getPost('no_hp') ?: null,
            'alamat'=>$this->request->getPost('alamat') ?: null,
        ]);
        session()->set('nama',$this->request->getPost('nama'));
        return redirect()->to('/pelanggan#profil')->with('pesan','Profil berhasil diperbarui.');
    }
}
