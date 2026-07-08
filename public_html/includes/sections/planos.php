<?php
// =============================================================
// Seção PLANOS — Foco no Mensal (Estratégia de Recorrência)
// =============================================================
$planos = [
    'mensal' => getenv('PLAN_MENSAL_VALOR') ?: 89.90,
    'anual' => getenv('PLAN_ANUAL_VALOR') ?: 617.00,
    'anual_parcelado' => getenv('PLAN_ANUAL_PARC') ?: 63.81,
];

// Mantemos o cálculo apenas para informação, mas sem destaque visual exagerado
$totalMensalEmUmAno = $planos['mensal'] * 12;
$economia = $totalMensalEmUmAno - $planos['anual'];
?>
<section id="planos" class="section">
    <div class="container">
        
        <div class="reveal" style="text-align: center; margin-bottom: 2rem;">
            <h2 style="color: var(--dourado);">Escolha seu caminho</h2>
            <p style="color: #bbb;">Comece hoje mesmo. Sem fidelidade, sem burocracia.</p>
        </div>
        <!-- BANNER DE URGÊNCIA -->
        <div id="urgencia-banner" style="background: linear-gradient(135deg, rgba(160,0,0,0.4), rgba(212,175,55,0.2)); border: 2px solid var(--dourado); padding: 20px; margin-bottom: 40px; border-radius: 12px; text-align: center;">
                ⚠️ ATENÇÃO: Últimas <span class="vagas-count"></span> vagas do ciclo disponíveis!
            </p>
            <p style="margin: 8px 0 0 0; font-size: 0.95rem; color: #fff;">
                Quando fechar, o preço aumenta para R$ 127,90/mês
            </p>
            <!--<p style="margin: 8px 0 0 0; font-size: 0.85rem; color: #bbb;">
                Próxima turma abre em 14 dias
            </p>-->
        </div> 
        <!-- PLANOS -->
        <div class="swiper swiper-planos reveal reveal-d2" style="padding: 10px;">
            <div class="swiper-wrapper">

                <div class="swiper-slide">
                    <div class="card plano-card" style="border: 2px solid var(--dourado); background: linear-gradient(180deg, rgba(212,175,55,0.08), rgba(0,0,0,0)); position: relative; height: 100%; transform: scale(1.02); z-index: 2;">
                        
                        <div style="position: absolute; top:-4px; left: 50%; transform: translateX(-50%); background: var(--dourado); color: #000; padding: 4px 12px; border-radius: 4px; font-weight: bold; font-size: 0.85rem; width: max-content; box-shadow: 0 4px 10px rgba(212,175,55,0.3);">
                            🔥 ESCOLHA POPULAR
                        </div>

                        <div style="text-align: center; margin-bottom: 1rem; margin-top: 1rem;">
                            <h3 style="margin: 0; font-size: 1.6rem; color: var(--dourado);">Mensal</h3>
                            <p style="color: #ccc; font-size: 0.9rem; margin-top: 5px;">
                                Flexibilidade total para você
                            </p>
                        </div>

                        <div class="price" style="text-align: center; margin-bottom: 1.5rem;">
                            <small style="font-size: 1rem; color: #888;">Apenas</small><br>
                            <span style="font-size: 2.5rem; color: --dourado; font-weight: 700;">
                                R$ <?= number_format((float)$planos['mensal'], 2, ',', '.'); ?>
                            </span>
                            <span style="font-size:.9rem;color:#bbb;">/mês</span>
                        </div>

                        <ul class="bullets" style="font-size: 0.95rem; color: #ffffff; margin-bottom: 2rem;">
                            <li><strong>Acesso Imediato</strong> a tudo</li>
                            <li>Aulas ao vivo toda semana</li>
                            <li>Sem fidelidade (Cancele quando quiser)</li>
                            <li>Grupo de alunos incluso</li>
                        </ul>

                        <div class="cta-wrap" style="justify-content:center;">
                            <a class="btn-covil pulse-animation" data-event="checkout" href="<?= htmlspecialchars(getenv('HOTMART_CHECKOUT_MENSAL')); ?>" target="_blank" style="width: 100%; text-align: center;">
                                QUERO ENTRAR AGORA
                            </a>
                        </div>
                        
                        <p style="text-align: center; font-size: 0.8rem; color: #666; margin-top: 1rem;">
                            <i class="fas fa-lock"></i> Compra segura e imediata
                        </p>
                    </div>
                </div>


                <div class="swiper-slide">
                    <div class="card plano-card" style="border: 1px solid #333; position: relative; height: 100%; opacity: 0.9;">
                        
                        <div style="text-align: center; margin-bottom: 1.5rem;">
                            <h3 style="margin: 0; font-size: 1.4rem;">Anual</h3>
                            <span class="tag" style="background: #2d3436; color: #4cd137; font-size: 0.8rem; margin-top: 5px;">Economize R$ <?= number_format($economia, 0, ',', '.'); ?></span>
                        </div>

                        <div class="price" style="text-align: center; margin-bottom: 1.5rem;">
                            <small style="font-size: 1rem; color: #888;">12x de</small><br>
                            R$ <?= number_format((float)$planos['anual_parcelado'], 2, ',', '.'); ?>
                        </div>
                        
                        <p style="text-align: center; color: #888; font-size: 0.9rem; margin-bottom: 1.5rem;">
                            ou R$ <?= number_format((float)$planos['anual'], 2, ',', '.'); ?> à vista
                        </p>

                        <ul class="bullets" style="font-size: 0.95rem; color: #ccc; margin-bottom: 1.5rem;">
                            <li>Acesso por 1 ano completo</li>
                            <li>Prioridade nas aulas</li>
                            <li>Renovação automática</li>
                        </ul>

                        <div class="cta-wrap" style="justify-content:center;">
                            <a class="btn-ghost" data-event="cta" href="<?= htmlspecialchars(getenv('HOTMART_CHECKOUT_ANUAL')); ?>" target="_blank" style="width: 100%; text-align: center;">
                                PREFIRO O ANUAL
                            </a>
                        </div>
                    </div>
                </div>
                
            </div>
            
            <div class="swiper-pagination" style="bottom: 0;"></div>
            <div class="swiper-button-prev" style="color: var(--dourado);"></div>
            <div class="swiper-button-next" style="color: var(--dourado);"></div>          
        </div>    
    </div>
    <!-- RECORDATÓRIO DE URGÊNCIA -->
    <div style="background: rgba(212,175,55,0.15); padding: 20px; border-radius: 8px; text-align: center; margin-top: 40px;">
        <p style="color: var(--dourado); font-size: 1.1rem; font-weight: bold; margin: 0;">
            ⏰ Não adie: <span class="vagas-count"></span> vagas disponíveis
        </p>
        <p style="color: #bbb; font-size: 0.95rem; margin: 8px 0 0 0;">
            Vagas estão se esgotando.
        </p>
    </div>    
</section>