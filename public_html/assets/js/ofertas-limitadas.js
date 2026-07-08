// =====================================================
// Ofertas Limitadas - Contador de Vagas Dinâmico
// Versão 2: Lê vagas do atributo data-vagas-inicial
// =====================================================

(function() {
  'use strict';

  // ===== CONFIGURAÇÃO AQUI =====
  // Procure pelo elemento com id="urgencia-banner" no planos.php
  // E defina o atributo data-vagas-inicial="NUMERO_AQUI"
  // Exemplo: <div id="urgencia-banner" data-vagas-inicial="7">
  
  const banner = document.getElementById('urgencia-banner');
  
  // Se não encontrar banner, parar
  if (!banner) {
    console.warn('Elemento #urgencia-banner não encontrado');
    return;
  }

  // Ler número de vagas do atributo data-vagas-inicial
  let vagasRestantes = parseInt(banner.getAttribute('data-vagas-inicial')) || 5;
  
  console.log('✅ Ofertas Limitadas inicializado. Vagas iniciais: ' + vagasRestantes);

  // ===== CONFIGURAÇÃO: Intervalo de redução =====
  // A cada quantos MINUTOS reduz 1 vaga?
  const INTERVALO_REDUCAO_MINUTOS = 3; // 3 minutos
  const INTERVALO_MS = INTERVALO_REDUCAO_MINUTOS * 60 * 1000;

  // Função para atualizar vagas
  function atualizarVagas() {
    // Atualizar todos os elementos com class "vagas-count"
    const elementos = document.querySelectorAll('.vagas-count');
    elementos.forEach(el => {
      el.textContent = vagasRestantes;
    });

    // Se chegou a 0, mostrar mensagem de encerramento
    if (vagasRestantes === 0) {
      const banner = document.getElementById('urgencia-banner');
      if (banner) {
        banner.innerHTML = '<p style="color: #a00; font-weight: bold;">⚠️ Inscrições encerradas para este ciclo!</p>';
      }
    }
  }

  // Inicializar na primeira vez
  atualizarVagas();

  // Atualizar a cada X minutos
  setInterval(() => {
    if (vagasRestantes > 0) {
      vagasRestantes--;
      atualizarVagas();
      
      console.log('Vagas atualizadas: ' + vagasRestantes);
    }
  }, INTERVALO_MS);

})();