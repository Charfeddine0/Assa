<?php
function derive_keywords(string $title, array $keywords): array {
    if ($keywords) {
        return $keywords;
    }

    $words = preg_split('/[^a-z0-9]+/i', strtolower($title));
    $parts = array_filter($words);
    $base = ['online', 'tool', 'converter', 'free', 'secure'];

    return array_values(array_unique(array_merge($parts, $base)));
}

function build_meta(string $title, string $description, array $keywords): array {
    $slug = strtolower(preg_replace('/[^a-z0-9]+/', '-', $title));
    $slug = trim($slug, '-');
    $page_path = $slug === 'home' ? '' : $slug;
    $canonical = 'https://example.com/' . $page_path;
    $keyword_list = derive_keywords($title, $keywords);
    $keywords_content = htmlspecialchars(implode(', ', $keyword_list));

    return compact('slug', 'page_path', 'canonical', 'keyword_list', 'keywords_content');
}

function is_placeholder_description(string $description, string $title): bool {
    $template = sprintf('discover the %s page with optimized metadata and clean layout for quick access.', strtolower($title));
    return strtolower(trim($description)) === $template;
}

function normalize_title_from_slug(): string {
    $script = basename($_SERVER['SCRIPT_NAME'] ?? '');
    $slug = strtolower(preg_replace('/\.php$/', '', $script));
    if (!$slug) {
        return 'Home';
    }

    $parts = array_filter(explode('-', $slug));
    $title = implode(' ', array_map(fn($p) => ucfirst($p), $parts));

    return $title ?: 'Home';
}

function detect_type(string $title): string {
    $lower = strtolower($title);
    if (str_contains($lower, 'pdf')) {
        return 'ملفات PDF';
    }
    if (str_contains($lower, 'image') || str_contains($lower, 'jpg') || str_contains($lower, 'png')) {
        return 'الصور والجرافيك';
    }
    if (str_contains($lower, 'audio') || str_contains($lower, 'mp3') || str_contains($lower, 'wav')) {
        return 'الصوتيات';
    }
    if (str_contains($lower, 'video') || str_contains($lower, 'gif') || str_contains($lower, 'mp4')) {
        return 'الفيديو';
    }
    if (str_contains($lower, 'link') || str_contains($lower, 'short')) {
        return 'الروابط القصيرة والروابط الذكية';
    }
    if (str_contains($lower, 'crypto') || str_contains($lower, 'token') || str_contains($lower, 'wallet')) {
        return 'التشفير والبلوك تشين';
    }

    return 'عام';
}

function build_description(string $title, string $description, string $type): string {
    if (trim($description) !== '' && !is_placeholder_description($description, $title)) {
        return $description;
    }

    $action = str_contains(strtolower($title), 'converter') || str_contains(strtolower($title), 'to ')
        ? 'تحويل'
        : 'تشغيل';

    return sprintf(
        '%s: أداة %s متخصصة لفئة %s مع وصف عربي غني، مخطط WebPage، وروابط جاهزة لنتائج البحث.',
        $title,
        $action,
        $type
    );
}

