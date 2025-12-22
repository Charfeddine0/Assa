<?php
function site_header(string $active = 'home', string $page_title = 'منصة شاملة | الموقع المتكامل', string $page_description = 'منصة عربية متكاملة تربط أدوات التحويل، التحليلات، والروابط الذكية في تجربة واحدة.'):
    void {
    $current_slug = basename($_SERVER['PHP_SELF'], '.php');
    $host = $_SERVER['HTTP_HOST'] ?? 'example.com';
    $is_https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $is_https ? 'https' : 'http';
    $canonical = sprintf('%s://%s/%s.php', $scheme, $host, $current_slug);
    $keywords = implode(', ', array_filter(array_unique(array_merge(
        preg_split('/[^a-z0-9\\x{0600}-\\x{06FF}]+/iu', strtolower($page_title)),
        ['موقع متكامل', 'أدوات مجانية', 'منصة شاملة']
    ))));
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>" />
  <meta name="keywords" content="<?php echo htmlspecialchars($keywords); ?>" />
  <link rel="canonical" href="<?php echo $canonical; ?>" />
  <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>" />
  <meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="<?php echo $canonical; ?>" />
  <meta name="twitter:card" content="summary" />
  <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>" />
  <meta name="twitter:description" content="<?php echo htmlspecialchars($page_description); ?>" />
  <script type="application/ld+json">
    <?php echo json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'WebPage',
        'name' => $page_title,
        'description' => $page_description,
        'url' => $canonical,
        'breadcrumb' => [
            '@type' => 'BreadcrumbList',
            'itemListElement' => [
                ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => sprintf('%s://%s/index.php', $scheme, $host)],
                ['@type' => 'ListItem', 'position' => 2, 'name' => $page_title, 'item' => $canonical],
            ],
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>
  </script>
  <meta name="robots" content="index, follow" />
  <link rel="stylesheet" href="style.css" />
</head>
<body class="page-body">
  <header class="site-header landing-header">
    <div class="logo">منصة شاملة</div>
    <nav class="nav">
      <a class="<?php echo $active === 'home' ? 'active' : ''; ?>" href="/index.php">الرئيسية</a>
      <a class="<?php echo $active === 'about' ? 'active' : ''; ?>" href="/about.php">من نحن</a>
      <a class="<?php echo $active === 'services' ? 'active' : ''; ?>" href="/services.php">الخدمات</a>
      <a class="<?php echo $active === 'faq' ? 'active' : ''; ?>" href="/faq.php">الأسئلة</a>
      <a class="<?php echo $active === 'contact' ? 'active primary' : 'primary'; ?>" href="/contact.php">تواصل</a>
    </nav>
  </header>
  <main class="page-wrapper">
<?php
}

function site_footer(): void {
?>
  </main>
  <footer class="footer">
    <div class="site-shell footer-grid">
      <div>
        <h4>منصة شاملة</h4>
        <p class="muted">موقع عربي متكامل يجمع أدوات الإنتاجية، التحويلات، والروابط الذكية في مكان واحد.</p>
      </div>
      <div>
        <h4>الصفحات</h4>
        <ul>
          <li><a href="/index.php">الرئيسية</a></li>
          <li><a href="/about.php">من نحن</a></li>
          <li><a href="/services.php">الخدمات</a></li>
          <li><a href="/faq.php">الأسئلة</a></li>
        </ul>
      </div>
      <div>
        <h4>الدعم</h4>
        <ul>
          <li><a href="/contact.php">تواصل معنا</a></li>
          <li><a href="/privacy-policy.php">سياسة الخصوصية</a></li>
          <li><a href="/terms-of-service.php">الشروط والأحكام</a></li>
        </ul>
      </div>
    </div>
    <p class="muted copyright site-shell">© <?php echo date('Y'); ?> منصة شاملة - موقع عربي متكامل.</p>
  </footer>
</body>
</html>
<?php
}
