<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

if ( ! function_exists( 'autoelite_theme_setup' ) ) :
    function autoelite_theme_setup() {
        load_theme_textdomain( 'autoelite', get_template_directory() . '/languages' );
        add_theme_support( 'title-tag' );
        add_theme_support( 'post-thumbnails' );
        add_theme_support( 'custom-logo', array(
            'height'      => 80,
            'width'       => 240,
            'flex-height' => true,
            'flex-width'  => true,
        ) );
        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        ) );
        add_theme_support( 'customize-selective-refresh-widgets' );
        register_nav_menus( array(
            'primary' => esc_html__( 'Primary Menu', 'autoelite' ),
        ) );
    }
endif;
add_action( 'after_setup_theme', 'autoelite_theme_setup' );

// Keep the public frontend 100% clean without the WordPress admin bar (admin UI only shows inside /wp-admin)
add_filter( 'show_admin_bar', '__return_false' );

function autoelite_hex_to_rgb( $hex ) {
    $hex = ltrim( trim( (string) $hex ), '#' );
    if ( strlen( $hex ) === 3 ) {
        $hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
    }
    if ( strlen( $hex ) !== 6 || ! ctype_xdigit( $hex ) ) {
        return array( 200, 150, 46 );
    }
    return array(
        hexdec( substr( $hex, 0, 2 ) ),
        hexdec( substr( $hex, 2, 2 ) ),
        hexdec( substr( $hex, 4, 2 ) ),
    );
}

function autoelite_relative_luminance( $hex ) {
    list( $r, $g, $b ) = autoelite_hex_to_rgb( $hex );
    $channels = array( $r / 255, $g / 255, $b / 255 );
    foreach ( $channels as &$c ) {
        $c = ( $c <= 0.03928 ) ? ( $c / 12.92 ) : pow( ( $c + 0.055 ) / 1.055, 2.4 );
    }
    return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
}

function autoelite_contrast_ratio( $hex1, $hex2 ) {
    $l1 = autoelite_relative_luminance( $hex1 );
    $l2 = autoelite_relative_luminance( $hex2 );
    $bright = max( $l1, $l2 );
    $dark   = min( $l1, $l2 );
    return ( $bright + 0.05 ) / ( $dark + 0.05 );
}

function autoelite_get_contrast_color( $bg_hex ) {
    $dark_ink  = '#0f1117';
    $light_ink = '#ffffff';
    return ( autoelite_contrast_ratio( $bg_hex, $dark_ink ) >= autoelite_contrast_ratio( $bg_hex, $light_ink ) )
        ? $dark_ink
        : $light_ink;
}

function autoelite_adjust_hex_brightness( $hex, $factor ) {
    list( $r, $g, $b ) = autoelite_hex_to_rgb( $hex );
    if ( $factor < 0 ) {
        $mult = 1 + $factor;
        $r = max( 0, min( 255, (int) round( $r * $mult ) ) );
        $g = max( 0, min( 255, (int) round( $g * $mult ) ) );
        $b = max( 0, min( 255, (int) round( $b * $mult ) ) );
    } else {
        $r = max( 0, min( 255, (int) round( $r + ( 255 - $r ) * $factor ) ) );
        $g = max( 0, min( 255, (int) round( $g + ( 255 - $g ) * $factor ) ) );
        $b = max( 0, min( 255, (int) round( $b + ( 255 - $b ) * $factor ) ) );
    }
    return sprintf( '#%02x%02x%02x', $r, $g, $b );
}

function autoelite_get_accent_for_light_bg( $hex ) {
    $candidate = $hex;
    $step = 0;
    while ( autoelite_contrast_ratio( $candidate, '#ffffff' ) < 4.7 && $step < 14 ) {
        $candidate = autoelite_adjust_hex_brightness( $candidate, -0.10 );
        $step++;
    }
    return $candidate;
}

function autoelite_get_accent_for_dark_bg( $hex ) {
    $candidate = $hex;
    $step = 0;
    while ( autoelite_contrast_ratio( $candidate, '#0d0f14' ) < 6.0 && $step < 14 ) {
        $candidate = autoelite_adjust_hex_brightness( $candidate, 0.14 );
        $step++;
    }
    return $candidate;
}

function autoelite_get_wa_number() {
    $raw = get_theme_mod( 'autoelite_wa_number', '' );
    if ( empty( $raw ) ) {
        $raw = get_theme_mod( 'autoelite_wa_floating_number', '' );
    }
    if ( empty( $raw ) ) {
        $raw = '6281391123841';
    }
    $clean = preg_replace( '/[^0-9]/', '', (string) $raw );
    return ! empty( $clean ) ? $clean : '6281391123841';
}

