<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="main-content" class="site-main ae-light-section min-h-screen">
    
    <section class="relative ae-dark-section bg-[#0d0f14] text-white py-16 sm:py-20 border-b border-white/10 overflow-hidden">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white/5 text-gold border border-white/15 text-xs font-semibold uppercase tracking-wider mb-4">
                <i class="fas fa-crown" aria-hidden="true"></i> Katalog Resmi AutoElite
            </span>
            <h1 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold mb-4 tracking-tight">
                <?php
                if ( is_tax( 'kategori_mobil' ) ) {
                    single_term_title( 'Kategori: ' );
                } else {
                    echo 'Semua Koleksi <span class="text-gold">Mobil</span>';
                }
                ?>
            </h1>
            <p class="text-base sm:text-lg text-zinc-300 max-w-2xl mx-auto leading-relaxed">
                <?php
                if ( is_tax( 'kategori_mobil' ) ) {
                    echo esc_html( term_description() ?: 'Jelajahi seluruh portofolio kendaraan mewah dan eksklusif pada kategori ini.' );
                } else {
                    echo 'Jelajahi seluruh portofolio kendaraan mewah dan eksklusif kami.';
                }
                ?>
            </p>

            <nav aria-label="Breadcrumb" class="flex items-center justify-center gap-2 mt-6 text-sm text-zinc-400">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-gold transition-colors">Beranda</a>
                <span aria-hidden="true">/</span>
                <span class="text-gold font-medium"><?php is_tax( 'kategori_mobil' ) ? single_term_title() : esc_html_e( 'Katalog Mobil', 'autoelite' ); ?></span>
            </nav>
        </div>
    </section>

    <section class="py-16 sm:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <?php
            $archive_categories = get_terms( array(
                'taxonomy'   => 'kategori_mobil',
                'hide_empty' => false,
            ) );
            ?>
            <div class="mb-10 space-y-4">
                <?php if ( ! is_tax( 'kategori_mobil' ) && ! empty( $archive_categories ) && ! is_wp_error( $archive_categories ) ) : ?>
                    <div class="flex flex-wrap items-center justify-center gap-2" id="category-pills" role="group" aria-label="Filter cepat kategori mobil">
                        <button type="button" class="ae-cat-pill is-active min-h-[44px] px-4 py-2 rounded-full text-xs sm:text-sm font-semibold cursor-pointer" data-category="">Semua Kategori</button>
                        <?php foreach ( $archive_categories as $cat_term ) : ?>
                            <button type="button" class="ae-cat-pill min-h-[44px] px-4 py-2 rounded-full text-xs sm:text-sm font-semibold cursor-pointer" data-category="<?php echo esc_attr( $cat_term->slug ); ?>">
                                <?php echo esc_html( $cat_term->name ); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="flex flex-col lg:flex-row justify-between items-center gap-3 bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-[#e7e1d7]">
                    <div class="w-full lg:w-auto flex flex-col sm:flex-row items-center gap-3 flex-1">
                        <input aria-label="Cari nama atau model mobil" class="w-full sm:w-64 min-h-[44px] px-4 py-3 bg-[#faf8f5] border border-[#e2dcd0] rounded-xl text-zinc-800 placeholder-zinc-500 text-sm" id="search-input" placeholder="Cari mobil (misal: BMW, Fortuner)..." type="search"/>
                        <select aria-label="Filter merek mobil" class="w-full sm:w-44 min-h-[44px] px-4 py-3 bg-[#faf8f5] border border-[#e2dcd0] rounded-xl text-zinc-800 text-sm" id="brand-filter">
                            <option value="">Semua Merek</option>
                            <option value="toyota">Toyota</option>
                            <option value="honda">Honda</option>
                            <option value="mitsubishi">Mitsubishi</option>
                            <option value="suzuki">Suzuki</option>
                            <option value="bmw">BMW</option>
                            <option value="mercedes">Mercedes-Benz</option>
                        </select>
                        <select aria-label="Filter rentang harga" class="w-full sm:w-48 min-h-[44px] px-4 py-3 bg-[#faf8f5] border border-[#e2dcd0] rounded-xl text-zinc-800 text-sm" id="price-filter">
                            <option value="">Semua Harga</option>
                            <option value="under-400">Di bawah Rp 400 Juta</option>
                            <option value="400-800">Rp 400 - 800 Juta</option>
                            <option value="over-800">Di atas Rp 800 Juta</option>
                        </select>
                        <select aria-label="Urutkan daftar mobil" class="w-full sm:w-44 min-h-[44px] px-4 py-3 bg-[#faf8f5] border border-[#e2dcd0] rounded-xl text-zinc-800 text-sm" id="sort-filter">
                            <option value="default">Urutkan: Terbaru</option>
                            <option value="price-asc">Harga: Terendah</option>
                            <option value="price-desc">Harga: Tertinggi</option>
                            <option value="rating-desc">Rating: Tertinggi</option>
                        </select>
                    </div>
                    <button class="btn-primary-custom w-full lg:w-auto min-h-[44px] px-6 py-3 rounded-xl font-semibold shadow-sm flex items-center justify-center gap-2 text-sm cursor-pointer" onclick="filterCars()" type="button">
                        <i class="fas fa-filter text-xs" aria-hidden="true"></i><span>Terapkan Filter</span>
                    </button>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs text-zinc-600 px-1">
                    <span id="car-results-count" class="tabular-nums font-medium">Menampilkan katalog lengkap</span>
                    <span>Klik ikon hati untuk simpan ke Garasi Favorit</span>
                </div>
            </div>

            <?php if ( have_posts() ) : ?>
                <div class="flex flex-wrap justify-center gap-8" id="car-grid" data-stagger="80" data-api-live="true" data-per-page="12">
                    <?php while ( have_posts() ) : the_post(); ?>
                        <?php get_template_part( 'template-parts/card-mobil' ); ?>
                    <?php endwhile; ?>
                </div>

                <div id="car-empty-state" class="hidden py-12 px-6 text-center bg-white rounded-2xl border border-[#e7e1d7] max-w-lg mx-auto mt-6">
                    <i class="fas fa-car text-3xl text-gold mb-3" aria-hidden="true"></i>
                    <h2 class="heading-font text-xl font-bold text-zinc-900 mb-2">Tidak ada unit yang sesuai filter</h2>
                    <p class="text-sm text-zinc-600 mb-5">Coba ubah kata kunci pencarian, merek, atau rentang harga Anda.</p>
                    <button type="button" onclick="resetCarFilters()" class="btn-secondary-custom px-6 py-2.5 rounded-xl text-sm font-semibold cursor-pointer">
                        Reset Filter
                    </button>
                </div>
                
                <div class="mt-12 flex justify-center">
                    <?php
                    the_posts_pagination( array(
                        'mid_size'  => 2,
                        'prev_text' => '&larr; ' . __( 'Sebelumnya', 'autoelite' ),
                        'next_text' => __( 'Selanjutnya', 'autoelite' ) . ' &rarr;',
                        'class'     => 'autoelite-pagination flex items-center gap-2 text-sm font-medium',
                    ) );
                    ?>
                </div>
            <?php else : ?>
                <div class="text-center py-16 text-zinc-500">
                    <i class="fas fa-car text-4xl text-gold mb-4" aria-hidden="true"></i>
                    <p class="text-lg">Belum ada unit mobil dalam katalog saat ini.</p>
                </div>
            <?php endif; ?>

        </div>
    </section>
</main>

<style>
.autoelite-pagination .nav-links {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    flex-wrap: wrap;
    justify-content: center;
}
.autoelite-pagination .page-numbers {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 2.5rem;
    height: 2.5rem;
    padding: 0 0.75rem;
    border-radius: 0.75rem;
    background-color: #ffffff;
    border: 1px solid #e7e1d7;
    color: #18181b;
    font-weight: 600;
    transition: border-color 0.2s ease, color 0.2s ease, background-color 0.2s ease;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.04);
}
.autoelite-pagination .page-numbers:hover {
    border-color: var(--color-primary);
    color: var(--color-accent-on-light);
}
.autoelite-pagination .page-numbers.current {
    background: var(--color-primary);
    color: var(--color-on-primary);
    border-color: transparent;
}
.autoelite-pagination .page-numbers.dots {
    border: none;
    background: transparent;
    box-shadow: none;
}
</style>

<?php
get_footer();
