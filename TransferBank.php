<?php

require_once 'Pembayaran.php';

class TransferBank extends Pembayaran
{
    public function prosesPembayaran()
    {
        return "Pembayaran diproses melalui Transfer Bank.";
    }

    public function cetakBukti()
    {
        return "
        <h3>Bukti Pembayaran</h3>
        Metode: Transfer Bank <br>
        Jumlah: Rp " . number_format($this->jumlah, 0, ',', '.') . "<br>
        Status: Berhasil";
    }
}

?>