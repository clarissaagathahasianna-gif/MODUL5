<!DOCTYPE html>
<html>
    <head>
        <title>Daftar Hadir Tamu Hotel</title>
    </head>
    <body>
        <h2>Daftar Hadir Tamu Hotel</h2>
        <table border="1" cellpadding="5" cellspacing="0">
            <tr>
                <th>ID</th>
                <th>Nama Tamu</th>
                <th>Nomor Kamar</th>
                <th>Tanggal Check-in</th>
                <th>Tanggal Check-out</th>
                <th>Status Pembayaran</th>
            </tr>

            @foreach ($tamu as $tm )
            <tr>
                <td>{{ $tm->id }}</td>
                <td>{{ $tm->nama }}</td>
                <td>{{ $tm->nomor }}</td>
                <td>{{ $tm->checkin }}</td>
                <td>{{ $tm->checkout }}</td>
                <td>{{ $tm->status }}</td>
            </tr>
            
            @endforeach
        </table>
    </body>
</html>