<table style="border-collapse:collapse;" width="100%" align="center" border="0">
    <tr>
        <td style="font-size:18px;" width="100%" align="center">
            <b>PERUSAHAAN UMUM DAMRI <br> (<?= $tanggal ?>)</b>
            <h3>DATA PENJUALAN</h3>
        </td>
    </tr>
</table>
<br>

<table style="font-size:9pt;">
    <tr>
        <td>BUS</td>
        <td width="10%">:</td>
        <td><b><?= $data['bis'] ?></b></td>
    </tr>
    <tr>
        <td>ASAL</td>
        <td width="10%">:</td>
        <td><?= strtoupper($data['asal']) ?></td>
    </tr>
    <tr>
        <td>TUJUAN</td>
        <td width="10%">:</td>
        <td><?= strtoupper($data['tujuan']) ?></td>
    </tr>
    <tr>
        <td>DRIVER 1</td>
        <td width="10%">:</td>
        <td><?= $data['driver1'] ?></td>
    </tr>
    <tr>
        <td>DRIVER 2</td>
        <td width="10%">:</td>
        <td><?= $data['driver2'] ?></td>
    </tr>
</table>
<br />

<table style="border-collapse:collapse; font-size: 8pt" border="1" width="100%">
    <thead>
        <tr>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>NO</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Nama Penumpang</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Telpone</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>No Kursi</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Harga</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Penjual</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Keterangan</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Asal</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Tujuan</strong></td>
        </tr>
        <tr>
            <td style="text-align:center;background-color:#FFCF81;"><strong>1</strong></td>
            <td style="text-align:center;background-color:#FFCF81;"><strong>2</strong></td>
            <td style="text-align:center;background-color:#FFCF81;"><strong>3</strong></td>
            <td style="text-align:center;background-color:#FFCF81;"><strong>4</strong></td>
            <td style="text-align:center;background-color:#FFCF81;"><strong>5</strong></td>
            <td style="text-align:center;background-color:#FFCF81;"><strong>6</strong></td>
            <td style="text-align:center;background-color:#FFCF81;"><strong>7</strong></td>
            <td style="text-align:center;background-color:#FFCF81;"><strong>8</strong></td>
            <td style="text-align:center;background-color:#FFCF81;"><strong>9</strong></td>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($data['penumpang'] as $i => $row) : ?>
            <tr>
                <td style="text-align:center;"><?= $i + 1 ?></td>
                <td style="text-align:left;"><?= $row['penumpang_nama'] ?></td>
                <td style="text-align:left;"><?= $row['no_hp'] ?></td>
                <td style="text-align:left;"><?= $row['seat'] ?></td>
                <td style="text-align:right;"><?= number_format($row['harga'], 2, ",", ".") ?></td>
                <td style="text-align:left;"><?= $row['penjual'] ?></td>
                <td style="text-align:left;"><?= $row['channel'] ?></td>
                <td style="text-align:left;"><?= $row['nm_asal'] ?></td>
                <td style="text-align:left;"><?= $row['nm_tujuan'] ?></td>
            </tr>
        <?php endforeach ?>
    </tbody>

    <tfoot>
        <tr>
            <th colspan="3" style="text-align:center;background-color:#FFCF81;">Total Penumpang</th>
            <th colspan="6" style="text-align:center;background-color:#FFCF81;"><?= count($data['penumpang']) ?></th>
        </tr>
    </tfoot>
</table>
<br>

<!-- <div style="margin-left: 10%; margin-right:10%">
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="display: flex; justify-content: center; align-items: center; flex-direction: column;">
                <p style="font-size: 10pt;">Disusun Oleh</p>
                <img width="80" height="80" src="dummy_qr_pembuat.png" alt="QR Pembuat" />
                <p style="font-size: 10pt;">JOHN DOE</p>
            </div>
        </div>
        <div>
            <div style="display: flex; justify-content: center; align-items: center; flex-direction: column;">
                <p style="font-size: 10pt;">Disetujui Oleh</p>
                <img width="80" height="80" src="dummy_qr_atasan.png" alt="QR Atasan" />
                <p style="font-size: 10pt;">JANE SMITH</p>
            </div>
        </div>
    </div>
</div> -->