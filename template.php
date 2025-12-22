<?php
function slugify_title(string $title): string {
    $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $title));

    return trim($slug, '-');
}

function detect_type(string $title): string {
    $lower = strtolower($title);

    if (str_contains($lower, 'pdf')) {
        return 'ملفات PDF';
    }
    if (str_contains($lower, 'image') || str_contains($lower, 'jpg') || str_contains($lower, 'png') || str_contains($lower, 'webp')) {
        return 'الصور والجرافيك';
    }
    if (str_contains($lower, 'audio') || str_contains($lower, 'mp3') || str_contains($lower, 'wav') || str_contains($lower, 'm4a')) {
        return 'الصوتيات';
    }
    if (str_contains($lower, 'video') || str_contains($lower, 'gif') || str_contains($lower, 'mp4')) {
        return 'الفيديو';
    }
    if (str_contains($lower, 'link') || str_contains($lower, 'short')) {
        return 'الروابط القصيرة';
    }
    if (str_contains($lower, 'crypto') || str_contains($lower, 'token') || str_contains($lower, 'wallet')) {
        return 'التشفير والبلوك تشين';
    }

    return 'عام';
}

function detect_archetype(string $title): string {
    $lower = strtolower($title);

    if (str_contains($lower, 'convert') || str_contains($lower, ' to ') || str_contains($lower, 'converter')) {
        return 'convert';
    }
    if (str_contains($lower, 'calculator')) {
        return 'calculator';
    }
    if (str_contains($lower, 'generator')) {
        return 'generator';
    }
    if (str_contains($lower, 'checker') || str_contains($lower, 'validator') || str_contains($lower, 'viewer')) {
        return 'checker';
    }

    return 'general';
}

function arabic_archetype_label(string $archetype): string {
    return match ($archetype) {
        'convert' => 'تحويلات',
        'calculator' => 'حسابات',
        'generator' => 'مولدات',
        'checker' => 'تحقق وفحص',
        default => 'أداة',
    };
}

function derive_keywords(string $title, string $type): array {
    $words = preg_split('/[^a-z0-9]+/i', strtolower($title));
    $parts = array_filter($words);
    $base = ['أداة', 'مجانية', 'عربية', 'سريعة', $type];

    return array_values(array_unique(array_merge($parts, $base)));
}

function is_placeholder_description(string $description, string $title): bool {
    $template = sprintf(
        'discover the %s page with optimized metadata and clean layout for quick access.',
        strtolower($title)
    );

    return strtolower(trim($description)) === $template;
}

function build_description(string $title, string $description, string $type): string {
    if (trim($description) !== '' && !is_placeholder_description($description, $title)) {
        return $description;
    }

    $archetype = detect_archetype($title);
    $action = match ($archetype) {
        'convert' => 'تحويل متقدم مع الحفاظ على الجودة',
        'calculator' => 'حساب دقيق مع نتائج فورية',
        'generator' => 'إنشاء سريع مع قوالب جاهزة',
        'checker' => 'فحص شامل مع تنبيهات واضحة',
        default => 'أداة جاهزة للعمل',
    };

    return sprintf('%s: %s لفئة %s مع تحسينات SEO وروابط جاهزة للفهرسة.', $title, $action, $type);
}

function build_meta(string $title, string $description, string $preferred_slug): array {
    $slug_from_title = slugify_title($title);
    $slug = $slug_from_title !== '' ? $slug_from_title : $preferred_slug;

    if ($slug === '') {
        $slug = 'index';
    }

    $host = $_SERVER['HTTP_HOST'] ?? 'example.com';
    $is_https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $scheme = $is_https ? 'https' : 'http';
    $canonical = sprintf('%s://%s/%s.php', $scheme, $host, $slug);
    $keywords = implode(', ', derive_keywords($title, detect_type($title)));

    return compact('slug', 'canonical', 'keywords', 'scheme', 'host');
}

function humanize_slug(string $slug): string {
    $parts = array_filter(explode('-', strtolower($slug)));

    return implode(' ', array_map(fn($part) => ucfirst($part), $parts));
}

function should_ignore_tool(string $slug): bool {
    $ignored = ['template', 'site-layout', 'style', 'index', 'generate'];

    return in_array($slug, $ignored, true);
}

function collect_tool_pages(): array {
    $tools = [];
    foreach (glob(__DIR__ . '/*.php') as $file) {
        $slug = preg_replace('/\.php$/', '', basename($file));
        if (should_ignore_tool($slug)) {
            continue;
        }

        $title = humanize_slug($slug);
        $type = detect_type($title);
        $archetype = arabic_archetype_label(detect_archetype($title));
        $description = build_description($title, '', $type);

        $tools[] = [
            'slug' => $slug,
            'title' => $title,
            'path' => '/' . $slug . '.php',
            'type' => $type,
            'archetype' => $archetype,
            'description' => $description,
        ];
    }

    usort($tools, fn($a, $b) => strcmp($a['title'], $b['title']));

    return $tools;
}

