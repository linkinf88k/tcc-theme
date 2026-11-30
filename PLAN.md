# Update plan: The Chinese Coach theme

Work plan from the full theme review (December 2026). Work top-down: phase 1 blocks launch, the rest can follow.
Read `AGENTS.md` first; its rules still apply.

**How to work through it**
- One task = one focused commit (AGENTS.md §8). Tick the box when it is merged.
- Every UI task must match Demo E at 390px and 1440px and pass `npm run qa` (run `npm i` once first).
- If a task changes or adds a field: update `acf-json/`, `inc/demo-data.json` and the importer so demo content still fills it, then update AGENTS.md §7b.
- Sizes: **S** ≈ under half a day, **M** ≈ 1–2 days, **L** ≈ 3+ days.

---

## Decisions needed before starting

| # | Decision | Options | Recommendation | Blocks |
|---|---|---|---|---|
| D1 ✔ (a) | Form backend | (a) theme handler: saves each lead as a private "Đăng ký" post + email; (b) Contact Form 7 + Flamingo; (c) Fluent Forms | (a): keeps the Demo E markup and Customizer labels exactly, no plugin to style around | 1.1 |
| D2 ✔ (b) | May `assets/js/script.js` be changed? AGENTS.md says "unchanged", but its form block always fakes success and its slider has no pause | (a) allow small edits, keep classes and behaviour; (b) move those blocks into a new `theme.js` and delete them from `script.js` | (b): `script.js` stays a Demo E file minus 3 blocks; WordPress logic lives in `theme.js` | 1.1, 1.5 |
| D3 ✔ | Filter groups for teachers and stories | Teachers: base / exam / talk / work / kids. Stories: hsk / study / work (from Demo E) | Keep the Demo E groups as new taxonomies | 2.3, 2.5 |
| D4 ✔ (a) | Where long page text is edited | (a) SCF fields on each page (via page templates) + SCF options pages for archives; (b) Customizer | (a): the Customizer stays for site-wide and homepage settings | 2.8 |
| D5 ✔ (none yet) | SEO plugin | Rank Math or Yoast | Decided: the theme does the basics itself (`inc/seo.php`: meta description, Open Graph, schema) and steps back when a plugin is active. Install Rank Math later only if marketing wants per-page titles/descriptions or redirects | 5.x |
| D6 ✔ | Button on a full class (0 seats) | Keep "Đăng ký"; disable it; or change the wording (CTA rule, AGENTS.md §4) | Done as recommended: same "Đăng ký" label, disabled (`aria-disabled`, not a link), "Hết chỗ" in the meta | 4.2 |
| D7 ✔ (relax) | AGENTS.md §7 asks every UI string to be wrapped in `__()` | Enforce (and ship a `.pot`), or relax for this single-language site | Relaxed: UI labels in `__()`, page copy comes from fields; no `.pot` / `languages/` until a second language is planned | 4.8 |
| D8 ✔ | Chinese labels (eyebrow tags, page-hero words) | Keep fixed in templates, or `*_han` / `*_pinyin` fields as AGENTS.md §7 says | Fields only on page heroes (2.8); keep section tags fixed until the academic team signs them off | 2.8 |

---

## Phase 1: launch blockers (M)

- [x] **1.1 Real form submissions** (D1, D2) · M: done with D1 (a) and D2 (b) without editing `script.js` (theme.js stops the event first). Nonce replaced by a signed timestamp (page caching). Consent = privacy-policy link after the note; it shows once Settings › Privacy has a published page.
  - Today `script.js` stops every submit and shows "Cảm ơn" without sending anything: all leads are lost.
  - New `inc/leads.php`: `admin-post` handler with nonce + honeypot + simple rate limit; saves a private `dang_ky` post (name, phone, goal, level, campus, source page, document requested); emails the address set in the Customizer.
  - Front end: submit with `fetch`, show the success message only after the server confirms, show the error message otherwise. Keep the existing markup and Customizer labels.
  - Validation: Vietnamese phone pattern (`0` or `+84` + 9–10 digits), error box `role="alert"`, fields linked with `aria-describedby`.
  - Consent line under the button with a link to the privacy policy (Customizer field; required by Decree 13/2023 on personal data).
  - Done when: a test lead appears in admin and the email arrives; a failed request shows the error; QA passes.
- [x] **1.2 "Nhận tài liệu" sends the document name** · S: done (`data-doc` + theme.js; saved as `lead_doc`).
  - Buttons on Tài liệu get `data-doc="…"`; clicking fills a hidden field in the register form and scrolls to it.
