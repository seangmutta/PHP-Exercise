<?php

interface Notifier
{
    public function send(string $to, string $message): bool;
}

// Real Notifier
class EmailNotifier implements Notifier
{
    public function send(string $to, string $message): bool
    {
        return true;
    }
}

// Test Notifier
class TestNotifier implements Notifier
{
    public function send(string $to, string $message): bool
    {
        echo "Testing message: $message";
        return true;
    }
}

// Function
function notifyUser(
    Notifier $notifier,
    string $to,
    string $message
): void {
    $result = $notifier->send($to, $message);

    if ($result) {
        echo "<br>Notification successful!";
    }
}

// Test using TestNotifier
$test = new TestNotifier();

notifyUser($test, "test@gmail.com", "Hello Test!");

//Testing message: Hello Test!
//Notification successful!
?>