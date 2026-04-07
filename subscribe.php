<?php
// subscribe.php

header('Content-Type: application/json');

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid email address.']);
        exit;
    }

    $file = 'subscribers.txt';
    file_put_contents($file, $email . PHP_EOL, FILE_APPEND);

    // Optional: Send email notification to you
    mail("your-email@example.com", "New Subscriber", "Email: $email");

    echo json_encode(['status' => 'success', 'message' => 'Thank you for subscribing!']);
    exit;
}

http_response_code(405);
echo json_encode(['status' => 'error', 'message' => 'Method not allowed.']);
exit;
