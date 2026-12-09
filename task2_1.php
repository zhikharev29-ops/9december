<?php

declare(strict_types=1);

interface NotificationInterface
{
    public const MAX_LENGTH = 250;

    public function send(string $recipient, string $message): bool;
    public function getChannelName(): string;
}

class EmailNotification implements NotificationInterface
{
    public function getChannelName(): string
    {
        return 'Email';
    }

    public function send(string $recipient, string $message): bool
    {
        return str_contains($recipient, '@') && mb_strlen($message) <= self::MAX_LENGTH;
    }
}

class SmsNotification implements NotificationInterface
{
    public function getChannelName(): string
    {
        return 'SMS';
    }

    public function send(string $recipient, string $message): bool
    {
        return str_starts_with($recipient, '+') && mb_strlen($message) <= 70;
    }
}

class PushNotification implements NotificationInterface
{
    public function getChannelName(): string
    {
        return 'Push';
    }

    public function send(string $recipient, string $message): bool
    {
        // Обрезаем сообщение до лимита перед отправкой
        $message = mb_substr($message, 0, self::MAX_LENGTH);
        return true;
    }
}

class NotificationService
{
    public function sendAll(array $channels, string $recipient, string $message): void
    {
        echo "Отправка для {$recipient}:\n";

        foreach ($channels as $channel) {
            $ok = $channel->send($recipient, $message);
            $name = $channel->getChannelName();

            if ($ok) {
                echo "  {$name}: успешно\n";
            } else {
                $reason = $this->getFailReason($channel, $recipient, $message);
                echo "  {$name}: ошибка ({$reason})\n";
            }
        }

        echo PHP_EOL;
    }

    private function getFailReason(NotificationInterface $channel, string $recipient, string $message): string
    {
        $length = mb_strlen($message);

        if ($channel instanceof EmailNotification) {
            if (!str_contains($recipient, '@')) {
                return 'в адресе нет символа @';
            }
            if ($length > NotificationInterface::MAX_LENGTH) {
                return 'текст длиннее ' . NotificationInterface::MAX_LENGTH . ' символов';
            }
        }

        if ($channel instanceof SmsNotification) {
            if (!str_starts_with($recipient, '+')) {
                return 'номер должен начинаться с +';
            }
            if ($length > 70) {
                return 'текст длиннее 70 символов';
            }
        }

        return 'неверные данные';
    }
}

$channels = [
    new EmailNotification(),
    new SmsNotification(),
    new PushNotification(),
];

$service = new NotificationService();

// Короткое сообщение
$service->sendAll($channels, 'user@example.com', 'Ваш заказ готов!');

// Слишком длинное сообщение (> 250 символов)
$longMessage = str_repeat('Очень длинный текст уведомления. ', 10);
$service->sendAll($channels, '+79991234567', $longMessage);
