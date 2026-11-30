<?php
require dirname(__DIR__) . '/config.php';
require dirname(__DIR__) . '/lib/auth.php';
require dirname(__DIR__) . '/lib/wedding.php';
require dirname(__DIR__) . '/lib/layout.php';

$user = require_login();
require_active_plan($user);
$w = ensure_wedding($user);
$active = 'scan.php';

render_head('Scanner QR', '<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>');
render_nav($user);
?>
<section class="wrap dash">
  <?php include __DIR__ . '/_nav.php'; ?>
  <div>
    <h1 style="font:500 1.8rem var(--s);color:var(--br)">Scanner les cartes</h1>
    <p class="muted">Pointez la caméra vers le QR code de la carte d’invitation pour valider l’entrée.</p>
    <div class="card">
      <div id="reader"></div>
      <div id="result" class="scan-result" hidden></div>
      <p class="muted" style="margin-top:1rem;text-align:center">Ou saisissez le code manuellement</p>
      <form id="manual" class="row row-2" style="margin-top:.6rem">
        <label style="margin:0">Token / URL<input id="manualTok" placeholder="Collez le contenu du QR"></label>
        <div style="display:flex;align-items:end"><button class="btn" type="submit">Valider ›</button></div>
      </form>
    </div>
  </div>
</section>
<script>
const WID = <?= (int)$w['id'] ?>;
const API = <?= json_encode(app_url('api/checkin.php')) ?>;
const box = document.getElementById('result');

function extractToken(raw){
  try{
    const u = new URL(raw);
    return u.searchParams.get('t') || raw.trim();
  }catch(e){
    const m = String(raw).match(/[?&]t=([a-f0-9]{32})/i);
    return m ? m[1] : String(raw).trim();
  }
}

async function checkin(raw){
  const token = extractToken(raw);
  if(!token) return;
  box.hidden = false;
  box.className = 'scan-result';
  box.textContent = 'Vérification…';
  try{
    const fd = new FormData();
    fd.append('token', token);
    fd.append('wedding_id', String(WID));
    const r = await fetch(API, {method:'POST', body:fd, headers:{Accept:'application/json'}});
    const j = await r.json();
    box.className = 'scan-result ' + (j.ok ? 'ok' : 'err');
    box.innerHTML = j.ok
      ? `<strong>${j.guest.nom}</strong><br>${j.already ? 'Déjà scanné' : 'Entrée validée'} · ${j.guest.personnes} pers.`
      : (j.error || 'Carte invalide');
  }catch(e){
    box.className = 'scan-result err';
    box.textContent = 'Erreur réseau';
  }
}

document.getElementById('manual').addEventListener('submit', e=>{
  e.preventDefault();
  checkin(document.getElementById('manualTok').value);
});

const qr = new Html5Qrcode('reader');
Html5Qrcode.getCameras().then(cams=>{
  const cam = cams && cams.length ? cams[cams.length-1].id : null;
  if(!cam){ box.hidden=false; box.className='scan-result err'; box.textContent='Caméra indisponible — utilisez la saisie manuelle.'; return; }
  qr.start(cam, {fps:8, qrbox:{width:240,height:240}}, (decoded)=>{ checkin(decoded); }, ()=>{});
}).catch(()=>{ box.hidden=false; box.className='scan-result err'; box.textContent='Autorisez la caméra ou saisissez le code.'; });
</script>
<?php render_foot(); ?>
