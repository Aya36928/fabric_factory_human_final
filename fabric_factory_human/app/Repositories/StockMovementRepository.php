<?php

class StockMovementRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function ensureSchema(): bool
    {
        require_once ROOT_PATH . '/database/migrations/stock_movements_migration.php';
        return ensure_stock_movement_note_column($this->connection);
    }

    public function findAll(): array
    {
        $sql = "SELECT sm.*, f.name AS fabric_name, u.name AS user_name
                FROM stock_movements sm
                JOIN fabrics f ON sm.fabric_id = f.fabric_id
                LEFT JOIN users u ON sm.user_id = u.user_id
                ORDER BY sm.date DESC";

        $result = $this->connection->query($sql);
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل حركات المخزون.');
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = StockMovement::fromArray($row);
        }

        return $items;
    }

    public function findById(int $movementId): ?StockMovement
    {
        $stmt = $this->connection->prepare(
            "SELECT sm.*, f.name AS fabric_name, u.name AS user_name
             FROM stock_movements sm
             JOIN fabrics f ON sm.fabric_id = f.fabric_id
             LEFT JOIN users u ON sm.user_id = u.user_id
             WHERE sm.movement_id = ?"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تحميل حركة المخزون.');
        }

        $stmt->bind_param('i', $movementId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;

        return $row ? StockMovement::fromArray($row) : null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO stock_movements (fabric_id, type, quantity, note, date, user_id)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حفظ حركة المخزون.');
        }

        $stmt->bind_param('isissi', $data['fabric_id'], $data['type'], $data['quantity'], $data['note'], $data['date'], $data['user_id']);
        return $stmt->execute();
    }

    public function createReturnMovement(int $fabricId, int $quantity, string $note, string $dateTime, int $userId): int
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO stock_movements (fabric_id, type, quantity, note, date, user_id)
             VALUES (?, 'IN', ?, ?, ?, ?)"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حركة المخزون الخاصة بالمرتجع.');
        }

        $stmt->bind_param('iissi', $fabricId, $quantity, $note, $dateTime, $userId);

        if (!$stmt->execute()) {
            throw new RuntimeException('تعذر حفظ حركة المخزون الخاصة بالمرتجع.');
        }

        return (int) $this->connection->insert_id;
    }

    public function updateReturnMovement(int $movementId, int $fabricId, int $quantity, string $note, string $dateTime, int $userId): bool
    {
        $stmt = $this->connection->prepare(
            "UPDATE stock_movements
             SET fabric_id = ?, type = 'IN', quantity = ?, note = ?, date = ?, user_id = ?
             WHERE movement_id = ?"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز تحديث حركة المخزون.');
        }

        $stmt->bind_param('iissii', $fabricId, $quantity, $note, $dateTime, $userId, $movementId);
        return $stmt->execute();
    }

    public function deleteById(int $movementId): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM stock_movements WHERE movement_id = ?");
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حذف حركة المخزون.');
        }

        $stmt->bind_param('i', $movementId);
        return $stmt->execute();
    }
}
