# The Chinese Coach – WordPress theme: rules for AI agents and developers

This theme turns **Demo E** (static HTML in `design/demo-e/`) into a WordPress theme. Demo E is the approved design. When in doubt, match Demo E exactly at 390px and 1440px.

## 1. Sources of truth
- Design: `design/demo-e/` (open `index.html` and the 12 sub-pages in a browser).
- Copy: `design/Nội dung thiết kế website TCC.docx`. All copy is Vietnamese. Do not invent claims, numbers or names; sample content stays marked as sample.
- Brand: Brand Guideline v1.1 (violet palette, gold accent < 5%, 田字格 grid motif).
- Never edit files in `design/`. They are the reference.

## 2. Brand tokens (already in `assets/css/style.css`, do not redefine)
| Token | Value | Use |
|---|---|---|
| `--violet` | #57068C | primary, links, active states |
| `--night` | #1A0229 | footer, darkest bands |
| `--deep` | #330662 | dark bands (roadmap, register form) |
| `--violet-m1` | #702B9D | hover |
| `--violet-m2` | #7B5AA6 | icons, tags, pinyin |
| `--violet-l1` | #AB82C5 | 田字格 lines on violet |
| `--violet-l2` | #EEE6F3 | soft bands, card ground |
| `--gold` | #F4CD30 | main CTA + highlight only. **Never white text on gold.** |

Fonts: Montserrat (headings, buttons), Inter (body), Noto Sans SC / Noto Serif SC (Chinese). No other fonts. Inter + Montserrat are self-hosted (`assets/fonts/`, `assets/css/fonts.css`, variable fonts, latin / latin-ext / vietnamese); the Chinese fonts load from Google Fonts (`inc/enqueue.php`). A new weight must stay inside the ranges in fonts.css (Inter 400–700, Montserrat 500–800).

## 3. Layout and colour rhythm
- Sections alternate white → soft violet (`band-soft`) → deep violet (`band-deep`). Two neighbouring sections never share a background.
- One card system: radius `var(--radius)` (14px), 1px `var(--line)` border, light shadow. No polaroids, tape or heavy shadows (the only polaroid is the small one in the Community strip).
- 田字格 grid appears in at most 3 places: hero, HSK roadmap, register form.
- Every section title has a small Chinese label + pinyin above it:
  `<p class="eyebrow"><span class="e-tag"><b lang="zh">选择</b>xuǎnzé</span>Vì sao chọn The Chinese Coach</p>`
  Chinese words and pinyin must be checked by the academic team before launch.

## 4. CTAs (fixed wording; buttons are editable by the client in the Customizer, these are their defaults)
- Main CTA, gold: **"Đăng ký học thử miễn phí"** (header, hero, sections, form submit).
- Secondary CTA, outline: **"Nhận tư vấn"**.
- Only exception: the per-class button in the schedule says **"Đăng ký"**.
- Do not add other labels ("Giữ chỗ", "Đăng ký tư vấn", "Tư vấn lộ trình"...).
- The promo lives only in the top bar (text + "Xem ưu đãi" link, no countdown).

## 5. Typography – mobile (≤ 640px)
- Only 6 sizes: **14 / 16 / 18 / 22 / 28 / 32px**. Nothing below 14px (logo and decorative Chinese characters excepted).
- Reading text (p, li, card descriptions, buttons, form labels, footer links) = 16px. 14px is only for meta: pinyin, eyebrow, badges, dates, notes.
- h3 = 18px, h2 = 28px, h1 = 32px.
- Never truncate text with "…" / line-clamp in section intros or descriptions.
- The type scale is appended at the end of `style.css` ("DEMO E – mobile type scale"). New components must use these sizes; do not add new ones.

## 6. Mobile UX rules (≤ 640px)
- **No horizontal scrolling of the page** at 320, 360, 390, 412, 768, 1024, 1440px.
- **No hidden content behind sideways drag.** Few items (≤ 4–6) → vertical list or 2-column grid. Many items (teachers) → carousel **with visible arrows + "1 / N" counter**, next card peeking, no grey scrollbar.
- Tabs/filters: all options visible. 4 tabs → one segmented control with 4 equal cells; filter chips → 2-column grid; shorten labels on mobile with `<span class="e-long">…</span><span class="e-short" aria-hidden="true">…</span>`.
- Tables → stacked cards on mobile (see `.x-table` rules).
- Tap targets ≥ 44px high (links in lists, footer links, top-bar link, slider dots, icons).
- Hero: headline + main CTA must be visible in the first 390×844 screen.
- Mobile menu: active item = violet bold text + gold bar on the left, rows flush; menu opens right under the header (`--nav-top` set by JS).
- Home page height targets: desktop ≤ 7,500px, mobile ≤ 11,500px. Check after every change to the home page.

