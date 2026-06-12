<?php

class FabricRepository
{
    private $conn;
    private $thresholdCol = null; // cached after first lookup

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    private function getThresholdCol()
    {
        if ($this->thresholdCol === null) {
            $this->thresholdCol = inventory_threshold_column($this->conn);
        }
        return $this->thresholdCol;
    }

    public function findAll()
    {
        $col    = $this->getThresholdCol();
        $result = $this->conn->query(
            "SELECT fabric_id, name, type, quantity, unit_price, {$col} AS minimum_quantity
             FROM fabrics ORDER BY fabric_id DESC"
        );

        if (!$result) throw new RuntimeException('تعذر تحميل الأقمشة.');

        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = Fabric::fromArray($row, 'minimum_quantity');
        }
        return $list;
    }

    public function findAllForSelection()
    {
        $result = $this->conn->query("SELECT fabric_id, name, quantity FROM fabrics ORDER BY name");
        if (!$result) throw new RuntimeException('تعذر تحميل قائمة الأقمشة.');

        $list = [];
        while ($row = $result->fetch_assoc()) {
            $list[] = $row;
        }
        return $list;
    }

    public function findById($id)
    {
        $col  = $this->getThresholdCol();
        $stmt = $this->conn->prepare(
            "SELECT fabric_id, name, type, quantity, unit_price, {$col} AS minimum_quantity
             FROM fabrics WHERE fabric_id = ?"
        );
        if (!$stmt) throw new RuntimeException('تعذر تحميل بيانات القماش.');

        $stmt->bind_param('i', $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();

        return $row ? Fabric::fromArray($row, 'minimum_quantity')->toArray() : null;
    }

    public function create($data)
    {
        $col  = $this->getThresholdCol();
        $stmt = $this->conn->prepare(
            "INSERT INTO fabrics (name, type, quantity, unit_price, {$col}) VALUES (?, ?, ?, ?, ?)"
        );
        if (!$stmt) throw new RuntimeException('تعذر حفظ القماش.');

        $stmt->bind_param('ssidi', $data['name'], $data['type'], $data['quantity'], $data['unit_price'], $data['minimum_quantity']);
        return $stmt->execute();
    }

    public function update($id, $data)
    {
        $col  = $this->getThresholdCol();
        $stmt = $this->conn->prepare(
            "UPDATE fabrics SET name = ?, type = ?, quantity = ?, unit_price = ?, {$col} = ? WHERE fabric_id = ?"
        );
        if (!$stmt) throw new RuntimeException('تعذر تحديث القماش.');

        $stmt->bind_param('ssidii', $data['name'], $data['type'], $data['quantity'], $data['unit_price'], $data['minimum_quantity'], $id);
        return $stmt->execute();
    }

    public function delete($id)
    {
        $stmt = $this->conn->prepare("DELETE FROM fabrics WHERE fabric_id = ?");
        if (!$stmt) throw new RuntimeException('تعذر حذف القماش.');

        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function updateQuantity($id, $qty)
    {
        $stmt = $this->conn->prepare("UPDATE fabrics SET quantity = ? WHERE fabric_id = ?");
        if (!$stmt) throw new RuntimeException('تعذر تحديث الكمية.');

        $stmt->bind_param('di', $qty, $id);
        return $stmt->execute();
    }
}
