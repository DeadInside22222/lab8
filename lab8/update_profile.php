<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
session_start();
require_once "setting.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

if (isset($_POST['email'])) {
    $username = $_SESSION['username'];
    $email = mysqli_real_escape_string($conn, $_POST['email']);

    $sql = "UPDATE users SET email='$email' WHERE username='$username'";
    mysqli_query($conn, $sql);
}

header("Location: profile.php");
exit();
?>
    
</body>
</html>