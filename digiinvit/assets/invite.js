(()=>{
const $=s=>document.querySelector(s),RM=matchMedia("(prefers-reduced-motion:reduce)").matches;

/* Countdown */
if(C.dateISO){
  const T=new Date(C.dateISO).getTime(),U=[864e5,36e5,6e4,1e3];
  function tick(){let d=Math.max(0,T-Date.now());U.forEach((u,i)=>{const v=Math.floor(d/u);d-=v*u;const el=$("#c"+i);if(el)el.textContent=i?String(v).padStart(2,"0"):v})}
  tick();setInterval(tick,1000);
}

/* RSVP */
const form=$("#rsvpForm"),msg=$("#rsvpMsg");
if(form){
  form.addEventListener("submit",async e=>{
    e.preventDefault();
    msg.className="msg";msg.textContent="";
    if(!form.reportValidity())return;
    const btn=form.querySelector("button");
    btn.disabled=true;
    try{
      const r=await fetch(C.rsvpUrl,{method:"POST",body:new FormData(form),headers:{Accept:"application/json"}});
      const j=await r.json().catch(()=>({}));
      if(!r.ok||!j.ok)throw new Error(j.error||"Erreur d’envoi");
      msg.className="msg ok";
      if(j.card_url){
        msg.innerHTML="Merci ! Votre réponse est enregistrée.<br><a class=\"btn\" style=\"margin-top:1rem;display:inline-block\" href=\""+j.card_url+"\">Voir ma carte d’invitation ›</a>";
        setTimeout(()=>{location.href=j.card_url},900);
      }else{
        msg.textContent="Merci ! Votre réponse a bien été enregistrée.";
        form.reset();
      }
    }catch(err){
      msg.className="msg err";msg.textContent=err.message||"Impossible d’envoyer.";
    }finally{btn.disabled=false}
  });
}

/* Parallax + timeline */
let tk=false;
function onS(){if(tk)return;tk=true;requestAnimationFrame(()=>{tk=false;const vh=innerHeight;
  const tl=$(".tl");if(tl){const r=tl.getBoundingClientRect();tl.style.setProperty("--p",RM?1:Math.max(0,Math.min(1,(vh*.75-r.top)/r.height)))}
  if(!RM)document.querySelectorAll(".ph").forEach(p=>{const b=p.getBoundingClientRect();if(b.bottom<0||b.top>vh)return;
    const c=Math.max(-1,Math.min(1,(b.top+b.height/2-vh/2)/vh));if(p.firstElementChild)p.firstElementChild.style.transform=`translateY(${(c*7).toFixed(2)}%)`})})}
addEventListener("scroll",onS,{passive:true});addEventListener("resize",onS);onS();

function start(){
  document.body.classList.add("go");
  const els=document.querySelectorAll(".rv,.t");
  if(RM||!("IntersectionObserver" in window)){els.forEach(e=>e.classList.add("in"));return}
  const io=new IntersectionObserver(es=>es.forEach(e=>{if(e.isIntersecting){e.target.classList.add("in");io.unobserve(e.target)}}),{threshold:.15,rootMargin:"0px 0px -8% 0px"});
  els.forEach(e=>io.observe(e));
}

$("#open").addEventListener("click",()=>{
  const o=$("#ov"),g=(c,ms)=>setTimeout(c,RM?0:ms),a=c=>()=>o.classList.add(c);
  a("op1")();g(a("op2"),450);g(a("op3"),1000);g(a("op4"),1300);g(a("op5"),2300);
  g(()=>{o.classList.add("done");document.body.classList.remove("lock");scrollTo(0,0)},3500);
  g(start,3600);g(()=>o.remove(),5200);
});
})();
