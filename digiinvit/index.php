<?php
require __DIR__ . '/config.php';
require __DIR__ . '/lib/auth.php';
require __DIR__ . '/lib/layout.php';
$u = current_user();
$start = app_url($u ? 'dashboard/' : 'register.php');
render_head('Invitations de mariage digitales');
render_nav($u);
$check = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" width="16" height="16"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
?>
<main>
<section class="hero hero-light">
  <div class="hero-glow" aria-hidden="true"></div>
  <div class="hero-rings" aria-hidden="true"></div>
  <div class="hero-in">
    <div>
      <p class="eyebrow in-1">Invitations de mariage digitales</p>
      <h1 class="in-2">Le plus beau jour mérite une <span class="script">invitation</span> à sa hauteur.</h1>
      <p class="lead in-3">Une page élégante à votre image, des confirmations qui arrivent toutes seules, une carte QR pour chaque invité. Vous partagez un lien WhatsApp — InviteNous s’occupe du reste.</p>
      <div class="cta in-4">
        <a class="btn" href="<?= e($start) ?>"><?= $u ? 'Ouvrir mon espace' : 'Créer mon invitation' ?> <span class="arr">→</span></a>
        <a class="btn btn-ghost" href="#apercu">Voir un exemple</a>
      </div>
      <div class="hero-proof in-5">
        <div><b>10<i> min</i></b><span>pour publier</span></div>
        <div><b>100<i>%</i></b><span>sur mobile</span></div>
        <div><b>1<i> lien</i></b><span>pour tous</span></div>
      </div>
    </div>

    <div class="hero-visual" aria-hidden="true">
      <div class="hero-stage"></div>
      <div class="phone"><div class="screen">
        <div class="scr-hero">
          <span class="scr-k">Nous nous marions</span>
          <span class="scr-names">Awa<i>&amp;</i>Ibrahim</span>
          <span class="scr-date">14 · 02 · 2027</span>
          <div class="scr-cd"><span><b>96</b>jours</span><span><b>12</b>heures</span><span><b>40</b>min</span><span><b>08</b>sec</span></div>
        </div>
        <div class="scr-body">
          <p class="scr-t">Le programme</p>
          <div class="scr-row"><b>10h</b><span></span></div>
          <div class="scr-row"><b>14h</b><span></span></div>
          <div class="scr-row"><b>19h</b><span></span></div>
          <div class="scr-btn">Confirmer ma présence</div>
        </div>
      </div></div>
      <div class="chip chip-1"><span class="ico"><?= $check ?></span><div><b>Mariam a confirmé</b><small>2 personnes · à l’instant</small></div></div>
      <div class="chip chip-2"><span class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" width="18" height="18"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 14v.01M14 20h.01M17 20h4v-3"/></svg></span><div><b>Entrée validée</b><small>Carte QR scannée</small></div></div>
      <div class="chip chip-3"><span class="big">148</span><div><b>réponses</b><small>reçues cette semaine</small></div></div>
    </div>
  </div>
  <span class="scroll-cue" aria-hidden="true"></span>
</section>

<div class="marquee" aria-hidden="true"><div class="marquee-in">
  <?php for ($i = 0; $i < 2; $i++): ?>
  <span>Confirmation en ligne</span><span>Carte QR nominative</span><span>Scan à l’entrée</span><span>Partage WhatsApp</span><span>Galerie photos</span><span>Itinéraire Google Maps</span><span>Compte à rebours</span>
  <?php endfor; ?>
</div></div>