## 7. WordPress structure
- Classic PHP theme + **Secure Custom Fields** (SCF, free fork of ACF on wordpress.org; field groups saved as JSON in `acf-json/`). No page builders. Do not use or require ACF / ACF Pro. SCF keeps the ACF API (`get_field()`, `acf/...` hooks, `acf-json/`), so code using those names is correct. Repeater, flexible content, gallery, clone and options pages are built into SCF.
- Performance rules: assets are versioned by file time (`tcc_asset_ver()`), scripts are deferred, every `<img>` has width/height (`theme.css` sets `img { height: auto }`), lazy loading except the first screen (pass `'loading' => 'eager'`), terms via `get_the_terms()` (cached), not `wp_get_post_terms()`. Homepage target: ≤ 70 DB queries.
- Enqueue `assets/css/style.css` and `assets/js/script.js` unchanged; add new CSS in `assets/css/theme.css` loaded after it. Do not rename existing classes: the JS depends on them.
- Templates:
  - `header.php` (top bar, `wp_nav_menu` + mega-menu walker), `footer.php` (Community strip + footer + floating contact).
  - `front-page.php` = 8 template parts in `template-parts/home/`: hero, why (+ method), teachers, roadmap, courses (+ opportunities), results (+ testimonials), schedule, register.
  - `template-parts/register.php` is shared by every page.
- Custom post types (slugs): `giao_vien`, `khoa_hoc`, `lop_hoc` (schedule), `cau_chuyen` (student stories/testimonials). Articles = default Posts.
- Taxonomies feed the JS filters. Print term slugs into the same attributes the demo uses: `data-cat`, `data-campus`, `data-mode`, tab ids `t-12/p-12`, `t-34`, `t-56`, `t-gt`.
- SCF field naming: `snake_case`, prefixed by context (`hero_title`, `teacher_degree`, `course_han`, `course_pinyin`, `class_start_date`, `class_seats`...). Options-page fields are prefixed per page (`kh_`, `gv_`, `lk_`). Phase-2 groups are `acf-json/group_tcc_*.json` with keys `field_tcc_<name>` (sub fields `field_tcc_<parent>_<sub>`); keep names unique across groups.
- Every Chinese label is two fields: `*_han` and `*_pinyin`.
- Images via `wp_get_attachment_image()` (srcset + alt). Escape all output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).
- Forms: the register form is handled by the theme (`inc/leads.php`), no form plugin. Keep the demo markup/classes.
- WordPress-only JS goes in `assets/js/theme.js` (loaded after `script.js`); `script.js` stays the unchanged Demo E file.
- Text domain `tcc`. UI labels (buttons, aria-labels, admin text, messages) in Vietnamese, wrapped in `__()` / `esc_html__()`, with a `/* translators: */` comment before any string with a placeholder. Page copy comes from fields, not from strings (PLAN.md D7: single-language site, no `.pot` / `languages/` until a second language is planned).
- Icons: `tcc_icon( 'name' )` only (full list in `inc/helpers.php`). Add a new icon there; never paste `<svg>` into a template.
- No inline `style=""` in templates: add a modifier class to `theme.css` (see `.is-flush`, `.is-top`, `.x-facts-2x2`).
- Coding standard: `phpcs.xml.dist` (WordPress-Extra, layout sniffs relaxed for the Demo E templates). Run `composer install` once, then `composer run lint` before committing; GitHub Actions runs it with `php -l` on every push.

