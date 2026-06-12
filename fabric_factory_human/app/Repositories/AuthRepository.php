<?php

class AuthRepository
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findByEmail($email)
    {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE email = ?");
        if (!$stmt) throw new RuntimeException('خطأ في الاستعلام.');

        $stmt->bind_param('s', $email);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function updatePassword($userId, $hashed)
    {
        $stmt = $this->conn->prepare("UPDATE users SET password = ? WHERE user_id = ?");
        if (!$stmt) return false;

        $stmt->bind_param('si', $hashed, $userId);
        return $stmt->execute();
    }

    public function getAllForMigration()
    {
        $result = $this->conn->query("SELECT user_id, password FROM users");
        if (!$result) throw new RuntimeException('تعذر قراءة المستخدمين.');

        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }
        return $rows;
    }
}
