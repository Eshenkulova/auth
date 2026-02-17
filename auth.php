<?php
require 'db.php';

$login = mysqli_real_escape_string($link, $_POST['login']);
$password = $_POST['password'];

$result = mysqli_query($link, "SELECT * FROM users WHERE login='$login'");
$user = mysqli_fetch_assoc($result);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    header("Location: index.php");
} else {
    header("Location: authorization.php?error=1");
}
?>