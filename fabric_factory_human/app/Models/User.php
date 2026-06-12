<?php

class User
{
    public $userId;
    public $name;
    public $email;
    public $role;

    public function __construct($id = 0, $name = '', $email = '', $role = '')
    {
        $this->userId = $id;
        $this->name   = $name;
        $this->email  = $email;
        $this->role   = $role;
    }

    public static function fromArray($row)
    {
        return new self(
            (int)($row['user_id'] ?? 0),
            (string)($row['name'] ?? ''),
            (string)($row['email'] ?? ''),
            (string)($row['role'] ?? '')
        );
    }

    public function toArray()
    {
        return [
            'user_id' => $this->userId,
            'name'    => $this->name,
            'email'   => $this->email,
            'role'    => $this->role,
        ];
    }
}
