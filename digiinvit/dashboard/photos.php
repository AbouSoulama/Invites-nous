<?php
require dirname(__DIR__) . '/config.php';
require dirname(__DIR__) . '/lib/auth.php';
require dirname(__DIR__) . '/lib/wedding.php';
require dirname(__DIR__) . '/lib/layout.php';

$user = require_login();
require_active_plan($user);
$w = ensure_wedding($user);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['delete'])) {
    $id = (int)$_POST['delete'];
    $st = db()->prepare('SELECT * FROM wedding_photos WHERE id = ? AND wedding_id = ?');
    $st->execute([$id, (int)$w['id']]);
    if ($row = $st->fetch()) {
      $full = dirname(__DIR__) . '/' . $row['path'];
      if (is_file($full)) @unlink($full);
      db()->prepare('DELETE FROM wedding_photos WHERE id = ?')->execute([$id]);
      flash('ok', 'Photo supprimée.');
    }
    redirect('dashboard/photos.php');
  }

  try {
    if (!empty($_FILES['photos']['name']) && is_array($_FILES['photos']['name'])) {
      $count = 0;
      foreach ($_FILES['photos']['name'] as $i => $name) {
        if (!$name) continue;
        $file = [
          'name' => $_FILES['photos']['name'][$i],
          'type' => $_FILES['photos']['type'][$i],
          'tmp_name' => $_FILES['photos']['tmp_name'][$i],
          'error' => $_FILES['photos']['error'][$i],
          'size' => $_FILES['photos']['size'][$i],
        ];
        $path = save_upload($file, 'w' . $w['id']);
        if ($path) {
          db()->prepare('INSERT INTO wedding_photos (wedding_id, path, sort_order) VALUES (?,?,?)')
            ->execute([(int)$w['id'], $path, $count]);
          $count++;
        }
      }
      flash('ok', $count . ' photo(s) ajoutée(s).');
    }
  } catch (Throwable $ex) {
    flash('err', $ex->getMessage());
  }
  redirect('dashboard/photos.php');
}

$photos = wedding_photos((int)$w['id']);
$active = 'photos.php';
render_head('Photos');
render_nav($user);
render_flash();
?>
<section class="wrap dash">
  <?php include __DIR__ . '/_nav.php'; ?>
  <div>
    <h1 style="font:500 1.8rem var(--s);color:var(--br)">Galerie photos</h1>
    <form method="post" enctype="multipart/form-data" class="card">
      <label>Ajouter des photos (JPG/PNG/WebP)<input type="file" name="photos[]" accept="image/*" multiple required></label>
      <button class="btn" type="submit">Téléverser ›</button>
    </form>
    <div class="photos-grid" style="margin-top:1.2rem">
      <?php foreach ($photos as $p): ?>
        <div>
          <img class="thumb" src="<?= e(app_url($p['path'])) ?>" alt="">
          <form method="post" style="margin-top:.4rem">
            <button class="btn btn-sm btn-ghost" name="delete" value="<?= (int)$p['id'] ?>" onclick="return confirm('Supprimer ?')">Supprimer</button>
          </form>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php render_foot(); ?>
