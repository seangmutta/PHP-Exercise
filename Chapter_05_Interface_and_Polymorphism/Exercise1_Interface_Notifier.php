<?php

// Create Interface
interface Notifier
{
    public function send(string $to, string $message): bool;
}

// Email Notifier
class EmailNotifier implements Notifier
{
    public function send(string $to, string $message): bool
    {
        echo "Email sent to $to: $message";
        return true;
    }
}

// Telegram Notifier
class TelegramNotifier implements Notifier
{
    public function send(string $to, string $message): bool
    {
        echo "Telegram sent to $to: $message";
        return true;
    }
}

// SMS Notifier
class SmsNotifier implements Notifier
{
    public function send(string $to, string $message): bool
    {
        echo "SMS sent to $to: $message";
        return true;
    }
}

// Create Objects
$email = new EmailNotifier();
$telegram = new TelegramNotifier();
$sms = new SmsNotifier();

// Test
$email->send("user@gmail.com", "Hello!");
echo "<br>";

$telegram->send("@user123", "Hello!");
echo "<br>";

$sms->send("012345678", "Hello!");

//Email sent to user@gmail.com: Hello!
//Telegram sent to @user123: Hello!
//SMS sent to 012345678: Hello!
?>