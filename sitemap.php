<?php
// Sitemap แบบไดนามิก: หน้าแรก + ผลงานทุกชิ้น (/work/<id>) ดึงจากฐานข้อมูลอัตโนมัติ
// เข้าถึงผ่าน /sitemap.xml (rewrite ใน .htaccess) หรือ /sitemap.php ตรงๆ
require __DIR__ . '/db.php';
header('Content-Type: application/xml; charset=utf-8');

$base  = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'maywipa.com');
$today = date('Y-m-d');
$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');

$urls = [['loc' => $base . '/', 'pri' => '1.0', 'freq' => 'weekly']];
try {
    $pdo = db(true);
    $ids = $pdo->query("SELECT id FROM works ORDER BY sort_order,id")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($ids as $id) $urls[] = ['loc' => $base . '/work/' . (int) $id, 'pri' => '0.8', 'freq' => 'monthly'];
} catch (Throwable $e) { /* อย่างน้อยยังมีหน้าแรก */ }

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n";
    echo "    <loc>" . $h($u['loc']) . "</loc>\n";
    echo "    <lastmod>$today</lastmod>\n";
    echo "    <changefreq>{$u['freq']}</changefreq>\n";
    echo "    <priority>{$u['pri']}</priority>\n";
    echo "  </url>\n";
}
echo '</urlset>';
