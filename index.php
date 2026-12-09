<?php
// ===== OG/SEO แบบไดนามิก: ถ้าเปิดผลงานเฉพาะชิ้น (?w=ID หรือ /work/ID) ให้โชว์ชื่อ+รูปงานนั้นตอนแชร์ =====
$base = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'maywipa.com');
$defTitle = 'เมวิภา หาดกระโทก (Maywipa.am) — นักวิเคราะห์ระบบ & พัฒนาระบบ เว็บไซต์';
$defDesc  = 'เมวิภา หาดกระโทก (Maywipa.am · แอมมี่) เจ้าของ HAY WORKS รับพัฒนาระบบ เว็บไซต์ และเอกสารซอฟต์แวร์ และเพจ Office.Der แชร์ทริก Excel Word & AI · จัดทำคู่มือการใช้งานระบบ (User Manual) เอกสาร/รายงานโครงการ';
$ogTitle = $defTitle; $ogDesc = $defDesc;
$ogImage = $base . '/uploads/img-am.png';
$ogUrl   = $base . '/';
$reqUri  = $_SERVER['REQUEST_URI'] ?? '';
$isWorkPath = (bool) preg_match('#/work/\d+#', $reqUri);

$wid = 0;
if (isset($_GET['w'])) $wid = (int) $_GET['w'];
elseif (preg_match('#/work/(\d+)#', $reqUri, $m)) $wid = (int) $m[1];

if ($wid > 0) {
    try {
        require_once __DIR__ . '/db.php';
        $pdo = db(true);
        $st = $pdo->prepare('SELECT title, description FROM works WHERE id=?');
        $st->execute([$wid]);
        if ($w = $st->fetch()) {
            $ogTitle = $w['title'] . ' · ผลงาน Maywipa.am';
            $d = trim(preg_replace('/\s+/', ' ', (string) $w['description']));
            if ($d !== '') $ogDesc = mb_substr($d, 0, 160);
            $st2 = $pdo->prepare("SELECT url FROM work_images WHERE work_id=? AND url<>'' ORDER BY sort_order, id LIMIT 1");
            $st2->execute([$wid]);
            if ($u = $st2->fetchColumn()) $ogImage = $base . '/' . ltrim($u, '/');
            $ogUrl = $base . '/work/' . $wid;
        }
    } catch (Throwable $e) { /* ใช้ค่า default */ }
}
$h = fn($s) => htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
?><!DOCTYPE html>
<html lang="th">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="google-site-verification" content="K-gxpQrPeUPI8zc-wmbaASYZLw2G6490fvSlG4UifFo" />
<link rel="icon" type="image/png" href="favicon.png">
<link rel="apple-touch-icon" href="favicon.png">
<?php if ($isWorkPath): ?><base href="<?= $h($base) ?>/"><?php endif; ?>

<!-- ===== SEO ===== -->
<title><?= $h($ogTitle) ?></title>
<meta name="description" content="<?= $h($ogDesc) ?>">
<meta name="keywords" content="เมวิภา หาดกระโทก, เมวิภา, Maywipa.am, Maywipa Ammy, แอมมี่, Office.Der, แชร์ทริก Excel Word AI, HAY WORKS, HAY WORKS TIME, รับพัฒนาระบบ เอกสารซอฟต์แวร์,รับพัฒนาระบบ, รับทำเว็บไซต์, พัฒนาเว็บไซต์และระบบงาน, ดูแลปรับปรุงระบบงาน, รับทำคู่มือการใช้งานระบบ, User Manual, จัดทำเอกสารโครงการ, รายงานโครงการ, เอกสารระบบสารสนเทศ, ให้คำปรึกษา Excel, Word Excel ขั้นสูง, นักวิเคราะห์ข้อมูล, ระบบลงทะเบียนกิจกรรม, LINE OA, portfolio">
<meta name="author" content="เมวิภา หาดกระโทก (Maywipa.am)">
<meta name="robots" content="index, follow">
<link rel="canonical" href="<?= $h($ogUrl) ?>">

