<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <?php wp_head(); ?>
    <?php
    $primary_color    = get_theme_mod( 'autoelite_primary_color', '#c8962e' );
    $primary_hover    = get_theme_mod( 'autoelite_primary_hover', '#a8791d' );
    $custom_accent    = get_theme_mod( 'autoelite_text_accent', '' );
    $accent_source    = ! empty( $custom_accent ) ? $custom_accent : $primary_color;

    $on_primary       = function_exists( 'autoelite_get_contrast_color' ) ? autoelite_get_contrast_color( $primary_color ) : '#0f1117';
    $accent_on_light  = function_exists( 'autoelite_get_accent_for_light_bg' ) ? autoelite_get_accent_for_light_bg( $accent_source ) : '#8f620a';
    $accent_on_dark   = function_exists( 'autoelite_get_accent_for_dark_bg' ) ? autoelite_get_accent_for_dark_bg( $accent_source ) : '#e6bc5a';
    ?>
    <style id="autoelite-dynamic-theme-colors">
        @font-face {
            font-family: 'Playfair Display';
            font-style: normal;
            font-weight: 500 800;
            font-display: swap;
            src: url('<?php echo esc_url( get_template_directory_uri() . '/fonts/playfair-display-700.woff2' ); ?>') format('woff2');
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            font-style: normal;
            font-weight: 400 700;
            font-display: swap;
            src: url('<?php echo esc_url( get_template_directory_uri() . '/fonts/plus-jakarta-sans-400.woff2' ); ?>') format('woff2');
        }
        :root {
            --ae-sprite: url('<?php echo esc_url( get_template_directory_uri() . '/images/ae-icons-sprite.svg?ver=1.4.4' ); ?>');
            --color-primary: <?php echo esc_attr( $primary_color ); ?>;
            --color-primary-hover: <?php echo esc_attr( $primary_hover ); ?>;
            --color-on-primary: <?php echo esc_attr( $on_primary ); ?>;
            --color-accent-on-light: <?php echo esc_attr( $accent_on_light ); ?>;
            --color-accent-on-dark: <?php echo esc_attr( $accent_on_dark ); ?>;
            --color-text-accent: var(--color-accent-on-light);
            --bs-gold: var(--color-primary);
            --bs-dark-gold: var(--color-primary-hover);
            --accent: var(--color-primary);
            --accent-dark: var(--color-primary-hover);
        }
        .text-amber-500, .text-yellow-500, .text-amber-600, .text-gold {
            color: var(--color-accent-on-light) !important;
        }
        .ae-dark-section .text-amber-500, .ae-dark-section .text-amber-400, .ae-dark-section .text-yellow-400, .ae-dark-section .text-gold,
        .bg-slate-950 .text-amber-500, .bg-slate-950 .text-amber-400, .bg-slate-950 .text-gold,
        .bg-slate-900 .text-amber-400, .bg-slate-900 .text-amber-500, .bg-slate-900 .text-gold,
        header .text-amber-500, header .text-amber-400, header .text-gold,
        footer .text-amber-500, footer .text-amber-400, footer .text-gold,
        .hero-bg .text-gold, .bottom-cta-section .text-gold, .stats-card .text-gold,
        #reviewModal .text-amber-500, #reviewModal .text-amber-400 {
            color: var(--color-accent-on-dark) !important;
        }
        .text-amber-400, .text-yellow-400 {
            color: var(--color-primary) !important;
        }
        .bg-amber-500, .bg-yellow-500, .bg-amber-600, .bg-gold {
            background-color: var(--color-primary) !important;
            color: var(--color-on-primary) !important;
        }
        .border-amber-500, .border-yellow-500, .border-gold, .border-amber-400, .border-yellow-400 {
            border-color: var(--color-primary) !important;
        }
        .btn-primary-custom, a.bg-gradient-to-r.from-amber-500, button.bg-gradient-to-r.from-amber-500, .from-amber-500 {
            background: var(--color-primary) !important;
            color: var(--color-on-primary) !important;
        }
        .btn-primary-custom:hover, a.bg-gradient-to-r.from-amber-500:hover, button.bg-gradient-to-r.from-amber-500:hover, .hover\:from-amber-600:hover {
            background: var(--color-primary-hover) !important;
            color: var(--color-on-primary) !important;
        }
        .btn-secondary-custom {
            border-color: var(--color-accent-on-light) !important;
            color: var(--color-accent-on-light) !important;
        }
        .ae-dark-section .btn-secondary-custom,
        .bg-slate-950 .btn-secondary-custom,
        .hero-bg .btn-secondary-custom,
        .bottom-cta-section .btn-secondary-custom {
            border-color: var(--color-accent-on-dark) !important;
            color: var(--color-accent-on-dark) !important;
        }
        .btn-secondary-custom:hover {
            background: var(--color-primary) !important;
            border-color: var(--color-primary) !important;
            color: var(--color-on-primary) !important;
        }
        .nav-link-custom::after {
            background: var(--color-accent-on-dark) !important;
        }
        .hover-text-gold:hover, .hover\:text-gold:hover, .hover\:text-amber-400:hover {
            color: var(--color-accent-on-dark) !important;
        }
        .focus\:ring-amber-400:focus, .focus\:ring-yellow-400:focus, .focus\:ring-amber-500:focus {
            --tw-ring-color: var(--color-primary) !important;
        }
        ::selection {
            background-color: var(--color-primary) !important;
            color: var(--color-on-primary) !important;
        }
    </style>
