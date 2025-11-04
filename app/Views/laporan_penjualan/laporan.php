<table style="border-collapse:collapse;" width="100%" align="center" border="0">
    <tr>
        <td style="font-size:18px;" width="100%" align="center">
            <b>LAPORAN PENJUALAN TIKET <br> (<?= $tanggal ?>)</b>
            <!-- <h3>DATA PENJUALAN</h3> -->
        </td>
    </tr>
</table>
<br>

<table style="font-size:9pt;">
    <tr>
        <td>PETUGAS</td>
        <td width="10%">:</td>
        <td><b><?= strtoupper($user['nm_user']) ?></b></td>
    </tr>

</table>
<br />

<table style="border-collapse:collapse; font-size: 9pt" border="1" width="100%">
    <thead>
        <tr>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>No</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Kode Booking</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Kode Tiket</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Pelanggan</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Asal</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Tujuan</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Metode</strong></td>
            <td style="text-align:center;background-color:#d5d5e3;"><strong>Pendapatan</strong></td>
        </tr>
    </thead>
    <tbody>
        <?php $total = 0;
        foreach ($penumpang as $i => $row) : ?>
            <?php
            $total += $row['harga'];
            $ids = array_column($payment, 'id');
            $index = array_search($row['payment_method'], $ids);
            ?>
            <tr>
                <td style="text-align:center;"><?= $i + 1 ?></td>
                <td style="text-align:left;"><?= $row['kd_booking'] ?></td>
                <td style="text-align:left;"><?= $row['kd_tiket'] ?></td>
                <td style="text-align:left;"><?= strtoupper($row['penumpang_nama']) ?></td>
                <td style="text-align:left;"><?= $row['nm_asal'] ?></td>
                <td style="text-align:left;"><?= $row['nm_tujuan'] ?></td>
                <td style="text-align:left;"><?= $payment[$index]['nm_metode'] ?></td>
                <td style="text-align:right;">Rp. <?= number_format($row['harga'], 0, ",", ".") ?></td>
            </tr>
        <?php endforeach ?>
    </tbody>

    <tfoot>
        <tr>
            <th colspan="7" style="text-align:center;background-color:#FFCF81;">Total Pendapatan</th>
            <th style="text-align:right;background-color:#FFCF81;">Rp. <?= number_format($total, 0, ",", ".") ?></th>
        </tr>
    </tfoot>
</table>
<br>