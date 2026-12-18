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
    $is_admin = function_exists( 'autoelite_is_site_admin' ) ? autoelite_is_site_admin() : current_user_can( 'manage_options' );
    $title    = $is_admin ? __( 'AutoElite Hub — Administrator', 'autoelite' ) : __( 'AutoElite Hub — Editor Showroom', 'autoelite' );
    wp_add_dashboard_widget(
        'autoelite_hub_dashboard_widget',
        $title,
        'autoelite_render_admin_dashboard_page'
    );
}
add_action( 'wp_dashboard_setup', 'autoelite_add_main_dashboard_widget', 1 );

function autoelite_remove_wp_logo( $wp_admin_bar ) {
    $wp_admin_bar->remove_node( 'wp-logo' );
}
add_action( 'admin_bar_menu', 'autoelite_remove_wp_logo', 999 );

function autoelite_admin_footer_text() {
    $is_admin   = function_exists( 'autoelite_is_site_admin' ) ? autoelite_is_site_admin() : current_user_can( 'manage_options' );
    $role_label = $is_admin ? 'Mode Administrator' : 'Mode Editor Konten';
    return '<span id="footer-thankyou"><strong>AutoElite Dealer Management System</strong> &bull; ' . esc_html( $role_label ) . '</span>';
}
add_filter( 'admin_footer_text', 'autoelite_admin_footer_text' );

function autoelite_admin_update_footer() {
    $theme = wp_get_theme();
    return 'Theme v' . esc_html( $theme->get( 'Version' ) );
}
add_filter( 'update_footer', 'autoelite_admin_update_footer', 999 );

