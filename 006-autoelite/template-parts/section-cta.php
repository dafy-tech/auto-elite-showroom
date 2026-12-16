<?php
/**
 * Template part for displaying the Bottom Call-To-Action (CTA) section
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$cta_title       = get_theme_mod( 'autoelite_cta_title', 'Wujudkan Mobil Impian Anda Sekarang' );
$cta_desc        = get_theme_mod( 'autoelite_cta_desc', 'Hubungi kami untuk konsultasi eksklusif dan penawaran terbaik.<br/>Tim VIP kami siap melayani Anda.' );
$cta_btn1_text   = get_theme_mod( 'autoelite_cta_primary_text', get_theme_mod( 'autoelite_cta_btn1_text', 'Hubungi Sekarang' ) );
$cta_btn1_url    = get_theme_mod( 'autoelite_cta_primary_url', get_theme_mod( 'autoelite_cta_btn1_url', '' ) );
$cta_btn2_text   = get_theme_mod( 'autoelite_cta_wa_text', get_theme_mod( 'autoelite_cta_btn2_text', 'Chat WhatsApp' ) );
$cta_btn2_url    = get_theme_mod( 'autoelite_cta_btn2_url', '' );
$cta_bg_img      = get_theme_mod( 'autoelite_cta_bg_image', '' );

$cta_phone_num   = get_theme_mod( 'autoelite_phone_number', '(021) 1234-5678' );
$cta_phone_clean = preg_replace( '/[^0-9]/', '', $cta_phone_num );
$default_wa      = function_exists( 'autoelite_get_wa_number' ) ? autoelite_get_wa_number() : '6281391123841';
if ( empty( $cta_btn1_url ) ) {
    $cta_btn1_url = 'tel:' . ( ! empty( $cta_phone_clean ) ? $cta_phone_clean : $default_wa );
}

$cta_wa_num      = preg_replace( '/[^0-9]/', '', (string) get_theme_mod( 'autoelite_cta_wa_number', '' ) );
if ( empty( $cta_wa_num ) ) {
    $cta_wa_num = $default_wa;
}
$cta_wa_msg      = get_theme_mod( 'autoelite_wa_message', 'Halo AutoElite, saya tertarik untuk konsultasi unit mobil mewah.' );
if ( empty( $cta_btn2_url ) ) {
    $cta_btn2_url = 'https://wa.me/' . esc_attr( $cta_wa_num ) . '?text=' . rawurlencode( $cta_wa_msg );
}

$cta_bg_style = ! empty( $cta_bg_img ) ? 'style="background: linear-gradient(rgba(13, 15, 20, 0.86), rgba(13, 15, 20, 0.86)), url(' . esc_url( $cta_bg_img ) . ') no-repeat center center/cover;"' : '';
?>
<section class="py-20 ae-dark-section bg-[#0d0f14] text-white bottom-cta-section text-center relative overflow-hidden border-t border-white/10" <?php echo $cta_bg_style; ?>>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10" data-reveal="up">
        <h2 class="heading-font text-2xl sm:text-3xl md:text-4xl lg:text-5xl font-bold text-white text-center text-balance mb-4 bottom-cta-title"><?php echo esc_html( $cta_title ); ?></h2>
        <p class="max-w-2xl mx-auto text-zinc-300 text-sm md:text-base text-center mt-4 leading-relaxed bottom-cta-desc"><?php echo wp_kses_post( $cta_desc ); ?></p>
        <div class="flex flex-wrap items-center justify-center gap-4 mt-8">
            <a class="cta-whatsapp-btn ae-wa-cta-btn inline-flex items-center justify-center px-9 py-4 rounded-2xl text-base sm:text-lg font-bold shadow-xl bottom-cta-btn2" id="btn-cta-whatsapp" href="<?php echo esc_url( $cta_btn2_url ); ?>" rel="noopener noreferrer" target="_blank">
                <i class="fab fa-whatsapp text-2xl mr-2.5" aria-hidden="true"></i><?php echo esc_html( $cta_btn2_text ); ?>
            </a>
            <a class="cta-primary-btn btn-primary-custom inline-flex items-center justify-center px-8 py-4 rounded-2xl text-base font-semibold shadow-md bottom-cta-btn1" href="<?php echo esc_url( $cta_btn1_url ); ?>">
                <i class="fas fa-phone mr-2" aria-hidden="true"></i><?php echo esc_html( $cta_btn1_text ); ?>
            </a>
        </div>
    </div>
</section>
