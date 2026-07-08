<?php
// =============================================================
// PÁGINA: Oferta — Covil do Pai Hiago V4 ⚜️
// =============================================================
// 🔹 Exibe planos (Mensal / Anual) com checkouts dinâmicos da Hotmart
// 🔹 Dispara o evento de rastreamento "InitiateCheckout"
// 🔹 Design ritualístico + Swiper.js + CTA direto
// =============================================================

require_once __DIR__ . '/../helpers/env_loader.php';
require_once __DIR__ . '/../helpers/tracking-events.php';
require_once __DIR__ . '/../helpers/logger.php';
require_once __DIR__ . '/../helpers/utils.php';
loadEnv();

// 🔗 Checkouts dinâmicos via .env
$checkoutMensal = getenv('HOTMART_CHECKOUT_MENSAL') ?: '#';
$checkoutAnual  = getenv('HOTMART_CHECKOUT_ANUAL') ?: '#';

// 🔢 Valores padrão
$planos = [
  'mensal'           => 89.90,
  'anual'            => 617.00,
  'anual_parcelado'  => 63.81
];

logMessage('Acesso à página de oferta iniciado.');
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<section id="oferta" class="oferta-section fade-in">
  <div class="container">
    <h1 class="titulo-ritual">⚜️ Escolha seu caminho no Covil</h1>
    <p class="texto-intro">Assine o acesso e faça parte da corrente de força e sabedoria da Quimbanda Nago.</p>

    <!-- Swiper Container -->
    <div class="swiper plano-swiper">
      <div class="swiper-wrapper">

        <!-- 🔸 PLANO MENSAL (Escolha Popular) -->
        <div class="swiper-slide plano-card destaque aura">
          <div class="plano-selo destaque-popular">🔥 Escolha Popular</div>
          <h3 class="plano-titulo">Plano Mensal</h3>
          <p class="plano-desc">
            Acesso completo ao conteúdo do Covil com renovação automática.<br>
            Ideal para quem deseja acompanhar as lives, estudos e atualizações mensais.
          </p>
          <div class="plano-preco">
            R$ <?= number_format($planos['mensal'], 2, ',', '.'); ?><span>/mês</span>
          </div>
          <a href="<?= htmlspecialchars($checkoutMensal); ?>" target="_blank" rel="noopener" class="btn-plano btn-covil glow-gold">
            Iniciar agora 🔥
          </a>
        </div>

        <!-- 🔹 PLANO ANUAL -->
        <div class="swiper-slide plano-card aura">
          <div class="plano-selo">Assinatura Anual</div>
          <h3 class="plano-titulo">Plano Anual</h3>
          <p class="plano-desc">
            Acesso completo ao Covil por 12 meses com desconto especial.<br>
            Economize e fortaleça seu caminho espiritual.
          </p>
          <div class="plano-preco">
            R$ <?= number_format($planos['anual'], 2, ',', '.'); ?><br>
            <small>ou 12x de R$ <?= number_format($planos['anual_parcelado'], 2, ',', '.'); ?></small>
          </div>
          <a href="<?= htmlspecialchars($checkoutAnual); ?>" target="_blank" rel="noopener" class="btn-plano btn-covil glow-gold">
            Quero o plano anual ⚜️
          </a>
        </div>

      </div>

      <!-- Swiper Controls -->
      <div class="swiper-pagination"></div>
      <div class="swiper-button-prev"></div>
      <div class="swiper-button-next"></div>
    </div>

    <div class="oferta-footer">
      <p class="seguranca"><i class="fa fa-lock"></i> Pagamento 100% seguro pela Hotmart</p>
    </div>
  </div>
</section>

<!-- Evento de rastreamento -->
<?php trackEvent('InitiateCheckout', ['content_name' => 'Página de Oferta']); ?>
<?php logMessage('Evento InitiateCheckout disparado.'); ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
