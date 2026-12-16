<?php
/**
 * Template part for displaying the FAQ Section
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$faq_title = get_theme_mod( 'autoelite_faq_title', 'Pertanyaan Umum' );
if ( stripos( $faq_title, 'Umum' ) !== false ) {
    $faq_title_html = preg_replace( '/(Umum)/i', '<span class="text-gold">$1</span>', esc_html( $faq_title ) );
} else {
    $faq_title_html = esc_html( $faq_title );
}
?>
<section class="py-20 ae-light-section" id="faq">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14" data-reveal="up">
            <h2 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold text-zinc-900 mb-4 faq-section-title"><?php echo wp_kses_post( $faq_title_html ); ?></h2>
            <p class="text-lg text-zinc-600 faq-section-desc"><?php echo esc_html( get_theme_mod( 'autoelite_faq_desc', 'Jawaban atas pertanyaan Anda tentang pembelian mobil di AutoElite' ) ); ?></p>
        </div>
        
        <div class="faq-accordion-container max-w-3xl mx-auto space-y-4" id="faqAccordion" data-stagger="75">
            <?php
            if ( function_exists( 'autoelite_render_faq_accordion_partial' ) ) {
                autoelite_render_faq_accordion_partial();
            } else {
            ?>
                <div class="faq-item bg-white rounded-2xl shadow-sm border border-[#e7e1d7] overflow-hidden transition-colors">
                    <button aria-expanded="true" class="w-full px-6 py-5 text-left font-semibold text-zinc-900 flex justify-between items-center hover:bg-[#faf8f5] transition cursor-pointer" onclick="toggleFaq(this)" type="button">
                        <span><?php echo esc_html( get_theme_mod( 'autoelite_faq1_q', 'Bagaimana cara membeli mobil di sini?' ) ); ?></span>
                        <i class="fas fa-chevron-down faq-icon text-gold transition-transform duration-300 transform rotate-180" aria-hidden="true"></i>
                    </button>
                    <div class="faq-body px-6 pb-6 pt-3 text-zinc-600 leading-relaxed border-t border-[#f0ebe2]">
                        <?php echo esc_html( get_theme_mod( 'autoelite_faq1_a', 'Prosesnya mudah! Pilih mobil impianmu di situs kami, isi formulir pemesanan, dan tim kami siap membantu sampai mobilmu dikirim ke rumah.' ) ); ?>
                    </div>
                </div>

                <div class="faq-item bg-white rounded-2xl shadow-sm border border-[#e7e1d7] overflow-hidden transition-colors">
                    <button aria-expanded="false" class="w-full px-6 py-5 text-left font-semibold text-zinc-900 flex justify-between items-center hover:bg-[#faf8f5] transition cursor-pointer" onclick="toggleFaq(this)" type="button">
                        <span><?php echo esc_html( get_theme_mod( 'autoelite_faq2_q', 'Apakah ada garansi untuk mobil bekas?' ) ); ?></span>
                        <i class="fas fa-chevron-down faq-icon text-gold transition-transform duration-300" aria-hidden="true"></i>
                    </button>
                    <div class="faq-body hidden px-6 pb-6 pt-3 text-zinc-600 leading-relaxed border-t border-[#f0ebe2]">
                        <?php echo esc_html( get_theme_mod( 'autoelite_faq2_a', 'Ya, mobil bekas kami dilengkapi garansi mesin 1 tahun dan laporan inspeksi lengkap.' ) ); ?>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>
