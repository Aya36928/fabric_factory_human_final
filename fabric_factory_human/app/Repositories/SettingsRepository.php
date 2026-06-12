<?php

class SettingsRepository
{
    public function __construct(private mysqli $connection)
    {
    }

    public function getAll(): array
    {
        $result = $this->connection->query("SELECT `key`, `value` FROM system_settings");
        if ($result === false) {
            throw new RuntimeException('تعذر تحميل الإعدادات الحالية.');
        }

        $settings = [];
        while ($row = $result->fetch_assoc()) {
            $settings[$row['key']] = $row['value'];
        }

        return $settings;
    }

    public function saveMany(array $settingsMap): bool
    {
        $this->connection->begin_transaction();

        try {
            $stmt = $this->connection->prepare("REPLACE INTO system_settings (`key`, `value`) VALUES (?, ?)");
            if (!$stmt) {
                throw new RuntimeException('تعذر تجهيز حفظ الإعدادات.');
            }

            foreach ($settingsMap as $key => $value) {
                $stmt->bind_param('ss', $key, $value);
                if (!$stmt->execute()) {
                    throw new RuntimeException('تعذر حفظ الإعدادات.');
                }
            }

            $this->connection->commit();
            return true;
        } catch (Throwable $exception) {
            $this->connection->rollback();
            return false;
        }
    }

    public function countRows(string $table): int
    {
        $allowed = ['users', 'fabrics', 'suppliers', 'production_lines'];
        if (!in_array($table, $allowed, true)) {
            return 0;
        }

        $result = $this->connection->query("SELECT COUNT(*) AS count FROM `{$table}`");
        return $result !== false ? (int) (($result->fetch_assoc()['count'] ?? 0)) : 0;
    }
}
