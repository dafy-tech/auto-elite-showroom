# 006 AutoElite — Tema WordPress Dealer Mobil Mewah

Tema WordPress kustom **006 AutoElite** untuk showroom dealer mobil premium dengan desain mobile-first, performa ringan, animasi scroll halus, dan **AutoElite AI Studio (Gemini API)** terintegrasi di WP Admin.

## Live Demo (WordPress)
- **Website Live:** https://auto-elite.infinityfree.me/

## Struktur Folder
- `006-autoelite/` — Folder tema WordPress siap pasang:
  - Template utama: `front-page.php`, `header.php`, `footer.php`, `archive-mobil.php`, `single-mobil.php`, `page.php`, `404.php`
  - Modul backend (`inc/`): CPT Mobil (`cpt-mobil.php`), CPT Testimoni (`cpt-testimoni.php`), WP Customizer (`customizer.php`), AI Studio Gemini API (`ai-assistant.php`), REST API Dinamis (`dynamic-api.php`), SEO & Performa (`seo-performance.php`), Admin Dashboard & Login Style
  - Komponen tampilan (`template-parts/`): Hero, Kartu Mobil, Simulasi Kredit Interaktif, Promo, Proses Pembelian, Testimoni, FAQ, CTA, Modal Detail & Ulasan, VIP WhatsApp Concierge + Bandingkan Unit + Garasi Favorit
  - Aset lokal terkompilasi: `css/app.min.css`, `js/main.min.js`, font WOFF2 lokal (`fonts/`), SVG icon sprite & gambar WebP (`images/`)

## Fitur Utama
- **AutoElite AI Studio (Gemini API)** di WP Admin (*AI Studio*) untuk mengubah warna, teks, promo, kontak, FAQ, dan menambah unit mobil lewat chat dengan pratinjau live & 1-klik Undo.
- **Katalog Mobil Dinamis** dengan filter kategori instan, pencarian, merek, rentang harga, sorting, dan REST API `/wp-json/autoelite/v1/cars`.
- **Simulasi Kredit Interaktif**, **Bandingkan Unit (hingga 3 mobil)**, **Garasi Favorit (Wishlist Drawer)**, **VIP WhatsApp Concierge**, **Live Theme Color Switcher**, dan tombol **Kembali ke Atas (`Ke Atas`)**.
- **SEO & Aksesibilitas:** Semantic HTML5, JSON-LD (`AutoDealer`, `FAQPage`, `Car`), kontras warna WCAG 2.2 AA/AAA, dan target sentuh mobile minimal `44×44px`.

## Cara Instalasi di WordPress
1. Kompres folder `006-autoelite/` menjadi `006-autoelite.zip` (atau unggah folder `006-autoelite/` ke `/wp-content/themes/`).
2. Buka **WP Admin -> Appearance -> Themes -> Activate** pada tema **006 AutoElite**.
3. Buka **Settings -> Permalinks**, pilih **Post name**, lalu klik **Save Changes**.
4. Atur konten dan warna lewat **Appearance -> Customize** atau **AI Studio** di sidebar admin.
