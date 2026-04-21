<!DOCTYPE html>
<html>
<head>
    <title>Edit Buku</title>
</head>
<body>

<h2>Edit Buku</h2>

<a href="/buku">← Kembali</a>

<br><br>

<form action="/buku/{{ $buku->id }}" method="POST">
    @csrf
    @method('PUT')

    <label>Judul:</label><br>
    <input type="text" name="judul" value="{{ $buku->judul }}" required><br><br>

    <label>Penulis:</label><br>
    <input type="text" name="penulis" value="{{ $buku->penulis }}" required><br><br>

    <label>Harga:</label><br>
    <input type="number" name="harga" value="{{ $buku->harga }}" required><br><br>

    <label>Stok:</label><br>
    <input type="number" name="stok" value="{{ $buku->stok }}" required><br><br>

    <button type="submit">Update</button>
</form>

</body>
</html>