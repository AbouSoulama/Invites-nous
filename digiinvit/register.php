<?php
require __DIR__ . '/config.php';
require __DIR__ . '/lib/auth.php';
require __DIR__ . '/lib/layout.php';

if (current_user()) redirect('dashboard/');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim((string)($_POST['name'] ?? ''));
  $email = strtolower(trim((string)($_POST['email'] ?? '')));
  $phone = trim((string)($_POST['phone'] ?? ''));
  $pass = (string)($_POST['password'] ?? '');
  $plan = (string)($_POST['plan'] ?? '');

  if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
    $error = 'Vérifiez nom, e-mail et mot de passe (6 caractères min.).';
  } else {
    try {
      $st = db()->prepare('INSERT INTO users (email, password_hash, name, phone) VALUES (?,?,?,?)');
      $st->execute([$email, password_hash($pass, PASSWORD_DEFAULT), $name, $phone ?: null]);
      $uid = (int)db()->lastInsertId();
      $st = db()->prepare('SELECT * FROM users WHERE id = ?');
      $st->execute([$uid]);
      login_user($st->fetch());
      flash('ok', 'Compte créé. Choisissez un forfait pour continuer.');
      redirect($plan && isset(PLANS[$plan]) ? 'checkout.php?plan=' . urlencode($plan) : 'pricing.php');
    } catch (PDOException $ex) {
      $error = 'Cet e-mail est déjà utilisé.';
    }
  }
}

$pre = (string)($_GET['plan'] ?? $_POST['plan'] ?? '');
render_head('Créer un compte');
render_nav(null);
?>
<div class="auth">
  <aside class="auth-side">
    <img src="<?= e(app_url('assets/mark-light.png?v=4')) ?>" alt="InviteNous" width="799" height="425">
    <blockquote>Une invitation qui fait déjà partie de la <span class="script">fête</span>.</blockquote>
    <small>Le lien vers votre bonheur</small>
  </aside>
  <div class="auth-main">
    <div class="auth-box">
      <p class="eyebrow">Démarrer</p>
      <h1>Créer votre espace</h1>
      <p>Une minute pour commencer. Vous choisirez votre forfait juste après.</p>
      <?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>
      <form method="post">
        <input type="hidden" name="plan" value="<?= e($pre) ?>">
        <label>Nom complet<input name="name" required autocomplete="name" value="<?= e($_POST['name'] ?? '') ?>"></label>
        <label>E-mail<input name="email" type="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label>
        <label>Téléphone WhatsApp<input name="phone" type="tel" autocomplete="tel" placeholder="+226 …" value="<?= e($_POST['phone'] ?? '') ?>"></label>
        <label>Mot de passe<input name="password" type="password" required minlength="6" autocomplete="new-password" placeholder="6 caractères minimum"></label>
        <button class="btn" type="submit">Créer mon compte <span class="arr">→</span></button>
      </form>
      <p class="alt">Déjà un compte ? <a href="<?= e(app_url('login.php')) ?>">Se connecter</a></p>
    </div>
  </div>
</div>
<?php render_foot(); ?>
