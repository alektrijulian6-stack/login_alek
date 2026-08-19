<?php

$koneksi = mysqli_connect(
    "localhost",
    "root",
    "",
    "LOGIN_ALEK"
);

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}

?>