<?php
/*
    💰 Soal 1 (Versi 2): Menghitung Saldo Akhir Tabungan
    - Saldo awal : Rp 1.000.000
    - Suku bunga : 0,25% per bulan
    - Lama menabung : 11 bulan
*/

$saldo_awal = 1000000;
$bunga_per_bulan = 0.0025; // 0,25% per bulan
$lama_bulan = 11;

// Hitung total bunga dan saldo akhir
$bunga_total = $saldo_awal * $bunga_per_bulan * $lama_bulan;
$saldo_akhir = $saldo_awal + $bunga_total;

// Tampilkan hasil perhitungan
echo "<h2>Perhitungan Saldo Akhir Tabungan</h2>";
echo "<p>Saldo awal : Rp. " . number_format($saldo_awal, 0, ',', '.') . "</p>";
echo "<p>Bunga per bulan : " . ($bunga_per_bulan * 100) . "%</p>";
echo "<p>Lama menabung : $lama_bulan bulan</p>";
echo "<hr>";
echo "<p>Total bunga yang didapat : <b>Rp. " . number_format($bunga_total, 0, ',', '.') . "</b></p>";
echo "<p>Saldo akhir setelah $lama_bulan bulan : <b>Rp. " . number_format($saldo_akhir, 0, ',', '.') . "</b></p>";
?>