<!-- Open Graph (แชร์โซเชียล) -->
<meta property="og:type" content="website">
<meta property="og:title" content="<?= $h($ogTitle) ?>">
<meta property="og:description" content="<?= $h($ogDesc) ?>">
<meta property="og:url" content="<?= $h($ogUrl) ?>">
<meta property="og:image" content="<?= $h($ogImage) ?>">
<meta property="og:locale" content="th_TH">
<meta name="twitter:card" content="summary_large_image">

<!-- ข้อมูลโครงสร้าง (บอก Google ว่าเป็นบุคคล + ชื่อทุกแบบ) -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "Person",
  "name": "เมวิภา หาดกระโทก",
  "alternateName": ["Maywipa.am", "Maywipa Ammy", "แอมมี่", "เมวิภา", "นางสาวเมวิภา หาดกระโทก"],
  "url": "https://maywipa.com/",
  "image": "https://maywipa.com/uploads/img-am.png",
  "jobTitle": "นักวิเคราะห์ข้อมูล และผู้เชี่ยวชาญด้านเอกสารระบบสารสนเทศ",
  "knowsAbout": ["พัฒนาเว็บไซต์และระบบงาน", "ดูแลและปรับปรุงระบบงาน", "จัดทำคู่มือการใช้งานระบบ (User Manual)", "จัดทำเอกสารและรายงานโครงการ", "ให้คำปรึกษา Word และ Excel ขั้นสูง", "การวิเคราะห์ข้อมูล"],
  "sameAs": ["https://www.instagram.com/maywipa.ammy", "https://www.facebook.com/mawipa.ammy", "https://www.tiktok.com/@maywipaammy"],
  "founder": [
    {
      "@type": "Organization",
      "name": "HAY WORKS",
      "alternateName": ["HAY WORKS TIME", "HAYWORKS"],
      "description": "รับพัฒนาระบบ เว็บไซต์ และเอกสารซอฟต์แวร์",
      "url": "https://hayworks.co/",
      "sameAs": ["https://www.instagram.com/hayworkstime/", "https://www.facebook.com/profile.php?id=61581703124840"]
    },
    {
      "@type": "Organization",
      "name": "Office.Der",
      "url": "https://www.tiktok.com/@office.der",
      "sameAs": ["https://www.tiktok.com/@office.der"],
      "description": "แชร์ทริก Excel Word & AI"
    }
  ]
}
</script>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anuphan:wght@400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css?v=<?php echo @filemtime(__DIR__ . '/css/style.css'); ?>">
</head>
<body>
  <div class="page">
    <div class="card">
      <div class="blob"></div>
      <div class="header" id="header">
        <h1 class="name">Maywipa.am</h1>
        <p class="bio">นางสาวเมวิภา หาดกระโทก (แอมมี่) · รับพัฒนาเว็บไซต์และระบบงาน ดูแลปรับปรุงระบบ จัดทำคู่มือการใช้งานระบบ เอกสาร/รายงานโครงการ และให้คำปรึกษา Word/Excel</p>
        <p class="bio">เจ้าของ <a href="https://hayworks.co/" target="_blank" rel="noopener">HAY WORKS</a> | รับพัฒนาระบบ เอกสารซอฟต์แวร์ · <a href="https://www.tiktok.com/@office.der" target="_blank" rel="noopener">Office.Der</a> | แชร์ทริก Excel Word &amp; AI</p>
      </div>
      <div class="tabs" id="tabs"></div>
      <div class="content" id="content"><div class="loading"><span class="ld-dot"></span><span class="ld-dot"></span><span class="ld-dot"></span></div></div>
    </div>
    <div class="footer" id="footer">© 2026 Maywipa.am · Portfolio</div>
  </div>
  <script>window.APP_BASE = '';</script>
  <script src="js/render.js?v=<?php echo @filemtime(__DIR__ . '/js/render.js'); ?>"></script>
</body>
</html>
