<section id="vsl" class="section">
    <div class="container">
        <div style="text-align: center; margin-bottom: 2rem;">
            <h2 style="color: var(--dourado);">O Caminho da Verdade</h2>
            <p style="color: #fff; font-size: 1.1rem; font-weight: bold;">
                Assista antes de entrar. Essa explicação pode virar uma chave.
            </p>
        </div>

        <div class="video-responsive-wrapper">
            <div id="unmute-overlay" class="unmute-overlay">
                <div class="unmute-content">
                    <i class="fas fa-play"></i>
                    <span>CLIQUE PARA ATIVAR O SOM</span>
                </div>
            </div>

            <div id="vsl-player"></div>
        </div>

        <div class="cta-mobile-only" style="margin-top: 1.5rem; text-align: center;">
            <a class="btn-covil pulse-animation" href="#planos">
                QUERO A MINHA CHAVE AGORA
            </a>
        </div>
    </div>
</section>

<script>const vslVideoId = "<?= getenv('VSL_YOUTUBE_ID') ?: 'ID_PADRAO'; ?>";</script>