<?php
require_once __DIR__ . '/site-layout.php';
site_header('contact', 'منصة شاملة | تواصل معنا', 'تواصل مع فريق المنصة لطلب موقع كامل، دعم فني، أو استشارات تصميم صفحات مخصصة.');
?>
  <section class="page-hero contact-hero">
    <div class="stack gap-sm">
      <span class="pill">الدعم والمبيعات</span>
      <h1>نساعدك في بناء موقع كامل وصفحات جاهزة</h1>
      <p class="lede">أخبرنا بما تريد إنجازه، سواء كان تحويلات معقدة، صفحات هبوط، أو ربطًا مع واجهات API.</p>
      <div class="badge-row">
        <span class="badge">رد خلال 24 ساعة</span>
        <span class="badge">استشارة مجانية</span>
        <span class="badge">لغات متعددة</span>
      </div>
    </div>
    <div class="contact-card">
      <h4>نموذج سريع</h4>
      <form class="contact-form">
        <label>الاسم الكامل
          <input type="text" name="name" placeholder="أدخل اسمك" />
        </label>
        <label>البريد الإلكتروني
          <input type="email" name="email" placeholder="you@example.com" />
        </label>
        <label>ما الذي تريد بناءه؟
          <textarea name="details" rows="4" placeholder="مثال: موقع متكامل مع صفحات تحويل وروابط قصيرة"></textarea>
        </label>
        <div class="hero-actions">
          <button type="submit" class="button">إرسال</button>
          <a class="button secondary" href="mailto:support@example.com">بريد الدعم</a>
        </div>
      </form>
    </div>
  </section>

  <section class="section site-shell">
    <div class="section-heading">
      <p class="eyebrow">طرق التواصل</p>
      <h2>فريقنا مستعد للإجابة</h2>
    </div>
    <div class="info-grid cards-3">
      <article class="card">
        <h3>الدعم الفني</h3>
        <p>حل مشكلات التحويل، حماية الملفات، وضبط الإعدادات.</p>
        <p class="muted">support@example.com</p>
      </article>
      <article class="card">
        <h3>المبيعات</h3>
        <p>خطط الشركات، الصفحات المخصصة، وخدمات الاستضافة.</p>
        <p class="muted">sales@example.com</p>
      </article>
      <article class="card">
        <h3>الشراكات</h3>
        <p>تكامل API، برامج الإحالة، ومشاريع العلامات البيضاء.</p>
        <p class="muted">partners@example.com</p>
      </article>
    </div>
  </section>

  <section class="section site-shell faq">
    <div class="section-heading">
      <p class="eyebrow">أسئلة سريعة</p>
      <h2>كل ما تحتاجه للبدء</h2>
    </div>
    <div class="faq-grid">
      <div class="faq-item">
        <h4>كيف أطلب موقعًا كاملاً؟</h4>
        <p>املأ النموذج أو أرسل تفاصيلك على البريد، وسيتم تحديد خطة وتسليم مبدئي خلال 48 ساعة.</p>
      </div>
      <div class="faq-item">
        <h4>هل يمكن استضافة الملفات محليًا؟</h4>
        <p>نعم، ندعم الاستضافة المحلية والتحويل داخل المتصفح دون رفع البيانات إلى الخادم.</p>
      </div>
      <div class="faq-item">
        <h4>ما هي مدة الدعم؟</h4>
        <p>دعم فني مستمر مع تحديثات مجانية للأدوات والصفحات الأساسية.</p>
      </div>
    </div>
  </section>
<?php site_footer(); ?>
