<?php
/**
 * Template part for displaying the Hero Section (LCP-optimized with eager WebP <img> & fetchpriority="high")
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$hero_img = function_exists( 'autoelite_get_hero_image_data' )
    ? autoelite_get_hero_image_data()
    : array(
        'src'    => get_template_directory_uri() . '/images/hero-showroom.webp',
        'mobile' => get_template_directory_uri() . '/images/hero-showroom-mobile.webp',
        'srcset' => get_template_directory_uri() . '/images/hero-showroom-mobile.webp 720w, ' . get_template_directory_uri() . '/images/hero-showroom.webp 1280w',
    );

$hero_btn1_text = get_theme_mod( 'autoelite_hero_btn1_text', 'Jelajahi Koleksi' );
$hero_btn1_url  = get_theme_mod( 'autoelite_hero_btn1_url', '#mobil' );
$hero_btn2_text = get_theme_mod( 'autoelite_hero_btn2_text', 'Booking Test Drive' );
$hero_btn2_url  = get_theme_mod( 'autoelite_hero_btn2_url', '#test-drive' );
$open_td_modal  = in_array( trim( (string) $hero_btn2_url ), array( '', '#kontak', '#test-drive' ), true );

$car_counts_ssr   = wp_count_posts( 'mobil' );
$total_units_ssr  = isset( $car_counts_ssr->publish ) ? (int) $car_counts_ssr->publish : 0;
$ssr_live_label   = $total_units_ssr > 0
    ? sprintf( 'Showroom Resmi • %d Unit Ready Inspeksi', $total_units_ssr )
    : 'Showroom Resmi & Koleksi Siap Inspeksi';
?>
<section class="hero-bg ae-dark-section relative overflow-hidden bg-[#0d0f14] text-white py-20 lg:py-32 flex items-center min-h-[560px] lg:min-h-[600px]">
    <?php if ( ! empty( $hero_img['src'] ) ) : ?>
        <picture>
            <?php if ( ! empty( $hero_img['mobile'] ) && $hero_img['mobile'] !== $hero_img['src'] ) : ?>
                <source media="(max-width: 768px)" srcset="<?php echo esc_url( $hero_img['mobile'] ); ?>" type="image/webp" />
            <?php endif; ?>
            <img
                src="<?php echo esc_url( $hero_img['src'] ); ?>"
                width="1120"
                height="630"
                alt=""
                aria-hidden="true"
                fetchpriority="high"
                decoding="sync"
                class="hero-bg-img absolute inset-0 w-full h-full object-cover object-center pointer-events-none select-none"
            />
        </picture>
    <?php endif; ?>
    <div aria-hidden="true" class="absolute inset-0 pointer-events-none" style="background: linear-gradient(110deg, rgba(13, 15, 20, 0.90) 0%, rgba(13, 15, 20, 0.74) 55%, rgba(13, 15, 20, 0.48) 100%);"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
        <div class="max-w-3xl">
            <div class="ae-hero-stagger-1 mb-5">
                <span id="ae-hero-live-status" class="ae-live-pill">
                    <span id="ae-hero-live-dot" class="ae-live-dot" aria-hidden="true"></span>
                    <span id="ae-hero-live-text"><?php echo esc_html( $ssr_live_label ); ?></span>
                </span>
            </div>
            <h1 class="ae-hero-stagger-2 heading-font text-3xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white mb-6 leading-tight text-balance"><?php echo esc_html( get_theme_mod( 'autoelite_hero_title', 'Wujudkan Impian Anda dengan Mobil Mewah' ) ); ?></h1>
            <p class="ae-hero-stagger-3 text-lg sm:text-xl text-zinc-200 mb-8 leading-relaxed hero-desc"><?php echo esc_html( get_theme_mod( 'autoelite_hero_desc', 'AutoElite menawarkan koleksi mobil premium dengan layanan eksklusif, harga kompetitif, dan pengalaman pembelian yang tak tertandingi.' ) ); ?></p>
            <div class="ae-hero-stagger-4 flex flex-col sm:flex-row gap-4">
                <a class="hero-btn-primary btn-primary-custom inline-flex items-center justify-center min-h-[48px] px-7 py-4 rounded-xl text-base font-semibold shadow-lg hero-cta-btn1" href="<?php echo esc_url( $hero_btn1_url ); ?>">
                    <i class="fas fa-car mr-2" aria-hidden="true"></i><?php echo esc_html( $hero_btn1_text ); ?>
                </a>
                <?php if ( $open_td_modal ) : ?>
                    <button type="button" onclick="openTestDriveModal()" class="hero-btn-secondary btn-secondary-custom inline-flex items-center justify-center min-h-[48px] px-7 py-4 rounded-xl text-base font-semibold hero-cta-btn2 cursor-pointer">
                        <i class="far fa-calendar-alt mr-2" aria-hidden="true"></i><?php echo esc_html( $hero_btn2_text ); ?>
                    </button>
                <?php else : ?>
                    <a class="hero-btn-secondary btn-secondary-custom inline-flex items-center justify-center min-h-[48px] px-7 py-4 rounded-xl text-base font-semibold hero-cta-btn2" href="<?php echo esc_url( $hero_btn2_url ); ?>">
                        <i class="far fa-calendar-alt mr-2" aria-hidden="true"></i><?php echo esc_html( $hero_btn2_text ); ?>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
