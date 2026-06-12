<?php

class StockMovementService
{
    private $movRepo;
    private $fabricRepo;
    private $conn;

    public function __construct($conn)
    {
        $this->conn       = $conn;
        $this->movRepo    = new StockMovementRepository($conn);
        $this->fabricRepo = new FabricRepository($conn);
    }

    public function boot()
    {
        if (!$this->movRepo->ensureSchema()) {
            throw new RuntimeException('تعذر تجهيز حركات المخزون.');
        }
    }

    public function getAll()
    {
        $list = [];
        foreach ($this->movRepo->findAll() as $mov) {
            $row = $mov->toArray();
            $isReturn = str_starts_with((string)($row['note'] ?? ''), 'RETURN:');

            $row['is_return_movement'] = $isReturn;
            $row['type_label'] = $isReturn ? 'مرتجع' : translate_status((string)$row['type']);
            $row['type_class'] = $isReturn ? 'info'
                : ($row['type'] === 'IN' ? 'success' : ($row['type'] === 'OUT' ? 'warning' : 'danger'));
            $row['details'] = $isReturn
                ? trim(substr((string)$row['note'], strlen('RETURN:')))
                : trim((string)($row['note'] ?? ''));

            $list[] = $row;
        }
        return $list;
    }

    public function getFabrics()
    {
        return $this->fabricRepo->findAllForSelection();
    }

    public function validate($data, $userId)
    {
        if ((int)($data['fabric_id'] ?? 0) <= 0 || (int)($data['quantity'] ?? 0) <= 0 || trim($data['date'] ?? '') === '') {
            return 'يرجى ملء جميع الحقول.';
        }
        if (!in_array($data['type'] ?? '', ['IN', 'OUT', 'WASTE'], true)) {
            return 'نوع الحركة غير صحيح.';
        }
        if ($userId <= 0) return 'تعذر تحديد المستخدم الحالي.';
        return '';
    }

    public function create($data, $userId)
    {
        $fabric = $this->fabricRepo->findById((int)$data['fabric_id']);
        if (!$fabric) throw new RuntimeException('القماش المحدد غير موجود.');

        $qty     = (int)$data['quantity'];
        $type    = $data['type'];
        $current = (float)$fabric['quantity'];

        if ($type !== 'IN' && $current < $qty) {
            throw new RuntimeException('الكمية الحالية غير كافية لتنفيذ هذه الحركة.');
        }

        $newQty = $type === 'IN' ? $current + $qty : $current - $qty;

        $this->conn->begin_transaction();
        try {
            if (!$this->movRepo->create([
                'fabric_id' => (int)$data['fabric_id'],
                'type'      => $type,
                'quantity'  => $qty,
                'note'      => trim($data['note'] ?? ''),
                'date'      => $data['date'],
                'user_id'   => $userId,
            ])) {
                throw new RuntimeException('حدث خطأ أثناء إضافة الحركة.');
            }

            if (!$this->fabricRepo->updateQuantity((int)$data['fabric_id'], $newQty)) {
                throw new RuntimeException('تعذر تحديث كمية القماش.');
            }

            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function delete($id)
    {
        $mov = $this->movRepo->findById($id);
        if (!$mov) throw new RuntimeException('الحركة غير موجودة.');

        if (str_starts_with($mov->note, 'RETURN:')) {
            throw new RuntimeException('حركات المرتجعات تُحذف من صفحة المرتجعات.');
        }

        $fabric = $this->fabricRepo->findById($mov->fabricId);
        if (!$fabric) throw new RuntimeException('القماش المرتبط بالحركة غير موجود.');

        $current = (float)$fabric['quantity'];
        $newQty  = $mov->type === 'IN' ? $current - $mov->quantity : $current + $mov->quantity;

        if ($newQty < 0) {
            throw new RuntimeException('لا يمكن حذف هذه الحركة لأن ذلك سيجعل المخزون سالباً.');
        }

        $this->conn->begin_transaction();
        try {
            if (!$this->fabricRepo->updateQuantity($mov->fabricId, $newQty)) {
                throw new RuntimeException('تعذر تحديث الكمية بعد الحذف.');
            }
            if (!$this->movRepo->deleteById($id)) {
                throw new RuntimeException('تعذر حذف الحركة.');
            }
            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }
}
