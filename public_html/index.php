<?php
// =============================================================
// COVIL DO PAI HIAGO — V4 Modular Index
// Estrutura: Modular, Escalável e Otimizada ⚜️
// =============================================================

require_once __DIR__ . '/helpers/env_loader.php';
require_once __DIR__ . '/helpers/utils.php';
loadEnv();

error_reporting(E_ALL);
ini_set('display_errors', 1);

$basePath = __DIR__;
$sectionsPath = $basePath . '/includes/sections';

// HEADER
include $basePath . '/includes/header.php';

// =============================================================
// SEÇÕES PRINCIPAIS
// =============================================================

// HERO — Seção principal do topo
include $sectionsPath . '/hero.php';

// Continua com as demais seções
include $sectionsPath . '/vsl.php';
include $sectionsPath . '/sobre-covil.php';
include $sectionsPath . '/para-quem.php';
//include $sectionsPath . '/bonus.php';
include $sectionsPath . '/planos.php';
include $sectionsPath . '/prova-social.php';
include $sectionsPath . '/garantia.php';
include $sectionsPath . '/ultima-chamada.php';
include $sectionsPath . '/faq.php';

// 🔹 FORM DE CAPTAÇÃO DE LEADS (logo abaixo do hero)
include $basePath . '/components/form-lead.php';

include $sectionsPath . '/duvidas.php';
//include $basePath . '/includes/components/btn-spotycumba.php';






// FOOTER (já contém scripts globais)
include $basePath . '/includes/footer.php';
