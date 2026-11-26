<p align="center">
  <img src=".github/screenshot.png" width="720" alt="الصفحة الرئيسية لمتجر تجريبي بقالب ميزان">
</p>

<h1 align="center">ميزان · Mizan Store</h1>

<p align="center">
  قالب كتل مجاني لمتاجر WooCommerce، صُمّم بالعربية أولًا:<br>
  شروط الشحن ظاهرة، والضريبة قبل الدفع، والتركيز ظاهر في كل خطوة.
</p>

<p align="center">
  <a href="https://bysltan.com/themes/mizan">صفحة القالب</a> ·
  <a href="LICENSE">الرخصة: GPLv2 أو أحدث</a> ·
  الإصدار 0.1.0
</p>

> [!NOTE]
> هذا مستودع خاص. وهذا الملف ومجلدا `.github/` و`tools/` لا تدخل حزمة القالب، فهي مستبعدة بـ`export-ignore` في `.gitattributes`.

## المزايا

- **قالب كتل كامل:** كل قالب وجزء ونمط يُحرَّر من محرر الموقع، ولا صفحة إعدادات.
- **قوالب WooCommerce:** المتجر، والبحث، والمنتج، والسلة، والدفع برأسه وتذييله، وتأكيد الطلب، و«قريبًا».
- **أنماط جاهزة:** 23 نمطًا تظهر في المُدرِج، وتسعة أنماط مخفية تبني بها القوالب صفحاتها.
- **ثلاث نسخ للأسلوب:** داكن ونيلي وحجر، ومعها أنماط كتل للعناوين والمجموعات والقوائم والفواصل والأزرار.
- **عربي أولًا:** خصائص CSS منطقية في كل مكان، فلا ملف `rtl.css` ولا قلب مصطنع للصفحة، وترجمة عربية كاملة.
- **خطّان محليّان:** القاهرة للعناوين والأسعار، والمراعي للقراءة، في ستة ملفات woff2 بلا خدمة خطوط خارجية.
- **متاح للجميع:** روابط النص مسطّرة، والتركيز ظاهر، وكل شيء يعمل بلوحة المفاتيح.
- **بلا تتبّع:** لا إحصاءات، ولا طلبات إلى مواقع أخرى، ولا استيراد لمحتوى تجريبي.
- **يعمل بلا WooCommerce:** مدوّنة وصفحات كاملة، وتظهر أقسام المتجر حين تفعّله.

## المتطلبات

| المتطلب | الإصدار |
|---|---|
| ووردبريس | 7.1 أو أحدث |
| PHP | 7.4 أو أحدث |
| WooCommerce | اختياري، وجُرّب مع 11.3 |

## بنية المجلدات

| المسار | ما فيه |
|---|---|
| `style.css` | ترويسة القالب، وقليل من الأنماط العامة |
| `theme.json` | رموز التصميم: الألوان والخطوط والمسافات وأنماط الكتل |
| `functions.php` | تحميل الأنماط والخطوط، وتسجيل أنماط الكتل وقسم الأنماط |
| `inc/admin-about.php` | صفحة «عن ميزان» تحت «المظهر»، تعريفية بلا إعدادات |
| `templates/` | سبعة عشر قالبًا لووردبريس وWooCommerce |
| `parts/` | الرأس والتذييل، ورأس الدفع وتذييله، والسلة الجانبية |
| `patterns/` | 32 نمطًا، منها 9 مخفية |
| `styles/` | نسخ الأسلوب: `dark` و`nili` و`hajar` |
| `assets/css/blocks/` | أنماط خاصة بكتل بعينها، تُحمَّل حين تظهر الكتلة |
| `assets/fonts/` | القاهرة والمراعي، ومعهما رخصتاهما (SIL OFL 1.1) |
| `assets/images/` | رسوم المنتجات الخطية: الدلّة والفنجان والمبخرة والسدو |
| `languages/` | `mizan-store.pot` والترجمة العربية `ar.po` و`ar.mo` |
| `screenshot.png` | لقطة الدليل، 1200×900 |
| `readme.txt` | ملف القالب في دليل WordPress.org |
| `tools/` | أدوات التطوير، خارج الحزمة |
| `.github/` | صورة هذا الملف، خارج الحزمة |

## التغليف

