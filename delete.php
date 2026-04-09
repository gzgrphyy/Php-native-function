<?php
include 'lib/library.php';

$nis = $_GET['nis'];

$sql = "DELETE FROM siswa WHERE nis = '$nis'";

if (mysqli_query($mysqli, $sql)) {
    header("Location: index.php?pesan=hapus_berhasil");
} else {
    echo "Gagal menghapus data: " . mysqli_error($mysqli);
}
?>