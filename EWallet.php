<?php

require_once 'Pembayaran.php';

class EWallet extends Pembayaran
{
    public function prosesPembayaran()
    {
        return "Pembayaran diproses melalui E-Wallet.";
    }

    public function cetakBukti()
    {
        return "
        <h3>Bukti Pembayaran</h3>
        Metode: E-Wallet <br>
        Jumlah: Rp " . number_format($this->jumlah, 0, ',', '.') . "<br>
        Status: Berhasil";
    }
}

?>