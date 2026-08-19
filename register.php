<?php

include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$cek = mysqli_query(
    $koneksi,
    "SELECT * FROM login_alek
     WHERE username='$username'"
);

if (mysqli_num_rows($cek) > 0) {

    echo "<script>
        alert('Username sudah digunakan!');
        window.location='index.php';
    </script>";

} else {

    $query = mysqli_query(
        $koneksi,
        "INSERT INTO login_alek (username, password)
         VALUES ('$username', '$password')"
    );

    if ($query) {

        echo "<script>
            alert('Akun berhasil dibuat!');
            window.location='index.php';
        </script>";

    } else {

        echo "Gagal membuat akun: " . mysqli_error($koneksi);

    }

}

?>