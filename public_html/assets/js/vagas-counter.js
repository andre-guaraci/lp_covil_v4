// ============================================
// VAGAS COUNTER - Covil do Pai Hiago
// Arquivo: assets/js/vagas-counter.js
// Contador orgânico de vagas — só ativa na tela
// ============================================

(function () {
    'use strict';

    // ===================================
    // CONFIGURAÇÃO — ajuste aqui
    // ===================================

    const CONFIG = {
        vagasInicial:    { min: 43, max: 50 },   // Faixa do número inicial
        vagasMinimo:     11,                      // Nunca desce abaixo disso
        intervaloMin:    10000,                   // Mínimo entre decrementos (ms) — 18s
        intervaloMax:    30000,                   // Máximo entre decrementos (ms) — 55s
        decrementoMin:   1,                       // Mínimo de vagas removidas por vez
        decrementoMax:   3,                       // Máximo de vagas removidas por vez
    };

    // ===================================
    // ESTADO
    // ===================================

    let vagasAtuais    = null;
    let timerAtivo     = null;
    let observerAtivo  = false;

    // ===================================
    // SELECIONAR TODOS OS ELEMENTOS .vagas-count
    // ===================================

    function getElementos() {
        return document.querySelectorAll('.vagas-count');
    }

    // ===================================
    // INICIALIZAR NÚMERO DE VAGAS
    // Usa sessionStorage para manter consistência
    // na mesma sessão (ex: usuário rola pra cima e volta)
    // ===================================

    function inicializarVagas() {
        const salvo = sessionStorage.getItem('covil_vagas');
        if (salvo !== null) {
            vagasAtuais = parseInt(salvo, 10);
        } else {
            const { min, max } = CONFIG.vagasInicial;
            vagasAtuais = Math.floor(Math.random() * (max - min + 1)) + min;
            sessionStorage.setItem('covil_vagas', vagasAtuais);
        }
        atualizarDOM();
    }

    // ===================================
    // ATUALIZAR TODOS OS ELEMENTOS NA TELA
    // ===================================

    function atualizarDOM() {
        getElementos().forEach(el => {
            el.textContent = vagasAtuais;
        });
    }

    // ===================================
    // DECREMENTAR — escolhe quantidade e intervalo aleatórios
    // ===================================

    function decrementar() {
        if (vagasAtuais <= CONFIG.vagasMinimo) return;

        const quantidade = Math.floor(
            Math.random() * (CONFIG.decrementoMax - CONFIG.decrementoMin + 1)
        ) + CONFIG.decrementoMin;

        vagasAtuais = Math.max(CONFIG.vagasMinimo, vagasAtuais - quantidade);
        sessionStorage.setItem('covil_vagas', vagasAtuais);
        atualizarDOM();

        // Agendar próximo decremento com intervalo aleatório
        agendarProximo();
    }

    function agendarProximo() {
        if (timerAtivo) clearTimeout(timerAtivo);

        const intervalo = Math.floor(
            Math.random() * (CONFIG.intervaloMax - CONFIG.intervaloMin + 1)
        ) + CONFIG.intervaloMin;

        timerAtivo = setTimeout(decrementar, intervalo);
    }

    // ===================================
    // INTERSECTION OBSERVER
    // Só inicia/pausa o timer conforme visibilidade
    // ===================================

    function iniciarObserver() {
        if (observerAtivo) return;

        const secao = document.getElementById('planos');
        if (!secao) {
            console.warn('Seção #planos não encontrada');
            return;
        }

        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        // Seção visível — iniciar contador se ainda não rodou
                        if (!timerAtivo) {
                            agendarProximo();
                        }
                    } else {
                        // Saiu da tela — pausar contador
                        if (timerAtivo) {
                            clearTimeout(timerAtivo);
                            timerAtivo = null;
                        }
                    }
                });
            },
            { threshold: 0.2 } // Ativa quando 20% da seção estiver visível
        );

        observer.observe(secao);
        observerAtivo = true;
        console.log('✅ Vagas counter iniciado. Vagas atuais: ' + vagasAtuais);
    }

    // ===================================
    // INICIALIZAÇÃO
    // ===================================

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
            inicializarVagas();
            iniciarObserver();
        });
    } else {
        inicializarVagas();
        iniciarObserver();
    }

})();