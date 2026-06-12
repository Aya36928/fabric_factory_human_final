<?php

class WasteRepository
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
                JOIN users u ON sm.user_id = u.user_id
                WHERE sm.type = 'WASTE'
                ORDER BY sm.date DESC";

        $result = $this->connection->query($sql);
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل سجلات الهدر.');
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = WasteRecord::fromArray($row);
        }

        return $items;
    }

    public function findById(int $movementId): ?WasteRecord
    {
        $stmt = $this->connection->prepare(
            "SELECT sm.*, f.name AS fabric_name, u.name AS user_name
             FROM stock_movements sm
             JOIN fabrics f ON sm.fabric_id = f.fabric_id
             JOIN users u ON sm.user_id = u.user_id
             WHERE sm.movement_id = ? AND sm.type = 'WASTE'"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تحميل سجل الهدر.');
        }

        $stmt->bind_param('i', $movementId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;

        return $row ? WasteRecord::fromArray($row) : null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO stock_movements (fabric_id, type, quantity, note, date, user_id)
             VALUES (?, 'WASTE', ?, ?, ?, ?)"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حفظ سجل الهدر.');
        }

        $stmt->bind_param('iissi', $data['fabric_id'], $data['quantity'], $data['reason'], $data['date'], $data['user_id']);
        return $stmt->execute();
    }

    public function delete(int $movementId): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM stock_movements WHERE movement_id = ? AND type = 'WASTE'");
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حذف سجل الهدر.');
        }

        $stmt->bind_param('i', $movementId);
        return $stmt->execute();
    }

    public function getStatistics(): array
    {
        $sql = "SELECT
                    f.name,
                    SUM(sm.quantity) AS total_waste,
                    COUNT(*) AS waste_count,
                    ROUND(
                        CASE
                            WHEN (f.quantity + SUM(sm.quantity)) > 0 THEN (SUM(sm.quantity) / (f.quantity + SUM(sm.quantity))) * 100
                            ELSE 0
                        END,
                        2
                    ) AS percentage
                FROM stock_movements sm
                JOIN fabrics f ON sm.fabric_id = f.fabric_id
                WHERE sm.type = 'WASTE'
                GROUP BY sm.fabric_id, f.name, f.quantity
                ORDER BY total_waste DESC";

        $result = $this->connection->query($sql);
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل إحصائيات الهدر.');
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }

        return $items;
    }
}
