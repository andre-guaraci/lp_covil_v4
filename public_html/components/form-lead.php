<section id="lead-capture" class="section aura">
  <div class="container">
    <div class="form-lead-wrapper fade-in">
      <h2>Quer receber um e-book de magias?</h2>
      <p>Preencha o campo abaixo com o seu melhor e-mail e WhatsApp <strong>para receber o seu e-book GRÁTIS.</strong></p>

      <form id="leadForm" method="POST" action="/helpers/mailer.php">
        <div class="input-group">
          <input type="text" name="nome" id="nome" placeholder="* Seu nome" required>
        </div>

        <div class="input-group">
          <input type="email" name="email" id="email" placeholder="* Seu e-mail principal" required>
        </div>

        <!-- 🔹 Novo campo de DDI automático -->
        <div class="input-group input-group-ddi">
          <label for="ddi">Selecione o DDI</label>
          <select name="ddi" id="ddi" required></select>
        </div>

        <div class="input-group">
          <input type="tel" name="whatsapp" id="whatsapp" placeholder="* Seu WhatsApp com DDD" required>
        </div>

        <button type="submit" class="btn-covil" data-event="lead">QUERO MEU E-BOOK</button>
      </form>

      <div id="form-feedback" class="form-feedback hidden"></div>
    </div>
  </div>
</section>

<link rel="stylesheet" href="/assets/css/form-lead.css?v=<?= time(); ?>">
<script src="/assets/js/form-lead.js?v=<?= time(); ?>" defer></script>
