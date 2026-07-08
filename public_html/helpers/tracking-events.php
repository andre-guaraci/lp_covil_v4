<?php
/**
 * =========================================================
 *  EVENTOS DE TRACKING - COVIL DO PAI HIAGO ⚜️
 * =========================================================
 * 🔹 Permite disparar eventos específicos do Facebook e Google
 * 🔹 Pode ser chamado dentro das páginas individuais
 */

function trackEvent($eventName, $params = []) {
  $jsonParams = json_encode($params);

  echo <<<HTML
<script>
  if (typeof fbq === 'function') {
    fbq('track', '$eventName', $jsonParams);
  }

  if (typeof gtag === 'function') {
    gtag('event', '$eventName', $jsonParams);
  }
</script>
HTML;
}
