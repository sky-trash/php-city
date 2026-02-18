<?php
$mysql = require_once "../connect.php";
$categ = $_POST["categ"];
$sub = $_POST["sub"];

$sql = "INSERT INTO `category`(category) VALUES ('$categ')";
$category = mysqli_query($mysql, $sql);
header("Location: /admin.php");