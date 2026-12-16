<?php
/**
 * Template part for displaying the Promo Section
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$promo_sec_title  = get_theme_mod( 'autoelite_promo_sec_title', 'Penawaran Eksklusif' );
$promo_subtitle   = get_theme_mod( 'autoelite_promo_subtitle', get_theme_mod( 'autoelite_promo_sec_desc', 'Manfaatkan promo terbatas untuk koleksi mobil premium kami' ) );
$promo_btn_text   = get_theme_mod( 'autoelite_promo_btn_text', 'Claim Promo Sekarang' );
$promo_btn_url    = get_theme_mod( 'autoelite_promo_btn_url', '#kontak' );

if ( stripos( $promo_sec_title, 'Eksklusif' ) !== false ) {
    $promo_title_html = preg_replace( '/(Eksklusif)/i', '<span class="text-gold">$1</span>', esc_html( $promo_sec_title ) );
} else {
    $promo_title_html = esc_html( $promo_sec_title );
}
?>
<section class="py-20 bg-white" id="promo">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14" data-reveal="up">
            <h2 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold text-zinc-900 mb-4 promo-section-title"><?php echo wp_kses_post( $promo_title_html ); ?></h2>
            <p class="text-lg text-zinc-600 promo-subtitle promo-section-desc"><?php echo esc_html( $promo_subtitle ); ?></p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch" data-stagger="90">
            <div class="stats-card ae-dark-card promo-card-1 flex flex-col justify-center h-full min-h-[144px] p-6 sm:p-8 rounded-2xl text-center">
                <h3 class="text-xl font-bold mb-2 text-white promo-card-1-title"><?php echo esc_html( get_theme_mod( 'autoelite_promo1_title', 'Diskon Rp 25 Juta' ) ); ?></h3>
                <p class="text-zinc-300 leading-relaxed text-sm sm:text-base mb-0 promo-card-1-desc"><?php echo esc_html( get_theme_mod( 'autoelite_promo1_desc', 'Untuk semua SUV premium' ) ); ?></p>
            </div>
            <div class="stats-card ae-dark-card promo-card-2 flex flex-col justify-center h-full min-h-[144px] p-6 sm:p-8 rounded-2xl text-center">
                <h3 class="text-xl font-bold mb-2 text-white promo-card-2-title"><?php echo esc_html( get_theme_mod( 'autoelite_promo2_title', 'Garansi Resmi 1 Tahun' ) ); ?></h3>
                <p class="text-zinc-300 leading-relaxed text-sm sm:text-base mb-0 promo-card-2-desc"><?php echo esc_html( get_theme_mod( 'autoelite_promo2_desc', 'Perlindungan penuh untuk kenyamanan Anda' ) ); ?></p>
            </div>
            <div class="stats-card ae-dark-card promo-card-3 flex flex-col justify-center h-full min-h-[144px] p-6 sm:p-8 rounded-2xl text-center">
                <h3 class="text-xl font-bold mb-2 text-white promo-card-3-title"><?php echo esc_html( get_theme_mod( 'autoelite_promo3_title', 'Servis Gratis 2 Tahun' ) ); ?></h3>
                <p class="text-zinc-300 leading-relaxed text-sm sm:text-base mb-0 promo-card-3-desc"><?php echo esc_html( get_theme_mod( 'autoelite_promo3_desc', 'Untuk pembelian bulan ini' ) ); ?></p>
            </div>
        </div>
        <div class="text-center mt-12" data-reveal="up">
            <a class="promo-btn-claim btn-primary-custom inline-flex items-center px-8 py-4 rounded-xl text-base font-semibold shadow-md promo-cta-btn" href="<?php echo esc_url( $promo_btn_url ); ?>">
                <i class="fas fa-tags mr-2" aria-hidden="true"></i><?php echo esc_html( $promo_btn_text ); ?>
            </a>
        </div>
    </div>
</section>
