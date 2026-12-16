<?php
/**
 * Template part for displaying the Buying Process Section
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$process_title    = get_theme_mod( 'autoelite_process_title', 'Proses Pembelian Eksklusif' );
$process_subtitle = get_theme_mod( 'autoelite_process_subtitle', get_theme_mod( 'autoelite_process_desc', 'Nikmati proses pembelian mobil yang mudah, cepat, dan transparan' ) );

if ( stripos( $process_title, 'Eksklusif' ) !== false ) {
    $process_title_html = preg_replace( '/(Eksklusif)/i', '<span class="text-gold">$1</span>', esc_html( $process_title ) );
} else {
    $process_title_html = esc_html( $process_title );
}

$step1_icon  = get_theme_mod( 'autoelite_step1_icon', 'fas fa-search' );
$step1_title = get_theme_mod( 'autoelite_process_1_title', get_theme_mod( 'autoelite_step1_title', 'Pilih Mobil' ) );
$step1_desc  = get_theme_mod( 'autoelite_process_1_desc', get_theme_mod( 'autoelite_step1_desc', 'Jelajahi koleksi premium kami secara online atau di showroom' ) );

$step2_icon  = get_theme_mod( 'autoelite_step2_icon', 'fas fa-calendar-check' );
$step2_title = get_theme_mod( 'autoelite_process_2_title', get_theme_mod( 'autoelite_step2_title', 'Test Drive' ) );
$step2_desc  = get_theme_mod( 'autoelite_process_2_desc', get_theme_mod( 'autoelite_step2_desc', 'Rasakan pengalaman mengemudi dengan test drive eksklusif' ) );

$step3_icon  = get_theme_mod( 'autoelite_step3_icon', 'fas fa-file-contract' );
$step3_title = get_theme_mod( 'autoelite_process_3_title', get_theme_mod( 'autoelite_step3_title', 'Proses Transaksi' ) );
$step3_desc  = get_theme_mod( 'autoelite_process_3_desc', get_theme_mod( 'autoelite_step3_desc', 'Pilih skema pembayaran terbaik Anda dan selesaikan administrasi dengan cepat.' ) );

$step4_icon  = get_theme_mod( 'autoelite_step4_icon', 'fas fa-truck' );
$step4_title = get_theme_mod( 'autoelite_process_4_title', get_theme_mod( 'autoelite_step4_title', 'Pengiriman Aman' ) );
$step4_desc  = get_theme_mod( 'autoelite_process_4_desc', get_theme_mod( 'autoelite_step4_desc', 'Mobil Anda diantar dengan aman hingga ke tangan Anda' ) );
?>
<section class="py-20 bg-white" id="proses">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14" data-reveal="up">
            <h2 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold text-zinc-900 mb-4 process-section-title"><?php echo wp_kses_post( $process_title_html ); ?></h2>
            <p class="text-lg text-zinc-600 process-subtitle process-section-desc"><?php echo esc_html( $process_subtitle ); ?></p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-stagger="90">
            <div class="process-step-1 text-center p-8 rounded-2xl bg-[#faf8f5] border border-[#e7e1d7] hover:shadow-lg hover:-translate-y-1 transition duration-200">
                <div class="feature-icon mx-auto mb-6">
                    <i class="<?php echo esc_attr( $step1_icon ); ?> text-2xl" aria-hidden="true"></i>
                </div>
                <h3 class="text-xl font-bold text-zinc-900 mb-3 process-step-1-title"><?php echo esc_html( $step1_title ); ?></h3>
                <p class="text-zinc-600 leading-relaxed process-step-1-desc"><?php echo esc_html( $step1_desc ); ?></p>
            </div>
            <div class="process-step-2 text-center p-8 rounded-2xl bg-[#faf8f5] border border-[#e7e1d7] hover:shadow-lg hover:-translate-y-1 transition duration-200">
                <div class="feature-icon mx-auto mb-6">
                    <i class="<?php echo esc_attr( $step2_icon ); ?> text-2xl" aria-hidden="true"></i>
                </div>
                <h3 class="text-xl font-bold text-zinc-900 mb-3 process-step-2-title"><?php echo esc_html( $step2_title ); ?></h3>
                <p class="text-zinc-600 leading-relaxed process-step-2-desc"><?php echo esc_html( $step2_desc ); ?></p>
            </div>
            <div class="process-step-3 text-center p-8 rounded-2xl bg-[#faf8f5] border border-[#e7e1d7] hover:shadow-lg hover:-translate-y-1 transition duration-200">
                <div class="feature-icon mx-auto mb-6">
                    <i class="<?php echo esc_attr( $step3_icon ); ?> text-2xl" aria-hidden="true"></i>
                </div>
                <h3 class="text-xl font-bold text-zinc-900 mb-3 process-step-3-title"><?php echo esc_html( $step3_title ); ?></h3>
                <p class="text-zinc-600 leading-relaxed process-step-3-desc"><?php echo esc_html( $step3_desc ); ?></p>
            </div>
            <div class="process-step-4 text-center p-8 rounded-2xl bg-[#faf8f5] border border-[#e7e1d7] hover:shadow-lg hover:-translate-y-1 transition duration-200">
                <div class="feature-icon mx-auto mb-6">
                    <i class="<?php echo esc_attr( $step4_icon ); ?> text-2xl" aria-hidden="true"></i>
                </div>
                <h3 class="text-xl font-bold text-zinc-900 mb-3 process-step-4-title"><?php echo esc_html( $step4_title ); ?></h3>
                <p class="text-zinc-600 leading-relaxed process-step-4-desc"><?php echo esc_html( $step4_desc ); ?></p>
            </div>
        </div>
    </div>
</section>
