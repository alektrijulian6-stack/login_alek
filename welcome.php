<?php

session_start();

if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}

$username = $_SESSION['username'];

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Welcome</title>

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;

            display: flex;
            justify-content: center;
            align-items: center;

            font-family: Poppins, sans-serif;

            background: #f5f5f5;
        }

        h1 {
            font-size: 50px;
        }

    </style>

</head>

<body>

    <h1>
        Welcome, <?php echo htmlspecialchars($username); ?>
    </h1>

</body>

</html>