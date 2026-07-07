<?php

if (! function_exists('hitung_ppn')) {
    /**
     * PPN = 11% dari total harga pembelian (tidak termasuk ongkir).
     */
    function hitung_ppn(float $total_harga): float
    {
        return $total_harga * 0.11;
    }
}

if (! function_exists('hitung_biaya_admin')) {
    /**
     * Biaya admin berjenjang berdasarkan total harga pembelian:
     * - <= 20.000.000           : 0.6%
     * - 20.000.001 - 40.000.000 : 0.8%
     * - > 40.000.000            : 1.0%
     */
    function hitung_biaya_admin(float $total_harga): float
    {
        if ($total_harga <= 20000000) {
            $tarif = 0.006;
        } elseif ($total_harga <= 40000000) {
            $tarif = 0.008;
        } else {
            $tarif = 0.010;
        }

        return $total_harga * $tarif;
    }
}

if (! function_exists('daftar_voucher')) {
    /**
     * Single source of truth daftar voucher, dipakai server & dikirim ke JS.
     */
    function daftar_voucher(): array
    {
        return [
            'FLASH10'  => 0.10,
            'FLASH15'  => 0.15,
            'MEMBER20' => 0.20,
        ];
    }
}

if (! function_exists('hitung_diskon_voucher')) {
    /**
     * Diskon voucher dihitung dari total harga pembelian
     * (sebelum PPN dan biaya admin). Kode tidak valid -> diskon 0.
     */
    function hitung_diskon_voucher(float $total_harga, ?string $voucher_code): float
    {
        $code    = strtoupper(trim((string) $voucher_code));
        $voucher = daftar_voucher();

        if ($code === '' || ! isset($voucher[$code])) {
            return 0.0;
        }

        return $total_harga * $voucher[$code];
    }
}

if (! function_exists('voucher_valid')) {
    function voucher_valid(?string $voucher_code): bool
    {
        $code    = strtoupper(trim((string) $voucher_code));
        $voucher = daftar_voucher();

        return $code !== '' && isset($voucher[$code]);
    }
}