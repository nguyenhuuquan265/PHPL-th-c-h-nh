<?php
require 'db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT * FROM contacts WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$contact = $result->fetch_assoc();
$stmt->close();

if (!$contact) {
    die("Không tìm thấy liên hệ.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name  = trim($_POST['name']);
    $phone = trim($_POST['phone']);

    if (!empty($name) && !empty($phone)) {
        $stmt = $conn->prepare("UPDATE contacts SET name=?, phone=? WHERE id=?");
        $stmt->bind_param("ssi", $name, $phone, $id);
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
    <title>Sửa liên hệ</title>
</head>
<body>
    <h2>Sửa liên hệ</h2>
    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
    <form method="post">
        Tên: <input type="text" name="name" value="<?= htmlspecialchars($contact['name']) ?>"><br><br>
        SĐT: <input type="text" name="phone" value="<?= htmlspecialchars($contact['phone']) ?>"><br><br>
        <button type="submit">Lưu</button>
    </form>
    <br>
    <a href="index.php">Quay lại</a>
</body>
</html>