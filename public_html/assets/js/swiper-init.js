// =============================================================
// COVIL DO PAI HIAGO V4 ⚜️ — swiper-init.js (robusto e escopado)
// - Suporta ID ou classe (#swiper-depoimentos/.swiper-depoimentos)
// - Escopa paginação e setas dentro do container
// - Evita conflitos entre múltiplos carrosséis
// Requer: Swiper 11
// =============================================================

(function () {
  function initSwiper(container, options) {
    // Escopa paginação e navegação dentro do container
    const paginationEl = container.querySelector('.swiper-pagination');
    const nextEl = container.querySelector('.swiper-button-next');
    const prevEl = container.querySelector('.swiper-button-prev');

    const scopedOptions = Object.assign({}, options, {
      pagination: paginationEl
        ? Object.assign({}, options.pagination || {}, { el: paginationEl })
        : undefined,
      navigation:
        nextEl && prevEl
          ? Object.assign({}, options.navigation || {}, { nextEl, prevEl })
          : undefined,
    });

    // Permite passar o próprio elemento como seletor
    return new Swiper(container, scopedOptions);
  }

  function ready(fn) {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fn);
    } else {
      fn();
    }
  }

  ready(function () {
    if (typeof Swiper === 'undefined') {
      console.error('⚠️ Swiper não encontrado. Verifique o CDN no header.');
      return;
    }

    // ==========================
    // Depoimentos (ID ou classe)
    // ==========================
    const depoimentosContainers = document.querySelectorAll(
      '#swiper-depoimentos, .swiper-depoimentos'
    );
    depoimentosContainers.forEach((el) => {
      initSwiper(el, {
        slidesPerView: 1,
        spaceBetween: 16,
        loop: true,
        autoplay: { delay: 5000, disableOnInteraction: false },
        breakpoints: {
          768: { slidesPerView: 1 },
          1100: { slidesPerView: 1 },
        },
      });
      console.log('⚜️ Swiper Depoimentos inicializado:', el);
    });

    // ==========================
    // Planos (ID ou classe)
    // ==========================
    const planosContainers = document.querySelectorAll(
      '.swiper-planos, .plano-swiper, #swiper-planos'
    );
    planosContainers.forEach((el) => {
      initSwiper(el, {
        slidesPerView: 1,
        spaceBetween: 30,
        centeredSlides: true,
        grabCursor: true,
        loop: true,
        /*autoplay: { delay: 6000, disableOnInteraction: false },*/
        breakpoints: {
          768: { slidesPerView: 1.2 },
          1024: { slidesPerView: 2 },
        },
      });
      console.log('⚜️ Swiper Planos inicializado:', el);
    });
  });
})();
