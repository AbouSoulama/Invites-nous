<?php
require __DIR__ . '/config.php';
require __DIR__ . '/lib/auth.php';
require __DIR__ . '/lib/layout.php';
$u = current_user();
render_head('Tarifs');
render_nav($u);
?>
<section class="page-hero">
  <p class="eyebrow">Tarifs</p>
  <h1>Un prix clair, <span class="script">sans surprise</span>.</h1>
  <p>Paiement par Orange Money ou Moov Money. Vous recevez un code d’activation et votre espace est débloqué immédiatement.</p>
</section>
<section class="wrap">
  <?php render_flash(); ?>
  <div class="price-grid" style="margin-top:1rem">
    <?php $i = 0; foreach (PLANS as $key => $p): $feat = $i++ === 0; ?>
      <article class="price<?= $feat ? ' featured' : '' ?>">
        <?php if ($feat): ?><span class="tag">Le plus choisi</span><?php endif; ?>
        <h2><?= e($p['label']) ?></h2>
        <div class="amt"><?= e(money_xof($p['price'])) ?></div>
        <div class="per"><?= e($p['period']) ?> · <?= (int)$p['days'] ?> jours d’accès</div>
        <ul><?php foreach (explode(',', $p['desc']) as $f): ?><li><?= e(ucfirst(trim($f))) ?></li><?php endforeach; ?></ul>
        <a class="btn<?= $feat ? '' : ' btn-ghost' ?>" href="<?= e(app_url(($u ? 'checkout.php' : 'register.php') . '?plan=' . urlencode($key))) ?>"><?= $u ? 'Choisir' : 'Commencer' ?> <span class="arr">→</span></a>
      </article>
    <?php endforeach; ?>
  </div>
  <div class="card" style="max-width:60rem;margin:2rem auto 0;display:flex;flex-wrap:wrap;gap:1.2rem;align-items:center;justify-content:space-between">
    <div>
      <h2 style="font:500 1.4rem var(--s);color:var(--ch)">Déjà un code d’activation ?</h2>
      <p class="muted">Saisissez le code reçu après paiement pour débloquer votre espace.</p>
    </div>
    <a class="btn btn-ghost" href="<?= e(app_url('activate.php')) ?>">Activer mon forfait <span class="arr">→</span></a>
  </div>
</section>
<?php render_foot(); ?>
