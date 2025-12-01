<table>
    <thead>
    <tr>
        <th colspan="7" align="center">Data Tugas</th>
    </tr>
    <tr>
        <th colspan="7" align="center">
            Tanggal : {{ $tanggal }}
        </th>
    </tr>
    <tr>
        <th colspan="7" align="center">
            Pukul : {{ $jam }}
        </th>
    </tr>
    <tr></tr>
    <tr>
        <th width="8" align="center">No</th>
        <th width="15" align="center">Nama</th>
        <th width="30" align="center">Email</th>
        <th width="20" align="center">Jabatan</th>
        <th width="40" align="center">Tugas</th>
        <th width="15" align="center">Tanggal Mulai</th>
        <th width="15" align="center">Tanggal Selesai</th>
    </tr>
    </thead>
    <tbody>
        @foreach ($tugas as $item)
            <tr>
                
                <td align="center">{{ $loop->iteration }}</td>
                <td align="center">{{ $item->user->nama }}</td>
                <td>{{ $item->user->email }}</td>
                <td align="center">{{ $item->user->jabatan }}</td>
                <td align="center">{{ $item->tugas }}</td>
                <td align="center">{{ $item->tanggal_mulai }}</td>
                <td align="center">{{ $item->tanggal_selesai }}</td>

            </tr>
        @endforeach
    </tbody>
</table>