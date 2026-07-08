<?php
/**
 * =========================================================
 *  ENV LOADER HYBRID v5.0 — Covil do Pai Hiago ⚜️
 * =========================================================
 * 🔹 Compatível com Hostinger e ambiente local
 * 🔹 Busca automática do .env em caminhos seguros
 * 🔹 Cacheia o carregamento (evita duplicações)
 * 🔹 Loga eventos via logger.php
 * =========================================================
 */

require_once __DIR__ . '/logger.php';

if (!function_exists('loadEnv')) {

    function loadEnv(?string $path = null): bool
    {
        static $isLoaded = false;
        $context = 'ENV_LOADER';

        // ✅ Evita recarregamento múltiplo
        if ($isLoaded) {
            logMessage('DEBUG', 'Arquivo .env já carregado (cache ativo)', $context);
            return true;
        }

        // 🌍 Detecta o ambiente atual
        $serverRoot = $_SERVER['DOCUMENT_ROOT'] ?? __DIR__;
        $isHostinger = strpos($serverRoot, '/home/u') === 0;

        // 🗂️ Caminhos possíveis para o arquivo .env
        $possiblePaths = array_filter([
            $path,
            // 🔸 Caminho fixo de produção (Hostinger)
            '/home/u415143447/domains/paihiagosalles.com.br/covil_env/.env',
            // 🔸 Caminho de desenvolvimento local
            realpath($serverRoot . '/../covil_env/.env'),
            realpath(__DIR__ . '/../covil_env/.env'),
            // 🔸 Caminho fallback direto acima do public_html
            realpath($serverRoot . '/../.env')
        ]);

        // 🧩 Localiza o primeiro caminho válido
        $envPath = null;
        foreach ($possiblePaths as $try) {
            if ($try && file_exists($try) && is_readable($try)) {
                $envPath = realpath($try);
                break;
            }
        }

        // ⚠️ Caso não encontre o arquivo
        if (!$envPath) {
            logMessage('ERROR', 'Arquivo .env não encontrado em nenhum dos caminhos esperados.', $context);
            return false;
        }

        // ⚠️ Caso o arquivo exista mas não possa ser lido
        if (!is_readable($envPath)) {
            logMessage('ERROR', "Arquivo .env encontrado mas sem permissão de leitura: {$envPath}", $context);
            return false;
        }

        // 📖 Lê e processa as variáveis
        $lines = @file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (!$lines) {
            logMessage('WARNING', "Arquivo .env vazio ou ilegível: {$envPath}", $context);
            return false;
        }

        $countLoaded = 0;

        foreach ($lines as $line) {
            $line = trim($line);

            // Ignora comentários e linhas vazias
            if ($line === '' || (function_exists('str_starts_with')
                ? str_starts_with($line, '#')
                : strpos($line, '#') === 0)) {
                continue;
            }

            // Divide chave=valor
            $parts = explode('=', $line, 2);
            if (count($parts) !== 2) {
                logMessage('WARNING', "Linha inválida no .env: '{$line}'", $context);
                continue;
            }

            [$key, $value] = array_map('trim', $parts);
            $value = trim($value, "\"'");

            // Define variáveis se ainda não existirem
            if ($key !== '' && getenv($key) === false) {
                putenv("{$key}={$value}");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
                $countLoaded++;
            }
        }

        $isLoaded = true;
        logMessage('INFO', "Arquivo .env carregado com sucesso ({$countLoaded} variáveis) de: {$envPath}", $context);
        return true;
    }
}
