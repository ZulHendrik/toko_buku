<!DOCTYPE html>
<html>
<head>
    <title>Tambah Buku</title>
</head>
<body>

<h2>Tambah Buku</h2>

<a href="/buku">← Kembali</a>

<br><br>

<form action="/buku" method="POST">
    @csrf

    <label>Judul:</label><br>
    <input type="text" name="judul" required><br><br>

    <label>Penulis:</label><br>
    <input type="text" name="penulis" required><br><br>

    <label>Harga:</label><br>
    <input type="number" name="harga" required><br><br>

    <label>Stok:</label><br>
    <input type="number" name="stok" required><br><br>

    <button type="submit">Simpan</button>
</form>

</body>
</html>