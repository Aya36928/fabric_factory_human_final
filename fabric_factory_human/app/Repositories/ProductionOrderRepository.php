<?php

class ProductionOrderRepository
{
    private mysqli $connection;

    public function __construct(mysqli $connection)
    {
        $this->connection = $connection;
    }

    public function ensureSchema(): bool
    {
        require_once ROOT_PATH . '/database/migrations/production_orders_migration.php';
        return ensure_production_order_status_column($this->connection);
    }

    public function findAll(): array
    {
        $sql = "SELECT po.*, pl.name AS line_name, f.name AS fabric_name
                FROM production_orders po
                JOIN production_lines pl ON po.line_id = pl.line_id
                JOIN fabrics f ON po.fabric_id = f.fabric_id
                ORDER BY po.order_id DESC";

        $result = $this->connection->query($sql);
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل أوامر الإنتاج.');
        }

        $orders = [];
        while ($row = $result->fetch_assoc()) {
            $orders[] = ProductionOrder::fromArray($row);
        }

        return $orders;
    }

    public function findById(int $orderId): ?ProductionOrder
    {
        $stmt = $this->connection->prepare(
            "SELECT po.*, pl.name AS line_name, f.name AS fabric_name
             FROM production_orders po
             JOIN production_lines pl ON po.line_id = pl.line_id
             JOIN fabrics f ON po.fabric_id = f.fabric_id
             WHERE po.order_id = ?"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تحميل بيانات أمر الإنتاج.');
        }

        $stmt->bind_param('i', $orderId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;

        return $row ? ProductionOrder::fromArray($row) : null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO production_orders (line_id, fabric_id, quantity, start_date, end_date, status)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حفظ أمر الإنتاج.');
        }

        $stmt->bind_param(
            'iiisss',
            $data['line_id'],
            $data['fabric_id'],
            $data['quantity'],
            $data['start_date'],
            $data['end_date'],
            $data['status']
        );

        return $stmt->execute();
    }

    public function update(int $orderId, array $data): bool
    {
        $stmt = $this->connection->prepare(
            "UPDATE production_orders
             SET line_id = ?, fabric_id = ?, quantity = ?, start_date = ?, end_date = ?, status = ?
             WHERE order_id = ?"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز تحديث أمر الإنتاج.');
        }

        $stmt->bind_param(
            'iiisssi',
            $data['line_id'],
            $data['fabric_id'],
            $data['quantity'],
            $data['start_date'],
            $data['end_date'],
            $data['status'],
            $orderId
        );

        return $stmt->execute();
    }

    public function delete(int $orderId): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM production_orders WHERE order_id = ?");
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حذف أمر الإنتاج.');
        }

        $stmt->bind_param('i', $orderId);
        return $stmt->execute();
    }

    public function getProductionLines(): array
    {
        $result = $this->connection->query("SELECT line_id, name FROM production_lines ORDER BY name");
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل خطوط الإنتاج.');
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }

        return $items;
    }
}
