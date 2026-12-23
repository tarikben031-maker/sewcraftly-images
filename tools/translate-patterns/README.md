# FR / DE / NL versions of the English pattern posts

> **PAUSED since 23 Dec 2026, 10:45 (user's decision): only English publishes until AdSense accepts the site.** The 192 scheduled FR/DE/NL posts (64 patterns) were set back to **draft**, none had gone live. The 34 patterns already public in FR/DE/NL stay public. English schedule untouched. Do not schedule or publish any translation (FR, DE, NL, ES) before he says AdSense is accepted. Then: give the drafts new dates, one pattern per day in the order of `plan.txt` (the old dates are in `plan.txt` and `state.json`; the days in the past must be shifted), set `status: "future"` + `date`, never before the English post.

Rule of the user (23 Dec 2026): every English pattern post gets FR, DE and NL; **one pattern per day** goes live (FR 9–12 h, DE 13–16 h, NL 17–20 h, Casablanca time), oldest published post first, then the scheduled ones. A translation never goes live before its English post. No social share for translations.

`plan.txt` = the queue in order (EN post id, SC code, day). A line starting with `x` is done.

## One batch
1. `python3 list.py src <ID>`: prints the texts to translate (`n|text`, md-lite: `**bold**`, `[text](t:zip)` = tutorial, `[text](p:slug)` = pattern post). It freezes the numbering in `tr/<ID>.seg.json`.
   If the English post changed or is new, refresh `src/<ID>.json` first (keys: id,date,status,slug,link,modified,title,raw,ex,cat,tags,fm,kw,seot,code).
2. Write `tr/<ID>.txt` with `@fr`, `@de`, `@nl` blocks (see `tr/3846.txt`): title, slug, seot (max 65), desc (max 155), kw, exc, cov (title lines split by |), sub, then every number.
   Native sewing-blog tone: FR vous, DE du, NL je. No inches or yards. Women sizes: FR 36–56, DE/NL 34–54; men 35–52; kids US 2–18. Local search keyword first (Google autocomplete hl/gl = fr, de, nl). Tutorial sentence: English, other language on request after purchase.
   `p:` links must point at a pattern whose translation is already out before that day (`state.json`); otherwise pick another related one.
   New repeated sentences go in `dict.txt`, table labels in `cells.txt` (EN ¦ FR ¦ DE ¦ NL).
3. `python3 build.py src out <first day> <ID> <ID>…` -> must end with ERR [] everywhere; WARN = numbers missing in the translation, check them.
4. `python3 covers.py src out <ID>…` then `python3 sheet.py sheet.jpg out/*.jpg` and LOOK at the covers. EN cover = `SCxxxx/…-pattern-pdf-SCxxxx.jpg` of this repo or `covers-en/`.
5. `./pushbatch.sh out <ID>…` prints the commit sha.
6. Publish as scheduled posts:
   - Chrome, signed-in wp-admin tab: see the header of `browser.js` (`run([ids])`), about 20 s per pattern.
   - wp-admin signed out: open https://sewcraftlypatterns.com/wp-admin/ in his Chrome/Edge and ask him to click "Log In" himself with "Remember Me" ticked (never type or submit the password; the sign-in card does not work on this page). Everything before this step is already pushed, so publishing can wait: the queue has several days in advance. The WPVibe `body` argument cannot come from a file, so posting 40 KB per language that way costs too many tokens.
7. Check: 3 posts future with the right date, `hreflang`/Polylang links on the DE post, preview of one of them. Mark the lines `x` in `plan.txt`, `git rm` the batch from `tmpup/`, push.

## New English patterns
At the start of a batch, list the English pattern posts (publish + future, content contains `pp-post`) that are neither in `plan.txt` nor in `state.json`, add them at the end of `plan.txt` (next free days, never before the English date) and save their `src/<ID>.json` from a signed-in tab.

## Existing categories without translation
Jumpsuits, men's tops and men's shorts were created in FR/DE/NL on 23 Dec 2026 (`extra_cats.json`). Another missing category: create it with `POST /wp/v2/categories?lang=xx`, link it from `term.php` (`term_tr_lang[..]`), add it to `extra_cats.json`.

## Spanish (ES), drafts only
Rule of the user (23 Dec 2026): all 98 patterns are translated into Spanish but **not scheduled and not published**: they stay drafts until AdSense accepts the site. When he says AdSense is accepted, give each draft a date (one pattern per day, oldest first) and launch the language.

- Format `tr/<ID>.es.txt`: `t|` title, `la|` "la falda ..." / "el vestido ...", `desc|` (max 155), `kw|`, `cov|line1|line2`, `sub|`, then `n|text`. Style: tu, es_ES, women 36-56 (US 00/0 = 36, then +2 as FR), decimal comma, cm only. Fixed sentences and tables: `es-dict.txt`, `es-cells.txt`, `es-terms.json` (categories, tags), slugs `es-slugs.txt`.
- `python3 es.py list <ID>` -> translate -> `python3 es.py build <out> <ID>` (ERR must be [], size WARNs are harmless) -> look at the covers with `sheet.py` -> `./pushes.sh <out> <ID>` prints the sha.
- Browser (signed-in wp-admin tab): set `SHA`, eval `browser.js` then `browser-es.js`, `runES([ids])` not awaited, poll `LOG` / `ST.done`. It creates the draft, the cover and the Rank Math fields, then links it in Polylang; running it again is safe (EXISTS / ALREADY).
- Spanish is hidden from visitors by the WPCode snippet "SewCraftly: Spanish (ES) hidden until launch" (id 5041: no menu entry, no hreflang, not in the sitemap, `/es/` redirects to the home page when signed out). **At launch: switch that snippet off.**
- Tutorials, tools, info pages, menus, interface and category texts in Spanish are ready too (drafts / hidden): see "Pages, menus and interface".
- A new English pattern also gets its ES draft.
- Run one browser batch at a time (two at once gave a 503) and poll every ~2 minutes, or Edge puts the tab to sleep and the run stops (then open a new tab and run the list again).

## Italian (IT), drafts only: HOW TO CONTINUE
**FINISHED on 23 Dec 2026: all 98 patterns are translated (`tr/*.it.txt`, `todo` is empty) and saved as Italian drafts linked in Polylang. Nothing left to translate.** Use the steps below only for a NEW pattern (add its line to `it-keys.txt` first) or to redo one. When AdSense has accepted the site and he asks for it: publish the drafts and take `it` out of the list in WPCode snippet 5041. Checked on 23 Dec 2026: 98 IT posts, all drafts, no dead internal link, nothing Italian visible signed out.
Tutorials, tools, info pages, menus, interface and category texts in Italian are ready too (drafts / hidden): see "Pages, menus and interface".
If the run logs `"undefined" is not valid JSON` or `Failed to fetch`, the host is showing its "Checking your browser" page: load the wp-admin list again in the tab, wait until it opens by itself, then run the missing IDs again.

Asked on 23 Dec 2026: all 98 patterns in Italian, **one by one, as drafts** (never scheduled or published before AdSense accepts the site), with strong SEO. The setup is finished: language `it` in Polylang, categories and tags (`it-terms.json`), hidden from visitors by WPCode snippet 5041 (list `es`, `it`). Keywords, titles and slugs of all 98 are decided in `it-keys.txt` (Google Italy autocomplete, 23 Dec 2026): do not redo that research, do not change a slug.

1. `python3 it.py todo` -> next IDs, biggest demand first. Take 1 to 3 per round.
2. `python3 it.py list <ID> > /tmp/l.txt`, read all of it (long files in two parts). Write `tr/<ID>.it.txt`: `la|` with its article (la gonna / il gilet / l'abito / i pantaloni / gli shorts / lo scamiciato), `desc|` max 155 characters and starting with the main keyword + gratis, `cov|line 1|line 2`, `sub|`, then `n|text` for **every** number listed (numbers under MEMORY are left out). Title, slug and focus keywords come from `it-keys.txt`. Straight apostrophes are fine (converted). Models to copy the tone from: `tr/287.it.txt`, `tr/232.it.txt`, `tr/155.it.txt`, `tr/329.it.txt`. The Spanish `tr/<ID>.es.txt` shows how each number was understood.
3. `mkdir -p /tmp/it; python3 it.py build /tmp/it <ID>...`: ERR must be [] (size WARNs are harmless). `python3 sheet.py /tmp/s.jpg /tmp/it/*.jpg` and look at the covers.
4. Clear the last batch: `rm -f /home/claude/sewcraftly-images/tmpup/*` as its own command (full path of the clone, no `cd` in the same command, or the safety check stops it), then `L=it ./pushes.sh /tmp/it <ID>... | tail -1` prints the sha.
5. Chrome, signed-in wp-admin tab (if signed out he signs in himself, never type the password):
   `window.SHA='<sha>';for(const f of ['browser.js','browser-draft.js'])eval(await fetch(`https://raw.githubusercontent.com/tarikben031-maker/sewcraftly-images/${SHA}/tools/translate-patterns/${f}`).then(r=>r.text()));runD('it',[ids]);` then poll `LOG.map(x=>x.slice(0,140)).join('\n')+' '+ST.done` with waits in the same tab (at most 2 minutes apart, or Edge puts the tab to sleep; then open a new tab and run the list again, it is safe). Each ID needs `it ... draft` and `link ... OK`. One run at a time (two at once gave a 503).
6. Clear `tmpup/` (as in 4), commit, push.
At the end: 98 posts in `edit.php?lang=it`, all drafts; signed out nothing Italian on `/`, `/it/`, a pattern post and `post-sitemap.xml`.

**SEO rules:** main keyword (first in `it-keys.txt`) in text 1 (cover alt), in the first sentence of text 8 (or the paragraph with "This free ... sewing pattern"), in alt texts 9 to 13, once or twice more where natural; never stuffed. Link texts use the target's title words ("cartamodello pantaloni a zampa"). Links `[text](p:<en-slug>)` to tool pages (converters, calculators) are left out: keep the words without the link.

**Sizes:** women US 00/0 = 40, 2 = 42, 4/6 = 44, 8 = 46, 10 = 48, 12 = 50, 14 = 52, 16 = 54, 18 = 56, 20 = 58, 22 = 60; men 35-52 and kids US 2-18 as they are. cm only, decimal comma, `20%` without space, "168 cm".

**Words:** tu form. margine di cucitura, orlo, scollo, paramontura (facing), fliselina termoadesiva, pince/pinces, piega, arricciatura, cinturino (waistband), sprone (yoke), giromanica, colmo della manica, polsino, listino del colletto (collar stand), finta (placket), patta (fly), rever, tacche (notches), sulla piega (on the fold), dritto/rovescio, drittofilo, fianchetto (side front/back), cuciture princesse, fianchi/cuciture laterali, cavallo, interno gamba, sfiancato (fitted), svasato, agio (ease), saia (twill), jersey/maglina, tessuto non elastico (woven), punto Milano (ponte), costina (rib), tagliacuci, ago a punta tonda, cucitura di sostegno (staystitch), sottoimpuntura (understitch), filza lenta / molleggiare (easestitch / ease), punto nascosto (slipstitch), punto strega (catchstitch), cucire nel solco (stitch in the ditch), incidere le curve (clip), rifilare (a scalare) (trim, grade), tasca a filetto (welt), tasca applicata (patch), sacchetto tasca, coulisse, occhiello metallico, spalline (straps), spalline imbottite (shoulder pads), baschina/peplum, manica a sbuffo (puff), a palloncino (bishop), a campana (bell), a pipistrello (batwing), foderato, cuscino da sarto, principiante con un po' di pratica (confident beginner).

## Pages, menus and interface (ES, IT; gaps of FR, DE, NL)
**FINISHED on 23 Dec 2026.** All 28 English pages (tutorials, tools, info pages) exist in ES and IT as **drafts** linked in Polylang, with covers and Rank Math. `how-to-finish-seams` (2256) and `made-by-you` (2805), the only two missing in FR / DE / NL, are drafts there too. The four refund pages are linked together. `how-to-sew-darts` (2279) is still a draft in English and is not translated.

Hub pages: ES 5785, IT 5852 (FR 963, DE 962, NL 1970). Menus: "Menú principal ES" (665) and "Menu principale IT" (666), assigned to the main menu place.

**A new or changed page**
1. Save the English page as `pages/src/<ID>.json` ({ID, post_name, post_parent, post_title, post_content, post_excerpt}).
2. `python3 pg.py list <ID>` prints the texts still to translate, `number|text`. Write `pages/tr/p<ID>.txt` with `number|spanish ¦ italian`, and `pages/tr/p<ID>.fr.txt` (`.de`, `.nl`) with `number|text`. The same number is the same text on every page. Links `[text](k)`, `**bold**`, ` // ` = line break.
3. Add title, slug, SEO title (max 65), description (max 158) and keywords to `pages/meta.json`, then `python3 pages/href.py` (links of all pages, terms and patterns; also makes `more.<lang>.html`).
4. `python3 pg.py build <lang> ../../tmpup <ID>...`, ERR must be []. Labels in drawings must stay short (compare with the English length).
5. Covers: tutorials are drawn in the browser over the English cover (`pages/covers.json`, `browser-covers.js`). Tools: screenshot of the calculator in that language (600x710, light mode), then `python3 tool-covers.py <shots> ../../tmpup <lang> <ID>...` (`pages/tool-covers.json`).
6. Push, then in the signed-in wp-admin tab: set `SHA`, eval `browser.js`, `browser-draft.js`, `browser-covers.js`, `browser-pages.js`, then `await window.nonce(); await cvInit(); runP('es',['<ID>',...])` (not awaited), poll `LOG` / `ST.done`. Each ID needs `draft` and `link ... OK`. `runC(lang,{ID:pageId})` = tool covers, `runT()` = category texts (`python3 terms-text.py` first, texts in `pages/terms-text.txt`), `runL('es')` = links of the pattern posts.
- **Two languages must never share a slug**: the site finds a page by its slug, and on 23 Dec 2026 the Spanish A4 to A0 page overwrote the French one for about two minutes (same slug; put back from the revision). `browser-pages.js` now stops with SLUG TAKEN.

**Interface texts**: snippet 945 (all languages) reads the ES / IT texts from snippet **5760** "SewCraftly: Spanish and Italian interface (texts, menus)", source in `interface/` (`ix.py` + `ix.tpl.php` -> `ix.php`). To change a snippet: `tmpup/p<ID>.json` = {id, p:[[old,new,count]], sha} and `browser-snip.js` (`runS([ID])`), which saves only if the result is exactly the expected code. Calculators: `browser-tools.js`. A new item in the English menu: add its label to `LAB` in `ix.py`, save 5760, then open `/wp-admin/?sc_ix_menus=<REST nonce>` (rebuilds both menus).

Checked on 23 Dec 2026: 62 new pages, all drafts; signed out nothing ES / IT on the home pages, `/es/`, `/it/`, hreflang or the sitemaps; no English text left on the ES / IT pages (only the picture of The Sewist's Handbook and the customers' reviews). Fixed on the same day in 945 (copy in `interface/snippet-945.php`): the footer of the FR, DE and NL pages linked to the English About, Contact, Privacy and Terms pages; now each language links to its own. After a change in 945 or 5760: LiteSpeed Cache > Purge All.

**Launch of ES and IT (only when AdSense has accepted the site and he asks for it)**
1. Publish the draft pages first (hub, then the rest), then date the pattern drafts.
2. Take `es` / `it` out of the list in snippet 5041 (or switch it off).
3. FR / DE / NL: publish the drafts of 2256 and 2805 and add a "finish seams" card to the three tutorial hubs and the item to their menus.
4. Purge the cache, then check `/es/`, `/it/`, the sitemaps and hreflang signed out.
