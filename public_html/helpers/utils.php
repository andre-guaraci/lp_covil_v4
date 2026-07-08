<?php
/**
 * =========================================================
 *  UTILS - Covil do Pai Hiago ⚜️
 * =========================================================
 * Funções utilitárias e integradas ao .env e logger
 */

require_once __DIR__ . '/logger.php';

/**
 * 🔗 Gera o link de checkout da Hotmart com base no plano.
 * @param string $planType - 'mensal' ou 'anual'
 * @return string URL de checkout ou '#' em caso de erro
 */
function getHotmartCheckout(string $planType = 'mensal'): string
{
    $linkMensal = getenv('HOTMART_LINK_MENSAL_CODE') ?: 'https://pay.hotmart.com/H98945273I?bid=1760795732620';
    $linkAnual  = getenv('HOTMART_LINK_ANUAL_CODE')  ?: 'https://pay.hotmart.com/H98945273I?off=ekj2fhja';

    return $planType === 'anual' ? $linkAnual : $linkMensal;
}

/**
 * 💰 Formata valores monetários para BRL
 */
function formatCurrency($value)
{
    return 'R$ ' . number_format($value, 2, ',', '.');
}
    