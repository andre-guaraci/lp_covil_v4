<?php
// =====================================================
// Schema JSON-LD para SEO
// =====================================================

$schema = [
    "@context" => "https://schema.org",
    "@type" => "Course",
    "name" => "Covil do Pai Hiago",
    "description" => "Aprenda banhos, firmezas, feitiços e oferendas com base espiritual de verdade",
    "provider" => [
        "@type" => "Organization",
        "name" => "Covil do Pai Hiago",
        "url" => "https://paihiagosalles.com.br",
        "sameAs" => [
            "https://instagram.com/tatahiagosalles",
            "https://youtube.com/@tatahiagosalles"
        ]
    ],
    "aggregateRating" => [
        "@type" => "AggregateRating",
        "ratingValue" => "4.9",
        "ratingCount" => "300"
    ],
    "offers" => [
        "@type" => "Offer",
        "price" => "89.90",
        "priceCurrency" => "BRL",
        "availability" => "https://schema.org/InStock"
    ]
];

echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . '</script>';
?>