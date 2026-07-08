<?php
// =============================================================
// Seção ÚLTIMA CHAMADA — Urgência e CTA Final (Gatilhos Finais)
// =============================================================
?>
<section id="final" class="section smoke-overlay" style="background: radial-gradient(60% 60% at 50% 0%, rgba(212,175,55,.15), transparent 70%)">
    <div class="container" style="text-align:center;">
        
        <div id="countdown-timer" style="background: var(--dourado); color: #000; padding: 10px 20px; font-weight: bold; margin-bottom: 2rem; border-radius: 8px; font-size: 1.2rem; max-width: 400px; margin-left: auto; margin-right: auto;">
             ⏳ PORTAL FECHA EM: <span id="countdown" style="font-weight: bold; color: #000000;">carregando...</span>
        </div>

        <h2 class="reveal" style="font-size: clamp(1.8rem, 4vw, 3rem); line-height: 1.2;">
            Você vai continuar no escuro ou vai <span style="color: var(--dourado);">aprender a firmar de verdade?</span>
        </h2>

        <p class="reveal reveal-d1" style="color:#cfcfcf; max-width:740px; margin: 1rem auto 2rem; font-size: 1.1rem;">
            Esta é a sua última chance de entrar neste ciclo. Se você adiar, o preço pode subir e o portal de entrada pode fechar.
        </p>
        
        <div class="cta-wrap" style="justify-content: center;">
            <a class="btn-covil pulse-animation" href="<?php echo htmlspecialchars(getenv('HOTMART_CHECKOUT_MENSAL')); ?>" target="_blank" rel="noopener" style="width: 100%; max-width: 380px;">
                TOMAR MINHA DECISÃO AGORA
            </a>
            
            <a class="btn-ghost" href="#duvidas">Ainda tenho dúvidas</a>
        </div>
        
    </div>
    <script src="/assets/js/countdown.js"></script>
</section>