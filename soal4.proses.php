<html>
    <head>
        <title>Data Pendaftar</title>
    </head>
    <body>

        <?php
        // PERUBAHAN UNTUK SOAL 4 ADA DI SINI:
        // Mengubah semua $_POST[] menjadi $_GET[]
        $nama = $_GET['nama'];
        $tempat = $_GET['tempat_lahir'];
        $tgl = $_GET['tgl'];
        $bln = $_GET['bln'];
        $thn = $_GET['thn'];
        $alamat = $_GET['alamat'];
        $jk = $_GET['jk'];
        $sekolah = $_GET['asal_sekolah'];
        $uan = $_GET['uan'];

        // Menggabungkan tanggal lahir
        $tanggal_lahir = $tgl . "-" . $bln . "-" . $thn;
        ?>

        <p>Terimakasih <b><?php echo $nama; ?></b> sudah mengisi form pendaftaran.</p>

        <table>
            <tr>
                <td>Nama Lengkap</td>
                <td>:</td>
                <td><?php echo $nama; ?></td>
            </tr>
            <tr>
                <td>Tempat Lahir</td>
                <td>:</td>
                <td><?php echo $tempat; ?></td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td>:</td>
                <td><?php echo $tanggal_lahir; ?></td>
            </tr>
            <tr>
                <td>Alamat Rumah</td>
                <td>:</td>
                <td><?php echo $alamat; ?></td>
            </tr>
            <tr>
                <td>Jenis Kelamin</td>
                <td>:</td>
                <td><?php echo $jk; ?></td>
            </tr>
            <tr>
                <td>Asal Sekolah</td>
                <td>:</td>
                <td><?php echo $sekolah; ?></td>
            </tr>
            <tr>
                <td>Nilai UAN</td>
                <td>:</td>
                <td><?php echo $uan; ?></td>
            </tr>
        </table>

    </body>
</html>