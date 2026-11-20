<?php
// ==============================================================
// CORE DB: KẾT NỐI VÀ THAO TÁC CƠ SỞ DỮ LIỆU MYSQL (PDO SINGLETON)
// ==============================================================

namespace Core;

use PDO;
use PDOException;

class DB {
    protected ?PDO $pdo = null;
    public string $lastError = '';
    private static ?PDO $instance = null;
    private static ?string $connectionError = null;

    /**
     * Khởi tạo đối tượng DB cho các lớp Model kế thừa (extends DB)
     */
    public function __construct() {
        $this->pdo = self::getConnection();
        if (!$this->pdo && self::$connectionError) {
            $this->lastError = self::$connectionError;
        }
    }

    /**
     * Lấy thực thể PDO Singleton duy nhất
     */
    public static function getConnection(): ?PDO {
        if (self::$instance === null) {
            $dsn = "mysql:host=" . Config::DB_HOST . ";dbname=" . Config::DB_NAME . ";charset=" . Config::DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];

            try {
                self::$instance = new PDO($dsn, Config::DB_USER, Config::DB_PASS, $options);
            } catch (PDOException $e) {
                self::$connectionError = $e->getMessage();
                error_log("Database Connection Error: " . $e->getMessage());
                return null;
            }
        }

        return self::$instance;
    }

    /**
     * Kiểm tra trạng thái kết nối CSDL
     */
    public static function isConnected(): bool {
        return self::getConnection() !== null;
    }

    /**
     * Lấy thông báo lỗi kết nối nếu có
     */
    public static function getError(): ?string {
        return self::$connectionError;
    }

    /**
     * Thực thi truy vấn SELECT trả về nhiều dòng
     */
    public static function fetchAll(string $sql, array $params = []): array {
        $db = self::getConnection();
        if (!$db) return [];
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Thực thi truy vấn SELECT trả về 1 dòng
     */
    public static function fetchOne(string $sql, array $params = []): ?array {
        $db = self::getConnection();
        if (!$db) return null;
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch();
        return $result ?: null;
    }

    /**
     * Thực thi truy vấn INSERT, UPDATE, DELETE và trả về số dòng bị ảnh hưởng
     */
    public static function execute(string $sql, array $params = []): int {
        $db = self::getConnection();
        if (!$db) return 0;
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->rowCount();
    }

    /**
     * Lấy ID vừa được INSERT
     */
    public static function lastInsertId(): string {
        $db = self::getConnection();
        return $db ? $db->lastInsertId() : '0';
    }

    /**
     * Bắt đầu một Database Transaction
     */
    public static function beginTransaction(): bool {
        $db = self::getConnection();
        return $db ? $db->beginTransaction() : false;
    }

    /**
     * Hoàn tất Database Transaction (Commit)
     */
    public static function commit(): bool {
        $db = self::getConnection();
        return $db ? $db->commit() : false;
    }

    /**
     * Hủy bỏ Database Transaction (Rollback)
     */
    public static function rollBack(): bool {
        $db = self::getConnection();
        return $db ? $db->rollBack() : false;
    }
}
