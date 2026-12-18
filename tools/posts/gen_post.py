"""SewCraftly pattern post builder (Dec 2026). Usage: python3 gen_post.py config.json out_dir
Builds post-en.json (+ seo.json) in the validated block order (cover, facts, intro, download link,
banner, design details + FRONT/BACK block, sizing, ad1, materials/pieces, fabric, help, ad2, notes,
download, steps, pp-tut Ko-fi, tips, styling, care, ad3, FAQ, closing, ko-fi box, final style).
Style blocks are read from tools/posts/style_vb.txt and tools/posts/final_style.txt."""
import json, sys, os
HERE = os.path.dirname(os.path.abspath(__file__))
c = json.load(open(sys.argv[1])); out = sys.argv[2]
U = c.get('uploads', 'https://sewcraftlypatterns.com/wp-content/uploads/2026/12/')
style_vb = open(os.path.join(HERE, 'style_vb.txt')).read()
final = open(os.path.join(HERE, 'final_style.txt')).read()
code = c['code']

def fmt(v):
    return ('%g' % v) if isinstance(v, (int, float)) else v

def table(cls, head, rows, first='cm'):
    hh = '<thead><tr><th>%s</th>' % first + ''.join('<th>%s</th>' % s for s in head) + '</tr></thead>'
    b = ''.join('<tr><td>%s</td>' % k + ''.join('<td>%s</td>' % fmt(x) for x in v) + '</tr>' for k, v in rows)
    return '<!-- wp:table {"className":"pp-table %s"} -->\n<figure class="wp-block-table pp-table %s"><table>%s<tbody>%s</tbody></table></figure>\n<!-- /wp:table -->' % (cls, cls, hh, b)

def p(t, cls=None):
    if cls:
        return '<!-- wp:paragraph {"className":"%s"} -->\n<p class="%s">%s</p>\n<!-- /wp:paragraph -->' % (cls, cls, t)
    return '<!-- wp:paragraph -->\n<p>%s</p>\n<!-- /wp:paragraph -->' % t

def h(t, lvl=2, cls=None):
    attrs = []
    if lvl != 2: attrs.append('"level":%d' % lvl)
    if cls: attrs.append('"className":"%s"' % cls)
    a = (' {' + ','.join(attrs) + '}') if attrs else ''
    return '<!-- wp:heading%s -->\n<h%d class="wp-block-heading%s">%s</h%d>\n<!-- /wp:heading -->' % (a, lvl, (' ' + cls) if cls else '', t, lvl)

def ul(items, cls=None, ordered=False):
    tag = 'ol' if ordered else 'ul'; attrs = []
    if ordered: attrs.append('"ordered":true')
    if cls: attrs.append('"className":"%s"' % cls)
    a = (' {' + ','.join(attrs) + '}') if attrs else ''
    li = ''.join('<!-- wp:list-item -->\n<li>%s</li>\n<!-- /wp:list-item -->' % i for i in items)
    return '<!-- wp:list%s -->\n<%s class="wp-block-list%s">%s</%s>\n<!-- /wp:list -->' % (a, tag, (' ' + cls) if cls else '', li, tag)

def fig(view, img, alt, cr, salt, cap):
    return ('<figure><div class="im"><img src="%s" alt="%s" width="1086" height="1448" loading="lazy"><span class="tg">%s</span><div class="in"><div class="cr %s"><img src="%s%s" alt="%s" width="1754" height="736" loading="lazy"></div></div></div><figcaption><strong>%s view.</strong> %s</figcaption></figure>'
            % (U + img, alt, view, cr, U, c['img']['sketch'], salt, view, cap))

I = c['img']; ids = c['ids']
A = []
A.append('<!-- wp:group {"className":"pp-post","layout":{"type":"constrained"}} -->\n<div class="wp-block-group pp-post">')
A.append('<!-- wp:image {"id":%d,"sizeSlug":"full","linkDestination":"none","className":"pp-cover"} -->\n<figure class="wp-block-image size-full pp-cover"><img src="%s%s" alt="%s" class="wp-image-%d"/></figure>\n<!-- /wp:image -->' % (ids['cover'], U, I['cover'], c['alt']['cover'], ids['cover']))
A.append('<!-- wp:group {"className":"pp-facts","layout":{"type":"constrained"}} -->\n<div class="wp-block-group pp-facts">' + '\n'.join(p('<strong>%s</strong> %s' % (k, v)) for k, v in c['facts']) + '\n</div>\n<!-- /wp:group -->')
A.append(p(c['intro'], 'pp-intro'))
A.append(p('→ <a href="#download">Jump to the free download</a>'))
A.append(p(c['banner'], 'pp-banner'))
A.append(h('Design details of the %s' % c['garment_lc']))
A.append(p(c['design_p']))
A.append('<!-- wp:html -->\n' + style_vb + '\n<div class="scp-vb">\n\n'
         + fig('Front', I['front'], c['alt']['front'], 'f', c['alt']['sk_front'], c['cap_front']) + '\n'
         + fig('Back', I['back'], c['alt']['back'], 'b', c['alt']['sk_back'], c['cap_back']) + '\n</div>\n<!-- /wp:html -->')
