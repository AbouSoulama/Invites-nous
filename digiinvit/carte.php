<?php
require __DIR__ . '/config.php';
require __DIR__ . '/lib/db.php';
require __DIR__ . '/lib/qr.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$token = preg_replace('/[^a-f0-9]/i', '', (string)($_GET['t'] ?? '')) ?? '';

$st = db()->prepare('SELECT g.*, w.prenom1, w.prenom2, w.initiales, w.date_texte, w.date_iso, w.lieu_json, w.slug, w.photo_hero
  FROM guests g JOIN weddings w ON w.id = g.wedding_id
  WHERE g.token = ? AND w.slug = ?');
$st->execute([$token, $slug]);
$row = $st->fetch();
if (!$row || $row['presence'] !== 'oui') {
  http_response_code(404);
  echo 'Carte indisponible. Confirmez d’abord votre présence.';
  exit;
}
$lieu = json_decode($row['lieu_json'] ?? '{}', true) ?: [];
$verify = guest_verify_url($token);
$qr = qr_png_url($verify, 240);
$ini = $row['initiales'] ?: (mb_substr($row['prenom1'],0,1).'&'.mb_substr($row['prenom2'],0,1));
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex">
<meta name="theme-color" content="#5B3020">
<title>Carte — <?= htmlspecialchars($row['prenom1'].' & '.$row['prenom2']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;1,9..144,400&family=Great+Vibes&family=Manrope:wght@300;400;500;600&display=swap" rel="stylesheet">
<style>
:root{--cr:#F6EEDF;--te:#66352A;--br:#3B2218;--tx:#4A3126;--s:"Fraunces",Georgia,serif;--sc:"Great Vibes",cursive;--j:"Manrope",system-ui,sans-serif}
*{box-sizing:border-box;margin:0;padding:0}
body{background:#EDDFC6;color:var(--tx);font:300 1rem/1.5 var(--j);min-height:100svh;padding:1.2rem}
.actions{max-width:420px;margin:0 auto 1rem;display:flex;gap:.6rem;flex-wrap:wrap;justify-content:center}
.btn{display:inline-block;padding:.75rem 1.3rem;border:1px solid var(--te);background:var(--te);color:var(--cr);font:500 .9rem var(--j);border-radius:999px;text-decoration:none;cursor:pointer}
.btn.ghost{background:transparent;color:var(--te)}
.ticket{max-width:420px;margin:0 auto;background:linear-gradient(165deg,#FBF5E8,#F1E4CB);border:1px solid rgba(59,34,24,.18);padding:2rem 1.5rem;text-align:center;box-shadow:0 18px 40px rgba(59,34,24,.18);position:relative}
.ticket::before,.ticket::after{content:"";position:absolute;left:0;right:0;height:10px;background:linear-gradient(90deg,#E2B99B,#D19475);opacity:.9}
.ticket::before{top:0}.ticket::after{bottom:0}
.eyebrow{letter-spacing:.14em;text-transform:uppercase;font-size:.75rem;color:var(--te);margin-bottom:.8rem}
.names{font:500 clamp(1.6rem,7vw,2.4rem)/1.15 var(--s);color:var(--br);margin:.35rem 0;letter-spacing:-.015em}
.date{font:400 1.05rem var(--s);margin:.5rem 0 1rem}
.guest{font:500 1.25rem var(--s);color:var(--br);margin:1rem 0 .3rem}
.meta{font-size:.92rem;opacity:.85;margin-bottom:1.2rem}
.qr{width:200px;height:200px;margin:0 auto 1rem;background:#fff;padding:10px;border-radius:4px}
.qr img{width:100%;height:100%}
.ini{font:500 1.7rem var(--s);color:#D19475;margin-top:.6rem;letter-spacing:-.01em}
.hint{font-size:.8rem;opacity:.7;margin-top:.8rem}
@media print{
  body{background:#fff;padding:0}
  .actions{display:none!important}
  .ticket{box-shadow:none;max-width:100%;border-width:1px;page-break-inside:avoid}
}
</style>
</head>
<body>
<div class="actions">
  <button class="btn" type="button" onclick="window.print()">Imprimer / PDF ›</button>
  <a class="btn ghost" href="<?= htmlspecialchars(app_url('i.php?slug='.urlencode($slug))) ?>">Retour invitation</a>
</div>
<article class="ticket" id="card">
  <p class="eyebrow">Carte d’invitation</p>
  <h1 class="names"><?= htmlspecialchars($row['prenom1']) ?> &amp; <?= htmlspecialchars($row['prenom2']) ?></h1>
  <p class="date"><?= htmlspecialchars($row['date_texte']) ?></p>
  <?php if (!empty($lieu['nom'])): ?>
    <p class="meta"><?= htmlspecialchars($lieu['nom']) ?><?= !empty($lieu['adresse']) ? ' — '.htmlspecialchars($lieu['adresse']) : '' ?></p>
  <?php endif; ?>
  <p class="guest"><?= htmlspecialchars($row['nom']) ?></p>
  <p class="meta"><?= (int)$row['personnes'] ?> personne(s) · Présence confirmée</p>
  <div class="qr"><img src="<?= htmlspecialchars($qr) ?>" alt="QR code invitation" width="200" height="200"></div>
  <p class="hint">Présentez ce QR à l’entrée</p>
  <div class="ini"><?= htmlspecialchars(str_replace('&',' & ',$ini)) ?></div>
</article>
</body>
</html>
