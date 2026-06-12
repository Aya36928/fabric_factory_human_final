<?php

class ProductionLineService
{
    private ProductionLineRepository $productionLineRepository;

    public function __construct(mysqli $connection, ?ProductionLineRepository $productionLineRepository = null)
    {
        $this->productionLineRepository = $productionLineRepository ?? new ProductionLineRepository($connection);
    }

    public function getAll(): array
    {
        $items = [];

        foreach ($this->productionLineRepository->findAll() as $line) {
            $row = $line->toArray();
            $row['status_class'] = $row['status'] === 'Active' ? 'success' : ($row['status'] === 'Maintenance' ? 'warning' : 'danger');
            $items[] = $row;
        }

        return $items;
    }

    public function getById(int $lineId): ?array
    {
        $line = $this->productionLineRepository->findById($lineId);
        return $line ? $line->toArray() : null;
    }

    public function validate(array $data): string
    {
        if (trim((string) ($data['name'] ?? '')) === '' || (int) ($data['capacity'] ?? 0) <= 0) {
            return 'يرجى ملء جميع الحقول.';
        }

        if (!in_array((string) ($data['status'] ?? ''), ['Active', 'Stopped', 'Maintenance'], true)) {
            return 'حالة خط الإنتاج غير صحيحة.';
        }

        return '';
    }

    public function create(array $data): void
    {
        if (!$this->productionLineRepository->create($data)) {
            throw new RuntimeException('حدث خطأ أثناء إضافة الخط.');
        }
    }

    public function update(int $lineId, array $data): void
    {
        if (!$this->productionLineRepository->update($lineId, $data)) {
            throw new RuntimeException('حدث خطأ أثناء تحديث الخط.');
        }
    }

    public function delete(int $lineId): void
    {
        if (!$this->productionLineRepository->delete($lineId)) {
            throw new RuntimeException('تعذر حذف خط الإنتاج. قد يكون مرتبطاً بأوامر حالية.');
        }
    }
}
