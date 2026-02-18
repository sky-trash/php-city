<?php
$mysql = require_once "../connect.php";

$userId = $_SESSION["user"]["id"];
$name = $_POST["name"];
$desctiption = $_POST["desctiption"];
$category = $_POST["category"];
// $photo = $_POST["photo"];
$sub = $_POST["sub"];

$fileName = $_FILES["photo"]["name"];
$fileType = $_FILES["photo"]["type"];
$fileSize = $_FILES["photo"]["size"];
$fileTmp = $_FILES["photo"]["tmp_name"];

$format = explode(".", $fileName);
$format = end($format);

$fileName = date("dmHys") . "-" . rand(1000, 9999) . "." . $format;
$filePath = "../../data_file/images/$fileName";

if ($sub) {
    if ($name && $desctiption && $category) {
        move_uploaded_file($fileTmp, $filePath);
        $sql = "INSERT INTO applications (name, description, category, photo, user_id) VALUES ('$name','$desctiption','$category','$fileName', '$userId')";
        $applications = mysqli_query($mysql, $sql);
        $_SESSION["success"] = "
            <div class='alert alert-success' role='alert'>
            Вы успешно добавили заявку
            </div>";
    } else {
        $_SESSION["error"] = "
            <div class='alert alert-danger' role='alert'>
            Заполните все поля
            </div>";
    }
}
header("Location: /request.php");
