<?php
function site_header(string $active = 'home', string $page_title = 'منصة شاملة | الموقع المتكامل', string $page_description = 'منصة عربية متكاملة تربط أدوات التحويل، التحليلات، والروابط الذكية في تجربة واحدة.'):
    void {
?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($page_title); ?></title>
  <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>" />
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
