<?php
require dirname(__DIR__) . '/config.php';
require dirname(__DIR__) . '/lib/auth.php';
require dirname(__DIR__) . '/lib/wedding.php';
require dirname(__DIR__) . '/lib/layout.php';

$user = require_login();
require_active_plan($user);
$w = ensure_wedding($user);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $prenom1 = trim((string)($_POST['prenom1'] ?? ''));
  $prenom2 = trim((string)($_POST['prenom2'] ?? ''));
  $initiales = trim((string)($_POST['initiales'] ?? '')) ?: (mb_substr($prenom1, 0, 1) . '&' . mb_substr($prenom2, 0, 1));
  $dateTexte = trim((string)($_POST['date_texte'] ?? ''));
  $dateIso = trim((string)($_POST['date_iso'] ?? ''));
  $accueil = trim((string)($_POST['accueil'] ?? ''));
  $rsvp = trim((string)($_POST['rsvp_deadline'] ?? ''));
  $hashtag = trim((string)($_POST['hashtag'] ?? ''));
  $merci = trim((string)($_POST['merci'] ?? ''));
  $slug = slugify(trim((string)($_POST['slug'] ?? '')) ?: ($prenom1 . '-' . $prenom2));
  $published = isset($_POST['published']) ? 1 : 0;

  $histoire = [
    'titre' => trim((string)($_POST['histoire_titre'] ?? 'Notre histoire')),
    'items' => [],
  ];
  foreach (($_POST['h_quand'] ?? []) as $i => $quand) {
    $histoire['items'][] = [
      'quand' => trim((string)$quand),
      'titre' => trim((string)($_POST['h_titre'][$i] ?? '')),
      'texte' => trim((string)($_POST['h_texte'][$i] ?? '')),
    ];
  }

  $programme = [
    'titre' => trim((string)($_POST['prog_titre'] ?? 'Le programme')),
    'items' => [],
  ];
  foreach (($_POST['p_heure'] ?? []) as $i => $heure) {
    if (trim((string)$heure) === '' && trim((string)($_POST['p_nom'][$i] ?? '')) === '') continue;
    $programme['items'][] = [
      trim((string)$heure),
      trim((string)($_POST['p_nom'][$i] ?? '')),
      trim((string)($_POST['p_desc'][$i] ?? '')),
    ];
  }

  $lieu = [
    'titre' => 'Le lieu',
    'nom' => trim((string)($_POST['lieu_nom'] ?? '')),
    'adresse' => trim((string)($_POST['lieu_adresse'] ?? '')),
    'carte' => trim((string)($_POST['lieu_carte'] ?? '')),
  ];
  $tenue = [
    'titre' => 'La tenue',
    'texte' => trim((string)($_POST['tenue_texte'] ?? '')),
    'couleurs' => $w['tenue']['couleurs'] ?? default_tenue()['couleurs'],
  ];

  try {
    if (!empty($_FILES['photo_hero']['name'])) {
      $path = save_upload($_FILES['photo_hero'], 'w' . $w['id']);
      if ($path) $w['photo_hero'] = $path;
    }
  } catch (Throwable $ex) {
    flash('err', $ex->getMessage());
    redirect('dashboard/wedding.php');
  }

  // slug unique
  $check = db()->prepare('SELECT id FROM weddings WHERE slug = ? AND id <> ?');
  $check->execute([$slug, (int)$w['id']]);
  if ($check->fetch()) $slug = $slug . '-' . $w['id'];

  db()->prepare('UPDATE weddings SET slug=?, prenom1=?, prenom2=?, initiales=?, date_iso=?, date_texte=?, photo_hero=?, accueil=?, histoire_json=?, programme_json=?, lieu_json=?, tenue_json=?, rsvp_deadline=?, hashtag=?, merci=?, published=? WHERE id=? AND user_id=?')
    ->execute([
      $slug, $prenom1, $prenom2, $initiales,
      $dateIso !== '' ? date('Y-m-d H:i:s', strtotime($dateIso)) : null,
      $dateTexte, $w['photo_hero'], $accueil,
      json_encode($histoire, JSON_UNESCAPED_UNICODE),
      json_encode($programme, JSON_UNESCAPED_UNICODE),
      json_encode($lieu, JSON_UNESCAPED_UNICODE),
      json_encode($tenue, JSON_UNESCAPED_UNICODE),
      $rsvp, $hashtag, $merci, $published,
      (int)$w['id'], (int)$user['id'],
    ]);

  flash('ok', 'Invitation enregistrée.');
  redirect('dashboard/wedding.php');
}

