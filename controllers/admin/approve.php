<?php
$mysql = require_once "../connect.php";

$id = $_GET["id"];

$sql = "UPDATE `applications` SET satus = '2' WHERE id = '$id'";
$applications = mysqli_query($mysql, $sql);
header("Location: /admin.php");