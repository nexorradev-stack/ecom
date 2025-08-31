 
    // IntersectionObserver reveal
    (function(){
      if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
      const els=[...document.querySelectorAll('.reveal')];
      const io=new IntersectionObserver((entries)=>{
        for(const e of entries){
          if(e.isIntersecting){e.target.classList.add('visible');io.unobserve(e.target);}
        }
      },{threshold:.12});
      els.forEach(el=>io.observe(el));
    })();
  