## 7b. Current state of the skeleton (update this list as you port)
Helpers (`inc/helpers.php`): `tcc_asset_img()` (bundled image with real width/height, lazy by default; use it for every `assets/` image), `tcc_field()` (SCF or post meta fallback), `tcc_post_image()` (featured image or bundled demo image), `tcc_url()` (Demo E page name → WP URL), `tcc_asset()`, `tcc_icon()` (22 icons: arrow, prev, check, menu, close, play, phone, mail, zalo, messenger, facebook, tiktok, pin, clock, folder, medal, coach, book, audio, chat, chart, target), `tcc_empty_note()`, `tcc_sample_note()` (Demo E "nội dung mẫu" notes, printed only for editors; remove the call when real content is in), `tcc_static_page()`.
Content (`inc/content.php`): `tcc_opt()` (options pages), `tcc_rows()` (repeaters), `tcc_lines()` (one-per-line textareas), `tcc_paras()`, `tcc_image()`, `tcc_story_photo()`, `tcc_page_id()` (page by TCC template), `tcc_upcoming_classes()`, `tcc_class_date()`, `tcc_teacher_name()`, `tcc_read_time()`, `tcc_toc()`, `tcc_initials()`. Shared parts: `template-parts/page-hero.php` (breadcrumb, Chinese tag, H1, lead, 田字格 word), `course-chips.php`, `reviews.php` (testimonial slider + video), `posts-board.php` (category links, cards, pagination), `cards/story.php`.
Contact (`inc/contact.php`): `tcc_contact( 'hotline' | 'email' | 'zalo_url' | 'messenger_url' | 'facebook_url' | 'tiktok_url' )`, `tcc_tel()`, `tcc_campuses()`, `tcc_term_field()`. Never hard-code a phone, email, social link or address: read these.
`assets/js/theme.js` blocks: lead form, "Nhận tài liệu" `[data-doc]` buttons, mobile menu (Escape, label from `data-label-close`), slider pause button (added by JS, not with reduced motion), tab arrow keys.
Customizer (`inc/customizer.php` = engine, `inc/customizer/<id>.php` = one file per section returning its array): add a file there and its id to the list in `tcc_customizer_sections()` (fields via `tcc_cf()`), read with `tcc_mod()` / `tcc_mod_img()`. Live preview re-renders the template part; `[data-reveal]` and `[data-draw]` items are shown immediately in the preview. Sections whose JS binds once on load (sliders, rails, tabs) set `'refresh' => true` to preview with a full reload instead. Sections show only on the homepage unless they set `'everywhere' => true`. Field types: text, textarea, html, url, media, number, select (`choices` callable).

