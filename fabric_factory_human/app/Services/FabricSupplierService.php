<?php

class FabricSupplierService
{
    private FabricSupplierRepository $fabricSupplierRepository;
    private SupplierRepository $supplierRepository;
    private FabricRepository $fabricRepository;

    public function __construct(
        mysqli $connection,
        ?FabricSupplierRepository $fabricSupplierRepository = null,
        ?SupplierRepository $supplierRepository = null,
        ?FabricRepository $fabricRepository = null
    ) {
        $this->fabricSupplierRepository = $fabricSupplierRepository ?? new FabricSupplierRepository($connection);
        $this->supplierRepository = $supplierRepository ?? new SupplierRepository($connection);
        $this->fabricRepository = $fabricRepository ?? new FabricRepository($connection);
    }

    public function getAllLinks(): array
    {
        return array_map(static fn (FabricSupplierLink $item) => $item->toArray(), $this->fabricSupplierRepository->findAll());
    }

    public function getSuppliers(): array
    {
        return $this->supplierRepository->findAllForSelection();
    }

    public function getFabrics(): array
    {
        return $this->fabricRepository->findAllForSelection();
    }

    public function validate(int $supplierId, int $fabricId): string
    {
        if ($supplierId <= 0 || $fabricId <= 0) {
            return 'يرجى اختيار مورد وقماش.';
        }

        return '';
    }

    public function create(int $supplierId, int $fabricId): void
    {
        if ($this->fabricSupplierRepository->exists($supplierId, $fabricId)) {
            throw new RuntimeException('هذا الربط موجود بالفعل.');
        }

        if (!$this->fabricSupplierRepository->create($supplierId, $fabricId)) {
            throw new RuntimeException('حدث خطأ أثناء إضافة الربط.');
        }
    }

    public function delete(int $supplierId, int $fabricId): void
    {
        if (!$this->fabricSupplierRepository->delete($supplierId, $fabricId)) {
            throw new RuntimeException('تعذر حذف الربط المطلوب.');
        }
    }
}
