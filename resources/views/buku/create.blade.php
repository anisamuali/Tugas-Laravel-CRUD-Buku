<h2>Tambah Buku</h2>

<form action="/buku/store" method="POST">

    @csrf

    <label>Judul Buku</label>
    <br>
    <input type="text" name="judul">
    <br><br>

    <label>Pengarang</label>
    <br>
    <input type="text" name="pengarang">
    <br><br>

    <button type="submit">
        Simpan
    </button>

    <button type="button" onclick="window.location.href='/buku'">
        Kembali
    </button>

</form>
