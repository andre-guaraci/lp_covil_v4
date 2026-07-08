// =============================================================
// COVIL DO PAI HIAGO ⚜️ — Animações Premium (versão segura V4)
// =============================================================

document.addEventListener('DOMContentLoaded', () => {
  /* === Scroll suave para links internos === */
  const internalLinks = document.querySelectorAll('a[href^="#"]');
  if (internalLinks.length > 0) {
    internalLinks.forEach(anchor => {
      anchor.addEventListener('click', e => {
        const targetId = anchor.getAttribute('href');
        const targetElement = document.querySelector(targetId);
        if (targetElement) {
          e.preventDefault();
          window.scrollTo({
            top: targetElement.offsetTop - 80,
            behavior: 'smooth'
          });
        }
      });
    });
  }

  /* === Efeito no header ao rolar === */
  const header = document.querySelector('.site__header');
  if (header) {
    window.addEventListener('scroll', () => {
      header.classList.toggle('scrolled', window.scrollY > 60);
    });
  }

  /* === Animação de entrada (fade-in) nos elementos visíveis === */
  const observerTargets = document.querySelectorAll('.section, .hero__content, .btn');
  if (observerTargets.length > 0 && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) entry.target.classList.add('animate-in');
      });
    }, { threshold: 0.2 });
    observerTargets.forEach(el => observer.observe(el));
  }

  /* === Efeito de pulsar no botão principal === */
  const mainBtn = document.querySelector('.btn--primary');
  if (mainBtn) {
    setTimeout(() => {
      mainBtn.classList.add('btn-pulse');
      setTimeout(() => mainBtn.classList.remove('btn-pulse'), 4000);
    }, 1000);
  }
});

// =============================================================
// YOUTUBE PLAYER
// =============================================================

// Carrega a API do YouTube
var tag = document.createElement('script');
tag.src = "https://www.youtube.com/iframe_api";
var firstScriptTag = document.getElementsByTagName('script')[0];
firstScriptTag.parentNode.insertBefore(tag, firstScriptTag);

var player;

function onYouTubeIframeAPIReady() {
    player = new YT.Player('vsl-player', {
        height: '100%',
        width: '100%',
        videoId: vslVideoId,
        playerVars: {
            'autoplay':       1,
            'mute':           1,
            'playsinline':    1,
            'controls':       0,
            'disablekb':      1,
            'rel':            0,
            'modestbranding': 1,
            'showinfo':       0,
            'iv_load_policy': 3,
            'fs':             0,
            'cc_load_policy': 0,
        },
        events: {
            'onReady':       onPlayerReady,
            'onStateChange': onPlayerStateChange
        }
    });
}

function onPlayerReady(event) {
    event.target.playVideo();
     // Esconde o iframe até o usuário clicar
    const wrapper = document.querySelector('.video-responsive-wrapper');
    if (wrapper) wrapper.style.background = '#000';

    event.target.mute();
    event.target.playVideo();

    // O YT API substitui o #vsl-player por um <iframe>.
    // Precisamos garantir que esse iframe ocupe 100% do wrapper
    // e não receba cliques do usuário.
    const iframe = document.querySelector('#vsl-player iframe') 
                || document.getElementById('vsl-player');

    if (iframe && iframe.tagName === 'IFRAME') {
        iframe.style.position       = 'absolute';
        iframe.style.top            = '0';
        iframe.style.left           = '0';
        iframe.style.width          = '100%';
        iframe.style.height         = '100%';
        iframe.style.pointerEvents  = 'none';
        iframe.style.opacity       = '0';
    }

    // Overlay de unmute
    const overlay = document.getElementById('unmute-overlay');
    if (overlay) {
        overlay.addEventListener('click', () => {
            if (iframe) iframe.style.opacity = '1';
            player.seekTo(0);
            player.unMute();
            player.setVolume(100);
            overlay.style.display = 'none';
        });
    }
}

function onPlayerStateChange(event) {
    // Rola para os planos quando o vídeo terminar
    if (event.data === YT.PlayerState.ENDED) {
        const secaoPlanos = document.getElementById('planos');
        if (secaoPlanos) {
            secaoPlanos.scrollIntoView({ behavior: 'smooth' });
        }
    }
}