# Mizan Store

قالب كتل مجاني لمتاجر WooCommerce، صُمّم بالعربية أولًا: شروط الشحن ظاهرة، والضريبة قبل الدفع، والتركيز ظاهر في كل خطوة.
A free block theme for WooCommerce stores, designed Arabic-first.

- صفحة القالب: https://bysltan.com/themes/mizan
- الرخصة: GPLv2 or later (ملف `LICENSE`).
- هذا المستودع خاص، وهذا الملف لا يدخل حزمة القالب (`export-ignore`).

## التغليف

الحزمة تُبنى من آخر إيداع فقط، فأودِع كل تعديل قبلها.

```bash
mkdir -p /Volumes/iSltanXx/Projects/WordPress/almajlis/dist
```

```bash
git -C /Volumes/iSltanXx/Projects/WordPress/almajlis/wp-content/themes/mizan-store archive --format=zip --prefix=mizan-store/ -o /Volumes/iSltanXx/Projects/WordPress/almajlis/dist/mizan-store.zip HEAD
```

ثم تحقّق. هذا الأمر يجب أن يعطي صفر نتائج:

```bash
unzip -l /Volumes/iSltanXx/Projects/WordPress/almajlis/dist/mizan-store.zip | grep -E '/\.|README.md|\.DS_Store|\.po~|\.l10n\.php|/tools/'
```

- البادئة `mizan-store/` تساوي الـslug حرفيًا، والشرطة في آخرها لازمة.
- ما يُستبعد من الحزمة محدّد في `.gitattributes` بـ`export-ignore`.

## الإصدار

الرقم يُرفع في كل مكان من هذه الأماكن، ثم يُفحص تطابقها:

- `Version` في ترويسة `style.css`.
- `Stable tag` في `readme.txt`.
- سطر جديد في `== Changelog ==` في `readme.txt`.
- `Tested up to` في الملفين مع كل إصدار رئيسي من ووردبريس.

```bash
php tools/check-versions.php
```

```bash
git commit -am "Release 1.0.0"
```

```bash
git tag -a v1.0.0 -m "Release 1.0.0"
```

```bash
git push --follow-tags
```

- `--follow-tags` يدفع الوسوم المشروحة وحدها، ولذلك `-a`.
- لا `git push --force`.
