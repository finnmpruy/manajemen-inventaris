<?php

namespace App\Support;

use App\Models\MutasiStok;
use App\Models\Pengadaan;
use App\Models\Pesanan;
use Illuminate\Support\Str;

class IdGenerator
{
    public static function mutasiId(): string
    {
        $prefix = 'MUT-' . date('Ymd') . '-';

        do {
            $id = $prefix . strtoupper(Str::random(6));
        } while (MutasiStok::where('id_mutasi', $id)->exists());

        return $id;
    }

    /**
     * @return array{id_pengadaan: string, nomor_po: string}
     */
    public static function pengadaanPair(string $tanggalPengadaan): array
    {
        $tanggal = date('Ymd', strtotime($tanggalPengadaan));
        $prefix = 'PGD-' . $tanggal . '-';

        $maxNumber = Pengadaan::where('id_pengadaan', 'like', $prefix . '%')
            ->pluck('id_pengadaan')
            ->map(function (string $id) use ($prefix): int {
                $suffix = substr($id, strlen($prefix));
                return ctype_digit($suffix) ? (int) $suffix : 0;
            })
            ->max() ?? 0;

        $next = $maxNumber + 1;
        do {
            $seq = str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $idPengadaan = $prefix . $seq;
            $next++;
        } while (Pengadaan::where('id_pengadaan', $idPengadaan)->exists());

        return [
            'id_pengadaan' => $idPengadaan,
            'nomor_po' => 'PO-' . $tanggal . '-' . $seq,
        ];
    }

    public static function pesananId(): string
    {
        $maxNumber = Pesanan::where('id_pesanan', 'like', 'ORD-%')
            ->pluck('id_pesanan')
            ->map(function (string $id): int {
                $suffix = substr($id, 4);
                return ctype_digit($suffix) ? (int) $suffix : 0;
            })
            ->max() ?? 0;

        $next = $maxNumber + 1;
        do {
            $idPesanan = 'ORD-' . str_pad((string) $next, 3, '0', STR_PAD_LEFT);
            $next++;
        } while (Pesanan::where('id_pesanan', $idPesanan)->exists());

        return $idPesanan;
    }
}