A.append(h('Reading the sketch', 3))
for t in c['sketch_ps']: A.append(p(t))
A.append(ul(c['features']))
A.append(p(c['care_step']))
A.append(h('Sizing guide'))
A.append(p(c['sizing_p']))
A.append(p(c['size_note'], 'pp-note'))
A.append(h('Body measurements', 3))
A.append(table('pp-table-navy', c['sizes'], c['body']))
if c.get('finished'):
    A.append(h('Finished %s measurements' % c['short'], 3))
    A.append(table('pp-table-rose', c['sizes'], c['finished']))
if c.get('finished_note'):
    A.append(p(c['finished_note'], 'pp-note'))
A.append(h('Fabric amounts', 3))
A.append(table('pp-table-navy', c['fabric_head'], c['fabric_rows'], 'Sizes'))
A.append(p(c['fabric_note'], 'pp-note'))
A.append(h('Common fit adjustments', 3))
for t in c['fit']: A.append(p(t))
A.append('<!-- wp:html -->\n<div class="pp-ad" data-ad="1"><!-- AD 1: paste AdSense code here --></div>\n<!-- /wp:html -->')
card = '<!-- wp:column -->\n<div class="wp-block-column"><!-- wp:group {"className":"pp-card","layout":{"type":"constrained"}} -->\n<div class="wp-block-group pp-card">%s\n%s\n</div>\n<!-- /wp:group --></div>\n<!-- /wp:column -->'
A.append('<!-- wp:columns {"className":"pp-two-col"} -->\n<div class="wp-block-columns pp-two-col">' + card % (h('Materials'), ul(c['materials'])) + '\n' + card % (h('Pattern pieces'), ul(c['pieces'])) + '\n</div>\n<!-- /wp:columns -->')
A.append(h('Choosing fabric for a %s' % c['garment_lc']))
for t in c['fabric_ps']: A.append(p(t))
A.append('<!-- wp:group {"className":"pp-card pp-help","layout":{"type":"constrained"}} -->\n<div class="wp-block-group pp-card pp-help">' + h('New to PDF patterns? Start here', 3) + '\n' + p('Our free step-by-step guides take you from your measurements to a printed pattern:') + '\n'
         + ul(['<a href="/tutorials/how-to-take-body-measurements/"><strong>How to take your body measurements</strong></a>: what to measure and how, in 10 minutes.',
               '<a href="/tutorials/how-to-choose-your-sewing-pattern-size/"><strong>How to choose your size</strong></a>: which measurement to follow, and what to do between sizes.',
               '<a href="/tutorials/how-to-print-and-assemble-pdf-sewing-patterns/"><strong>How to print and assemble your pattern</strong></a>: A4 or US Letter, the test box, and taping the pages. Then learn <a href="/tutorials/how-to-read-a-sewing-pattern/">how to read a sewing pattern</a>: symbols and markings explained.'], 'pp-help-list', True)
         + '\n</div>\n<!-- /wp:group -->')
A.append('<!-- wp:html -->\n<div class="pp-ad" data-ad="2"><!-- AD 2: paste AdSense code here --></div>\n<!-- /wp:html -->')
A.append(h('Sewing notes', 2, 'pp-tips'))
A.append('<!-- wp:columns {"className":"pp-tips"} -->\n<div class="wp-block-columns pp-tips">' + '\n'.join('<!-- wp:column -->\n<div class="wp-block-column">' + h(t, 3) + '\n' + p(d) + '\n</div>\n<!-- /wp:column -->' for t, d in c['notes']) + '\n</div>\n<!-- /wp:columns -->')
faq_ld = json.dumps({"@context": "https://schema.org", "@type": "FAQPage", "mainEntity": [{"@type": "Question", "name": q, "acceptedAnswer": {"@type": "Answer", "text": a}} for q, a in c['faq']]}, ensure_ascii=False)
A.append('<!-- wp:html -->\n<div id="download"></div>\n<script type="application/ld+json">' + faq_ld + '</script>\n<!-- /wp:html -->')
R = 'https://files.sewcraftlypatterns.com/%23' + code + '/'
A.append('<!-- wp:group {"className":"pp-cta pp-cta-main","layout":{"type":"constrained"}} -->\n<div class="wp-block-group pp-cta pp-cta-main">' + h('Get the pattern') + '\n' + p(c['get_p']) + '\n'
         + '<!-- wp:buttons -->\n<div class="wp-block-buttons"><!-- wp:button -->\n<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="%sA4%%20SIZES.zip" download>Download A4</a></div>\n<!-- /wp:button --><!-- wp:button -->\n<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="%sUS%%20LETTER%%20SIZES.zip" download>Download US Letter</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons -->' % (R, R)
         + p('Print page 1 at 100% and check that the test square measures 10 cm (4 in). New to PDF patterns? Read <a href="/tutorials/how-to-print-and-assemble-pdf-sewing-patterns/">how to print and assemble a PDF pattern</a>.', 'pp-small') + '\n</div>\n<!-- /wp:group -->')
