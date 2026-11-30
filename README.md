# The Chinese Coach – WordPress theme

Theme cổ điển (PHP) chuyển từ thiết kế **Demo E**. Clone về, kích hoạt, bấm một nút nhập dữ liệu mẫu là thấy trang giống Demo E.

## 1. Chạy lần đầu (máy nào cũng vậy)

1. Cài **LocalWP** (localwp.com), tạo site `tcc` (PHP 8.2+, nginx, MySQL 8).
2. Mở thư mục site: Local › chuột phải site › *Reveal in Finder/Explorer*, vào `app/public/wp-content/themes/`.
3. Clone repo vào thư mục tên **tcc**:
   ```bash
   git clone https://github.com/<tai-khoan>/tcc-theme.git tcc
   ```
4. WP Admin › Giao diện › kích hoạt **The Chinese Coach**.
5. Cài plugin **Secure Custom Fields** (miễn phí: Plugins › Cài mới › tìm "Secure Custom Fields"; không bắt buộc để xem, bắt buộc để sửa nội dung). Không bật cùng lúc với ACF. Vào *SCF › Field Groups*, bấm **Sync** nếu có.
6. Cài đặt › Đường dẫn tĩnh › chọn **Tên bài viết** › Lưu.
7. Giao diện › **Dữ liệu mẫu TCC** › *Nhập dữ liệu mẫu*. Lệnh này tạo giáo viên, khóa học, lịch khai giảng, câu chuyện học viên, các trang, menu chính và đặt trang chủ. Chạy lại không bị trùng, không ghi đè nội dung đã sửa. Mục này **không hiện trên site production** (LocalWP tự đặt môi trường `local`; server thử nghiệm cần `define( 'WP_ENVIRONMENT_TYPE', 'staging' );` trong `wp-config.php`).

Xong: mở trang chủ, so với `design/demo-e/index.html`.

## 2. Làm việc với Claude Code trong VS Code

