<?php
/** @var array $user */
/** @var string $active */
$items = [
  'index.php' => 'Vue d’ensemble',
  'wedding.php' => 'Configurer',
  'photos.php' => 'Photos',
  'guests.php' => 'Invités',
  'scan.php' => 'Scanner QR',
];
?>
<aside>
  <?php foreach ($items as $href => $label): ?>
    <a class="<?= $active === $href ? 'active' : '' ?>" href="<?= e(app_url('dashboard/' . $href)) ?>"><?= e($label) ?></a>
  <?php endforeach; ?>
</aside>
