<?php
/**
 * Page de vérification publique d’une carte (contenu du QR).
 */
require __DIR__ . '/config.php';
require __DIR__ . '/lib/db.php';
require __DIR__ . '/lib/layout.php';
require __DIR__ . '/lib/wedding.php';

$token = preg_replace('/[^a-f0-9]/i', '', (string)($_GET['t'] ?? '')) ?? '';
$guest = null;
$w = null;
if (strlen($token) === 32) {
  $st = db()->prepare('SELECT g.*, w.prenom1, w.prenom2, w.date_texte, w.slug FROM guests g JOIN weddings w ON w.id = g.wedding_id WHERE g.token = ?');
  $st->execute([$token]);
  $guest = $st->fetch() ?: null;
}

render_head('Vérification carte');
?>
<section class="wrap" style="max-width:480px;text-align:center">
  <?php if (!$guest): ?>
    <div class="scan-result err"><strong>Carte invalide</strong><p>Ce QR code n’est pas reconnu.</p></div>
  <?php elseif ($guest['presence'] !== 'oui'): ?>
    <div class="scan-result err"><strong>Non confirmé</strong><p><?= e($guest['nom']) ?> n’a pas accepté l’invitation.</p></div>
  <?php else: ?>
    <div class="scan-result ok">
      <p class="eyebrow">Carte valide</p>
      <h1 style="font:500 clamp(1.4rem,6vw,2rem)/1.15 var(--s);color:var(--br);margin:.4rem 0;letter-spacing:-.015em"><?= e($guest['prenom1'] . ' & ' . $guest['prenom2']) ?></h1>
      <p><strong><?= e($guest['nom']) ?></strong></p>
      <p class="muted"><?= e($guest['date_texte']) ?> · <?= (int)$guest['personnes'] ?> personne(s)</p>
      <?php if ($guest['checked_in_at']): ?>
        <p class="badge in" style="margin-top:.8rem">Déjà scanné le <?= e(date('d/m/Y H:i', strtotime($guest['checked_in_at']))) ?></p>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</section>
<?php render_foot(); ?>