function autoelite_enqueue_scripts() {
    $app_css_rel  = '/css/app.min.css';
    $app_css_path = get_template_directory() . $app_css_rel;
    if ( file_exists( $app_css_path ) ) {
        // Inline the tiny ~10.6KB gzipped compiled bundle (Tailwind + Theme + Sprite Icon rules) for zero CSS RTT
        if ( ! is_admin() && ! is_customize_preview() ) {
            wp_register_style( 'autoelite-style', false, array(), '1.5.6' );
            wp_enqueue_style( 'autoelite-style' );
            $inline_css = file_get_contents( $app_css_path );
            if ( is_string( $inline_css ) && '' !== $inline_css ) {
                wp_add_inline_style( 'autoelite-style', $inline_css );
            }
        } else {
            wp_enqueue_style(
                'autoelite-style',
                get_template_directory_uri() . $app_css_rel,
                array(),
                '1.5.6'
            );
        }
    } else {
        wp_enqueue_style(
            'autoelite-style',
            get_stylesheet_uri(),
            array(),
            '1.5.6'
        );
    }

    $main_js_rel  = file_exists( get_template_directory() . '/js/main.min.js' ) ? '/js/main.min.js' : '/js/main.js';
    wp_enqueue_script(
        'autoelite-main-js',
        get_template_directory_uri() . $main_js_rel,
        array(),
        '1.5.6',
        true
    );

    wp_localize_script(
        'autoelite-main-js',
        'autoelite_ajax_obj',
        array(
            'ajax_url'  => admin_url( 'admin-ajax.php' ),
            'rest_url'  => esc_url_raw( rest_url( 'autoelite/v1/' ) ),
            'nonce'     => wp_create_nonce( 'autoelite_review_nonce' ),
            'wa_number' => autoelite_get_wa_number(),
            'site_name' => get_theme_mod( 'autoelite_brand_title', 'AutoElite' ),
        )
    );
}
add_action( 'wp_enqueue_scripts', 'autoelite_enqueue_scripts' );

function autoelite_enqueue_admin_assets( $hook_suffix ) {
    global $post_type;

    $screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
    $current_pt = $post_type ?: ( $screen ? $screen->post_type : ( isset( $_GET['post_type'] ) ? sanitize_key( $_GET['post_type'] ) : '' ) );

    if ( 'index.php' === $hook_suffix || 'toplevel_page_autoelite-dashboard' === $hook_suffix ) {
        wp_enqueue_style(
            'autoelite-admin-dashboard-css',
            get_template_directory_uri() . '/css/admin-dashboard.css',
            array(),
            '1.0.0'
        );
    }

    if ( 'mobil' === $current_pt && in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
        wp_enqueue_style(
            'autoelite-admin-metabox-css',
            get_template_directory_uri() . '/css/admin-metabox.css',
            array( 'dashicons' ),
            '1.1.0'
        );
    }

    if ( 'mobil' === $current_pt && 'edit.php' === $hook_suffix ) {
        wp_enqueue_style(
            'autoelite-admin-mobil-view-css',
            get_template_directory_uri() . '/css/admin-mobil-view.css',
            array(),
            '1.0.0'
        );
        wp_enqueue_script(
            'autoelite-admin-mobil-view-js',
            get_template_directory_uri() . '/js/admin-mobil-view.js',
            array( 'jquery' ),
            '1.0.0',
            true
        );
    }
}
add_action( 'admin_enqueue_scripts', 'autoelite_enqueue_admin_assets' );

function autoelite_custom_images_asset_upload_dir( $upload ) {
    $post_id = 0;
    if ( isset( $_REQUEST['post_id'] ) ) {
        $post_id = intval( $_REQUEST['post_id'] );
    } elseif ( isset( $_REQUEST['post_ID'] ) ) {
        $post_id = intval( $_REQUEST['post_ID'] );
    }

    $is_mobil = ( $post_id > 0 && get_post_type( $post_id ) === 'mobil' ) || ( isset( $_REQUEST['post_type'] ) && 'mobil' === $_REQUEST['post_type'] );

    if ( $is_mobil ) {
        $custom_subdir = '/images/mobil';
    } else {
        $custom_subdir = '/images/asset';
    }

    $upload['subdir'] = $custom_subdir;
    $upload['path']   = $upload['basedir'] . $custom_subdir;
    $upload['url']    = $upload['baseurl'] . $custom_subdir;

    if ( ! file_exists( $upload['path'] ) ) {
        wp_mkdir_p( $upload['path'] );
    }

    return $upload;
}
add_filter( 'upload_dir', 'autoelite_custom_images_asset_upload_dir' );

