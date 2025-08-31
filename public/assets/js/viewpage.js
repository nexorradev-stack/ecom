 
  // Reveal on scroll + stagger delays
  (function(){
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const observed = [...document.querySelectorAll('.reveal, .stagger')];
    const io = new IntersectionObserver((entries)=>{
      for(const e of entries){
        if(e.isIntersecting){
          e.target.classList.add('visible');
          io.unobserve(e.target);
        }
      }
    },{threshold:.12});
    observed.forEach(el=>io.observe(el));

    // Assign stagger delays (120ms steps) to children of any [data-stagger]
    document.querySelectorAll('[data-stagger]').forEach(group=>{
      [...group.children].forEach((child, i)=>{
        child.style.setProperty('--d', (i * 0.12) + 's');
      });
      // Also mark the group visible once it intersects to trigger the children
      io.observe(group);
    });
  })();

  // Quantity stepper logic (1..99, keyboard & blur-safe)
  (function(){
    const dec = document.querySelector('.qty-dec');
    const inc = document.querySelector('.qty-inc');
    const input = document.querySelector('.qty-input');
    if(!dec || !inc || !input) return;

    const clamp = (v,min,max)=>Math.max(min,Math.min(max,v));
    const MIN = parseInt(input.min||1,10);
    const MAX = parseInt(input.max||99,10);

    function setVal(v){
      input.value = clamp(v, MIN, MAX);
      input.dispatchEvent(new Event('change', {bubbles:true}));
    }

    dec.addEventListener('click', ()=> setVal(parseInt(input.value||MIN,10) - 1));
    inc.addEventListener('click', ()=> setVal(parseInt(input.value||MIN,10) + 1));

    input.addEventListener('input', ()=>{ input.value = input.value.replace(/[^\d]/g,''); });
    input.addEventListener('blur', ()=>{ if(input.value === '' || isNaN(input.value)) input.value = MIN; setVal(parseInt(input.value,10)); });
    input.addEventListener('keydown', (e)=>{
      if(e.key === 'ArrowUp'){ e.preventDefault(); setVal(parseInt(input.value||MIN,10)+1); }
      if(e.key === 'ArrowDown'){ e.preventDefault(); setVal(parseInt(input.value||MIN,10)-1); }
    });
  })();

  // Click thumbs to swap main image (accessible; maintains aria-current)
  (function(){
    const main = document.querySelector('.main-img');
    const thumbs = [...document.querySelectorAll('.thumbs .thumb')];
    if(!main || !thumbs.length) return;

    function bgUrl(el){
      const st = getComputedStyle(el).backgroundImage;
      // url("...") -> extract ...
      const m = st.match(/url\\(["']?(.*?)["']?\\)/);
      return m ? m[1] : null;
    }

    thumbs.forEach(btn=>{
      btn.addEventListener('click', ()=>{
        const url = bgUrl(btn);
        if(url){ main.style.backgroundImage = `url('${url}')`; }
        thumbs.forEach(t=>t.removeAttribute('aria-current'));
        btn.setAttribute('aria-current','true');
      });
      // keyboard enter/space activation for buttons already default
    });
  })();
 