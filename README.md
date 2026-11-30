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
7. Giao diện › **Dữ liệu mẫu TCC** › *Nhập dữ liệu mẫu*. Lệnh này tạo giáo viên, khóa học, lịch khai giảng, câu chuyện học viên, các trang, menu chính và đặt trang chủ. Chạy lại không bị trùng.

Xong: mở trang chủ, so với `design/demo-e/index.html`.

## 2. Làm việc với Claude Code trong VS Code

1. Mở thư mục `tcc` bằng VS Code (cài các extension gợi ý, gồm Claude Code).
2. Cài công cụ kiểm tra một lần: `npm install` rồi `npx playwright install chromium`.
3. Claude tự đọc `CLAUDE.md` + `AGENTS.md` (quy tắc thiết kế, CTA, mobile, cấu trúc WP). Ví dụ yêu cầu:
   - "Port section Vì sao chọn (template-parts/home/why.php) sang SCF repeater"
   - "Chuyển trang /giao-vien/ sang lặp từ post type giao_vien"
4. Kiểm tra mobile: `npm run qa -- http://tcc.local / /giao-vien/ /lich-khai-giang/`

Xem `AGENTS.md` §7b để biết phần nào đã động, phần nào còn tĩnh.

## 3. Đổi sang laptop khác

| Thứ | Cách đi theo |
|---|---|
| Code theme, field SCF (`acf-json/`), quy tắc, skill | **Git**: `git push` ở máy này, `git pull` ở máy kia |
| Nội dung đã nhập trong WP Admin, ảnh tải lên | **Không** đi theo Git. Xuất bằng plugin WPvivid / All-in-One WP Migration rồi nhập ở máy kia. Hoặc chỉ cần chạy lại *Dữ liệu mẫu TCC* nếu chưa nhập nội dung thật. |

Máy mới: làm lại mục 1 (bước 3 là `git clone`). Thói quen: `git pull` khi bắt đầu, commit + `git push` khi xong. Đừng sửa cùng lúc trên hai máy khi chưa push.

## 4. Cấu trúc

```
style.css, functions.php     Khai báo theme, nạp inc/*
inc/                         helpers, setup, enqueue, cpt (post types), acf (cấu hình SCF), nav (menu), demo-content
acf-json/                    Field groups SCF (tự lưu khi sửa trong admin; SCF giữ tên thư mục acf-json)
assets/css/style.css         CSS Demo E, KHÔNG sửa. Thêm CSS ở assets/css/theme.css
assets/js/script.js          JS Demo E (tabs, lọc, slider, menu, form)
assets/img/                  Ảnh mẫu của Demo E
header.php, footer.php       Khung chung
front-page.php               Trang chủ = template-parts/home/* + register
page.php                     Trang: dùng template-parts/pages/{slug}.php nếu có
archive-*.php, single-*.php  Danh sách / chi tiết giáo viên, khóa học, lịch, câu chuyện
template-parts/              home/, pages/, cards/, schedule-board, register, nav-*
design/demo-e/               Bản thiết kế gốc để so sánh (không đưa lên server)
.claude/skills/              tcc-port-section, tcc-mobile-qa
```

## 5. Đưa lên server

`npm run zip` tạo `../tcc-theme.zip` chỉ gồm file theme (bỏ design/, .claude/, công cụ dev). Tải lên qua Giao diện › Thêm mới › Tải lên.