require_once get_template_directory() . '/inc/seo-performance.php';
require_once get_template_directory() . '/inc/dynamic-api.php';
require_once get_template_directory() . '/inc/cpt-mobil.php';
require_once get_template_directory() . '/inc/cpt-testimoni.php';
require_once get_template_directory() . '/inc/admin-dashboard.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/login-style.php';
require_once get_template_directory() . '/inc/ai-assistant.php';

function autoelite_customizer_live_preview() {
    wp_enqueue_script(
        'autoelite-customizer-preview',
        get_template_directory_uri() . '/js/customizer-preview.js',
        array( 'jquery', 'customize-preview' ),
        '1.0.0',
        true
    );
}
add_action( 'customize_preview_init', 'autoelite_customizer_live_preview' );

function autoelite_cpt_mobil_archive_query( $query ) {
    if ( ! is_admin() && $query->is_main_query() && ( is_post_type_archive( 'mobil' ) || is_tax( 'kategori_mobil' ) ) ) {
        $query->set( 'posts_per_page', 9 );
        $query->set( 'orderby', 'date' );
        $query->set( 'order', 'DESC' );
    }
}
add_action( 'pre_get_posts', 'autoelite_cpt_mobil_archive_query' );

function autoelite_editor_customizer_capability() {
    $editor = get_role( 'editor' );
    if ( $editor && ! $editor->has_cap( 'edit_theme_options' ) ) {
        $editor->add_cap( 'edit_theme_options' );
    }
}
add_action( 'admin_init', 'autoelite_editor_customizer_capability' );

