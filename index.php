<!DOCTYPE html>
<html>
<head>
    <title>Sistem Pembayaran Online</title>
</head>
<body>

<h2>Form Pembayaran</h2>

<form action="proses.php" method="post">

    <label>Metode Pembayaran :</label><br>
    <select name="metode" required>
        <option value="">-- Pilih Metode --</option>
        <option value="transfer">Transfer Bank</option>
        <option value="ewallet">E-Wallet</option>
        <option value="kartu">Kartu Kredit</option>
    </select>

    <br><br>

    <label>Jumlah Pembayaran :</label><br>
    <input type="number" name="jumlah" required>

    <br><br>

    <button type="submit">Bayar</button>

</form>

</body>
</html>