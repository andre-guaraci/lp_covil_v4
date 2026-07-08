<?php

/**
 * =========================================================
 *  FOOTER GLOBAL - COVIL DO PAI HIAGO ⚜️
 * =========================================================
 * 🔹 Fecha estrutura HTML
 * 🔹 Carrega scripts globais (Swiper, animações e tracking)
 */
?>
<footer class="footer fade-in">
  <div class="container">
    <p>⚜️ Covil do Pai Hiago — Magia com Fundamento</p>
    <small>Todos os direitos reservados &copy; <?= date('Y'); ?> · Uma criação <strong>V7M</strong></small>
  </div>
</footer>

<!-- ================= SCRIPTS GLOBAIS ================= -->
<script defer src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script defer src="/assets/js/main.js?v=<?= time(); ?>"></script>
<script defer src="/assets/js/swiper-init.js?v=<?= time(); ?>"></script>
<!-- Scripts de Otimização -->
<!-- <script defer src="assets/js/checkout-otimizado.js"></script> -->
<script defer src="assets/js/ofertas-limitadas.js"></script>
<script src="assets/js/vagas-counter.js?v=1.0"></script>




<?php
// Rastreamento global
require_once __DIR__ . '/../helpers/tracking.php';
echo getTrackingBase();
?>

</body>

</html>