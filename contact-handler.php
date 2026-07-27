<?php
// Point your contact form's "action" at this file, e.g.:
// <form action="php/contact-handler.php" method="post">
require_once __DIR__ . '/includes/config.php';
header('Content-Type: application/json');

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$message = trim($_POST['message'] ?? '');

if (strlen($name) < 2 || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($message) < 5) {
    echo json_encode(['success' => false, 'error' => 'Please fill in all fields correctly.']);
    exit;
}

$conn = get_db_connection();
$stmt = $conn->prepare('INSERT INTO messages (name, email, message) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $name, $email, $message);
$stmt->execute();
$conn->close();

// Optional: send yourself an email notification (requires mail server configured in php.ini)
// mail('rosebhowmick5@gmail.com', 'New portfolio message', "$name ($email):\n$message");

echo json_encode(['success' => true]);
