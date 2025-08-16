<?php
require 'db.php';

// Xóa contact nếu có yêu cầu
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM contacts WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: index.php");
    exit();
}

// Lấy danh sách contact
$result = $conn->query("SELECT * FROM contacts ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Phone Book</title>
</head>
<body>
    <h2>Danh bạ</h2>
    <a href="add_contact.php">+ Thêm liên hệ</a>
    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Số điện thoại</th>
            <th>Hành động</th>
        </tr>
        <?php while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['id'] ?></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= htmlspecialchars($row['phone']) ?></td>
            <td>
                <a href="edit_contact.php?id=<?= $row['id'] ?>">Sửa</a> |
                <a href="index.php?delete=<?= $row['id'] ?>" onclick="return confirm('Xóa liên hệ này?');">Xóa</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </table>
</body>
</html>