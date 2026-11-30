<?php
declare(strict_types=1);

function render_head(string $title, string $extra = ''): void {
  $t = e($title) . ' — ' . APP_NAME;
  echo '<!DOCTYPE html><html lang="fr"><head><meta charset="utf-8">';
  echo '<meta name="viewport" content="width=device-width,initial-scale=1,viewport-fit=cover">';
  echo '<title>' . $t . '</title>';
  echo '<meta name="theme-color" content="#5B3020">';
  echo '<meta name="description" content="InviteNous — invitations de mariage digitales élégantes, RSVP en ligne et contrôle d’entrée par QR code.">';
  echo '<meta property="og:title" content="' . e(APP_NAME) . ' — Le lien vers votre bonheur">';
  echo '<meta property="og:description" content="Votre invitation de mariage digitale : RSVP en ligne, carte QR, scan à l’entrée.">';
  echo '<meta property="og:image" content="' . e(app_url('assets/mark-dark.png')) . '">';
  echo '<link rel="icon" type="image/png" href="' . e(app_url('assets/icon-dark.png')) . '">';
  echo '<link rel="apple-touch-icon" href="' . e(app_url('assets/apple-touch-icon.png')) . '">';
  echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
  echo '<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400;0,9..144,500;0,9..144,600;1,9..144,400;1,9..144,500&family=Great+Vibes&family=Manrope:wght@300;400;500;600;700&display=swap" rel="stylesheet">';
  echo '<link rel="stylesheet" href="' . e(app_url('assets/app.css')) . '?v=7">';
  echo $extra . '</head><body>';
}

/** $overlay : header transparent posé sur un hero sombre (devient crème au défilement). */
function render_nav(?array $user = null, bool $overlay = false): void {
  $cls = 'top' . ($overlay ? ' overlay' : '');
  echo '<header class="' . $cls . '" id="top"><div class="top-in">';
  echo '<a class="brand" href="' . e(app_url()) . '" aria-label="' . e(APP_NAME) . ' — accueil">';
  echo '<img class="brand-light" src="' . e(app_url('assets/mark-light.png?v=4')) . '" alt="" width="799" height="425">';
  echo '<img class="brand-dark" src="' . e(app_url('assets/mark-dark.png?v=4')) . '" alt="" width="799" height="425">';
  echo '</a>';
  echo '<button class="nav-toggle" type="button" aria-label="Menu" aria-expanded="false" aria-controls="nav"><span></span><span></span></button>';
  echo '<nav id="nav">';
  if ($user) {
    echo '<a href="' . e(app_url('dashboard/')) . '">Tableau de bord</a>';
    if ($user['role'] === 'platform_admin') echo '<a href="' . e(app_url('admin/')) . '">Admin</a>';
    echo '<a href="' . e(app_url('logout.php')) . '">Déconnexion</a>';
  } else {
    echo '<a href="' . e(app_url('#comment')) . '">Comment ça marche</a>';
    echo '<a href="' . e(app_url('pricing.php')) . '">Tarifs</a>';
    echo '<a href="' . e(app_url('login.php')) . '">Connexion</a>';
    echo '<a class="btn btn-sm btn-peach" href="' . e(app_url('register.php')) . '">Créer mon invitation</a>';
  }
  echo '</nav></div></header>';
}

function render_flash(): void {
  $f = take_flash();
  if (!$f) return;
  echo '<div class="flash ' . e($f['type']) . '">' . e($f['msg']) . '</div>';
}

function render_foot(): void {
  echo '<footer class="site-foot"><div class="foot-in">';
  echo '<div class="foot-brand"><img src="' . e(app_url('assets/mark-light.png?v=4')) . '" alt="' . e(APP_NAME) . '" width="799" height="425" loading="lazy">';
  echo '<p class="foot-tag">Le lien vers votre bonheur</p>';
  echo '<p>Invitations de mariage digitales, pensées pour les familles d’Afrique de l’Ouest.</p></div>';
  echo '<div class="foot-col"><h4>Produit</h4><a href="' . e(app_url('#comment')) . '">Comment ça marche</a><a href="' . e(app_url('pricing.php')) . '">Tarifs</a><a href="' . e(app_url('activate.php')) . '">Activer un code</a></div>';
  echo '<div class="foot-col"><h4>Espace</h4><a href="' . e(app_url('login.php')) . '">Connexion</a><a href="' . e(app_url('register.php')) . '">Créer un compte</a></div>';
  echo '</div><p class="foot-legal">© ' . date('Y') . ' ' . e(APP_NAME) . ' · invitenous.com · Paiement Orange Money &amp; Moov Money</p></footer>';
  echo '<script>(()=>{const h=document.getElementById("top");if(!h)return;';
  echo 'const t=h.querySelector(".nav-toggle");t&&t.addEventListener("click",()=>{const o=h.classList.toggle("open");t.setAttribute("aria-expanded",o)});';
  echo 'if(h.classList.contains("overlay")){const f=()=>h.classList.toggle("solid",scrollY>30);f();addEventListener("scroll",f,{passive:true})}})();</script>';
  echo '</body></html>';
}
