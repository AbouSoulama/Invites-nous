<?php
require __DIR__ . '/config.php';
require __DIR__ . '/lib/auth.php';
require __DIR__ . '/lib/layout.php';

if (current_user()) redirect('dashboard/');

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = strtolower(trim((string)($_POST['email'] ?? '')));
  $pass = (string)($_POST['password'] ?? '');
  $st = db()->prepare('SELECT * FROM users WHERE email = ?');
  $st->execute([$email]);
  $u = $st->fetch();
  if (!$u || !password_verify($pass, $u['password_hash'])) {
    $error = 'Identifiants incorrects.';
  } else {
    login_user($u);
    redirect($u['role'] === 'platform_admin' ? 'admin/' : 'dashboard/');
  }
}

render_head('Connexion');
render_nav(null);
?>
<div class="auth">
  <aside class="auth-side">
    <img src="<?= e(app_url('assets/mark-light.png?v=4')) ?>" alt="InviteNous" width="799" height="425">
    <blockquote>Chaque réponse est un « oui » de plus à votre <span class="script">bonheur</span>.</blockquote>
    <small>Le lien vers votre bonheur</small>
  </aside>
  <div class="auth-main">
    <div class="auth-box">
      <p class="eyebrow">Espace couple</p>
      <h1>Bon retour parmi nous</h1>
      <p>Retrouvez vos invités, leurs réponses et votre scanner d’entrée.</p>
      <?php render_flash(); ?>
      <?php if ($error): ?><div class="flash err"><?= e($error) ?></div><?php endif; ?>
      <form method="post">
        <label>E-mail<input name="email" type="email" required autocomplete="email" value="<?= e($_POST['email'] ?? '') ?>"></label>
        <label>Mot de passe<input name="password" type="password" required autocomplete="current-password"></label>
        <button class="btn" type="submit">Se connecter <span class="arr">→</span></button>
      </form>
      <p class="alt">Pas encore de compte ? <a href="<?= e(app_url('register.php')) ?>">Créer mon invitation</a></p>
    </div>
  </div>
</div>
<?php render_foot(); ?>
