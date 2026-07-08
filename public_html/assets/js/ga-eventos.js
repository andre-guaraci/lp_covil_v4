// =====================================================
// Google Analytics 4 - Eventos Personalizados
// =====================================================

(function() {
  'use strict';

  console.log('✅ GA Eventos carregado');

  // ========== EVENTO 1: LEAD (Baixar E-book) ==========
  function rastrearLead() {
    const botaoBaixarEbook = document.querySelector('[data-event="lead"]');
    if (botaoBaixarEbook) {
      botaoBaixarEbook.addEventListener('click', function() {
        gtag('event', 'generate_lead', {
          'event_category': 'engagement',
          'event_label': 'download_ebook',
          'value': 1
        });
        console.log('📧 Lead rastreado: E-book baixado');
      });
    }
  }

  // ========== EVENTO 2: CLIQUE EM CTA ==========
  function rastrearCliqueCTA() {
    const botoesCTA = document.querySelectorAll('[data-event="cta"]');
    botoesCTA.forEach(botao => {
      botao.addEventListener('click', function() {
        gtag('event', 'view_promotion', {
          'event_category': 'engagement',
          'event_label': 'click_cta_' + (this.textContent.trim() || 'unnamed'),
          'value': 1
        });
        console.log('🔥 CTA clicado: ' + this.textContent.trim());
      });
    });
  }

  // ========== EVENTO 3: SCROLL TRACKING ==========
  function rastrearScroll() {
    let scrollEventFired = {};

    window.addEventListener('scroll', function() {
      const scrollPercentage = (window.scrollY / (document.documentElement.scrollHeight - window.innerHeight)) * 100;
      
      // Rastrear em 25%, 50%, 75%, 100%
      const marcos = [25, 50, 75, 100];
      
      marcos.forEach(marco => {
        if (scrollPercentage >= marco && !scrollEventFired[marco]) {
          scrollEventFired[marco] = true;
          gtag('event', 'scroll', {
            'event_category': 'engagement',
            'event_label': 'scroll_' + marco + '_percent',
            'value': marco
          });
          console.log('📜 Scroll rastreado: ' + marco + '%');
        }
      });
    }, { passive: true });
  }

  // ========== EVENTO 4: CLIQUE EM BOTÃO DE CHECKOUT ==========
  function rastrearCheckout() {
    const botaoCheckout = document.querySelector('[data-event="checkout"]');
    if (botaoCheckout) {
      botaoCheckout.addEventListener('click', function() {
        gtag('event', 'begin_checkout', {
          'event_category': 'ecommerce',
          'event_label': 'click_checkout',
          'value': 89.90,
          'currency': 'BRL'
        });
        console.log('💳 Checkout iniciado');
      });
    }
  }

  // ========== EVENTO 5: TEMPO NA PÁGINA ==========
  function rastrearTempoNaPagina() {
    let tempoInicial = Date.now();
    
    window.addEventListener('beforeunload', function() {
      let tempoTotal = Math.round((Date.now() - tempoInicial) / 1000); // em segundos
      
      if (tempoTotal > 5) { // Só rastrear se passou mais de 5 segundos
        gtag('event', 'page_view', {
          'event_category': 'engagement',
          'event_label': 'tempo_pagina_segundos',
          'value': tempoTotal
        });
        console.log('⏱️ Tempo na página: ' + tempoTotal + ' segundos');
      }
    });
  }

  // ========== EVENTO 6: CLIQUE NA FAQ ==========
  function rastrearFAQ() {
    const detailsElements = document.querySelectorAll('details');
    detailsElements.forEach(detail => {
      detail.addEventListener('toggle', function() {
        if (this.open) {
          gtag('event', 'view_item', {
            'event_category': 'engagement',
            'event_label': 'faq_opened_' + (this.querySelector('summary')?.textContent.substring(0, 20) || 'unknown'),
            'value': 1
          });
          console.log('❓ FAQ aberta');
        }
      });
    });
  }

  // ========== EVENTO 7: CLIQUE EM BONUS ==========
  function rastrearBonus() {
    const botaoBonus = document.querySelector('[data-event="bonus"]');
    if (botaoBonus) {
      botaoBonus.addEventListener('click', function() {
        gtag('event', 'view_promotion', {
          'event_category': 'engagement',
          'event_label': 'view_bonus',
          'value': 1
        });
        console.log('🎁 Bônus visualizado');
      });
    }
  }

  // ========== INICIALIZAR TUDO ==========
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      rastrearLead();
      rastrearCliqueCTA();
      rastrearScroll();
      rastrearCheckout();
      rastrearTempoNaPagina();
      rastrearFAQ();
      rastrearBonus();
    });
  } else {
    rastrearLead();
    rastrearCliqueCTA();
    rastrearScroll();
    rastrearCheckout();
    rastrearTempoNaPagina();
    rastrearFAQ();
    rastrearBonus();
  }

})();