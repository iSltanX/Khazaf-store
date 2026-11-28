<div dir="rtl">

<h1 align="center">خزف · Khazaf Store</h1>

<p align="center">
  قالب كتلي مجاني لمتاجر WooCommerce، صُمّم بالعربية أولًا.<br>
  يرتّب صفحاته من اليمين إلى اليسار أو من اليسار إلى اليمين بحسب لغة الموقع، وخطّاه العربيان في حزمته، ولا تظهر فيه شارة خصم إلا بجوار السعر قبل الخصم مشطوبًا.
</p>

<p align="center">
  <a href="https://bysltan.com/themes/khazaf">صفحة القالب</a> ·
  <a href="#english">English</a> ·
  <a href="LICENSE">الرخصة: GPLv2 أو أحدث</a> ·
  الإصدار 1.1.0
</p>

<p align="center">
  <img src=".github/screenshot.png" width="720" alt="الصفحة الرئيسية لمتجر العرض «مجلس» بقالب «خزف»">
</p>

<p align="center"><sub>متجر العرض «مجلس». نصوصه ومنتجاته من موقع العرض، لا من القالب.</sub></p>

## ما يفعله

- **قالب كتلي كامل.** كل قالب صفحة وجزء ونمط يُحرَّر من محرر الموقع. لا صفحة إعدادات، ولا منشئ صفحات.
- **الاتجاه من أصل التصميم.** يرتّب القالب الصفحة بخصائص CSS منطقية، فلا ملف `rtl.css` ولا قلب للصفحة. والصورة التي يحاذيها كاتبها يسارًا أو يمينًا في المحرر الكلاسيكي تبقى في الجهة التي اختارها. يعمل بالعربية وبالإنجليزية من الشيفرة نفسها.
- **خطّان في الحزمة.** القاهرة للعناوين والأسعار، والمراعي للقراءة، في ستة ملفات woff2. لا يُحمَّل خط من موقع آخر.
- **أرقام حقل الكمية كأرقام الأسعار.** المتصفح يرسم حقول الأرقام بأرقام نظام الزائر لا بأرقام الصفحة، فتظهر الكمية «٤» بجوار سعر مكتوب «140.00» إذا كان نظامه يكتب الأرقام الهندية. فمع القالب خط صغير، Khazaf Digits، في ملفين، فيه أرقام المراعي على رموز تلك الأرقام، فتُقرأ الكمية «4» كالسعر بجوارها. بلا JavaScript.
- **قوالب WooCommerce.** المتجر والتصفية، والبحث، وصفحة المنتج، والسلة، وإتمام الطلب بترويسته وتذييله، وتأكيد الطلب، وصفحة «قريبًا».
- **33 نمطًا.** 23 تُدرَج من المحرر، و10 تبني القوالب. تُعدّ بالأمر: `ls patterns/*.php | wc -l`، والمخفية: `grep -l "Inserter: no" patterns/*.php | wc -l`.
- **ثلاث نسخ للأسلوب إلى جانب الأصل.** «ليل» الداكنة، و«نيلي»، و«حجر». تُعدّ بالأمر: `ls styles/*.json | wc -l`.
- **الترويسة والتذييل والصفحة الرئيسية من بيانات موقعك.** تعرض اسمه ووصفه وشعاره وقوائمه وأقسامه ومنتجاته. وشروط الشحن ومدة الإرجاع وأرقام السجل وآراء العملاء تكتبها أنت في أنماط تُدرجها.
- **شارة الخصم بجوار السعر قبل الخصم.** في بطاقات المنتج التي يرسمها القالب وفي صفحة المنتج، تظهر الشارة بجوار السعر قبل الخصم مشطوبًا، وتُخفى حيث لا سعر مشطوب.
- **ترجمة عربية كاملة** في `languages/`، ومعها ملف `pot` للغات الأخرى.

## ما لا يفعله

