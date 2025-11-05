<html>
    <head>
        <title>Hasil Hitung Pecahan Uang</title>
    </head>
    <body>
        <h1>Hasil Perhitungan Pecahan Uang</h1>

        <?php
        // Mengambil data dari form
        $jumlah_uang = $_POST['jumlah_uang'];
        $sisa = $jumlah_uang;

        // Sesuai soal: Rp. 100.000,-; Rp. 50.000,-; Rp. 20.000,-; Rp. 5.000,-; Rp. 100,- dan Rp. 50

        // Menghitung pecahan 100.000
        $pecahan_100k = floor($sisa / 100000);
        $sisa = $sisa % 100000;

        // Menghitung pecahan 50.000
        $pecahan_50k = floor($sisa / 50000);
        $sisa = $sisa % 50000;

        // Menghitung pecahan 20.000
        $pecahan_20k = floor($sisa / 20000);
        $sisa = $sisa % 20000;

        // Menghitung pecahan 5.000
        $pecahan_5k = floor($sisa / 5000);
        $sisa = $sisa % 5000;

        // Menghitung pecahan 100
        $pecahan_100 = floor($sisa / 100);
        $sisa = $sisa % 100;

        // Menghitung pecahan 50
        $pecahan_50 = floor($sisa / 50);
        $sisa = $sisa % 50;
        ?>

        <p>Jumlah uang yang Anda masukkan adalah: <b>Rp. <?php echo $jumlah_uang; ?></b></p>
        <p>Dengan rincian pecahan sebagai berikut:</p>

        <table>
            <tr>
                <td>Pecahan Rp. 100.000</td>
                <td>:</td>
                <td><?php echo $pecahan_100k; ?> lembar</td>
            </tr>
            <tr>
                <td>Pecahan Rp. 50.000</td>
                <td>:</td>
                <td><?php echo $pecahan_50k; ?> lembar</td>
            </tr>
            <tr>
                <td>Pecahan Rp. 20.000</td>
                <td>:</td>
                <td><?php echo $pecahan_20k; ?> lembar</td>
            </tr>
            <tr>
                <td>Pecahan Rp. 5.000</td>
                <td>:</td>
                <td><?php echo $pecahan_5k; ?> lembar</td>
            </tr>
            <tr>
                <td>Pecahan Rp. 100</td>
                <td>:</td>
                <td><?php echo $pecahan_100; ?> koin</td>
            </tr>
            <tr>
                <td>Pecahan Rp. 50</td>
                <td>:</td>
                <td><?php echo $pecahan_50; ?> koin</td>
            </tr>
            <tr>
                <td><b>Sisa Uang</b></td>
                <td><b>:</b></td>
                <td><b>Rp. <?php echo $sisa; ?></b></td>
            </tr>
        </table>

    </body>
</html>