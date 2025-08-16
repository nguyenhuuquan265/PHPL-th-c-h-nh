<?php
require 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    if (!empty($name) && !empty($phone)) {
        $stmt = $conn->prepare("INSERT INTO contacts (name, phone) VALUES (?, ?)");
        $stmt->bind_param("ss", $name, $phone);
        $stmt->execute();
        $stmt->close();
        header("Location: index.php");
        exit();
    } else {
        $error = "Không được để trống!";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Thêm liên hệ</title>
</head>
<body>
    <h2>Thêm liên hệ mới</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post">
        Tên: <input type="text" name="name"><br><br>
        SĐT: <input type="text" name="phone"><br><br>
        <button type="submit">Thêm</button>
    </form>
    <br>
    <a href="index.php">Quay lại</a>
</body>
</html>