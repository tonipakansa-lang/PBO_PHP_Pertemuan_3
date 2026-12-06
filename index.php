<?php

declare(strict_types=1);

require_once 'Rekening.php';
require_once 'Siswa.php';

// =====================================
// 1. PENGUJIAN CLASS REKENING
// =====================================

echo "===== DATA REKENING =====\n";

$rekening1 = new Rekening("001", "Toni Pakansa", 1000000);
$rekening2 = new Rekening("002", "Andi Saputra", 500000);

echo "Pemilik rekening 1: " . $rekening1->getPemilik() . "\n";
echo "Saldo awal: Rp " . number_format(
    $rekening1->getSaldo(), 0, ',', '.'
) . "\n";

echo "\n===== PROSES TRANSFER =====\n";

if ($rekening1->transfer($rekening2, 200000)) {
    echo "Transfer berhasil!\n";
} else {
    echo "Transfer gagal!\n";
}

echo "\n===== SALDO SETELAH TRANSFER =====\n";

echo $rekening1->getPemilik() . ": Rp "
    . number_format($rekening1->getSaldo(), 0, ',', '.') . "\n";

echo $rekening2->getPemilik() . ": Rp "
    . number_format($rekening2->getSaldo(), 0, ',', '.') . "\n";

// Menampilkan riwayat transaksi

echo "\n===== RIWAYAT TRANSAKSI =====\n";

foreach ($rekening1->getRiwayat() as $riwayat) {
    echo "- " . $riwayat . "\n";
}

echo "\n===== RIWAYAT PENERIMA =====\n";

foreach ($rekening2->getRiwayat() as $riwayat) {
    echo "- " . $riwayat . "\n";
}


// =====================================
// 2. PENGUJIAN CLASS SISWA
// =====================================

echo "\n===== DATA SISWA =====\n";

$siswa = new Siswa();

$siswa->setNama("Toni Pakansa");
$siswa->setNilai(90);

echo "Nama siswa: " . $siswa->getNama() . "\n";
echo "Nilai siswa: " . $siswa->getNilai() . "\n";

// Pengujian validasi

echo "\n===== PENGUJIAN VALIDASI =====\n";

$siswa->setNama("");
$siswa->setNilai(150);

echo "Nama saat ini: " . $siswa->getNama() . "\n";
echo "Nilai saat ini: " . $siswa->getNilai() . "\n";


// =====================================
// 3. CONTOH AKSES ILEGAL
// =====================================

// Contoh ilegal 1:
// $rekening1->saldo = 5000000;
// Error: Cannot access private property Rekening::$saldo

// Contoh ilegal 2:
// $siswa->nilai = 100;
// Error: Cannot access private property Siswa::$nilai

?>