- [x] **1.3 One source for contact details** · M: done. Privacy page = WordPress Settings › Privacy (not a Customizer field). No "show in footer" field: all campuses show, ordered by slug. Campus title field added ("Học online" vs term name "Online").
  - New Customizer section "Thông tin liên hệ" (hotline, email, Zalo, Messenger, Facebook, TikTok, privacy-policy page).
  - Campus details as term fields on `co_so` (address, phone, hours, map URL, show-in-footer order).
  - Footer, register form, floating buttons and the Liên hệ page read from these. Remove the duplicate phone/email/social/campus fields from the "Form đăng ký" and "Chân trang" sections.
  - Done when: changing the hotline once updates all 4 places.
- [x] **1.4 Remove thin pages from Google** · S: done, with one change: `lop_hoc` stays public because its archive is the Lịch khai giảng page; single class URLs redirect 301 to it instead of 404. User sitemap removed too. Rewrite rules refresh via `$version` in `inc/cpt.php`.
  - `lop_hoc` and the taxonomies `trinh_do`, `co_so`, `nhom_khoa_hoc`: `publicly_queryable => false`, excluded from the WordPress sitemap; flush rewrite rules on theme switch.
  - Done when: `/lop-hoc/<slug>/` and `/trinh-do/<slug>/` return 404 and `/wp-sitemap.xml` lists only pages, posts, teachers, courses and stories.
- [x] **1.5 Accessibility quick fixes** (D2) · S: done in theme.js / theme.css, script.js unchanged. Pause button is added by JS (no autoplay = no button).
  - Skip link "Bỏ qua menu" visible on focus (`.sr-only:focus` in `theme.css`).
  - Mobile menu: Escape closes it, focus returns to the toggle, label switches "Mở menu" / "Đóng menu".
  - Testimonial slider: pause/play button (WCAG 2.2.2), on the homepage and Học viên.
  - Schedule tabs: arrow keys + roving `tabindex`.
- [x] **1.6 Sample notes only for editors** · S: done (11 notes).
  - Helper `tcc_sample_note( $text )` (like `tcc_empty_note()`) replaces every hard-coded `.x-sample` / `.demo-flag` paragraph, so visitors never see "Nội dung mẫu".
- [ ] **1.7 Content checklist for the client**: waiting for content. Dashboard notice (`inc/launch.php`) lists what is still a placeholder, with a "Sửa" link for each.
  - Real hotline, email, campus addresses, opening hours, map links, social links.
  - Written conditions for "hoàn 100% học phí" before that claim stays on the site.
  - Academic team checks every Chinese word and pinyin (AGENTS.md §3).

## Phase 2: content from admin instead of samples (L)

Order matters: course detail adds the class → course link that the teacher profile reuses.

**Done (December 2026).** Notes: the course-list button keeps Demo E's link to Lộ trình (editable); stories list shows all stories (no pagination); article chips are category links with real pagination; Zalo/Messenger share use the phone's share sheet (or copy the link), Facebook uses its sharer; demo copy for every new field is in `inc/demo-data-content.php`.

- [x] **2.1 Course list** (`archive-khoa_hoc.php`) · S
  - Loop `khoa_hoc` with the existing `template-parts/cards/course.php`; chips from `nhom_khoa_hoc` term names (slugs `cert`/`work`/`org` fixed); heading count from the real number of courses.
  - Page text and the 3 "Chọn theo mục tiêu" cards: SCF options page "Trang Khóa học" (D4).
  - Check Demo E for the bottom "Đăng ký học thử miễn phí" button: it currently links to Lộ trình instead of `#dang-ky`.
- [x] **2.2 Course detail** (`single-khoa_hoc.php`) · L
  - New course fields: facts (entry level, outcome, duration, session length, class size, format), outcomes list, curriculum (repeater: title, meta, items), "dành cho" list, teacher (relationship), FAQ (repeater), price note, CTA ticks.
  - New class field `class_course` (relationship) → "Lớp sắp khai giảng" box lists that course's next classes.
  - "Có thể bạn quan tâm": other courses in the same `nhom_khoa_hoc`.
- [x] **2.3 Teacher list** (`archive-giao_vien.php`) · M
  - New taxonomy `chuyen_mon` (D3) for the chips; cards from existing `teacher_*` fields + photo; alt text = teacher name.
  - Selection criteria box ("Mỗi Coach đều qua 3 vòng"): options page "Trang Giáo viên".
- [x] **2.4 Teacher profile** (`single-giao_vien.php`) · M
  - From fields: name, degree, role, quote, pills, facts (new: experience, students, format), about = editor content, timeline (repeater), stories (relationship → `cau_chuyen`), courses (relationship → `khoa_hoc`), next classes (via `class_course`, or new `class_teacher`).
