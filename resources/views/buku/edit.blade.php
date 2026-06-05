<h2>Edit Buku</h2>

<form action="/buku/update/{{ $data->id }}" method="POST">

    @csrf

    <label>Judul Buku</label>
    <br>
    <input type="text" name="judul" value="{{ $data->judul }}">
    <br><br>

    <label>Pengarang</label>
    <br>
    <input type="text" name="pengarang" value="{{ $data->pengarang }}">
    <br><br>

    <button type="submit">
        Update
    </button>

    <button type="button" onclick="window.location.href='/buku'">
        Kembali
    </button>

</form>