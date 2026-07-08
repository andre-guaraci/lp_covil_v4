// =====================================================
// Checkout Otimizado - Melhorar CTA e Conversão
// =====================================================

(function() {
  'use strict';

  // Função para destacar botões CTA
  function otimizarCTAs() {
    // Encontrar todos os botões com class "btn-covil"
    const botoes = document.querySelectorAll('.btn-covil');

    botoes.forEach((botao, index) => {
      // Não modificar botões já customizados (que têm style)
      if (!botao.getAttribute('data-otimizado')) {
        // Adicionar estilos de otimização
        botao.style.padding = '18px 45px';
        botao.style.fontSize = '1.1rem';
        botao.style.fontWeight = 'bold';
        botao.style.display = 'inline-block';
        botao.style.margin = '20px auto';
        botao.style.transition = 'all 0.3s ease';
        botao.style.cursor = 'pointer';

        // Adicionar emoji se não tiver
        if (!botao.textContent.includes('🔥')) {
          // Só adiciona emoji se for botão principal
          if (index === 0) {
            botao.textContent = '🔥 ' + botao.textContent.trim();
          }
        }

        // Marcar como otimizado
        botao.setAttribute('data-otimizado', 'true');

        // Efeito hover (aumentar um pouco)
        botao.addEventListener('mouseenter', function() {
          this.style.transform = 'scale(1.05)';
          this.style.boxShadow = '0 0 20px rgba(212,175,55,0.5)';
        });

        botao.addEventListener('mouseleave', function() {
          this.style.transform = 'scale(1)';
          this.style.boxShadow = 'none';
        });
      }
    });
  }

  // Função para adicionar mini-descrição antes de CTAs
  function adicionarMiniDescricao() {
    const botoes = document.querySelectorAll('.btn-covil');

    botoes.forEach((botao, index) => {
      // Só adicionar descrição ao primeiro botão de cada seção
      if (index === 0 || !botao.previousElementSibling?.classList.contains('mini-descricao')) {
        const descricao = document.createElement('div');
        descricao.className = 'mini-descricao';
        descricao.style.background = 'rgba(212,175,55,0.1)';
        descricao.style.padding = '12px 15px';
        descricao.style.marginBottom = '15px';
        descricao.style.borderRadius = '6px';
        descricao.style.borderLeft = '3px solid var(--dourado)';
        descricao.style.fontSize = '0.9rem';
        descricao.style.color = '#ccc';
        descricao.style.display = 'inline-block';
        descricao.style.width = '100%';
        descricao.style.boxSizing = 'border-box';
        descricao.innerHTML = '✅ Acesso imediato &nbsp;|&nbsp; ✅ 7 dias de garantia &nbsp;|&nbsp; ✅ Cancele quando quiser';

        botao.parentElement.insertBefore(descricao, botao);
      }
    });
  }

  // Função para adicionar gatilho de urgência
  function adicionarGatilhoUrgencia() {
    const botoes = document.querySelectorAll('.btn-covil');

    botoes.forEach((botao) => {
      // Verificar se já tem gatilho
      if (!botao.nextElementSibling?.classList.contains('gatilho-urgencia')) {
        const gatilho = document.createElement('p');
        gatilho.className = 'gatilho-urgencia';
        gatilho.style.fontSize = '0.9rem';
        gatilho.style.color = 'var(--dourado)';
        gatilho.style.marginTop = '10px';
        gatilho.style.textAlign = 'center';
        gatilho.innerHTML = '⏰ Últimas vagas disponíveis';

        botao.parentElement.insertBefore(gatilho, botao.nextElementSibling);
      }
    });
  }

  // Executar otimizações quando DOM estiver pronto
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', function() {
      otimizarCTAs();
      adicionarMiniDescricao();
      adicionarGatilhoUrgencia();
    });
  } else {
    // DOM já está pronto
    otimizarCTAs();
    adicionarMiniDescricao();
    adicionarGatilhoUrgencia();
  }

  // Log para debug
  console.log('✅ Checkout Otimizado inicializado');
})();