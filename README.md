# AutoElite — Luxury Car Showroom Website & WordPress Theme

Website dealer mobil premium **AutoElite** dengan arsitektur **Semi-Statis + Dinamis**, desain **Mobile-First**, animasi scroll halus GPU-composited, dan optimasi performa kelas **Lighthouse 100**.

## Struktur Repository

- `006-autoelite/` — Tema WordPress siap pasang (CPT `mobil`, `testimoni`, WP Customizer + AI Theme Customizer berbasis Gemini API, REST API `/wp-json/autoelite/v1/*`, SEO JSON-LD, dan full-page HTML caching).
- `public/` — Output semi-statis produksi untuk preview instan di **Vercel Edge CDN** (`index.html`, `/mobil/`, seluruh halaman detail unit, aset self-hosted WebP/WOFF2/SVG Sprite, `robots.txt`, `sitemap.xml`).
- `api/` — **Vercel Serverless Functions** (`api/cars.js`, `api/showroom-meta.js`, `api/ajax.js`) yang melayani endpoint dinamis identik dengan REST API WordPress (`/wp-json/autoelite/v1/cars`, `/showroom-meta`, serta form handler).
- `vercel.json` — Konfigurasi clean URLs, rewrite API, cache aset immutable 1 tahun, dan security headers (HSTS, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`).

## Fitur Utama

- **Katalog Dinamis + Filter & Sorting Instan** (pencarian, kategori, merek, rentang harga, urutan, dan sinkronisasi REST API).
- **Simulasi Kredit Interaktif** (pilihan unit, slider harga OTR, preset DP 20%–50%, tenor 1–5 tahun, langsung kirim estimasi ke WhatsApp).
- **Bandingkan Unit (Side-by-Side hingga 3 Mobil)** & **Garasi Favorit (Wishlist Drawer)** tersimpan di perangkat pengguna.
- **VIP WhatsApp Concierge** dengan popover topik cepat & input pesan instan.
- **Live Theme Color Switcher** + **AI Theme Customizer (Gemini API)** pada WordPress Admin.
- **Transisi Smooth + Scroll Reveal Bergulir ke Atas + Tombol Kembali ke Atas (Back-to-Top)** dengan cincin progres scroll.
- **SEO & Aksesibilitas Lengkap**: Semantic HTML5, hierarki heading tunggal `<h1>` -> `<h2>` -> `<h3>`, Open Graph, Canonical, JSON-LD (`AutoDealer`, `FAQPage`, `Car`), kontras WCAG 2.2 AA/AAA, dan target sentuh minimal `44×44px`.

## Cara Pakai di WordPress

1. Kompres folder `006-autoelite/` menjadi `006-autoelite.zip`.
2. Masuk ke **WP Admin -> Appearance -> Themes -> Add New -> Upload Theme**, lalu aktifkan **006 AutoElite**.
3. Atur warna, kontak, WhatsApp, dan Gemini API Key lewat **Appearance -> Customize** atau menu **AI Customizer**.
