<?php

class FabricSupplierLink
{
    public int $supplierId;
    public int $fabricId;
    public string $supplierName;
    public string $fabricName;

    public function __construct(int $supplierId = 0, int $fabricId = 0, string $supplierName = '', string $fabricName = '')
    {
        $this->supplierId = $supplierId;
        $this->fabricId = $fabricId;
        $this->supplierName = $supplierName;
        $this->fabricName = $fabricName;
    }

    public static function fromArray(array $row): self
    {
        return new self(
            (int) ($row['supplier_id'] ?? 0),
            (int) ($row['fabric_id'] ?? 0),
            (string) ($row['supplier_name'] ?? ''),
            (string) ($row['fabric_name'] ?? '')
        );
    }

    public function toArray(): array
    {
        return [
            'supplier_id' => $this->supplierId,
            'fabric_id' => $this->fabricId,
            'supplier_name' => $this->supplierName,
            'fabric_name' => $this->fabricName,
        ];
    }
}
