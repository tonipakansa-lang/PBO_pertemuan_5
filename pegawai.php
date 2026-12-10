<?php

declare(strict_types=1);

abstract class Pegawai
{
    protected string $nama;
    protected float $gajiPokok;

    public function __construct(string $nama, float $gajiPokok)
    {
        $this->nama = $nama;
        $this->gajiPokok = $gajiPokok;
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }

    final public function info(): string
    {
        return "Nama: {$this->nama}\n"
            . "Jabatan: " . static::class . "\n"
            . "Total Gaji: Rp "
            . number_format($this->hitungGaji(), 0, ',', '.');
    }
}

// Contoh override yang tidak diperbolehkan:
// class PegawaiBaru extends Pegawai
// {
//     public function info(): string
//     {
//         return "Info pegawai";
//     }
// }
//
// Error: Cannot override final method Pegawai::info()
