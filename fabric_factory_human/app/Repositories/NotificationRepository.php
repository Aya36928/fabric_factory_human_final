<?php

class NotificationRepository
{
    public function __construct(private mysqli $connection)
    {
    }

    public function ensureSchema(): bool
    {
        $sql = "CREATE TABLE IF NOT EXISTS notifications (
            notification_id INT AUTO_INCREMENT PRIMARY KEY,
            type VARCHAR(50) NOT NULL,
            title VARCHAR(255) NOT NULL,
            message TEXT,
            is_read TINYINT(1) DEFAULT 0,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";

        return (bool) $this->connection->query($sql);
    }

    public function findAll(): array
    {
        $result = $this->connection->query("SELECT * FROM notifications ORDER BY created_at DESC");
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل بيانات التنبيهات حالياً.');
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = Notification::fromArray($row);
        }

        return $items;
    }

    public function markAsRead(int $notificationId): bool
    {
        $stmt = $this->connection->prepare("UPDATE notifications SET is_read = 1 WHERE notification_id = ?");
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز تحديث حالة التنبيه.');
        }

        $stmt->bind_param('i', $notificationId);
        return $stmt->execute();
    }

    public function delete(int $notificationId): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM notifications WHERE notification_id = ?");
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حذف التنبيه.');
        }

        $stmt->bind_param('i', $notificationId);
        return $stmt->execute();
    }

    public function countUnreadByType(string $type): int
    {
        $stmt = $this->connection->prepare(
            "SELECT COUNT(*) AS count FROM notifications WHERE type = ? AND is_read = 0"
        );
        if (!$stmt) {
            return 0;
        }

        $stmt->bind_param('s', $type);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : [];

        return (int) ($row['count'] ?? 0);
    }
}
