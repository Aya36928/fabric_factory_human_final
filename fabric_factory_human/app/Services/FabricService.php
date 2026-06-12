<?php

class FabricService
{
    private $repo;

    public function __construct($conn)
    {
        $this->repo = new FabricRepository($conn);
    }

    public function getAll()
    {
        $list = [];
        foreach ($this->repo->findAll() as $fabric) {
            $row = $fabric->toArray();
            $row['is_low_stock']  = (float)$row['quantity'] <= (int)$row['minimum_quantity'];
            $row['status_text']   = $row['is_low_stock'] ? 'منخفض' : 'متوفر';
            $row['status_class']  = $row['is_low_stock'] ? 'danger' : 'success';
            $list[] = $row;
        }
        return $list;
    }

    public function getById($id)
    {
        return $this->repo->findById($id);
    }

    public function validate($data)
    {
        if (trim($data['name'] ?? '') === '' || trim($data['type'] ?? '') === '') {
            return 'يرجى ملء جميع الحقول المطلوبة.';
        }
        if ((float)($data['unit_price'] ?? 0) <= 0) {
            return 'سعر الوحدة يجب أن يكون أكبر من صفر.';
        }
        if ((int)($data['quantity'] ?? 0) < 0 || (int)($data['minimum_quantity'] ?? 0) < 0) {
            return 'الكمية والحد الأدنى لا يمكن أن يكونا سالبين.';
        }
        return '';
    }

    public function create($data)
    {
        if (!$this->repo->create($data)) {
            throw new RuntimeException('حدث خطأ أثناء إضافة القماش.');
        }
    }

    public function update($id, $data)
    {
        if (!$this->repo->update($id, $data)) {
            throw new RuntimeException('حدث خطأ أثناء تحديث القماش.');
        }
    }

    public function delete($id)
    {
        if (!$this->repo->delete($id)) {
            throw new RuntimeException('تعذر حذف القماش، قد يكون مرتبطاً بسجلات أخرى.');
        }
    }
}
