<?php
require dirname(__DIR__) . '/config.php';
require dirname(__DIR__) . '/lib/auth.php';
require dirname(__DIR__) . '/lib/wedding.php';
require dirname(__DIR__) . '/lib/layout.php';

$user = require_login();
require_active_plan($user);
$w = ensure_wedding($user);
$link = app_url('i.php?slug=' . urlencode($w['slug']));

$st = db()->prepare("SELECT COUNT(*) c, SUM(presence='oui') oui, SUM(IF(presence='oui',personnes,0)) heads, SUM(checked_in_at IS NOT NULL) ins FROM guests WHERE wedding_id = ?");
$st->execute([(int)$w['id']]);
$stats = $st->fetch() ?: ['c'=>0,'oui'=>0,'heads'=>0,'ins'=>0];

$active = 'index.php';
render_head('Tableau de bord');
render_nav($user);
render_flash();
?>
<section class="wrap dash">
  <?php include __DIR__ . '/_nav.php'; ?>
  <div>
    <h1 style="font:500 1.8rem var(--s);color:var(--br)"><?= e(trim($w['prenom1'] . ' & ' . $w['prenom2']) ?: 'Votre mariage') ?></h1>
    <p class="muted">Forfait <?= e($user['plan']) ?> · expire le <?= e(date('d/m/Y', strtotime($user['plan_expires_at']))) ?></p>

    <div class="card">
      <p><strong>Lien à envoyer aux invités</strong></p>
      <div class="share-box" style="margin-top:.6rem">
        <input id="share" readonly value="<?= e($link) ?>">
        <button class="btn btn-sm" type="button" onclick="navigator.clipboard.writeText(document.getElementById('share').value);this.textContent='Copié !'">Copier</button>
        <a class="btn btn-sm btn-ghost" target="_blank" href="<?= e($link) ?>">Ouvrir</a>
        <a class="btn btn-sm" href="https://wa.me/?text=<?= rawurlencode('Vous êtes invités à notre mariage : ' . $link) ?>" target="_blank" rel="noopener">WhatsApp</a>
      </div>
      <?php if (!$w['published']): ?>
        <p class="muted" style="margin-top:.8rem">L’invitation n’est pas encore publiée. Allez dans <a href="wedding.php">Configurer</a> et publiez.</p>
      <?php endif; ?>
    </div>

    <div class="grid-3" style="margin-top:1rem">
      <div class="feat"><h3><?= (int)$stats['c'] ?></h3><p>Réponses</p></div>
      <div class="feat"><h3><?= (int)$stats['oui'] ?> · ≈<?= (int)$stats['heads'] ?></h3><p>Oui · personnes</p></div>
      <div class="feat"><h3><?= (int)$stats['ins'] ?></h3><p>Entrées scannées</p></div>
    </div>
  </div>
</section>
<?php render_foot(); ?>
