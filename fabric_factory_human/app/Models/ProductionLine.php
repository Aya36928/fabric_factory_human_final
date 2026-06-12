<?php

class ProductionLine
{
    public int $lineId;
    public string $name;
    public int $capacity;
    public string $status;

    public function __construct(int $lineId = 0, string $name = '', int $capacity = 0, string $status = 'Active')
    {
        $this->lineId = $lineId;
        $this->name = $name;
        $this->capacity = $capacity;
        $this->status = $status;
    }

    public static function fromArray(array $row): self
    {
        return new self(
            (int) ($row['line_id'] ?? 0),
            (string) ($row['name'] ?? ''),
            (int) ($row['capacity'] ?? 0),
            (string) ($row['status'] ?? 'Active')
        );
    }

    public function toArray(): array
    {
        return [
            'line_id' => $this->lineId,
            'name' => $this->name,
            'capacity' => $this->capacity,
            'status' => $this->status,
        ];
    }
}
