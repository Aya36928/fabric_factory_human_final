<?php

class ReturnService
{
    private $returnRepo;
    private $fabricRepo;
    private $movRepo;
    private $conn;

    public function __construct($conn)
    {
        $this->conn       = $conn;
        $this->returnRepo = new ReturnRepository($conn);
        $this->fabricRepo = new FabricRepository($conn);
        $this->movRepo    = new StockMovementRepository($conn);
    }

    public function boot()
    {
        if (!$this->returnRepo->ensureSchema()) {
            throw new RuntimeException('تعذر تجهيز جدول المرتجعات.');
        }
        if (!$this->movRepo->ensureSchema()) {
            throw new RuntimeException('تعذر تجهيز حركات المخزون.');
        }
    }

    public function getAll()
    {
        return array_map(fn($r) => $r->toArray(), $this->returnRepo->findAll());
    }

    public function getById($id)
    {
        $r = $this->returnRepo->findById($id);
        return $r ? $r->toArray() : null;
    }

    public function getFabrics()
    {
        return $this->fabricRepo->findAllForSelection();
    }

    public function validate($data, $userId)
    {
        if ((int)($data['fabric_id'] ?? 0) <= 0 || (int)($data['quantity'] ?? 0) <= 0 || $userId <= 0) {
            return 'يرجى ملء جميع الحقول المطلوبة.';
        }
        if (trim($data['date'] ?? '') === '') return 'يرجى إدخال التاريخ.';
        if (!$this->fabricRepo->findById((int)$data['fabric_id'])) return 'القماش المحدد غير موجود.';
        return '';
    }

    public function create($data, $userId)
    {
        $fabric = $this->getFabricOrFail((int)$data['fabric_id']);
        $date   = $this->formatDate((string)$data['date']);
        $note   = 'RETURN:' . ($data['reason'] !== '' ? ' ' . $data['reason'] : ' fabric return');

        $this->conn->begin_transaction();
        try {
            $newQty = (float)$fabric['quantity'] + (float)$data['quantity'];
            if (!$this->fabricRepo->updateQuantity((int)$data['fabric_id'], $newQty)) {
                throw new RuntimeException('تعذر تحديث كمية القماش.');
            }

            $movId = $this->movRepo->createReturnMovement(
                (int)$data['fabric_id'], (int)$data['quantity'], $note, $date, $userId
            );

            $saved = $this->returnRepo->create([
                'item_name'   => $fabric['name'],
                'quantity'    => (int)$data['quantity'],
                'reason'      => trim($data['reason'] ?? ''),
                'date'        => $data['date'],
                'fabric_id'   => (int)$data['fabric_id'],
                'user_id'     => $userId,
                'movement_id' => $movId,
            ]);

            if (!$saved) throw new RuntimeException('تعذر حفظ المرتجع.');

            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function update($id, $data, $userId)
    {
        $existing   = $this->returnRepo->findById($id);
        if (!$existing) throw new RuntimeException('المرتجع غير موجود.');

        $old        = $existing->toArray();
        $oldFabric  = $this->getFabricOrFail((int)$old['fabric_id']);
        $newFabric  = $this->getFabricOrFail((int)$data['fabric_id']);
        $date       = $this->formatDate((string)$data['date']);
        $note       = 'RETURN:' . ($data['reason'] !== '' ? ' ' . $data['reason'] : ' fabric return');

        $this->conn->begin_transaction();
        try {
            // undo old return effect on old fabric
            $oldQty = (float)$oldFabric['quantity'] - (float)$old['quantity'];
            if (!$this->fabricRepo->updateQuantity((int)$old['fabric_id'], $oldQty)) {
                throw new RuntimeException('تعذر إعادة كمية القماش القديمة.');
            }

            // apply new return to new (or same) fabric
            $base   = $old['fabric_id'] == $data['fabric_id'] ? $oldQty : (float)$newFabric['quantity'];
            $newQty = $base + (float)$data['quantity'];
            if (!$this->fabricRepo->updateQuantity((int)$data['fabric_id'], $newQty)) {
                throw new RuntimeException('تعذر تحديث كمية القماش الجديدة.');
            }

            if (!$this->movRepo->updateReturnMovement(
                (int)$old['movement_id'], (int)$data['fabric_id'],
                (int)$data['quantity'], $note, $date, $userId
            )) {
                throw new RuntimeException('تعذر تحديث حركة المخزون.');
            }

            if (!$this->returnRepo->update($id, [
                'item_name'   => $newFabric['name'],
                'quantity'    => (int)$data['quantity'],
                'reason'      => trim($data['reason'] ?? ''),
                'date'        => $data['date'],
                'fabric_id'   => (int)$data['fabric_id'],
                'user_id'     => $userId,
                'movement_id' => (int)$old['movement_id'],
            ])) {
                throw new RuntimeException('تعذر تحديث المرتجع.');
            }

            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    public function delete($id)
    {
        $existing = $this->returnRepo->findById($id);
        if (!$existing) throw new RuntimeException('المرتجع غير موجود.');

        $old    = $existing->toArray();
        $fabric = $this->getFabricOrFail((int)$old['fabric_id']);
        $newQty = (float)$fabric['quantity'] - (float)$old['quantity'];

        $this->conn->begin_transaction();
        try {
            if (!$this->fabricRepo->updateQuantity((int)$old['fabric_id'], $newQty)) {
                throw new RuntimeException('تعذر تحديث الكمية.');
            }
            if (!$this->movRepo->deleteById((int)$old['movement_id'])) {
                throw new RuntimeException('تعذر حذف حركة المخزون المرتبطة.');
            }
            if (!$this->returnRepo->deleteById($id)) {
                throw new RuntimeException('تعذر حذف المرتجع.');
            }
            $this->conn->commit();
        } catch (Exception $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    private function getFabricOrFail($id)
    {
        $fabric = $this->fabricRepo->findById($id);
        if (!$fabric) throw new RuntimeException('القماش المحدد غير موجود.');
        return $fabric;
    }

    private function formatDate($date)
    {
        $date = trim($date);
        if ($date === '') return date('Y-m-d H:i:s');
        return $date . ' 00:00:00';
    }
}
