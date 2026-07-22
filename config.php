<?php
/**
 * @return PDO
 */
function db(): PDO {
    static $pdo = null;

    if ($pdo === null) {
        $host = '127.0.0.1';
        $db   = 'minishop_cse485';
        $user = 'root';
        $pass = ''; // Mặc định của XAMPP trống
        $charset = 'utf8mb4';
        
        // Dùng cổng 3306 (hoặc đổi thành 3307 nếu XAMPP của bạn cấu hình cổng khác)
        $dsn = "mysql:host=$host;port=3306;dbname=$db;charset=$charset";
        
        // [Lý thuyết - 1.4] Khai báo các Option PDO khuyên dùng
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,  // Lỗi -> Exception
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,        // Trả về mảng kết hợp
            PDO::ATTR_EMULATE_PREPARES   => false,                   // Tắt giả lập prepares
        ];

        try {
            $pdo = new PDO($dsn, $user, $pass, $options);
        } catch (PDOException $e) {
            die("Kết nối CSDL thất bại: " . htmlspecialchars($e->getMessage()));
        }
    }

    return $pdo;
}
