<?php

use App\Models\PesananModel;
use App\Models\UserModel;
use CodeIgniter\Test\CIUnitTestCase;

/**
 * @internal
 */
final class CrmLogicTest extends CIUnitTestCase
{
    public function testHitungTierSesuaiAkumulasiBelanja(): void
    {
        $this->assertSame('Bronze', UserModel::hitungTier(0));
        $this->assertSame('Bronze', UserModel::hitungTier(499999));
        $this->assertSame('Silver', UserModel::hitungTier(500000));
        $this->assertSame('Gold', UserModel::hitungTier(2000000));
        $this->assertSame('Platinum', UserModel::hitungTier(5000000));
    }

    public function testMultiplierTier(): void
    {
        $this->assertSame(1.0, UserModel::getMultiplierTier('Bronze'));
        $this->assertSame(1.25, UserModel::getMultiplierTier('Silver'));
        $this->assertSame(1.5, UserModel::getMultiplierTier('Gold'));
        $this->assertSame(2.0, UserModel::getMultiplierTier('Platinum'));
    }

    public function testNilaiTukarPoinKonstanta(): void
    {
        $this->assertSame(10, PesananModel::NILAI_TUKAR_POIN);
    }
}