function autoelite_render_admin_dashboard_page() {
    $current_user  = wp_get_current_user();
    $display_name  = ! empty( $current_user->display_name ) ? $current_user->display_name : $current_user->user_login;
    $is_admin      = function_exists( 'autoelite_is_site_admin' ) ? autoelite_is_site_admin() : current_user_can( 'manage_options' );

    $theme         = wp_get_theme();
    $theme_version = $theme->get( 'Version' );
    $php_version   = phpversion();
    $wp_version    = get_bloginfo( 'version' );

    $count_mobil   = wp_count_posts( 'mobil' );
    $total_mobil   = isset( $count_mobil->publish ) ? intval( $count_mobil->publish ) : 0;
    $draft_mobil   = isset( $count_mobil->draft ) ? intval( $count_mobil->draft ) : 0;

    $count_testi   = wp_count_posts( 'testimoni' );
    $publish_testi = isset( $count_testi->publish ) ? intval( $count_testi->publish ) : 0;
    $pending_testi = isset( $count_testi->pending ) ? intval( $count_testi->pending ) : 0;

    $total_kategori = wp_count_terms( 'kategori_mobil', array( 'hide_empty' => false ) );
    if ( is_wp_error( $total_kategori ) ) {
        $total_kategori = 0;
    }

    $has_gemini_key = function_exists( 'autoelite_ai_get_api_key' ) && '' !== autoelite_ai_get_api_key();

    $total_users  = 0;
    $admin_count  = 0;
    $editor_count = 0;
    if ( $is_admin ) {
        $user_counts  = count_users();
        $total_users  = isset( $user_counts['total_users'] ) ? intval( $user_counts['total_users'] ) : 0;
        $admin_count  = isset( $user_counts['avail_roles']['administrator'] ) ? intval( $user_counts['avail_roles']['administrator'] ) : 0;
        $editor_count = isset( $user_counts['avail_roles']['editor'] ) ? intval( $user_counts['avail_roles']['editor'] ) : 0;
    }

    $admin_portal_url  = add_query_arg( 'portal', 'admin', wp_login_url() );
    $editor_portal_url = add_query_arg( 'portal', 'editor', wp_login_url() );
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
        #postbox-container-2,
        #postbox-container-3,
        #postbox-container-4 {
            display: none !important;
        }
        .autoelite-dashboard-container {
            width: 100% !important;
            max-width: 100% !important;
            box-sizing: border-box;
        }
    </style>

    <div class="autoelite-dashboard-container autoelite-admin-wrap w-full pr-4 <?php echo $is_admin ? 'is-admin-hub' : 'is-editor-hub'; ?>">
        <?php if ( $is_admin ) : ?>
            <!-- ============================================================ -->
            <!-- ADMINISTRATOR HERO BANNER                                    -->
            <!-- ============================================================ -->
            <div class="autoelite-hero-banner autoelite-hero-banner--admin w-full">
                <div class="autoelite-hero-content">
                    <div class="autoelite-brand-badge">
                        <span class="dashicons dashicons-shield-alt" aria-hidden="true"></span>
                        ADMINISTRATOR &bull; KONTROL PENUH SISTEM
                    </div>
                    <h1 class="autoelite-hero-title">
                        Halo, <span class="text-gold"><?php echo esc_html( $display_name ); ?></span> &mdash; Panel Administrator
                    </h1>
                    <p class="autoelite-hero-desc">
                        Anda masuk dengan hak akses penuh <strong>Administrator</strong>. Kelola akun tim Editor, keamanan, plugin, tema, Gemini API Key, data demo, serta seluruh katalog dan testimoni showroom AutoElite.
                    </p>
                    <div class="autoelite-hero-meta">
                        <span class="meta-tag"><i class="dashicons dashicons-yes-alt"></i> Sistem: <strong>Aktif</strong></span>
                        <span class="meta-tag"><i class="dashicons dashicons-admin-appearance"></i> Tema: <strong>v<?php echo esc_html( $theme_version ); ?></strong></span>
                        <span class="meta-tag"><i class="dashicons dashicons-wordpress"></i> WP: <strong>v<?php echo esc_html( $wp_version ); ?></strong></span>
                        <span class="meta-tag"><i class="dashicons dashicons-editor-code"></i> PHP: <strong>v<?php echo esc_html( $php_version ); ?></strong></span>
                        <span class="meta-tag"><i class="dashicons dashicons-superhero-alt"></i> Gemini API: <strong><?php echo $has_gemini_key ? 'Terhubung' : 'Belum Diatur'; ?></strong></span>
                    </div>
                </div>
                <div class="autoelite-hero-action">
                    <a href="<?php echo esc_url( admin_url( 'users.php' ) ); ?>" class="autoelite-btn autoelite-btn-primary">
                        <span class="dashicons dashicons-admin-users"></span> Kelola Pengguna &amp; Role
                    </a>
                    <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=mobil' ) ); ?>" class="autoelite-btn autoelite-btn-outline">
                        <span class="dashicons dashicons-plus-alt2"></span> Tambah Unit Mobil
                    </a>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="autoelite-btn autoelite-btn-outline">
                        <span class="dashicons dashicons-external"></span> Lihat Website Live
                    </a>
                </div>
            </div>

            <!-- ADMINISTRATOR STATS -->
            <div class="autoelite-stats-grid">
                <div class="autoelite-stat-card">
                    <div class="stat-icon bg-gold-subtle"><span class="dashicons dashicons-car" aria-hidden="true"></span></div>
                    <div class="stat-data">
                        <div class="stat-number"><?php echo esc_html( $total_mobil ); ?></div>
                        <div class="stat-label">Unit Mobil Tayang (<?php echo esc_html( $draft_mobil ); ?> Draft)</div>
                    </div>
                </div>
                <div class="autoelite-stat-card">
                    <div class="stat-icon bg-blue-subtle"><span class="dashicons dashicons-category" aria-hidden="true"></span></div>
                    <div class="stat-data">
                        <div class="stat-number"><?php echo esc_html( $total_kategori ); ?></div>
                        <div class="stat-label">Kategori Showroom</div>
                    </div>
                </div>
                <div class="autoelite-stat-card">
                    <div class="stat-icon bg-purple-subtle"><span class="dashicons dashicons-testimonial" aria-hidden="true"></span></div>
                    <div class="stat-data">
                        <div class="stat-number"><?php echo esc_html( $publish_testi ); ?></div>
                        <div class="stat-label">Testimoni Tayang (<?php echo esc_html( $pending_testi ); ?> Menunggu)</div>
                    </div>
                </div>
                <div class="autoelite-stat-card">
                    <div class="stat-icon bg-green-subtle"><span class="dashicons dashicons-groups" aria-hidden="true"></span></div>
                    <div class="stat-data">
                        <div class="stat-number"><?php echo esc_html( $total_users ); ?></div>
                        <div class="stat-label"><?php echo esc_html( $admin_count ); ?> Admin &bull; <?php echo esc_html( $editor_count ); ?> Editor</div>
                    </div>
                </div>
            </div>

            <!-- ADMINISTRATOR QUICK ACTIONS -->
            <div class="autoelite-section-title">
                <h2><span class="dashicons dashicons-screenoptions"></span> Aksi Cepat Administrator</h2>
                <p>Kendali penuh operasional showroom, sistem, akun tim, dan integrasi AI.</p>
            </div>

            <div class="autoelite-action-grid">
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=autoelite-ai-studio' ) ); ?>" class="autoelite-action-card">
                    <div class="action-card-icon"><span class="dashicons dashicons-superhero-alt"></span></div>
                    <h3>AI Studio Penuh (Gemini + API Key)</h3>
                    <p>Ubah tampilan, promo, katalog mobil, kelola Custom CSS AI, serta atur kunci API Google Gemini secara terpusat.</p>
                    <span class="card-link-text">Buka AI Studio &rarr;</span>
                </a>

                <a href="<?php echo esc_url( admin_url( 'users.php' ) ); ?>" class="autoelite-action-card">
                    <div class="action-card-icon"><span class="dashicons dashicons-admin-users"></span></div>
                    <h3>Kelola Akun &amp; Role Tim</h3>
                    <p>Tambah akun <strong>Editor</strong> untuk staf sales/konten, ubah password, atau audit hak akses pengguna aktif.</p>
                    <span class="card-link-text">Buka Manajemen User &rarr;</span>
                </a>

                <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=mobil' ) ); ?>" class="autoelite-action-card">
                    <div class="action-card-icon"><span class="dashicons dashicons-car"></span></div>
                    <h3>Kelola Daftar Unit Mobil</h3>
                    <p>Tambah, perbarui harga, spesifikasi teknis, foto galeri, kategori, dan badge promosi showroom.</p>
                    <span class="card-link-text">Buka Daftar Mobil &rarr;</span>
                </a>

                <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=testimoni' ) ); ?>" class="autoelite-action-card">
                    <div class="action-card-icon"><span class="dashicons dashicons-testimonial"></span></div>
                    <h3>Moderasi Testimoni Klien</h3>
                    <p>Tinjau, setujui, atau perbarui ulasan pelanggan yang masuk dari form testimoni website publik.</p>
                    <span class="card-link-text">Buka Daftar Testimoni &rarr;</span>
                </a>

                <a href="<?php echo esc_url( admin_url( 'options-general.php' ) ); ?>" class="autoelite-action-card">
                    <div class="action-card-icon"><span class="dashicons dashicons-admin-settings"></span></div>
                    <h3>Pengaturan Sistem &amp; Keamanan</h3>
                    <p>Kelola pengaturan inti WordPress, Permalink, Plugin, Cache W3TC, dan proteksi Loginizer (khusus Administrator).</p>
                    <span class="card-link-text">Buka Pengaturan Sistem &rarr;</span>
                </a>

                <?php $import_demo_url = wp_nonce_url( admin_url( 'admin.php?action=autoelite_import_demo_cars' ), 'autoelite_import_demo_cars_action' ); ?>
                <a href="<?php echo esc_url( $import_demo_url ); ?>" class="autoelite-action-card" onclick="return confirm('Apakah Anda yakin ingin mengimpor / me-reset 6 data mobil demo AutoElite ke dalam database?');">
                    <div class="action-card-icon"><span class="dashicons dashicons-database-import"></span></div>
                    <h3>Impor / Reset Data Demo Mobil</h3>
                    <p>Khusus Administrator: isi ulang 6 unit mobil demo lengkap dengan spesifikasi, kategori, harga, dan foto.</p>
                    <span class="card-link-text">Jalankan Impor Demo &rarr;</span>
                </a>
            </div>

            <!-- ADMIN ROLE RULES & PORTAL GUIDE -->
            <div class="autoelite-section-title mt-5">
                <h2><span class="dashicons dashicons-lock"></span> Pembagian Portal &amp; Aturan Akses (Admin vs Editor)</h2>
                <p>Panduan resmi hak akses dan tautan login terpisah untuk pemilik website dan staf showroom.</p>
            </div>

            <div class="autoelite-role-matrix-grid">
                <div class="autoelite-role-rule-card is-admin-card">
                    <div class="role-rule-head">
                        <span class="role-pill role-pill--admin">Portal Admin</span>
                        <code><?php echo esc_html( $admin_portal_url ); ?></code>
                    </div>
                    <h3>Alur Kerja Administrator (Pemilik / IT)</h3>
                    <ul class="role-rule-list">
                        <li>Login lewat tab <strong>Portal Admin</strong> &rarr; diarahkan ke <strong>Panel Administrator</strong>.</li>
                        <li>Akses penuh: <strong>Users, Plugins, Themes, Settings, W3TC Cache, Loginizer, Impor Demo</strong>.</li>
                        <li>Mengatur <strong>Gemini API Key</strong> &amp; <strong>Custom CSS</strong> di AI Studio serta Customizer.</li>
                        <li>Membuat dan memelihara akun staf dengan role <strong>Editor</strong>.</li>
                    </ul>
                </div>

                <div class="autoelite-role-rule-card is-editor-card">
                    <div class="role-rule-head">
                        <span class="role-pill role-pill--editor">Portal Editor</span>
                        <code><?php echo esc_html( $editor_portal_url ); ?></code>
                    </div>
                    <h3>Alur Kerja Editor (Tim Sales / Konten)</h3>
                    <ul class="role-rule-list">
                        <li>Login lewat tab <strong>Portal Editor</strong> &rarr; diarahkan ke <strong>Workspace Editor Showroom</strong>.</li>
                        <li>Diizinkan: <strong>Daftar Mobil, Testimoni, Media, Halaman, Edit Tampilan (Customizer), &amp; AI Studio Konten</strong>.</li>
                        <li>Diblokir penuh (menu &amp; URL langsung): <strong>Users, Plugins, Ganti Tema, Settings, Tools, W3TC, Loginizer, Reset Demo</strong>.</li>
                        <li>Tidak dapat melihat/mengubah <strong>Gemini API Key</strong> atau menyisipkan <strong>Custom CSS</strong>.</li>
                    </ul>
                </div>
            </div>

        <?php else : ?>
            <!-- ============================================================ -->
            <!-- EDITOR HERO BANNER (DISTINCT SAPPHIRE SKY IDENTITY)          -->
            <!-- ============================================================ -->
            <div class="autoelite-hero-banner autoelite-hero-banner--editor w-full">
                <div class="autoelite-hero-content">
                    <div class="autoelite-brand-badge autoelite-brand-badge--editor">
                        <span class="dashicons dashicons-edit-page" aria-hidden="true"></span>
                        EDITOR &bull; OPERASIONAL KONTEN &amp; KATALOG
                    </div>
                    <h1 class="autoelite-hero-title">
                        Halo, <span class="text-sky"><?php echo esc_html( $display_name ); ?></span> &mdash; Workspace Editor
                    </h1>
                    <p class="autoelite-hero-desc">
                        Selamat bekerja di ruang operasional showroom AutoElite. Fokus harian Anda mencakup pengelolaan unit mobil, moderasi ulasan klien, serta pembaruan promo dan tampilan website.
                    </p>
                    <div class="autoelite-hero-meta">
                        <span class="meta-tag"><i class="dashicons dashicons-id-alt"></i> Role Aktif: <strong>Editor Showroom</strong></span>
                        <span class="meta-tag"><i class="dashicons dashicons-car"></i> Unit Tayang: <strong><?php echo esc_html( $total_mobil ); ?> Mobil</strong></span>
                        <span class="meta-tag"><i class="dashicons dashicons-testimonial"></i> Testimoni Menunggu: <strong><?php echo esc_html( $pending_testi ); ?></strong></span>
                        <span class="meta-tag"><i class="dashicons dashicons-superhero-alt"></i> AI Studio: <strong><?php echo $has_gemini_key ? 'Siap Digunakan' : 'Menunggu API Key Admin'; ?></strong></span>
                    </div>
                </div>
                <div class="autoelite-hero-action">
                    <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=mobil' ) ); ?>" class="autoelite-btn autoelite-btn-editor-primary">
                        <span class="dashicons dashicons-plus-alt2"></span> Tambah Unit Mobil Baru
                    </a>
                    <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=mobil' ) ); ?>" class="autoelite-btn autoelite-btn-editor-outline">
                        <span class="dashicons dashicons-list-view"></span> Kelola Daftar Mobil
                    </a>
                    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="autoelite-btn autoelite-btn-editor-outline">
                        <span class="dashicons dashicons-external"></span> Lihat Website Live
                    </a>
                </div>
            </div>

            <!-- EDITOR OPERATIONAL STATS -->
            <div class="autoelite-stats-grid">
                <div class="autoelite-stat-card">
                    <div class="stat-icon bg-blue-subtle"><span class="dashicons dashicons-car" aria-hidden="true"></span></div>
                    <div class="stat-data">
                        <div class="stat-number"><?php echo esc_html( $total_mobil ); ?></div>
                        <div class="stat-label">Unit Mobil Tayang</div>
                    </div>
                </div>
                <div class="autoelite-stat-card">
                    <div class="stat-icon bg-gold-subtle"><span class="dashicons dashicons-edit" aria-hidden="true"></span></div>
                    <div class="stat-data">
                        <div class="stat-number"><?php echo esc_html( $draft_mobil ); ?></div>
                        <div class="stat-label">Draft Mobil Tersimpan</div>
                    </div>
                </div>
                <div class="autoelite-stat-card">
                    <div class="stat-icon bg-green-subtle"><span class="dashicons dashicons-testimonial" aria-hidden="true"></span></div>
                    <div class="stat-data">
                        <div class="stat-number"><?php echo esc_html( $publish_testi ); ?></div>
                        <div class="stat-label">Testimoni Sudah Tayang</div>
                    </div>
                </div>
                <div class="autoelite-stat-card">
                    <div class="stat-icon bg-purple-subtle"><span class="dashicons dashicons-clock" aria-hidden="true"></span></div>
                    <div class="stat-data">
                        <div class="stat-number"><?php echo esc_html( $pending_testi ); ?></div>
                        <div class="stat-label">Testimoni Menunggu Moderasi</div>
                    </div>
                </div>
            </div>

            <!-- EDITOR QUICK ACTIONS -->
            <div class="autoelite-section-title">
                <h2><span class="dashicons dashicons-screenoptions"></span> Menu Operasional Editor</h2>
                <p>Pintasan tugas harian tim sales dan pengelola konten showroom.</p>
            </div>

            <div class="autoelite-action-grid">
                <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=mobil' ) ); ?>" class="autoelite-action-card autoelite-action-card--editor">
                    <div class="action-card-icon"><span class="dashicons dashicons-plus-alt2"></span></div>
                    <h3>Tambah Unit Mobil Baru</h3>
                    <p>Input unit baru lengkap dengan harga OTR, tahun, transmisi, bahan bakar, foto galeri, dan badge promosi.</p>
                    <span class="card-link-text card-link-text--editor">Tambah Mobil Sekarang &rarr;</span>
                </a>

                <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=mobil' ) ); ?>" class="autoelite-action-card autoelite-action-card--editor">
                    <div class="action-card-icon"><span class="dashicons dashicons-car"></span></div>
                    <h3>Kelola Daftar Mobil</h3>
                    <p>Perbarui harga, ganti foto, atur kategori, tandai unit promo, atau arsipkan unit yang sudah terjual.</p>
                    <span class="card-link-text card-link-text--editor">Buka Katalog Mobil &rarr;</span>
                </a>

                <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=testimoni' ) ); ?>" class="autoelite-action-card autoelite-action-card--editor">
                    <div class="action-card-icon"><span class="dashicons dashicons-testimonial"></span></div>
                    <h3>Moderasi Testimoni Klien</h3>
                    <p>Cek ulasan pembeli baru yang menunggu persetujuan dan tayangkan ke halaman utama showroom.</p>
                    <span class="card-link-text card-link-text--editor">Moderasi Testimoni &rarr;</span>
                </a>

                <a href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>" class="autoelite-action-card autoelite-action-card--editor">
                    <div class="action-card-icon"><span class="dashicons dashicons-admin-customizer"></span></div>
                    <h3>Edit Tampilan &amp; Promo</h3>
                    <p>Ubah judul hero, teks promo bulanan, warna aksen, nomor WhatsApp sales, alamat, dan FAQ secara live.</p>
                    <span class="card-link-text card-link-text--editor">Buka Edit Tampilan &rarr;</span>
                </a>

                <a href="<?php echo esc_url( admin_url( 'admin.php?page=autoelite-ai-studio' ) ); ?>" class="autoelite-action-card autoelite-action-card--editor">
                    <div class="action-card-icon"><span class="dashicons dashicons-superhero-alt"></span></div>
                    <h3>AI Studio (Mode Konten)</h3>
                    <p>Bantu ubah teks promo, warna tema, atau tambah unit mobil via chat AI Gemini dengan tombol Undo 1-klik.</p>
                    <span class="card-link-text card-link-text--editor">Buka AI Studio Konten &rarr;</span>
                </a>
            </div>

            <!-- EDITOR CLEAR 4-STEP USER FLOW -->
            <div class="autoelite-section-title mt-5">
                <h2><span class="dashicons dashicons-book-alt"></span> Alur Kerja Harian &amp; Batas Akses Editor</h2>
                <p>Ikuti alur standar operasional berikut agar katalog dan promo showroom selalu akurat.</p>
            </div>

            <div class="autoelite-guide-grid">
                <div class="autoelite-guide-card autoelite-guide-card--editor">
                    <div class="guide-step guide-step--editor">Langkah 1</div>
                    <h3>Perbarui Stok &amp; Harga Unit</h3>
                    <p>Masuk ke menu <strong>Daftar Mobil</strong> untuk menambahkan unit baru atau memperbarui harga OTR, kilometer, dan badge <em>Terlaris / Promo</em>.</p>
                </div>

                <div class="autoelite-guide-card autoelite-guide-card--editor">
                    <div class="guide-step guide-step--editor">Langkah 2</div>
                    <h3>Moderasi Ulasan Pembeli</h3>
                    <p>Buka menu <strong>Testimoni / Ulasan</strong> untuk memeriksa ulasan klien berstatus <em>Menunggu</em> lalu terbitkan agar muncul di halaman publik.</p>
                </div>

                <div class="autoelite-guide-card autoelite-guide-card--editor">
                    <div class="guide-step guide-step--editor">Langkah 3</div>
                    <h3>Segarkan Promo &amp; Kontak WA</h3>
                    <p>Gunakan <strong>Edit Tampilan</strong> (Customizer) atau <strong>AI Studio</strong> untuk memperbarui banner promo, nomor WhatsApp aktif, dan jam buka.</p>
                </div>
            </div>

            <div class="autoelite-role-matrix-grid">
                <div class="autoelite-role-rule-card is-editor-card">
                    <div class="role-rule-head">
                        <span class="role-pill role-pill--editor">Diizinkan untuk Editor</span>
                    </div>
                    <ul class="role-rule-list">
                        <li>Tambah, edit, &amp; hapus unit mobil beserta kategori dan galeri foto.</li>
                        <li>Moderasi, tambah, &amp; edit testimoni klien dan halaman profil showroom.</li>
                        <li>Ubah teks, promo, kontak WA, FAQ, &amp; warna tema lewat <strong>Edit Tampilan</strong> dan <strong>AI Studio Konten</strong>.</li>
                        <li>Mengubah nama tampilan dan password akun sendiri di menu <strong>Profile</strong>.</li>
                    </ul>
                </div>

                <div class="autoelite-role-rule-card is-locked-card">
                    <div class="role-rule-head">
                        <span class="role-pill role-pill--locked">Khusus Administrator (Terkunci)</span>
                    </div>
                    <ul class="role-rule-list">
                        <li>Manajemen pengguna &amp; perubahan role (<strong>Users</strong>).</li>
                        <li>Instalasi/pengaturan <strong>Plugin</strong>, <strong>Ganti Tema</strong>, dan editor kode.</li>
                        <li>Pengaturan sistem inti WordPress, <strong>Permalink</strong>, <strong>W3TC Cache</strong>, dan <strong>Loginizer</strong>.</li>
                        <li>Pengaturan <strong>Gemini API Key</strong>, <strong>Custom CSS</strong>, dan <strong>Impor/Reset Data Demo</strong>.</li>
                    </ul>
                </div>
            </div>
        <?php endif; ?>

        <div class="autoelite-admin-footer">
            <p>
                <strong>AutoElite Theme v<?php echo esc_html( $theme_version ); ?></strong> &bull; <?php echo $is_admin ? 'Panel Administrator' : 'Workspace Editor Showroom'; ?>
            </p>
        </div>
    </div>
    <?php
}