A.append(h('Sewing steps'))
A.append(p(c['steps_intro']))
A.append(ul(c['steps'], 'pp-steps', True))
A.append('<!-- wp:group {"className":"pp-tut","layout":{"type":"constrained"}} -->\n<div class="wp-block-group pp-tut"><!-- wp:columns {"verticalAlignment":"center","className":"pp-tut-cols"} -->\n<div class="wp-block-columns are-vertically-aligned-center pp-tut-cols"><!-- wp:column {"verticalAlignment":"center"} -->\n<div class="wp-block-column is-vertically-aligned-center">'
         + p('Printable sewing tutorial', 'pp-buy-tag') + '\n' + h('Need help completing the project?', 2, 'pp-tut-title') + '\n' + p(c['tut_lead'], 'pp-tut-lead') + '\n'
         + ul(c['tut_checks'], 'pp-checks') + '\n'
         + '<!-- wp:buttons -->\n<div class="wp-block-buttons"><!-- wp:button {"className":"pp-shop-btn"} -->\n<div class="wp-block-button pp-shop-btn"><a class="wp-block-button__link wp-element-button" href="%s" target="_blank" rel="noreferrer noopener">Shop now</a></div>\n<!-- /wp:button --></div>\n<!-- /wp:buttons --></div>\n<!-- /wp:column -->\n<!-- wp:column {"verticalAlignment":"center"} -->\n<div class="wp-block-column is-vertically-aligned-center"><!-- wp:image {"id":%d,"sizeSlug":"full","linkDestination":"none","className":"pp-tut-img"} -->\n<figure class="wp-block-image size-full pp-tut-img"><img src="%s%s" alt="%s" class="wp-image-%d"/></figure>\n<!-- /wp:image -->\n</div>\n<!-- /wp:column --></div>\n<!-- /wp:columns --></div>\n<!-- /wp:group -->'
         % (c['kofi'], ids['tut'], U, I['tut'], c['alt']['tut'], ids['tut']))
A.append(h('Tips and common mistakes'))
for t in c['tips']: A.append(p(t))
A.append(h('How to style a %s' % c['garment_lc']))
for t in c['style']: A.append(p(t))
A.append(h('Care'))
A.append(p(c['care']))
A.append('<!-- wp:html -->\n<div class="pp-ad" data-ad="3"><!-- AD 3: paste AdSense code here --></div>\n<!-- /wp:html -->')
A.append(h('Questions'))
for q, a in c['faq']:
    A.append('<!-- wp:details {"className":"pp-faq"} -->\n<details class="wp-block-details pp-faq"><summary>%s</summary><!-- wp:paragraph -->\n<p>%s</p>\n<!-- /wp:paragraph --></details>\n<!-- /wp:details -->' % (q, a))
A.append(p('Happy sewing!', 'pp-closing'))
A.append('<!-- wp:group {"className":"pp-kofi","layout":{"type":"constrained"}} -->\n<div class="wp-block-group pp-kofi"><!-- wp:paragraph {"className":"pp-kofi-text"} -->\n<p class="pp-kofi-text"><strong>Love our free patterns?</strong> Buy us a coffee to keep them coming, or simply share, pin and comment. Thank you!</p>\n<!-- /wp:paragraph -->\n<!-- wp:html -->\n<a class="pp-kofi-btn" href="https://ko-fi.com/sewcraftly" target="_blank" rel="noopener"><img src="https://sewcraftlypatterns.com/wp-content/uploads/2026/09/Ko-fi-cup-icon.png" alt="" width="30" height="24" />Support me on Ko-fi</a>\n<!-- /wp:html --></div>\n<!-- /wp:group -->')
A.append('</div>\n<!-- /wp:group -->')
content = '\n'.join(A) + '\n' + final
post = {'title': c['title'], 'slug': c['slug'], 'content': content, 'excerpt': c['excerpt'], 'categories': c['categories'], 'tags': c['tags'],
        'featured_media': ids['cover'], 'status': 'draft',
        'meta': {'jetpack_publicize_feature_enabled': True, 'jetpack_publicize_message': c['caption'],
                 'jetpack_social_options': {"image_generator_settings": {"template": "highway", "default_image_id": 0, "font": "", "enabled": False},
                                            "attached_media": [{"id": ids['ig'], "url": U + I['ig'], "type": "image/jpeg"}], "media_source": "media-library", "version": 2}}}
json.dump(post, open(os.path.join(out, 'post-en.json'), 'w'), ensure_ascii=False)
json.dump(c['seo'], open(os.path.join(out, 'seo.json'), 'w'), ensure_ascii=False)
print(len(content), 'title', len(c['seo']['rank_math_title']), 'desc', len(c['seo']['rank_math_description']))
