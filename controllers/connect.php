<?php
error_reporting(0);
session_start();
$mysql = mysqli_connect("localhost", "root", "root", "city");
return $mysql;