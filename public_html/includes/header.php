<?php
/**
 * =========================================================
 *  HEADER GLOBAL - COVIL DO PAI HIAGO ⚜️
 * =========================================================
 * 🔹 Carrega estilos, tracking e estrutura base
 * 🔹 Responsável apenas pelo <head> e abertura do <body>
 */

require_once __DIR__ . '/../helpers/env_loader.php';
require_once __DIR__ . '/../helpers/tracking.php';
loadEnv();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <!-- ================= META E CONFIGURAÇÕES BÁSICAS ================= -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#000000">
  <meta name="description" content="Covil do Pai Hiago ⚜️ — A força e o fundamento da Quimbanda Nago em sua forma mais pura. Estudos, rituais e sabedoria ancestral.">
  <link rel="canonical" href="https://paihiagosalles.com.br/">

  <title>Covil do Pai Hiago ⚜️| Quimbanda Nagô e Sabedoria Ancestral</title>

  <!-- ================= TRACKING DINÂMICO ================= -->
  <?= getTrackingBase(); ?>
  <!-- ================= INCLUDE SWIPER ================= -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

  <!-- ================= ESTILOS ================= -->
  <link rel="stylesheet" href="/assets/css/main.css?v=<?= time(); ?>">
  <link rel="stylesheet" href="/assets/css/components.css?v=<?= time(); ?>">
  <link rel="stylesheet" href="/assets/css/planos.css?v=<?= time(); ?>">
  <link rel="stylesheet" href="/assets/css/animations.css?v=<?= time(); ?>">
  <link rel="stylesheet" href="/assets/css/navbar.css?v=<?= time(); ?>">  

  <!-- ================= FAVICON ================= -->
  <link rel="icon" type="image/png" href="/assets/img/logo/logo-covil.png">
  <link rel="shortcut icon" href="/assets/img/logo/logo-covil.png">

  <!-- ================= FONTES ================= -->
  <!-- Display: Cinzel (títulos rituais) + Cinzel Decorative (display grande) -->
  <!-- Corpo: Cormorant Garamond (editorial, místico) -->
  <!-- Condensed: Barlow Condensed (labels, botões, rótulos) -->
  <!-- UI: Montserrat (herança — mantido para compatibilidade) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700;900&family=Cinzel+Decorative:wght@400;700&family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Barlow+Condensed:wght@300;400;500;600;700&family=Montserrat:wght@300;400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <!-- ================= SCRIPTS NAVBAR ================= -->
  <script src="/assets/js/header-menu.js?v=<?= time(); ?>" defer></script>

  <!-- ================= SCROLL REVEAL ================= -->
  <script src="/assets/js/scroll-reveal.js?v=<?= time(); ?>" defer></script>

  <!-- ================= Schema JSON-LD para SEO ================= -->  
  <?php include 'schema.php'; ?>

  <!-- Pixels de Rastreamento -->
  <script src="assets/js/facebook-pixel.js"></script>
  <!--script src="assets/js/google-analytics.js"></script-->
  <script src="assets/js/ga-eventos.js"></script>
  <script src="assets/js/ga-vsl-tracking.js"></script>
  <!-- End Pixels --> 


</head>

<body class="fade-in">
  <!-- ================= NAVBAR GLOBAL ================= -->
  <?php include __DIR__ . '/navbar.php'; ?>
