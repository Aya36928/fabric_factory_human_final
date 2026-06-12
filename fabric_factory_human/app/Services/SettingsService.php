<?php

class SettingsService
{
    private SettingsRepository $settingsRepository;

    public function __construct(mysqli $connection, ?SettingsRepository $settingsRepository = null)
    {
        $this->settingsRepository = $settingsRepository ?? new SettingsRepository($connection);
    }

    public function getSettings(): array
    {
        return $this->settingsRepository->getAll();
    }

    public function validate(array $data): string
    {
        if ($data['factory_name'] === '' || $data['factory_email'] === '') {
            return 'يرجى ملء البيانات المطلوبة';
        }

        if (!filter_var($data['factory_email'], FILTER_VALIDATE_EMAIL)) {
            return 'يرجى إدخال بريد إلكتروني صحيح.';
        }

        return '';
    }

    public function save(array $data): bool
    {
        return $this->settingsRepository->saveMany([
            'factory_name' => $data['factory_name'],
            'factory_email' => $data['factory_email'],
            'factory_phone' => $data['factory_phone'],
            'factory_address' => $data['factory_address'],
        ]);
    }

    public function getSystemInfo(): array
    {
        return [
            'version' => APP_VERSION,
            'installed_at' => date('Y-m-d'),
            'users_count' => $this->settingsRepository->countRows('users'),
            'fabrics_count' => $this->settingsRepository->countRows('fabrics'),
            'suppliers_count' => $this->settingsRepository->countRows('suppliers'),
            'production_lines_count' => $this->settingsRepository->countRows('production_lines'),
        ];
    }
}