| Where | State |
|---|---|
| `header.php`, `footer.php` | Done. Menus: `primary` (item with CSS class `has-mega` shows `template-parts/nav-mega.php`), `footer_about`, `footer_courses`, `footer_support`. Fallback links when no menu is assigned. Footer: Customizer section "Chân trang (mọi trang)" (`tcc_mod( 'footer', 'key' )`, `'everywhere' => true`): Community strip (image, title, text, 3 links), brand text, 3 menu column titles, campus link labels (map link text; online campus link text + URL), copyright text after "© year". Socials, floating buttons and campuses come from "Contact" below. Icons fixed per position. Header: Customizer section "Đầu trang (mọi trang)" (`tcc_mod( 'header', 'key' )`): top bar promo title + text (both empty hides the bar), link text + URL, header CTA text + link (defaults = §4 wording, `#dang-ky`). Logo and menu toggle fixed. |
| Home `hero` | Customizer section "Trang chủ: Hero" (`inc/customizer.php`, theme mods `tcc_hero_*`, read with `tcc_hero( 'key' )`, live preview via selective refresh): title, lead, 2 CTA buttons (text + link; defaults = §4 wording, `#dang-ky`, page `lien-he`), 3 ticks, image + alt, 2 badges. Old SCF `hero_title`/`hero_lead` are only a fallback (field group disabled). Chinese eyebrow fixed. |
| Home `teachers` | Cards from CPT `giao_vien`. Customizer section "Trang chủ: Giáo viên" (`tcc_mod( 'teachers', 'key' )`): eyebrow, title, intro, lead teacher (`auto` = first with `teacher_is_lead`, `none`, or a teacher ID; deleted/unpublished ID falls back to `auto`), count (incl. lead), "Chuyên môn:" label, button text + link. Previews with full reload (`'refresh' => true`) because the rail JS binds once. |
| Home `courses` | Cards from CPT `khoa_hoc`. Customizer section "Trang chủ: Khóa học" (`tcc_mod( 'courses', 'key' )`): eyebrow, title, intro, 4 opportunities (title + text; Chinese word fixed per position), chip labels (+ optional short mobile label; slugs `cert`/`work`/`org` fixed, they must match `nhom_khoa_hoc` terms), count, 2 buttons (text + link). Empty label hides an item/chip/button; no chips hides the filter bar. Previews with full reload (chip JS binds once). |
| Home `results` | Testimonials from CPT `cau_chuyen`. Customizer section "Trang chủ: Thành tích" (`tcc_mod( 'results', 'key' )`): eyebrow, title, intro, 3 wins (image, kicker, big result, small note, text; empty big result hides the win), reviews sub-title, testimonial count, video card (image, title, meta, link; empty title hides it and the slider goes full width via `.e-no-video` in theme.css), 2 buttons. Previews with full reload (slider JS binds once). |
| Home `schedule` | Customizer section "Trang chủ: Lịch khai giảng" (`tcc_mod( 'schedule', 'key' )`): eyebrow, title, intro, classes per level (`limit` passed to the shared board), 2 buttons. Board tabs/filters stay in `template-parts/schedule-board.php` (shared with the Lịch khai giảng page; level slugs fixed). Previews with full reload (tabs/filter JS binds once). |
| Home `why` (+ method) | Customizer section "Trang chủ: Vì sao chọn" (`tcc_mod( 'why', 'key' )`): eyebrow, title, intro, photo + alt + caption, 6 reasons (title + text, icon fixed per position), method title, 4 steps (image, title, text). Empty title hides a reason/step. Chinese tags fixed. |
| Home `roadmap` | Customizer section "Trang chủ: Lộ trình" (`tcc_mod( 'roadmap', 'key' )`): eyebrow, title, intro, timeline marks (comma-separated), 3 stages (level, title, text), CTA bar text + 2 buttons (text + link). Empty stage title hides the stage; empty CTA text and buttons hide the bar. Chinese tag fixed. |
| `register` (shared form, every page) | Customizer section "Form đăng ký học thử (mọi trang)" (`tcc_mod( 'register', 'key' )`; `'everywhere' => true` shows it on every page, not only the homepage): eyebrow, title, lead, 4 ticks, hotline, email, form title, labels + options (one per line) of the 3 selects, submit text, note, error, success title + text. Name/phone fields fixed (script.js validation). Empty tick/hotline/email/note hides it. Previews with full reload (form JS binds once). |
| `/lich-khai-giang/` (archive `lop_hoc`) | Board from `lop_hoc`; tab labels = `trinh_do` term names (short mobile label = term description). Hero + info boxes: options page Lịch khai giảng › Trang lịch khai giảng (`lk_*`). |
| `/khoa-hoc/` | Loop of `khoa_hoc` (`cards/course.php`), chips = homepage chip labels. Page text: options page Khóa học › Trang danh sách (`kh_*`; `{count}` in the title). |
| Course pages | `single-khoa_hoc` → `pages/khoa-hoc-chi-tiet.php`: group `group_tcc_course_detail` (facts, outcomes, modules, audience, teacher, FAQ, price, ticks, mega-menu fields). Next classes = `lop_hoc` with `class_course` = this course. Related = same `nhom_khoa_hoc`. |
| `/giao-vien/` + teacher pages | List chips = taxonomy `chuyen_mon` (slugs base/exam/talk/work/kids). Card: title, `teacher_title`, excerpt, `teacher_tag`, first 2 `teacher_pills`. Profile: content = Giới thiệu, `teacher_facts`, `teacher_timeline`, `teacher_stories`, `teacher_courses` (+ courses whose `course_teacher` is them) and their next classes. Page text: options `gv_*`. |
| `/hoc-vien/` + story pages | Cards = `cau_chuyen` with `story_headline` (chips = taxonomy `nhom_cau_chuyen`, slugs hsk/study/work); slider = stories with `story_quote`. Story page: content = article, `story_*` fields, large photo `story_photo`. |
| Pages | Page templates `page-templates/tpl-{gioi-thieu,lo-trinh,hoc-vien,tai-lieu,lien-he}.php` (layout in `template-parts/pages/{slug}.php`). Fields: group `Đầu trang (trang TCC)` + one group per template. The editor is hidden on those pages and on the front page. `page.php` still falls back to slug matching for pages without a template. |
| Posts | Every post uses `pages/bai-viet.php` (byline `post_teacher`/`post_role`, read time, contents from h2s, share links, related by category). Tài liệu page: sticky post = featured, 9 per page, chips = category links (`category.php` uses the same list). |
| Contact details (all pages) | Customizer section "Thông tin liên hệ (mọi trang)" (`tcc_contact()`): hotline, email, Zalo, Messenger, Facebook, TikTok; empty hides it everywhere. Read by footer socials, floating buttons, register form and Liên hệ channels. |
| Campuses | Terms of `co_so` (admin: Lịch khai giảng › Cơ sở) with SCF group "Cơ sở" (`campus_title`, `campus_address`, `campus_phone`, `campus_email`, `campus_hours`, `campus_map_url`, `campus_image`), read with `tcc_campuses()` (ordered by slug). Offline campus without phone shows the hotline; campus without email shows the site email. Slug `online` = online layout. Demo values seeded once (`tcc_seed_campuses()`, also run by the importer). Used by the footer and the Liên hệ page. |
| URLs / sitemap | `trinh_do`, `co_so`, `nhom_khoa_hoc` have no public pages (`publicly_queryable` false). `/lop-hoc/<slug>/` redirects 301 to the schedule. Sitemap without classes and users. After changing post types/taxonomies, bump `$version` in `inc/cpt.php` so rewrite rules refresh once. |
| Go-live checklist | `inc/launch.php`: Dashboard notice for admins listing placeholders still live (demo hotline, `#` links, demo campus data, no privacy page, no lead email, WordPress's sample post/page, search engines blocked). Disappears when all are fixed. |
| Register form | Live (`inc/leads.php` + `assets/js/theme.js`). Each lead = private post type `dang_ky` (admin menu "Đăng ký học thử"; meta `lead_phone`, `lead_goal`, `lead_level`, `lead_campus`, `lead_doc`, `lead_source`) + email to the Customizer "Email nhận thông báo" (fallback admin email). theme.js catches the submit before script.js's demo handler and posts to admin-ajax.php; without JS the form posts to admin-post.php and returns with `?tcc_lead=ok|error`. Spam: honeypot `website`, signed start time `tcc_t` (≥ 3 s), 5 per 10 min per IP; no nonce (cached pages). Phone must be Vietnamese (0 / +84 + 9–10 digits), stored as `0…`. Select values must match the Customizer options. Hook `tcc_lead_saved`; JS event `tcc:lead` on success. Hidden field `tcc_doc` (`[data-lead-doc]`) for PLAN.md 1.2. |
| Demo content | Appearance › "Dữ liệu mẫu TCC" or `wp tcc demo` (`inc/demo-content.php`; data in `inc/demo-data.json` + `inc/demo-data-content.php` for phase-2 fields). Safe to re-run: `tcc_demo_fill()` only sets fields never saved, so client edits survive. Hidden on production (`tcc_demo_allowed()`: `wp_get_environment_type()` ≠ production, or `define( 'TCC_DEMO', true )`). |
| Classes admin | `inc/admin.php`: list columns Khai giảng / Lịch học / Số chỗ còn / Hình thức (+ level, campus), default sort by start date, views "Sắp khai giảng" / "Đã khai giảng". Past classes stay published; every front-end query hides them (start date ≥ today). Full class (0 seats): "Hết chỗ" + disabled "Đăng ký" (`.is-full`). |
| SEO | `inc/seo.php`, no plugin needed. Without an SEO plugin: meta description (the text under the H1, see `tcc_seo_description()`), Open Graph / Twitter (`tcc_seo_image()`: featured → bundled demo image → Customizer "SEO & chia sẻ" share image), Organization + campuses + WebSite JSON-LD on the homepage, BreadcrumbList from the page hero crumbs. Always: `Course` (course pages, upcoming classes as instances) and `FAQPage` (`course_faq`, `contact_faq`). With Rank Math / Yoast / SEOPress / AIOSEO active the theme prints only Course + FAQPage. Filter `tcc_schema`. A template with its own hero must call `tcc_schema_print( array( tcc_schema_breadcrumbs( $crumbs, $current ) ) )` (see `pages/gioi-thieu.php`). |
| Checks | `phpcs.xml.dist` + `composer.json` (`composer run lint`), `.github/workflows/checks.yml` (php -l on 8.1 / 8.3 + phpcs; mobile QA via "Run workflow" with a staging URL). |

## 8. Definition of done for any change
1. Matches Demo E at 390px and 1440px (compare side by side).
2. `/tcc-mobile-qa` passes: no overflow, no text < 14px, no tap target < 44px, no JS errors.
3. Tabs, filters, slider, carousel arrows, form validation and mobile menu still work.
4. Home height within targets.
5. One focused git commit per section/component.
