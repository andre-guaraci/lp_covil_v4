/**
 * ============================================================
 *  COVIL V4 — scroll-reveal.js
 *  Ativa a classe .visible em elementos .reveal ao entrarem
 *  na viewport (IntersectionObserver), criando staggered
 *  reveals sem dependências externas.
 *
 *  Referência de design: Frontend Aesthetics Cookbook
 *  "Focus on high-impact moments: one well-orchestrated page
 *   load with staggered reveals creates more delight than
 *   scattered micro-interactions."
 * ============================================================
 */

(function () {
    'use strict';

    // Não executar se o navegador não suporta
    if (!('IntersectionObserver' in window)) {
        // Fallback: mostra tudo sem animação
        document.querySelectorAll('.reveal').forEach(el => el.classList.add('visible'));
        return;
    }

    const observerOptions = {
        threshold: 0.10,        // 10% visível já dispara
        rootMargin: '0px 0px -40px 0px'  // pequena margem no rodapé
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                // Deixa de observar para não reverter ao scrollar para cima
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    // Observa todos os elementos com a classe .reveal
    function init() {
        document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale')
            .forEach(el => observer.observe(el));
    }

    // Garante que o DOM está pronto
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
