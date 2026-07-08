// ============================================
// COUNTDOWN TIMER - Covil do Pai Hiago
// Arquivo: assets/js/countdown.js
// Data de Criação: 09 de Março de 2026
// ============================================

(function() {
    'use strict';
    
    // ===================================
    // CONFIGURAÇÃO
    // ===================================
    
    // Define quantos dias até o "portal fechar"
    // Mude este valor conforme necessário
    const DAYS_UNTIL_CLOSE = 14;
    
    // Elemento HTML que vai mostrar a contagem
    const countdownElement = document.getElementById('countdown');
    
    // Se o elemento não existir, parar execução
    if (!countdownElement) {
        console.warn('Elemento #countdown não encontrado');
        return;
    }
    
    // ===================================
    // CÁLCULO DA DATA ALVO
    // ===================================
    
    // Pega a data/hora atual
    // Adiciona X dias
    // Resultado: quando o "portal fecha"
    function getTargetDate() {
        const now = new Date();
        const target = new Date(now.getTime() + (DAYS_UNTIL_CLOSE * 24 * 60 * 60 * 1000));
        return target.getTime();
    }
    
    const targetDate = getTargetDate();
    
    // ===================================
    // FUNÇÃO PRINCIPAL DE ATUALIZAÇÃO
    // ===================================
    
    function updateCountdown() {
        // Hora atual em milissegundos
        const now = new Date().getTime();
        
        // Quantos milissegundos faltam
        const distance = targetDate - now;
        
        // Se acabou o tempo
        if (distance < 0) {
            countdownElement.textContent = 'Portal encerrado!';
            countdownElement.style.color = '#a00';
            countdownElement.style.fontWeight = 'bold';
            return;
        }
        
        // ===================================
        // CONVERTER PARA DIAS, HORAS, MIN, SEG
        // ===================================
        
        const days = Math.floor(distance / (1000 * 60 * 60 * 24));
        const hours = Math.floor(
            (distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)
        );
        const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
        const seconds = Math.floor((distance % (1000 * 60)) / 1000);
        
        // ===================================
        // FORMATAR EXIBIÇÃO
        // ===================================
        
        let displayText = '';
        
        if (days > 0) {
            // Mostrar dias e horas
            displayText = `${days} dia${days > 1 ? 's' : ''} e ${hours}h`;
        } else if (hours > 0) {
            // Mostrar horas e minutos
            displayText = `${hours}h ${minutes}m`;
        } else if (minutes > 0) {
            // Mostrar minutos e segundos
            displayText = `${minutes}m ${seconds}s`;
        } else {
            // Mostrar apenas segundos
            displayText = `${seconds}s`;
        }
        
        // ===================================
        // ATUALIZAR DOM
        // ===================================
        
        countdownElement.textContent = displayText;
        
        // Opcional: mudar cor se faltar pouco tempo
        if (days === 0 && hours < 12) {
            countdownElement.style.color = '#ff6b00'; // Laranja (urgência)
        } else if (days === 0) {
            countdownElement.style.color = '#d4af37'; // Dourado
        }
    }
    
    // ===================================
    // INICIALIZAÇÃO
    // ===================================
    
    // Executar uma vez imediatamente
    updateCountdown();
    
    // Depois atualizar a cada segundo
    setInterval(updateCountdown, 1000);
    
    // Log para debug
    console.log('✅ Countdown iniciado. Portal fecha em ' + DAYS_UNTIL_CLOSE + ' dias');
})();
