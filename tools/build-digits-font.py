"""
Builds assets/fonts/khazaf-digits/: the ten digits of Almarai, placed on the
Arabic-Indic digit code points (U+0660 to U+0669), with its period and comma
on the Arabic decimal and thousands separators (U+066B and U+066C).

Why it exists. A browser draws a number field with the digits of the
visitor's system, not the page's: where the system writes Arabic-Indic
digits, a quantity of 4 reads "٤" beside prices written "140.00". No CSS
property changes that, but the font the field is drawn with can. style.css
uses this font for number fields, so a quantity reads like the prices
around it.

The font is a modified subset of Almarai, distributed under a name of its
own under the SIL Open Font License 1.1. It holds nothing but those twelve
glyphs.

Usage, from the theme's root, with fontTools and brotli installed:

    python3 tools/build-digits-font.py

Development tool only: it is left out of the release zip.
"""

import os

from fontTools import subset
from fontTools.ttLib import TTFont

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))
SOURCE = os.path.join(ROOT, 'assets', 'fonts', 'almarai')
TARGET = os.path.join(ROOT, 'assets', 'fonts', 'khazaf-digits')

FAMILY = 'Khazaf Digits'
STYLES = {'400': 'Regular', '700': 'Bold'}
NOTE = 'The ten digits, the period and the comma of Almarai, placed on the Arabic-Indic digits and the Arabic decimal and thousands separators. Modified by Sultan, 2026.'

os.makedirs(TARGET, exist_ok=True)

for weight, style in STYLES.items():
    font = TTFont(os.path.join(SOURCE, 'almarai-%s-latin.woff2' % weight))
    latin = font.getBestCmap()
    digits = [latin[ord(character)] for character in '0123456789']
    period, comma = latin[ord('.')], latin[ord(',')]

    options = subset.Options()
    options.layout_features = []
    options.name_IDs = ['*']
    options.notdef_outline = True
    options.hinting = False
    options.desubroutinize = True

    subsetter = subset.Subsetter(options)
    subsetter.populate(glyphs=digits + [period, comma])
    subsetter.subset(font)

    # The digits answer to the Arabic-Indic code points only. A Latin digit
    # falls through to the next font in the stack, which draws the same shape.
    mapping = {0x0660 + index: glyph for index, glyph in enumerate(digits)}
    mapping[0x066B] = period
    mapping[0x066C] = comma
    for table in font['cmap'].tables:
        table.cmap = dict(mapping)

    names = font['name']
    copyright_line = names.getDebugName(0) or 'Copyright 2019 The Almarai Project Authors'
    postscript = FAMILY.replace(' ', '') + '-' + style
    for record in list(names.names):
        if record.nameID in (1, 2, 3, 4, 6, 10, 16, 17):
            names.removeNames(nameID=record.nameID)
    for platform, encoding, language in ((3, 1, 0x409), (1, 0, 0)):
        names.setName(copyright_line, 0, platform, encoding, language)
        names.setName(FAMILY, 1, platform, encoding, language)
        names.setName(style, 2, platform, encoding, language)
        names.setName('%s %s' % (FAMILY, style), 3, platform, encoding, language)
        names.setName('%s %s' % (FAMILY, style), 4, platform, encoding, language)
        names.setName(postscript, 6, platform, encoding, language)
        names.setName(NOTE, 10, platform, encoding, language)

    font.flavor = 'woff2'
    target = os.path.join(TARGET, 'khazaf-digits-%s.woff2' % weight)
    font.save(target)
    print('%s  %d bytes  %s' % (os.path.relpath(target, ROOT), os.path.getsize(target), sorted(TTFont(target).getBestCmap().items())[:2]))

# The license travels with the font, with a line for the modification.
with open(os.path.join(SOURCE, 'OFL.txt'), encoding='utf-8') as handle:
    license_text = handle.read()
with open(os.path.join(TARGET, 'OFL.txt'), 'w', encoding='utf-8') as handle:
    handle.write('Khazaf Digits: ' + NOTE + '\n' + license_text)
print('assets/fonts/khazaf-digits/OFL.txt')
