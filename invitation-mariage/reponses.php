<?php
/**
 * Liste des réponses RSVP — protégée par mot de passe.
 * Changez ADMIN_PASS avant de partager le lien.
 */
const ADMIN_PASS = 'DramaneFatimata2027';

session_start();
$file = __DIR__ . '/data/rsvp.csv';

if (isset($_GET['logout'])) {
  $_SESSION = [];
  session_destroy();
  header('Location: reponses.php');
  exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pass = (string)($_POST['pass'] ?? '');
  if (hash_equals(ADMIN_PASS, $pass)) {
    $_SESSION['rsvp_ok'] = true;
    header('Location: reponses.php');
    exit;
  }
  $error = 'Mot de passe incorrect.';
}

$authed = !empty($_SESSION['rsvp_ok']);
?><!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Réponses RSVP — Dramane &amp; Fatimata</title>
<style>
body{font:300 1rem/1.5 system-ui,sans-serif;background:#F6EEDF;color:#4A3126;margin:0;padding:2rem 1.2rem}
.w{max-width:52rem;margin:0 auto}
h1{font:500 1.6rem Georgia,serif;color:#3B2218;margin:0 0 1rem}
.box{background:#fff;border:1px solid rgba(59,34,24,.15);padding:1.4rem;border-radius:4px}
label{display:block;margin-bottom:.4rem;font-size:.9rem}
input[type=password]{width:100%;max-width:18rem;padding:.7rem .9rem;border:1px solid #ccc;border-radius:2px;font:inherit}
button,.out{display:inline-block;margin-top:1rem;padding:.7rem 1.2rem;background:#B5573A;color:#F6EEDF;border:0;border-radius:999px;text-decoration:none;font:500 .95rem system-ui;cursor:pointer}
.err{color:#8B1E1E;margin-top:.8rem}
table{width:100%;border-collapse:collapse;font-size:.92rem;margin-top:1rem}
th,td{text-align:left;padding:.65rem .5rem;border-bottom:1px solid rgba(59,34,24,.12);vertical-align:top}
th{font-weight:500;color:#3B2218}
.meta{margin:0 0 1rem;opacity:.8}
.empty{opacity:.7;margin-top:1rem}
</style>
</head>
<body>
<div class="w">
  <h1>Réponses RSVP</h1>
<?php if (!$authed): ?>
  <div class="box">
    <form method="post">
      <label for="pass">Mot de passe</label>
      <input id="pass" name="pass" type="password" required autofocus>
      <div><button type="submit">Voir les réponses</button></div>
      <?php if ($error): ?><p class="err"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    </form>
  </div>
<?php else:
  $rows = [];
  if (is_file($file)) {
    $fp = fopen($file, 'rb');
    if ($fp) {
      // skip BOM
      $bom = fread($fp, 3);
      if ($bom !== "\xEF\xBB\xBF") rewind($fp);
      $header = fgetcsv($fp, 0, ';');
      while (($r = fgetcsv($fp, 0, ';')) !== false) {
        if (count($r) >= 6) $rows[] = $r;
      }
      fclose($fp);
    }
  }
  $oui = 0; $non = 0; $pe = 0; $heads = 0;
  foreach ($rows as $r) {
    if ($r[2] === 'oui') { $oui++; $heads += (int)$r[3]; }
    elseif ($r[2] === 'non') $non++;
    else $pe++;
  }
?>
  <p class="meta"><?= count($rows) ?> réponse(s) — <?= $oui ?> oui (≈ <?= $heads ?> personnes) · <?= $non ?> non · <?= $pe ?> peut-être
    · <a class="out" href="?logout=1" style="padding:.35rem .8rem;font-size:.85rem">Déconnexion</a>
  </p>
  <?php if (!$rows): ?>
    <p class="empty">Aucune réponse pour le moment.</p>
  <?php else: ?>
  <div class="box" style="overflow-x:auto">
    <table>
      <thead>
        <tr><th>Date</th><th>Nom</th><th>Présence</th><th>Pers.</th><th>Tél.</th><th>Message</th></tr>
      </thead>
      <tbody>
      <?php foreach (array_reverse($rows) as $r): ?>
        <tr>
          <td><?= htmlspecialchars(substr($r[0], 0, 16)) ?></td>
          <td><?= htmlspecialchars($r[1]) ?></td>
          <td><?= htmlspecialchars($r[2]) ?></td>
          <td><?= htmlspecialchars($r[3]) ?></td>
          <td><?= htmlspecialchars($r[4]) ?></td>
          <td><?= nl2br(htmlspecialchars($r[5])) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
<?php endif; ?>
</div>
</body>
</html>
