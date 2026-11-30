<?php
require __DIR__ . '/config.php';
require __DIR__ . '/lib/auth.php';
require __DIR__ . '/lib/layout.php';

$u = require_login();
$plan = (string)($_GET['plan'] ?? $_POST['plan'] ?? '');
if (!isset(PLANS[$plan])) {
  flash('err', 'Forfait invalide.');
  redirect('pricing.php');
}
$p = PLANS[$plan];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  db()->prepare('INSERT INTO orders (user_id, plan, amount, status, note) VALUES (?,?,?,?,?)')
    ->execute([(int)$u['id'], $plan, $p['price'], 'pending', 'Mobile Money / manuel']);
  flash('ok', 'Commande enregistrée. Payez puis activez avec votre code, ou contactez-nous avec la preuve de paiement.');
  redirect('activate.php');
}

render_head('Paiement — ' . $p['label']);
render_nav($u);
?>
<section class="wrap" style="max-width:560px">
  <h1 style="font:500 1.8rem var(--s);color:var(--br)">Paiement — <?= e($p['label']) ?></h1>
  <div class="card">
    <p class="amt" style="font:400 2rem var(--s);color:var(--te)"><?= e(money_xof($p['price'])) ?></p>
    <p><?= e($p['desc']) ?></p>
    <hr style="margin:1.2rem 0;border:0;border-top:1px solid rgba(59,34,24,.12)">
    <p><strong>Comment payer</strong></p>
    <ol style="margin:0.6rem 0 1rem 1.2rem">
      <li>Orange Money / Moov Money : envoyez <strong><?= e(money_xof($p['price'])) ?></strong> au numéro indiqué par InviteNous.</li>
      <li>Mentionnez votre e-mail : <strong><?= e($u['email']) ?></strong></li>
      <li>Vous recevez un <strong>code d’activation</strong> (WhatsApp / SMS).</li>
      <li>Activez-le sur la page suivante.</li>
    </ol>
    <p class="muted">Numéro de paiement (à personnaliser) : <strong>+226 XX XX XX XX</strong></p>
    <form method="post" style="margin-top:1.2rem">
      <input type="hidden" name="plan" value="<?= e($plan) ?>">
      <button class="btn" type="submit">J’ai compris, passer à l’activation ›</button>
    </form>
  </div>
</section>
<?php render_foot(); ?>
