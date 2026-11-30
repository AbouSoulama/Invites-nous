<?php
require __DIR__ . '/config.php';
require __DIR__ . '/lib/db.php';
require __DIR__ . '/lib/wedding.php';
require __DIR__ . '/lib/qr.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$w = $slug !== '' ? wedding_by_slug($slug) : null;
if (!$w) {
  http_response_code(404);
  echo 'Invitation introuvable ou non publiée.';
  exit;
}
$photos = wedding_photos((int)$w['id']);
$C = [
  'prenom1' => $w['prenom1'],
  'prenom2' => $w['prenom2'],
  'initiales' => $w['initiales'] ?: (mb_substr($w['prenom1'],0,1).'&'.mb_substr($w['prenom2'],0,1)),
  'dateISO' => $w['date_iso'] ? date('c', strtotime($w['date_iso'])) : '',
  'dateTexte' => $w['date_texte'],
  'photoHero' => $w['photo_hero'] ? app_url($w['photo_hero']) : '',
  'accueil' => $w['accueil'] ?? '',
  'histoire' => $w['histoire'],
  'galerie' => ['titre' => 'Nos souvenirs', 'photos' => array_map(fn($p) => app_url($p['path']), $photos)],
  'programme' => $w['programme'],
  'lieu' => $w['lieu'],
  'tenue' => $w['tenue'],
  'rsvp' => ['titre' => 'Confirmer ma présence', 'texte' => 'Merci de nous dire si vous serez des nôtres.', 'date' => $w['rsvp_deadline'] ?? '', 'bouton' => 'Envoyer ma réponse'],
  'merci' => $w['merci'] ?? '',
  'hashtag' => $w['hashtag'] ?? '',
  'slug' => $w['slug'],
  'weddingId' => (int)$w['id'],
  'rsvpUrl' => app_url('api/rsvp.php'),
];
$itin = 'https://www.google.com/maps/dir/?api=1&destination=' . rawurlencode((string)($C['lieu']['carte'] ?? ''));
$embed = 'https://www.google.com/maps?q=' . rawurlencode((string)($C['lieu']['carte'] ?? '')) . '&output=embed';
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">
<title><?= e($C['prenom1'].' & '.$C['prenom2']) ?> — Invitation</title>
<meta name="theme-color" content="#5B3020">
<meta property="og:title" content="<?= e($C['prenom1'].' & '.$C['prenom2']) ?>">
<meta property="og:description" content="<?= e($C['dateTexte']) ?>">
<?php if ($C['photoHero']): ?><meta property="og:image" content="<?= e($C['photoHero']) ?>"><?php endif; ?>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;1,9..144,400;1,9..144,500&family=Great+Vibes&family=Manrope:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= e(app_url('assets/invite.css')) ?>?v=7">
</head>
<body class="lock">
<div id="ov">
  <p class="ci">Vous êtes invités</p>
  <div class="env" aria-hidden="true">
    <div class="eb"></div>
    <div class="card"><span class="ci">Mariage</span><span class="sc"><?= e($C['prenom1'].' & '.$C['prenom2']) ?></span><span class="ci"><?= e($C['dateTexte']) ?></span></div>
    <div class="ep"></div><div class="ef"></div><div class="seal"><?= e($C['initiales']) ?></div>
  </div>
  <button class="btn" id="open" type="button">Ouvrir notre invitation ›</button>
</div>
<main id="app">
<header class="hero" id="accueil">
  <?php if ($C['photoHero']): ?><img src="<?= e($C['photoHero']) ?>" alt=""><?php endif; ?>
  <div>
    <p class="ci rv">Nous nous marions</p>
    <h1 class="nm"><span class="rv"><?= e($C['prenom1']) ?></span><span class="am rv">&amp;</span><span class="rv"><?= e($C['prenom2']) ?></span></h1>
    <p class="dt rv"><?= e($C['dateTexte']) ?></p>
    <p class="wl rv"><?= e($C['accueil']) ?></p>
    <?php if ($C['dateISO']): ?>
    <div class="cd rv" aria-label="Compte à rebours">
      <div><b id="c0">0</b><span>jours</span></div><div><b id="c1">0</b><span>heures</span></div>
      <div><b id="c2">0</b><span>minutes</span></div><div><b id="c3">0</b><span>secondes</span></div>
    </div>
    <?php endif; ?>
  </div>
</header>

