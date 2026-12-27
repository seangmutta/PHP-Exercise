<?php

interface Notifier
{
    public function send(string $to, string $message): bool;
}

class EmailNotifier implements Notifier
{
    public function send(string $to, string $message): bool
    {
        echo "Email sent to $to: $message<br>";
        return true;
    }
}

class TelegramNotifier implements Notifier
{
    public function send(string $to, string $message): bool
    {
        echo "Telegram sent to $to: $message<br>";
        return true;
    }
}

class SmsNotifier implements Notifier
{
    public function send(string $to, string $message): bool
    {
        echo "SMS sent to $to: $message<br>";
        return true;
    }
}

// Function for all Notifiers
function notifyAll(
    array $notifiers,
    string $to,
    string $message
): void {
    foreach ($notifiers as $notifier) {
        $notifier->send($to, $message);
    }
}

// Create Array of Notifiers
$notifiers = [
    new EmailNotifier(),
    new TelegramNotifier(),
    new SmsNotifier()
];

// Call Function
notifyAll($notifiers, "012345678", "Welcome to PHP OOP!");

//Email sent to 012345678: Welcome to PHP OOP!
//Telegram sent to 012345678: Welcome to PHP OOP!
//SMS sent to 012345678: Welcome to PHP OOP!
?>