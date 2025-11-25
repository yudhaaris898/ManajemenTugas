<h1 align="center">Data User</h1>
<h3>Tanggal : {{ $tanggal }}</h3>
<hr><br>

<table width="100%" border='1px' style="border-collapse:collapse">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jabatan</th>
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($user as $item)
        <tr>
            <td align="center">{{ $loop->iteration }}</td>
            <td>{{ $item->nama }}</td>
            <td>{{ $item->email }}</td>
            <td align="center">{{ $item->jabatan }}</td>
            @if ($item->is_tugas == false)
            <td align="center">Belum Ditugaskan</td>
            @else
            <td align="center">Sudah Ditugaskan</td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>