<!DOCTYPE html>
<html>

<head>
    <title>Tiket DAMRI</title>
</head>

<body>
    <font face="Poppins" size="1">

        <center>
            <h1>D A M R I</h1>

            <!-- QR Code -->
            <img src="<?= $qr ?>" alt="QR Code" width="100"><br>

            <?= $tiket['kd_tiket'] ?><br>
            <strong><?= $tiket['asal'] . "-" . $tiket['tujuan'] ?></strong><br>
            <strong style="font-family: Poppins; font-size: 10pt;"><?= $tiket['bis'] . " | " . $tiket['jenis'] ?></strong><br>
            <?= $tiket['tanggal'] ?><br>
        </center>
        <br>
        <table cellpadding="0" cellspacing="0" style="font-family: Poppins; font-size: 8pt; margin-left:20px">
            <tr>
                <td>Nama</td>
                <td>&ensp;&ensp;: <?= $tiket['penumpang_nama'] ?></td>
            </tr>
            <tr>
                <td>Asal</td>
                <td>&ensp;&ensp;: <?= $tiket['nm_asal'] ?></td>
            </tr>
            <tr>
                <td>Tujuan</td>
                <td>&ensp;&ensp;: <?= $tiket['nm_tujuan'] ?></td>
            </tr>
            <tr>
                <td>Kursi</td>
                <td>&ensp;&ensp;: <?= $tiket['kursi'] ?></td>
            </tr>
            <tr>
                <td>Jam</td>
                <td>&ensp;&ensp;: <?= $tiket['estimasi'] ?></td>
            </tr>
            <tr>
                <td>Harga</td>
                <td>&ensp;&ensp;: <?= $book['harga'] ?></td>
            </tr>
            <tr>
                <td>Petugas</td>
                <td>&ensp;&ensp;: <?= $book['idUser'] ?></td>
            </tr>
        </table>
        <br><br>
        <div style="font-size: 5pt; text-align: right; margin-right: 10px;"><i>Untuk petugas</i></div>
        <center>-------- potong di sini --------</center>
        <div style="font-size: 5pt; text-align: right; margin-right: 10px;"><i>Untuk penumpang</i></div>
        <br><br>
        <center>
            <strong>
                <font size="3">D A M R I</font>
            </strong><br>
            <?= $tiket['kd_tiket'] ?>
        </center><br>

        <table cellpadding="0" cellspacing="0" style="font-family: Poppins; font-size: 8pt; margin-left:20px">
            <tr>
                <td>Nama</td>
                <td>&ensp;&ensp;: <?= $tiket['penumpang_nama'] ?></td>
            </tr>
            <tr>
                <td>Asal</td>
                <td>&ensp;&ensp;: <?= $tiket['nm_asal'] ?></td>
            </tr>
            <tr>
                <td>Tujuan</td>
                <td>&ensp;&ensp;: <?= $tiket['nm_tujuan'] ?></td>
            </tr>
            <tr>
                <td>Kursi</td>
                <td>&ensp;&ensp;: <?= $tiket['kursi'] ?></td>
            </tr>
            <tr>
                <td>Jam</td>
                <td>&ensp;&ensp;: <?= $tiket['estimasi'] ?></td>
            </tr>
            <tr>
                <td>Harga</td>
                <td>&ensp;&ensp;: <?= $book['harga'] ?></td>
            </tr>
        </table>

        <br>
        <pre style="font-family: Poppins; font-size: 5pt;">
Ketentuan:
- Harga tiket termasuk asuransi Jasa Raharja.
- Tiket ini berlaku untuk satu orang dan satu kali perjalanan.
- Reschedule dapat dilakukan 6 jam sebelum keberangkatan dengan
  denda 10% dari harga tiket.
- Pembatalan dapat dilakukan 6 jam sebelum keberangkatan dengan
  denda 25% dari harga tiket, dan dicairkan maksimal tiga minggu.
- Barang di atas 20 kg akan dikenakan biaya.
- Dilarang membawa hewan peliharaan.
- Penumpang bertanggung jawab atas barang bawaan sendiri.
- Pemilik tiket menyetujui semua syarat ini.
<b>Siap di tempat satu jam sebelum keberangkatan</b>
            </pre>


    </font>
</body>

</html>