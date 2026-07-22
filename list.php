<?php
require_once 'config.php';

// Đọc danh sách danh mục từ database
try {
    $rows = db()->query('SELECT id, name, description, created_at FROM categories ORDER BY id')->fetchAll();
} catch (PDOException $e) {
    die("Lỗi truy vấn CSDL: " . htmlspecialchars($e->getMessage()));
}

// Thông báo kết quả thực hiện hành động CRUD (PRG Pattern)
$message = '';
$messageClass = '';
if (isset($_GET['success'])) {
    $messageClass = 'alert-success';
    switch ($_GET['success']) {
        case 'created':
            $message = 'Thêm danh mục mới thành công!';
            break;
        case 'updated':
            $message = 'Cập nhật danh mục thành công!';
            break;
        case 'deleted':
            $message = 'Xóa danh mục thành công!';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Danh mục sản phẩm — MiniShop</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div>
                <h1>MiniShop</h1>
                <p>Quản lý danh mục sản phẩm</p>
            </div>
            <a href="create.php" class="btn btn-primary" style="background-color: #ffffff; color: var(--primary);">Thêm danh mục</a>
        </div>

        <div class="content-area">
            <?php if (!empty($message)): ?>
                <div class="alert <?php echo $messageClass; ?>">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th style="width: 10%;">ID</th>
                            <th style="width: 25%;">Tên danh mục</th>
                            <th style="width: 40%;">Mô tả</th>
                            <th style="width: 25%; text-align: center;">Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($rows)): ?>
                            <tr>
                                <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 2rem;">Chưa có danh mục nào trong hệ thống.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($rows as $row): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($row['id']); ?></strong></td>
                                    <td><span class="product-name"><?php echo htmlspecialchars($row['name']); ?></span></td>
                                    <td><span style="color: var(--text-muted);"><?php echo htmlspecialchars($row['description'] ?? ''); ?></span></td>
                                    <td style="text-align: center;">
                                        <div class="actions-cell" style="justify-content: center;">
                                            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-secondary btn-sm">Sửa</a>
                                            
                                            <!-- [Nhiệm vụ C] Xóa danh mục bằng phương thức POST và xác nhận bằng JS -->
                                            <form action="delete.php" method="POST" onsubmit="return confirm('Bạn có chắc chắn muốn xóa danh mục này?');" style="display: inline;">
                                                <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                                <button type="submit" class="btn btn-danger btn-sm">Xóa</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
