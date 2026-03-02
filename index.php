<?php
$pesan = "";
$warna = "";

if (isset($_POST['submit'])) {

    $nama = $_POST['nama'];
    $nilai = $_POST['nilai'];
    $absen = $_POST['absen'];
    //operator AND
    if ($nilai >= 75 && $absen >= 80 ) {
        $pesan = "Selamat $nama, Anda LULUS ";
        $warna = "lulus";
    //operator OR
    } else if ($nilai < 60 || $absen < 70) {
        $pesan = "Maaf $nama, Anda TIDAK LULUS ";
        $warna = "tidak";
     
if (!($nilai >= 75)) {
    echo "Tidak Lulus";
}

    }

}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengumuman Kelulusan</title>
</head>
<body>

<div class="kotak">
    <h2>Cek Kelulusan</h2>

    <form method="post">
        <h3>Nama</h3>
        <input type="text" name="nama" placeholder="Nama" required>
        <h3>nilai</h3>
        <input type="number" name="nilai" placeholder="Nilai Akhir" required>
        <h3>absen</h3>
        <input type="number" name="absen" placeholder="Kehadiran (%)" required>
        <br><br>

        
        

        <button type="submit" name="submit">Cek</button>
    </form>

    <?php if ($pesan != "") { ?>
        <div class="hasil <?php echo $warna; ?>">
            <?php echo $pesan; ?>
        </div>
    <?php } ?>

</div>

</body>
</html>