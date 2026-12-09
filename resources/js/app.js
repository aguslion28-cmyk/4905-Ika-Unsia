import './bootstrap';
document.addEventListener('DOMContentLoaded',()=>{
 const slides=document.getElementById('eventSlides'); if(slides && slides.children.length>1){let i=0;setInterval(()=>{const cards=[...slides.children];cards.forEach((c,n)=>c.style.display=n===i?'flex':'none');i=(i+1)%cards.length},5000)}
});
