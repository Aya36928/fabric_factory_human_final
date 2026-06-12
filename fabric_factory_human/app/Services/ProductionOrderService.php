<?php

class ProductionOrderService
{
    private ProductionOrderRepository $productionOrderRepository;
    private FabricRepository $fabricRepository;

    public function __construct(
        private mysqli $connection,
        ?ProductionOrderRepository $productionOrderRepository = null,
        ?FabricRepository $fabricRepository = null
    ) {
        $this->productionOrderRepository = $productionOrderRepository ?? new ProductionOrderRepository($connection);
        $this->fabricRepository = $fabricRepository ?? new FabricRepository($connection);
    }

    public function boot(): void
    {
        if (!$this->productionOrderRepository->ensureSchema()) {
            throw new RuntimeException('تعذر تجهيز حالة أوامر الإنتاج.');
        }
    }

    public function getAll(): array
    {
        return array_map(static fn (ProductionOrder $order) => $order->toArray(), $this->productionOrderRepository->findAll());
    }

    public function getById(int $orderId): ?array
    {
        $order = $this->productionOrderRepository->findById($orderId);
        return $order ? $order->toArray() : null;
    }

    public function getProductionLines(): array
    {
        return $this->productionOrderRepository->getProductionLines();
    }

    public function getFabrics(): array
    {
        return $this->fabricRepository->findAllForSelection();
    }

    public function validate(array $data): string
    {
        $status = (string) ($data['status'] ?? 'pending');
        $allowedStatuses = ['pending', 'in_progress', 'completed', 'cancelled'];

        if ((int) ($data['line_id'] ?? 0) <= 0 || (int) ($data['fabric_id'] ?? 0) <= 0 || (int) ($data['quantity'] ?? 0) <= 0) {
            return 'يرجى ملء جميع الحقول المطلوبة.';
        }

        if (trim((string) ($data['start_date'] ?? '')) === '') {
            return 'يرجى إدخال تاريخ البدء.';
        }

        if (!in_array($status, $allowedStatuses, true)) {
            return 'حالة أمر الإنتاج غير صحيحة.';
        }

        return '';
    }

    public function create(array $data): void
    {
        if (!$this->productionOrderRepository->create($data)) {
            throw new RuntimeException('حدث خطأ أثناء إضافة أمر الإنتاج.');
        }
    }

    public function update(int $orderId, array $data): void
    {
        if (!$this->productionOrderRepository->update($orderId, $data)) {
            throw new RuntimeException('حدث خطأ أثناء تحديث أمر الإنتاج.');
        }
    }

    public function delete(int $orderId): void
    {
        if (!$this->productionOrderRepository->delete($orderId)) {
            throw new RuntimeException('تعذر حذف أمر الإنتاج. قد يكون مرتبطاً بمنتجات نهائية.');
        }
    }
}
