import './bootstrap';
document.addEventListener('DOMContentLoaded',()=>{
 const menu=document.getElementById('profileMenu'), trigger=document.getElementById('profileTrigger');
 trigger?.addEventListener('click',e=>{e.stopPropagation();const open=menu?.classList.toggle('open');trigger.setAttribute('aria-expanded',open?'true':'false')});
 document.addEventListener('click',e=>{if(menu && !menu.contains(e.target)){menu.classList.remove('open');trigger?.setAttribute('aria-expanded','false')}});
 const slides=document.getElementById('eventSlides'); if(slides && slides.children.length>1){let i=0;setInterval(()=>{const cards=[...slides.children];cards.forEach((c,n)=>c.style.display=n===i?'flex':'none');i=(i+1)%cards.length},5000)}
});