$w = ensure_wedding($user);
$active = 'wedding.php';
render_head('Configurer');
render_nav($user);
render_flash();
?>
<section class="wrap dash">
  <?php include __DIR__ . '/_nav.php'; ?>
  <div>
    <h1 style="font:500 1.8rem var(--s);color:var(--br)">Configurer l’invitation</h1>
    <form method="post" enctype="multipart/form-data" class="card">
      <div class="row row-2">
        <label>Prénom 1<input name="prenom1" required value="<?= e($w['prenom1']) ?>"></label>
        <label>Prénom 2<input name="prenom2" required value="<?= e($w['prenom2']) ?>"></label>
      </div>
      <div class="row row-2">
        <label>Initiales<input name="initiales" value="<?= e($w['initiales']) ?>" placeholder="D&F"></label>
        <label>Slug URL<input name="slug" value="<?= e($w['slug']) ?>"></label>
      </div>
      <div class="row row-2">
        <label>Date affichée<input name="date_texte" value="<?= e($w['date_texte']) ?>" placeholder="25 janvier 2027"></label>
        <label>Date & heure (compte à rebours)<input name="date_iso" type="datetime-local" value="<?= e($w['date_iso'] ? date('Y-m-d\TH:i', strtotime($w['date_iso'])) : '') ?>"></label>
      </div>
      <label>Texte d’accueil<textarea name="accueil"><?= e($w['accueil']) ?></textarea></label>
      <label>Photo hero (plein écran)<input type="file" name="photo_hero" accept="image/*"><?php if ($w['photo_hero']): ?><span class="muted">Actuelle : <?= e($w['photo_hero']) ?></span><?php endif; ?></label>

      <h2 style="font:500 1.3rem var(--s);margin:1.4rem 0 .6rem">Histoire</h2>
      <label>Titre section<input name="histoire_titre" value="<?= e($w['histoire']['titre'] ?? 'Notre histoire') ?>"></label>
      <?php foreach (($w['histoire']['items'] ?? []) as $item): ?>
        <div class="hist-item">
          <div class="row row-2">
            <label>Moment<input name="h_quand[]" value="<?= e($item['quand'] ?? '') ?>"></label>
            <label>Titre<input name="h_titre[]" value="<?= e($item['titre'] ?? '') ?>"></label>
          </div>
          <label>Texte<textarea name="h_texte[]"><?= e($item['texte'] ?? '') ?></textarea></label>
        </div>
      <?php endforeach; ?>

      <h2 style="font:500 1.3rem var(--s);margin:1.4rem 0 .6rem">Programme / cérémonies</h2>
      <label>Titre section<input name="prog_titre" value="<?= e($w['programme']['titre'] ?? 'Le programme') ?>"></label>
      <?php
      $items = $w['programme']['items'] ?? [];
      while (count($items) < 5) $items[] = ['', '', ''];
      foreach ($items as $item):
        $h = is_array($item) ? ($item[0] ?? '') : '';
        $n = is_array($item) ? ($item[1] ?? '') : '';
        $d = is_array($item) ? ($item[2] ?? '') : '';
      ?>
        <div class="prog-item row row-2">
          <label>Heure<input name="p_heure[]" value="<?= e((string)$h) ?>" placeholder="10h00"></label>
          <label>Événement<input name="p_nom[]" value="<?= e((string)$n) ?>" placeholder="Cérémonie"></label>
          <label style="grid-column:1/-1">Description<input name="p_desc[]" value="<?= e((string)$d) ?>"></label>
        </div>
      <?php endforeach; ?>

      <h2 style="font:500 1.3rem var(--s);margin:1.4rem 0 .6rem">Lieu</h2>
      <label>Nom du lieu<input name="lieu_nom" value="<?= e($w['lieu']['nom'] ?? '') ?>"></label>
      <label>Adresse<input name="lieu_adresse" value="<?= e($w['lieu']['adresse'] ?? '') ?>"></label>
      <label>Adresse carte (Google Maps)<input name="lieu_carte" value="<?= e($w['lieu']['carte'] ?? '') ?>"></label>

      <h2 style="font:500 1.3rem var(--s);margin:1.4rem 0 .6rem">Tenue & fin</h2>
      <label>Texte tenue<textarea name="tenue_texte"><?= e($w['tenue']['texte'] ?? '') ?></textarea></label>
      <label>Date limite RSVP<input name="rsvp_deadline" value="<?= e($w['rsvp_deadline'] ?? '') ?>" placeholder="Réponse avant le 10 janvier 2027"></label>
      <div class="row row-2">
        <label>Hashtag<input name="hashtag" value="<?= e($w['hashtag'] ?? '') ?>"></label>
        <label>Message merci<input name="merci" value="<?= e($w['merci'] ?? '') ?>"></label>
      </div>

      <label style="display:flex;align-items:center;gap:.6rem;margin-top:1rem">
        <input type="checkbox" name="published" value="1" <?= $w['published'] ? 'checked' : '' ?> style="width:auto">
        Publier l’invitation (lien accessible aux invités)
      </label>

      <button class="btn" type="submit" style="margin-top:1.2rem">Enregistrer ›</button>
    </form>
  </div>
</section>
<?php render_foot(); ?>
