"""List every translation key the site uses (views, page scripts, render.php) and report the ones
missing from lang/<locale>.json, and the ones no longer used.

usage: python -I build/lang-keys.py ar
"""
import json, re, sys, pathlib

root = pathlib.Path(__file__).resolve().parent.parent
locale = sys.argv[1] if len(sys.argv) > 1 else 'ar'
patterns = [
    r"""(?:__|trans_choice)\(\s*'((?:[^'\\]|\\.)*)'""",   # __('…'), trans_choice('…', n)
    r"""(?:__|trans_choice)\(\s*"((?:[^"\\]|\\.)*)\"""",
    r"""\b(?:T|N|plT|plN)\(\s*'((?:[^'\\]|\\.)*)'""",     # page scripts: T('…'), N('…'), plT('…')
    r"""\b(?:T|N|plT|plN)\(\s*"((?:[^"\\]|\\.)*)\"""",
]
keys = set()
files = list((root / 'resources/views').rglob('*.blade.php')) + list((root / 'public/js').glob('*.js')) + [root / 'build/render.php']
for f in files:
    text = f.read_text(encoding='utf-8')
    for p in patterns:
        for m in re.finditer(p, text):
            k = m.group(1).replace("\\'", "'").replace('\\"', '"')
            if k and not k.startswith(':') or k in (':n available', ':name · :brand | Pliette', ':brand :name. Size :size.', ':size, waist :waist cm', ':kind | Pliette'):
                keys.add(k)
# words the scripts translate through a variable: data-by fields and finder answers
keys |= {'kind', 'size', 'budget', 'mood', 'occasion', 'taste', 'Detail', 'Side', 'Back and side'}
# category, edit and catalogue vocabulary translated in render.php from the data
cat = json.loads((root / 'resources/data/catalogue.json').read_text(encoding='utf-8'))
for c in cat['categories']: keys |= {c['name'], c['description']}
for e in cat['edits']: keys |= {e['word'], e['title']}

have = {}
lf = root / f'lang/{locale}.json'
if lf.exists(): have = json.loads(lf.read_text(encoding='utf-8'))
missing = sorted(k for k in keys if k not in have)
unused = sorted(k for k in have if k not in keys)
print(f'{len(keys)} keys used, {len(have)} translated, {len(missing)} missing, {len(unused)} unused')
for k in missing: print('MISSING', json.dumps(k, ensure_ascii=False))
for k in unused: print('UNUSED ', json.dumps(k, ensure_ascii=False))
