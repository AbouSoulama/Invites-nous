<?php
require dirname(__DIR__) . '/config.php';
require dirname(__DIR__) . '/lib/auth.php';
require dirname(__DIR__) . '/lib/layout.php';

$user = require_login();
if ($user['role'] !== 'platform_admin') {
  flash('err', 'Accès réservé.');
  redirect('dashboard/');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['gen_code'])) {
  $plan = (string)($_POST['plan'] ?? 'essentiel');
  $days = max(1, (int)($_POST['days'] ?? 180));
  if (!isset(PLANS[$plan])) $plan = 'essentiel';
  $code = strtoupper(bin2hex(random_bytes(4)) . '-' . substr($plan, 0, 3) . '-' . random_int(100, 999));
  db()->prepare('INSERT INTO activation_codes (code, plan, duration_days) VALUES (?,?,?)')
    ->execute([$code, $plan, $days]);
  flash('ok', 'Code créé : ' . $code);
  redirect('admin/');
}

$users = db()->query('SELECT id,email,name,phone,plan,plan_expires_at,created_at FROM users ORDER BY id DESC LIMIT 100')->fetchAll();
$codes = db()->query('SELECT * FROM activation_codes ORDER BY id DESC LIMIT 50')->fetchAll();
$orders = db()->query('SELECT o.*, u.email FROM orders o JOIN users u ON u.id=o.user_id ORDER BY o.id DESC LIMIT 50')->fetchAll();

render_head('Admin plateforme');
render_nav($user);
render_flash();
?>
<section class="wrap">
  <h1 style="font:500 1.8rem var(--s);color:var(--br)">Admin InviteNous</h1>

  <div class="card">
    <h2 style="font:500 1.2rem var(--s);margin-bottom:.8rem">Générer un code d’activation</h2>
    <form method="post" class="row row-2">
      <label>Forfait
        <select name="plan">
          <?php foreach (PLANS as $k=>$p): ?><option value="<?= e($k) ?>"><?= e($p['label']) ?></option><?php endforeach; ?>
        </select>
      </label>
      <label>Durée (jours)<input type="number" name="days" value="180" min="1"></label>
      <button class="btn" type="submit" name="gen_code" value="1">Générer ›</button>
    </form>
  </div>

  <div class="card" style="overflow-x:auto">
    <h2 style="font:500 1.2rem var(--s);margin-bottom:.8rem">Codes récents</h2>
    <table>
      <thead><tr><th>Code</th><th>Plan</th><th>Jours</th><th>Utilisé</th></tr></thead>
      <tbody>
      <?php foreach ($codes as $c): ?>
        <tr>
          <td><code><?= e($c['code']) ?></code></td>
          <td><?= e($c['plan']) ?></td>
          <td><?= (int)$c['duration_days'] ?></td>
          <td><?= $c['used_by'] ? 'Oui #'.$c['used_by'] : 'Libre' ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="card" style="overflow-x:auto">
    <h2 style="font:500 1.2rem var(--s);margin-bottom:.8rem">Clients</h2>
    <table>
      <thead><tr><th>Nom</th><th>E-mail</th><th>Plan</th><th>Expire</th></tr></thead>
      <tbody>
      <?php foreach ($users as $u): ?>
        <tr>
          <td><?= e($u['name']) ?></td>
          <td><?= e($u['email']) ?><div class="muted"><?= e($u['phone'] ?? '') ?></div></td>
          <td><?= e($u['plan']) ?></td>
          <td><?= e($u['plan_expires_at'] ?? '—') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <div class="card" style="overflow-x:auto">
    <h2 style="font:500 1.2rem var(--s);margin-bottom:.8rem">Commandes</h2>
    <table>
      <thead><tr><th>Date</th><th>Client</th><th>Plan</th><th>Montant</th><th>Statut</th></tr></thead>
      <tbody>
      <?php foreach ($orders as $o): ?>
        <tr>
          <td><?= e(substr($o['created_at'],0,16)) ?></td>
          <td><?= e($o['email']) ?></td>
          <td><?= e($o['plan']) ?></td>
          <td><?= e(money_xof((int)$o['amount'])) ?></td>
          <td><?= e($o['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</section>
<?php render_foot(); ?>
