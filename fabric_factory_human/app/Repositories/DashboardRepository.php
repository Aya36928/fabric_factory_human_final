<?php

class DashboardRepository
{
    public function __construct(private mysqli $connection)
    {
    }

    public function countFabrics(): int
    {
        return $this->fetchCount("SELECT COUNT(*) AS count FROM fabrics");
    }

    public function countProductionLines(): int
    {
        return $this->fetchCount("SELECT COUNT(*) AS count FROM production_lines");
    }

    public function countSuppliers(): int
    {
        return $this->fetchCount("SELECT COUNT(*) AS count FROM suppliers");
    }

    public function getTodayProduction(string $date): float
    {
        return $this->fetchTotalByDate(
            "SELECT SUM(quantity) AS total FROM production_orders WHERE DATE(start_date) = ?",
            $date
        );
    }

    public function getTodayMovements(string $date): int
    {
        return (int) $this->fetchTotalByDate(
            "SELECT COUNT(*) AS total FROM stock_movements WHERE DATE(date) = ?",
            $date
        );
    }

    public function getRecentActivities(int $limit = 10): array
    {
        $limit = max(1, $limit);
        $sql = "SELECT sm.*, f.name AS fabric_name
                FROM stock_movements sm
                LEFT JOIN fabrics f ON sm.fabric_id = f.fabric_id
                ORDER BY sm.date DESC
                LIMIT {$limit}";

        $result = $this->connection->query($sql);
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل آخر الأنشطة.');
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }

        return $items;
    }

    public function getProductionLineStatuses(): array
    {
        $result = $this->connection->query("SELECT * FROM production_lines ORDER BY line_id ASC");
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل حالة خطوط الإنتاج.');
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }

        return $items;
    }

    private function fetchCount(string $sql): int
    {
        $result = $this->connection->query($sql);
        if ($result === false) {
            return 0;
        }

        $row = $result->fetch_assoc();
        return (int) ($row['count'] ?? 0);
    }

    private function fetchTotalByDate(string $sql, string $date): float
    {
        $stmt = $this->connection->prepare($sql);
        if (!$stmt) {
            return 0;
        }

        $stmt->bind_param('s', $date);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : [];

        return (float) ($row['total'] ?? 0);
    }
}
