<?php
namespace App\Controllers;
use App\Libraries\CrmWarungService;
use App\Models\AturanLoyalitasModel;
use App\Models\KritikSaranModel;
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
            'kritik'=>(new KritikSaranModel())->select('kritik_saran.*, users.nama AS nama_pelanggan, users.no_hp AS no_hp_pelanggan')
                ->join('users','users.id=kritik_saran.user_id')->orderBy('kritik_saran.id','DESC')->findAll(50),
            'transaksi'=>(new TransaksiModel())->select('transaksi.*, users.nama AS nama_pelanggan')
                ->join('users','users.id=transaksi.user_id')->orderBy('transaksi.id','DESC')->findAll(30),
            'ringkasan'=>[
                'penjualan'=>(int)($db->table('transaksi')->selectSum('total_bayar')->get()->getRowArray()['total_bayar'] ?? 0),
                'transaksi'=>(int)$db->table('transaksi')->countAllResults(),
                'pelanggan'=>count($pelanggan),
                'voucher_aktif'=>(int)$db->table('voucher_pelanggan')->where('status','belum_dipakai')->countAllResults(),
                'kritik_baru'=>(int)$db->table('kritik_saran')->where('status','baru')->countAllResults(),
            ],
        ]);
    }

    public function simpanMenu()
    {
        if(!$this->validate(['kode'=>'required|max_length[20]','nama'=>'required|max_length[100]','kategori'=>'required|max_length[50]','harga'=>'required|integer|greater_than_equal_to[0]']))
            return redirect()->back()->withInput()->with('gagal',$this->validator->getErrors());
        $id=(int)$this->request->getPost('id'); $model=new MenuModel();
        if($id && !$model->find($id))
            return redirect()->back()->withInput()->with('gagal',['Menu tidak ditemukan.']);
        $nama=trim((string)$this->request->getPost('nama'));
        $kategori=trim((string)$this->request->getPost('kategori'));
        // Kombinasi nama+kategori unik (Kamus Data), tidak peka huruf besar/kecil.
        $duplikat=$model->where('LOWER(nama)',strtolower($nama))->where('LOWER(kategori)',strtolower($kategori));
        if($id) $duplikat->where('id !=',$id);
        if($duplikat->first())
            return redirect()->back()->withInput()->with('gagal',['Menu dengan nama dan kategori tersebut sudah ada.']);
        $data=['kode'=>strtoupper(trim((string)$this->request->getPost('kode'))),'nama'=>$nama,
            'kategori'=>$kategori,'deskripsi'=>$this->request->getPost('deskripsi') ?: null,
            'harga'=>(int)$this->request->getPost('harga'),'aktif'=>$this->request->getPost('aktif')==='N'?'N':'Y'];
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
        $id=(int)$this->request->getPost('id'); $model=new PromosiModel();
        if($id && !$model->find($id))
            return redirect()->back()->withInput()->with('gagal',['Promosi tidak ditemukan.']);
        $menuId=(int)$this->request->getPost('menu_id');
        if($menuId && !(new MenuModel())->find($menuId))
            return redirect()->back()->withInput()->with('gagal',['Menu sasaran promosi tidak ditemukan.']);
        $data=['nama'=>trim((string)$this->request->getPost('nama')),'menu_id'=>$menuId ?: null,'tipe'=>$this->request->getPost('tipe'),
            'nilai'=>(int)$this->request->getPost('nilai'),'min_belanja'=>max(0,(int)$this->request->getPost('min_belanja')),
            'berlaku_mulai'=>$this->request->getPost('berlaku_mulai'),'berlaku_sampai'=>$this->request->getPost('berlaku_sampai'),
            'aktif'=>$this->request->getPost('aktif')==='N'?'N':'Y'];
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

    /** Kelola pelanggan dasar: nama, no. HP (unik), alamat, status aktif. */
    public function simpanPelanggan(int $id)
    {
        $pelanggan=(new UserModel())->where('id',$id)->where('role','member')->first();
        if(!$pelanggan) return redirect()->to('/admin#pelanggan')->with('gagal',['Pelanggan tidak ditemukan.']);
        if(!$this->validate([
            'nama'=>'required|max_length[100]',
            'no_hp'=>['rules'=>'permit_empty|max_length[20]|is_unique[users.no_hp,id,'.$id.']',
                      'errors'=>['is_unique'=>'Nomor HP sudah dipakai pelanggan lain.']],
            'aktif'=>'required|in_list[Y,N]',
        ])) return redirect()->back()->withInput()->with('gagal',$this->validator->getErrors());
        (new UserModel())->update($id,[
            'nama'=>trim((string)$this->request->getPost('nama')),
            'no_hp'=>trim((string)$this->request->getPost('no_hp')) ?: null,
            'alamat'=>$this->request->getPost('alamat') ?: null,
            'aktif'=>$this->request->getPost('aktif'),
        ]);
        return redirect()->to('/admin#pelanggan')->with('pesan','Data pelanggan berhasil disimpan.');
    }

    /** Penyesuaian point manual oleh admin, selalu tercatat sebagai mutasi. */
    public function sesuaikanPoin(int $id)
    {
        if(!$this->validate(['delta'=>'required|integer','keterangan'=>'permit_empty|max_length[200]']))
            return redirect()->back()->withInput()->with('gagal',$this->validator->getErrors());
        $delta=(int)$this->request->getPost('delta');
        if($delta===0) return redirect()->back()->withInput()->with('gagal',['Penyesuaian point tidak boleh nol.']);
        $db=Database::connect(); $db->transStart();
        try {
            $pelanggan=(new UserModel())->where('id',$id)->where('role','member')->first();
            if(!$pelanggan) throw new \RuntimeException('Pelanggan tidak ditemukan.');
            $saldoBaru=(int)$pelanggan['poin']+$delta;
            if($saldoBaru<0) throw new \RuntimeException('Saldo point pelanggan tidak mencukupi untuk pengurangan tersebut.');
            (new UserModel())->update($id,['poin'=>$saldoBaru]);
            $alasan=trim((string)$this->request->getPost('keterangan'));
            (new RiwayatPoinModel())->insert([
                'user_id'=>$id,'pesanan_id'=>null,'transaksi_id'=>null,
                'tipe'=>$delta>0 ? 'bonus' : 'redeem','jumlah_poin'=>abs($delta),
                'keterangan'=>'Penyesuaian point oleh admin'.($alasan!=='' ? ': '.$alasan : ''),
                'created_at'=>date('Y-m-d H:i:s'),
            ]);
            $db->transComplete();
            if($db->transStatus()===false) throw new \RuntimeException('Gagal menyesuaikan point.');
        } catch(\Throwable $e){ $db->transRollback(); return redirect()->back()->withInput()->with('gagal',[$e->getMessage()]); }
        return redirect()->to('/admin#pelanggan')->with('pesan','Point pelanggan berhasil disesuaikan.');
    }

    /** Tandai kritik & saran dibaca/ditanggapi beserta balasannya. */
    public function tanggapiKritik(int $id)
    {
        if(!$this->validate(['status'=>'required|in_list[baru,dibaca,ditanggapi]','balasan_admin'=>'permit_empty|max_length[2000]']))
            return redirect()->back()->withInput()->with('gagal',$this->validator->getErrors());
        $model=new KritikSaranModel();
        if(!$model->find($id)) return redirect()->to('/admin#kritik')->with('gagal',['Kritik & saran tidak ditemukan.']);
        $balasan=trim((string)$this->request->getPost('balasan_admin'));
        $model->update($id,[
            'status'=>$this->request->getPost('status'),
            'balasan_admin'=>$balasan!=='' ? $balasan : null,
        ]);
        return redirect()->to('/admin#kritik')->with('pesan','Kritik & saran berhasil diperbarui.');
    }

    public function laporan()
    {
        $dari=$this->request->getGet('dari') ?: date('Y-m-01');
        $sampai=$this->request->getGet('sampai') ?: date('Y-m-d');
        $validTanggal=static fn($d)=>is_string($d) && preg_match('/^\d{4}-\d{2}-\d{2}$/',$d) && strtotime($d)!==false;
        if(!$validTanggal($dari)) $dari=date('Y-m-01');
        if(!$validTanggal($sampai)) $sampai=date('Y-m-d');
        if($dari>$sampai) [$dari,$sampai]=[$sampai,$dari];
        $db=Database::connect();

        $penjualan=(new TransaksiModel())->select('transaksi.*, users.nama AS nama_pelanggan')
            ->join('users','users.id=transaksi.user_id')
            ->where('DATE('.$db->getPrefix().'transaksi.created_at) >=',$dari)->where('DATE('.$db->getPrefix().'transaksi.created_at) <=',$sampai)
            ->orderBy('transaksi.id','DESC')->findAll();

        // Laporan pelanggan ikut filter periode: transaksi dihitung hanya pada periode.
        $perPelanggan=[];
        foreach($penjualan as $r){
            $uid=(int)$r['user_id'];
            $perPelanggan[$uid] ??= ['jumlah_transaksi'=>0,'total_pembelian'=>0,'transaksi_terakhir'=>null];
            $perPelanggan[$uid]['jumlah_transaksi']++;
            $perPelanggan[$uid]['total_pembelian']+=(int)$r['total_bayar'];
            if($perPelanggan[$uid]['transaksi_terakhir']===null || $r['created_at']>$perPelanggan[$uid]['transaksi_terakhir'])
                $perPelanggan[$uid]['transaksi_terakhir']=$r['created_at'];
        }
        $pelanggan=[];
        foreach((new UserModel())->where('role','member')->orderBy('nama')->findAll() as $u){
            $agg=$perPelanggan[(int)$u['id']] ?? ['jumlah_transaksi'=>0,'total_pembelian'=>0,'transaksi_terakhir'=>null];
            $pelanggan[]=['nama'=>$u['nama'],'no_hp'=>$u['no_hp'],'poin'=>$u['poin']] + $agg;
        }
        usort($pelanggan, static fn($a,$b)=>$b['total_pembelian']<=>$a['total_pembelian']);

        $poin=(new RiwayatPoinModel())->select('riwayat_poin.*, users.nama AS nama_pelanggan, transaksi.kode AS kode_transaksi')
            ->join('users','users.id=riwayat_poin.user_id')
            ->join('transaksi','transaksi.id=riwayat_poin.transaksi_id','left')
            ->where('DATE('.$db->getPrefix().'riwayat_poin.created_at) >=',$dari)->where('DATE('.$db->getPrefix().'riwayat_poin.created_at) <=',$sampai)
            ->orderBy('riwayat_poin.id','DESC')->findAll();

        // Voucher periode: terbit pada periode ATAU dipakai pada transaksi periode.
        $voucher=(new VoucherPelangganModel())->select('voucher_pelanggan.*, users.nama AS nama_pelanggan, transaksi.kode AS kode_transaksi')
            ->join('users','users.id=voucher_pelanggan.user_id')
            ->join('transaksi','transaksi.id=voucher_pelanggan.transaksi_id','left')
            ->groupStart()
                ->groupStart()->where('DATE('.$db->getPrefix().'voucher_pelanggan.created_at) >=',$dari)->where('DATE('.$db->getPrefix().'voucher_pelanggan.created_at) <=',$sampai)->groupEnd()
                ->orGroupStart()->where('DATE('.$db->getPrefix().'transaksi.created_at) >=',$dari)->where('DATE('.$db->getPrefix().'transaksi.created_at) <=',$sampai)->groupEnd()
            ->groupEnd()
            ->orderBy('voucher_pelanggan.id','DESC')->findAll();

        $perMenu=$db->table('transaksi_detail')
            ->select('nama_menu, SUM(qty) AS porsi, SUM('.$db->getPrefix().'transaksi_detail.subtotal) AS nominal, COUNT(DISTINCT transaksi_id) AS jumlah_transaksi')
            ->join('transaksi','transaksi.id=transaksi_detail.transaksi_id')
            ->where('DATE('.$db->getPrefix().'transaksi.created_at) >=',$dari)->where('DATE('.$db->getPrefix().'transaksi.created_at) <=',$sampai)
            ->groupBy('nama_menu')->orderBy('nominal','DESC')->get()->getResultArray();

        $rekapHarian=$db->table('transaksi')
            ->select('DATE(created_at) AS tanggal, COUNT(id) AS jumlah_transaksi, SUM(total_bayar) AS total_penjualan, SUM(poin_didapat) AS poin')
            ->where('DATE(created_at) >=',$dari)->where('DATE(created_at) <=',$sampai)
            ->groupBy('DATE(created_at)')->orderBy('tanggal')->get()->getResultArray();

        $rekapBulanan=$db->table('transaksi')
            ->select('SUBSTR(created_at,1,7) AS bulan, COUNT(id) AS jumlah_transaksi, SUM(total_bayar) AS total_penjualan, SUM(poin_didapat) AS poin')
            ->where('DATE(created_at) >=',$dari)->where('DATE(created_at) <=',$sampai)
            ->groupBy('SUBSTR(created_at,1,7)')->orderBy('bulan')->get()->getResultArray();

        $totalPenjualan=array_sum(array_column($penjualan,'total_bayar'));
        $voucherPerStatus=['belum_dipakai'=>0,'sudah_dipakai'=>0,'kedaluwarsa'=>0];
        foreach($voucher as $v) if(isset($voucherPerStatus[$v['status']])) $voucherPerStatus[$v['status']]++;
        $ringkasan=[
            'total_penjualan'=>(int)$totalPenjualan,
            'jumlah_transaksi'=>count($penjualan),
            'rata_rata_transaksi'=>count($penjualan) ? (int)round($totalPenjualan/count($penjualan)) : 0,
            'poin_diterbitkan'=>(int)array_sum(array_column($penjualan,'poin_didapat')),
            'poin_beredar'=>(int)($db->table('users')->selectSum('poin')->where('role','member')->get()->getRowArray()['poin'] ?? 0),
            'poin_masuk'=>(int)array_sum(array_map(static fn($r)=>$r['tipe']==='redeem' ? 0 : (int)$r['jumlah_poin'],$poin)),
            'poin_keluar'=>(int)array_sum(array_map(static fn($r)=>$r['tipe']==='redeem' ? (int)$r['jumlah_poin'] : 0,$poin)),
            'voucher_per_status'=>$voucherPerStatus,
        ];

        if($this->request->getGet('format')==='csv'){
            $type=in_array($this->request->getGet('type'),['penjualan','pelanggan','point','voucher'],true)
                ? $this->request->getGet('type') : 'penjualan';
            return $this->csvLaporan($type,$dari,$sampai,$penjualan,$pelanggan,$poin,$voucher);
        }
        return view('crm/laporan',['title'=>'Laporan CRM Warung Bakso Gangsar','dari'=>$dari,'sampai'=>$sampai,
            'penjualan'=>$penjualan,'pelanggan'=>$pelanggan,'poin'=>$poin,'voucher'=>$voucher,
            'perMenu'=>$perMenu,'rekapHarian'=>$rekapHarian,'rekapBulanan'=>$rekapBulanan,'ringkasan'=>$ringkasan]);
    }

    private function csvLaporan(string $type,string $dari,string $sampai,array $penjualan,array $pelanggan,array $poin,array $voucher)
    {
        $rows=match($type){
            'pelanggan'=>array_merge([['Nama','No HP','Transaksi Periode','Total Pembelian Periode','Saldo Point','Transaksi Terakhir Periode']],
                array_map(static fn($r)=>[$r['nama'],$r['no_hp'] ?? '',$r['jumlah_transaksi'],$r['total_pembelian'],$r['poin'],$r['transaksi_terakhir'] ?? ''],$pelanggan)),
            'point'=>array_merge([['Tanggal','Pelanggan','Jenis','Point','Keterangan','Kode Transaksi']],
                array_map(static fn($r)=>[$r['created_at'],$r['nama_pelanggan'],$r['tipe'],$r['jumlah_poin'],$r['keterangan'],$r['kode_transaksi'] ?? ''],$poin)),
            'voucher'=>array_merge([['Kode','Pelanggan','Nilai','Min Belanja','Berlaku Sampai','Status','Kode Transaksi','Dibuat']],
                array_map(static fn($r)=>[$r['kode'],$r['nama_pelanggan'],$r['nilai'],$r['min_belanja'],$r['berlaku_sampai'],$r['status'],$r['kode_transaksi'] ?? '',$r['created_at']],$voucher)),
            default=>array_merge([['Kode','Tanggal','Pelanggan','Subtotal','Diskon Promo','Diskon Voucher','Total','Point']],
                array_map(static fn($r)=>[$r['kode'],$r['created_at'],$r['nama_pelanggan'],$r['subtotal'],$r['diskon_promo'],$r['diskon_voucher'],$r['total_bayar'],$r['poin_didapat']],$penjualan)),
        };
        $fh=fopen('php://temp','r+');
        fwrite($fh,"\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
        foreach($rows as $row) fputcsv($fh,$row);
        rewind($fh); $out=stream_get_contents($fh); fclose($fh);
        return $this->response->setHeader('Content-Type','text/csv; charset=UTF-8')
            ->setHeader('Content-Disposition','attachment; filename="laporan-'.$type.'-'.$dari.'-'.$sampai.'.csv"')
            ->setBody($out);
    }
}
