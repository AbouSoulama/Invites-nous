<?php
declare(strict_types=1);

require_once __DIR__ . '/db.php';

function current_user(): ?array {
  if (empty($_SESSION['uid'])) return null;
  static $u = false;
  if ($u === false) {
    $st = db()->prepare('SELECT * FROM users WHERE id = ?');
    $st->execute([(int)$_SESSION['uid']]);
    $u = $st->fetch() ?: null;
    if (!$u) unset($_SESSION['uid']);
  }
  return $u ?: null;
}

function require_login(): array {
  $u = current_user();
  if (!$u) {
    flash('err', 'Connectez-vous pour continuer.');
    redirect('login.php');
  }
  return $u;
}

function require_active_plan(array $u): void {
  if ($u['role'] === 'platform_admin') return;
  if (($u['plan'] ?? 'none') === 'none' || empty($u['plan_expires_at']) || strtotime($u['plan_expires_at']) < time()) {
    flash('err', 'Activez un forfait pour configurer votre invitation.');
    redirect('pricing.php');
  }
}

function login_user(array $u): void {
  session_regenerate_id(true);
  $_SESSION['uid'] = (int)$u['id'];
}

function logout_user(): void {
  $_SESSION = [];
  if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
  }
  session_destroy();
}

function user_has_active_plan(array $u): bool {
  if ($u['role'] === 'platform_admin') return true;
  return ($u['plan'] ?? 'none') !== 'none'
    && !empty($u['plan_expires_at'])
    && strtotime($u['plan_expires_at']) >= time();
}
