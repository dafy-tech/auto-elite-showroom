<?php
/**
 * 404 Not Found Template
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

$archive_url = get_post_type_archive_link( 'mobil' );
if ( empty( $archive_url ) ) {
    $archive_url = home_url( '/mobil/' );
}
?>

<main id="main-content" class="site-main ae-dark-section bg-[#0d0f14] text-white min-h-[70vh] flex items-center py-20">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 text-center">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/5 border border-white/15 text-gold text-xs font-semibold uppercase tracking-wider mb-6">
            <i class="fas fa-compass" aria-hidden="true"></i> Error 404
        </span>
        <h1 class="heading-font text-4xl sm:text-5xl font-bold text-white mb-4">Halaman Tidak Ditemukan</h1>
        <p class="text-zinc-400 text-base sm:text-lg leading-relaxed mb-8">
            Halaman atau unit kendaraan yang Anda cari mungkin telah dipindahkan, terjual, atau alamat tautannya tidak sesuai.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-primary-custom px-7 py-3.5 rounded-xl font-semibold inline-flex items-center gap-2 shadow-md">
                <i class="fas fa-home" aria-hidden="true"></i> Kembali ke Beranda
            </a>
            <a href="<?php echo esc_url( $archive_url ); ?>" class="btn-secondary-custom px-7 py-3.5 rounded-xl font-semibold inline-flex items-center gap-2">
                <i class="fas fa-car" aria-hidden="true"></i> Jelajahi Katalog Mobil
            </a>
        </div>
    </div>
</main>

<?php
get_footer();
