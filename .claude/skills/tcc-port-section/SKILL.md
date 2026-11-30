---
name: tcc-port-section
description: Convert one section or page of the TCC Demo E static design (design/demo-e) into a WordPress template part with Secure Custom Fields (SCF) fields, keeping markup, classes and data-attributes identical. Use when building or editing theme templates for The Chinese Coach.
---

# Port a Demo E section to WordPress

Follow `AGENTS.md`. The goal is pixel parity with Demo E while making the content editable.

## Steps
1. **Locate the source.** Open the page in `design/demo-e/` and copy the exact HTML of the section (from `<section …>` to `</section>`). Note every class, `id`, `data-*`, `aria-*` and `lang="zh"` attribute. These must survive unchanged.
2. **List the editable content.** For each text, image, link and repeated item decide:
   - single field (text, textarea, image, link), or
   - repeater (lists such as 6 advantages, 4 steps, 4 opportunities), or
   - query of a custom post type (teachers `giao_vien`, courses `khoa_hoc`, classes `lop_hoc`, stories `cau_chuyen`, articles = Posts).
   Chinese labels are always two fields: `*_han` + `*_pinyin`.
3. **Create/extend the SCF field group** and let Secure Custom Fields save it to `acf-json/` (SCF keeps ACF's folder name and API). Field names `snake_case` with a context prefix (`why_items`, `teacher_degree`…). Add sensible defaults from the docx copy.
4. **Write the template part** in `template-parts/…/<name>.php`. Most pages already exist as static ports in `template-parts/pages/` and `template-parts/home/`: edit those in place instead of starting from scratch. Copy the pattern of the already dynamic parts (`template-parts/home/teachers.php`, `template-parts/cards/course.php`, `template-parts/schedule-board.php`):
   - keep the demo markup; replace only the content with escaped field output;
   - read fields with `tcc_field( 'name', $post_id, 'Demo E default' )`, images with `tcc_post_image()` for CPT items;
   - links to other pages: `tcc_url( 'demo-page-name' )`;
   - images: `wp_get_attachment_image( $id, 'large', false, [ 'alt' => … ] )`;
   - filters/tabs: print taxonomy slugs into `data-cat`, `data-campus`, `data-mode`; keep tab ids (`t-12`/`p-12`…);
   - fixed CTA wording from `AGENTS.md` §4 (main "Đăng ký học thử miễn phí", secondary "Nhận tư vấn");
   - guard empty fields so no empty wrappers render.
5. **Styles:** reuse existing classes from `assets/css/style.css`. Only if something new is needed, add it to `assets/css/theme.css` and respect the mobile type scale (14/16/18/22/28/32px) and ≥ 44px tap targets.
6. **Check:** run the `tcc-mobile-qa` skill on the page, compare with the same page in `design/demo-e/` at 390px and 1440px, fix differences.
7. **Update** the table in `AGENTS.md` §7b, and add any new field to the demo importer (`inc/demo-content.php`, `inc/demo-data.json`) so a fresh clone still shows content.
8. **Commit** one section per commit: `feat(theme): port <section> from Demo E`.

## Do not
- Rename classes or ids the JS uses (`data-tabs`, `data-schedule`, `data-chips`, `data-slider`, `data-rail-nav`, `data-lead`, `data-draw`, `.nav-toggle`).
- Add page builders, jQuery plugins or new fonts.
- Change brand colours, CTA wording or the Chinese words without the user's approval.
