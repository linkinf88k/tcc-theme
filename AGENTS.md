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

Fonts: Montserrat (headings, buttons), Inter (body), Noto Sans SC / Noto Serif SC (Chinese). No other fonts.

## 3. Layout and colour rhythm
- Sections alternate white → soft violet (`band-soft`) → deep violet (`band-deep`). Two neighbouring sections never share a background.
- One card system: radius `var(--radius)` (14px), 1px `var(--line)` border, light shadow. No polaroids, tape or heavy shadows (the only polaroid is the small one in the Community strip).
- 田字格 grid appears in at most 3 places: hero, HSK roadmap, register form.
- Every section title has a small Chinese label + pinyin above it:
  `<p class="eyebrow"><span class="e-tag"><b lang="zh">选择</b>xuǎnzé</span>Vì sao chọn The Chinese Coach</p>`
  Chinese words and pinyin must be checked by the academic team before launch.

## 4. CTAs (fixed wording)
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
- Classic PHP theme + **ACF Pro** (field groups saved as JSON in `acf-json/`). No page builders.
- Enqueue `assets/css/style.css` and `assets/js/script.js` unchanged; add new CSS in `assets/css/theme.css` loaded after it. Do not rename existing classes: the JS depends on them.
- Templates:
  - `header.php` (top bar, `wp_nav_menu` + mega-menu walker), `footer.php` (Community strip + footer + floating contact).
  - `front-page.php` = 8 template parts in `template-parts/home/`: hero, why (+ method), teachers, roadmap, courses (+ opportunities), results (+ testimonials), schedule, register.
  - `template-parts/register.php` is shared by every page.
- Custom post types (slugs): `giao_vien`, `khoa_hoc`, `lop_hoc` (schedule), `cau_chuyen` (student stories/testimonials). Articles = default Posts.
- Taxonomies feed the JS filters. Print term slugs into the same attributes the demo uses: `data-cat`, `data-campus`, `data-mode`, tab ids `t-12/p-12`, `t-34`, `t-56`, `t-gt`.
- ACF field naming: `snake_case`, prefixed by context (`hero_title`, `teacher_degree`, `course_han`, `course_pinyin`, `class_start_date`, `class_seats`...).
- Every Chinese label is two fields: `*_han` and `*_pinyin`.
- Images via `wp_get_attachment_image()` (srcset + alt). Escape all output (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).
- Forms: Fluent Forms or Contact Form 7, rendered with the demo markup/classes.
- Text domain `tcc`. All UI strings in Vietnamese, wrapped in `__()` / `esc_html__()`.

## 7b. Current state of the skeleton (update this list as you port)
Helpers (`inc/helpers.php`): `tcc_field()` (ACF or post meta fallback), `tcc_post_image()` (featured image or bundled demo image), `tcc_url()` (Demo E page name → WP URL), `tcc_asset()`, `tcc_icon()`, `tcc_empty_note()`, `tcc_static_page()`.

| Where | State |
|---|---|
| `header.php`, `footer.php` | Done. Menus: `primary` (item with CSS class `has-mega` shows `template-parts/nav-mega.php`), `footer_about`, `footer_courses`, `footer_support`. Fallback links when no menu is assigned. Hotline, email, addresses, social links still hard-coded. |
| Home `hero` | Title + lead from ACF (`hero_title`, `hero_lead`), rest static. |
| Home `teachers`, `courses`, `schedule`, testimonials in `results` | Dynamic (CPT queries, cards in `template-parts/cards/`, schedule in `template-parts/schedule-board.php`). |
| Home `why`, `roadmap`, wins in `results`, `register` | Static, to port (repeaters). |
| `/lich-khai-giang/` (archive `lop_hoc`) | Class board dynamic, hero + info static. |
| `/giao-vien/`, `/khoa-hoc/`, singles of `giao_vien`, `khoa_hoc`, `cau_chuyen`, pages `gioi-thieu`, `lo-trinh`, `hoc-vien`, `tai-lieu`, `lien-he` | Static ports in `template-parts/pages/{slug}.php`. `page.php` loads the port whose name equals the page slug. |
| Posts | `single.php` generic layout; post slug `bai-viet-mau` shows the Demo E article port. |
| Register form | Front-end validation only (script.js). Hook to Fluent Forms / CF7 before launch. |
| Demo content | Appearance › "Dữ liệu mẫu TCC" or `wp tcc demo` (`inc/demo-content.php`, data in `inc/demo-data.json`). |

## 8. Definition of done for any change
1. Matches Demo E at 390px and 1440px (compare side by side).
2. `/tcc-mobile-qa` passes: no overflow, no text < 14px, no tap target < 44px, no JS errors.
3. Tabs, filters, slider, carousel arrows, form validation and mobile menu still work.
4. Home height within targets.
5. One focused git commit per section/component.
