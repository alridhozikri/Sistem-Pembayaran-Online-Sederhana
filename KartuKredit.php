<?php

require_once 'Pembayaran.php';

class KartuKredit extends Pembayaran
{
    public function prosesPembayaran()
    {
        return "Pembayaran diproses menggunakan Kartu Kredit.";
    }

    public function cetakBukti()
    {
        return "
        <h3>Bukti Pembayaran</h3>
        Metode: Kartu Kredit <br>
        Jumlah: Rp " . number_format($this->jumlah, 0, ',', '.') . "<br>
        Status: Berhasil";
    }
}

?>