- [x] **2.5 Stories + Học viên page** · M
  - `single-cau_chuyen.php`: article = editor content, lead = `story_quote`, result facts (repeater), "Câu chuyện khác" = other stories.
  - New taxonomy `nhom_cau_chuyen` (D3); Học viên page loops stories and the testimonial slider from `cau_chuyen` (same source as the homepage); stats row → page fields.
  - Pagination vs chips: chips filter only what is on the page, so either list all stories (recommended while under ~30) or turn chips into term links.
- [x] **2.6 Articles + Tài liệu page** · M
  - Tài liệu loops Posts: featured = sticky post, chips = categories (slugs `pron`/`hanzi`/`hsk`/`news`), real pagination (chips become category links).
  - Every post uses the designed article layout (today only slug `bai-viet-mau` does): reading time, table of contents built from the post's h2s, working share links (Facebook, Zalo, Messenger), related posts from the same category.
  - Free downloads list → repeater on the Tài liệu page (feeds 1.2).
- [x] **2.7 Mega menu** · S
  - Items from courses with a new "Hiện trong menu" checkbox (image, title, short line); CTA text from the "Đầu trang" Customizer section.
- [x] **2.8 Page templates + page fields** (D4, D8) · L
  - Replace slug matching in `page.php` with page templates (`Template Name:`), so renaming a page no longer drops its design; `tcc_url()` finds pages by template instead of by slug.
  - Shared `template-parts/page-hero.php` + "Page hero" field group (breadcrumb from the page tree, h1 = title, lead, Chinese word han/pinyin + Vietnamese label).
  - Fields per template: Giới thiệu, Lộ trình (level table = repeater), Liên hệ (FAQ repeater; channels from 1.3), Lịch khai giảng info boxes (options page).
  - Editor notice on pages whose body text is not used.
- [x] **2.9 Schedule tab labels from terms** · S
  - Tab labels from `trinh_do` term names, short mobile label from the term description; slugs stay fixed.

## Phase 3: performance (S–M)

Baseline (Local, default content): homepage 84 DB queries; 49 `<img>` without width/height, 41 without lazy loading.

- [x] **3.1 Fewer queries** · S: `get_the_terms()` instead of `wp_get_post_terms()` in `cards/course.php` and `cards/class.php` (17 queries on the homepage); one query for all schedule tabs instead of 4.
- [x] **3.2 Images** · S: width/height + `loading="lazy"` on the remaining static images (most disappear in phase 2); size parameter for `tcc_mod_img()`; compress / WebP the bundled `assets/img/p/` fallbacks (3.3 MB).
- [x] **3.3 Self-hosted fonts** · M: Inter + Montserrat (latin + vietnamese subsets, only the weights `style.css` uses), Noto Sans/Serif SC subset to the characters on the site; `@font-face` in `theme.css`, drop the Google Fonts request and preconnects.
- [x] **3.4 Cache busting + defer** · S: version CSS/JS by file modification time (or theme version bumped per release); `'strategy' => 'defer'` for scripts.
- Done when: QA passes, homepage ≤ 70 queries, Lighthouse mobile scores recorded before and after in the commit message.

**Done (December 2026).** Measured on Local (Playwright, 390px, cold cache; Lighthouse not installed):

| | Before | After |
|---|---|---|
| DB queries: home / khoa-hoc / lich-khai-giang | 103 / 86 / 82 | 57 / 32 / 39 |
| Home transfer | 3.8 MB | 3.0 MB |
| External requests: home / khoa-hoc | 19 / 16 | 13 / 10 |
| Images with width/height | 0 | all |
| CLS (worst page) | 0.014 | 0.000 |
| Bundled JPEGs | 3.4 MB | 2.8 MB (max 1200px, q80) |

Notes: Chinese fonts stay on Google Fonts (sliced per character; self-hosting all slices adds 10–20 MB, subsetting breaks new text). Options-page values are autoloaded (`tcc_autoload_options()`). Added `img { height: auto }` (also fixes stretched WordPress uploads). Page heights unchanged on 13 pages × 2 widths.

## Phase 4: admin and maintenance (M)

- [x] **4.1 Class admin list**: done in `inc/admin.php`: columns Khai giảng (with "Đã khai giảng (ẩn trên web)"), Lịch học, Số chỗ còn ("Hết chỗ" in red), Hình thức, plus the existing level/campus columns; sorted by start date by default; views "Sắp khai giảng (n)" / "Đã khai giảng (n)". **No cron**: every front-end query already hides classes whose start date has passed, so unpublishing would only lose the history.
  - columns for start date, seats, level, campus; sort by start date; daily cron sets past classes to draft (or a "Đã khai giảng" filter).
