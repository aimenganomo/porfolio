<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/mailer.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Méthode non autorisée.']);
    exit;
}

// --- Anti-spam simple : champ piège invisible ---
if (!empty($_POST['website'] ?? '')) {
    echo json_encode(['ok' => true]); // on fait croire que ça a marché, sans rien stocker
    exit;
}

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$subject = trim($_POST['subject'] ?? '');
$message = trim($_POST['message'] ?? '');

$errors = [];
if ($name === '' || mb_strlen($name) > 120) $errors[] = 'Nom invalide.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email invalide.';
if ($message === '' || mb_strlen($message) > 5000) $errors[] = 'Message invalide.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => implode(' ', $errors)]);
    exit;
}

$db = get_db();
$stmt = $db->prepare('INSERT INTO messages (name, email, subject, message) VALUES (?, ?, ?, ?)');
$stmt->bind_param('ssss', $name, $email, $subject, $message);
$stmt->execute();
$stmt->close();

send_notification(
    'Nouveau message via le site — ' . ($subject ?: 'sans sujet'),
    "De : $name <$email>\n\n$message",
    $email
);

echo json_encode(['ok' => true]);
