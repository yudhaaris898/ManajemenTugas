<table>
    <thead>
        <tr>
            <th colspan="5" align="center" style="font-weight: bold; font-size: 20px;">Data Tugas</th>
        </tr>
        <tr>
            <th colspan="5">Tanggal : {{ $tanggal }}</th>
        </tr>
        <tr>
            <th></th>
        </tr>
        <tr>
            <th width="10" align="center" style="font-weight: bold;">No</th>
            <th width="30" align="center" style="font-weight: bold;">Nama</th>
            <th width="30" align="center" style="font-weight: bold;">Email</th>
            <th width="40" align="center" style="font-weight: bold;">Tugas</th>
            <th width="20" align="center" style="font-weight: bold;">Tanggal Mulai</th>
            <th width="20" align="center" style="font-weight: bold;">Tanggal Selesai</th>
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