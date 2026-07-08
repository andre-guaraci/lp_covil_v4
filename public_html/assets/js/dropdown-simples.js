// =====================================================
// Dropdown Simples - Mobile Toggle
// =====================================================

(function() {
  'use strict';

  console.log('✅ Dropdown Simples carregado');

  // ===== MOBILE: Toggle dropdown quando clica =====
  function inicializarDropdownMobile() {
    const dropdownItems = document.querySelectorAll('.dropdown-simple > a');

    dropdownItems.forEach(link => {
      link.addEventListener('click', function(e) {
        // Só no mobile
        if (window.innerWidth <= 768) {
          e.preventDefault();
          
          const parent = this.closest('.dropdown-simple');
          
          // Toggle class 'active'
          parent.classList.toggle('active');
          
          // Fechar outros dropdowns
          document.querySelectorAll('.dropdown-simple.active').forEach(item => {
            if (item !== parent) {
              item.classList.remove('active');
            }
          });
          
          console.log('📱 Dropdown toggled');
        }
      });
    });
  }

  // ===== Fechar dropdown ao clicar fora (Mobile) =====
  function fecharAoClicarFora() {
    document.addEventListener('click', function(e) {
      if (window.innerWidth <= 768) {
        const nav = document.getElementById('main-nav');
        const menuToggle = document.getElementById('menu-toggle');
        
        if (nav && !nav.contains(e.target) && !menuToggle.contains(e.target)) {
          document.querySelectorAll('.dropdown-simple.active').forEach(el => {
            el.classList.remove('active');
          });
        }
      }
    });
  }

  // ===== Fechar ao redimensionar (se virou desktop) =====
  function fecharAoRedimensionar() {
    window.addEventListener('resize', function() {
      if (window.innerWidth > 768) {
        document.querySelectorAll('.dropdown-simple.active').forEach(el => {
          el.classList.remove('active');
        });
      }
    });
  }

  // ===== Inicializar =====
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      inicializarDropdownMobile();
      fecharAoClicarFora();
      fecharAoRedimensionar();
    });
  } else {
    inicializarDropdownMobile();
    fecharAoClicarFora();
    fecharAoRedimensionar();
  }

})();