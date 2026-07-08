<?php
// =============================================================
// PÁGINA: Oferta - Retorno de Compra — Covil V4 ⚜️
// =============================================================
// 🔹 Recebe parâmetros de compra via query string (Hotmart / manual)
// 🔹 Dispara evento "Purchase" com dados reais
// 🔹 Registra compra no log e no leads.csv
// =============================================================

require_once __DIR__ . '/../helpers/env_loader.php';
require_once __DIR__ . '/../helpers/tracking-events.php';
require_once __DIR__ . '/../helpers/logger.php';
loadEnv();

$dataDir  = dirname(__DIR__, 1) . '/data';
$csvPath  = $dataDir . '/leads.csv';

// =================== PARÂMETROS DE ENTRADA ===================
$nome       = trim($_GET['nome'] ?? '');
$email      = trim($_GET['email'] ?? '');
$plano      = strtolower($_GET['plano'] ?? 'mensal');
$valorCompra= (float) ($_GET['valor'] ?? 89.90);
$txCode     = trim($_GET['tx'] ?? '');

// Sanitização mínima
$nome  = filter_var($nome, FILTER_UNSAFE_RAW);
$email = filter_var($email, FILTER_SANITIZE_EMAIL);

// =================== LOG E CSV ===================
$logMsg = "Compra confirmada — Plano: {$plano} | Valor: R$ {$valorCompra} | Nome: {$nome} | Email: {$email}";
if ($txCode) $logMsg .= " | Transação: {$txCode}";
logMessage($logMsg);

// Registrar em CSV (opcional)
if (!is_dir(dirname($csvPath))) @mkdir(dirname($csvPath), 0775, true);
$isNew = !file_exists($csvPath);
$fp = @fopen($csvPath, 'a');
if ($fp) {
  if ($isNew) fputcsv($fp, ['data','nome','email','plano','valor','transacao'], ';');
  fputcsv($fp, [date('Y-m-d H:i:s'), $nome, $email, ucfirst($plano), number_format($valorCompra, 2, ',', '.'), $txCode], ';');
  fclose($fp);
}

// =================== TRACKING ===================
require_once __DIR__ . '/../helpers/tracking-events.php';
trackEvent('Purchase', [
  'value' => $valorCompra,
  'currency' => 'BRL',
  'content_name' => 'Assinatura ' . ucfirst($plano)
]);
logMessage("Evento Purchase disparado (plano: {$plano}, valor: {$valorCompra}).");
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<main id="sucesso" class="sucesso-section fade-in">
  <section class="container sucesso-container">
    <div class="icone-sucesso">
      <img src="/assets/img/selo-premium.png" alt="Selo Covil" class="selo-dourado">
    </div>

    <h1 class="titulo-ritual">⚜️ Sua iniciação foi concluída!</h1>
    <p class="texto-intro">
      Agradecemos pela confiança. Você agora faz parte da corrente de força e sabedoria do <strong>Covil do Pai Hiago</strong>.
    </p>

    <?php if ($nome): ?>
      <p class="mensagem-nomeado">Bem-vindo(a), <strong><?= htmlspecialchars($nome); ?></strong>.</p>
    <?php endif; ?>

    <div class="mensagem-final">
      <p>Dentro de instantes, você receberá o e-mail com as instruções de acesso e os bônus exclusivos do seu plano <strong><?= ucfirst($plano); ?></strong>.</p>
      <p>Verifique sua caixa de entrada ou o spam se necessário.</p>
    </div>

    <div class="cta-area">
      <a href="/" class="btn-covil glow-gold">Voltar à Página Inicial</a>
    </div>
  </section>
</main>

<?php include __DIR__ . '/../includes/footer.php'; ?>
