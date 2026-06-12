<?php

class SupplierService
{
    private $repo;

    public function __construct($conn)
    {
        $this->repo = new SupplierRepository($conn);
    }

    public function getAll()
    {
        return array_map(fn($s) => $s->toArray(), $this->repo->findAll());
    }

    public function getById($id)
    {
        $s = $this->repo->findById($id);
        return $s ? $s->toArray() : null;
    }

    public function validate($data)
    {
        if (trim($data['name'] ?? '') === '' || trim($data['contact'] ?? '') === ''
            || trim($data['address'] ?? '') === '' || trim($data['business_type'] ?? '') === '') {
            return 'يرجى ملء جميع الحقول.';
        }
        return '';
    }

    public function create($data)
    {
        if (!$this->repo->create($data)) {
            throw new RuntimeException('حدث خطأ أثناء إضافة المورد.');
        }
    }

    public function update($id, $data)
    {
        if (!$this->repo->update($id, $data)) {
            throw new RuntimeException('حدث خطأ أثناء تحديث المورد.');
        }
    }

    public function delete($id)
    {
        if (!$this->repo->delete($id)) {
            throw new RuntimeException('تعذر حذف المورد، قد يكون مرتبطاً بأقمشة أو حركات.');
        }
    }
}
