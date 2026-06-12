<?php

class NotificationService
{
    private NotificationRepository $notificationRepository;

    public function __construct(
        private mysqli $connection,
        ?NotificationRepository $notificationRepository = null
    ) {
        $this->notificationRepository = $notificationRepository ?? new NotificationRepository($connection);
    }

    public function boot(): void
    {
        if (!$this->notificationRepository->ensureSchema()) {
            throw new RuntimeException('تعذر تجهيز جدول التنبيهات.');
        }

        sync_low_stock_notification($this->connection);
    }

    public function getAll(): array
    {
        $items = [];

        foreach ($this->notificationRepository->findAll() as $notification) {
            $row = $notification->toArray();
            $row['type_class'] = $row['type'] === 'low_stock'
                ? 'warning'
                : ($row['type'] === 'line_stopped' ? 'danger' : 'info');
            $row['status_text'] = (int) $row['is_read'] === 1 ? 'مقروء' : 'جديد';
            $row['status_class'] = (int) $row['is_read'] === 1 ? 'info' : 'danger';
            $items[] = $row;
        }

        return $items;
    }

    public function markAsRead(int $notificationId): void
    {
        if (!$this->notificationRepository->markAsRead($notificationId)) {
            throw new RuntimeException('تعذر تحديث حالة التنبيه.');
        }
    }

    public function delete(int $notificationId): void
    {
        if (!$this->notificationRepository->delete($notificationId)) {
            throw new RuntimeException('تعذر حذف التنبيه.');
        }
    }

    public function getSummary(): array
    {
        return [
            'low_stock' => low_stock_count($this->connection),
            'line_stopped' => $this->notificationRepository->countUnreadByType('line_stopped'),
            'high_waste' => $this->notificationRepository->countUnreadByType('high_waste'),
        ];
    }
}
