<?php
// =============================================================
// PÁGINA: Contato / Captura de Lead — Covil V4 (versão aprimorada)
// Fluxo: validação → salvar CSV + log → enviar e-mail → redirecionar
// Campos: nome, email, whatsapp (obrigatório), mensagem
// Dependências: helpers/env_loader.php, helpers/logger.php, helpers/utils.php (opcional), PHPMailer
// .env necessários: EMAIL_HOST, EMAIL_USER, EMAIL_PASS, (opcionais) EMAIL_PORT, EMAIL_SECURE, EMAIL_FROM_NAME
// =============================================================
session_start();

$baseDir   = dirname(__DIR__, 1);
$helpers   = $baseDir . '/helpers';
$dataDir   = $baseDir . '/data';
$csvPath   = $dataDir . '/leads.csv';
$logPath   = $dataDir . '/system.log';

// Helpers tolerantes
if (file_exists($helpers . '/env_loader.php')) {
    require_once $helpers . '/env_loader.php';
    if (function_exists('loadEnv')) loadEnv();
}
if (file_exists($helpers . '/logger.php')) {
    require_once $helpers . '/logger.php';
}
if (file_exists($helpers . '/utils.php')) {
    require_once $helpers . '/utils.php';
}

// Carrega PHPMailer se existir no projeto (vendor ou helpers)
if (class_exists('PHPMailer\\PHPMailer\\PHPMailer') === false) {
    $vendor = $baseDir . '/vendor/autoload.php';
    if (file_exists($vendor)) {
        require_once $vendor;
    }
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

function log_covil($msg, $level = 'INFO')
{
    global $logPath;
    $line = '[' . date('Y-m-d H:i:s') . "] [$level] $msg\n";
    if (!is_dir(dirname($logPath))) {
        @mkdir(dirname($logPath), 0775, true);
    }
    @file_put_contents($logPath, $line, FILE_APPEND);
}

function sanitize_txt($v) { return trim(filter_var($v, FILTER_UNSAFE_RAW)); }

function normalize_whatsapp($raw)
{
    $digits = preg_replace('/\\D+/', '', $raw ?? '');
    if (strlen($digits) > 11 && str_starts_with($digits, '55')) {
        $digits = substr($digits, 2);
    }
    return $digits;
}

function valid_email($email) { return (bool) filter_var($email, FILTER_VALIDATE_EMAIL); }

function valid_whatsapp_br($digits)
{
    $len = strlen($digits);
    return ($len >= 10 && $len <= 11);
}

$errors   = [];
$success  = false;
$redirect = '/pages/vsl-conversao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['website'])) {
        $errors[] = 'Validação falhou.';
    }

    if (empty($_POST['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])) {
        $errors[] = 'Sessão expirada. Recarregue a página.';
    }

    $nome     = sanitize_txt($_POST['nome'] ?? '');
    $email    = sanitize_txt($_POST['email'] ?? '');
    $whatsapp = normalize_whatsapp($_POST['whatsapp'] ?? '');
    $mensagem = sanitize_txt($_POST['mensagem'] ?? '');

    if (mb_strlen($nome) < 3) $errors[] = 'Informe um nome válido (mín. 3 caracteres).';
    if (!valid_email($email)) $errors[] = 'E-mail inválido.';
    if (!valid_whatsapp_br($whatsapp)) $errors[] = 'WhatsApp inválido. Use DDD + número (ex: 11987654321).';
    if (mb_strlen($mensagem) < 5) $errors[] = 'Escreva uma mensagem breve (mín. 5 caracteres).';

    $last = $_SESSION['last_submit_at'] ?? 0;
    if (time() - $last < 20) $errors[] = 'Aguarde alguns segundos antes de enviar novamente.';

    if (empty($errors)) {
        // 1) Salvar CSV
        if (!is_dir(dirname($csvPath))) {
            @mkdir(dirname($csvPath), 0775, true);
        }
        $isNew = !file_exists($csvPath);
        $row = [
            'data'     => date('Y-m-d H:i:s'),
            'nome'     => $nome,
            'email'    => $email,
            'whatsapp' => $whatsapp,
            'mensagem' => $mensagem,
            'ip'       => $_SERVER['REMOTE_ADDR'] ?? '',
            'ua'       => $_SERVER['HTTP_USER_AGENT'] ?? '',
        ];
        $fp = @fopen($csvPath, 'a');
        if ($fp) {
            if ($isNew) fputcsv($fp, array_keys($row), ';');
            fputcsv($fp, array_values($row), ';');
            fclose($fp);
        } else {
            $errors[] = 'Falha ao salvar o lead.';
        }

        // 2) Log
        if (empty($errors)) log_covil("Novo lead: {$nome} <{$email}> WhatsApp: {$whatsapp}");

        // 3) Enviar e-mail
        if (empty($errors)) {
            $host     = getenv('EMAIL_HOST') ?: '';
            $user     = getenv('EMAIL_USER') ?: '';
            $pass     = getenv('EMAIL_PASS') ?: '';
            $fromName = getenv('EMAIL_FROM_NAME') ?: 'Covil do Pai Hiago';
            $port     = getenv('EMAIL_PORT') ?: 587;
            $secure   = getenv('EMAIL_SECURE') ?: 'tls';

            try {
                $mail = new PHPMailer(true);
                $mail->isSMTP();
                $mail->Host       = $host;
                $mail->SMTPAuth   = true;
                $mail->Username   = $user;
                $mail->Password   = $pass;
                $mail->SMTPSecure = $secure;
                $mail->Port       = (int)$port;
                $mail->CharSet    = 'UTF-8';

                $mail->setFrom($user ?: 'no-reply@localhost', $fromName);
                $mail->addAddress($user ?: 'admin@localhost', 'Covil Lead Inbox');

                $mail->isHTML(true);
                $mail->Subject = 'Novo lead - Covil do Pai Hiago';
                $html  = "<h2>Novo lead</h2>";
                $html .= "<p><strong>Nome:</strong> " . htmlspecialchars($nome) . "</p>";
                $html .= "<p><strong>E-mail:</strong> " . htmlspecialchars($email) . "</p>";
                $html .= "<p><strong>WhatsApp:</strong> " . htmlspecialchars($whatsapp) . "</p>";
                $html .= "<p><strong>Mensagem:</strong><br>" . nl2br(htmlspecialchars($mensagem)) . "</p>";
                $mail->Body = $html;
                $mail->AltBody = "Novo lead\nNome: $nome\nE-mail: $email\nWhatsApp: $whatsapp\nMensagem:\n$mensagem";
                $mail->send();
            } catch (Throwable $e) {
                $errors[] = 'Não foi possível enviar o e-mail agora.';
                log_covil('Erro e-mail: ' . $e->getMessage(), 'ERROR');
            }
        }

        // 4) Tracking + Feedback
        if (empty($errors)) {
            $success = true;
            $_SESSION['last_submit_at'] = time();

            require_once __DIR__ . '/../helpers/tracking-events.php';
            trackEvent('Lead', ['content_name' => 'Formulário de Contato']);
            log_covil("Evento Lead disparado via tracking-events.php");

            // Redirecionamento seguro
            $redir = htmlspecialchars($redirect);
            echo "<!doctype html><html lang='pt-BR'><head><meta charset='utf-8'>
                  <meta http-equiv='refresh' content='2;url={$redir}'/>
                  <meta name='viewport' content='width=device-width, initial-scale=1'>
                  <link rel='stylesheet' href='/assets/css/main.css?v=" . time() . "'>
                  <link rel='stylesheet' href='/assets/css/components.css?v=" . time() . "'>
                  <link rel='stylesheet' href='/assets/css/animations.css?v=" . time() . "'>
                  <title>Enviado — Covil do Pai Hiago</title></head><body>";
            echo "<div class='container' style='padding:4rem 0;'><div class='alert alert--success glow-gold'>
                  ✅ Dados recebidos com sucesso. Estamos processando seu acesso ao bônus…</div>
                  <p style='color:#cfcfcf;margin-top:1rem;'>Você será redirecionado automaticamente. 
                  Se preferir, <a class='btn-covil' href='{$redir}'>clique aqui</a>.</p></div>
                  <script>setTimeout(function(){window.location.href='{$redir}';},1600);</script></body></html>";
            exit;
        }
    }
}

// Renderização do formulário (GET ou com erros)
?>
<?php include __DIR__ . '/../includes/header.php'; ?>

<section class="section">
    <div class="container" style="max-width:760px;">
        <h1 class="title">Entre para o Covil</h1>
        <p class="subtitle">Preencha seus dados para receber o acesso ao conteúdo e aos bônus do Covil.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert--error" style="margin:1rem 0;">
                <strong>Ops!</strong> Verifique os campos abaixo:
                <ul style="margin:.6rem 0 0 1rem;">
                    <?php foreach ($errors as $e): ?>
                        <li><?php echo htmlspecialchars($e); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form class="form" method="post" action="" novalidate id="leadForm">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token']); ?>">
            <input type="text" name="website" value="" style="display:none !important;" tabindex="-1" autocomplete="off">

            <label>Nome completo*<input class="input" type="text" name="nome" required minlength="3" placeholder="Seu nome" value="<?php echo htmlspecialchars($_POST['nome'] ?? ''); ?>"></label>

            <label>E-mail*<input class="input" type="email" name="email" required placeholder="voce@exemplo.com" value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"></label>

            <label>WhatsApp (com DDD)*<input class="input" type="tel" name="whatsapp" required inputmode="numeric" pattern="\\d{10,11}" placeholder="11987654321" value="<?php echo htmlspecialchars($_POST['whatsapp'] ?? ''); ?>"><small style="color:#9b9b9b;">Use apenas números: DDD + número (ex: 11987654321)</small></label>

            <label>Sua mensagem*<textarea class="textarea" name="mensagem" rows="4" required minlength="5" placeholder="Conte rapidamente seu objetivo com a espiritualidade..."><?php echo htmlspecialchars($_POST['mensagem'] ?? ''); ?></textarea></label>

            <div class="cta-wrap">
                <button type="submit" class="btn-covil glow-gold">Quero entrar e receber meu bônus</button>
                <a class="btn-ghost" href="/#planos">Ver planos</a>
            </div>
        </form>
    </div>
</section>

<script>
(function() {
    const form = document.getElementById('leadForm');
    const wpp = form.querySelector('input[name="whatsapp"]');

    wpp.addEventListener('input', () => {
        let digits = (wpp.value || '').replace(/\\D+/g, '').slice(0, 11);
        wpp.value = digits;
    });

    form.addEventListener('submit', (e) => {
        const nome = form.nome.value.trim();
        const email = form.email.value.trim();
        const whatsapp = (form.whatsapp.value || '').replace(/\\D+/g, '');
        const mensagem = form.mensagem.value.trim();

        let errs = [];
        if (nome.length < 3) errs.push('Nome inválido.');
        if (!/^[^\\s@]+@[^\\s@]+\\.[^\\s@]+$/.test(email)) errs.push('E-mail inválido.');
        if (!(whatsapp.length >= 10 && whatsapp.length <= 11)) errs.push('WhatsApp inválido (use DDD + número).');
        if (mensagem.length < 5) errs.push('Mensagem muito curta.');

        if (errs.length) {
            e.preventDefault();
            alert('Corrija os campos:\\n- ' + errs.join('\\n- '));
        }
    });
})();
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
