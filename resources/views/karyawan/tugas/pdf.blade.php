<h1 style="text-transform: uppercase;" align="center">DATA TUGAS "{{ auth()->user()->nama }}" </h1>
<h3 align="center">Tanggal : {{ $tanggal }} </h3>
<h3 align="center">Pukul : {{ $jam }} </h3>
<hr>
@foreach ($tugas as $item)

<table width="100%" style="border-collapse: collapse;">
    <tbody>
        <tr>
            <td style="width: 150px;">No</td>
            <td style="width: 10px;">:</td>
            <td>{{ $loop->iteration }}</td>
        </tr>
        <tr>
            <td>Nama</td>
            <td>:</td>
            <td>{{ $item->user->nama }}</td>
        </tr><tr>
            <td>Email</td>
            <td>:</td>
            <td>{{ $item->user->email }}</td>
        </tr>
        <tr>
            <td>Tugas</td>
            <td>:</td>
            <td>{{ $item->tugas }}</td>
        </tr>
        <tr>
            <td>Tanggal Mulai</td>
            <td>:</td>
            <td>{{ $item->tanggal_mulai }}</td>
        </tr>
        <tr>
            <td>Tanggal Selesai</td>
            <td>:</td>
            <td>{{ $item->tanggal_selesai }}</td>
        </tr>
    </tbody>
</table>
<hr>
@endforeach