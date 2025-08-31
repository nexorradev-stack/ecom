 
(function(){
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

  const items = [...document.querySelectorAll('.reveal, .stagger')];
  const io = new IntersectionObserver((entries)=>{
    for(const e of entries){
      if(e.isIntersecting){
        e.target.classList.add('visible');
        io.unobserve(e.target);
      }
    }
  },{threshold:.12});
  items.forEach(el=>io.observe(el));

  // add stagger delays (0.12s steps) to children of any data-stagger container
  document.querySelectorAll('[data-stagger]').forEach(group=>{
    [...group.children].forEach((child,i)=> child.style.setProperty('--d', (i*0.12)+'s'));
    io.observe(group);
  });
})();
 