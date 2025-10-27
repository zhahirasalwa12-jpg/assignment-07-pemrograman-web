<?php
/*
💵 Soal 2 (Versi 2): Menghitung Pecahan Uang
   Jumlah uang: Rp 1.575.250,-
   Pecahan yang tersedia: 100.000, 50.000, 20.000, 5.000, 100, 50
*/

$jumlah_uang = 1575250; // total uang yang akan dipecah

// Variabel untuk menyimpan jumlah tiap pecahan
$pecahan100k = 0; // Rp 100.000
$pecahan50k  = 0; // Rp 50.000
$pecahan20k  = 0; // Rp 20.000
$pecahan5k   = 0; // Rp 5.000
$pecahan100  = 0; // Rp 100
$pecahan50   = 0; // Rp 50

// Variabel sementara untuk menyimpan sisa pembagian
$sisa = $jumlah_uang;

// Hitung jumlah masing-masing pecahan
$pecahan100k = floor($sisa / 100000);
$sisa = $sisa % 100000;

$pecahan50k = floor($sisa / 50000);
$sisa = $sisa % 50000;

$pecahan20k = floor($sisa / 20000);
$sisa = $sisa % 20000;

$pecahan5k = floor($sisa / 5000);
$sisa = $sisa % 5000;

$pecahan100 = floor($sisa / 100);
$sisa = $sisa % 100;

$pecahan50 = floor($sisa / 50);
$sisa = $sisa % 50;

// Tampilkan hasil
echo "<h2>💰 Menghitung Pecahan Uang</h2>";
echo "Jumlah uang: Rp " . number_format($jumlah_uang, 0, ',', '.') . "<br>";
echo "------------------------------------------<br>";

echo "Rp 100.000 : <b>$pecahan100k</b> lembar<br>";
echo "Rp 50.000  : <b>$pecahan50k</b> lembar<br>";
echo "Rp 20.000  : <b>$pecahan20k</b> lembar<br>";
echo "Rp 5.000   : <b>$pecahan5k</b> lembar<br>";
echo "Rp 100     : <b>$pecahan100</b> keping<br>";
echo "Rp 50      : <b>$pecahan50</b> keping<br>";
echo "<hr>";
echo "Sisa uang yang tidak dapat dipecah: <b>Rp $sisa</b>";
?>
