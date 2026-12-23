# FR / DE / NL versions of the English pattern posts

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
   - wp-admin signed out: WPVibe connector. Per language: `upload_media` (raw GitHub url of the cover, alt text), `rest_api` POST `/wp/v2/posts?lang=xx` with title, slug, content (@@CID@@ / @@CURL@@ replaced by the media id / url), excerpt, categories, tags, featured_media, status future, date, meta (jetpack_publicize_feature_enabled false + the rank_math_* fields of `_rm`). Then link: `term create post_translations pll_sc<ID> --description='<serialized map>'` and `post term set <id> post_translations pll_sc<ID>` for the 4 posts. About 11 calls per pattern, 100 calls a day shared with other work.
7. Check: 3 posts future with the right date, `hreflang`/Polylang links on the DE post, preview of one of them. Mark the lines `x` in `plan.txt`, `git rm` the batch from `tmpup/`, push.
