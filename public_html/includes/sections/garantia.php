<?php
// =============================================================
// Seção GARANTIA — Risco Zero e Liberdade de Escolha
// =============================================================
?>
<section id="garantia" class="section">
    <div class="container">

        <h2 class="reveal" style="text-align: center; color: var(--dourado); margin-bottom: 2rem;">
            Seu Risco é Zero. Garantia Incondicional.
        </h2>

        <div class="grid-2">

            <div class="card reveal reveal-left" style="border: 2px solid var(--dourado);">
                <div style="text-align: center; margin-bottom: 1rem;">
                    <i class="fas fa-shield-alt" style="font-size: 2rem; color: var(--dourado);"></i>
                </div>
                
                <h3 style="margin-top:0; text-align: center;">7 Dias de Teste Grátis</h3>
                
                <p style="text-align: center; font-size: 1.1rem; line-height: 1.5;">
                    Você tem **7 dias completos** para entrar, assistir às aulas e sentir o axé da nossa comunidade.
                </p>
                
                <p style="text-align: center; margin-top: 1rem; color: #bbb;">
                    Se não se identificar com o fundamento, basta um clique. <strong>Devolvemos 100% do valor.</strong> Sem perguntas e sem letras miúdas.
                </p>
            </div>
            
            <div class="card reveal reveal-right reveal-d1" style="display: flex; flex-direction: column; justify-content: space-between; border: 1px solid rgba(255,215,0,0.2);">
                
                <div>
                    <div style="text-align: center; margin-bottom: 1rem;">
                        <i class="fas fa-unlock-alt" style="font-size: 2rem; color: var(--dourado);"></i>
                    </div>
                    
                    <h3 style="margin-top:0; text-align: center;">Caminho firme é escolha, não prisão.</h3>
                    
                    <p style="text-align: center; color: #ccc; margin-bottom: 1rem;">
                        O Covil é um espaço de evolução, não de amarras. <strong>Você pode sair quando quiser.</strong>
                    </p>
                    
                    <ul class="bullets" style="margin-top: 1rem;">
                        <li><strong>Sem Fidelidade:</strong> No plano mensal, você cancela quando desejar.</li>
                        <li><strong>Transparência Total:</strong> Caminhamos juntos enquanto fizer sentido para você.</li>
                    </ul>
                </div>
                
                <div class="cta-wrap" style="justify-content:center; margin-top: 2rem;">
                    <a class="btn-covil" data-event="checkout" href="<?php echo htmlspecialchars(getenv('HOTMART_CHECKOUT_MENSAL')); ?>" target="_blank" style="width: 100%; text-align: center;">
                        COMEÇAR OS 7 DIAS AGORA
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>