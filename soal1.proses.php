<html>
    <head>
        <title>Hasil Perhitungan Saldo</title>
    </head>
    <body>
        <h1>Hasil Perhitungan Saldo Akhir</h1>

        <?php
        // Mengambil data dari form
        $saldo_awal = $_POST['saldo_awal'];
        $bunga_perbulan = $_POST['bunga'];
        $lama_bulan = $_POST['bulan'];

        // Menghitung bunga
        // Rumus: Bunga = Saldo Awal * (Persen Bunga / 100) * Lama Bulan
        $total_bunga = $saldo_awal * ($bunga_perbulan / 100) * $lama_bulan;

        // Menghitung saldo akhir
        $saldo_akhir = $saldo_awal + $total_bunga;
        ?>

        <table>
            <tr>
                <td>Saldo Awal Anda</td>
                <td>:</td>
                <td>Rp. <?php echo $saldo_awal; ?></td>
            </tr>
            <tr>
                <td>Bunga Perbulan</td>
                <td>:</td>
                <td><?php echo $bunga_perbulan; ?> %</td>
            </tr>
            <tr>
                <td>Lama Menabung</td>
                <td>:</td>
                <td><?php echo $lama_bulan; ?> bulan</td>
            </tr>
            <tr>
                <td>Total Bunga Didapat</td>
                <td>:</td>
                <td>Rp. <?php echo $total_bunga; ?></td>
            </tr>
            <tr>
                <td><b>Saldo Akhir Anda</b></td>
                <td><b>:</b></td>
                <td><b>Rp. <?php echo $saldo_akhir; ?></b></td>
            </tr>
        </table>

    </body>
</html>