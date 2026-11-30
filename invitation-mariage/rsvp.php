<?php
/**
 * Enregistre les confirmations de présence.
 * Les réponses sont stockées dans data/rsvp.csv (non public).
 */
header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  echo json_encode(['ok' => false, 'error' => 'Méthode non autorisée']);
  exit;
}

$nom = trim((string)($_POST['nom'] ?? ''));
$presence = trim((string)($_POST['presence'] ?? ''));
$personnes = (int)($_POST['personnes'] ?? 0);
$tel = trim((string)($_POST['tel'] ?? ''));
$message = trim((string)($_POST['message'] ?? ''));

$allowed = ['oui', 'non', 'peut-etre'];

if ($nom === '' || mb_strlen($nom) > 120) {
  http_response_code(422);
  echo json_encode(['ok' => false, 'error' => 'Indiquez votre nom.']);
  exit;
}
if (!in_array($presence, $allowed, true)) {
  http_response_code(422);
  echo json_encode(['ok' => false, 'error' => 'Choisissez une option de présence.']);
  exit;
}
if ($personnes < 1 || $personnes > 20) {
  http_response_code(422);
  echo json_encode(['ok' => false, 'error' => 'Nombre de personnes invalide.']);
  exit;
}
if (mb_strlen($tel) > 40 || mb_strlen($message) > 1000) {
  http_response_code(422);
  echo json_encode(['ok' => false, 'error' => 'Texte trop long.']);
  exit;
}

$dir = __DIR__ . '/data';
$file = $dir . '/rsvp.csv';

if (!is_dir($dir) && !mkdir($dir, 0750, true)) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => 'Impossible de créer le dossier data.']);
  exit;
}

$newFile = !file_exists($file);
$fp = fopen($file, 'ab');
if ($fp === false) {
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => 'Impossible d’enregistrer.']);
  exit;
}

if (!flock($fp, LOCK_EX)) {
  fclose($fp);
  http_response_code(500);
  echo json_encode(['ok' => false, 'error' => 'Serveur occupé, réessayez.']);
  exit;
}

if ($newFile) {
  fwrite($fp, "\xEF\xBB\xBF"); // BOM Excel
  fputcsv($fp, ['date', 'nom', 'presence', 'personnes', 'tel', 'message', 'ip'], ';');
}

$row = [
  date('c'),
  $nom,
  $presence,
  $personnes,
  $tel,
  $message,
  $_SERVER['REMOTE_ADDR'] ?? '',
];
fputcsv($fp, $row, ';');
flock($fp, LOCK_UN);
fclose($fp);

echo json_encode(['ok' => true]);
