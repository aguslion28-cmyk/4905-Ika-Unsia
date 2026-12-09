import './bootstrap';
document.addEventListener('DOMContentLoaded',()=>{
 const toggle=document.getElementById('hamburger'), side=document.getElementById('sidebar');
 toggle?.addEventListener('click',()=>side?.classList.toggle('open'));
 document.addEventListener('click',e=>{if(window.innerWidth<=700 && side?.classList.contains('open') && !side.contains(e.target) && !toggle.contains(e.target)) side.classList.remove('open')});
 const slides=document.getElementById('eventSlides'); if(slides && slides.children.length>1){let i=0;setInterval(()=>{const cards=[...slides.children];cards.forEach((c,n)=>c.style.display=n===i?'flex':'none');i=(i+1)%cards.length},5000)}
});
