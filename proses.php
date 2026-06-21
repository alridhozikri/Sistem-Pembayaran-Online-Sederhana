<?php

require_once 'TransferBank.php';
require_once 'EWallet.php';
require_once 'KartuKredit.php';

$metode = $_POST['metode'];
$jumlah = $_POST['jumlah'];

switch ($metode) {

    case 'transfer':
        $pembayaran = new TransferBank($jumlah);
        break;

    case 'ewallet':
        $pembayaran = new EWallet($jumlah);
        break;

    case 'kartu':
        $pembayaran = new KartuKredit($jumlah);
        break;

    default:
        die("Metode pembayaran tidak valid!");
}

echo "<h2>Hasil Transaksi</h2>";

echo $pembayaran->prosesPembayaran();
echo "<hr>";
echo $pembayaran->cetakBukti();

?>

<br><br>

<a href="index.php">Kembali</a>