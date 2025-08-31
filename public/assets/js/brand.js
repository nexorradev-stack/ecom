  
    // Staggered reveal + on-scroll animations + hero parallax
    (function(){
      const prefersReduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
      if (prefersReduced) return;

      // 1) IntersectionObserver for .reveal and .stagger
      const reveals = [...document.querySelectorAll('.reveal, .stagger')];
      const io = new IntersectionObserver((entries)=>{
        for(const e of entries){
          if(e.isIntersecting){
            e.target.classList.add('visible');
            io.unobserve(e.target);
          }
        }
      }, {threshold:.12});
      reveals.forEach(el=>io.observe(el));

      // 2) Stagger delays: assign --d to each child
      document.querySelectorAll('[data-stagger]').forEach(group=>{
        [...group.children].forEach((child, i)=>{
          child.style.setProperty('--d', (i * 0.12) + 's'); // 120ms steps
        });
      });

      // 3) Subtle hero parallax (background position Y)
      const hero = document.querySelector('.hero');
      if(hero){
        let ticking=false;
        const base = 62; // base percentage (matches --hero-y)
        function onScroll(){
          if(ticking) return;
          ticking=true;
          requestAnimationFrame(()=>{
            const rect = hero.getBoundingClientRect();
            const vh = window.innerHeight || 800;
            // progress: 0 at bottom edge entering, 1 when top hits top
            const progress = Math.min(1, Math.max(0, 1 - rect.top / vh));
            const y = base + progress * 6; // move 6% across viewport
            hero.style.backgroundPosition = `50% ${y}%`;
            ticking=false;
          });
        }
        window.addEventListener('scroll', onScroll, {passive:true});
        onScroll(); // initial
      }
    })();
 