function section_content(string $title): array {
    $type = detect_type($title);

    $verb = str_contains(strtolower($title), 'convert') || str_contains(strtolower($title), 'to ')
        ? 'حوّل'
        : 'استخدم';
    $subject = $type === 'عام' ? 'الأداة' : $type;
    $hero_copy = sprintf('%s %s بثلاث خطوات مع محتوى جاهز للفهرسة باللغة العربية.', $verb, $subject);

    return [
        'type' => $type,
        'hero_copy' => $hero_copy,
        'benefits' => [
            'تحسينات SEO مضمنة مع بيانات منظمة ووسوم كاملة.',
            'تجربة مستخدم سريعة الاستجابة مع أزرار واضحة ودعوات فعل قوية.',
            'حماية الخصوصية وعدم تخزين الملفات في الخادم.',
            'أداء ثابت مع قياسات زمن تحميل وجاهزية مرتفعة.',
        ],
        'steps' => [
            'اختر الملف أو الصق الرابط حسب نوع الأداة.',
            'اضبط الإعدادات المقترحة لتحصل على أفضل جودة.',
            'ابدأ التحويل أو الفحص واستلم النتيجة فورًا.',
        ],
        'faqs' => [
            ['question' => 'هل هذه الأداة مجانية بالكامل؟', 'answer' => 'نعم، يمكنك استخدامها دون تسجيل دخول، مع تحسينات SEO لجعل الروابط قابلة للفهرسة.'],
            ['question' => 'هل أحتاج إلى تثبيت أي برامج؟', 'answer' => 'لا، يعمل كل شيء في المتصفح مع تجربة محسنة وواجهة عربية.'],
            ['question' => 'ما الذي يميز هذه الصفحة؟', 'answer' => 'تم ضبطها لتكون صفحة هبوط خفيفة الوزن مع محتوى غني يساعد على الترتيب في نتائج البحث.'],
        ],
        'use_cases' => [
            sprintf('إدارة %s بواجهة عربية توفر وضوح الخطوات ومؤشرات نجاح فورية.', $title),
            sprintf('تهيئة %s بوسوم Open Graph وبيانات منظمة لتعزيز الظهور في محركات البحث.', $title),
            sprintf('تجربة سلسة على الهواتف والحواسيب لضمان إتمام %s دون تعقيد.', $title),
        ],
        'seo_points' => [
            sprintf('وصف محسّن يذكر %s بوضوح مع إبراز القيمة الأساسية.', $title),
            sprintf('رابط قانوني (Canonical) مخصص لصفحة %s مع كلمات مفتاحية ذات صلة.', $title),
            'مخطط WebPage جاهز بصيغة JSON-LD لتقوية النتائج المنسّقة.',
            'توازن ألوان وتباين مرتفع يحسن وقت البقاء ويقلل الارتداد.',
        ],
    ];
}

