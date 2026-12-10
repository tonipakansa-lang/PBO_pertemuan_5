<?php

declare(strict_types=1);

require_once 'Pegawai.php';

class Staf extends Pegawai
{
    private float $tunjanganBagian;

    public function __construct(
        string $nama,
        float $gajiPokok,
        float $tunjanganBagian
    ) {
        parent::__construct($nama, $gajiPokok);
        $this->tunjanganBagian = $tunjanganBagian;
    }

    public function hitungGaji(): float
    {
        return parent::hitungGaji() + $this->tunjanganBagian;
    }
}
