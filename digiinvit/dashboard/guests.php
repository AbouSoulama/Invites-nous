<?php
require dirname(__DIR__) . '/config.php';
require dirname(__DIR__) . '/lib/auth.php';
require dirname(__DIR__) . '/lib/wedding.php';
require dirname(__DIR__) . '/lib/layout.php';
require dirname(__DIR__) . '/lib/qr.php';

$user = require_login();
require_active_plan($user);
$w = ensure_wedding($user);

$st = db()->prepare('SELECT * FROM guests WHERE wedding_id = ? ORDER BY created_at DESC');
$st->execute([(int)$w['id']]);
$guests = $st->fetchAll();

$active = 'guests.php';
render_head('Invités');
render_nav($user);
render_flash();
?>
<section class="wrap dash">
  <?php include __DIR__ . '/_nav.php'; ?>
  <div>
    <h1 style="font:500 1.8rem var(--s);color:var(--br)">Liste des invités</h1>
    <p class="muted"><?= count($guests) ?> réponse(s)</p>
    <div class="card" style="overflow-x:auto">
      <?php if (!$guests): ?>
        <p class="muted">Aucune réponse pour le moment.</p>
      <?php else: ?>
        <table>
          <thead>
            <tr><th>Nom</th><th>Présence</th><th>Pers.</th><th>Tél.</th><th>Entrée</th><th>Carte</th></tr>
          </thead>
          <tbody>
          <?php foreach ($guests as $g): ?>
            <tr>
              <td><?= e($g['nom']) ?><div class="muted"><?= e(substr($g['created_at'], 0, 16)) ?></div></td>
              <td><span class="badge <?= e($g['presence']) ?>"><?= e($g['presence']) ?></span></td>
              <td><?= (int)$g['personnes'] ?></td>
              <td><?= e($g['tel'] ?? '') ?></td>
              <td><?= $g['checked_in_at'] ? '<span class="badge in">Scanné</span>' : '—' ?></td>
              <td>
                <?php if ($g['presence'] === 'oui'): ?>
                  <a href="<?= e(guest_card_url($w['slug'], $g['token'])) ?>" target="_blank">Voir</a>
                <?php else: ?>—<?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php render_foot(); ?>
