<?php

session_start();

include "koneksi.php";

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM login_alek
     WHERE username='$username'
     AND password='$password'"
);

if (mysqli_num_rows($query) > 0) {

    $_SESSION['username'] = $username;

    header("Location: welcome.php");
    exit();

} else {

    echo "<script>
        alert('Username atau password salah!');
        window.location='index.php';
    </script>";

}

?>