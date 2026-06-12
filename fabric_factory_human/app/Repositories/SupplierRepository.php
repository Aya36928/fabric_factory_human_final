<?php

class SupplierRepository
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function findAll()
    {
        $result = $this->conn->query("SELECT * FROM suppliers ORDER BY supplier_id DESC");
        if (!$result) throw new RuntimeException('تعذر تحميل الموردين.');

        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = Supplier::fromArray($row);
        }
        return $list;
    }

    public function findById($id)
    {
        $stmt = $this->conn->prepare("SELECT * FROM suppliers WHERE supplier_id = ?");
        if (!$stmt) throw new RuntimeException('تعذر تحميل المورد.');

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        return $row ? Supplier::fromArray($row) : null;
    }

    public function findAllForSelection()
    {
        $result = $this->conn->query("SELECT supplier_id, name FROM suppliers ORDER BY name");
        if (!$result) throw new RuntimeException('تعذر تحميل الموردين.');

        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        return $list;
    }

    public function create($data)
    {
        $stmt = $this->conn->prepare("INSERT INTO suppliers (name, contact, address, business_type) VALUES (?, ?, ?, ?)");
        if (!$stmt) throw new RuntimeException('تعذر إضافة المورد.');

        $stmt->bind_param('ssss', $data['name'], $data['contact'], $data['address'], $data['business_type']);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $stmt = $this->conn->prepare("UPDATE suppliers SET name = ?, contact = ?, address = ?, business_type = ? WHERE supplier_id = ?");
        if (!$stmt) throw new RuntimeException('تعذر تحديث المورد.');

        $stmt->bind_param('ssssi', $data['name'], $data['contact'], $data['address'], $data['business_type'], $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM suppliers WHERE supplier_id = ?");
        if (!$stmt) throw new RuntimeException('تعذر حذف المورد.');

        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }
}