<section class="section" id="comment">
  <div class="section-in">
    <div class="head rv">
      <p class="eyebrow">Comment ça marche</p>
      <h2>Trois étapes, et votre invitation <span class="script">voyage</span>.</h2>
      <p>Aucune compétence technique. Si vous savez envoyer un message WhatsApp, vous savez utiliser InviteNous.</p>
    </div>
    <div class="steps">
      <article class="step rv"><span class="num">01</span><h3>Vous composez</h3><p>Prénoms, date, lieu, programme, photos et code vestimentaire. Vous voyez le résultat avant de publier.</p></article>
      <article class="step rv d1"><span class="num">02</span><h3>Vous partagez</h3><p>Un lien unique à envoyer sur WhatsApp, SMS ou Facebook. Vos invités ouvrent une enveloppe animée et confirment en un geste.</p></article>
      <article class="step rv d2"><span class="num">03</span><h3>Vous accueillez</h3><p>Chaque invité confirmé reçoit sa carte QR. Le jour J, un scan suffit pour valider l’entrée — sans liste papier.</p></article>
    </div>
  </div>
</section>

<section class="section sand">
  <div class="section-in">
    <div class="head center rv">
      <p class="eyebrow">Tout est inclus</p>
      <h2>Pensé pour vous <span class="script">libérer</span> l’esprit.</h2>
    </div>
    <div class="feats rv">
      <div class="feat-i"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M3 7l9 6 9-6"/><rect x="3" y="5" width="18" height="14" rx="2"/></svg></span><h3>Enveloppe animée</h3><p>Une ouverture qui émeut dès la première seconde, avant même de lire votre message.</p></div>
      <div class="feat-i"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M9 11l3 3 8-8"/><path d="M20 12v6a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2h9"/></svg></span><h3>RSVP en temps réel</h3><p>Qui vient, avec combien de personnes, et leurs mots doux — tout arrive dans votre tableau de bord.</p></div>
      <div class="feat-i"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><path d="M14 14h3v3h-3zM20 20h1M17 20h.01M20 17v.01"/></svg></span><h3>Carte QR nominative</h3><p>Une carte élégante, imprimable ou à montrer sur téléphone, unique pour chaque invité.</p></div>
      <div class="feat-i"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7V5a1 1 0 011-1h2M17 4h2a1 1 0 011 1v2M20 17v2a1 1 0 01-1 1h-2M7 20H5a1 1 0 01-1-1v-2M4 12h16"/></svg></span><h3>Scan à l’entrée</h3><p>Votre équipe d’accueil scanne avec un simple téléphone. Fini les doublons et les invités surprises.</p></div>
      <div class="feat-i"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s-7-5.5-7-11a7 7 0 0114 0c0 5.5-7 11-7 11z"/><circle cx="12" cy="10" r="2.5"/></svg></span><h3>Lieu &amp; itinéraire</h3><p>Carte intégrée et itinéraire en un geste — plus personne ne se perd en route.</p></div>
      <div class="feat-i"><span class="ic"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="M21 16l-5-5-8 9"/></svg></span><h3>Galerie souvenirs</h3><p>Vos plus belles photos, mises en scène avec douceur pour raconter votre histoire.</p></div>
    </div>
  </div>
</section>

<section class="section dark" id="apercu">
  <div class="section-in show">
    <div class="env-stage rv" aria-hidden="true">
      <div class="env">
        <div class="eb"></div><div class="ef"></div>
        <div class="card-in"><small>Mariage</small><b>Awa &amp; Ibrahim</b><em>14 février 2027</em></div>
        <div class="ep"></div><div class="seal">A&amp;I</div>
      </div>
    </div>
    <div class="rv d1">
      <div class="head" style="margin-bottom:0">
        <p class="eyebrow">L’expérience invité</p>
        <h2>Ce que vos proches <span class="script">ressentent</span> en ouvrant le lien.</h2>
        <p>Une invitation qui se vit comme un faire-part précieux, et se consulte aussi simplement qu’un message.</p>
      </div>
      <ul>
        <li><span class="ck"><?= $check ?></span><div><b>Une ouverture mémorable</b><span>L’enveloppe se descelle, la carte glisse, votre photo apparaît.</span></div></li>
        <li><span class="ck"><?= $check ?></span><div><b>Toutes les infos au même endroit</b><span>Programme, lieu, tenue, compte à rebours — fini les questions répétées.</span></div></li>
        <li><span class="ck"><?= $check ?></span><div><b>Une réponse en 20 secondes</b><span>Nom, présence, nombre de personnes. Sa carte QR est prête aussitôt.</span></div></li>
      </ul>
      <a class="btn btn-peach" href="<?= e($start) ?>">Créer la mienne <span class="arr">→</span></a>
    </div>
  </div>
