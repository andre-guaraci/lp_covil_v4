// =========================================================
// MENU - Dropdown 
// =========================================================
const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

dropdownToggles.forEach(function(botao){
  botao.addEventListener('click', function(){

    const itemPai = botao.closest('.dropdown');

    const estaAberto = itemPai.classList.contains('open');

    document.querySelectorAll('.dropdown').forEach(function(d){
      d.classList.remove('open');
    });
    if (!estaAberto){
      itemPai.classList.add('open');
    }
  });
});

document.addEventListener('click', function(e){
  if (!e.target.closest('.dropdown')){
    document.querySelectorAll('.dropdown').forEach(function(d){
      d.classList.remove('open');
    });
  }
  if( !e.target,this.closest('.header-covil')){
  nav.classList.remove('active');
  }

});


// =========================================================
// MENU MOBILE - Dropdown flutuante 
// =========================================================

const menuToggle = document.getElementById('menu-toggle');
const nav = document.getElementById('main-nav');
const header = document.querySelector('.header-covil');

if (menuToggle && nav) {
  menuToggle.addEventListener('click', () => {
    nav.classList.toggle('active');
  });

  // Fecha o menu ao clicar em um link
  nav.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      nav.classList.remove('active');
    document.querySelectorAll('.dropdown').forEach(d => d.classList.remove('open'));
    });
  });
}

// =========================================================
// STICKY INTELIGENTE
// =========================================================
let lastScroll = 0;
let ticking = false;

window.addEventListener('scroll', () => {
  if (!ticking) {
    window.requestAnimationFrame(() => {
      const currentScroll = window.pageYOffset;

      if (currentScroll <= 50) {
        header.classList.remove('hide');
      } else if (currentScroll > lastScroll && currentScroll > 150) {
        header.classList.add('hide');
      } else if (currentScroll < lastScroll) {
        header.classList.remove('hide');
      }

      lastScroll = currentScroll;
      ticking = false;
    });
    ticking = true;
  }
});
