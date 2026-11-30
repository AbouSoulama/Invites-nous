<?php
declare(strict_types=1);

function default_histoire(): array {
  return [
    'titre' => 'Notre histoire',
    'items' => [
      ['quand' => 'Notre rencontre', 'titre' => 'Un regard, puis une évidence', 'texte' => ''],
      ['quand' => 'Notre premier rendez-vous', 'titre' => 'Le début de nos heures partagées', 'texte' => ''],
      ['quand' => 'Notre demande en mariage', 'titre' => 'Un oui, pour la vie', 'texte' => ''],
    ],
  ];
}

function default_programme(): array {
  return [
    'titre' => 'Le programme',
    'items' => [
      ['10h00', 'Accueil', 'Nous vous recevons avec joie.'],
      ['11h00', 'Cérémonie', 'Le moment où nous disons oui.'],
      ['14h00', 'Repas', 'Un déjeuner à partager.'],
    ],
  ];
}

function default_lieu(): array {
  return ['titre' => 'Le lieu', 'nom' => '', 'adresse' => '', 'carte' => ''];
}

function default_tenue(): array {
  return [
    'titre' => 'La tenue',
    'texte' => 'Une tenue élégante, dans les tons de la fête.',
    'couleurs' => [['Terracotta', '#B5573A'], ['Crème', '#F1E4CB'], ['Brun profond', '#3B2218']],
  ];
}

function wedding_decode(array $w): array {
  $w['histoire'] = json_decode($w['histoire_json'] ?? 'null', true) ?: default_histoire();
  $w['programme'] = json_decode($w['programme_json'] ?? 'null', true) ?: default_programme();
  $w['lieu'] = json_decode($w['lieu_json'] ?? 'null', true) ?: default_lieu();
  $w['tenue'] = json_decode($w['tenue_json'] ?? 'null', true) ?: default_tenue();
  return $w;
}

function user_wedding(int $userId): ?array {
  $st = db()->prepare('SELECT * FROM weddings WHERE user_id = ? ORDER BY id DESC LIMIT 1');
  $st->execute([$userId]);
  $w = $st->fetch();
  return $w ? wedding_decode($w) : null;
}

function wedding_by_slug(string $slug): ?array {
  $st = db()->prepare('SELECT * FROM weddings WHERE slug = ? AND published = 1 LIMIT 1');
  $st->execute([$slug]);
  $w = $st->fetch();
  return $w ? wedding_decode($w) : null;
}

function wedding_photos(int $weddingId): array {
  $st = db()->prepare('SELECT * FROM wedding_photos WHERE wedding_id = ? ORDER BY sort_order, id');
  $st->execute([$weddingId]);
  return $st->fetchAll();
}

function ensure_wedding(array $user): array {
  $w = user_wedding((int)$user['id']);
  if ($w) return $w;
  $slug = slugify($user['name'] . '-' . bin2hex(random_bytes(2)));
  $st = db()->prepare('INSERT INTO weddings (user_id, slug, histoire_json, programme_json, lieu_json, tenue_json, merci, hashtag) VALUES (?,?,?,?,?,?,?,?)');
  $st->execute([
    $user['id'],
    $slug,
    json_encode(default_histoire(), JSON_UNESCAPED_UNICODE),
    json_encode(default_programme(), JSON_UNESCAPED_UNICODE),
    json_encode(default_lieu(), JSON_UNESCAPED_UNICODE),
    json_encode(default_tenue(), JSON_UNESCAPED_UNICODE),
    'Merci de faire partie de notre histoire',
    '#NotreMariage',
  ]);
  return user_wedding((int)$user['id']);
}

function save_upload(array $file, string $subdir): ?string {
  if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) return null;
  if (($file['error'] ?? 0) !== UPLOAD_ERR_OK) throw new RuntimeException('Échec upload.');
  if (($file['size'] ?? 0) > UPLOAD_MAX_MB * 1024 * 1024) throw new RuntimeException('Fichier trop lourd (max ' . UPLOAD_MAX_MB . ' Mo).');
  $finfo = new finfo(FILEINFO_MIME_TYPE);
  $mime = $finfo->file($file['tmp_name']);
  $map = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
  if (!isset($map[$mime])) throw new RuntimeException('Formats acceptés : JPG, PNG, WebP.');
  $dir = UPLOAD_DIR . '/' . $subdir;
  if (!is_dir($dir) && !mkdir($dir, 0755, true)) throw new RuntimeException('Dossier upload inaccessible.');
  $name = bin2hex(random_bytes(8)) . '.' . $map[$mime];
  $dest = $dir . '/' . $name;
  if (!move_uploaded_file($file['tmp_name'], $dest)) throw new RuntimeException('Impossible d’enregistrer le fichier.');
  return 'uploads/' . $subdir . '/' . $name;
}