1. Mở thư mục `tcc` bằng VS Code (cài các extension gợi ý, gồm Claude Code).
2. Cài công cụ kiểm tra một lần: `npm install` rồi `npx playwright install chromium`. Kiểm tra code PHP (không bắt buộc): cài [Composer](https://getcomposer.org) rồi `composer install`; trước khi commit chạy `composer run lint` (chuẩn WordPress, `phpcs.xml.dist`).
3. Claude tự đọc `CLAUDE.md` + `AGENTS.md` (quy tắc thiết kế, CTA, mobile, cấu trúc WP). Ví dụ yêu cầu:
   - "Port section Vì sao chọn (template-parts/home/why.php) sang SCF repeater"
   - "Chuyển trang /giao-vien/ sang lặp từ post type giao_vien"
4. Kiểm tra mobile: `npm run qa -- http://tcc.local / /giao-vien/ /lich-khai-giang/` (tràn ngang, chữ < 14px, vùng bấm < 44px, lỗi JS, chiều cao trang chủ).
5. GitHub tự chạy `php -l` + phpcs mỗi lần push (tab *Actions*). Kiểm tra mobile trên server thử nghiệm: *Actions › Checks › Run workflow*, nhập URL.

Xem `AGENTS.md` §7b để biết từng phần lấy dữ liệu ở đâu; `PLAN.md` là kế hoạch cập nhật (đã xong giai đoạn 1–5).

## 3. Sửa nội dung (cho người quản trị)

| Muốn sửa | Ở đâu |
|---|---|
| Hotline, email, Zalo, Messenger, Facebook, TikTok | Giao diện › Tùy biến › **Thông tin liên hệ** (đổi một chỗ, cập nhật mọi trang) |
| Thanh ưu đãi, nút đầu trang, khối menu Khóa học | Tùy biến › **Đầu trang** |
| Mô tả trên Google, ảnh khi chia sẻ link | Tùy biến › **SEO & chia sẻ** |
| Từng mục trang chủ (Hero, Vì sao chọn, Giáo viên, Lộ trình, Khóa học, Thành tích, Lịch khai giảng) | Tùy biến › **Trang chủ: …** (mở trang chủ trong Tùy biến) |
| Form đăng ký, email nhận đăng ký mới | Tùy biến › **Form đăng ký học thử** |
| Chân trang, dải cộng đồng | Tùy biến › **Chân trang** |
| Địa chỉ, giờ mở cửa, bản đồ từng cơ sở | Lịch khai giảng › **Cơ sở** |
| Lớp học (ngày khai giảng, số chỗ, giờ học) | Lịch khai giảng. Lớp đã qua ngày khai giảng tự ẩn trên web; xem lại ở bộ lọc "Đã khai giảng". Số chỗ = 0 hiện "Hết chỗ". |
| Giáo viên, khóa học, câu chuyện học viên | Menu cùng tên trong trang quản trị |
| Chữ các trang Giới thiệu, Lộ trình, Học viên, Tài liệu, Liên hệ | Trang › sửa trang đó (các ô bên dưới) |
| Chữ trang danh sách Khóa học / Giáo viên / Lịch | Khóa học › Trang danh sách, Giáo viên › Trang danh sách, Lịch khai giảng › Trang lịch khai giảng |

**Đăng ký học thử**: mỗi lượt gửi form được lưu ở menu **Đăng ký học thử** và gửi email tới "Email nhận thông báo" (để trống = email quản trị). Trên server thật nên cài WP Mail SMTP để email không vào spam.

**Trước khi ra mắt**: Bảng tin (Dashboard) hiện danh sách thông tin mẫu còn sót (hotline mẫu, link `#`, địa chỉ cơ sở, trang chính sách bảo mật…). Danh sách tự biến mất khi đã sửa hết.

## 4. Đổi sang laptop khác

| Thứ | Cách đi theo |
|---|---|
| Code theme, field SCF (`acf-json/`), quy tắc, skill | **Git**: `git push` ở máy này, `git pull` ở máy kia |
| Nội dung đã nhập trong WP Admin, ảnh tải lên | **Không** đi theo Git. Xuất bằng plugin WPvivid / All-in-One WP Migration rồi nhập ở máy kia. Hoặc chỉ cần chạy lại *Dữ liệu mẫu TCC* nếu chưa nhập nội dung thật. |

Máy mới: làm lại mục 1 (bước 3 là `git clone`). Thói quen: `git pull` khi bắt đầu, commit + `git push` khi xong. Đừng sửa cùng lúc trên hai máy khi chưa push.

## 5. Cấu trúc

```
style.css, functions.php     Khai báo theme, nạp inc/*
inc/                         helpers, setup, enqueue, cpt (post types), acf, content (trường SCF, trang),
                             contact (liên hệ, cơ sở), leads (form đăng ký), launch (checklist ra mắt),
                             admin (danh sách lớp), seo (mô tả, chia sẻ, schema), nav (menu), demo-content
inc/customizer.php           Bộ máy Tùy biến; mỗi mục một file trong inc/customizer/
acf-json/                    Field groups SCF (tự lưu khi sửa trong admin; SCF giữ tên thư mục acf-json)
assets/css/style.css         CSS Demo E, KHÔNG sửa. Thêm CSS ở assets/css/theme.css
assets/js/script.js          JS Demo E, KHÔNG sửa. JS WordPress ở assets/js/theme.js
assets/fonts/, assets/img/   Font Inter + Montserrat tự host; ảnh mẫu của Demo E
header.php, footer.php       Khung chung
front-page.php               Trang chủ = template-parts/home/* + register
page-templates/              Mẫu trang "TCC: …" (Giới thiệu, Lộ trình, Học viên, Tài liệu, Liên hệ)
archive-*.php, single-*.php  Danh sách / chi tiết giáo viên, khóa học, lịch, câu chuyện, bài viết
template-parts/              home/, pages/, cards/, page-hero, schedule-board, register, reviews, nav-*
design/demo-e/               Bản thiết kế gốc để so sánh (không đưa lên server)
.claude/skills/              tcc-port-section, tcc-mobile-qa
.github/workflows/           Kiểm tra tự động (php -l, phpcs, QA mobile)
```

## 6. Đưa lên server

`npm run zip` tạo `../tcc-theme.zip` chỉ gồm file theme (bỏ design/, .claude/, công cụ dev). Tải lên qua Giao diện › Thêm mới › Tải lên.

Trên server thật: không cần plugin SEO (theme tự in mô tả, ảnh chia sẻ, schema). Nếu sau này cài Rank Math hoặc Yoast, theme tự nhường phần đó cho plugin.
