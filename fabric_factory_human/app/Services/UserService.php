<?php

class UserService
{
    private $repo;

    public function __construct($conn)
    {
        $this->repo = new UserRepository($conn);
    }

    public function getAll()
    {
        return array_map(fn($u) => $u->toArray(), $this->repo->findAll());
    }

    public function getById($id)
    {
        return $this->repo->findById($id);
    }

    public function validateCreate($data)
    {
        if (trim($data['name'] ?? '') === '' || trim($data['email'] ?? '') === ''
            || trim($data['password'] ?? '') === '' || trim($data['role'] ?? '') === '') {
            return 'يرجى ملء جميع الحقول.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'البريد الإلكتروني غير صحيح.';
        }
        if ($this->repo->emailExists($data['email'])) {
            return 'البريد الإلكتروني موجود بالفعل.';
        }
        return '';
    }

    public function validateUpdate($id, $data)
    {
        if (trim($data['name'] ?? '') === '' || trim($data['email'] ?? '') === '' || trim($data['role'] ?? '') === '') {
            return 'يرجى ملء جميع الحقول المطلوبة.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return 'البريد الإلكتروني غير صحيح.';
        }
        if ($this->repo->emailExists($data['email'], $id)) {
            return 'البريد الإلكتروني موجود بالفعل.';
        }
        return '';
    }

    public function create($data)
    {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        if (!$this->repo->create($data)) {
            throw new RuntimeException('حدث خطأ أثناء إضافة المستخدم.');
        }
    }

    public function update($id, $data)
    {
        if (!empty(trim($data['password'] ?? ''))) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        } else {
            unset($data['password']);
        }

        if (!$this->repo->update($id, $data)) {
            throw new RuntimeException('حدث خطأ أثناء تحديث المستخدم.');
        }
    }

    public function delete($id)
    {
        if (!$this->repo->delete($id)) {
            throw new RuntimeException('تعذر حذف المستخدم.');
        }
    }
}
