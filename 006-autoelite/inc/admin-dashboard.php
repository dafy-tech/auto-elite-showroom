<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function autoelite_remove_default_dashboard_widgets() {
    remove_action( 'welcome_panel', 'wp_welcome_panel' );
    remove_meta_box( 'dashboard_right_now', 'dashboard', 'normal' );
    remove_meta_box( 'dashboard_activity', 'dashboard', 'normal' );
    remove_meta_box( 'dashboard_site_health', 'dashboard', 'normal' );
    remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
    remove_meta_box( 'dashboard_primary', 'dashboard', 'side' );
    remove_meta_box( 'dashboard_secondary', 'dashboard', 'side' );
}
add_action( 'wp_dashboard_setup', 'autoelite_remove_default_dashboard_widgets', 20 );

function autoelite_add_main_dashboard_widget() {
    wp_add_dashboard_widget(
        'autoelite_hub_dashboard_widget',
        __( 'AutoElite Hub', 'autoelite' ),
        'autoelite_render_admin_dashboard_page'
    );
}
add_action( 'wp_dashboard_setup', 'autoelite_add_main_dashboard_widget', 1 );

function autoelite_remove_wp_logo( $wp_admin_bar ) {
    $wp_admin_bar->remove_node( 'wp-logo' );
}
add_action( 'admin_bar_menu', 'autoelite_remove_wp_logo', 999 );

function autoelite_admin_footer_text() {
    return '<span id="footer-thankyou"><strong>AutoElite Management System v1.0</strong> &mdash; Dealer Mobil Mewah</span>';
}
add_filter( 'admin_footer_text', 'autoelite_admin_footer_text' );

function autoelite_admin_update_footer() {
    return 'Theme v1.0.0';
}
add_filter( 'update_footer', 'autoelite_admin_update_footer', 999 );

