window.kofiRun = async (o) => {
  window.confirm = () => true; window.alert = () => {};
  for (const b of [...document.querySelectorAll('.dz-preview-row button[data-dz-remove]')]) { b.click(); await new Promise(r => setTimeout(r, 500)); }
  const set = (sel, v) => { const e = document.querySelector(sel); e.value = v; e.dispatchEvent(new Event('input', { bubbles: true })); e.dispatchEvent(new Event('change', { bubbles: true })); };
  set('#Name', o.G + ' Sewing Pattern PDF – English Tutorial + A4 Letter A0 #' + o.code);
  set('#Summary', (o.G + ' sewing pattern PDF with an illustrated tutorial. ' + o.sizesCap + '. Pattern in A4, US Letter, A0 & projector.').slice(0, 150));
  set('#Description', `${o.G} sewing pattern PDF + English step-by-step tutorial, ${o.sizes}. ${o.lead} Skill level: ${o.level}.

🌍 Need another language?
The tutorial comes in English by default. After purchase, contact us at contact@sewcraftlypatterns.com with your order number and the language you want, and we'll send you the translated version within 48 hours.

WHAT'S INCLUDED
• Sewing tutorial PDF with illustrated step-by-step instructions
• Printable pattern files: A4, US Letter and A0 (large format for copy shops)
• Projector file with all ${o.n} sizes (one page per size, true 1:1 scale)
• Size chart
• Fabric and notions guide
• Instant download

SIZES
${o.sizesLong}

RECOMMENDED FABRIC
${o.fabric}

FREE PATTERN + FULL POST
Sizing guide, fabric tips and the free pattern: ${o.url}
More free sewing patterns: https://sewcraftlypatterns.com

Pattern code: #${o.code}
The SewCraftly Team`);
  set('#buyer-message-input', `Thank you for your purchase!
Your sewing tutorial PDF and the pattern files (A4, US Letter, A0 and projector) are ready to download on this page.
Full post with sizing guide and fabric tips: ${o.url}
Questions? contact@sewcraftlypatterns.com
The SewCraftly Team`);
  const R = 'https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/main/' + o.code + '/';
  const get = async (f, n, t) => new File([await (await fetch(R + f + '?v=' + Date.now())).blob()], n, { type: t });
  const ins = document.querySelectorAll('input[type=file]');
  const dt = new DataTransfer();
  for (const [f, n] of [['booklet.pdf', o.G.replace(/[^A-Za-z0-9]+/g, '-') + '_Sewing-Tutorial_' + o.code + '.pdf'], ['A0.zip', 'A0 SIZES.zip'], ['A4.zip', 'A4 SIZES.zip'], ['LETTER.zip', 'US LETTER SIZES.zip'], ['PROJECTOR.pdf', o.G.replace(/[^A-Za-z0-9]+/g, '-') + '_Projector_All-Sizes.pdf']])
    dt.items.add(await get(f, n, n.endsWith('.pdf') ? 'application/pdf' : 'application/zip'));
  ins[1].files = dt.files; ins[1].dispatchEvent(new Event('change', { bubbles: true }));
  const di = new DataTransfer();
  for (const f of [o.K + '-sewing-tutorial-pdf-' + o.code + '.jpg', o.K + '-sewing-pattern-free-front-view.jpg']) di.items.add(await get(f, f, 'image/jpeg'));
  ins[2].files = di.files; ins[2].dispatchEvent(new Event('change', { bubbles: true }));
  for (let i = 0; i < 30; i++) {
    await new Promise(r => setTimeout(r, 2000));
    const rows = [...document.querySelectorAll('.dz-preview-row')];
    if (rows.length === 5 && rows.every(r => r.className.includes('dz-complete'))) break;
  }
  const rows = [...document.querySelectorAll('.dz-preview-row')].map(r => r.className.includes('dz-complete') + ' ' + r.innerText.replace(/\s+/g, ' ').slice(0, 34));
  return rows.join(' | ') + ' ids:' + document.querySelector('#attachmentIds').value.split(',').filter(Boolean).length + ' ' + (document.body.innerText.match(/\d+ of 20 images/) || [''])[0] + ' link:' + (document.body.innerText.match(/ko-fi\.com\/s\/\w+/) || [''])[0];
};
window.kofiClone = async () => {
  const a = [...document.querySelectorAll('a')].filter(a => a.innerText.trim() === 'Clone')[0]; a.click();
  await new Promise(r => setTimeout(r, 1200));
  const b = [...document.querySelectorAll('button,a')].find(x => /Yes, create a copy/i.test(x.innerText) && x.offsetParent);
  b.click(); return 'cloning';
};
window.kofiCat = async (want) => {
  const btn = [...document.querySelectorAll('button')].find(b => b.innerText.trim() === 'Add categories'); btn.click();
  await new Promise(r => setTimeout(r, 1000));
  const dlg = document.querySelector('.category-modal'); if (!dlg) return 'NO CATEGORY MODAL';
  const items = [...dlg.querySelectorAll('li, label, .category-item, div')].filter(e => e.children.length <= 3 && /^[a-z ]+$/i.test(e.innerText.trim()) && e.querySelector('input[type=checkbox]'));
  const out = [];
  for (const it of items) {
    const name = it.innerText.trim().toLowerCase(); const cb = it.querySelector('input[type=checkbox]');
    const should = name === want.toLowerCase();
    if (cb.checked !== should) { (it.querySelector('label') || cb).click(); await new Promise(r => setTimeout(r, 200)); }
    out.push(name + '=' + cb.checked);
  }
  const save = [...dlg.querySelectorAll('button')].find(b => b.innerText.trim() === 'Save'); if (save) save.click();
  return [...new Set(out)].join(',');
};
