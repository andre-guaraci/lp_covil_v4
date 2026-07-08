<?php
/**
 * =========================================================
 *  HELPER DE TRACKING - COVIL DO PAI HIAGO ⚜️
 * =========================================================
 * 🔹 Carrega e injeta os códigos de rastreamento do Facebook e Google
 * 🔹 Baseado nas chaves do arquivo .env
 * 🔹 Chamado dentro de includes/header.php
 */

require_once __DIR__ . '/env_loader.php';
loadEnv();

/**
 * Retorna o código base dos pixels configurados no .env
 */
function getTrackingBase() {
  $fbPixel   = getenv('FB_PIXEL_ID');
  $gaTag     = getenv('GA_MEASUREMENT_ID');

  $output = "";

  // === Facebook Pixel ===
  if (!empty($fbPixel)) {
    $output .= <<<HTML
<!-- Facebook Pixel -->
<script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', '$fbPixel');
  fbq('track', 'PageView');
</script>
<noscript>
  <img height="1" width="1" style="display:none"
       src="https://www.facebook.com/tr?id=$fbPixel&ev=PageView&noscript=1"/>
</noscript>
<!-- Fim Facebook Pixel -->
HTML;
  }

  // === Google Analytics ===
  if (!empty($gaTag)) {
    $output .= <<<HTML
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=$gaTag"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', '$gaTag');
</script>
<!-- Fim Google Analytics -->
HTML;
  }

  return $output;
}