</head>
<body <?php body_class( 'bg-[#faf8f5] text-[#18181b] antialiased' ); ?>>
<?php wp_body_open(); ?>
    <a class="skip-to-content" href="#main-content">Lewati ke konten utama</a>

    <?php
    $home_url    = trailingslashit( home_url( '/' ) );
    $home_prefix = is_front_page() ? '' : $home_url;

    $logo_light  = get_theme_mod( 'autoelite_logo_light', '' );
    $brand_text  = trim( (string) get_theme_mod( 'autoelite_brand_title', 'AutoElite' ) );
    if ( empty( $brand_text ) ) {
        $brand_text = 'AutoElite';
    }

    $phone_number = get_theme_mod( 'autoelite_phone_number', '(021) 1234-5678' );
    $phone_clean  = preg_replace( '/[^0-9]/', '', $phone_number );
    $wa_number    = function_exists( 'autoelite_get_wa_number' ) ? autoelite_get_wa_number() : preg_replace( '/[^0-9]/', '', get_theme_mod( 'autoelite_wa_number', '6281391123841' ) );
    $wa_message   = get_theme_mod( 'autoelite_wa_message', 'Halo AutoElite, saya tertarik untuk konsultasi unit mobil mewah.' );

    $header_cta_text = get_theme_mod( 'autoelite_header_cta_text', 'Hubungi Kami' );
    $header_cta_link = get_theme_mod( 'autoelite_header_cta_link', '' );
    if ( empty( $header_cta_link ) ) {
        $header_cta_link = 'tel:' . ( ! empty( $phone_clean ) ? $phone_clean : $wa_number );
    }
    ?>

    <header id="site-header" class="site-header-sticky sticky top-0 z-50 bg-[#0d0f14]/95 backdrop-blur-md border-b border-white/10 shadow-lg">
        <div id="ae-scroll-progress" class="ae-scroll-progress" aria-hidden="true"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-20">
                
                <div class="flex-shrink-0">
                    <a class="navbar-brand flex items-center gap-2" href="<?php echo esc_url( $home_url ); ?>">
                        <?php if ( ! empty( $logo_light ) ) : ?>
                            <img src="<?php echo esc_url( $logo_light ); ?>" alt="<?php echo esc_attr( $brand_text ); ?>" width="160" height="40" decoding="async" class="h-10 w-auto object-contain"/>
                        <?php elseif ( strcasecmp( $brand_text, 'AutoElite' ) === 0 ) : ?>
                            <span class="heading-font text-2xl md:text-3xl font-bold tracking-wider text-gold">
                                Auto<span class="text-white">Elite</span>
                            </span>
                        <?php else : ?>
                            <span class="heading-font text-2xl md:text-3xl font-bold tracking-wider text-gold">
                                <?php echo esc_html( $brand_text ); ?>
                            </span>
                        <?php endif; ?>
                    </a>
                </div>

                <nav aria-label="Navigasi Utama" class="hidden lg:flex items-center space-x-5 xl:space-x-7">
                    <a class="nav-link-custom nav-link-home text-sm font-medium tracking-wide text-zinc-200 transition-colors" href="<?php echo esc_url( $home_url ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_nav_home_label', 'Beranda' ) ); ?></a>
                    <a class="nav-link-custom nav-link-cars text-sm font-medium tracking-wide text-zinc-200 transition-colors" href="<?php echo esc_url( $home_prefix . '#mobil' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_nav_cars_label', 'Mobil' ) ); ?></a>
                    <a class="nav-link-custom text-sm font-medium tracking-wide text-zinc-200 transition-colors" href="<?php echo esc_url( $home_prefix . '#simulasi-kredit' ); ?>">Simulasi Kredit</a>
                    <a class="nav-link-custom nav-link-about text-sm font-medium tracking-wide text-zinc-200 transition-colors" href="<?php echo esc_url( $home_prefix . '#tentang' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_nav_about_label', 'Tentang Kami' ) ); ?></a>
                    <a class="nav-link-custom nav-link-location text-sm font-medium tracking-wide text-zinc-200 transition-colors" href="<?php echo esc_url( $home_prefix . '#lokasi' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_nav_location_label', 'Lokasi' ) ); ?></a>
                    <a class="nav-link-custom nav-link-testi text-sm font-medium tracking-wide text-zinc-200 transition-colors" href="<?php echo esc_url( $home_prefix . '#testimoni' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_nav_testi_label', 'Testimoni' ) ); ?></a>
                    <a class="nav-link-custom nav-link-contact text-sm font-medium tracking-wide text-zinc-200 transition-colors" href="<?php echo esc_url( $home_prefix . '#kontak' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_nav_contact_label', 'Kontak' ) ); ?></a>
                </nav>

                <div class="flex items-center gap-3">
                    <button type="button" id="ae-open-wishlist-btn" aria-label="Buka Garasi Favorit Anda" title="Garasi Favorit" class="relative inline-flex items-center justify-center w-11 h-11 rounded-xl bg-white/5 hover:bg-white/10 border border-white/10 text-zinc-200 hover:text-gold transition-colors cursor-pointer">
                        <i class="far fa-heart text-base" aria-hidden="true"></i>
                        <span id="ae-nav-wishlist-count" class="hidden absolute -top-1.5 -right-1.5 min-w-[20px] h-5 px-1 rounded-full bg-gold text-[#0f1117] text-[11px] font-extrabold tabular-nums flex items-center justify-center shadow">0</span>
                    </button>

                    <div class="hidden sm:block">
                        <a class="btn-primary-custom nav-header-cta-btn inline-flex items-center min-h-[44px] px-4 py-2.5 rounded-xl text-sm font-semibold shadow-sm" href="<?php echo esc_url( $header_cta_link ); ?>">
                            <i class="fas fa-phone mr-2" aria-hidden="true"></i><span class="nav-header-cta-text"><?php echo esc_html( $header_cta_text ); ?></span>
                        </a>
                    </div>

                    <button aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="mobile-nav-menu" class="lg:hidden inline-flex items-center justify-center w-11 h-11 rounded-xl text-zinc-200 hover:text-white hover:bg-white/10 transition-colors cursor-pointer" id="mobile-menu-btn" onclick="toggleMobileMenu()" type="button">
                        <i class="fas fa-bars icon-burger text-xl" aria-hidden="true"></i>
                        <i class="fas fa-times icon-close text-xl hidden" aria-hidden="true"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="hidden lg:hidden bg-[#12151e] border-t border-white/10 px-4 pt-3 pb-6 space-y-2" id="mobile-nav-menu">
            <a class="block px-3 py-2.5 rounded-lg text-base font-medium text-zinc-200 hover:text-gold hover:bg-white/5 nav-link-home" href="<?php echo esc_url( $home_url ); ?>" onclick="toggleMobileMenu(false)"><?php echo esc_html( get_theme_mod( 'autoelite_nav_home_label', 'Beranda' ) ); ?></a>
            <a class="block px-3 py-2.5 rounded-lg text-base font-medium text-zinc-200 hover:text-gold hover:bg-white/5 nav-link-cars" href="<?php echo esc_url( $home_prefix . '#mobil' ); ?>" onclick="toggleMobileMenu(false)"><?php echo esc_html( get_theme_mod( 'autoelite_nav_cars_label', 'Mobil' ) ); ?></a>
            <a class="block px-3 py-2.5 rounded-lg text-base font-medium text-zinc-200 hover:text-gold hover:bg-white/5" href="<?php echo esc_url( $home_prefix . '#simulasi-kredit' ); ?>" onclick="toggleMobileMenu(false)">Simulasi Kredit</a>
            <a class="block px-3 py-2.5 rounded-lg text-base font-medium text-zinc-200 hover:text-gold hover:bg-white/5 nav-link-about" href="<?php echo esc_url( $home_prefix . '#tentang' ); ?>" onclick="toggleMobileMenu(false)"><?php echo esc_html( get_theme_mod( 'autoelite_nav_about_label', 'Tentang Kami' ) ); ?></a>
            <a class="block px-3 py-2.5 rounded-lg text-base font-medium text-zinc-200 hover:text-gold hover:bg-white/5 nav-link-location" href="<?php echo esc_url( $home_prefix . '#lokasi' ); ?>" onclick="toggleMobileMenu(false)"><?php echo esc_html( get_theme_mod( 'autoelite_nav_location_label', 'Lokasi' ) ); ?></a>
            <a class="block px-3 py-2.5 rounded-lg text-base font-medium text-zinc-200 hover:text-gold hover:bg-white/5 nav-link-testi" href="<?php echo esc_url( $home_prefix . '#testimoni' ); ?>" onclick="toggleMobileMenu(false)"><?php echo esc_html( get_theme_mod( 'autoelite_nav_testi_label', 'Testimoni' ) ); ?></a>
            <a class="block px-3 py-2.5 rounded-lg text-base font-medium text-zinc-200 hover:text-gold hover:bg-white/5 nav-link-contact" href="<?php echo esc_url( $home_prefix . '#kontak' ); ?>" onclick="toggleMobileMenu(false)"><?php echo esc_html( get_theme_mod( 'autoelite_nav_contact_label', 'Kontak' ) ); ?></a>
            <div class="pt-3">
                <a class="btn-primary-custom block text-center w-full py-3 rounded-xl text-sm font-semibold shadow" href="<?php echo esc_url( $header_cta_link ); ?>">
                    <i class="fas fa-phone mr-2" aria-hidden="true"></i><?php echo esc_html( $header_cta_text ); ?>
                </a>
            </div>
        </div>
    </header>
