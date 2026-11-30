<?php
declare(strict_types=1);

/**
 * Génère une image QR (PNG) via une API publique stable.
 * Contenu = URL de validation InviteNous.
 */
function qr_png_url(string $data, int $size = 220): string {
  return 'https://api.qrserver.com/v1/create-qr-code/?size=' . $size . 'x' . $size
    . '&margin=8&ecc=M&data=' . rawurlencode($data);
}

function guest_verify_url(string $token): string {
  return app_url('v.php?t=' . urlencode($token));
}

function guest_card_url(string $slug, string $token): string {
  return app_url('carte.php?slug=' . urlencode($slug) . '&t=' . urlencode($token));
}
