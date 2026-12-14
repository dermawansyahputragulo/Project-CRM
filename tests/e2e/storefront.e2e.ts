import { test, expect, credentials } from 'e2e';

test.describe('DMBotzZfront & CRM', () => {
  test('displays navbar controls, hero, 4-grid catalog, about, and social footer', async ({ app, screen }) => {
    await app.open('/');

    await expect(screen.getByRole('banner').getByRole('link', { name: /DMBotzZ/i })).toBeVisible();
    await expect(screen.getByRole('link', { name: 'Login' })).toBeVisible();
    await expect(screen.getByRole('link', { name: 'Daftar Member' })).toBeVisible();
    await expect(screen.getByRole('button', { name: 'Keranjang belanja' })).toBeVisible();
    await expect(screen.getByRole('heading', { level: 1 })).toBeVisible();
    await expect(screen.getByRole('heading', { name: 'Produk Terbaru Kami' })).toBeVisible();
    await expect(screen.getByRole('heading', { name: /Lebih dari Sekadar Toko Online/i })).toBeVisible();
    await expect(screen.getByRole('link', { name: 'Instagram' })).toBeVisible();
    await expect(screen.getByRole('link', { name: 'WhatsApp' })).toBeVisible();
  });

  test('toggles dark and light mode from navbar button', async ({ app, screen }) => {
    await app.open('/');
    const toDark = screen.getByRole('button', { name: 'Aktifkan mode gelap' });
    await toDark.waitFor();

    await toDark.tap();

    await expect(screen.getByRole('button', { name: 'Aktifkan mode terang' })).toBeVisible();
  });

  test('navigates to product detail and updates cart badge and dropdown', async ({ app, screen }) => {
    await app.open('/');
    await screen.getByRole('link', { name: /Lihat Produk/i }).first().tap();
    await screen.getByRole('button', { name: /Masukkan ke Keranjang/i }).waitFor();

    await screen.getByRole('button', { name: 'Tambah jumlah' }).tap();
    await screen.getByRole('button', { name: /Masukkan ke Keranjang/i }).tap();
    await screen.getByText('2').first().waitFor();
    await screen.getByRole('button', { name: 'Keranjang belanja' }).tap();

    await expect(screen.getByText(/Keranjang Belanja \(2\)/)).toBeVisible();
    await expect(screen.getByRole('link', { name: /Checkout Sekarang/i })).toBeVisible();
  });

  test('updates item quantity on checkout page', async ({ app, screen }) => {
    await app.open('/produk-detail/5');
    await screen.getByRole('button', { name: /Masukkan ke Keranjang/i }).tap();
    await screen.getByRole('link', { name: /Ke Halaman Checkout/i }).waitFor();
    await screen.getByRole('link', { name: /Ke Halaman Checkout/i }).tap();
    await screen.getByRole('heading', { name: /Keranjang & Checkout/i }).waitFor();

    await screen.getByRole('button', { name: 'Tambah jumlah item' }).first().tap();

    await expect(screen.getByText(/Rincian Produk \(2 item\)/)).toBeVisible();
  });

  test('removes the second item from checkout while keeping the first', async ({ app, screen }) => {
    await app.open('/produk-detail/5');
    await screen.getByRole('button', { name: /Masukkan ke Keranjang/i }).tap();
    await screen.getByRole('link', { name: /Ke Halaman Checkout/i }).waitFor();

    await app.open('/produk-detail/4');
    await screen.getByRole('button', { name: /Masukkan ke Keranjang/i }).tap();
    await screen.getByRole('link', { name: /Ke Halaman Checkout/i }).waitFor();

    await app.open('/checkout');
    await screen.getByRole('heading', { name: 'Jaket Hoodie Fleece' }).waitFor();

    // Act on the second item shown (Jaket Hoodie Fleece) and verify Kaos Kaki Katun Sport remains
    await screen.getByRole('button', { name: 'Hapus produk dari keranjang' }).nth(1).tap();

    await expect(screen.getByRole('heading', { name: 'Jaket Hoodie Fleece' })).toBeHidden();
    await expect(screen.getByRole('heading', { name: 'Kaos Kaki Katun Sport' })).toBeVisible();
  });

  test('applies promo coupon on checkout page', async ({ app, screen }) => {
    await app.open('/produk-detail/4');
    await screen.getByRole('button', { name: /Masukkan ke Keranjang/i }).tap();
    await screen.getByRole('link', { name: /Ke Halaman Checkout/i }).waitFor();
    await app.open('/checkout');
    await screen.getByLabel('Kode kupon').waitFor();

    await screen.getByLabel('Kode kupon').fill('WELCOME10');
    await screen.getByRole('button', { name: 'Terapkan' }).tap();

    await expect(screen.getByText(/Kupon WELCOME10 berhasil diterapkan!/i)).toBeVisible();
  });

  test('redirects guest to login page when submitting checkout', async ({ app, screen }) => {
    await app.open('/produk-detail/5');
    await screen.getByRole('button', { name: /Masukkan ke Keranjang/i }).tap();
    await screen.getByRole('link', { name: /Ke Halaman Checkout/i }).waitFor();
    await app.open('/checkout');
    await screen.getByLabel(/Nama Penerima/i).waitFor();

    await screen.getByLabel(/Nama Penerima/i).fill('Pelanggan Uji');
    await screen.getByLabel(/No\. HP/i).fill('081234567890');
    await screen.getByLabel(/Alamat Pengiriman/i).fill('Jl. Testing Raya No. 123, Jakarta');
    await screen.getByRole('button', { name: /Checkout & Login \/ Daftar Member/i }).tap();

    await expect(screen.getByRole('button', { name: 'Login' })).toBeVisible();
  });

  test('completes checkout with coupon, CRM points, and Transfer payment when logged in', async ({ app, screen }) => {
    const member = credentials.user('member');
    await app.open('/login');
    await screen.getByLabel('Username').fill(member.username);
    await screen.getByLabel('Password').fill(member.password);
    await screen.getByRole('button', { name: 'Login' }).tap();
    await screen.getByRole('heading', { level: 1 }).waitFor();

    await app.open('/produk-detail/4');
    await screen.getByRole('button', { name: /Masukkan ke Keranjang/i }).tap();
    await screen.getByRole('link', { name: /Ke Halaman Checkout/i }).waitFor();
    await app.open('/checkout');
    await screen.getByLabel('Kode kupon').waitFor();

    await screen.getByLabel('Kode kupon').fill('WELCOME10');
    await screen.getByRole('button', { name: 'Terapkan' }).tap();
    await screen.getByText(/Kupon WELCOME10 berhasil diterapkan!/i).waitFor();

    await screen.getByLabel(/Tukar Poin Belanja/i).tap();
    await screen.getByRole('radio', { name: /Transfer Bank/i }).tap();
    await screen.getByRole('button', { name: /Buat Pesanan Sekarang/i }).tap();

    await expect(screen.getByRole('heading', { name: 'Daftar Pesanan Saya' })).toBeVisible();
    await expect(screen.getByText(/INV-/).first()).toBeVisible();
  });
});
