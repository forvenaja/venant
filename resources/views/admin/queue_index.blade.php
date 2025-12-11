<h2>Daftar Semua Antrian</h2>

<table border="1" cellpadding="10" width="100%">
    <tr>
        <th>No</th>
        <th>Nomor</th>
        <th>Nama</th>
        <th>Keperluan</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach ($queues as $q)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $q->nomor_antrian }}</td>
        <td>{{ $q->nama }}</td>
        <td>{{ $q->keperluan }}</td>
        <td>{{ $q->status }}</td>
        <td>
            <form method="POST" action="{{ route('antrian.update', $q->id) }}">
                @csrf
                <select name="status">
                    <option value="menunggu" {{ $q->status=='menunggu'?'selected':'' }}>Menunggu</option>
                    <option value="dipanggil" {{ $q->status=='dipanggil'?'selected':'' }}>Dipanggil</option>
                    <option value="selesai" {{ $q->status=='selesai'?'selected':'' }}>Selesai</option>
                    <option value="batal" {{ $q->status=='batal'?'selected':'' }}>Batal</option>
                </select>
                <button type="submit">Update</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>

<br>

{{-- PAGINATION NEXT / PREV --}}
{{ $queues->links() }}
