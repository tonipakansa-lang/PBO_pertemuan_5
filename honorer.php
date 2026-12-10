<?php

declare(strict_types=1);

require_once 'Pegawai.php';

class Honorer extends Pegawai
{
    private int $jamKerja;
    private float $tarifPerJam;

    public function __construct(
        string $nama,
        int $jamKerja,
        float $tarifPerJam
    ) {
        parent::__construct($nama, 0);
        $this->jamKerja = $jamKerja;
        $this->tarifPerJam = $tarifPerJam;
    }

    public function hitungGaji(): float
    {
        return $this->jamKerja * $this->tarifPerJam;
    }
}
