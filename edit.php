<?php
require_once 'config.php';

$error = '';
$row = null;

// Nhận ID từ GET
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    die("Yêu cầu không hợp lệ. Vui lòng cung cấp ID danh mục chính xác.");
}

// Lấy thông tin hiện tại của danh mục sử dụng Prepared Statement
try {
    $stmt = db()->prepare('SELECT id, name, description FROM categories WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
} catch (PDOException $e) {
    die("Lỗi lấy thông tin: " . htmlspecialchars($e->getMessage()));
}

// Nếu không tìm thấy -> Trả về lỗi 404
if (!$row) {
    header("HTTP/1.0 404 Not Found");
    die("Không tìm thấy danh mục yêu cầu.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validate tên danh mục dài từ 2 đến 100 ký tự
    $nameLen = mb_strlen($name);
    if ($nameLen < 2 || $nameLen > 100) {
        $error = 'Tên danh mục phải có độ dài từ 2 đến 100 ký tự!';
    } else {
        try {
            // Thực thi cập nhật dữ liệu chống SQL Injection
            $stmt = db()->prepare('UPDATE categories SET name = ?, description = ? WHERE id = ?');
            $stmt->execute([$name, $description, $id]);

            // Thành công chuyển hướng về list.php (PRG pattern)
            header('Location: list.php?success=updated');
            exit;
        } catch (PDOException $e) {
            // Xử lý trùng tên UNIQUE nếu đổi tên trùng với danh mục khác đã có
            if ($e->getCode() == 23000 || str_contains($e->getMessage(), '1062')) {
                $error = "Danh mục với tên '$name' đã tồn tại. Vui lòng nhập tên khác!";
            } else {
                $error = 'Lỗi cập nhật dữ liệu: ' . $e->getMessage();
            }
        }
    }
} else {
    // Điền dữ liệu cũ vào form nếu không phải POST
    $name = $row['name'];
    $description = $row['description'];
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chỉnh sửa danh mục — MiniShop</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container" style="max-width: 600px;">
        <div class="header">
            <div>
                <h1>Sửa danh mục</h1>
                <p>Cập nhật thông tin danh mục ID: <?php echo htmlspecialchars($row['id']); ?></p>
            </div>
        </div>

        <div class="content-area">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="edit.php?id=<?php echo $row['id']; ?>" method="POST">
                <div class="form-group">
                    <label for="name">Tên danh mục *</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Ví dụ: Bàn phím" value="<?php echo htmlspecialchars($name); ?>" required autocomplete="off">
                </div>

                <div class="form-group">
                    <label for="description">Mô tả chi tiết</label>
                    <textarea name="description" id="description" class="form-control" placeholder="Mô tả công dụng hoặc đặc điểm của danh mục"><?php echo htmlspecialchars($description); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Lưu lại</button>
                    <a href="list.php" class="btn btn-secondary">Hủy bỏ</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
