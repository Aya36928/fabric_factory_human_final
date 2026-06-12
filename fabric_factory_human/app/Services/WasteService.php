<?php

class WasteService
{
    private $wasteRepo;
    private $fabricRepo;
    private $conn;

    public function __construct($conn)
    {
        $this->conn       = $conn;
        $this->wasteRepo  = new WasteRepository($conn);
        $this->fabricRepo = new FabricRepository($conn);
    }

    public function boot()
    {
        if (!$this->wasteRepo->ensureSchema()) {
            throw new RuntimeException('تعذر تجهيز سجل الهدر.');
        }
    }

    public function getAll()
    {
        return array_map(fn($r) => $r->toArray(), $this->wasteRepo->findAll());
    }

    public function getStatistics()
    {
        return $this->wasteRepo->getStatistics();
    }

    public function getFabrics()
    {
        return $this->fabricRepo->findAllForSelection();
    }

    public function validate($data, $userId)
    {
        if ((int)($data['fabric_id'] ?? 0) <= 0 || (int)($data['quantity'] ?? 0) <= 0 || trim($data['date'] ?? '') === '') {
            return 'يرجى تعبئة جميع الحقول المطلوبة بشكل صحيح.';
        }
        if ($userId <= 0) return 'تعذر تحديد المستخدم الحالي.';
        return '';
    }

    public function create($data, $userId)
    {
        $fabric = $this->fabricRepo->findById((int)$data['fabric_id']);
        if (!$fabric) throw new RuntimeException('القماش المحدد غير موجود.');

        $newQty = (float)$fabric['quantity'] - (int)$data['quantity'];
        if ($newQty < 0) throw new RuntimeException('الكمية الحالية لا تكفي لتسجيل هذا الهدر.');

        $this->conn->begin_transaction();
        try {
            if (!$this->wasteRepo->create([
                'fabric_id' => (int)$data['fabric_id'],
                'quantity'  => (int)$data['quantity'],
                'reason'    => trim($data['reason'] ?? ''),
                'date'      => $data['date'],
                'user_id'   => $userId,
            ])) {
                throw new RuntimeException('تعذر حفظ سجل الهدر.');
            }

            if (!$this->fabricRepo->updateQuantity((int)$data['fabric_id'], $newQty)) {
                throw new RuntimeException('تعذر تحديث كمية المخزون.');
            }

            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function delete($id)
    {
        $waste  = $this->wasteRepo->findById($id);
        if (!$waste) throw new RuntimeException('سجل الهدر غير موجود.');

        $fabric = $this->fabricRepo->findById($waste->fabricId);
        if (!$fabric) throw new RuntimeException('القماش المرتبط بالسجل غير موجود.');

        $newQty = (float)$fabric['quantity'] + $waste->quantity;

        $this->conn->begin_transaction();
        try {
            if (!$this->fabricRepo->updateQuantity($waste->fabricId, $newQty)) {
                throw new RuntimeException('تعذر إعادة الكمية للمخزون.');
            }
            if (!$this->wasteRepo->delete($id)) {
                throw new RuntimeException('تعذر حذف سجل الهدر.');
            }
            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }
}
