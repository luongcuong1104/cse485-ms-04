<?php
require_once 'config.php';

$error = '';
$name = '';
$description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // [Nhiệm vụ A] Thực hiện trim và các kiểm tra validate
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validate tên danh mục dài 2 - 100
    $nameLen = mb_strlen($name);
    if ($nameLen < 2 || $nameLen > 100) {
        $error = 'Tên danh mục phải có độ dài từ 2 đến 100 ký tự!';
    } else {
        try {
            // Sử dụng prepare/execute chống SQL Injection
            $stmt = db()->prepare('INSERT INTO categories (name, description) VALUES (?, ?)');
            $stmt->execute([$name, $description]);

            // Thành công chuyển hướng về list.php (PRG pattern)
            header('Location: list.php?success=created');
            exit;
        } catch (PDOException $e) {
            // [Nhiệm vụ A] Xử lý trùng tên UNIQUE không để lỗi trang trắng
            if ($e->getCode() == 23000 || str_contains($e->getMessage(), '1062')) {
                $error = "Danh mục với tên '$name' đã tồn tại. Vui lòng nhập tên khác!";
            } else {
                $error = 'Lỗi lưu dữ liệu: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thêm danh mục mới — MiniShop</title>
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
                <h1>Thêm danh mục</h1>
                <p>Nhập thông tin danh mục sản phẩm mới</p>
            </div>
        </div>

        <div class="content-area">
            <?php if (!empty($error)): ?>
                <div class="alert alert-danger">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <form action="create.php" method="POST">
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