<section class="sec" id="histoire"><div class="w">
  <h2 class="t"><?= e($C['histoire']['titre'] ?? 'Notre histoire') ?></h2>
  <div class="tl"><i class="ln"></i>
  <?php foreach (($C['histoire']['items'] ?? []) as $e): ?>
    <div class="ev rv"><p class="ci"><?= e($e['quand'] ?? '') ?></p><h3><?= e($e['titre'] ?? '') ?></h3><p><?= e($e['texte'] ?? '') ?></p></div>
  <?php endforeach; ?>
  </div>
</div></section>

<?php if ($photos): ?>
<section class="sec alt" id="galerie"><div class="w">
  <h2 class="t"><?= e($C['galerie']['titre']) ?></h2>
  <div class="gal">
    <?php foreach ($C['galerie']['photos'] as $i => $src): ?>
      <figure class="ph rv"><img src="<?= e($src) ?>" alt="Photo <?= $i+1 ?>" loading="lazy"></figure>
    <?php endforeach; ?>
  </div>
</div></section>
<?php endif; ?>

<section class="sec" id="programme"><div class="w">
  <h2 class="t"><?= e($C['programme']['titre'] ?? 'Le programme') ?></h2>
  <ul class="pg">
  <?php foreach (($C['programme']['items'] ?? []) as $p): ?>
    <li class="rv"><span class="hr"><?= e($p[0] ?? '') ?></span><div><h3><?= e($p[1] ?? '') ?></h3><p><?= e($p[2] ?? '') ?></p></div></li>
  <?php endforeach; ?>
  </ul>
</div></section>

<section class="sec alt lieu" id="lieu"><div class="w">
  <h2 class="t"><?= e($C['lieu']['titre'] ?? 'Le lieu') ?></h2>
  <b class="rv"><?= e($C['lieu']['nom'] ?? '') ?></b>
  <p class="rv"><?= e($C['lieu']['adresse'] ?? '') ?></p>
  <?php if (!empty($C['lieu']['carte'])): ?>
  <iframe class="map rv" src="<?= e($embed) ?>" title="Carte" loading="lazy"></iframe>
  <a class="btn rv" href="<?= e($itin) ?>" target="_blank" rel="noopener">Ouvrir l’itinéraire ›</a>
  <?php endif; ?>
</div></section>

<section class="sec" id="tenue"><div class="w">
  <h2 class="t"><?= e($C['tenue']['titre'] ?? 'La tenue') ?></h2>
  <p class="rv" style="margin-top:1.4rem"><?= e($C['tenue']['texte'] ?? '') ?></p>
  <div class="sw rv">
    <?php foreach (($C['tenue']['couleurs'] ?? []) as $c): ?>
      <div><i style="background:<?= e($c[1] ?? '#ccc') ?>"></i><span><?= e($c[0] ?? '') ?></span></div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="sec alt" id="rsvp"><div class="w">
  <h2 class="t"><?= e($C['rsvp']['titre']) ?></h2>
  <p class="rv" style="margin-top:1.4rem"><?= e($C['rsvp']['texte']) ?></p>
  <?php if ($C['rsvp']['date']): ?><p class="dl rv"><?= e($C['rsvp']['date']) ?></p><?php endif; ?>
  <form class="rf rv" id="rsvpForm" novalidate>
    <label>Votre nom<input name="nom" type="text" required autocomplete="name"></label>
    <div class="row">
      <label>Présence<select name="presence" required>
        <option value="" disabled selected>Choisir…</option>
        <option value="oui">Oui, avec plaisir</option>
        <option value="non">Non, hélas</option>
        <option value="peut-etre">Pas encore sûr(e)</option>
      </select></label>
      <label>Nombre de personnes<input name="personnes" type="number" min="1" max="20" value="1" required></label>
    </div>
    <label>Téléphone (optionnel)<input name="tel" type="tel"></label>
    <label>Message (optionnel)<textarea name="message"></textarea></label>
    <input type="hidden" name="wedding_id" value="<?= (int)$C['weddingId'] ?>">
    <p class="msg" id="rsvpMsg" aria-live="polite"></p>
    <button class="btn" type="submit"><?= e($C['rsvp']['bouton']) ?> ›</button>
  </form>
</div></section>

<footer>
  <q class="rv"><?= e($C['merci']) ?></q>
  <div class="ini rv"><?= e(str_replace('&', ' & ', $C['initiales'])) ?></div>
  <p class="rv"><?= e($C['hashtag']) ?></p>
</footer>
</main>
<script>
const C = <?= json_encode([
  'dateISO' => $C['dateISO'],
  'rsvpUrl' => $C['rsvpUrl'],
  'slug' => $C['slug'],
  'cardBase' => app_url('carte.php'),
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>;
</script>
<script src="<?= e(app_url('assets/invite.js')) ?>"></script>
</body>
</html>
