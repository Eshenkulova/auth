<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    
    $photo = time() . "_" . basename($_FILES["photo"]["name"]);
    move_uploaded_file($_FILES["photo"]["tmp_name"], $target_dir . $photo);
    
    $surname = mysqli_real_escape_string($link, $_POST['surname']);
    $name = mysqli_real_escape_string($link, $_POST['name']);
    $patronymic = mysqli_real_escape_string($link, $_POST['patronymic']);
    $birth_date = $_POST['birth_date'];
    $phone = mysqli_real_escape_string($link, $_POST['phone']);
    $email = mysqli_real_escape_string($link, $_POST['email']);
    $education = mysqli_real_escape_string($link, $_POST['education']);
    $position = mysqli_real_escape_string($link, $_POST['position']);
    $login = mysqli_real_escape_string($link, $_POST['login']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO users (photo, surname, name, patronymic, birth_date, phone, email, education, position, login, password) 
            VALUES ('$photo', '$surname', '$name', '$patronymic', '$birth_date', '$phone', '$email', '$education', '$position', '$login', '$password')";
    
    if (mysqli_query($link, $sql)) {
        header("Location: authorization.php?registered=1");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Регистрация</title>
    <style>
        body { font-family: Arial; background: #f0f2f5; padding: 20px; }
        .container { max-width: 500px; margin: 0 auto; background: white; padding: 30px; border-radius: 10px; }
        input, select { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ddd; border-radius: 5px; }
        button { background: #1877f2; color: white; padding: 12px; border: none; width: 100%; border-radius: 5px; }
        .photo-box { border: 2px dashed #1877f2; padding: 20px; text-align: center; margin: 10px 0; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Регистрация</h2>
        <form method="POST" enctype="multipart/form-data">
            <div class="photo-box">
                <input type="file" name="photo" required>
            </div>
            <input type="text" name="surname" placeholder="Фамилия" required>
            <input type="text" name="name" placeholder="Имя" required>
            <input type="text" name="patronymic" placeholder="Отчество" required>
            <input type="date" name="birth_date" required>
            <input type="text" name="phone" placeholder="Телефон" required>
            <input type="email" name="email" placeholder="Email" required>
            <select name="education">
                <option>Среднее</option>
                <option>Среднее специальное</option>
                <option>Высшее</option>
            </select>
            <input type="text" name="position" placeholder="Желаемая должность" required>
            <input type="text" name="login" placeholder="Логин" required>
            <input type="password" name="password" placeholder="Пароль" required>
            <button type="submit">Зарегистрироваться</button>
        </form>
        <p style="text-align: center"><a href="authorization.php">Войти</a></p>
    </div>
</body>
</html>