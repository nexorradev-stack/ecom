 
  // Slugify from name
  const nameInput = document.getElementById('name');
  const slugInput = document.getElementById('slug');
  nameInput.addEventListener('input', ()=>{
    if(document.activeElement === slugInput) return;
    slugInput.value = nameInput.value
      .toLowerCase()
      .replace(/[^a-z0-9\s-]/g,'')
      .trim()
      .replace(/\s+/g,'-')
      .replace(/-+/g,'-');
  });

  // Image preview (main)
  const imgMain = document.getElementById('img_main');
  const prevMain = document.getElementById('preview_main');
  imgMain.addEventListener('change', ()=>{
    prevMain.innerHTML = '';
    const file = imgMain.files[0];
    if(!file) return;
    const reader = new FileReader();
    reader.onload = e=>{
      const img = new Image();
      img.src = e.target.result;
      prevMain.appendChild(img);
    };
    reader.readAsDataURL(file);
  });

  // Image preview (gallery)
  const imgGallery = document.getElementById('img_gallery');
  const prevGallery = document.getElementById('preview_gallery');
  imgGallery.addEventListener('change', ()=>{
    prevGallery.innerHTML = '';
    [...imgGallery.files].slice(0,3).forEach(file=>{
      const reader = new FileReader();
      reader.onload = e=>{
        const img = new Image();
        img.src = e.target.result;
        prevGallery.appendChild(img);
      };
      reader.readAsDataURL(file);
    });
  });
 