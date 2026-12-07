
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

// Navbar scroll
window.addEventListener('scroll', () => {
  document.getElementById('navbar')?.classList.toggle('nav-scrolled', window.scrollY > 20);
});
