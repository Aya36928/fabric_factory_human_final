<?php

class FinishedProductRepository
{
    public function __construct(private mysqli $connection)
    {
    }

    public function findAll(): array
    {
        $sql = "SELECT fp.*, po.order_id, f.name AS fabric_name
                FROM finished_products fp
                JOIN production_orders po ON fp.order_id = po.order_id
                JOIN fabrics f ON po.fabric_id = f.fabric_id
                ORDER BY fp.product_id DESC";

        $result = $this->connection->query($sql);
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل المنتجات النهائية.');
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = FinishedProduct::fromArray($row);
        }

        return $items;
    }

    public function findById(int $productId): ?FinishedProduct
    {
        $stmt = $this->connection->prepare(
            "SELECT fp.*, f.name AS fabric_name
             FROM finished_products fp
             JOIN production_orders po ON fp.order_id = po.order_id
             JOIN fabrics f ON po.fabric_id = f.fabric_id
             WHERE fp.product_id = ?"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تحميل بيانات المنتج النهائي.');
        }

        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;

        return $row ? FinishedProduct::fromArray($row) : null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO finished_products (name, quantity, order_id, production_date)
             VALUES (?, ?, ?, ?)"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حفظ المنتج النهائي.');
        }

        $stmt->bind_param('siis', $data['name'], $data['quantity'], $data['order_id'], $data['production_date']);
        return $stmt->execute();
    }

    public function update(int $productId, array $data): bool
    {
        $stmt = $this->connection->prepare(
            "UPDATE finished_products
             SET name = ?, quantity = ?, order_id = ?, production_date = ?
             WHERE product_id = ?"
        );

        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز تحديث المنتج النهائي.');
        }

        $stmt->bind_param('siisi', $data['name'], $data['quantity'], $data['order_id'], $data['production_date'], $productId);
        return $stmt->execute();
    }

    public function delete(int $productId): bool
    {
        $stmt = $this->connection->prepare("DELETE FROM finished_products WHERE product_id = ?");
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حذف المنتج النهائي.');
        }

        $stmt->bind_param('i', $productId);
        return $stmt->execute();
    }

    public function getProductionOrders(): array
    {
        $sql = "SELECT po.order_id, f.name AS fabric_name
                FROM production_orders po
                JOIN fabrics f ON po.fabric_id = f.fabric_id
                ORDER BY po.order_id DESC";

        $result = $this->connection->query($sql);
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل أوامر الإنتاج.');
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = $row;
        }

        return $items;
    }
}
