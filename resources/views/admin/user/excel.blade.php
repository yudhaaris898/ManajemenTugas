<table>
    <thead>
        <tr>
            <th colspan="5" align="center" style="font-weight: bold; font-size: 20px;">Data User</th>
        </tr>
        <tr>
            <th colspan="3" align="center">Tanggal {{ $tanggal }}</th>
            <th colspan="2" align="center">Pukul {{ $jam }}</th>
        </tr>
        <tr>
            <th></th>
        </tr>
        <tr>
            <th width="10" align="center" style="font-weight: bold;">No</th>
            <th width="30" align="center" style="font-weight: bold;">Nama</th>
            <th width="30" align="center" style="font-weight: bold;">Email</th>
            <th width="20" align="center" style="font-weight: bold;">Jabatan</th>
            <th width="20" align="center" style="font-weight: bold;">Status</th>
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
            <td align="center">{{ $item->status }}</td>
        </tr>
        @endforeach
    </tbody>
</table>