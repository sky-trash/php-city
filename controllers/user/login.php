<?php
$mysql = require_once "../connect.php";

$login = $_POST["login"];
$password = $_POST["password"];
$sub = $_POST["sub"];


if ($sub) {
    if ($login && $password) {
        $sql = "SELECT * FROM users WHERE login = '$login' AND password = '$password'";
        $users = mysqli_query($mysql, $sql);
        $usersRows = mysqli_num_rows($users);
        $usersData = mysqli_fetch_assoc($users);
        if ($usersRows == 1) {
            $_SESSION["user"] = array(
                "id" => $usersData["id"],
                "FIO" => $usersData["FIO"],
                "login" => $usersData["login"],
                "login" => $usersData["login"],
                "password" => $usersData["password"],
                "sogl" => $usersData["sogl"],
                "role" => $usersData["role"],
                "avatar" => $usersData["avatar"],
                "created_at" => $usersData["created_at"],
                "updated_at" => $usersData["updated_at"]
            );
            $_SESSION["success"] = "
                <div class='alert alert-success' role='alert'>
                Вы успешно зарегистрировались
                </div>";
            $link = "cabinet.php";
        } else {
            $_SESSION["error"] = "
                <div class='alert alert-danger' role='alert'>
                Такого логина или пароля не существует
                </div>";
            $link = "login.php";
        }
    } else {
        $_SESSION["error"] = "
            <div class='alert alert-danger' role='alert'>
            Заполните все поля
            </div>";
        $link = "login.php";
    }
}
header("Location: /$link");
