<?php
namespace App\Controllers;
use App\Libraries\CrmWarungService;
use App\Models\KritikSaranModel;
use App\Models\MenuModel;
use App\Models\RiwayatPoinModel;
use App\Models\TransaksiDetailModel;
use App\Models\TransaksiModel;
use App\Models\UserModel;
use App\Models\VoucherPelangganModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class PelangganCrmController extends BaseController
{
    private CrmWarungService $crm;
    public function __construct(){ $this->crm=new CrmWarungService(); }

    public function index()
    {
        $userId=(int)session()->get('id'); $logged=(bool)session()->get('logged_in');
        $user=$logged ? (new UserModel())->find($userId) : null;
        $transaksi=[]; $detail=[]; $mutasi=[]; $kritik=[];
        if ($user) {
            $transaksi=(new TransaksiModel())->where('user_id',$userId)->orderBy('id','DESC')->findAll(20);
            foreach($transaksi as $t) $detail[$t['id']]=(new TransaksiDetailModel())->where('transaksi_id',$t['id'])->findAll();
            $mutasi=(new RiwayatPoinModel())->select('riwayat_poin.*, transaksi.kode AS kode_transaksi')
                ->join('transaksi','transaksi.id=riwayat_poin.transaksi_id','left')
                ->where('riwayat_poin.user_id',$userId)->orderBy('riwayat_poin.id','DESC')->findAll(30);
            $kritik=(new KritikSaranModel())->where('user_id',$userId)->orderBy('id','DESC')->findAll(20);
        }
        $q=trim((string)$this->request->getGet('q'));
        $kategori=trim((string)$this->request->getGet('kategori'));
        return view('crm/pelanggan',[
            'title'=>'Warung Bakso Gangsar — Menu, Promo, Point & Voucher',
            'menus'=>$this->crm->menuDenganPromo($q ?: null, $kategori ?: null),
            'namaMenu'=>array_column((new MenuModel())->select('id, nama')->findAll(),'nama','id'),
            'kategoriMenu'=>$this->crm->kategoriMenu(),'q'=>$q,'kategoriTerpilih'=>$kategori,
            'promos'=>$this->crm->promoAktif(),
            'aturan'=>$this->crm->aturan(),'user'=>$user,
            'vouchers'=>$user ? $this->crm->voucherUser($userId) : [],
            'transaksi'=>$transaksi,'detail'=>$detail,'mutasi'=>$mutasi,'kritik'=>$kritik,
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
        $userId=(int)session()->get('id');
        if (!$this->validate([
            'nama'=>'required|max_length[100]',
            'no_hp'=>['rules'=>'permit_empty|max_length[20]|is_unique[users.no_hp,id,'.$userId.']',
                      'errors'=>['is_unique'=>'Nomor HP sudah dipakai pelanggan lain.']],
        ])) {
            return redirect()->back()->withInput()->with('gagal',$this->validator->getErrors());
        }
        (new UserModel())->update($userId,[
            'nama'=>$this->request->getPost('nama'),
            'no_hp'=>trim((string)$this->request->getPost('no_hp')) ?: null,
            'alamat'=>$this->request->getPost('alamat') ?: null,
        ]);
        session()->set('nama',$this->request->getPost('nama'));
        return redirect()->to('/pelanggan#profil')->with('pesan','Profil berhasil diperbarui.');
    }

    public function gantiPassword()
    {
        if (!$this->validate([
            'password_lama'=>'required',
            'password_baru'=>['rules'=>'required|min_length[8]',
                'errors'=>['min_length'=>'Kata sandi baru minimal 8 karakter.']],
            'konfirmasi_password'=>['rules'=>'required|matches[password_baru]',
                'errors'=>['matches'=>'Konfirmasi kata sandi tidak cocok.']],
        ])) {
            return redirect()->to('/pelanggan#profil')->with('gagal',$this->validator->getErrors());
        }
        $userId=(int)session()->get('id');
        $user=(new UserModel())->find($userId);
        if (!$user || !password_verify((string)$this->request->getPost('password_lama'), $user['password'])) {
            return redirect()->to('/pelanggan#profil')->with('gagal',['Kata sandi saat ini tidak sesuai.']);
        }
        (new UserModel())->update($userId,[
            'password'=>password_hash((string)$this->request->getPost('password_baru'), PASSWORD_DEFAULT),
            'remember_token'=>null,
        ]);
        session()->regenerate(true);
        return redirect()->to('/pelanggan#profil')->with('pesan','Kata sandi berhasil diganti.');
    }

    public function kirimKritik()
    {
        if (!$this->validate([
            'subjek'=>'required|max_length[100]',
            'pesan'=>'required|max_length[2000]',
        ])) {
            return redirect()->to('/pelanggan#kritik')->withInput()->with('gagal',$this->validator->getErrors());
        }
        (new KritikSaranModel())->insert([
            'user_id'=>(int)session()->get('id'),
            'subjek'=>trim((string)$this->request->getPost('subjek')),
            'pesan'=>trim((string)$this->request->getPost('pesan')),
            'status'=>'baru',
        ]);
        return redirect()->to('/pelanggan#kritik')->with('pesan','Kritik & saran terkirim. Terima kasih!');
    }

    /** Struk transaksi: admin semua, pelanggan hanya miliknya. */
    public function struk(int $id)
    {
        $trx=(new TransaksiModel())->find($id);
        $isAdmin=session()->get('role')==='admin';
        if (!$trx || (!$isAdmin && (int)$trx['user_id'] !== (int)session()->get('id'))) {
            throw PageNotFoundException::forPageNotFound();
        }
        $pelanggan=(new UserModel())->find((int)$trx['user_id']);
        $voucher=!empty($trx['voucher_id']) ? (new VoucherPelangganModel())->find((int)$trx['voucher_id']) : null;
        return view('crm/struk',[
            'title'=>'Struk '.$trx['kode'],'trx'=>$trx,
            'detail'=>(new TransaksiDetailModel())->where('transaksi_id',$id)->findAll(),
            'pelanggan'=>$pelanggan,'voucher'=>$voucher,
        ]);
    }
}
