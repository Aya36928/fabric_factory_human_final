<?php

class FinishedProductService
{
    private FinishedProductRepository $finishedProductRepository;

    public function __construct(mysqli $connection, ?FinishedProductRepository $finishedProductRepository = null)
    {
        $this->finishedProductRepository = $finishedProductRepository ?? new FinishedProductRepository($connection);
    }

    public function getAll(): array
    {
        return array_map(
            static fn (FinishedProduct $product) => $product->toArray(),
            $this->finishedProductRepository->findAll()
        );
    }

    public function getById(int $productId): ?array
    {
        $product = $this->finishedProductRepository->findById($productId);
        return $product ? $product->toArray() : null;
    }

    public function getProductionOrders(): array
    {
        return $this->finishedProductRepository->getProductionOrders();
    }

    public function validate(array $data): string
    {
        if (trim((string) ($data['name'] ?? '')) === '' || (int) ($data['quantity'] ?? 0) <= 0 || (int) ($data['order_id'] ?? 0) <= 0) {
            return 'يرجى ملء جميع الحقول.';
        }

        if (trim((string) ($data['production_date'] ?? '')) === '') {
            return 'يرجى إدخال تاريخ الإنتاج.';
        }

        return '';
    }

    public function create(array $data): void
    {
        if (!$this->finishedProductRepository->create($data)) {
            throw new RuntimeException('حدث خطأ أثناء إضافة المنتج النهائي.');
        }
    }

    public function update(int $productId, array $data): void
    {
        if (!$this->finishedProductRepository->update($productId, $data)) {
            throw new RuntimeException('حدث خطأ أثناء تحديث المنتج النهائي.');
        }
    }

    public function delete(int $productId): void
    {
        if (!$this->finishedProductRepository->delete($productId)) {
            throw new RuntimeException('تعذر حذف المنتج النهائي.');
        }
    }
}
