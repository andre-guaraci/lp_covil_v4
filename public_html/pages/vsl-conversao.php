<?php
// =============================================================
// PÁGINA: VSL Conversão — Covil do Pai Hiago V4 ⚜️
// =============================================================
// 🔹 Mostra o vídeo de vendas e dispara evento "ViewContent"
// 🔹 Redireciona para oferta.php após interação (CTA)
// =============================================================

require_once __DIR__ . '/../helpers/env_loader.php';
require_once __DIR__ . '/../helpers/tracking-events.php';
require_once __DIR__ . '/../helpers/logger.php';
loadEnv();

logMessage('Acesso à VSL de conversão iniciado.');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<main id="vsl" class="vsl-section fade-in">
  <section class="container vsl-container">
    <h1 class="titulo-ritual">⚜️ A Chama Negra te chama</h1>
    <p class="texto-intro">
      Assista com atenção, pois este é o passo que separa os curiosos dos que realmente buscam o fundamento.
    </p>

    <div class="vsl-video-wrapper">
      <!-- Substitua pelo link do YouTube ou arquivo hospedado -->
      <iframe
        id="vslVideo"
        width="100%"
        height="480"
        src="https://www.youtube.com/embed/SEU_VIDEO_ID_AQUI?rel=0&autoplay=1&mute=0&playsinline=1"
        title="Covil do Pai Hiago - VSL"
        frameborder="0"
        allow="autoplay; fullscreen"
        allowfullscreen
      ></iframe>
    </div>

    <div class="cta-area">
      <a href="/pages/oferta.php" class="btn-covil glow-gold pulse">
        🔥 Quero fazer parte do Covil
      </a>
      <p class="cta-sub">
        Clique acima e avance para o próximo passo do ritual.
      </p>
    </div>
  </section>
</main>

<!-- Disparo do evento de rastreamento -->
<?php trackEvent('ViewContent', ['content_name' => 'VSL Principal']); ?>
<?php logMessage('Evento ViewContent disparado na VSL.'); ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
