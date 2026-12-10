<?php

declare(strict_types=1);

require_once 'Pegawai.php';

class Guru extends Pegawai
{
    private float $tunjangan;

    public function __construct(
        string $nama,
        float $gajiPokok,
        float $tunjangan
    ) {
        parent::__construct($nama, $gajiPokok);
        $this->tunjangan = $tunjangan;
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjangan;
    }
}
