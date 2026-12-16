<?php
/**
 * The template for displaying all single pages
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main-content" class="site-main ae-dark-section bg-[#0d0f14] text-zinc-200 min-h-screen py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto space-y-8">
        <?php
        while ( have_posts() ) :
            the_post();

            $content = get_the_content();
            $slug    = get_post_field( 'post_name', get_the_ID() );

            // Check if this is the sample page / default text / empty content
            if ( empty( trim( $content ) ) || in_array( $slug, array( 'sample-page', 'halaman-contoh', 'contoh-halaman' ), true ) || stripos( $content, 'This is an example page' ) !== false || stripos( $content, 'Ini adalah contoh halaman' ) !== false || stripos( $content, 'halaman contoh' ) !== false ) :
                ?>
                <!-- Hero Banner Profil -->
                <div class="about-hero-box relative overflow-hidden rounded-3xl bg-gradient-to-r from-amber-500/15 via-slate-900 to-black p-6 sm:p-8 md:p-10 border border-amber-500/30 shadow-2xl">
                    <?php
                    if ( function_exists( 'autoelite_render_about_hero_partial' ) ) {
                        autoelite_render_about_hero_partial();
                    }
                    ?>
                </div>

                <!-- Cerita & Visi Kualitas -->
                <div class="about-quality-box bg-slate-900/80 rounded-3xl p-6 sm:p-8 md:p-10 border border-slate-800 shadow-xl overflow-hidden">
                    <?php
                    if ( function_exists( 'autoelite_render_about_quality_partial' ) ) {
                        autoelite_render_about_quality_partial();
                    }
                    ?>
                </div>

                <!-- 3 Pilar Keunggulan -->
                <div class="about-pillars-grid grid grid-cols-1 md:grid-cols-3 gap-6">
                    <?php
                    if ( function_exists( 'autoelite_render_about_pillars_partial' ) ) {
                        autoelite_render_about_pillars_partial();
                    }
                    ?>
                </div>

                <!-- Call to Action Banner -->
                <div class="bg-gradient-to-r from-slate-900 via-black to-slate-900 p-8 sm:p-10 rounded-3xl border border-amber-500/40 flex flex-col md:flex-row items-center justify-between gap-6 shadow-2xl">
                    <div>
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-400 block mb-1">Konsultasi Eksklusif</span>
                        <h3 class="text-xl sm:text-2xl font-bold text-white mb-1 heading-font">Tertarik dengan Koleksi Mobil Kami?</h3>
                        <p class="text-sm text-slate-400">Konsultasikan kebutuhan armada impian Anda bersama tim konsultan spesialis kami hari ini.</p>
                    </div>
                    <?php
                    $page_wa_num = function_exists( 'autoelite_get_wa_number' ) ? autoelite_get_wa_number() : '6281391123841';
                    $page_wa_url = 'https://api.whatsapp.com/send?phone=' . $page_wa_num . '&text=' . rawurlencode( 'Halo AutoElite, saya ingin konsultasi mengenai koleksi unit mobil' );
                    ?>
                    <a href="<?php echo esc_url( $page_wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-primary-custom px-8 py-4 font-bold rounded-xl transition duration-200 shadow-lg whitespace-nowrap cursor-pointer flex items-center gap-2">
                        <i class="fab fa-whatsapp text-lg" aria-hidden="true"></i> Konsultasi WhatsApp
                    </a>
                </div>
                <?php
            else :
                // Regular custom page content
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-content space-y-6' ); ?>>
                    <?php if ( ! has_block( 'core/heading' ) ) : ?>
                        <header class="entry-header border-b border-slate-800 pb-4 mb-6">
                            <h1 class="text-3xl md:text-4xl font-extrabold text-white tracking-tight heading-font">
                                <?php the_title(); ?>
                            </h1>
                        </header>
                    <?php endif; ?>

                    <div class="prose prose-invert prose-amber max-w-none text-slate-300 leading-relaxed">
                        <?php the_content(); ?>
                    </div>
                </article>
                <?php
            endif;

        endwhile;
        ?>
    </div>
</main>

<?php
get_footer();
