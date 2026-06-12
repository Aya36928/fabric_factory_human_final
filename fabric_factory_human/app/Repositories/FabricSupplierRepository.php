<?php

class FabricSupplierRepository
{
    public function __construct(private mysqli $connection)
    {
    }

    public function findAll(): array
    {
        $sql = "SELECT fs.*, s.name AS supplier_name, f.name AS fabric_name
                FROM fabric_suppliers fs
                JOIN suppliers s ON fs.supplier_id = s.supplier_id
                JOIN fabrics f ON fs.fabric_id = f.fabric_id
                ORDER BY s.name, f.name";

        $result = $this->connection->query($sql);
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل روابط الموردين والأقمشة.');
        }

        $items = [];
        while ($row = $result->fetch_assoc()) {
            $items[] = FabricSupplierLink::fromArray($row);
        }

        return $items;
    }

    public function exists(int $supplierId, int $fabricId): bool
    {
        $stmt = $this->connection->prepare(
            "SELECT 1 FROM fabric_suppliers WHERE supplier_id = ? AND fabric_id = ?"
        );
        if (!$stmt) {
            throw new RuntimeException('تعذر التحقق من الربط الحالي.');
        }

        $stmt->bind_param('ii', $supplierId, $fabricId);
        $stmt->execute();
        $result = $stmt->get_result();

        return $result !== false && $result->num_rows > 0;
    }

    public function create(int $supplierId, int $fabricId): bool
    {
        $stmt = $this->connection->prepare(
            "INSERT INTO fabric_suppliers (supplier_id, fabric_id) VALUES (?, ?)"
        );
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز إضافة الربط.');
        }

        $stmt->bind_param('ii', $supplierId, $fabricId);
        return $stmt->execute();
    }

    public function delete(int $supplierId, int $fabricId): bool
    {
        $stmt = $this->connection->prepare(
            "DELETE FROM fabric_suppliers WHERE supplier_id = ? AND fabric_id = ?"
        );
        if (!$stmt) {
            throw new RuntimeException('تعذر تجهيز حذف الربط.');
        }

        $stmt->bind_param('ii', $supplierId, $fabricId);
        return $stmt->execute();
    }
}
