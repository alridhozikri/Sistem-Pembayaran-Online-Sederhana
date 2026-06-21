# Sistem Pembayaran Online (OOP Implementation)

Proyek ini merupakan tugas kelompok mata kuliah Pemrograman Berorientasi Objek (PBO) yang mengimplementasikan konsep OOP dalam PHP dengan studi kasus sistem pembayaran online.

---

## Deskripsi Proyek

Aplikasi ini mensimulasikan sistem pembayaran sederhana dengan beberapa metode pembayaran, yaitu:

- Transfer Bank
- E-Wallet
- Kartu Kredit

Pengguna dapat memilih metode pembayaran dan memasukkan jumlah pembayaran, kemudian sistem akan memproses transaksi dan menampilkan bukti pembayaran.

---

## Konsep OOP yang Digunakan

Proyek ini menerapkan beberapa konsep utama OOP, yaitu:

- Abstraction → menggunakan class abstrak `Pembayaran`
- Inheritance → class turunan seperti `TransferBank`, `EWallet`, dan `KartuKredit`
- Polymorphism → method `prosesPembayaran()` dan `cetakBukti()` diimplementasikan berbeda pada tiap class
- Encapsulation → penggunaan modifier `protected` pada atribut `$jumlah`

---

## Struktur Project
```text
/
├── index.php         # Form input user
├── proses.php        # Logika pemrosesan dan instansiasi objek
├── Pembayaran.php    # Kelas abstrak (Base Class)
├── TransferBank.php  # Kelas turunan untuk Transfer Bank
├── EWallet.php       # Kelas turunan untuk E-Wallet
└── KartuKredit.php   # Kelas turunan untuk Kartu Kredit
```
---

## Cara Kerja Sistem

1. User membuka halaman `index.php`
2. User memilih metode pembayaran dan mengisi jumlah pembayaran
3. Data dikirim ke `proses.php` menggunakan metode POST
4. Sistem akan menentukan class pembayaran sesuai metode yang dipilih
5. Class yang sesuai akan dipanggil untuk:
   - Memproses pembayaran (`prosesPembayaran()`)
   - Menampilkan bukti pembayaran (`cetakBukti()`)

---

## Penjelasan Singkat File

### index.php
Berisi form input untuk memilih metode pembayaran dan jumlah transaksi.

### proses.php
Mengatur alur program, menentukan class yang digunakan berdasarkan metode pembayaran.

### Pembayaran.php
Class abstrak sebagai blueprint utama semua metode pembayaran.

### TransferBank.php
Implementasi pembayaran menggunakan Transfer Bank.

### EWallet.php
Implementasi pembayaran menggunakan E-Wallet.

### KartuKredit.php
Implementasi pembayaran menggunakan Kartu Kredit.

---

## Cara Menjalankan Project

1. Install XAMPP / Laragon
2. Masukkan folder project ke:
   htdocs (XAMPP)
3. Jalankan Apache
4. Buka browser dan akses:
   http://localhost/nama-folder/index.php


---

## Tujuan Pembelajaran

- Memahami konsep dasar OOP dalam PHP
- Menerapkan abstraction, inheritance, dan polymorphism
- Membuat struktur program yang lebih modular dan terorganisir
- Simulasi studi kasus sistem pembayaran sederhana

---

## Kelompok

- Al Ridho Zikri
- Ferdy Tirra Kesuma
- Shakila Nur Ramadhan
- Deva Safira
- Fitria Azziro

---

## Catatan

Proyek ini dibuat untuk keperluan pembelajaran dan tidak terhubung dengan sistem pembayaran nyata.
