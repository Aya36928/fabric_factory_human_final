<?php

class ReturnItem
{
    public int $returnId;
    public string $itemName;
    public int $quantity;
    public string $reason;
    public ?string $date;
    public int $fabricId;
    public int $userId;
    public int $movementId;
    public string $fabricName;

    public function __construct(
        int $returnId = 0,
        string $itemName = '',
        int $quantity = 0,
        string $reason = '',
        ?string $date = null,
        int $fabricId = 0,
        int $userId = 0,
        int $movementId = 0,
        string $fabricName = ''
    ) {
        $this->returnId = $returnId;
        $this->itemName = $itemName;
        $this->quantity = $quantity;
        $this->reason = $reason;
        $this->date = $date;
        $this->fabricId = $fabricId;
        $this->userId = $userId;
        $this->movementId = $movementId;
        $this->fabricName = $fabricName;
    }

    public static function fromArray(array $row): self
    {
        return new self(
            (int) ($row['return_id'] ?? 0),
            (string) ($row['item_name'] ?? ''),
            (int) ($row['quantity'] ?? 0),
            (string) ($row['reason'] ?? ''),
            $row['date'] ?? null,
            (int) ($row['fabric_id'] ?? 0),
            (int) ($row['user_id'] ?? 0),
            (int) ($row['movement_id'] ?? 0),
            (string) ($row['fabric_name'] ?? '')
        );
    }

    public function toArray(): array
    {
        return [
            'return_id' => $this->returnId,
            'item_name' => $this->itemName,
            'quantity' => $this->quantity,
            'reason' => $this->reason,
            'date' => $this->date,
            'fabric_id' => $this->fabricId,
            'user_id' => $this->userId,
            'movement_id' => $this->movementId,
            'fabric_name' => $this->fabricName,
        ];
    }
}
