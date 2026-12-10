<?php

declare(strict_types=1);

require_once 'Pegawai.php';
require_once 'Guru.php';
require_once 'Staf.php';
require_once 'Honorer.php';
require_once 'Sekolah.php';

// Membuat objek sekolah
$sekolah = new Sekolah();

// Membuat objek pegawai
$guru = new Guru("Toni Pakansa", 4000000, 1000000);
$staf = new Staf("Andi Saputra", 3500000, 750000);
$honorer = new Honorer("Budi Santoso", 80, 25000);

// Menambahkan pegawai ke sekolah
$sekolah->tambahPegawai($guru);
$sekolah->tambahPegawai($staf);
$sekolah->tambahPegawai($honorer);

// Menampilkan data pegawai
echo "===== DAFTAR PEGAWAI SEKOLAH =====\n";

$sekolah->tampilkanPegawai();

// Menampilkan total gaji
echo "\n===== TOTAL GAJI SELURUH PEGAWAI =====\n";

echo "Total Gaji: Rp "
    . number_format($sekolah->totalGaji(), 0, ',', '.')
    . "\n";

?>
