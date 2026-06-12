<?php

class UserRepository
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findAll()
    {
        $result = $this->conn->query("SELECT user_id, name, email, role FROM users ORDER BY user_id DESC");
        if (!$result) throw new RuntimeException('تعذر تحميل المستخدمين.');

        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = User::fromArray($row);
        }
        return $list;
    }

    public function findById($id)
    {
        $stmt = $this->conn->prepare("SELECT user_id, name, email, role FROM users WHERE user_id = ?");
        if (!$stmt) throw new RuntimeException('تعذر تحميل المستخدم.');

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ?: null;
    }

    public function emailExists($email, $excludeId = null)
    {
        if ($excludeId) {
            $stmt = $this->conn->prepare("SELECT 1 FROM users WHERE email = ? AND user_id != ?");
            $stmt->bind_param('si', $email, $excludeId);
        } else {
            $stmt = $this->conn->prepare("SELECT 1 FROM users WHERE email = ?");
            $stmt->bind_param('s', $email);
        }

        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }

    public function create($data)
    {
        $stmt = $this->conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        if (!$stmt) throw new RuntimeException('تعذر إضافة المستخدم.');

        $stmt->bind_param('ssss', $data['name'], $data['email'], $data['password'], $data['role']);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        if (!empty($data['password'])) {
            $stmt = $this->conn->prepare("UPDATE users SET name = ?, email = ?, password = ?, role = ? WHERE user_id = ?");
            $stmt->bind_param('ssssi', $data['name'], $data['email'], $data['password'], $data['role'], $id);
        } else {
            $stmt = $this->conn->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE user_id = ?");
            $stmt->bind_param('sssi', $data['name'], $data['email'], $data['role'], $id);
        }

        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE user_id = ?");
        if (!$stmt) throw new RuntimeException('تعذر حذف المستخدم.');

        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
