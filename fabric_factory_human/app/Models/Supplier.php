<?php

class Supplier
{
    public $supplierId;
    public $name;
    public $contact;
    public $address;
    public $businessType;

    public function __construct($id = 0, $name = '', $contact = '', $address = '', $type = '')
    {
        $this->supplierId   = $id;
        $this->name         = $name;
        $this->contact      = $contact;
        $this->address      = $address;
        $this->businessType = $type;
    }

    public static function fromArray($row)
    {
        return new self(
            (int)($row['supplier_id'] ?? 0),
            (string)($row['name'] ?? ''),
            (string)($row['contact'] ?? ''),
            (string)($row['address'] ?? ''),
            (string)($row['business_type'] ?? '')
        );
    }

    public function toArray()
    {
        return [
            'supplier_id'   => $this->supplierId,
            'name'          => $this->name,
            'contact'       => $this->contact,
            'address'       => $this->address,
            'business_type' => $this->businessType,
        ];
    }
}
