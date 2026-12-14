<?php
use App\Libraries\CrmWarungService;
use CodeIgniter\Test\CIUnitTestCase;
/** @internal */
final class CrmWarungLogicTest extends CIUnitTestCase
{
    public function testDiskonPersenMenu(): void
    {
        $promo=['tipe'=>'persen','nilai'=>20];
        $this->assertSame(5000,CrmWarungService::hitungDiskon(25000,$promo));
        $this->assertSame(20000,CrmWarungService::hargaPromo(25000,$promo));
    }
    public function testDiskonNominalTidakMelebihiHarga(): void
    {
        $this->assertSame(5000,CrmWarungService::hitungDiskon(5000,['tipe'=>'nominal','nilai'=>10000]));
        $this->assertSame(0,CrmWarungService::hargaPromo(5000,['tipe'=>'nominal','nilai'=>10000]));
    }
    public function testPoinSatuPerSepuluhRibu(): void
    {
        $this->assertSame(0,CrmWarungService::poinDariTotal(9999,10000));
        $this->assertSame(1,CrmWarungService::poinDariTotal(10000,10000));
        $this->assertSame(4,CrmWarungService::poinDariTotal(45000,10000));
    }
}
