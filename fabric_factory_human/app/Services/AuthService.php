<?php

class AuthService
{
    private $repo;

    public function __construct($conn)
    {
        $this->repo = new AuthRepository($conn);
    }

    public function authenticate($email, $password)
    {
        if ($email === '' || $password === '') {
            return ['success' => false, 'error' => 'يرجى ملء جميع الحقول'];
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['success' => false, 'error' => 'صيغة البريد الإلكتروني غير صحيحة'];
        }

        $user = $this->repo->findByEmail($email);
        if (!$user) {
            return ['success' => false, 'error' => 'البريد الإلكتروني غير موجود'];
        }

        $stored = (string)($user['password'] ?? '');
        $ok = password_verify($password, $stored);

        // support plain-text passwords from old installs, upgrade them automatically
        if (!$ok && $stored !== '' && hash_equals($stored, $password)) {
            $ok = true;
            $this->repo->updatePassword((int)$user['user_id'], password_hash($password, PASSWORD_DEFAULT));
        }

        if (!$ok) {
            return ['success' => false, 'error' => 'كلمة المرور غير صحيحة'];
        }

        // set session
        $_SESSION['user_id']    = $user['user_id'];
        $_SESSION['user_name']  = $user['name'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['user_role']  = $user['role'];

        return ['success' => true];
    }

    // upgrade all plain-text passwords in the DB to bcrypt
    public function migratePlainPasswords()
    {
        $count = 0;
        foreach ($this->repo->getAllForMigration() as $row) {
            $pw = (string)($row['password'] ?? '');
            if ($pw === '' || str_starts_with($pw, '$2y$')) continue;

            $this->repo->updatePassword((int)$row['user_id'], password_hash($pw, PASSWORD_DEFAULT));
            $count++;
        }
        return $count;
    }
}
