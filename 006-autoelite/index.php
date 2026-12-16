<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main-content" class="site-main ae-light-section py-16 min-h-[60vh]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <?php
        if ( have_posts() ) :
            while ( have_posts() ) :
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class( 'mb-8 bg-white p-6 sm:p-8 rounded-2xl shadow-sm border border-[#e7e1d7]' ); ?>>
                    <header class="entry-header mb-4 pb-3 border-b border-[#efe9df]">
                        <?php the_title( '<h2 class="entry-title heading-font text-2xl sm:text-3xl font-bold text-zinc-900">', '</h2>' ); ?>
                    </header>
                    <div class="entry-content text-zinc-700 leading-relaxed space-y-4">
                        <?php the_content(); ?>
                    </div>
                </article>
                <?php
            endwhile;

            the_posts_navigation();
        else :
            ?>
            <div class="bg-white border border-[#e7e1d7] rounded-2xl p-10 text-center shadow-sm">
                <i class="fas fa-folder-open text-3xl text-gold mb-3" aria-hidden="true"></i>
                <p class="text-zinc-600 text-lg"><?php esc_html_e( 'Belum ada konten yang ditemukan.', 'autoelite' ); ?></p>
            </div>
            <?php
        endif;
        ?>
    </div>
</main>

<?php
get_footer();
