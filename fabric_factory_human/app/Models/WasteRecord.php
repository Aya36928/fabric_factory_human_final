<?php

class WasteRecord
{
    public int $movementId;
    public int $fabricId;
    public int $quantity;
    public string $reason;
    public ?string $date;
    public int $userId;
    public string $fabricName;
    public string $userName;

    public function __construct(
        int $movementId = 0,
        int $fabricId = 0,
        int $quantity = 0,
        string $reason = '',
        ?string $date = null,
        int $userId = 0,
        string $fabricName = '',
        string $userName = ''
    ) {
        $this->movementId = $movementId;
        $this->fabricId = $fabricId;
        $this->quantity = $quantity;
        $this->reason = $reason;
        $this->date = $date;
        $this->userId = $userId;
        $this->fabricName = $fabricName;
        $this->userName = $userName;
    }

    public static function fromArray(array $row): self
    {
        return new self(
            (int) ($row['movement_id'] ?? 0),
            (int) ($row['fabric_id'] ?? 0),
            (int) ($row['quantity'] ?? 0),
            (string) ($row['note'] ?? ''),
            $row['date'] ?? null,
            (int) ($row['user_id'] ?? 0),
            (string) ($row['fabric_name'] ?? ''),
            (string) ($row['user_name'] ?? '')
        );
    }

    public function toArray(): array
    {
        return [
            'movement_id' => $this->movementId,
            'fabric_id' => $this->fabricId,
            'quantity' => $this->quantity,
            'note' => $this->reason,
            'date' => $this->date,
            'user_id' => $this->userId,
            'fabric_name' => $this->fabricName,
            'user_name' => $this->userName,
        ];
    }
}
