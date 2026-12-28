<?php

namespace Tests\Feature;

use App\Models\MutasiStok;
use App\Models\Pengadaan;
use App\Models\Produk;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PengadaanPenerimaanTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $supervisor;
    private User $vendorUser;
    private Produk $produk;
    private Vendor $vendor;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::forceCreate([
            'name' => 'Admin Logistik',
            'email' => 'admin@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Admin',
        ]);

        $this->supervisor = User::forceCreate([
            'name' => 'Supervisor Rekayasa',
            'email' => 'supervisor@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Supervisor',
        ]);

        $this->produk = Produk::create([
            'id_produk' => 'PRD-001',
            'nama_produk' => 'Valve Industri ANSI 300',
            'kategori' => 'Mechanical',
            'spesifikasi' => 'Carbon Steel',
            'harga' => 1500000,
            'stok' => 8,
            'stok_minimum' => 10,
        ]);

        $this->vendor = Vendor::create([
            'id_vendor' => 'VND-001',
            'nama_vendor' => 'PT Mitra Teknik Mandiri',
            'alamat' => 'Cikarang',
            'kontak' => '021-5558899',
            'profil_katalog' => 'Valve',
        ]);

        $this->vendorUser = User::forceCreate([
            'name' => 'Supplier Mitra',
            'email' => 'vendor@test.com',
            'password' => Hash::make('password123'),
            'role' => 'Vendor',
            'id_vendor' => $this->vendor->id_vendor,
        ]);
    }

    public function test_full_po_approval_vendor_documents_and_goods_receiving_updates_stock(): void
    {
        $this->actingAs($this->admin)->post(route('admin.pengadaan.store'), [
            'id_vendor' => $this->vendor->id_vendor,
            'id_produk' => $this->produk->id_produk,
            'jumlah' => 15,
            'tanggal_pengadaan' => '2026-12-13',
        ])->assertRedirect(route('admin.pengadaan.index'));

        $pengadaan = Pengadaan::firstOrFail();
        $this->assertSame('Pending', $pengadaan->status_persetujuan);
        $this->assertSame('Draft', $pengadaan->status_po);
        $this->assertSame('Belum Diterima', $pengadaan->status_penerimaan);

        $this->actingAs($this->supervisor)->put(route('supervisor.approval.update', $pengadaan->id_pengadaan), [
            'status_persetujuan' => 'Approved',
        ])->assertSessionHasNoErrors();

        $pengadaan->refresh();
        $this->assertSame('Approved', $pengadaan->status_persetujuan);
        $this->assertSame('Sent', $pengadaan->status_po);

        $this->actingAs($this->vendorUser)->put(route('vendor.pengadaan.update', $pengadaan->id_pengadaan), [
            'status_po' => 'Completed',
            'surat_jalan' => 'SJ-2026-001',
            'faktur' => 'FAK-2026-001',
        ])->assertSessionHasNoErrors();

        $pengadaan->refresh();
        $this->assertSame('Completed', $pengadaan->status_po);
        $this->assertSame('SJ-2026-001', $pengadaan->surat_jalan);
        $this->assertSame('FAK-2026-001', $pengadaan->faktur);

        $this->actingAs($this->admin)->post(route('admin.pengadaan.receive', $pengadaan->id_pengadaan))
            ->assertRedirect(route('admin.pengadaan.index'))
            ->assertSessionHasNoErrors();

        $pengadaan->refresh();
        $this->produk->refresh();

        $this->assertSame('Diterima', $pengadaan->status_penerimaan);
        $this->assertSame('Admin Logistik', $pengadaan->penerima);
        $this->assertNotNull($pengadaan->tanggal_diterima);
        $this->assertSame(23, $this->produk->stok);

        $mutasi = MutasiStok::firstOrFail();
        $this->assertSame('Masuk', $mutasi->jenis_mutasi);
        $this->assertSame(15, $mutasi->jumlah);
        $this->assertStringContainsString('SJ-2026-001', $mutasi->keterangan);

        // Double receiving must be rejected without incrementing stock again
        $this->actingAs($this->admin)->post(route('admin.pengadaan.receive', $pengadaan->id_pengadaan))
            ->assertSessionHasErrors('penerimaan');
        $this->assertSame(23, $this->produk->fresh()->stok);
    }

    public function test_vendor_cannot_confirm_unapproved_po_and_admin_cannot_receive_incomplete_po(): void
    {
        $pengadaan = Pengadaan::create([
            'id_pengadaan' => 'PGD-20261213-001',
            'id_vendor' => $this->vendor->id_vendor,
            'id_produk' => $this->produk->id_produk,
            'jumlah' => 5,
            'tanggal_pengadaan' => '2026-12-13',
            'status_persetujuan' => 'Rejected',
            'nomor_po' => 'PO-20261213-001',
            'status_po' => 'Draft',
            'status_pembayaran' => 'Unpaid',
            'status_penerimaan' => 'Belum Diterima',
        ]);

        $this->actingAs($this->vendorUser)->put(route('vendor.pengadaan.update', $pengadaan->id_pengadaan), [
            'status_po' => 'Completed',
            'surat_jalan' => 'SJ-999',
            'faktur' => 'FAK-999',
        ])->assertSessionHasErrors('status_po');

        $this->actingAs($this->admin)->post(route('admin.pengadaan.receive', $pengadaan->id_pengadaan))
            ->assertSessionHasErrors('penerimaan');

        $this->assertSame(8, $this->produk->fresh()->stok);
    }
}
