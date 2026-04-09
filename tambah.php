<?php
include 'lib/library.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis           = $_POST['nis'];
    $nama_lengkap  = $_POST['nama_lengkap'];
    $jenis_kelamin = $_POST['jenis_kelamin'];
    $kelas         = $_POST['kelas'];
    $jurusan       = $_POST['jurusan'];
    $alamat        = $_POST['alamat'];
    $golongan_darah= $_POST['golongan_darah'];
    $merk_laptop   = $_POST['merk_laptop'];

    $sql = "INSERT INTO siswa (nis, nama_lengkap, jenis_kelamin, golongan_darah, alamat, kelas, jurusan, merk_laptop)
            VALUES ('$nis', '$nama_lengkap', '$jenis_kelamin', '$golongan_darah', '$alamat', '$kelas', '$jurusan', '$merk_laptop')";

    $mysqli->query($sql) or die ($mysqli->error);

    header('location: index.php');
}

include 'views/v_tambah.php';
?>