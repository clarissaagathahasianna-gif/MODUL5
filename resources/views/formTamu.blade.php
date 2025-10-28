<!DOCTYPE html>
<html>
    <head>
        <title>Form Input Tamu</title>
    </head>
    <body>
        <h2>Input Data Hadir Tamu Hotel</h2>

        <form action="/simpanTamu" method="POST">
            @csrf 
            <label>Nama Tamu: </label>
            <input type="text" name="nama"><br><br>

            <label>Nomor Kamar: </label>
            <input type="text" name="nomor"><br><br>

            <label>Tanggal Check-in: </label>
            <input type="date" name="checkin"><br><br>

            <label>Tanggal Check-out: </label>
            <input type="date" name="checkout"><br><br>

            <label>Status Pembayaran: </label>
            <input type="text" name="status"><br><br>
            
            <button type="submit">Simpan</button>
            
        </form>
    </body>
</html>