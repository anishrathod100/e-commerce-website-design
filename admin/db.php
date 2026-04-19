<?php

$localhost = "localhost";
$username = "root";
$pass = "";
$dbname = "mystore";

$conn = mysqli_connect($localhost, $username, $pass, $dbname);

if ($conn) {
    // echo "Connected..";
}
