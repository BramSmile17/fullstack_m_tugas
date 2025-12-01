<h1 align="center">DATA TUGAS</h1>
<h3 align="center">Tanggal : {{ $tanggal }} </h3>
<h3 align="center">Pukul : {{ $jam }} </h3>
<hr>
<table width="100%" border="1px" style="border-collapse: collapse;">
    <thead>
    <tr>
        <th width="7" align="center">No</th>
        <th width="15" align="center">Nama</th>
        <th width="15" align="center">Email</th>
        <th width="15" align="center">Jabatan</th>
        <th width="10" align="center">Status</th>
        <th width="40" align="center">Tugas</th>
        <th width="20" align="center">Tanggal Mulai</th>
        <th width="20" align="center">Tanggal Selesai</th>
    </tr>
    </thead>
    <tbody>
        @foreach ($tugas as $item)
            <tr>
                
                <td align="center">{{ $loop->iteration }}</td>
                <td align="center">{{ $item->user->nama }}</td>
                <td align="center">{{ $item->user->email }}</td>
                <td align="center">{{ $item->user->jabatan }}</td>
                @if ($item->user->is_tugas == false)
                    <td align="center">Belum Ditugaskan</td>
                @else
                    <td align="center">Sudah Ditugaskan</td>
                @endif
                <td align="center">{{ $item->tugas }}</td>
                <td align="center">{{ $item->tanggal_mulai }}</td>
                <td align="center">{{ $item->tanggal_selesai }}</td>
            </tr>
        @endforeach
    </tbody>
</table>