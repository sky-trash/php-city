<?php
$mysql = require_once "../connect.php";

$userId = $_POST["id"];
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
move_uploaded_file($fileTmp, $filePath);
        $sql = "UPDATE `applications` SET photo='$fileName', satus = '2' WHERE id = '$userId'";
        $applications = mysqli_query($mysql, $sql);
        $_SESSION["success"] = "
            <div class='alert alert-success' role='alert'>
            Вы успешно добавили фото
            </div>";
}
header("Location: /admin.php");
