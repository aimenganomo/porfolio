<?php
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/mailer.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'Méthode non autorisée.']);
    exit;
}

if (!empty($_POST['website'] ?? '')) {
    echo json_encode(['ok' => true]);
    exit;
}

$service  = trim($_POST['service'] ?? '');
$amount   = (int)($_POST['amount'] ?? 0);
$operator = ($_POST['operator'] ?? '') === 'mtn' ? 'mtn' : 'orange';
$payer    = trim($_POST['payer_name'] ?? '');
$phone    = trim($_POST['payer_phone'] ?? '');
$note     = trim($_POST['note'] ?? '');

$errors = [];
if ($service === '' || mb_strlen($service) > 150) $errors[] = 'Service invalide.';
if ($amount <= 0) $errors[] = 'Montant invalide.';
if ($payer === '') $errors[] = 'Nom requis.';
if (!preg_match('/^[+0-9 ]{8,20}$/', $phone)) $errors[] = 'Numéro de téléphone invalide.';

if (!empty($errors)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'error' => implode(' ', $errors)]);
    exit;
}

$reference = generate_reference();

$db = get_db();
$stmt = $db->prepare(
    'INSERT INTO payment_declarations (service_name, amount_fcfa, operator, payer_name, payer_phone, reference, note) VALUES (?, ?, ?, ?, ?, ?, ?)'
);
$stmt->bind_param('sisssss', $service, $amount, $operator, $payer, $phone, $reference, $note);
$stmt->execute();
$stmt->close();

send_notification(
    'Nouvelle déclaration de paiement — ' . $reference,
    "Service : $service\nMontant : $amount FCFA\nOpérateur : $operator\nClient : $payer ($phone)\nRéférence : $reference\nNote : $note\n\n⚠️ Vérifie la réception réelle du transfert avant de confirmer la prestation.",
    null
);

echo json_encode(['ok' => true, 'reference' => $reference]);
