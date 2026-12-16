<?php
/**
 * Template part for displaying the Testimonials Section
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$testi_title = get_theme_mod( 'autoelite_testi_title', 'Apa Kata Klien Kami?' );
if ( stripos( $testi_title, 'Klien Kami' ) !== false ) {
    $testi_title_html = preg_replace( '/(Klien Kami\??)/i', '<span class="text-gold">$1</span>', esc_html( $testi_title ) );
} else {
    $testi_title_html = esc_html( $testi_title );
}

$reviews = new WP_Query( array(
    'post_type'      => 'testimoni',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
    'orderby'        => 'date',
    'order'          => 'DESC',
) );
?>
<section class="py-20 ae-light-section" id="testimoni">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14" data-reveal="up">
            <h2 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold text-zinc-900 mb-4 testi-section-title"><?php echo wp_kses_post( $testi_title_html ); ?></h2>
            <p class="text-lg text-zinc-600 testi-section-desc"><?php echo esc_html( get_theme_mod( 'autoelite_testi_desc', 'Cerita nyata dari klien kami yang telah merasakan layanan premium AutoElite' ) ); ?></p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6" id="testimonials-grid" data-stagger="95">
            <?php
            if ( $reviews->have_posts() ) :
                while ( $reviews->have_posts() ) : $reviews->the_post();
                    $t_name   = get_the_title();
                    $t_role   = get_post_meta( get_the_ID(), '_client_role_city', true ) ?: get_post_meta( get_the_ID(), '_autoelite_testi_role', true );
                    $t_rating = intval( get_post_meta( get_the_ID(), '_client_rating', true ) ?: ( get_post_meta( get_the_ID(), '_autoelite_testi_rating', true ) ?: 5 ) );
                    $t_quote  = get_the_content();
                    $t_photo  = get_the_post_thumbnail_url( get_the_ID(), 'thumbnail' ) ?: ( get_post_meta( get_the_ID(), '_client_avatar_url', true ) ?: '' );

                    if ( function_exists( 'autoelite_render_single_testimonial_card' ) ) {
                        autoelite_render_single_testimonial_card( $t_name, $t_role, $t_rating, $t_quote, $t_photo );
                    }
                endwhile;
                wp_reset_postdata();
            else :
                $default_testis = array(
                    1 => array(
                        'name'   => get_theme_mod( 'autoelite_testi1_name', 'Budi Santoso' ),
                        'photo'  => get_theme_mod( 'autoelite_testi1_photo', 'https://randomuser.me/api/portraits/men/32.jpg' ),
                        'quote'  => get_theme_mod( 'autoelite_testi1_quote', 'Pembelian mobil di AutoElite sangat eksklusif. Timnya profesional, mobil dalam kondisi sempurna, dan layanan VIP luar biasa.' ),
                        'role'   => 'Klien Prioritas, Jakarta',
                        'rating' => 5,
                    ),
                    2 => array(
                        'name'   => get_theme_mod( 'autoelite_testi2_name', 'Sari Indah' ),
                        'photo'  => get_theme_mod( 'autoelite_testi2_photo', 'https://randomuser.me/api/portraits/women/44.jpg' ),
                        'quote'  => get_theme_mod( 'autoelite_testi2_quote', 'Harga kompetitif dan proses pembiayaan sangat mudah. Saya mendapatkan mobil impian dengan pelayanan kelas dunia.' ),
                        'role'   => 'Eksekutif Muda, Surabaya',
                        'rating' => 5,
                    ),
                    3 => array(
                        'name'   => get_theme_mod( 'autoelite_testi3_name', 'Ahmad Fauzi' ),
                        'photo'  => get_theme_mod( 'autoelite_testi3_photo', 'https://randomuser.me/api/portraits/men/76.jpg' ),
                        'quote'  => get_theme_mod( 'autoelite_testi3_quote', 'Layanan purna jual sangat memuaskan. AutoElite benar-benar mengutamakan kepuasan klien.' ),
                        'role'   => 'Kolektor Mobil, Bandung',
                        'rating' => 5,
                    ),
                );

                foreach ( $default_testis as $dt ) :
                    if ( function_exists( 'autoelite_render_single_testimonial_card' ) ) {
                        autoelite_render_single_testimonial_card( $dt['name'], $dt['role'], $dt['rating'], $dt['quote'], $dt['photo'] );
                    }
                endforeach;
            endif;
            ?>
        </div>

        <div class="text-center mt-10" data-reveal="up">
            <button id="btn-open-review-modal" class="btn-primary-custom px-6 py-3.5 font-semibold rounded-xl shadow-md inline-flex items-center gap-2.5 cursor-pointer" type="button">
                <i class="fas fa-edit text-base" aria-hidden="true"></i> Tulis Ulasan Anda
            </button>
        </div>
    </div>
</section>

<?php get_template_part( 'template-parts/modal-review' ); ?>
