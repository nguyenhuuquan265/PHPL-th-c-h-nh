<?php
$host = "localhost";
$user = "root";     // thay bằng user MySQL của bạn
$pass = "";         // mật khẩu MySQL
$db   = "phonebook";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>