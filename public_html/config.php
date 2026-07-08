<?php
// ===========================================
// Covil do Pai Hiago - Configurações Globais
// ===========================================

return [
    'site_name'        => getenv('SITE_NAME') ?: 'Covil do Pai Hiago',
    'site_url'         => getenv('SITE_URL') ?: 'https://paihiagosalles.com.br',

    // Email / SMTP
    'smtp' => [
        'host'     => getenv('SMTP_HOST'),
        'port'     => getenv('SMTP_PORT'),
        'user'     => getenv('SMTP_USER'),
        'pass'     => getenv('SMTP_PASS'),
        'secure'   => getenv('SMTP_SECURE') ?: 'ssl',
        'from'     => getenv('CONTACT_EMAIL'),
    ],

    // Hotmart
    'checkout_mensal'  => getenv('HOTMART_CHECKOUT_MENSAL'),
    'checkout_anual'   => getenv('HOTMART_CHECKOUT_ANUAL'),

    // Caminhos de logs
    'paths' => [
        'log'  => getenv('LOG_PATH'),
        'csv'  => getenv('CSV_PATH'),
    ],

    'environment' => getenv('ENVIRONMENT') ?: 'production',
];
