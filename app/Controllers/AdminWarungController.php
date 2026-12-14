<?php
namespace App\Controllers;
use App\Libraries\CrmWarungService;
use App\Models\AturanLoyalitasModel;
use App\Models\MenuModel;
use App\Models\PromosiModel;
use App\Models\RiwayatPoinModel;
use App\Models\TransaksiModel;
use App\Models\UserModel;
use App\Models\VoucherPelangganModel;
use Config\Database;

class AdminWarungController extends BaseController
{
    private CrmWarungService $crm;
    public function __construct(){ $this->crm=new CrmWarungService(); }

    public function index()
    {
        $db=Database::connect();
        $pelanggan=(new UserModel())->where('role','member')->orderBy('nama')->findAll();
        $vouchers=[]; foreach($pelanggan as $p) $vouchers[$p['id']]=$this->crm->voucherUser((int)$p['id']);
        return view('crm/admin',[
            'title'=>'Admin CRM Warung Bakso Gangsar',
            'menus'=>(new MenuModel())->orderBy('kategori')->orderBy('nama')->findAll(),
            'promos'=>(new PromosiModel())->orderBy('id','DESC')->findAll(),
            'pelanggan'=>$pelanggan,'vouchers'=>$vouchers,'aturan'=>$this->crm->aturan(),
            'transaksi'=>(new TransaksiModel())->select('transaksi.*, users.nama AS nama_pelanggan')
                ->join('users','users.id=transaksi.user_id')->orderBy('transaksi.id','DESC')->findAll(30),
            'ringkasan'=>[
                'penjualan'=>(int)($db->table('transaksi')->selectSum('total_bayar')->get()->getRowArray()['total_bayar'] ?? 0),
                'transaksi'=>(int)$db->table('transaksi')->countAllResults(),
                'pelanggan'=>count($pelanggan),
                'voucher_aktif'=>(int)$db->table('voucher_pelanggan')->where('status','belum_dipakai')->countAllResults(),
            ],
        ]);
    }

    public function simpanMenu()
    {
        if(!$this->validate(['kode'=>'required|max_length[20]','nama'=>'required|max_length[100]','kategori'=>'required|max_length[50]','harga'=>'required|integer|greater_than_equal_to[0]']))
            return redirect()->back()->withInput()->with('gagal',$this->validator->getErrors());
        $data=['kode'=>strtoupper(trim($this->request->getPost('kode'))),'nama'=>$this->request->getPost('nama'),
            'kategori'=>$this->request->getPost('kategori'),'deskripsi'=>$this->request->getPost('deskripsi') ?: null,
            'harga'=>(int)$this->request->getPost('harga'),'aktif'=>$this->request->getPost('aktif')==='N'?'N':'Y'];
        $id=(int)$this->request->getPost('id'); $model=new MenuModel();
        try { $id ? $model->update($id,$data) : $model->insert($data); }
        catch(\Throwable $e){ return redirect()->back()->withInput()->with('gagal',['Kode menu sudah dipakai atau data tidak valid.']); }
        return redirect()->to('/admin#menu')->with('pesan','Menu berhasil disimpan.');
    }

    public function simpanPromo()
    {
        if(!$this->validate(['nama'=>'required|max_length[100]','tipe'=>'required|in_list[persen,nominal]','nilai'=>'required|integer|greater_than[0]',
            'berlaku_mulai'=>'required|valid_date[Y-m-d]','berlaku_sampai'=>'required|valid_date[Y-m-d]']))
            return redirect()->back()->withInput()->with('gagal',$this->validator->getErrors());
        if($this->request->getPost('berlaku_sampai') < $this->request->getPost('berlaku_mulai'))
            return redirect()->back()->withInput()->with('gagal',['Tanggal selesai tidak boleh sebelum tanggal mulai.']);
        if($this->request->getPost('tipe')==='persen' && (int)$this->request->getPost('nilai')>100)
            return redirect()->back()->withInput()->with('gagal',['Diskon persen maksimal 100%.']);
        $menuId=(int)$this->request->getPost('menu_id');
        $data=['nama'=>$this->request->getPost('nama'),'menu_id'=>$menuId ?: null,'tipe'=>$this->request->getPost('tipe'),
            'nilai'=>(int)$this->request->getPost('nilai'),'min_belanja'=>(int)$this->request->getPost('min_belanja'),
            'berlaku_mulai'=>$this->request->getPost('berlaku_mulai'),'berlaku_sampai'=>$this->request->getPost('berlaku_sampai'),
            'aktif'=>$this->request->getPost('aktif')==='N'?'N':'Y'];
        $id=(int)$this->request->getPost('id'); $model=new PromosiModel();
        $id ? $model->update($id,$data) : $model->insert($data);
        return redirect()->to('/admin#promo')->with('pesan','Promosi/diskon harian berhasil disimpan.');
    }

