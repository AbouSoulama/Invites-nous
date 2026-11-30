<?php
declare(strict_types=1);

function db(): PDO {
  static $pdo = null;
  if ($pdo instanceof PDO) return $pdo;
  $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=' . DB_CHARSET;
  $pdo = new PDO($dsn, DB_USER, DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
  ]);
  return $pdo;
}

function e(?string $s): string {
  return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function redirect(string $path): never {
  if (!str_starts_with($path, 'http')) {
    $path = rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
  }
  header('Location: ' . $path);
  exit;
}

function flash(string $type, string $msg): void {
  $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function take_flash(): ?array {
  $f = $_SESSION['flash'] ?? null;
  unset($_SESSION['flash']);
  return $f;
}

function slugify(string $text): string {
  $text = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $text) ?: $text;
  $text = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '');
  return trim($text, '-') ?: 'mariage';
}

function money_xof(int $n): string {
  return number_format($n, 0, ',', ' ') . ' F CFA';
}

function app_url(string $path = ''): string {
  return rtrim(APP_URL, '/') . '/' . ltrim($path, '/');
}
