<?php
    session_start();

    $host = '127.0.0.1';
    $user = 'root';
    $pass = '';
    $db   = 'db_pwpb18';

    $mysqli = mysqli_connect($host, $user, $pass, $db)
        or die('Tidak dapat koneksi ke database');
?>