document.addEventListener('DOMContentLoaded', function(){
  // Dark mode toggle
  const darkToggle = document.getElementById('darkModeToggle');
  const body = document.body;
  
  // Load saved preference
  if(localStorage.getItem('gs_dark') === '1') {
    body.classList.add('dark');
    if(darkToggle) darkToggle.innerHTML = '<i class="fas fa-sun"></i>';
  }
  
  // Toggle on button click
  if(darkToggle){
    darkToggle.addEventListener('click', function(){
      body.classList.toggle('dark');
      const isDark = body.classList.contains('dark');
      localStorage.setItem('gs_dark', isDark ? '1' : '0');
      darkToggle.innerHTML = isDark ? '<i class="fas fa-sun"></i>' : '<i class="fas fa-moon"></i>';
    });
  }
  
  // Also support keyboard shortcut (Ctrl+Shift+D)
  document.addEventListener('keydown', function(e){
    if(e.ctrlKey && e.shiftKey && e.key.toLowerCase() === 'd'){
      e.preventDefault();
      if(darkToggle) darkToggle.click();
    }
  });

  // Highlight active nav item on mobile bottom nav
  const currentPath = window.location.pathname;
  document.querySelectorAll('.mobile-bottom-nav a').forEach(link => {
    if(link.getAttribute('href') === currentPath || 
       (currentPath.includes('products') && link.getAttribute('href').includes('products')) ||
       (currentPath.includes('cart') && link.getAttribute('href').includes('cart')) ||
       (currentPath.includes('profile') && link.getAttribute('href').includes('profile'))){
      link.classList.add('active');
    }
  });
});

