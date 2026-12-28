<?php

namespace Tests\Feature;

use App\Models\MutasiStok;
use App\Models\Pengadaan;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AppRegressionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $supervisor;
    private User $vendorUser;
    private User $pelanggan;
    private Produk $produk;
    private Vendor $vendor1;
    private Vendor $vendor2;

    protected function setUp(): void
    {
        parent::setUp();

        $this->vendor1 = Vendor::create([
            'id_vendor' => 'VND-001',
            'nama_vendor' => 'PT Mitra Satu',
            'alamat' => 'Cikarang',
            'kontak' => '021-111111',
            'profil_katalog' => 'Valve',
        ]);

        $this->vendor2 = Vendor::create([
            'id_vendor' => 'VND-002',
            'nama_vendor' => 'PT Vendor Lain',
            'alamat' => 'Bekasi',
            'kontak' => '021-222222',
            'profil_katalog' => 'Pipe',
        ]);

        $this->admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
        ]);

        $this->supervisor = User::create([
            'name' => 'Supervisor Test',
            'email' => 'supervisor@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Supervisor',
        ]);

        $this->vendorUser = User::create([
            'name' => 'Vendor Test',
            'email' => 'vendor@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Vendor',
            'id_vendor' => $this->vendor1->id_vendor,
        ]);

        $this->pelanggan = User::create([
            'name' => 'Pelanggan Test',
            'email' => 'pelanggan@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Pelanggan',
        ]);

        $this->produk = Produk::create([
            'id_produk' => 'PRD-001',
            'nama_produk' => 'Valve Industri ANSI 300',
            'kategori' => 'Mechanical',
            'spesifikasi' => 'Carbon Steel',
            'harga' => 1500000,
            'stok' => 5,
            'stok_minimum' => 10,
        ]);
    }

    public function test_user_create_respects_role_fillable(): void
    {
        $user = User::create([
            'name' => 'Klien Baru',
            'email' => 'klienbaru@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Pelanggan',
        ]);

        $this->assertSame('Pelanggan', $user->fresh()->role);
    }

    public function test_rbac_returns_403_without_logging_out_and_login_redirects_authenticated_user(): void
    {
        $this->actingAs($this->vendorUser)
            ->get(route('admin.dashboard'))
            ->assertStatus(403);

        $this->assertAuthenticatedAs($this->vendorUser);

        $this->actingAs($this->admin)
            ->get(route('pelanggan.dashboard'))
            ->assertStatus(403);

        $this->assertAuthenticatedAs($this->admin);

        $this->actingAs($this->supervisor)
            ->get(route('login'))
            ->assertRedirect(route('supervisor.dashboard'));
    }

    public function test_mutasi_keluar_exceeding_stock_returns_validation_error(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.mutasi.store'), [
                'id_produk' => 'PRD-001',
                'jenis_mutasi' => 'Keluar',
                'jumlah' => 999,
            ])
            ->assertSessionHasErrors('jumlah');

        $this->assertSame(5, $this->produk->fresh()->stok);
        $this->assertSame(0, MutasiStok::count());
    }

    public function test_mutasi_penyesuaian_allows_zero_stock(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.mutasi.store'), [
                'id_produk' => 'PRD-001',
                'jenis_mutasi' => 'Penyesuaian',
                'jumlah' => 0,
                'keterangan' => 'Opname stok habis',
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(0, $this->produk->fresh()->stok);
        $this->assertSame(1, MutasiStok::count());
    }

    public function test_supervisor_cannot_modify_already_processed_po(): void
    {
        $pgd = Pengadaan::create([
            'id_pengadaan' => 'PGD-20261228-001',
            'id_vendor' => 'VND-001',
            'id_produk' => 'PRD-001',
            'jumlah' => 10,
            'tanggal_pengadaan' => '2026-12-28',
            'status_persetujuan' => 'Approved',
            'nomor_po' => 'PO-20261228-001',
            'status_po' => 'Completed',
            'status_pembayaran' => 'Unpaid',
            'status_penerimaan' => 'Diterima',
        ]);

        $this->actingAs($this->supervisor)
            ->put(route('supervisor.approval.update', $pgd->id_pengadaan), [
                'status_persetujuan' => 'Rejected',
            ])
            ->assertSessionHasErrors('status_persetujuan');

        $this->assertSame('Approved', $pgd->fresh()->status_persetujuan);
    }

    public function test_vendor_cannot_overwrite_received_po_or_access_other_vendor_po(): void
    {
        $receivedPo = Pengadaan::create([
            'id_pengadaan' => 'PGD-20261228-002',
            'id_vendor' => 'VND-001',
            'id_produk' => 'PRD-001',
            'jumlah' => 10,
            'tanggal_pengadaan' => '2026-12-28',
            'status_persetujuan' => 'Approved',
            'nomor_po' => 'PO-20261228-002',
            'status_po' => 'Completed',
            'surat_jalan' => 'SJ-ASLI',
            'faktur' => 'FAK-ASLI',
            'status_pembayaran' => 'Unpaid',
            'status_penerimaan' => 'Diterima',
        ]);

        $this->actingAs($this->vendorUser)
            ->put(route('vendor.pengadaan.update', $receivedPo->id_pengadaan), [
                'status_po' => 'Confirmed',
                'surat_jalan' => 'SJ-TIMPA',
            ])
            ->assertSessionHasErrors('status_po');

        $receivedPo->refresh();
        $this->assertSame('Completed', $receivedPo->status_po);
        $this->assertSame('SJ-ASLI', $receivedPo->surat_jalan);

        $completedNotReceived = Pengadaan::create([
            'id_pengadaan' => 'PGD-20261228-003',
            'id_vendor' => 'VND-001',
            'id_produk' => 'PRD-001',
            'jumlah' => 5,
            'tanggal_pengadaan' => '2026-12-28',
            'status_persetujuan' => 'Approved',
            'nomor_po' => 'PO-20261228-003',
            'status_po' => 'Completed',
            'status_pembayaran' => 'Unpaid',
            'status_penerimaan' => 'Belum Diterima',
        ]);

        $this->actingAs($this->vendorUser)
            ->put(route('vendor.pengadaan.update', $completedNotReceived->id_pengadaan), [
                'status_po' => 'Confirmed',
            ])
            ->assertSessionHasErrors('status_po');

        $otherVendorPo = Pengadaan::create([
            'id_pengadaan' => 'PGD-20261228-004',
            'id_vendor' => 'VND-002',
            'id_produk' => 'PRD-001',
            'jumlah' => 5,
            'tanggal_pengadaan' => '2026-12-28',
            'status_persetujuan' => 'Approved',
            'nomor_po' => 'PO-20261228-004',
            'status_po' => 'Sent',
            'status_pembayaran' => 'Unpaid',
            'status_penerimaan' => 'Belum Diterima',
        ]);

        $this->actingAs($this->vendorUser)
            ->get(route('vendor.pengadaan.index'))
            ->assertDontSee('PGD-20261228-004');

        $this->actingAs($this->vendorUser)
            ->put(route('vendor.pengadaan.update', $otherVendorPo->id_pengadaan), [
                'status_po' => 'Completed',
            ])
            ->assertStatus(403);
    }

    public function test_produk_validation_max_20_protected_delete_and_stock_edit_logs_mutasi(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.produk.store'), [
                'id_produk' => 'PRD-123456789012345678901', // 25 chars
                'nama_produk' => 'Panjang',
                'kategori' => 'Test',
                'harga' => 10000,
                'stok' => 1,
                'stok_minimum' => 0,
            ])
            ->assertSessionHasErrors('id_produk');

        // Edit stok harus mencatat mutasi Penyesuaian
        $this->actingAs($this->admin)
            ->put(route('admin.produk.update', 'PRD-001'), [
                'nama_produk' => $this->produk->nama_produk,
                'kategori' => $this->produk->kategori,
                'harga' => $this->produk->harga,
                'stok' => 25,
                'stok_minimum' => $this->produk->stok_minimum,
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(25, $this->produk->fresh()->stok);
        $this->assertSame(1, MutasiStok::where('id_produk', 'PRD-001')->where('jenis_mutasi', 'Penyesuaian')->count());

        Pesanan::create([
            'id_pesanan' => 'ORD-001',
            'user_id' => $this->pelanggan->id,
            'id_produk' => 'PRD-001',
            'jumlah' => 2,
            'total_harga' => 3000000,
            'tanggal_pesanan' => '2026-12-28',
            'status_pesanan' => 'Approved',
        ]);

        // Hapus harus ditolak dan seluruh riwayat tetap utuh
        $this->actingAs($this->admin)
            ->delete(route('admin.produk.destroy', 'PRD-001'))
            ->assertSessionHasErrors();

        $this->assertNotNull(Produk::find('PRD-001'));
        $this->assertSame(1, MutasiStok::count());
        $this->assertSame(1, Pesanan::count());
    }

    public function test_id_generators_do_not_collide_after_deletion_or_past_999(): void
    {
        $p1 = Pengadaan::create([
            'id_pengadaan' => 'PGD-20261228-001',
            'id_vendor' => 'VND-001',
            'id_produk' => 'PRD-001',
            'jumlah' => 5,
            'tanggal_pengadaan' => '2026-12-28',
            'status_persetujuan' => 'Pending',
            'nomor_po' => 'PO-20261228-001',
            'status_po' => 'Draft',
            'status_pembayaran' => 'Unpaid',
            'status_penerimaan' => 'Belum Diterima',
        ]);
        Pengadaan::create([
            'id_pengadaan' => 'PGD-20261228-002',
            'id_vendor' => 'VND-001',
            'id_produk' => 'PRD-001',
            'jumlah' => 5,
            'tanggal_pengadaan' => '2026-12-28',
            'status_persetujuan' => 'Pending',
            'nomor_po' => 'PO-20261228-002',
            'status_po' => 'Draft',
            'status_pembayaran' => 'Unpaid',
            'status_penerimaan' => 'Belum Diterima',
        ]);
        $p1->delete();

        $this->actingAs($this->admin)
            ->post(route('admin.pengadaan.store'), [
                'id_vendor' => 'VND-001',
                'id_produk' => 'PRD-001',
                'jumlah' => 10,
                'tanggal_pengadaan' => '2026-12-28',
            ])
            ->assertRedirect(route('admin.pengadaan.index'))
            ->assertSessionHasNoErrors();

        $this->assertNotNull(Pengadaan::find('PGD-20261228-003'));

        Pesanan::create([
            'id_pesanan' => 'ORD-999',
            'user_id' => $this->pelanggan->id,
            'id_produk' => 'PRD-001',
            'jumlah' => 1,
            'total_harga' => 1500000,
            'tanggal_pesanan' => '2026-12-28',
            'status_pesanan' => 'Pending',
        ]);
        Pesanan::create([
            'id_pesanan' => 'ORD-1000',
            'user_id' => $this->pelanggan->id,
            'id_produk' => 'PRD-001',
            'jumlah' => 1,
            'total_harga' => 1500000,
            'tanggal_pesanan' => '2026-12-28',
            'status_pesanan' => 'Pending',
        ]);

        $produkAman = Produk::create([
            'id_produk' => 'PRD-AMAN',
            'nama_produk' => 'Flange Steel Aman',
            'kategori' => 'Mechanical',
            'spesifikasi' => 'Carbon Steel',
            'harga' => 1500000,
            'stok' => 20,
            'stok_minimum' => 10,
        ]);

        $this->actingAs($this->pelanggan)
            ->post(route('pelanggan.pesanan.store'), [
                'id_produk' => $produkAman->id_produk,
                'jumlah' => 1,
            ])
            ->assertRedirect(route('pelanggan.dashboard'))
            ->assertSessionHasNoErrors();

        $this->assertNotNull(Pesanan::find('ORD-1001'));
    }

    public function test_pesanan_shipped_and_pengadaan_mark_paid_workflows(): void
    {
        $this->produk->update(['stok' => 20, 'stok_minimum' => 10]);

        $this->actingAs($this->pelanggan)
            ->post(route('pelanggan.pesanan.store'), [
                'id_produk' => 'PRD-001',
                'jumlah' => 2,
            ])
            ->assertSessionHasNoErrors();

        $pesanan = Pesanan::firstOrFail();

        $this->actingAs($this->admin)
            ->put(route('admin.pesanan.update', $pesanan->id_pesanan), ['status_pesanan' => 'Approved'])
            ->assertSessionHasNoErrors();

        $this->actingAs($this->admin)
            ->put(route('admin.pesanan.update', $pesanan->id_pesanan), ['status_pesanan' => 'Shipped'])
            ->assertSessionHasNoErrors();

        $this->assertSame('Shipped', $pesanan->fresh()->status_pesanan);
        $this->assertSame(18, $this->produk->fresh()->stok);

        $pgd = Pengadaan::create([
            'id_pengadaan' => 'PGD-20261228-010',
            'id_vendor' => 'VND-001',
            'id_produk' => 'PRD-001',
            'jumlah' => 10,
            'tanggal_pengadaan' => '2026-12-28',
            'status_persetujuan' => 'Approved',
            'nomor_po' => 'PO-20261228-010',
            'status_po' => 'Completed',
            'status_pembayaran' => 'Unpaid',
            'status_penerimaan' => 'Diterima',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.pengadaan.bayar', $pgd->id_pengadaan))
            ->assertRedirect(route('admin.pengadaan.index'))
            ->assertSessionHasNoErrors();

        $this->assertSame('Paid', $pgd->fresh()->status_pembayaran);
    }

    public function test_pelanggan_cannot_see_or_order_products_at_or_below_minimum_stock(): void
    {
        $produkTepatMin = Produk::create([
            'id_produk' => 'PRD-MIN',
            'nama_produk' => 'Produk Tepat Minimum',
            'kategori' => 'Mechanical',
            'harga' => 100000,
            'stok' => 10,
            'stok_minimum' => 10,
        ]);

        $produkHabis = Produk::create([
            'id_produk' => 'PRD-HABIS',
            'nama_produk' => 'Produk Habis',
            'kategori' => 'Mechanical',
            'harga' => 100000,
            'stok' => 0,
            'stok_minimum' => 0,
        ]);

        $produkAman = Produk::create([
            'id_produk' => 'PRD-AMAN',
            'nama_produk' => 'Produk Stok Aman',
            'kategori' => 'Mechanical',
            'harga' => 100000,
            'stok' => 11,
            'stok_minimum' => 10,
        ]);

        // Dashboard pelanggan hanya menampilkan produk dengan stok > stok_minimum (dan > 0)
        $this->actingAs($this->pelanggan)
            ->get(route('pelanggan.dashboard'))
            ->assertOk()
            ->assertSee($produkAman->id_produk)
            ->assertDontSee($this->produk->id_produk) // stok 5 <= min 10
            ->assertDontSee($produkTepatMin->id_produk) // stok 10 <= min 10
            ->assertDontSee($produkHabis->id_produk) // stok 0
            ->assertDontSee('Stok Minimum');

        // Pengajuan pesanan langsung ke endpoint juga ditolak untuk produk stok minimum / habis
        foreach ([$this->produk, $produkTepatMin, $produkHabis] as $blocked) {
            $this->actingAs($this->pelanggan)
                ->post(route('pelanggan.pesanan.store'), [
                    'id_produk' => $blocked->id_produk,
                    'jumlah' => 1,
                ])
                ->assertSessionHasErrors('jumlah');
        }

        $this->assertSame(0, Pesanan::count());

        // Produk dengan stok > stok_minimum tetap bisa dipesan
        $this->actingAs($this->pelanggan)
            ->post(route('pelanggan.pesanan.store'), [
                'id_produk' => $produkAman->id_produk,
                'jumlah' => 1,
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame(1, Pesanan::count());
    }
}
