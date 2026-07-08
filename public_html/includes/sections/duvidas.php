
<?php
require_once __DIR__ . '/../../helpers/env_loader.php'; 
loadEnv();

$whatsUrl = getenv('WHATSAPP_URL') ?: "https://wa.me/5511973898683?text=Olá,%20tenho%20uma%20dúvida%20sobre%20o%20Covil";
?>

<section id="contato" class="section duvidas-section fade-in">
  <div class="container">
    <div class="duvidas-content">
      
      <div class="support-badge">
        <i class="fas fa-user-check"></i> CANAL DE ATENDIMENTO HUMANIZADO
      </div>
      
      <h1>CONTATO</h1>
      <h2>Ficou com alguma dúvida?</h2>
      <p>A equipe do <strong>Covil do Pai Hiago</strong> está pronta para te ajudar pessoalmente e garantir que você caminhe com firmeza.</p>
      
      <div class="cta-whats-wrapper">
        <a href="<?= htmlspecialchars($whatsUrl); ?>" 
           target="_blank" 
           rel="noopener" 
           class="btn-whats-covil">
           <i class="fab fa-whatsapp"></i> Falar com o atendimento
        </a>
      </div>

      <p class="duvidas-note">
          <i class="far fa-clock"></i> Respostas de segunda a sexta, das 08h às 16h.
      </p>
    </div>
  </div>
</section>