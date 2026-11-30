<?php
require __DIR__ . '/config.php';
require __DIR__ . '/lib/auth.php';
require __DIR__ . '/lib/layout.php';

$u = require_login();
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $code = strtoupper(trim((string)($_POST['code'] ?? '')));
  $st = db()->prepare('SELECT * FROM activation_codes WHERE code = ? LIMIT 1');
  $st->execute([$code]);
  $row = $st->fetch();
  if (!$row) {
    $error = 'Code invalide.';
  } elseif ($row['used_by']) {
    $error = 'Ce code a déjà été utilisé.';
  } else {
    $expires = date('Y-m-d H:i:s', strtotime('+' . (int)$row['duration_days'] . ' days'));
    // Si déjà un plan actif, on prolonge depuis la date d'expiration actuelle
    if (user_has_active_plan($u) && !empty($u['plan_expires_at'])) {
      $base = max(time(), strtotime($u['plan_expires_at']));
      $expires = date('Y-m-d H:i:s', $base + ((int)$row['duration_days'] * 86400));
    }
    db()->beginTransaction();
    db()->prepare('UPDATE users SET plan = ?, plan_expires_at = ? WHERE id = ?')
      ->execute([$row['plan'], $expires, (int)$u['id']]);
    db()->prepare('UPDATE activation_codes SET used_by = ?, used_at = NOW() WHERE id = ?')
      ->execute([(int)$u['id'], (int)$row['id']]);
    $oid = db()->prepare('SELECT id FROM orders WHERE user_id = ? AND plan = ? AND status = ? ORDER BY id DESC LIMIT 1');
    $oid->execute([(int)$u['id'], $row['plan'], 'pending']);
    if ($o = $oid->fetch()) {
      db()->prepare('UPDATE orders SET status = ? WHERE id = ?')->execute(['paid', (int)$o['id']]);
    }
    db()->commit();
    flash('ok', 'Forfait ' . $row['plan'] . ' activé jusqu’au ' . date('d/m/Y', strtotime($expires)) . '.');
    redirect('dashboard/');
  }
}

render_head('Activer mon forfait');
render_nav($u);
?>
<section class="page-hero">
  <p class="eyebrow">Activation</p>
  <h1>Débloquez votre <span class="script">espace</span>.</h1>
  <p>Saisissez le code reçu par WhatsApp ou SMS après votre paiement.</p>
</section>
<section class="wrap" style="max-width:520px">
  <?php render_flash(); ?>
  <?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>
  <form method="post" class="card">
    <label>Code d’activation<input name="code" required placeholder="EX : A1B2C3D4-ESS-123" style="text-transform:uppercase;letter-spacing:.08em"></label>
    <button class="btn" type="submit" style="width:100%">Activer mon forfait <span class="arr">→</span></button>
  </form>
  <p class="muted" style="margin-top:1rem">Pas encore de code ? <a href="<?= e(app_url('pricing.php')) ?>">Voir les tarifs</a></p>
</section>
<?php render_foot(); ?>
