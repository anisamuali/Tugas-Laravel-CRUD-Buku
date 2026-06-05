<h2>Data Buku</h2>

<button onclick="window.location.href='/buku/create'">
    Tambah Buku
</button>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Judul</th>
        <th>Pengarang</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $b)
    <tr>
        <td>{{ $b->id }}</td>
        <td>{{ $b->judul }}</td>
        <td>{{ $b->pengarang }}</td>
        <td>

            <button onclick="window.location.href='/buku/edit/{{ $b->id }}'">
                Edit
            </button>

            <form action="/buku/delete/{{ $b->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')

                <button type="submit">
                    Hapus
                </button>
            </form>

        </td>
    </tr>
    @endforeach

</table>