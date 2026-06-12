<?php

class ReturnRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function ensureSchema(): bool
    {
        $createTableSql = "CREATE TABLE IF NOT EXISTS returns (
            return_id INT AUTO_INCREMENT PRIMARY KEY,
            item_name VARCHAR(255) NOT NULL,
            quantity INT NOT NULL,
            reason TEXT,
            date DATE NOT NULL,
            fabric_id INT NULL,
            user_id INT NULL,
            movement_id INT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )";

        if (!$this->connection->query($createTableSql)) {
            return false;
        }

        $alterStatements = [
            "ALTER TABLE returns ADD COLUMN IF NOT EXISTS fabric_id INT NULL AFTER date",
            "ALTER TABLE returns ADD COLUMN IF NOT EXISTS user_id INT NULL AFTER fabric_id",
            "ALTER TABLE returns ADD COLUMN IF NOT EXISTS movement_id INT NULL AFTER user_id",
        ];

        foreach ($alterStatements as $statement) {
            if (!$this->connection->query($statement)) {
                return false;
            }
        }

        return true;
    }

    public function findAll(): array
    {
        $sql = "SELECT r.*, f.name AS fabric_name
                FROM returns r
                LEFT JOIN fabrics f ON r.fabric_id = f.fabric_id
                ORDER BY r.return_id DESC";

        $result = $this->connection->query($sql);
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل قائمة المرتجعات.');
        }

        $returns = [];
        while ($row = $result->fetch_assoc()) {
            $returns[] = ReturnItem::fromArray($row);
        }

        return $returns;
    }

    public function findById(int $returnId): ?ReturnItem
    {
        $stmt = $this->connection->prepare(
            "SELECT r.*, f.name AS fabric_name
             FROM returns r
             LEFT JOIN fabrics f ON r.fabric_id = f.fabric_id
             WHERE r.return_id = ?"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تحميل بيانات المرتجع.');
        }

        $stmt->bind_param('i', $returnId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;

        return $row ? ReturnItem::fromArray($row) : null;
    }

    public function create(array $data): int
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO returns (item_name, quantity, reason, date, fabric_id, user_id, movement_id)
             VALUES (?, ?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز عملية حفظ المرتجع.');
        }

        $stmt->bind_param(
            'sissiii',
            $data['item_name'],
            $data['quantity'],
            $data['reason'],
            $data['date'],
            $data['fabric_id'],
            $data['user_id'],
            $data['movement_id'],
        );

        if (!$stmt->execute()) {
            throw new RuntimeException('تعذر حفظ بيانات المرتجع.');
        }

        return (int) $this->connection->insert_id;
    }

    public function update(int $returnId, array $data): bool
    {
        $stmt = $this->connection->prepare(
            "UPDATE returns
             SET item_name = ?, quantity = ?, reason = ?, date = ?, fabric_id = ?, user_id = ?, movement_id = ?
             WHERE return_id = ?"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز عملية تحديث المرتجع.');
        }

        $stmt->bind_param(
            'sissiiii',
            $data['item_name'],
            $data['quantity'],
            $data['reason'],
            $data['date'],
            $data['fabric_id'],
            $data['user_id'],
            $data['movement_id'],
            $returnId,
        );

        return $stmt->execute();
    }

    public function deleteById(int $returnId): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM returns WHERE return_id = ?");
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز عملية حذف المرتجع.');
        }

        $stmt->bind_param('i', $returnId);
        return $stmt->execute();
    }
}
