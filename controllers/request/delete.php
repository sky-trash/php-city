<?php
$mysql = require_once "../connect.php";

$id = $_GET["id"];

$sql = "DELETE FROM applications WHERE id = '$id'";
$delete = mysqli_query($mysql, $sql);

header("Location: /applications.php");
