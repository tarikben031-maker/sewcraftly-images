import sys, pymupdf as fitz
FONT = '/usr/share/fonts/truetype/google-fonts/Poppins-Regular.ttf'
FONT_B = '/usr/share/fonts/truetype/google-fonts/Poppins-Bold.ttf'
GF = '/usr/share/fonts/truetype/google-fonts/'
# keep the booklet's own font for brand lines (footer is Lora Italic)
FAMILIES = {'Lora-Italic': GF + 'Lora-Italic-Variable.ttf', 'Lora': GF + 'Lora-Variable.ttf', 'Poppins-Bold': FONT_B, 'Poppins': FONT}

def pick(fontname):
    for k, v in FAMILIES.items():
        if fontname.startswith(k) or k in fontname:
            return k.lower().replace('-', ''), v
    return 'popr', FONT
SITE = 'sewcraftlypatterns.com'
NEW = 'If a step is unclear, email us at contact@sewcraftlypatterns.com – we are happy to help.'
LANG = 'Need it in another language? Email us your order number, we send it within 48 h.'

def rgb(c):
    return ((c >> 16 & 255) / 255, (c >> 8 & 255) / 255, (c & 255) / 255)

def rebrand(t):
    for a, b in (('BenchGoods', 'SewCraftly'), ('BENCHGOODS', 'SEWCRAFTLY'), ('Benchgoods', 'SewCraftly'), ('benchgoods', 'sewcraftly')):
        t = t.replace(a, b)
    return t

def grow(p, o, size):
    """make the "Need help?" box taller when the language line would touch its bottom edge"""
    need = o[1] + size * 1.45 + size * 1.25; pt = fitz.Point(o[0] + 2, o[1] - 2)
    box = [g for g in p.get_drawings() if g.get('fill') and 'f' in g['type'] and pt in g['rect'] and g['rect'].width > 300 and g['rect'].height < 160]
    if not box: print('  help box not found on page', p.number + 1); return
    b = max(box, key=lambda g: g['rect'].width); r = b['rect']
    if need <= r.y1: return
    bars = [g for g in p.get_drawings() if g.get('fill') and g['rect'].width < 8 and abs(g['rect'].x0 - r.x0) < 4 and abs(g['rect'].y1 - r.y1) < 4]
    p.draw_rect(fitz.Rect(r.x0, r.y1 - 3, r.x1, need), color=None, fill=b['fill'], width=0)
    if not bars:  # the bar can be a stroked line instead of a filled rectangle
        for g in p.get_drawings():
            q = g['rect']
            if g.get('color') and 's' in g['type'] and q.width < 6 and q.height > 20 and abs((q.x0 + q.x1) / 2 - r.x0) < 4 and abs(q.y1 - r.y1) < 5:
                m = (q.x0 + q.x1) / 2; w = g['width'] or 1
                p.draw_rect(fitz.Rect(m - w / 2, q.y1 - 3, m + w / 2, need), color=None, fill=g['color'], width=0); break
    for g in bars[:1]: p.draw_rect(fitz.Rect(g['rect'].x0, r.y1 - 3, g['rect'].x1, need), color=None, fill=g['fill'], width=0)

def fix(src, dst, outdir='.'):
    d = fitz.open(src); hits = brand = 0; pages = set()
    for p in d:
        spans = []; lang = None
        for b in p.get_text('dict')['blocks']:
            for l in b.get('lines', []):
                t = ''.join(s['text'] for s in l['spans'])
                if 'unclear' in t and 'Etsy' in t:      # help sentence, even when it is cut into several spans
                    s = dict(l['spans'][0]); s['text'] = t; s['bbox'] = l['bbox']; spans.append(s)
                else:
                    spans += [s for s in l['spans'] if 'benchgoods' in s['text'].lower()]
                if 'unclear' in t and 'contact@sewcraftlypatterns.com' in t: lang = l['spans'][0]
        if not spans:
            continue
        if 'Need it in another language' in p.get_text(): lang = None
        jobs = []
        for s in spans:
            r = fitz.Rect(s['bbox'])
            bg = p.get_pixmap(dpi=72, clip=fitz.Rect(r.x1 + 2, r.y0 + 2, r.x1 + 6, r.y1 - 2)).pixel(1, 1)
            p.add_redact_annot(fitz.Rect(r.x0 - 1, r.y0, r.x1 + 1, r.y1), fill=tuple(v / 255 for v in bg))
            jobs.append((s, r))
        p.apply_redactions(images=fitz.PDF_REDACT_IMAGE_NONE, graphics=fitz.PDF_REDACT_LINE_ART_NONE)
        p.insert_font(fontname='popr', fontfile=FONT)
        pw = p.rect.width
        if lang:  # box that already has the email sentence but not the language line
            grow(p, lang['origin'], lang['size'])
            p.insert_text((lang['origin'][0], lang['origin'][1] + lang['size'] * 1.45), LANG, fontname='popr', fontsize=lang['size'], color=rgb(lang['color']))
        for s, r in jobs:
            col = rgb(s['color']); o = s['origin']; size = s['size']
            print(f"  p{p.number+1}: {s['text']!r} size={size:.1f} font={s['font']} bbox={tuple(round(v) for v in r)}")
            if 'Etsy' in s['text']:
                grow(p, o, size)
                p.insert_text(o, NEW, fontname='popr', fontsize=size, color=col)
                p.insert_text((o[0], o[1] + size * 1.45), LANG, fontname='popr', fontsize=size, color=col)
                hits += 1
            else:
                f, ff = pick(s['font'])
                p.insert_font(fontname=f, fontfile=ff)
                t = rebrand(s['text'])
                if SITE not in t and len(t.strip()) <= 30:
                    t = t.rstrip() + ' · ' + SITE
                x = o[0]
                if abs((r.x0 + r.x1) / 2 - pw / 2) < 6:
                    x = (pw - fitz.Font(fontfile=ff).text_length(t, fontsize=size)) / 2
                p.insert_text((x, o[1]), t, fontname=f, fontsize=size, color=col)
                brand += 1
            pages.add(p.number)
    m = d.metadata or {}
    d.set_metadata({k: rebrand(m.get(k) or '') for k in ('title', 'author', 'subject', 'keywords', 'creator', 'producer')})
    for n in sorted(pages):
        d[n].get_pixmap(dpi=80).save(f'{outdir}/check-p{n + 1}.png')
    d.save(dst, garbage=3, deflate=True)
    print(src, 'help line', hits, '| brand', brand, '| pages', [n + 1 for n in sorted(pages)])

if __name__ == '__main__':
    fix(sys.argv[1], sys.argv[2], sys.argv[3] if len(sys.argv) > 3 else '.')
