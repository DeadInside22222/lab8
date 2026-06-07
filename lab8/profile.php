<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once "setting.php";

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}

$username = $_SESSION['username'];
$sql = "SELECT * FROM users WHERE username='$username'";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile</title>
</head>
<body>
    <h2>Profile</h2>

    <p><strong>Username:</strong> <?php echo $user['username']; ?></p>
    <p><strong>Email:</strong> <?php echo $user['email']; ?></p>

    <hr>

    <h3>Edit Profile</h3>
    <form method="POST" action="update_profile.php">
        <label>New Email:</label><br>
        <input type="email" name="email" value="<?php echo $user['email']; ?>" required><br><br>
        <button type="submit">Update Email</button>
    </form>

    <hr>

    <form method="POST" action="logout.php">
        <button type="submit">Logout</button>
    </form>
</body>
</html>