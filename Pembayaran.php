<?php

abstract class Pembayaran
{
    protected int $jumlah;

    public function __construct(int $jumlah)
    {
        $this->jumlah = $jumlah;
    }

    abstract public function prosesPembayaran();
    abstract public function cetakBukti();
}

?>