</section>

<section class="section">
  <div class="section-in">
    <div class="head center rv">
      <p class="eyebrow">Tarifs</p>
      <h2>Un prix clair, <span class="script">sans surprise</span>.</h2>
      <p>Paiement unique par Orange Money ou Moov Money. Aucun abonnement caché.</p>
    </div>
    <div class="price-grid">
      <?php $i = 0; foreach (PLANS as $key => $p): $feat = $i++ === 0; ?>
      <article class="price rv<?= $feat ? ' featured' : ' d1' ?>">
        <?php if ($feat): ?><span class="tag">Le plus choisi</span><?php endif; ?>
        <h3><?= e($p['label']) ?></h3>
        <div class="amt"><?= e(money_xof($p['price'])) ?></div>
        <div class="per"><?= e($p['period']) ?> · <?= (int)$p['days'] ?> jours d’accès</div>
        <ul><?php foreach (explode(',', $p['desc']) as $f): ?><li><?= e(ucfirst(trim($f))) ?></li><?php endforeach; ?></ul>
        <a class="btn<?= $feat ? '' : ' btn-ghost' ?>" href="<?= e(app_url(($u ? 'checkout.php' : 'register.php') . '?plan=' . urlencode($key))) ?>">Choisir <?= e($p['label']) ?> <span class="arr">→</span></a>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section sand">
  <div class="section-in">
    <div class="head center rv">
      <p class="eyebrow">Questions fréquentes</p>
      <h2>Tout ce que vous voulez <span class="script">savoir</span>.</h2>
    </div>
    <div class="faq rv">
      <details><summary>Mes invités doivent-ils installer une application ?</summary><p>Non. L’invitation s’ouvre directement dans le navigateur du téléphone, depuis WhatsApp, SMS ou Facebook.</p></details>
      <details><summary>Comment se passe le paiement ?</summary><p>Vous payez par Orange Money ou Moov Money. Vous recevez un code d’activation par WhatsApp, à saisir dans votre espace : votre invitation est débloquée immédiatement.</p></details>
      <details><summary>Puis-je modifier l’invitation après l’avoir envoyée ?</summary><p>Oui, à tout moment. Le lien reste le même : vos invités voient toujours la version la plus récente.</p></details>
      <details><summary>Comment fonctionne le scan le jour J ?</summary><p>Depuis votre tableau de bord, ouvrez « Scanner QR » sur n’importe quel téléphone. Chaque carte n’est validée qu’une seule fois.</p></details>
    </div>
  </div>
</section>

<section class="final">
  <img src="<?= e(app_url('assets/icon-dark.png?v=4')) ?>" alt="" width="192" height="192" loading="lazy">
  <h2 class="rv">Votre histoire commence par une <span class="script">invitation</span>.</h2>
  <p class="rv d1">Créez votre compte gratuitement en une minute, puis activez votre forfait pour composer votre invitation.</p>
  <div class="cta rv d2">
    <a class="btn" href="<?= e($start) ?>"><?= $u ? 'Ouvrir mon espace' : 'Créer mon invitation' ?> <span class="arr">→</span></a>
    <a class="btn btn-ghost" href="<?= e(app_url('pricing.php')) ?>">Voir les tarifs</a>
  </div>
</section>
</main>
<script>
(()=>{const els=document.querySelectorAll('.rv');
if(!('IntersectionObserver' in window)||matchMedia('(prefers-reduced-motion:reduce)').matches){els.forEach(e=>e.classList.add('in'));return}
const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}}),{threshold:.15,rootMargin:'0px 0px -6% 0px'});
els.forEach(e=>io.observe(e))})();
</script>
<?php render_foot(); ?>