- **لا يضيف وظائف متجر.** شريط الشحن المجاني، وزر واتساب، وبيانات المنشأة، ورمز الريال الجديد، والوضع الداكن للزائر في الإضافة المرافقة [Khazaf Tools](https://bysltan.com/themes/khazaf-tools). القالب للعرض وحده، كما يطلب دليل قوالب WordPress.org.
- **لا يطبع وسوم SEO ولا إشعار ملفات تعريف الارتباط.** هذه عمل إضافات تختارها أنت.
- **لا يتتبّع، ولا يتصل بموقع آخر، ولا يضع ملف تعريف ارتباط.** WooCommerce نفسه يضع ملفات تعريف الارتباط للسلة والجلسة ولميزة «إسناد الطلبات»، وتُطفأ الأخيرة من إعداداته.
- **لا يحمل وسم accessibility-ready بعد.** بُني على WCAG 2.2 بالمستوى AA وفُحص بـaxe ولوحة المفاتيح. والوسم يُطلب بعد التجربة بقارئ شاشة على أجهزة حقيقية. والقيود المعروفة من كتل WooCommerce مكتوبة في قسم Accessibility من `readme.txt`.
- **لا يستورد محتوى تجريبيًّا.**

## المتطلبات والتثبيت

| المتطلب | الإصدار |
|---|---|
| ووردبريس | 7.1 أو أحدث |
| PHP | 7.4 أو أحدث |
| WooCommerce | اختياري. جُرّب مع 11.3.1 |

نسبة شارة الخصم تحتاج WooCommerce 11.3 أو أحدث.

1. نزّل الحزمة من صفحة الإصدارات في هذا المستودع، أو ابنِها كما في «التغليف» أدناه.
2. في لوحة ووردبريس: المظهر ← قوالب ← «إضافة قالب» ← «رفع قالب»، ثم فعّله.
3. من الإعدادات ← قراءة اختر صفحة رئيسية ثابتة، فتظهر أقسام المتجر.
4. من المظهر ← المُحرر عدّل القوالب والأنماط، ومن «التنسيقات» اختر نسخة الأسلوب.

## للمطوّرين

### بنية المجلدات

| المسار | ما فيه |
|---|---|
| `style.css` | ترويسة القالب، وما لا يسعه `theme.json` من التنسيق |
| `theme.json` | رموز التصميم: الألوان والخطوط والمسافات والحدود والظلال |
| `functions.php` | تحميل التنسيق والخطوط، وتسجيل أنماط المكوّنات وقسم الأنماط |
| `inc/admin-about.php` | صفحة «عن خزف» تحت «المظهر»، تعريفية بلا إعدادات |
| `templates/` | 17 قالب صفحة لووردبريس وWooCommerce |
| `parts/` | الترويسة والتذييل، وترويسة إتمام الطلب وتذييله، والسلة الجانبية |
| `patterns/` | 33 نمطًا، منها 10 مخفية تبني القوالب |
| `styles/` | نسخ الأسلوب: `dark` و`nili` و`hajar` |
| `assets/css/blocks/` | تنسيق خاص بمكوّن بعينه، يُحمَّل حين يظهر المكوّن |
| `assets/fonts/` | القاهرة والمراعي وKhazaf Digits، ومع كلٍّ رخصته (SIL OFL 1.1) |
| `assets/images/` | ثلاثة رسوم: الدلّة والمبخرة والسدو |
| `languages/` | `khazaf-store.pot` والترجمة العربية `ar.po` و`ar.mo` |
| `tools/` | أدوات التطوير. لا تدخل الحزمة |
| `.github/` | صورة هذا الملف. لا تدخل الحزمة |

### الترجمة

نصوص الشيفرة بالإنجليزية، ونطاقها `khazaf-store`. بعد أي نص جديد، من جذر موقع ووردبريس فيه [WP-CLI](https://wp-cli.org/):

```bash
wp i18n make-pot wp-content/themes/khazaf-store wp-content/themes/khazaf-store/languages/khazaf-store.pot --domain=khazaf-store --exclude=tools
```

```bash
msgmerge --update --no-wrap --no-fuzzy-matching wp-content/themes/khazaf-store/languages/ar.po wp-content/themes/khazaf-store/languages/khazaf-store.pot
```

ترجم الجديد في `ar.po`، ثم:

```bash
wp i18n make-mo wp-content/themes/khazaf-store/languages
```

ووردبريس يحمّل `languages/ar.mo` من مجلد القالب. وحين تصدر حزمة لغة للقالب من translate.wordpress.org تحلّ محلّه.

### الفحوص

قبل كل إصدار:

```bash
php tools/check-versions.php
```

يطابق رقم الإصدار في كل مواضعه، ويخرج بخطأ إن اختلف واحد.

```bash
node /path/to/khazaf-store/tools/check-woocommerce.mjs http://localhost:8881
```

يزور متجرًا يعمل، ويبحث عن كل فئة من WooCommerce يذكرها تنسيق القالب، ويسرد ما لم يجده. يُشغَّل بعد كل تحديث لـWooCommerce، من مجلد فيه [Playwright](https://playwright.dev/) (`npm install playwright`). ورأس الملف يشرح خياراته.

```bash
node /path/to/khazaf-store/tools/check-pages.mjs http://localhost:8881
```

يمشي في صفحات الموقع عند 320 و1280 بكسل، ويتحقق في كل صفحة من: عنوان h1 واحد، ولا خطأ PHP أو JavaScript، ولا فيض عن عرض الشاشة، ولا طلب إلى موقع آخر. يعمل مع WooCommerce وبدونه.

ثم إضافة [Theme Check](https://wordpress.org/plugins/theme-check/) من المظهر ← Theme Check، والمطلوب صفر REQUIRED وصفر WARNING. ثم تصفّح المتجر بلوحة المفاتيح وحدها، بالعربية والإنجليزية، وبالنسخة الأساسية و«ليل».

### التغليف

الحزمة تُبنى من آخر التزام وحده، فأودِع كل تعديل قبلها. من جذر المستودع:

```bash
git archive --format=zip --prefix=khazaf-store/ -o ../khazaf-store.zip HEAD
```

ثم تحقّق، وهذا الأمر يجب ألا يُخرج شيئًا:

```bash
unzip -l ../khazaf-store.zip | grep -E '/\.|README\.md|SECURITY\.md|AGENTS\.md|CLAUDE\.md|\.DS_Store|\.po~|\.l10n\.php|/tools/'
```

ما يُستبعد من الحزمة محدّد في `.gitattributes` بـ`export-ignore`: هذا الملف، و`SECURITY.md`، و`tools/`، و`.github/`، وملفا تعليمات العمل.

### الإصدار

الرقم يُرفع في: `Version` في `style.css`، و`Stable tag` وسجل التغييرات في `readme.txt`، و`Project-Id-Version` في `languages/khazaf-store.pot` و`languages/ar.po`، وسطر الإصدار في رأس هذا الملف. و`php tools/check-versions.php` يفحصها كلها.

## الرخصة والاعتمادات

Khazaf Store WordPress Theme, Copyright 2026 Sultan. يُوزَّع بشروط رخصة GNU العمومية، الإصدار الثاني أو أي إصدار لاحق ([LICENSE](LICENSE)).

- الخطّان القاهرة والمراعي بترخيص SIL Open Font License 1.1، ورخصتاهما في `assets/fonts/`.
- Khazaf Digits جزء معدَّل من المراعي، يُوزَّع باسم مستقل تحت SIL OFL 1.1. يبنيه `tools/build-digits-font.py`.
- الرسوم والأيقونات من عمل سلطان، بترخيص GPLv2 أو أحدث.
- التفاصيل في قسم Resources من `readme.txt`.

صمّمه وطوّره [سلطان](https://bysltan.com/themes).

</div>

---

<h1 align="center" id="english">Khazaf Store</h1>

<p align="center">
  A free block theme for WooCommerce stores, designed in Arabic first.<br>
  It lays out pages right to left or left to right, following the site language, ships its Arabic typefaces in the package, and shows a sale badge only beside a struck-through regular price.
</p>

<p align="center">
  <a href="https://bysltan.com/themes/khazaf?lang=en">Theme page</a> ·
  <a href="LICENSE">License: GPLv2 or later</a> ·
  Version 1.1.0
</p>

## What it does

- **A full block theme.** Every template, template part and pattern is edited in the Site Editor. No settings page, no page builder.
- **Direction is part of the design.** The theme lays out the page with logical CSS properties, so there is no `rtl.css` and no mirrored page. An image its author floats left or right in the classic editor stays on the side the author chose. Arabic and English run on the same code.
- **Two bundled typefaces.** Cairo for headings and prices, Almarai for reading, in six woff2 files. No font is loaded from another site.
- **A quantity reads like the price beside it.** A browser draws number fields with the digits of the visitor's system, not the page's, so a quantity reads "٤" beside a price written "140.00" where the system writes Arabic-Indic digits. The theme carries a small font, Khazaf Digits, in two files: Almarai's digits on those code points, so the quantity reads "4" like the price next to it. No JavaScript.
- **WooCommerce templates.** Shop with filters, search, single product, cart, checkout with its own header and footer, order confirmation, and coming soon.
- **33 patterns.** 23 to insert from the editor, 10 that build the templates. Count them: `ls patterns/*.php | wc -l`; the hidden ones: `grep -l "Inserter: no" patterns/*.php | wc -l`.
- **Three style variations besides the default.** Dark, Nili and Hajar. Count them: `ls styles/*.json | wc -l`.
- **The header, footer and front page are built from your site.** They show its title, tagline, logo, menus, categories and products. Shipping terms, return periods, registration numbers and customer quotes go in patterns you insert and write yourself.
- **A sale badge beside the regular price.** On the theme's product cards and on the product page, the badge shows beside the struck-through regular price, and is hidden where there is none.
- **A complete Arabic translation** in `languages/`, with a `pot` file for other languages.

## What it does not do

- **It adds no store features.** The free-shipping bar, WhatsApp button, Business Details, new riyal sign and visitor dark mode are in the companion plugin, [Khazaf Tools](https://bysltan.com/themes/khazaf-tools?lang=en). The theme is presentation only, as the WordPress.org theme guidelines ask.
- **It prints no SEO tags and no cookie notice.** Those belong to plugins you choose.
- **It does not track, contact another site, or set a cookie.** WooCommerce itself sets cookies for the cart, the session and its Order Attribution feature; the last can be turned off in its settings.
- **It does not carry the accessibility-ready tag yet.** It was built against WCAG 2.2 level AA and checked with axe and by keyboard. The tag is requested after testing with screen readers on real devices. The known limits of the WooCommerce blocks are listed under Accessibility in `readme.txt`.
- **It imports no demo content.**

## Requirements and installation

| Requirement | Version |
|---|---|
| WordPress | 7.1 or later |
| PHP | 7.4 or later |
| WooCommerce | Optional. Tested with 11.3.1 |

The percentage sale badge needs WooCommerce 11.3 or later.

1. Download the package from this repository's releases, or build it as described under Packaging.
2. In WordPress: Appearance > Themes > Add Theme > Upload Theme, then activate it.
3. In Settings > Reading choose a static front page, and the store sections appear.
4. In Appearance > Editor edit the templates and patterns, and choose a style variation under Styles.

## For developers

### Folders

| Path | What is in it |
|---|---|
| `style.css` | The theme header, and the styles `theme.json` cannot hold |
| `theme.json` | Design tokens: colors, type, spacing, radii and shadows |
| `functions.php` | Loads styles and fonts; registers block styles and the pattern category |
| `inc/admin-about.php` | The "About Khazaf" screen under Appearance; information only |
| `templates/` | 17 templates for WordPress and WooCommerce |
| `parts/` | Header, footer, checkout header and footer, mini-cart |
| `patterns/` | 33 patterns, 10 of them hidden and used by the templates |
| `styles/` | Style variations: `dark`, `nili`, `hajar` |
| `assets/css/blocks/` | Styles for one block each, loaded when that block appears |
| `assets/fonts/` | Cairo, Almarai and Khazaf Digits, each with its license (SIL OFL 1.1) |
| `assets/images/` | Three drawings: the dallah, the mabkhara and the sadu rug |
| `languages/` | `khazaf-store.pot` and the Arabic `ar.po` and `ar.mo` |
| `tools/` | Development tools. Not in the package |
| `.github/` | The image of this file. Not in the package |

### Translation

Source strings are in English, in the `khazaf-store` text domain. After any new string, from the root of a WordPress site with [WP-CLI](https://wp-cli.org/):

```bash
wp i18n make-pot wp-content/themes/khazaf-store wp-content/themes/khazaf-store/languages/khazaf-store.pot --domain=khazaf-store --exclude=tools
```

```bash
msgmerge --update --no-wrap --no-fuzzy-matching wp-content/themes/khazaf-store/languages/ar.po wp-content/themes/khazaf-store/languages/khazaf-store.pot
```

Translate what is new in `ar.po`, then:

```bash
wp i18n make-mo wp-content/themes/khazaf-store/languages
```

WordPress loads `languages/ar.mo` from the theme folder. Once a language pack for the theme exists on translate.wordpress.org, it replaces the bundled file.

### Checks

Before every release:

```bash
php tools/check-versions.php
```

It compares the version number in every place it is written and fails if one differs.

```bash
node /path/to/khazaf-store/tools/check-woocommerce.mjs http://localhost:8881
```

It visits a running store, looks for every WooCommerce class the theme's CSS names, and lists the ones it did not find. Run it after each WooCommerce update, from a folder where [Playwright](https://playwright.dev/) is installed (`npm install playwright`). The top of the file explains its options.

```bash
node /path/to/khazaf-store/tools/check-pages.mjs http://localhost:8881
```

It walks the site's pages at 320 and 1280 pixels and checks each for: one h1, no PHP or JavaScript error, no overflow past the screen, and no request to another site. It works with or without WooCommerce.

Then the [Theme Check](https://wordpress.org/plugins/theme-check/) plugin, under Appearance > Theme Check: zero REQUIRED and zero WARNING. Then walk the store with the keyboard alone, in Arabic and in English, in the default style and in Dark.

### Packaging

The package is built from the last commit only, so commit everything first. From the repository root:

```bash
git archive --format=zip --prefix=khazaf-store/ -o ../khazaf-store.zip HEAD
```

Then check it; this command must print nothing:

```bash
unzip -l ../khazaf-store.zip | grep -E '/\.|README\.md|SECURITY\.md|AGENTS\.md|CLAUDE\.md|\.DS_Store|\.po~|\.l10n\.php|/tools/'
```

What stays out of the package is listed in `.gitattributes` with `export-ignore`: this file, `SECURITY.md`, `tools/`, `.github/`, and the two working-instruction files.

### Releasing

The number is raised in: `Version` in `style.css`, `Stable tag` and the changelog in `readme.txt`, `Project-Id-Version` in `languages/khazaf-store.pot` and `languages/ar.po`, and the version line at the top of this file. `php tools/check-versions.php` checks them all.

## License and credits

Khazaf Store WordPress Theme, Copyright 2026 Sultan. Distributed under the GNU General Public License, version 2 or any later version ([LICENSE](LICENSE)).

- Cairo and Almarai are under the SIL Open Font License 1.1; their licenses are in `assets/fonts/`.
- Khazaf Digits is a modified subset of Almarai, distributed under a name of its own under the SIL OFL 1.1. `tools/build-digits-font.py` builds it.
- The drawings and icons are Sultan's work, under GPLv2 or later.
- Details are in the Resources section of `readme.txt`.

Designed and developed by [Sultan](https://bysltan.com/themes?lang=en).
