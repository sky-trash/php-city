<?php
$mysql = require_once "../connect.php";

$fio = $_POST["fio"];
$login = $_POST["login"];
$email = $_POST["email"];
$password = $_POST["password"];
$repassword = $_POST["repassword"];
$check = $_POST["check"];
$sub = $_POST["sub"];


$sql = "SELECT * FROM users WHERE login = '$login' OR email = '$email'";
$logins = mysqli_query($mysql, $sql);
$loginsRows = mysqli_num_rows($logins);

if ($sub) {
    if ($fio && $login && $email && $password && $repassword) {
        if ($loginsRows == 0) {
            if ($password == $repassword) {
                if ($check) {
                    $sql = "INSERT INTO users (FIO, login, email, password, sogl) VALUES ('$fio','$login','$email','$password','$check')";
                    $user = mysqli_query($mysql, $sql);
                    if ($user) {
                        $sql = "SELECT * FROM users WHERE login = '$login' AND password = '$password'";
                        $users = mysqli_query($mysql, $sql);
                        $usersData = mysqli_fetch_assoc($users);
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
                            Произошла ошибка, обратитесь к адмну
                            </div>";
                        $link = "register.php";
                    }
                } else {
                    $_SESSION["error"] = "
                        <div class='alert alert-danger' role='alert'>
                        Вы не дали согласие на обработку!
                        </div>";
                    $link = "register.php";
                }
            } else {
                $_SESSION["error"] = "
                    <div class='alert alert-danger' role='alert'>
                    Папроли должны совпадать
                    </div>";
                $link = "register.php";
            }
        } else {
            $_SESSION["error"] = "
                <div class='alert alert-danger' role='alert'>
                Такой логин или почта уже существует
                </div>";
            $link = "register.php";
        }
    } else {
        $_SESSION["error"] = "
        <div class='alert alert-danger' role='alert'>
        Заполните все поля
        </div>";
        $link = "register.php";
    }
}
header("Location: /$link");
