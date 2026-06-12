<?php

class Notification
{
    public int $notificationId;
    public string $type;
    public string $title;
    public string $message;
    public int $isRead;
    public ?string $createdAt;

    public function __construct(
        int $notificationId = 0,
        string $type = '',
        string $title = '',
        string $message = '',
        int $isRead = 0,
        ?string $createdAt = null
    ) {
        $this->notificationId = $notificationId;
        $this->type = $type;
        $this->title = $title;
        $this->message = $message;
        $this->isRead = $isRead;
        $this->createdAt = $createdAt;
    }

    public static function fromArray(array $row): self
    {
        return new self(
            (int) ($row['notification_id'] ?? 0),
            (string) ($row['type'] ?? ''),
            (string) ($row['title'] ?? ''),
            (string) ($row['message'] ?? ''),
            (int) ($row['is_read'] ?? 0),
            $row['created_at'] ?? null
        );
    }

    public function toArray(): array
    {
        return [
            'notification_id' => $this->notificationId,
            'type' => $this->type,
            'title' => $this->title,
            'message' => $this->message,
            'is_read' => $this->isRead,
            'created_at' => $this->createdAt,
        ];
    }
}
