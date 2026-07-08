// =====================================================
// Google Analytics 4 - VSL (Video Sales Letter) Tracking
// =====================================================

(function() {
  'use strict';

  console.log('✅ VSL Tracking carregado');

  // Esperar o YouTube Player estar pronto
  let playerReady = false;
  let videoStarted = false;
  let videoCompleted = false;

  // ========== EVENTO 1: CLIQUE NO OVERLAY (ATIVAR SOM) ==========
  function rastrearCliqueSom() {
    const overlay = document.getElementById('unmute-overlay');
    if (overlay) {
      overlay.addEventListener('click', function() {
        gtag('event', 'video_start', {
          'event_category': 'video',
          'event_label': 'vsl_unmute_clicked',
          'value': 1
        });
        console.log('🔊 VSL: Clique para ativar som');
      });
    }
  }

  // ========== EVENTO 2: PLAY DO VÍDEO ==========
  function rastrearPlayVideo() {
    if (typeof YT === 'undefined') {
      console.warn('YouTube API não carregada ainda');
      return;
    }

    // Aguardar um pouco para o player estar pronto
    setTimeout(() => {
      const playerElement = document.getElementById('vsl-player');
      if (!playerElement || !playerElement.offsetParent) {
        console.log('VSL player não encontrado');
        return;
      }

      // Se o player tiver sido criado com YT.Player, esperar evento
      window.addEventListener('message', function(event) {
        if (event.source !== window) return;
        
        // Detector de play através de postMessage do YouTube iframe
        if (event.data && event.data.event === 'onPlayerStateChange') {
          if (event.data.info === 1) { // 1 = PLAYING
            if (!videoStarted) {
              videoStarted = true;
              gtag('event', 'video_start', {
                'event_category': 'video',
                'event_label': 'vsl_play',
                'value': 1
              });
              console.log('▶️ VSL: Play clicado');
            }
          }
        }
      });
    }, 1000);
  }

  // ========== EVENTO 3: CLIQUE NO BOTÃO CTA DA VSL ==========
  function rastrearCliqueCTAVSL() {
    const botaoCTA = document.querySelector('.cta-mobile-only .btn-covil');
    if (botaoCTA) {
      botaoCTA.addEventListener('click', function() {
        gtag('event', 'view_promotion', {
          'event_category': 'video',
          'event_label': 'cta_apos_vsl',
          'value': 1
        });
        console.log('🎯 VSL: CTA clicado após vídeo');
      });
    }
  }

  // ========== ALTERNATIVA: Detector de clique direto no iframe ==========
  function rastrearCliqueDiretoVSL() {
    const vslPlayerDiv = document.getElementById('vsl-player');
    if (vslPlayerDiv) {
      vslPlayerDiv.addEventListener('click', function() {
        if (!videoStarted) {
          videoStarted = true;
          gtag('event', 'video_start', {
            'event_category': 'video',
            'event_label': 'vsl_clicked',
            'value': 1
          });
          console.log('▶️ VSL: Vídeo clicado para play');
        }
      });
    }
  }

  // ========== INICIALIZAR TUDO ==========
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      rastrearCliqueSom();
      rastrearCliqueDiretoVSL();
      rastrearCliqueCTAVSL();
      rastrearPlayVideo();
    });
  } else {
    rastrearCliqueSom();
    rastrearCliqueDiretoVSL();
    rastrearCliqueCTAVSL();
    rastrearPlayVideo();
  }

})();