function render_page($title, $description, $keywords = []) {
    if (trim((string) $title) === '') {
        $title = normalize_title_from_slug();
    }
    $content = section_content($title);
    $page_description = build_description($title, $description, $content['type']);
    $meta = build_meta($title, $page_description, $keywords);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?php echo htmlspecialchars($title); ?> | Tool Suite</title>
  <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>" />
  <meta name="keywords" content="<?php echo $meta['keywords_content']; ?>" />
  <link rel="canonical" href="<?php echo $meta['canonical']; ?>" />
  <meta property="og:title" content="<?php echo htmlspecialchars($title); ?>" />
  <meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="<?php echo $meta['canonical']; ?>" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="robots" content="index, follow" />
  <link rel="stylesheet" href="style.css" />
  <script type="application/ld+json">
  {
    "@context": "https://schema.org",
    "@type": "WebPage",
    "name": "<?php echo htmlspecialchars($title); ?>",
    "description": "<?php echo htmlspecialchars($page_description); ?>",
    "url": "<?php echo $meta['canonical']; ?>"
  }
  </script>
</head>
<body>
  <header class="site-header">
    <div class="logo">Tool Suite</div>
    <nav class="nav">
      <a href="/home.php">Home</a>
      <a href="/all-tools.php">All Tools</a>
      <a href="/categories.php">Categories</a>
      <a href="/new-tools.php">New</a>
      <a href="/popular-tools.php">Popular</a>
      <a href="/api-developers.php">API</a>
      <a href="/login.php">Login</a>
      <a class="primary" href="/register.php">Register</a>
    </nav>
  </header>

  <main class="content" itemscope itemtype="https://schema.org/WebPage">
    <div class="breadcrumbs" aria-label="Breadcrumb">
      <a href="/home.php">Home</a>
      <span aria-hidden="true">›</span>
      <span itemprop="name"><?php echo htmlspecialchars($title); ?></span>
    </div>

    <section class="hero">
      <p class="eyebrow">سريعة · آمنة · جاهزة للفهرسة</p>
      <h1 itemprop="headline"><?php echo htmlspecialchars($title); ?></h1>
      <p class="lede" itemprop="description"><?php echo htmlspecialchars($page_description); ?></p>
      <p class="lede subtle"><?php echo htmlspecialchars($content['hero_copy']); ?></p>
      <div class="hero-actions">
        <a class="button" href="#start">ابدأ الآن</a>
        <a class="button secondary" href="/contact.php">هل تحتاج مساعدة؟</a>
      </div>
      <?php if ($title === 'Home'): ?>
      <div class="hero-meta">
        <div class="badge">+150 أداة جاهزة</div>
        <div class="badge">بدون مجلدات أو تعقيد</div>
        <div class="badge">تحسين SEO تلقائي</div>
      </div>
      <?php endif; ?>
    </section>

    <?php if ($title === 'Home'): ?>
      <section class="section feature-slab" id="start">
        <div class="slab-header">
          <div>
            <p class="eyebrow">منزلك لكل المحولات</p>
            <h2>أدوات مميزة بنقرة واحدة</h2>
            <p class="muted">اختر أداة، ارفع الملف أو الصق الرابط، واحصل على النتيجة فورًا مع روابط قصيرة جاهزة للمشاركة.</p>
          </div>
          <div class="stat-wrap">
            <div class="stat">
              <span class="stat-number">99.9%</span>
              <span class="stat-label">جاهزية مستمرة</span>
            </div>
            <div class="stat">
              <span class="stat-number">3 خطوات</span>
              <span class="stat-label">لإنجاز أي تحويل</span>
            </div>
          </div>
        </div>
        <div class="featured-grid">
          <article class="card accent">
            <h3>تحويل PDF</h3>
            <p>دمج، تقسيم، ضغط، أو تحويل بين Word, Excel, JPG خلال ثوانٍ.</p>
            <div class="chip-row">
              <span class="chip">pdf-to-word.php</span>
              <span class="chip">merge-pdf.php</span>
              <span class="chip">compress-pdf.php</span>
            </div>
          </article>
          <article class="card">
            <h3>تحويل الصور</h3>
            <p>WebP, PNG, JPG مع دعم الحجم، القص، وإزالة الخلفية.</p>
            <div class="chip-row">
              <span class="chip">png-to-jpg.php</span>
              <span class="chip">background-remover.php</span>
              <span class="chip">resize-image.php</span>
            </div>
          </article>
          <article class="card">
            <h3>الصوت والفيديو</h3>
            <p>حوّل، اضغط، أو استخرج الصوت مع دعم السرعة والترجمة.</p>
            <div class="chip-row">
              <span class="chip">mp4-converter.php</span>
              <span class="chip">audio-to-text.php</span>
              <span class="chip">compress-video.php</span>
            </div>
          </article>
        </div>
      </section>

      <section class="section value-grid" aria-label="Highlights">
        <div class="value-card">
          <p class="eyebrow">قابلية الفهرسة</p>
          <h3>معايير SEO جاهزة</h3>
          <p>روابط ثابتة، مخطط بيانات منظمة، وعناوين وأوصاف محسنة لكل صفحة.</p>
        </div>
        <div class="value-card">
          <p class="eyebrow">أداء</p>
          <h3>سرعة تحميل عالية</h3>
          <p>تصميم خفيف يعتمد على CSS فقط دون مكتبات خارجية أو طلبات إضافية.</p>
        </div>
        <div class="value-card">
          <p class="eyebrow">تجربة</p>
          <h3>واجهة عربية حديثة</h3>
          <p>بطاقات واضحة، تباين مرتفع، وأزرار دعوة للفعل تدعم العمل السريع.</p>
        </div>
      </section>

      <section class="section trust-belt" aria-label="Trust">
        <div class="belt">
          <span class="badge soft">+150 أداة</span>
          <span class="badge soft">بدون تسجيل</span>
          <span class="badge soft">حماية بيانات</span>
          <span class="badge soft">أداء 99.9%</span>
        </div>
      </section>
    <?php endif; ?>

    <?php if ($title !== 'Home'): ?>
      <section class="section info-grid" id="start">
        <div>
          <p class="eyebrow">تفاصيل الأداة</p>
          <h2><?php echo htmlspecialchars($title); ?></h2>
          <p class="muted">أداة متخصصة لفئة <?php echo htmlspecialchars($content['type']); ?> مع محتوى جاهز للفهرسة وتحسين تجربة الزوار.</p>
          <ul class="bullet-list">
            <?php foreach ($content['benefits'] as $benefit): ?>
              <li><?php echo htmlspecialchars($benefit); ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
        <div class="card">
          <h3>خطوات الاستخدام</h3>
          <ol class="step-list">
            <?php foreach ($content['steps'] as $step): ?>
              <li><?php echo htmlspecialchars($step); ?></li>
            <?php endforeach; ?>
          </ol>
          <a class="button" href="/register.php">ابدأ مجانًا</a>
        </div>
      </section>

      <section class="section use-case-grid" aria-label="حالات الاستخدام">
        <div class="section-header">
          <p class="eyebrow">محتوى ديناميكي</p>
          <h2><?php echo htmlspecialchars($title); ?> في سيناريوهات حقيقية</h2>
          <p class="muted">تم توليد هذه الفقرات تلقائيًا بناءً على اسم الصفحة لتلائم نية البحث والمستخدم.</p>
        </div>
        <div class="case-grid">
          <?php foreach ($content['use_cases'] as $case): ?>
            <article class="case-card">
              <h3><?php echo htmlspecialchars($title); ?></h3>
              <p><?php echo htmlspecialchars($case); ?></p>
              <div class="tags">
                <span class="chip">SEO</span>
                <span class="chip"><?php echo htmlspecialchars($content['type']); ?></span>
                <span class="chip"><?php echo htmlspecialchars($meta['slug']); ?></span>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="section seo-cta">
        <div>
          <p class="eyebrow">جاهزية SEO</p>
          <h2>صفحة هبوط محسّنة</h2>
          <p>تم تجهيز هذه الصفحة بوسوم Open Graph، بيانات منظمة، وعناوين واضحة تساعد على الظهور في نتائج البحث.</p>
        </div>
        <div class="badge-wrap">
          <?php foreach ($content['seo_points'] as $point): ?>
            <span class="chip"><?php echo htmlspecialchars($point); ?></span>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="section faq" aria-label="الأسئلة الشائعة">
        <div class="section-header">
          <p class="eyebrow">المساعدة</p>
          <h2>الأسئلة الشائعة</h2>
          <p class="muted">إجابات سريعة حول استخدام <?php echo htmlspecialchars($title); ?> وأفضل ممارسات التحويل.</p>
        </div>
        <div class="faq-grid">
          <?php foreach ($content['faqs'] as $item): ?>
            <article class="faq-item">
              <h3><?php echo htmlspecialchars($item['question']); ?></h3>
              <p><?php echo htmlspecialchars($item['answer']); ?></p>
            </article>
          <?php endforeach; ?>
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
        <h3>Tool Suite</h3>
        <p>مجموعة أدوات متكاملة بدون مجلدات، مصممة للسرعة والفهرسة السهلة.</p>
      </div>
      <div>
        <h4>التنقل</h4>
        <ul>
          <li><a href="/home.php">Home</a></li>
          <li><a href="/all-tools.php">All Tools</a></li>
          <li><a href="/categories.php">Categories</a></li>
          <li><a href="/contact.php">Contact</a></li>
        </ul>
      </div>
      <div>
        <h4>الدعم</h4>
        <ul>
          <li><a href="/faq.php">FAQ</a></li>
          <li><a href="/status.php">Status</a></li>
          <li><a href="/privacy-policy.php">Privacy Policy</a></li>
          <li><a href="/terms-of-service.php">Terms</a></li>
        </ul>
      </div>
    </div>
    <p class="copyright">© <?php echo date('Y'); ?> Tool Suite. جميع الحقوق محفوظة.</p>
  </footer>
</body>
</html>
<?php }
