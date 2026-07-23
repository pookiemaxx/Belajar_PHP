<?php

require_once 'Pembayaran.php';
require_once 'TransferBank.php';
require_once 'Ewallet.php';

echo "<h3> Transaksi 1:</h3>";
$transaksiBank = new TransferBank(150000, "123-456-7890");
$transaksiBank->tampilkanNota();
$transaksiBank->prosesTransaksi();

echo "<h3> Transaksi 2:</h3>";
$transaksiGopay = new Ewallet(200000, "081234567890");    
$transaksiGopay->tampilkanNota();
$transaksiGopay->prosesTransaksi();