<?php
/**
 * Vortexsoft Innovations — Dynamic XML Sitemap (served via /sitemap.xml)
 * Combines canonical static pages, all canonical service divisions,
 * live active jobs from DB/cache, and live published blog posts.
 */

require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/articles_data.php';

if (!headers_sent()) {
    header('Content-Type: application/xml; charset=UTF-8');
    header('Cache-Control: public, max-age=1800, stale-while-revalidate=3600');
    header('X-Robots-Tag: noindex, follow');
}

$base = PRIMARY_COM_URL;
$today = date('Y-m-d');
$urls = [];
$seen = [];

$add_url = function (string $loc, string $lastmod, string $changefreq, string $priority) use (&$urls, &$seen) {
    if (isset($seen[$loc])) {
        return;
    }
    $seen[$loc] = true;
    $urls[] = [
        'loc'        => $loc,
        'lastmod'    => $lastmod,
        'changefreq' => $changefreq,
        'priority'   => $priority,
    ];
};

// 1. Primary Canonical Pages (excluding any 301-redirect aliases)
$add_url($base . '/', $today, 'daily', '1.0');
$add_url($base . '/service.php', $today, 'weekly', '0.95');
$add_url($base . '/careers.php', $today, 'daily', '0.95');
$add_url($base . '/about.php', '2026-12-01', 'weekly', '0.9');
$add_url($base . '/contact.php', '2026-12-01', 'weekly', '0.9');
$add_url($base . '/blog.php', $today, 'daily', '0.9');
$add_url($base . '/faq.php', '2026-12-01', 'weekly', '0.85');
$add_url($base . '/privacy.php', '2026-12-01', 'monthly', '0.6');
$add_url($base . '/terms.php', '2026-12-01', 'monthly', '0.6');

// 2. Canonical Service Directories (priority map for flagship hubs)
$priority_services = [
    'title-settlement'          => '0.95',
    'software-solutions'        => '0.9',
    'health-care-services'      => '0.9',
    'data-annotation-services'  => '0.9',
    'publishing-services'       => '0.85',
    'real-estate-services'      => '0.85',
    'accounting-services'       => '0.85',
    'medical-billing-services'  => '0.85',
    'medical-coding-services'   => '0.85',
    'lease-abstraction-services'=> '0.85',
    'mortgage-escrow'           => '0.85',
    'data-analytics-as-a-service'=> '0.8',
    'image-annotation-services' => '0.8',
    'video-annotation-services' => '0.8',
    'audio-annotation-services' => '0.8',
    'text-annotation-services'  => '0.8',
];
$excluded_dirs = [
    'admin', 'api', 'assets', 'backups', 'config', 'database', 'includes', 'uploads', 'scratch',
    // Redirected directories excluded from sitemap so Google sees zero 301s
    'about', 'career', 'careers', 'contact', 'service', 'faq', 'privacy', 'privacy-policy', 'terms',
    'data-annotation-servic'
];

foreach (glob(__DIR__ . '/*/index.php') as $indexFile) {
    $dir = basename(dirname($indexFile));
    if (in_array($dir, $excluded_dirs, true)) {
        continue;
    }
    $prio = $priority_services[$dir] ?? '0.75';
    $dirMod = date('Y-m-d', @filemtime($indexFile) ?: time());
    $add_url($base . '/' . $dir . '/', $dirMod, 'monthly', $prio);
}

// 3. Live Active Jobs from DB (with cache/fallback)
$job_entries = [];
$db = getDB();
if ($db) {
    try {
        $stmt = $db->query("SELECT id, updated_at, created_at FROM jobs WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $ts = strtotime($r['updated_at'] ?: $r['created_at'] ?: 'now');
            $job_entries[] = ['id' => (int)$r['id'], 'lastmod' => date('Y-m-d', $ts ?: time())];
        }
    } catch (Throwable $e) {}
}
if (empty($job_entries) && file_exists(__DIR__ . '/config/jobs_cache.json')) {
    $cachedJobs = @json_decode(@file_get_contents(__DIR__ . '/config/jobs_cache.json'), true);
    if (is_array($cachedJobs)) {
        foreach ($cachedJobs as $cj) {
            if (!empty($cj['id'])) {
                $job_entries[] = ['id' => (int)$cj['id'], 'lastmod' => $today];
            }
        }
    }
}
if (empty($job_entries)) {
    for ($jid = 1; $jid <= 31; $jid++) {
        $job_entries[] = ['id' => $jid, 'lastmod' => $today];
    }
}
foreach ($job_entries as $je) {
    $add_url($base . '/careers.php?job=' . $je['id'], $je['lastmod'], 'weekly', '0.9');
}

// 4. Live Published Blog Posts (DB + static articles repository)
$staticArticles = get_vortex_blog_articles();
$blog_entries = [];
if ($db) {
    try {
        $bstmt = $db->query("SELECT slug, updated_at, published_at FROM blog_posts WHERE is_published = 1 ORDER BY published_at DESC");
        foreach ($bstmt->fetchAll(PDO::FETCH_ASSOC) as $br) {
            if (!empty($br['slug'])) {
                $ts = strtotime($br['updated_at'] ?: $br['published_at'] ?: 'now');
                $blog_entries[$br['slug']] = date('Y-m-d', $ts ?: time());
            }
        }
    } catch (Throwable $e) {}
}
foreach ($staticArticles as $slug => $art) {
    if (!isset($blog_entries[$slug])) {
        $ts = strtotime($art['published_at'] ?? 'now');
        $blog_entries[$slug] = date('Y-m-d', $ts ?: time());
    }
}
foreach ($blog_entries as $slug => $lastmod) {
    $add_url($base . '/blog/' . rawurlencode($slug) . '.php', $lastmod, 'monthly', '0.85');
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
    echo '    <lastmod>' . htmlspecialchars($u['lastmod'], ENT_XML1, 'UTF-8') . "</lastmod>\n";
    echo '    <changefreq>' . htmlspecialchars($u['changefreq'], ENT_XML1, 'UTF-8') . "</changefreq>\n";
    echo '    <priority>' . htmlspecialchars($u['priority'], ENT_XML1, 'UTF-8') . "</priority>\n";
    echo "  </url>\n";
}
echo "</urlset>\n";
