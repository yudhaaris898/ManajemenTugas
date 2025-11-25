<h1 align="center">Data Tugas</h1>
<h3>Tanggal : {{ $tanggal }}</h3>
<hr><br>

<table width="100%" border='1px' style="border-collapse:collapse">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Tugas</th>
            <th>Tanggal Mulai</th>
            <th>Tanggal Selesai</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($tugas as $job)
        <tr>
            <td align="center">{{ $loop->iteration }}</td>
            <td>{{ $job->user->nama }}</td>
            <td>{{ $job->user->email }}</td>
            <td>{{ $job->tugas }}</td>
            <td align="center">{{ $job->tanggal_mulai->translatedFormat('d F Y') }}</td>
            <td align="center">{{ $job->tanggal_mulai->translatedFormat('d F Y') }}</td>
        </tr>
        @endforeach
    </tbody>
</table>