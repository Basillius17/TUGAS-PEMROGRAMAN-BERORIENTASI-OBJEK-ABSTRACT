<?php
require_once 'TransferBank.php';
require_once 'Ewallet.php';
require_once 'Qriss.php'; // Sekarang sudah aktif

// Inisialisasi Objek
$transfer = new TransferBank(100000);
$ewallet  = new EWallet(50000);
$qris     = new QRIS(75000); // Objek QRIS baru

// Menampilkan Output Transfer Bank
echo "<h3>Metode: Transfer Bank</h3>";
echo $transfer->prosesPembayaran();
echo "<br>";
echo $transfer->cetakStruk();
echo "<hr>";

// Menampilkan Output E-Wallet
echo "<h3>Metode: E-Wallet</h3>";
echo $ewallet->prosesPembayaran();
echo "<br>";
echo $ewallet->cetakStruk();
echo "<hr>";

// Menampilkan Output QRIS
echo "<h3>Metode: QRIS</h3>";
echo $qris->prosesPembayaran(); // Menampilkan proses
echo "<br>";
echo $qris->cetakStruk();       // Menampilkan struk
echo "<hr>";
?>