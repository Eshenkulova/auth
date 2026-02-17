<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) {
    header("Location: authorization.php");
    exit;
}
$user_id = $_SESSION['user_id'];
$user = mysqli_fetch_assoc(mysqli_query($link, "SELECT * FROM users WHERE id=$user_id"));
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Кабинет</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        .photo { width: 150px; height: 150px; border-radius: 50%; object-fit: cover; margin: 0 auto 20px; display: block; }
        .info { margin: 10px 0; padding: 10px; background: #f8f9fa; border-radius: 5px; }
        .exit { background: #dc3545; color: white; padding: 10px; text-decoration: none; border-radius: 5px; display: inline-block; }
    </style>
</head>
<body>
    <div class="container">
        <img src="uploads/<?= $user['photo'] ?>" class="photo">
        <h2 style="text-align: center"><?= $user['surname'] . ' ' . $user['name'] . ' ' . $user['patronymic'] ?></h2>
        <div class="info">Дата рождения: <?= $user['birth_date'] ?></div>
        <div class="info">Телефон: <?= $user['phone'] ?></div>
        <div class="info">Email: <?= $user['email'] ?></div>
        <div class="info">Образование: <?= $user['education'] ?></div>
        <div class="info">Должность: <?= $user['position'] ?></div>
        <div style="text-align: center; margin-top: 20px">
            <a href="exit.php" class="exit">Выйти</a>
        </div>
    </div>
</body>
</html>