الحزمة تُبنى من آخر إيداع وحده، فأودِع كل تعديل قبلها.

```bash
mkdir -p /Volumes/iSltanXx/Projects/WordPress/almajlis/dist
```

```bash
git -C /Volumes/iSltanXx/Projects/WordPress/almajlis/wp-content/themes/mizan-store archive --format=zip --prefix=mizan-store/ -o /Volumes/iSltanXx/Projects/WordPress/almajlis/dist/mizan-store.zip HEAD
```

ثم تحقّق، وهذا الأمر يجب ألا يُخرج شيئًا:

```bash
unzip -l /Volumes/iSltanXx/Projects/WordPress/almajlis/dist/mizan-store.zip | grep -E '/\.|README.md|\.DS_Store|\.po~|\.l10n\.php|/tools/'
```

- البادئة `mizan-store/` تساوي اسم القالب في الدليل حرفيًا، والشرطة في آخرها لازمة.
- ما يُستبعد من الحزمة محدّد في `.gitattributes` بـ`export-ignore`، ومنه `.github/` و`tools/` وهذا الملف.

## الإصدار

ارفع الرقم في هذه الأماكن كلها:

1. `Version` في ترويسة `style.css`.
2. `Stable tag` في `readme.txt`.
3. سطر جديد في `== Changelog ==` في `readme.txt`.
4. `Tested up to` في الملفين مع كل إصدار رئيسي من ووردبريس.

ثم تحقّق من تطابقها، فالأداة تطبع القيمتين وتخرج بخطأ إن اختلفتا:

```bash
php tools/check-versions.php
```

ثم أودِع الإصدار، وضع عليه وسمًا مشروحًا، وادفعهما معًا:

```bash
git commit -am "Release 1.0.0"
```

```bash
git tag -a v1.0.0 -m "Release 1.0.0"
```

```bash
git push --follow-tags
```

- **الوسم مشروح (`-a`)** لأنه يحمل كاتبه وتاريخه ورسالته، و`--follow-tags` لا يدفع إلا الوسوم المشروحة.
- لا `git push --force` أبدًا.

## الترجمة

- نصوص القالب بالإنجليزية، ونطاقها `mizan-store`.
- ووردبريس يحمّل `languages/ar.mo` من مجلد القالب تلقائيًا، وترجمات translate.wordpress.org تتقدّم عليه بعد قبول القالب.
- شغّل الأوامر من جذر موقع «مجلس» في WordPress Studio:

```bash
cd /Volumes/iSltanXx/Projects/WordPress/almajlis
```

1. حدّث قالب النصوص بعد أي نص جديد:

```bash
studio wp i18n make-pot wp-content/themes/mizan-store wp-content/themes/mizan-store/languages/mizan-store.pot --domain=mizan-store --exclude=tools
```

2. ترجم الجديد في `languages/ar.po` (Poedit أو Loco Translate).
3. ولِّد `ar.mo`:

```bash
studio wp i18n make-mo wp-content/themes/mizan-store/languages
```

> [!WARNING]
> مزامنة Loco تترك نسخة `ar-backup-*.po~` وتولّد `ar.l10n.php`، وTheme Check يحذّر من الثاني. احذفهما قبل الإيداع، وأمر التحقق في «التغليف» يكشفهما إن بقيا.

## الفحوص

**Theme Check**، أداة فريق مراجعة القوالب في WordPress.org، والمطلوب صفر أخطاء REQUIRED وصفر WARNING:

```bash
studio wp eval-file design/mizan/seed/theme-check.php
```

وقبل كل إصدار أيضًا:

- `php tools/check-versions.php` كما في «الإصدار».
- أمر التحقق من الحزمة كما في «التغليف».
- تصفّح المتجر بلوحة المفاتيح وحدها، بالعربية والإنجليزية، وبالفاتح والداكن.

## الرخصة

Mizan Store WordPress Theme, Copyright 2026 Sultan. يُوزَّع ميزان بشروط رخصة GNU العمومية، الإصدار الثاني أو أي إصدار لاحق (`LICENSE`). والخطّان بترخيص SIL Open Font License 1.1، والرسوم والأيقونات من عمل سلطان بترخيص GPLv2 أو أحدث، وتفاصيلها في قسم Resources في `readme.txt`.
