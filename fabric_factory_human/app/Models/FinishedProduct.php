<?php

class FinishedProduct
{
    public int $productId;
    public string $name;
    public int $quantity;
    public int $orderId;
    public ?string $productionDate;
    public string $fabricName;

    public function __construct(
        int $productId = 0,
        string $name = '',
        int $quantity = 0,
        int $orderId = 0,
        ?string $productionDate = null,
        string $fabricName = ''
    ) {
        $this->productId = $productId;
        $this->name = $name;
        $this->quantity = $quantity;
        $this->orderId = $orderId;
        $this->productionDate = $productionDate;
        $this->fabricName = $fabricName;
    }

    public static function fromArray(array $row): self
    {
        return new self(
            (int) ($row['product_id'] ?? 0),
            (string) ($row['name'] ?? ''),
            (int) ($row['quantity'] ?? 0),
            (int) ($row['order_id'] ?? 0),
            $row['production_date'] ?? null,
            (string) ($row['fabric_name'] ?? '')
        );
    }

    public function toArray(): array
    {
        return [
            'product_id' => $this->productId,
            'name' => $this->name,
            'quantity' => $this->quantity,
            'order_id' => $this->orderId,
            'production_date' => $this->productionDate,
            'fabric_name' => $this->fabricName,
        ];
    }
}