function autoelite_render_admin_dashboard_page() {
    $theme         = wp_get_theme();
    $theme_version = $theme->get( 'Version' );
    $php_version   = phpversion();
    $wp_version    = get_bloginfo( 'version' );

    $count_mobil = wp_count_posts( 'mobil' );
    $total_mobil = isset( $count_mobil->publish ) ? $count_mobil->publish : 0;
    $draft_mobil = isset( $count_mobil->draft ) ? $count_mobil->draft : 0;
    
    $total_kategori = wp_count_terms( 'kategori_mobil', array( 'hide_empty' => false ) );
    if ( is_wp_error( $total_kategori ) ) {
        $total_kategori = 0;
    }

    $info_file = get_template_directory() . '/information.php';
    $information = array();
    if ( file_exists( $info_file ) ) {
        include $info_file;
    }
    ?>
    <style>
        #dashboard-widgets-wrap,
        #dashboard-widgets,
        #dashboard-widgets .postbox-container,
        #wpbody-content .wrap {
            width: 100% !important;
            max-width: 100% !important;
            float: none !important;
            margin-right: 0 !important;
            padding-right: 15px !important;
        }

        /* Sembunyikan kolom kosong samping WP */
        #postbox-container-2,
        #postbox-container-3,
        #postbox-container-4 {
            display: none !important;
        }

        /* Pastikan wrapper dashboard kita membentang 100% */
        .autoelite-dashboard-container {
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box;
        }
    </style>
    <div class="autoelite-dashboard-container autoelite-admin-wrap w-full pr-4">
        <div class="autoelite-hero-banner w-full">
            <div class="autoelite-hero-content">
                <div class="autoelite-brand-badge">
                    <span class="badge-icon">👑</span> AUTOELITE DEALER SYSTEM
                </div>
                <h1 class="autoelite-hero-title">Selamat Datang di <span class="text-gold">AutoElite Hub</span></h1>
                <p class="autoelite-hero-desc">
                    Pusat kendali armada dealer mobil mewah Anda. Kelola katalog mobil, atur spesifikasi unit, kustomisasi promo, dan pantau status sistem secara terpadu dengan mudah dan cepat.
                </p>
                <div class="autoelite-hero-meta">
                    <span class="meta-tag"><i class="dashicons dashicons-yes-alt"></i> Status: <strong>Aktif &amp; Siap</strong></span>
                    <span class="meta-tag"><i class="dashicons dashicons-admin-appearance"></i> Versi Tema: <strong>v<?php echo esc_html( $theme_version ); ?></strong></span>
                    <span class="meta-tag"><i class="dashicons dashicons-wordpress"></i> WordPress: <strong>v<?php echo esc_html( $wp_version ); ?></strong></span>
                    <span class="meta-tag"><i class="dashicons dashicons-editor-code"></i> PHP: <strong>v<?php echo esc_html( $php_version ); ?></strong></span>
                </div>
            </div>
            <div class="autoelite-hero-action">
                <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=mobil' ) ); ?>" class="autoelite-btn autoelite-btn-primary">
                    <span class="dashicons dashicons-plus-alt2"></span> Tambah Unit Mobil
                </a>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="autoelite-btn autoelite-btn-outline">
                    <span class="dashicons dashicons-external"></span> Lihat Website Live
                </a>
            </div>
        </div>

        <div class="autoelite-stats-grid grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6 w-full">
            <div class="autoelite-stat-card">
                <div class="stat-icon bg-gold-subtle">🚗</div>
                <div class="stat-data">
                    <div class="stat-number"><?php echo esc_html( $total_mobil ); ?></div>
                    <div class="stat-label">Unit Mobil Tayang</div>
                </div>
            </div>
            <div class="autoelite-stat-card">
                <div class="stat-icon bg-blue-subtle">📁</div>
                <div class="stat-data">
                    <div class="stat-number"><?php echo esc_html( $total_kategori ); ?></div>
                    <div class="stat-label">Kategori / Brand</div>
                </div>
            </div>
            <div class="autoelite-stat-card">
                <div class="stat-icon bg-purple-subtle">🎨</div>
                <div class="stat-data">
                    <div class="stat-number">3 Mode</div>
                    <div class="stat-label">Multi-Theme Preset</div>
                </div>
            </div>
            <div class="autoelite-stat-card">
                <div class="stat-icon bg-green-subtle">⚡</div>
                <div class="stat-data">
                    <div class="stat-number">100%</div>
                    <div class="stat-label">Performa Responsif</div>
                </div>
            </div>
        </div>

        <div class="autoelite-section-title">
            <h2><span class="dashicons dashicons-screenoptions"></span> Aksi Cepat Dashboard</h2>
            <p>Pintasan cepat untuk mempermudah operasional harian Anda.</p>
        </div>

        <div class="autoelite-action-grid">
            <a href="<?php echo esc_url( admin_url( 'admin.php?page=autoelite-ai-studio' ) ); ?>" class="autoelite-action-card">
                <div class="action-card-icon"><span class="dashicons dashicons-superhero-alt" style="font-size:30px;width:30px;height:30px;color:#e6bc5a;"></span></div>
                <h3>Edit Website dengan AI (Gemini)</h3>
                <p>Ubah warna tema, judul, promo, kontak, FAQ, atau tambah unit mobil langsung lewat chat AI dengan pratinjau live &amp; Undo 1-klik.</p>
                <span class="card-link-text">Buka AI Studio &rarr;</span>
            </a>

            <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=mobil' ) ); ?>" class="autoelite-action-card">
                <div class="action-card-icon">🚗</div>
                <h3>Tambah Mobil Baru</h3>
                <p>Posting unit mobil baru lengkap dengan harga, transmisi, foto galeri, dan spesifikasi mesin.</p>
                <span class="card-link-text">Tambah Unit Sekarang &rarr;</span>
            </a>

            <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=mobil' ) ); ?>" class="autoelite-action-card">
                <div class="action-card-icon">📋</div>
                <h3>Kelola Daftar Unit</h3>
                <p>Lihat seluruh koleksi mobil, edit harga, ubah badge promosi (Terlaris/Hemat), atau perbarui status.</p>
                <span class="card-link-text">Buka Daftar Mobil &rarr;</span>
            </a>

            <a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="autoelite-action-card">
                <div class="action-card-icon">⚙️</div>
                <h3>Kustomisasi Tampilan</h3>
                <p>Sesuaikan identitas situs, logo dealer, menu navigasi, dan pengaturan tampilan live preview.</p>
                <span class="card-link-text">Buka Customizer &rarr;</span>
            </a>

            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" class="autoelite-action-card">
                <div class="action-card-icon">🌐</div>
                <h3>Kunjungi Website Live</h3>
                <p>Lihat tampilan website publik dealer Anda sebagaimana dilihat oleh calon pembeli.</p>
                <span class="card-link-text">Buka Halaman Utama &rarr;</span>
            </a>

            <?php
            $import_demo_url = wp_nonce_url( admin_url( 'admin.php?action=autoelite_import_demo_cars' ), 'autoelite_import_demo_cars_action' );
            ?>
            <a href="<?php echo esc_url( $import_demo_url ); ?>" class="autoelite-action-card" onclick="return confirm('Apakah Anda yakin ingin mengimpor / me-reset 6 data mobil demo AutoElite ke dalam database?');">
                <div class="action-card-icon">✨</div>
                <h3>Impor Data Demo Mobil</h3>
                <p>Otomatis mengisi 6 unit mobil demo lengkap dengan spesifikasi, kategori, harga, dan gambar.</p>
                <span class="card-link-text">Jalankan Impor Sekarang &rarr;</span>
            </a>
        </div>

        <div class="autoelite-section-title mt-5">
            <h2><span class="dashicons dashicons-book-alt"></span> Panduan Operasional Dealer</h2>
            <p>Langkah mudah mengoptimalkan website AutoElite untuk penjualan maksimal.</p>
        </div>

        <div class="autoelite-guide-grid">
            <div class="autoelite-guide-card">
                <div class="guide-step">Langkah 1</div>
                <h3>Pengaturan Profil &amp; Kontak WhatsApp</h3>
                <p>
                    Pastikan nomor kontak WhatsApp sales dan telepon hotline terhubung dengan benar. Tombol floating WhatsApp di pojok kanan bawah terhubung langsung ke nomor WA dealer Anda untuk menerima pesan leads test drive seketika.
                </p>
                <div class="guide-tip">
                    <strong>Tips:</strong> Anda dapat mengubah nomor WhatsApp dan hotline langsung dari menu <strong>Tampilan &rarr; Sesuaikan (Customizer) &rarr; Pengaturan Seluruh Section</strong> dengan format internasional (contoh: <code>628123456789</code>).
                </div>
            </div>

            <div class="autoelite-guide-card">
                <div class="guide-step">Langkah 2</div>
                <h3>Menambahkan Unit &amp; Foto Berkualitas</h3>
                <p>
                    Saat menambahkan mobil baru melalui menu <strong>Daftar Mobil</strong>, isi seluruh form meta box (Harga, Tahun, Transmisi, Bahan Bakar, dan Jarak Tempuh). Gunakan foto utama dengan rasio 16:9 beresolusi tinggi dan pencahayaan terang untuk menarik minat pembeli.
                </p>
                <div class="guide-tip">
                    <strong>💡 Tips:</strong> Pasang badge <em>Terlaris</em> atau <em>Promo</em> pada mobil unggulan agar tampil mencolok di katalog.
                </div>
            </div>

            <div class="autoelite-guide-card">
                <div class="guide-step">Langkah 3</div>
                <h3>Mengatur Promo &amp; Booking Test Drive</h3>
                <p>
                    Website ini telah dilengkapi modal pop-up <strong>Booking Test Drive</strong> dan galeri spesifikasi detail. Manfaatkan seksi Penawaran Eksklusif untuk menampilkan diskon musiman atau paket bonus servis gratis.
                </p>
                <div class="guide-tip">
                    <strong>Tips:</strong> Pengunjung dapat memilih warna tema langsung dari tombol palet di pojok kiri bawah, dan warna default dealer dapat diatur dari <strong>Customizer &rarr; Pengaturan Warna Tema</strong>.
                </div>
            </div>
        </div>

        <div class="autoelite-section-title mt-5">
            <h2><span class="dashicons dashicons-star-filled text-gold"></span> Fitur Unggulan Tema AutoElite</h2>
            <p>Rangkuman kapabilitas bawaan tema yang siap digunakan.</p>
        </div>

        <div class="autoelite-features-accordion">
            <div class="feature-item">
                <div class="feature-header">
                    <span class="feature-num">01</span>
                    <div class="feature-title-wrap">
                        <h4>Navigasi Sticky &amp; Tata Letak Responsif</h4>
                        <p>Header tetap melekat saat di-scroll, responsif penuh di smartphone, tablet, dan desktop dengan Tailwind CSS serta kontras warna otomatis WCAG AA.</p>
                    </div>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-header">
                    <span class="feature-num">02</span>
                    <div class="feature-title-wrap">
                        <h4>Pilihan Warna Tema Adaptif (Live Color Picker)</h4>
                        <p>Tersedia 5 preset warna showroom (<strong>Champagne Gold</strong>, <strong>Midnight Sapphire</strong>, <strong>British Racing Green</strong>, <strong>Rosso Corsa</strong>, dan <strong>Royal Plum</strong>) plus color picker bebas dengan kalkulasi kontras otomatis.</p>
                    </div>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-header">
                    <span class="feature-num">03</span>
                    <div class="feature-title-wrap">
                        <h4>Katalog Mobil &amp; Multi-Filtering Cepat</h4>
                        <p>Pencarian instan berdasarkan nama model, filter merek (Toyota, Honda, BMW, Mercedes-Benz, Mitsubishi), serta filter rentang harga.</p>
                    </div>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-header">
                    <span class="feature-num">04</span>
                    <div class="feature-title-wrap">
                        <h4>Detail Mobil Interaktif &amp; Galeri Pop-up</h4>
                        <p>Modal detail dengan navigasi slider thumbnail gambar, spesifikasi lengkap unit, dan tombol booking test drive langsung.</p>
                    </div>
                </div>
            </div>

            <div class="feature-item">
                <div class="feature-header">
                    <span class="feature-num">05</span>
                    <div class="feature-title-wrap">
                        <h4>Informasi Pelayanan, Testimoni, &amp; Lokasi Dealer</h4>
                        <p>Dilengkapi seksi FAQ interaktif, 4 langkah alur pembelian mobil, testimoni kepuasan pelanggan, dan embed Google Maps showroom.</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="autoelite-admin-footer">
            <p>
                <strong>AutoElite Theme v<?php echo esc_html( $theme_version ); ?></strong> &mdash; Dirancang khusus untuk dealer otomotif premium &amp; mobil mewah.
            </p>
        </div>
    </div>
    <?php
}
