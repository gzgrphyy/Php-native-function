<?php
include 'lib/library.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis_asal      = $_POST['nis_asal'];
    $nis           = $_POST['nis'];      
    $nama_lengkap  = $_POST['nama_lengkap'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $kelas         = $_POST['kelas'];
    $jurusan       = $_POST['jurusan'];
    $alamat         = $_POST['alamat'];
    $golongan_darah = $_POST['golongan_darah'];
    $merk_laptop    = $_POST['merk_laptop'];

    $sql = "UPDATE siswa SET
                nis           = '$nis',
                nama_lengkap  = '$nama_lengkap',
                jenis_kelamin = '$jenis_kelamin',
                kelas         = '$kelas',
                jurusan       = '$jurusan',
                alamat        = '$alamat',
                golongan_darah = '$golongan_darah',
                merk_laptop    = '$merk_laptop'
            WHERE nis = '$nis_asal'";

    $mysqli->query($sql) or die($mysqli->error);

    header('Location: index.php');
    exit;
}

if (isset($_GET['nis'])) {
    $nis_get = $_GET['nis'];
    $query = $mysqli->query("SELECT * FROM siswa WHERE nis = '$nis_get'");
    $siswa = $query->fetch_array();

    include 'views/v_edit.php';
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>