<?php
/**
 * Vortexsoft Innovations — Dynamic Google for Jobs XML Sitemap (served via /jobs-sitemap.xml)
 */

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';

if (!headers_sent()) {
    header('Content-Type: application/xml; charset=UTF-8');
    header('Cache-Control: public, max-age=1800, stale-while-revalidate=3600');
    header('X-Robots-Tag: noindex, follow');
}

$base = PRIMARY_COM_URL;
$today = date('Y-m-d');
$job_rows = [];

$db = getDB();
if ($db) {
    try {
        $stmt = $db->query("SELECT id, title, updated_at, created_at FROM jobs WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
        $job_rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (Throwable $e) {}
}

if (empty($job_rows) && file_exists(__DIR__ . '/config/jobs_cache.json')) {
    $cached = @json_decode(@file_get_contents(__DIR__ . '/config/jobs_cache.json'), true);
    if (is_array($cached)) {
        foreach ($cached as $c) {
            if (!empty($c['id'])) {
                $job_rows[] = ['id' => (int)$c['id'], 'title' => $c['title'] ?? '', 'updated_at' => $today];
            }
        }
    }
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
echo "  <url>\n";
echo '    <loc>' . $base . "/careers.php</loc>\n";
echo '    <lastmod>' . $today . "</lastmod>\n";
echo "    <changefreq>daily</changefreq>\n";
echo "    <priority>1.0</priority>\n";
echo "  </url>\n";

if (!empty($job_rows)) {
    foreach ($job_rows as $r) {
        $ts = strtotime($r['updated_at'] ?? $r['created_at'] ?? 'now');
        $lm = date('Y-m-d', $ts ?: time());
        echo "  <url>\n";
        echo '    <loc>' . $base . '/careers.php?job=' . (int)$r['id'] . "</loc>\n";
        echo '    <lastmod>' . $lm . "</lastmod>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>0.95</priority>\n";
        echo "  </url>\n";
    }
} else {
    for ($i = 1; $i <= 31; $i++) {
        echo "  <url>\n";
        echo '    <loc>' . $base . '/careers.php?job=' . $i . "</loc>\n";
        echo '    <lastmod>' . $today . "</lastmod>\n";
        echo "    <changefreq>weekly</changefreq>\n";
        echo "    <priority>0.95</priority>\n";
        echo "  </url>\n";
    }
}
echo "</urlset>\n";