    public function simpanAturan()
    {
        if(!$this->validate(['rupiah_per_poin'=>'required|integer|greater_than[0]','poin_tukar'=>'required|integer|greater_than[0]',
            'nilai_voucher'=>'required|integer|greater_than[0]','min_belanja_voucher'=>'required|integer|greater_than_equal_to[0]',
            'masa_berlaku_hari'=>'required|integer|greater_than[0]']))
            return redirect()->back()->withInput()->with('gagal',$this->validator->getErrors());
        $data=[]; foreach(['rupiah_per_poin','poin_tukar','nilai_voucher','min_belanja_voucher','masa_berlaku_hari'] as $f) $data[$f]=(int)$this->request->getPost($f);
        $model=new AturanLoyalitasModel(); $row=$model->first();
        $row ? $model->update($row['id'],$data) : $model->insert($data);
        return redirect()->to('/admin#aturan')->with('pesan','Aturan point dan voucher berhasil disimpan.');
    }

    public function catatTransaksi()
    {
        $items=(array)$this->request->getPost('qty');
        try {
            $trx=$this->crm->catatTransaksi((int)session()->get('id'),(int)$this->request->getPost('user_id'),$items,
                (int)$this->request->getPost('voucher_id') ?: null);
        } catch(\Throwable $e){ return redirect()->back()->withInput()->with('gagal',[$e->getMessage()]); }
        return redirect()->to('/admin#transaksi')->with('pesan','Transaksi '.$trx['kode'].' tersimpan. Total Rp'.number_format((int)$trx['total_bayar'],0,',','.').', point diperoleh '.$trx['poin_didapat'].'.');
    }

    public function laporan()
    {
        $dari=$this->request->getGet('dari') ?: date('Y-m-01');
        $sampai=$this->request->getGet('sampai') ?: date('Y-m-d');
        $db=Database::connect();
        $penjualan=(new TransaksiModel())->select('transaksi.*, users.nama AS nama_pelanggan')
            ->join('users','users.id=transaksi.user_id')
            ->where('DATE(transaksi.created_at) >=',$dari)->where('DATE(transaksi.created_at) <=',$sampai)
            ->orderBy('transaksi.id','DESC')->findAll();
        $pelanggan=$db->table('users')->select('users.nama, users.no_hp, users.poin, COUNT(transaksi.id) AS jumlah_transaksi, COALESCE(SUM(transaksi.total_bayar),0) AS total_pembelian, MAX(transaksi.created_at) AS transaksi_terakhir')
            ->join('transaksi','transaksi.user_id=users.id','left')->where('users.role','member')
            ->groupBy('users.id')->orderBy('total_pembelian','DESC')->get()->getResultArray();
        $poin=(new RiwayatPoinModel())->select('riwayat_poin.*, users.nama AS nama_pelanggan')
            ->join('users','users.id=riwayat_poin.user_id')
            ->where('DATE(riwayat_poin.created_at) >=',$dari)->where('DATE(riwayat_poin.created_at) <=',$sampai)
            ->orderBy('riwayat_poin.id','DESC')->findAll();
        $voucher=(new VoucherPelangganModel())->select('voucher_pelanggan.*, users.nama AS nama_pelanggan')
            ->join('users','users.id=voucher_pelanggan.user_id')->orderBy('voucher_pelanggan.id','DESC')->findAll();
        if($this->request->getGet('format')==='csv'){
            $out="Kode,Tanggal,Pelanggan,Subtotal,Diskon Promo,Diskon Voucher,Total,Point\n";
            foreach($penjualan as $r) $out.=implode(',',[$r['kode'],$r['created_at'],'"'.str_replace('"','""',$r['nama_pelanggan']).'"',$r['subtotal'],$r['diskon_promo'],$r['diskon_voucher'],$r['total_bayar'],$r['poin_didapat']])."\n";
            return $this->response->setHeader('Content-Type','text/csv')->setHeader('Content-Disposition','attachment; filename="laporan-penjualan.csv"')->setBody($out);
        }
        return view('crm/laporan',['title'=>'Laporan CRM Warung Bakso Gangsar','dari'=>$dari,'sampai'=>$sampai,
            'penjualan'=>$penjualan,'pelanggan'=>$pelanggan,'poin'=>$poin,'voucher'=>$voucher]);
    }
}
