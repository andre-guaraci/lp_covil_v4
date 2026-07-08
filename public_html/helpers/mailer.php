<?php
/**
 * =========================================================
 *  MAILER / LEAD HANDLER — Covil do Pai Hiago ⚜️ (Versão Turbo)
 * =========================================================
 * 🔹 Registro rápido em /data/leads.csv
 * 🔹 Verificação otimizada de duplicidade
 * 🔹 Envio assíncrono e em conexão SMTP única
 * 🔹 Logs de erros e alertas (modo leve)
 */

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require_once __DIR__ . '/phpmailer/src/Exception.php';
require_once __DIR__ . '/phpmailer/src/PHPMailer.php';
require_once __DIR__ . '/phpmailer/src/SMTP.php';
require_once __DIR__ . '/logger.php';
require_once __DIR__ . '/env_loader.php';
loadEnv();

header('Content-Type: application/json; charset=utf-8');

// =========================================================
// 🔹 Sanitização e validação
// =========================================================
$nome     = trim($_POST['nome'] ?? '');
$email    = trim($_POST['email'] ?? '');
$whatsapp = trim($_POST['whatsapp'] ?? '');
$dataHora = date('Y-m-d H:i:s');

if (empty($nome) || empty($email) || empty($whatsapp)) {
    echo json_encode(['success' => false, 'error' => 'Campos obrigatórios ausentes']);
    exit;
}

// =========================================================
// 🔹 Caminho seguro para o CSV
// =========================================================
$dataDir = __DIR__ . '/../data';
$csvPath = $dataDir . '/leads.csv';
$isNew   = !file_exists($csvPath);

if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0755, true);
}

// =========================================================
// 🔹 Verificação de duplicidade otimizada
// =========================================================
$alreadyExists = false;
if (file_exists($csvPath)) {
    $emails = array_column(array_map('str_getcsv', file($csvPath)), 2);
    if (in_array(strtolower($email), array_map('strtolower', $emails))) {
        $alreadyExists = true;
    }
}

if ($alreadyExists) {
    logMessage('INFO', "Tentativa de cadastro duplicado: {$email}", 'LEADS');
    echo json_encode([
        'success' => false,
        'error' => "Você já se cadastrou anteriormente, {$nome}! Axé ⚜️"
    ]);
    exit;
}

// =========================================================
// 🔹 Salva lead no CSV
// =========================================================
try {
    $file = fopen($csvPath, 'a');
    if ($file) {
        if (flock($file, LOCK_EX)) {
            if ($isNew) fputcsv($file, ['Data', 'Nome', 'Email', 'WhatsApp']);
            fputcsv($file, [$dataHora, $nome, $email, $whatsapp]);
            fflush($file);
            flock($file, LOCK_UN);
        }
        fclose($file);
    } else {
        logMessage('ERROR', "Falha ao abrir arquivo CSV: {$csvPath}", 'LEADS');
    }
} catch (Throwable $e) {
    logMessage('ERROR', "Erro ao salvar lead: " . $e->getMessage(), 'LEADS');
}

// =========================================================
// 🔹 Responde ao usuário antes do envio de e-mail
// =========================================================
echo json_encode([
    'success' => true,
    'message' => "✅ Cadastro realizado com sucesso! Seu e-book está sendo enviado 📘"
]);
if (function_exists('fastcgi_finish_request')) fastcgi_finish_request();

// =========================================================
// 🔹 Envio otimizado dos e-mails (única conexão SMTP)
// =========================================================
try {
    $host   = getenv('MAIL_HOST');
    $user   = getenv('MAIL_USER');
    $pass   = getenv('MAIL_PASS');
    $port   = getenv('MAIL_PORT') ?: 465;
    $secure = getenv('MAIL_SECURE') === 'tls'
        ? PHPMailer::ENCRYPTION_STARTTLS
        : PHPMailer::ENCRYPTION_SMTPS;

    $fromEmail = getenv('MAIL_FROM') ?: $user;
    $fromName  = getenv('MAIL_NAME') ?: 'Covil do Pai Hiago ⚜️';
    $adminMail = getenv('ADMIN_EMAIL') ?: $fromEmail;

    $mail = new PHPMailer(true);
    $mail->isSMTP();
    $mail->Host = $host;
    $mail->SMTPAuth = true;
    $mail->Username = $user;
    $mail->Password = $pass;
    $mail->SMTPSecure = $secure;
    $mail->Port = $port;
    $mail->CharSet = 'UTF-8';
    $mail->setFrom($fromEmail, $fromName);
    $mail->isHTML(true);
    $mail->SMTPKeepAlive = true; // 🚀 mantém a conexão aberta
    $mail->Timeout = 8;          // evita travas longas

    // =====================================================
    // 1️⃣ Notificação interna
    // =====================================================
    $mail->addAddress($adminMail, 'Admin Covil');
    $mail->Subject = "📥 Novo Lead Capturado — {$nome}";
    $mail->Body = "
        <h2 style='color:#f0d28a;'>Novo lead capturado!</h2>
        <p><strong>Nome:</strong> {$nome}</p>
        <p><strong>Email:</strong> {$email}</p>
        <p><strong>WhatsApp:</strong> {$whatsapp}</p>
        <p><em>Data: {$dataHora}</em></p>
    ";
    $mail->send();
    logMessage('INFO', "Notificação enviada ao admin ({$email})", 'MAILER');
    $mail->clearAddresses();

    // =====================================================
    // 2️⃣ Envio do e-book
    // =====================================================
    $mail->addAddress($email, $nome);
    $mail->Subject = 'Seu e-book do Covil do Pai Hiago chegou! ⚜️';

    $ebookPath = __DIR__ . '/../brindes/eBook Covil.pdf';
    $ebookUrl  = 'https://paihiagosalles.com.br/brindes/eBook_Covil.pdf';

    $body = "
        <html><body style='font-family:Arial,sans-serif;color:#f5f5f5;background:#000;padding:30px;'>
        <div style='max-width:600px;margin:auto;background:#111;border:1px solid #daa520;border-radius:12px;padding:25px;'>
            <h2 style='color:#ffd700;text-align:center;'>Olá, {$nome} 👋</h2>
            <p>Você acaba de receber o seu <strong>E-book do Covil do Pai Hiago</strong>!</p>
            <p>O seu e-book está em anexo a este e-mail para download imediato. Caso tenha qualquer problema, entre em contato com a equipe do Covil.</p>
            <p>Axé e bons estudos,<br><strong>Equipe do Covil ⚜️</strong></p>
        </div></body></html>
    ";
    $mail->Body = $body;
    $mail->AltBody = "Olá, {$nome}. Baixe seu e-book em: {$ebookUrl}";

    // anexo opcional (somente se o arquivo for pequeno)
    if (file_exists($ebookPath) && filesize($ebookPath) < 3000000) {
        $mail->addAttachment($ebookPath, 'E-book Covil do Pai Hiago.pdf');
    } else {
        logMessage('INFO', "E-book grande ou ausente, enviado apenas link", 'MAILER');
    }

    $mail->send();
    logMessage('INFO', "E-book enviado para {$email}", 'MAILER');
    $mail->smtpClose();

} catch (Exception $e) {
    logMessage('ERROR', "Falha ao enviar e-mails: " . $e->getMessage(), 'MAILER');
}
exit;
