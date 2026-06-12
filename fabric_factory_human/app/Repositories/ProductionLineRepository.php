<?php

class ProductionLineRepository
{
    public function __construct(private mysqli $connection)
    {
    }

    public function findAll(): array
    {
        $result = $this->connection->query("SELECT * FROM production_lines ORDER BY line_id DESC");
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل خطوط الإنتاج.');
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = ProductionLine::fromArray($row);
        }

        return $items;
    }

    public function findById(int $lineId): ?ProductionLine
    {
        $stmt = $this->connection->prepare("SELECT * FROM production_lines WHERE line_id = ?");
        if (!$stmt) {
            throw new RuntimeException('تعذر تحميل بيانات خط الإنتاج.');
        }

        $stmt->bind_param('i', $lineId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;

        return $row ? ProductionLine::fromArray($row) : null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO production_lines (name, capacity, status) VALUES (?, ?, ?)"
        );
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حفظ خط الإنتاج.');
        }

        $stmt->bind_param('sis', $data['name'], $data['capacity'], $data['status']);
        return $stmt->execute();
    }

    public function update(int $lineId, array $data): bool
    {
        $stmt = $this->connection->prepare(
            "UPDATE production_lines SET name = ?, capacity = ?, status = ? WHERE line_id = ?"
        );
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز تحديث خط الإنتاج.');
        }

        $stmt->bind_param('sisi', $data['name'], $data['capacity'], $data['status'], $lineId);
        return $stmt->execute();
    }

    public function delete(int $lineId): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM production_lines WHERE line_id = ?");
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حذف خط الإنتاج.');
        }

        $stmt->bind_param('i', $lineId);
        return $stmt->execute();
    }
}