function render_page($title, $description) {
    $current_slug = basename($_SERVER['PHP_SELF'], '.php');
    $type = detect_type($title);
    $page_description = build_description($title, $description, $type);
    $meta = build_meta($title, $page_description, $current_slug);
    $archetype = arabic_archetype_label(detect_archetype($title));
    $is_listing = in_array($current_slug, ['all-tools', 'categories'], true);
    $tools = $is_listing ? collect_tool_pages() : [];
    ?>
<!doctype html>
<html lang="ar" dir="rtl">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($title); ?> | منصة شاملة</title>
  <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>" />
  <meta name="keywords" content="<?php echo htmlspecialchars($meta['keywords']); ?>" />
  <link rel="canonical" href="<?php echo $meta['canonical']; ?>" />
    <meta property="og:title" content="<?php echo htmlspecialchars($title); ?>" />
    <meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>" />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo $meta['canonical']; ?>" />
    <meta name="twitter:card" content="summary" />
    <meta name="twitter:title" content="<?php echo htmlspecialchars($title); ?>" />
    <meta name="twitter:description" content="<?php echo htmlspecialchars($page_description); ?>" />
    <script type="application/ld+json">
      <?php echo json_encode([
          '@context' => 'https://schema.org',
          '@type' => 'WebPage',
          'name' => $title,
          'description' => $page_description,
          'url' => $meta['canonical'],
          'breadcrumb' => [
              '@type' => 'BreadcrumbList',
              'itemListElement' => [
                  ['@type' => 'ListItem', 'position' => 1, 'name' => 'الرئيسية', 'item' => sprintf('%s://%s/index.php', $meta['scheme'], $meta['host'])],
                  ['@type' => 'ListItem', 'position' => 2, 'name' => $title, 'item' => $meta['canonical']],
              ],
          ],
      ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT); ?>
    </script>
    <meta name="robots" content="index, follow" />
    <link rel="stylesheet" href="style.css" />
  </head>
<body class="page-body">
  <header class="site-header">
    <div class="logo">منصة شاملة</div>
    <nav class="nav">
      <a href="/index.php">الرئيسية</a>
      <a href="/all-tools.php">كل الأدوات</a>
      <a href="/categories.php">الفئات</a>
      <a href="/new-tools.php">الجديد</a>
      <a href="/popular-tools.php">الأكثر استخدامًا</a>
      <a href="/api-developers.php">واجهة API</a>
      <a href="/login.php">تسجيل دخول</a>
      <a class="primary" href="/register.php">إنشاء حساب</a>
    </nav>
  </header>

  <main class="content" itemscope itemtype="https://schema.org/WebPage">
    <div class="breadcrumbs" aria-label="Breadcrumb">
      <a href="/index.php">الرئيسية</a>
      <span aria-hidden="true">›</span>
      <span itemprop="name"><?php echo htmlspecialchars($title); ?></span>
    </div>

    <section class="hero">
    <p class="eyebrow">سريعة · آمنة · جاهزة للفهرسة</p>
    <h1 itemprop="headline"><?php echo htmlspecialchars($title); ?></h1>
    <p class="lede" itemprop="description"><?php echo htmlspecialchars($page_description); ?></p>
    <p class="lede subtle">الفئة: <?php echo htmlspecialchars($type); ?> · النوع: <?php echo htmlspecialchars($archetype); ?></p>
      <div class="hero-actions">
        <a class="button" href="#start">ابدأ الآن</a>
        <a class="button secondary" href="/contact.php">تواصل مع الدعم</a>
      </div>
    </section>

    <?php if ($is_listing && $meta['slug'] === 'all-tools'): ?>
      <section class="section tools-intro" id="start">
        <div class="section-header">
          <p class="eyebrow">كل الصفحات في مكان واحد</p>
          <h2>استكشف أدوات الموقع</h2>
          <p class="muted">تم ترتيب جميع الصفحات في شبكة واضحة حسب الفئة مع روابط مباشرة لكل أداة.</p>
        </div>
        <div class="tool-grid">
          <?php foreach ($tools as $tool): ?>
            <article class="tool-card">
              <div class="tool-meta">
                <span class="chip"><?php echo htmlspecialchars($tool['type']); ?></span>
                <span class="chip soft"><?php echo htmlspecialchars($tool['archetype']); ?></span>
              </div>
              <h3><a href="<?php echo htmlspecialchars($tool['path']); ?>"><?php echo htmlspecialchars($tool['title']); ?></a></h3>
              <p class="muted"><?php echo htmlspecialchars($tool['description']); ?></p>
              <div class="chip-row">
                <span class="chip"><?php echo htmlspecialchars($tool['slug']); ?>.php</span>
                <span class="chip">جاهز للاستخدام</span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <?php if ($is_listing && $meta['slug'] === 'categories'): ?>
      <?php
        $grouped = [];
        foreach ($tools as $tool) {
            $grouped[$tool['type']][] = $tool;
        }
        ksort($grouped);
      ?>
      <section class="section category-index" id="start">
        <div class="section-header">
          <p class="eyebrow">فئات الأدوات</p>
          <h2>تصفح حسب نوع المحتوى</h2>
          <p class="muted">كل فئة تعرض روابط مباشرة لبدء العمل فورًا.</p>
        </div>
        <div class="category-grid">
          <?php foreach ($grouped as $type => $items): ?>
            <article class="category-card">
              <header>
                <span class="chip"><?php echo htmlspecialchars($type); ?></span>
                <span class="badge"><?php echo count($items); ?> أداة</span>
              </header>
              <ul>
                <?php foreach (array_slice($items, 0, 6) as $tool): ?>
                  <li><a href="<?php echo htmlspecialchars($tool['path']); ?>"><?php echo htmlspecialchars($tool['title']); ?></a></li>
                <?php endforeach; ?>
              </ul>
              <?php if (count($items) > 6): ?>
                <p class="muted">و<?php echo count($items) - 6; ?> أداة أخرى في هذه الفئة.</p>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>

    <?php if (!$is_listing): ?>
      <?php
        $steps = match (detect_archetype($title)) {
            'convert' => ['ارفع الملف أو الصق الرابط.', 'اختر الإعدادات الموصى بها للجودة.', 'ابدأ التحويل واحصل على النتيجة فورًا.'],
            'calculator' => ['أدخل المعطيات المطلوبة.', 'راجع النتائج الفورية.', 'نزّل الملخص أو شاركه.'],
            'generator' => ['أدخل النص أو البيانات.', 'خصص الخيارات.', 'انسخ أو نزّل المخرجات.'],
            'checker' => ['أدخل البيانات للتحقق.', 'شغّل الفحص واحصل على تنبيهات.', 'صدّر أو شارك التقرير.'],
            default => ['أدخل البيانات.', 'استعرض الخيارات.', 'ابدأ الآن.'],
        };
        $benefits = [
            'محتوى عربي محسّن لمحركات البحث.',
            'روابط قانونية واضحة وقابلة للفهرسة.',
            'تصميم خفيف يعمل بدون إضافات.',
            'أزرار دعوة للفعل واضحة وسريعة.',
        ];
      ?>
      <section class="section info-grid" id="start">
        <div>
          <p class="eyebrow">تفاصيل الأداة</p>
          <h2><?php echo htmlspecialchars($title); ?></h2>
          <p class="muted"><?php echo htmlspecialchars($page_description); ?></p>
          <ul class="bullet-list">
            <?php foreach ($benefits as $benefit): ?>
              <li><?php echo htmlspecialchars($benefit); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="card">
          <h3>خطوات الاستخدام</h3>
          <ol class="step-list">
            <?php foreach ($steps as $step): ?>
              <li><?php echo htmlspecialchars($step); ?></li>
            <?php endforeach; ?>
          </ol>
          <a class="button" href="/register.php">ابدأ مجانًا</a>
        </div>
      </section>
    <?php endif; ?>

    <section class="section cta">
      <div>
        <p class="eyebrow">ابدأ في ثوانٍ</p>
        <h2>لا حاجة للتثبيت أو الحساب</h2>
        <p class="muted">يعمل كل شيء مباشرة عبر المتصفح مع تجربة مهيأة لتحسين محركات البحث.</p>
      </div>
      <div class="cta-actions">
        <a class="button" href="/register.php">إنشاء حساب مجاني</a>
        <a class="button secondary" href="/contact.php">التحدث مع الدعم</a>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-grid">
      <div>
        <h3>منصة شاملة</h3>
        <p>مجموعة أدوات متكاملة بدون مجلدات، مصممة للسرعة والفهرسة السهلة.</p>
      </div>
      <div>
        <h4>التنقل</h4>
        <ul>
          <li><a href="/index.php">الرئيسية</a></li>
          <li><a href="/all-tools.php">كل الأدوات</a></li>
          <li><a href="/categories.php">الفئات</a></li>
          <li><a href="/contact.php">تواصل</a></li>
        </ul>
      </div>
      <div>
        <h4>الدعم</h4>
        <ul>
          <li><a href="/faq.php">الأسئلة الشائعة</a></li>
          <li><a href="/status.php">الحالة</a></li>
          <li><a href="/privacy-policy.php">الخصوصية</a></li>
          <li><a href="/terms-of-service.php">الشروط</a></li>
        </ul>
      </div>
    </div>
    <p class="copyright">© <?php echo date('Y'); ?> منصة شاملة. جميع الحقوق محفوظة.</p>
  </footer>
</body>
</html>
<?php }
?>
