<?php
require_once 'config.php';

// Chỉ cho phép xóa bằng phương thức POST để bảo mật tránh bị kích hoạt nhầm qua link GET
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    header('HTTP/1.1 405 Method Not Allowed');
    die('Phương thức yêu cầu không hợp lệ. Chỉ chấp nhận POST.');
}

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

if ($id > 0) {
    try {
        // Thực thi Prepared Statement xóa danh mục chống SQL Injection
        $stmt = db()->prepare('DELETE FROM categories WHERE id = ?');
        $stmt->execute([$id]);

        // Xóa thành công chuyển hướng về list.php (PRG pattern)
        header('Location: list.php?success=deleted');
        exit;
    } catch (PDOException $e) {
        die("Không thể xóa danh mục: " . htmlspecialchars($e->getMessage()));
    }
} else {
    die("ID danh mục không hợp lệ.");
}
?>