function autoelite_update_sample_page_content() {
    if ( get_option( 'autoelite_sample_page_updated_v2' ) ) {
        return;
    }

    $sample_pages = get_posts( array(
        'post_type'      => 'page',
        'post_status'    => 'any',
        'posts_per_page' => 10,
    ) );

    $sample_content = '<!-- Hero Banner Profil -->
<div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-500/15 via-slate-900 to-black p-6 sm:p-8 md:p-10 border border-amber-500/30 shadow-2xl">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-4">
            <span class="inline-block px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-amber-400 bg-amber-500/10 border border-amber-500/20 rounded-full">
                👑 Official Showroom &amp; Dealership
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight heading-font">
                Mewujudkan Standar Kemewahan &amp; Performa Terbaik
            </h1>
            <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
                AutoElite hadir sebagai pusat kurasi kendaraan premium dan mobil mewah pilihan. Kami menjembatani gairah berkendara Anda dengan unit eksklusif bergaransi serta layanan personal kelas satu.
            </p>
        </div>
        <div class="lg:col-span-5">
            <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-amber-500/20 h-64 sm:h-80 lg:h-[280px]">
                <img src="https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=800&q=80" alt="Mobil Sport Mewah AutoElite" class="w-full h-full object-cover transform hover:scale-105 transition duration-500" loading="lazy" />
            </div>
        </div>
    </div>
</div>

<!-- Cerita & Visi Kualitas -->
<div class="bg-slate-900/80 rounded-3xl p-6 sm:p-8 md:p-10 border border-slate-800 shadow-xl overflow-hidden">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-5 order-2 lg:order-1">
            <div class="relative rounded-2xl overflow-hidden shadow-xl border border-slate-700 h-64 sm:h-72 lg:h-[260px]">
                <img src="https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80" alt="Inspeksi Detail Mobil AutoElite" class="w-full h-full object-cover transform hover:scale-105 transition duration-500" loading="lazy" />
                <span class="absolute bottom-3 left-3 bg-black/70 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-lg border border-amber-500/30">
                    <i class="fas fa-certificate mr-1"></i> 150+ Poin Inspeksi
                </span>
            </div>
        </div>
        <div class="lg:col-span-7 order-1 lg:order-2 space-y-4">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-500 block">Standar Showroom Tertinggi</span>
            <h2 class="text-2xl sm:text-3xl font-bold text-white heading-font border-b border-slate-800 pb-3">
                Dedikasi Kualitas Tanpa Kompromi
            </h2>
            <p class="text-slate-300 leading-relaxed text-sm sm:text-base">
                Setiap unit di <strong class="text-white">AutoElite</strong> bukan sekadar kendaraan, melainkan sebuah mahakarya presisi. Kami memastikan setiap mobil yang tiba di showroom melalui <strong class="text-amber-400">150+ titik inspeksi komprehensif</strong>—mencakup integritas sasis, riwayat servis resmi, sistem kelistrikan, hingga keabsahan dokumen legalitas 100%.
            </p>
        </div>
    </div>
</div>

<!-- 3 Pilar Keunggulan -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-slate-900/90 rounded-2xl border border-slate-800 hover:border-amber-500/40 transition duration-300 overflow-hidden flex flex-col justify-between shadow-lg group">
        <div>
            <div class="overflow-hidden">
                <img src="https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=600&q=80" alt="Kurasi Eksklusif" class="w-full h-44 object-cover rounded-t-xl mb-4 group-hover:scale-105 transition duration-500" loading="lazy" />
            </div>
            <div class="px-6 pb-6">
                <div class="text-amber-400 text-xl font-bold mb-2 heading-font">01. Kurasi Eksklusif</div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Hanya unit dengan kondisi prima, bebas tabrakan besar, dan bebas banjir yang layak berada di jajaran koleksi showroom kami.
                </p>
            </div>
        </div>
    </div>

    <div class="bg-slate-900/90 rounded-2xl border border-slate-800 hover:border-amber-500/40 transition duration-300 overflow-hidden flex flex-col justify-between shadow-lg group">
        <div>
            <div class="overflow-hidden">
                <img src="https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=600&q=80" alt="Transparansi Dokumen" class="w-full h-44 object-cover rounded-t-xl mb-4 group-hover:scale-105 transition duration-500" loading="lazy" />
            </div>
            <div class="px-6 pb-6">
                <div class="text-amber-400 text-xl font-bold mb-2 heading-font">02. Transparansi Dokumen</div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Jaminan keaslian faktur, BPKB, dan STNK yang valid serta siap proses balik nama secara aman dan cepat.
                </p>
            </div>
        </div>
    </div>

    <div class="bg-slate-900/90 rounded-2xl border border-slate-800 hover:border-amber-500/40 transition duration-300 overflow-hidden flex flex-col justify-between shadow-lg group">
        <div>
            <div class="overflow-hidden">
                <img src="https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&w=600&q=80" alt="Layanan VIP" class="w-full h-44 object-cover rounded-t-xl mb-4 group-hover:scale-105 transition duration-500" loading="lazy" />
            </div>
            <div class="px-6 pb-6">
                <div class="text-amber-400 text-xl font-bold mb-2 heading-font">03. Layanan VIP</div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    Konsultasi personal kebutuhan armada, fasilitas test drive fleksibel, hingga penawaran opsi kredit eksklusif.
                </p>
            </div>
        </div>
    </div>
</div>

<!-- Call to Action Banner -->
<div class="bg-gradient-to-r from-slate-900 via-black to-slate-900 p-8 sm:p-10 rounded-3xl border border-amber-500/40 flex flex-col md:flex-row items-center justify-between gap-6 shadow-2xl">
    <div>
        <span class="text-xs font-bold uppercase tracking-wider text-amber-400 block mb-1">Konsultasi Eksklusif</span>
        <h3 class="text-xl sm:text-2xl font-bold text-white mb-1 heading-font">Tertarik dengan Koleksi Mobil Kami?</h3>
        <p class="text-sm text-slate-400">Konsultasikan kebutuhan armada impian Anda bersama tim konsultan spesialis kami hari ini.</p>
    </div>
    <a href="https://api.whatsapp.com/send?phone=6281391123841&text=Halo%20AutoElite,%20saya%20ingin%20konsultasi%20mengenai%20koleksi%20unit%20mobil" target="_blank" rel="noopener noreferrer" class="px-8 py-4 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-400 hover:to-amber-500 text-slate-950 font-bold rounded-xl transition duration-200 shadow-xl shadow-amber-500/20 whitespace-nowrap cursor-pointer flex items-center gap-2">
        <i class="fab fa-whatsapp text-lg"></i> Konsultasi WhatsApp
    </a>
</div>';

    if ( ! empty( $sample_pages ) ) {
        foreach ( $sample_pages as $page ) {
            if ( in_array( $page->post_name, array( 'sample-page', 'halaman-contoh', 'contoh-halaman' ), true ) || stripos( $page->post_content, 'This is an example page' ) !== false || stripos( $page->post_content, 'contoh halaman' ) !== false || stripos( $page->post_content, 'Official Showroom' ) !== false ) {
                wp_update_post( array(
                    'ID'           => $page->ID,
                    'post_title'   => 'Tentang Kami (AutoElite Showroom)',
                    'post_content' => $sample_content,
                ) );
            }
        }
    }

    update_option( 'autoelite_sample_page_updated_v2', 1 );
}
add_action( 'init', 'autoelite_update_sample_page_content' );

