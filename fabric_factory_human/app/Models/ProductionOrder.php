<?php

class ProductionOrder
{
    public int $orderId;
    public int $lineId;
    public int $fabricId;
    public int $quantity;
    public ?string $startDate;
    public ?string $endDate;
    public string $status;
    public string $lineName;
    public string $fabricName;

    public function __construct(
        int $orderId = 0,
        int $lineId = 0,
        int $fabricId = 0,
        int $quantity = 0,
        ?string $startDate = null,
        ?string $endDate = null,
        string $status = 'pending',
        string $lineName = '',
        string $fabricName = ''
    ) {
        $this->orderId = $orderId;
        $this->lineId = $lineId;
        $this->fabricId = $fabricId;
        $this->quantity = $quantity;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->status = $status;
        $this->lineName = $lineName;
        $this->fabricName = $fabricName;
    }

    public static function fromArray(array $row): self
    {
        return new self(
            (int) ($row['order_id'] ?? 0),
            (int) ($row['line_id'] ?? 0),
            (int) ($row['fabric_id'] ?? 0),
            (int) ($row['quantity'] ?? 0),
            $row['start_date'] ?? null,
            $row['end_date'] ?? null,
            (string) ($row['status'] ?? 'pending'),
            (string) ($row['line_name'] ?? ''),
            (string) ($row['fabric_name'] ?? '')
        );
    }

    public function toArray(): array
    {
        return [
            'order_id' => $this->orderId,
            'line_id' => $this->lineId,
            'fabric_id' => $this->fabricId,
            'quantity' => $this->quantity,
            'start_date' => $this->startDate,
            'end_date' => $this->endDate,
            'status' => $this->status,
            'line_name' => $this->lineName,
            'fabric_name' => $this->fabricName,
        ];
    }
}
