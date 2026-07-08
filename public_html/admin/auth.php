<?php
// =========================================================
// AUTH — Valida login do painel Covil do Pai Hiago ⚜️
// =========================================================
session_start();

// Expira sessão após 30 min de inatividade
$tempoLimite = 30 * 60; // 30 minutos
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $tempoLimite)) {
    session_unset();
    session_destroy();
}
$_SESSION['LAST_ACTIVITY'] = time();

// Verifica login ativo
if (!isset($_SESSION['admin_logado']) || $_SESSION['admin_logado'] !== true) {
    header('Location: login.php');
    exit;
}
