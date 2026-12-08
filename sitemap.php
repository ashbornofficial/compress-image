<?php
require_once __DIR__ . '/includes/config.php';

header('Content-Type: application/xml; charset=UTF-8');

$urls = [
    '/',

    // Image Tools
    '/resize-image',
    '/resize-image-to-kb',
    '/image-size-increaser',
    '/crop-image',
    '/convert-image',
    '/image-to-pdf',
    '/merge-images',
    '/rotate-image',
    '/all-tools',

    // Static Pages
    '/about-us',
    '/contact-us',
    '/privacy-policy',
    '/disclaimer',
    '/terms-and-conditions',
];

echo '<?xml version="1.0" encoding="UTF-8"?>';
?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">

<?php foreach ($urls as $page): ?>
<url>
    <loc><?= htmlspecialchars(rtrim(SITE_URL, '/') . $page, ENT_QUOTES, 'UTF-8'); ?></loc>
    <changefreq>weekly</changefreq>
    <priority><?= $page === '/' ? '1.0' : '0.8'; ?></priority>
</url>
<?php endforeach; ?>

</urlset>