- [x] **4.2 Full classes** (D6): done in `cards/class.php` + `.e-class .btn.is-full` in theme.css.
- [x] **4.3 Empty testimonials**: the slider was already hidden with no stories; editors now also get the note when only the video card is left.
- [x] **4.4 Demo importer** only when `wp_get_environment_type()` is not `production` (`tcc_demo_allowed()`; `define( 'TCC_DEMO', true )` forces it, e.g. on a staging server that does not set the type). Menu, form handler, `wp tcc demo` and the "Nhập dữ liệu mẫu" link in empty notes all check it.
- [x] **4.5 Icons**: `tcc_icon()` has the full set (22 icons); no pasted `<svg>` left in templates. Rendered HTML identical on 29 pages.
- [x] **4.6 Split `inc/customizer.php`**: sections in `inc/customizer/<id>.php` (each returns its array, loaded in its own scope); the engine stays in `inc/customizer.php`. Same 11 sections / 186 fields (hash compared).
- [x] **4.7 Checks**: `phpcs.xml.dist` (WordPress-Extra; whitespace/layout sniffs off for the Demo E templates) passes with 0 issues; `composer.json` (`composer install`, `composer run lint`); `.github/workflows/checks.yml`: `php -l` on PHP 8.1 + 8.3 and phpcs on every push / PR; mobile QA by hand (Run workflow + staging URL) because it needs a live WordPress with demo content.
  - Fixed on the way: 14 missing translator comments, reserved words as parameter names (`$default`, `$class`, `$object`, `$parent`), `$link` WP global overwritten.
- [x] **4.8 Housekeeping**: `screenshot.png` (homepage, 1200×900); D7 relaxed; inline `style=""` moved from 4 page templates into modifier classes in `theme.css` (`.x-facts-2x2`, `.is-flush`, `.is-top`, `.is-boxed`, `.x-person.is-row`), same rendering.
- [x] **4.9 Docs**: README (dev tools, Customizer sections, leads, demo import rule, checks); AGENTS.md §7b.

## Phase 5: SEO (S)

- [x] **5.1** SEO basics (D5, no plugin needed): `inc/seo.php` prints meta description (the text under each H1: hero lead, options-page lead, excerpt, `course_intro`, `teacher_intro`, `story_lead`, category description), Open Graph + Twitter card (featured image → bundled demo image → share image). Customizer section "SEO & chia sẻ" (`inc/customizer/seo.php`): homepage description + default share image. Titles: WordPress `title-tag` ("Page – The Chinese Coach"). With Rank Math / Yoast / SEOPress / AIOSEO active the theme prints none of this.
- [x] **5.2** Breadcrumbs: the Demo E breadcrumb stays (`page-hero.php`, own hero on Giới thiệu); a `BreadcrumbList` is printed from the same crumbs (posts get category link + title). Skipped when Yoast is active or Rank Math breadcrumbs are on.
- [x] **5.3** Schema (JSON-LD, filter `tcc_schema`): `Course` on course pages (level, price only when it is a number, upcoming classes as `CourseInstance` with mode / start date / campus), `FAQPage` from `course_faq` and `contact_faq` (always, plugins do not build these), `EducationalOrganization` with campuses as `Place` + `WebSite` on the homepage (no plugin).
- [x] **5.4** Sitemap checked: 43 URLs (posts, pages, teachers, courses, stories, categories), all 200; classes, level/campus terms and authors 404. No slug changed in phase 2, so no redirects needed (WordPress already redirects renamed posts; renamed **pages** do not redirect: add one by hand or with Rank Math's redirections if a page slug is changed after launch). WordPress's own "Chào mọi người" post and "Trang mẫu" page are in the sitemap: the Dashboard go-live notice now lists them until they are deleted.

**Measured after phases 4–5:** DB queries unchanged (home 57, khoa-hoc 32, lich-khai-giang 39); QA passes on 15 pages × 7 widths; lead form e2e passes; phpcs 0 issues.

## Phase 6: go-live checklist

- [ ] All phase 1 tasks done and 1.7 content in place; no sample notes visible when logged out.
- [ ] Lead email delivery through SMTP (e.g. WP Mail SMTP) tested from the live server.
- [ ] Conversion tracking on the form success (GA4 / Meta event), if ads will run.
- [ ] Caching plugin, backups, Search Console with the sitemap submitted.
- [ ] Final `npm run qa` on the live URL for all pages; home height within targets.
