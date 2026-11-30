<?php
/**
 * InviteNous — configuration
 * Identifiants BDD : ne jamais exposer côté client.
 */
declare(strict_types=1);

define('APP_NAME', 'InviteNous');
define('APP_URL', rtrim(getenv('INVITENOUS_URL') ?: 'https://invitenous.com', '/'));
define('APP_ROOT', __DIR__);

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'u461097126_digiinvit');
define('DB_USER', 'u461097126_digiinvit');
define('DB_PASS', 'DigiInvit2027Db!xK9m');
define('DB_CHARSET', 'utf8mb4');

/** Mot de passe plateforme (changez après 1ère connexion) */
define('PLATFORM_ADMIN_EMAIL', 'admin@invitenous.com');
define('PLATFORM_ADMIN_PASS', 'InviteNous2027!');

/** Plans (XOF — Franc CFA) */
define('PLANS', [
  'essentiel' => [
    'label' => 'Essentiel',
    'price' => 15000,
    'period' => 'une fois',
    'days' => 180,
    'desc' => '1 mariage, invitation illimitée, cartes QR, scan entrée',
  ],
  'premium' => [
    'label' => 'Premium',
    'price' => 45000,
    'period' => 'par an',
    'days' => 365,
    'desc' => 'Mariages illimités, support prioritaire, marque blanche légère',
  ],
]);

define('UPLOAD_MAX_MB', 4);
define('UPLOAD_DIR', APP_ROOT . '/uploads');

date_default_timezone_set('Africa/Ouagadougou');
session_name('invitenous_sess');
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}
