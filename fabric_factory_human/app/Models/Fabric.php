<?php

class Fabric
{
    public $fabricId;
    public $name;
    public $type;
    public $quantity;
    public $unitPrice;
    public $minimumQty;

    public function __construct($id = 0, $name = '', $type = '', $qty = 0, $price = 0, $minQty = 0)
    {
        $this->fabricId     = $id;
        $this->name         = $name;
        $this->type         = $type;
        $this->quantity     = $qty;
        $this->unitPrice    = $price;
        $this->minimumQty   = $minQty;
    }

    public static function fromArray($row, $thresholdCol = 'minimum_quantity')
    {
        return new self(
            (int)($row['fabric_id'] ?? 0),
            (string)($row['name'] ?? ''),
            (string)($row['type'] ?? ''),
            (float)($row['quantity'] ?? 0),
            (float)($row['unit_price'] ?? 0),
            (int)($row[$thresholdCol] ?? 0)
        );
    }

    public function toArray()
    {
        return [
            'fabric_id'        => $this->fabricId,
            'name'             => $this->name,
            'type'             => $this->type,
            'quantity'         => $this->quantity,
            'unit_price'       => $this->unitPrice,
            'minimum_quantity' => $this->minimumQty,
        ];
    }
}
