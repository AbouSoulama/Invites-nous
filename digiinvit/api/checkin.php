<?php
declare(strict_types=1);
require dirname(__DIR__) . '/config.php';
require dirname(__DIR__) . '/lib/auth.php';

header('Content-Type: application/json; charset=utf-8');

$user = current_user();
if (!$user) {
  http_response_code(401);
  echo json_encode(['ok' => false, 'error' => 'Non connecté']);
  exit;
}

$token = preg_replace('/[^a-f0-9]/i', '', (string)($_POST['token'] ?? '')) ?? '';
$weddingId = (int)($_POST['wedding_id'] ?? 0);

if (strlen($token) !== 32 || !$weddingId) {
  http_response_code(422);
  echo json_encode(['ok' => false, 'error' => 'Token invalide']);
  exit;
}

// Vérifier que le mariage appartient à l'utilisateur (sauf platform admin)
$st = db()->prepare('SELECT * FROM weddings WHERE id = ?');
$st->execute([$weddingId]);
$w = $st->fetch();
if (!$w || ((int)$w['user_id'] !== (int)$user['id'] && $user['role'] !== 'platform_admin')) {
  http_response_code(403);
  echo json_encode(['ok' => false, 'error' => 'Accès refusé']);
  exit;
}

$g = db()->prepare('SELECT * FROM guests WHERE token = ? AND wedding_id = ?');
$g->execute([$token, $weddingId]);
$guest = $g->fetch();
if (!$guest) {
  echo json_encode(['ok' => false, 'error' => 'Carte inconnue pour ce mariage']);
  exit;
}
if ($guest['presence'] !== 'oui') {
  echo json_encode(['ok' => false, 'error' => 'Cet invité n’a pas confirmé sa présence']);
  exit;
}

$already = !empty($guest['checked_in_at']);
if (!$already) {
  db()->prepare('UPDATE guests SET checked_in_at = NOW() WHERE id = ?')->execute([(int)$guest['id']]);
  $guest['checked_in_at'] = date('c');
}

echo json_encode([
  'ok' => true,
  'already' => $already,
  'guest' => [
    'nom' => $guest['nom'],
    'personnes' => (int)$guest['personnes'],
    'tel' => $guest['tel'],
  ],
]);
