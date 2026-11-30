<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config.php';
require dirname(__DIR__) . '/lib/db.php';
require dirname(__DIR__) . '/lib/qr.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'error' => 'Méthode non autorisée']);
  exit;
}

$weddingId = (int)($_POST['wedding_id'] ?? 0);
$nom = trim((string)($_POST['nom'] ?? ''));
$presence = trim((string)($_POST['presence'] ?? ''));
$personnes = (int)($_POST['personnes'] ?? 0);
$tel = trim((string)($_POST['tel'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

$st = db()->prepare('SELECT * FROM weddings WHERE id = ? AND published = 1');
$st->execute([$weddingId]);
$w = $st->fetch();
if (!$w) {
  http_response_code(404);
  echo json_encode(['ok' => false, 'error' => 'Invitation introuvable']);
  exit;
}

if ($nom === '' || mb_strlen($nom) > 120) {
  http_response_code(422);
  echo json_encode(['ok' => false, 'error' => 'Indiquez votre nom.']);
  exit;
}
if (!in_array($presence, ['oui', 'non', 'peut-etre'], true)) {
  http_response_code(422);
  echo json_encode(['ok' => false, 'error' => 'Choisissez une option de présence.']);
  exit;
}
if ($personnes < 1 || $personnes > 20) {
  http_response_code(422);
  echo json_encode(['ok' => false, 'error' => 'Nombre de personnes invalide.']);
  exit;
}

$token = bin2hex(random_bytes(16));
db()->prepare('INSERT INTO guests (wedding_id, nom, presence, personnes, tel, message, token) VALUES (?,?,?,?,?,?,?)')
  ->execute([$weddingId, $nom, $presence, $personnes, $tel ?: null, $message ?: null, $token]);

$out = ['ok' => true, 'token' => $token];
if ($presence === 'oui') {
  $out['card_url'] = guest_card_url($w['slug'], $token);
}
echo json_encode($out);
