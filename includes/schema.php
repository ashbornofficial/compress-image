<?php
/**
 * -------------------------------------------------------
 * CompressImage.in - Schema Markup
 * Version : 1.0
 * -------------------------------------------------------
 * Current:
 *  - Organization
 *  - WebSite
 *
 * Future:
 *  - WebApplication
 *  - FAQ
 *  - Breadcrumb
 *  - Article
 * -------------------------------------------------------
 */

$page_title       = $page_title ?? SITE_NAME;
$page_description = $page_description ?? SITE_DESCRIPTION;
$canonical_url    = $canonical_url ?? SITE_URL;

$schema = [];

/*
|--------------------------------------------------------------------------
| Organization Schema
|--------------------------------------------------------------------------
*/

$schema[] = [
    "@context" => "https://schema.org",
    "@type" => "Organization",
    "name" => SITE_NAME,
    "url" => SITE_URL,
    "logo" => SITE_URL . "/assets/images/logo.svg"
];

/*
|--------------------------------------------------------------------------
| WebSite Schema
|--------------------------------------------------------------------------
*/

$schema[] = [
    "@context" => "https://schema.org",
    "@type" => "WebSite",
    "name" => SITE_NAME,
    "url" => SITE_URL,
    "description" => SITE_DESCRIPTION,
    "inLanguage" => "en",
    "publisher" => [
        "@type" => "Organization",
        "name" => SITE_NAME
    ]
];

/*
|--------------------------------------------------------------------------
| Future Schemas
|--------------------------------------------------------------------------
|
| WebApplication
| FAQ
| Breadcrumb
| Article
|
*/

foreach ($schema as $item) {
    echo '<script type="application/ld+json">';
    echo json_encode(
        $item,
        JSON_UNESCAPED_SLASHES |
        JSON_UNESCAPED_UNICODE |
        JSON_PRETTY_PRINT
    );
    echo '</script>' . PHP_EOL;
}