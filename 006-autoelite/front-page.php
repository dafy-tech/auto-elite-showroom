<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>
<main id="main-content">

    <?php get_template_part( 'template-parts/section-hero' ); ?>

    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php
            $whyus_title = get_theme_mod( 'autoelite_whyus_title', 'Mengapa AutoElite?' );
            if ( stripos( $whyus_title, 'AutoElite' ) !== false ) {
                $whyus_title_html = preg_replace( '/(AutoElite\??)/i', '<span class="text-gold">$1</span>', esc_html( $whyus_title ) );
            } else {
                $whyus_title_html = esc_html( $whyus_title );
            }
            ?>
            <div class="text-center max-w-3xl mx-auto mb-14" data-reveal="up">
                <h2 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold text-zinc-900 mb-4 whyus-section-title"><?php echo wp_kses_post( $whyus_title_html ); ?></h2>
                <p class="text-lg text-zinc-600 whyus-section-desc"><?php echo esc_html( get_theme_mod( 'autoelite_whyus_desc', 'Kami menghadirkan pengalaman pembelian mobil mewah dengan layanan kelas dunia dan kualitas tak tertandingi.' ) ); ?></p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6" data-stagger="95">
                <div class="text-center p-8 rounded-2xl bg-[#faf8f5] border border-[#e7e1d7] hover:shadow-lg hover:-translate-y-1 transition duration-200">
                    <div class="feature-icon mx-auto mb-6">
                        <i class="<?php echo esc_attr( get_theme_mod( 'autoelite_whyus_1_icon', 'fas fa-shield-alt' ) ); ?> text-2xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-3 whyus-card-1-title"><?php echo esc_html( get_theme_mod( 'autoelite_whyus_1_title', 'Garansi Premium' ) ); ?></h3>
                    <p class="text-zinc-600 leading-relaxed whyus-card-1-desc"><?php echo esc_html( get_theme_mod( 'autoelite_whyus_1_desc', 'Setiap mobil dilengkapi garansi resmi dan sertifikasi keaslian untuk ketenangan Anda.' ) ); ?></p>
                </div>
                <div class="text-center p-8 rounded-2xl bg-[#faf8f5] border border-[#e7e1d7] hover:shadow-lg hover:-translate-y-1 transition duration-200">
                    <div class="feature-icon mx-auto mb-6">
                        <i class="<?php echo esc_attr( get_theme_mod( 'autoelite_whyus_2_icon', 'fas fa-hand-holding-usd' ) ); ?> text-2xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-3 whyus-card-2-title"><?php echo esc_html( get_theme_mod( 'autoelite_whyus_2_title', 'Pengiriman Aman' ) ); ?></h3>
                    <p class="text-zinc-600 leading-relaxed whyus-card-2-desc"><?php echo esc_html( get_theme_mod( 'autoelite_whyus_2_desc', 'Mobil Anda diantar dengan aman hingga ke tangan Anda. Garansi 100% untuk kenyamanan Anda.' ) ); ?></p>
                </div>
                <div class="text-center p-8 rounded-2xl bg-[#faf8f5] border border-[#e7e1d7] hover:shadow-lg hover:-translate-y-1 transition duration-200">
                    <div class="feature-icon mx-auto mb-6">
                        <i class="<?php echo esc_attr( get_theme_mod( 'autoelite_whyus_3_icon', 'fas fa-concierge-bell' ) ); ?> text-2xl" aria-hidden="true"></i>
                    </div>
                    <h3 class="text-xl font-bold text-zinc-900 mb-3 whyus-card-3-title"><?php echo esc_html( get_theme_mod( 'autoelite_whyus_3_title', 'Layanan VIP 24/7' ) ); ?></h3>
                    <p class="text-zinc-600 leading-relaxed whyus-card-3-desc"><?php echo esc_html( get_theme_mod( 'autoelite_whyus_3_desc', 'Tim kami selalu siap melayani Anda kapan saja dengan dukungan penuh, kapan saja Anda butuhkan.' ) ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 ae-dark-section bg-[#0d0f14] text-white border-y border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" data-stagger="85">
                <div class="stats-card stats-card-1 p-6 rounded-2xl text-center">
                    <div class="stat-number tabular-nums text-3xl sm:text-4xl font-bold text-gold mb-2" data-countup="true"><?php echo esc_html( get_theme_mod( 'autoelite_stat1_num', '12,000+' ) ); ?></div>
                    <p class="stat-label text-sm sm:text-base text-zinc-300 font-medium"><?php echo esc_html( get_theme_mod( 'autoelite_stat1_lbl', 'Pelanggan Puas' ) ); ?></p>
                </div>
                <div class="stats-card stats-card-2 p-6 rounded-2xl text-center">
                    <div class="stat-number tabular-nums text-3xl sm:text-4xl font-bold text-gold mb-2" data-countup="true"><?php echo esc_html( get_theme_mod( 'autoelite_stat2_num', '700+' ) ); ?></div>
                    <p class="stat-label text-sm sm:text-base text-zinc-300 font-medium"><?php echo esc_html( get_theme_mod( 'autoelite_stat2_lbl', 'Mobil Premium' ) ); ?></p>
                </div>
                <div class="stats-card stats-card-3 p-6 rounded-2xl text-center">
                    <div class="stat-number tabular-nums text-3xl sm:text-4xl font-bold text-gold mb-2" data-countup="true"><?php echo esc_html( get_theme_mod( 'autoelite_stat3_num', '15' ) ); ?></div>
                    <p class="stat-label text-sm sm:text-base text-zinc-300 font-medium"><?php echo esc_html( get_theme_mod( 'autoelite_stat3_lbl', 'Tahun Keunggulan' ) ); ?></p>
                </div>
                <div class="stats-card stats-card-4 p-6 rounded-2xl text-center">
                    <div class="stat-number tabular-nums text-3xl sm:text-4xl font-bold text-gold mb-2" data-countup="true"><?php echo esc_html( get_theme_mod( 'autoelite_stat4_num', '60+' ) ); ?></div>
                    <p class="stat-label text-sm sm:text-base text-zinc-300 font-medium"><?php echo esc_html( get_theme_mod( 'autoelite_stat4_lbl', 'Merek Eksklusif' ) ); ?></p>
                </div>
            </div>
        </div>
    </section>

    <?php get_template_part( 'template-parts/section-promo' ); ?>

    <section class="py-20 ae-light-section" id="mobil">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php
            $catalog_title = get_theme_mod( 'autoelite_catalog_title', 'Koleksi Mobil Premium' );
            if ( stripos( $catalog_title, 'Premium' ) !== false ) {
                $catalog_title_html = preg_replace( '/(Premium)/i', '<span class="text-gold">$1</span>', esc_html( $catalog_title ) );
            } else {
                $catalog_title_html = esc_html( $catalog_title );
            }
            ?>
            <div class="text-center max-w-3xl mx-auto mb-12" data-reveal="up">
                <h2 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold text-zinc-900 mb-4 catalog-section-title"><?php echo wp_kses_post( $catalog_title_html ); ?></h2>
                <p class="text-lg text-zinc-600 catalog-section-desc"><?php echo esc_html( get_theme_mod( 'autoelite_catalog_desc', 'Jelajahi koleksi mobil mewah kami dengan kualitas terbaik dan harga kompetitif' ) ); ?></p>
            </div>

            <?php
            $catalog_categories = get_terms( array(
                'taxonomy'   => 'kategori_mobil',
                'hide_empty' => false,
            ) );
            ?>
            <div class="mb-8 space-y-4">
                <?php if ( ! empty( $catalog_categories ) && ! is_wp_error( $catalog_categories ) ) : ?>
                    <div class="flex flex-wrap items-center justify-center gap-2" id="category-pills" role="group" aria-label="Filter cepat kategori mobil">
                        <button type="button" class="ae-cat-pill is-active min-h-[44px] px-4 py-2 rounded-full text-xs sm:text-sm font-semibold cursor-pointer" data-category="">Semua Kategori</button>
                        <?php foreach ( $catalog_categories as $cat_term ) : ?>
                            <button type="button" class="ae-cat-pill min-h-[44px] px-4 py-2 rounded-full text-xs sm:text-sm font-semibold cursor-pointer" data-category="<?php echo esc_attr( $cat_term->slug ); ?>">
                                <?php echo esc_html( $cat_term->name ); ?>
                            </button>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <div class="flex flex-col lg:flex-row justify-center items-center gap-3 bg-white p-4 rounded-2xl border border-[#e7e1d7] shadow-sm">
                    <input aria-label="Cari nama atau model mobil" class="w-full lg:w-64 min-h-[44px] px-4 py-3 bg-[#faf8f5] border border-[#e2dcd0] rounded-xl text-zinc-800 placeholder-zinc-500 text-sm" id="search-input" placeholder="<?php echo esc_attr( get_theme_mod( 'autoelite_catalog_search_placeholder', 'Cari mobil (misal: BMW)' ) ); ?>" type="search"/>
                    <select aria-label="Filter berdasarkan merek mobil" class="w-full lg:w-44 min-h-[44px] px-4 py-3 bg-[#faf8f5] border border-[#e2dcd0] rounded-xl text-zinc-800 text-sm" id="brand-filter">
                        <option value="">Semua Merek</option>
                        <option value="toyota">Toyota</option>
                        <option value="honda">Honda</option>
                        <option value="mitsubishi">Mitsubishi</option>
                        <option value="suzuki">Suzuki</option>
                        <option value="bmw">BMW</option>
                        <option value="mercedes">Mercedes-Benz</option>
                    </select>
                    <select aria-label="Filter berdasarkan rentang harga" class="w-full lg:w-48 min-h-[44px] px-4 py-3 bg-[#faf8f5] border border-[#e2dcd0] rounded-xl text-zinc-800 text-sm" id="price-filter">
                        <option value="">Semua Harga</option>
                        <option value="under-400">Di bawah Rp 400 Juta</option>
                        <option value="400-800">Rp 400 - 800 Juta</option>
                        <option value="over-800">Di atas Rp 800 Juta</option>
                    </select>
                    <select aria-label="Urutkan daftar mobil" class="w-full lg:w-48 min-h-[44px] px-4 py-3 bg-[#faf8f5] border border-[#e2dcd0] rounded-xl text-zinc-800 text-sm" id="sort-filter">
                        <option value="default">Urutkan: Terbaru</option>
                        <option value="price-asc">Harga: Terendah</option>
                        <option value="price-desc">Harga: Tertinggi</option>
                        <option value="rating-desc">Rating: Tertinggi</option>
                    </select>
                    <button class="btn-primary-custom w-full lg:w-auto min-h-[44px] px-6 py-3 rounded-xl font-semibold shadow-sm flex items-center justify-center gap-2 text-sm cursor-pointer" onclick="filterCars()" type="button">
                        <i class="fas fa-filter text-xs" aria-hidden="true"></i><?php echo esc_html( get_theme_mod( 'autoelite_catalog_filter_btn_text', 'Filter' ) ); ?>
                    </button>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1 text-xs text-zinc-600 px-1">
                    <span id="car-results-count" class="tabular-nums font-medium">Menampilkan koleksi pilihan showroom</span>
                    <span>Tip: klik <strong>Bandingkan</strong> pada kartu untuk membandingkan hingga 3 unit</span>
                </div>
            </div>

            <div class="flex flex-wrap justify-center gap-8" id="car-grid" data-stagger="85" data-api-live="true" data-per-page="6">
                <?php
                $cars_query = new WP_Query( array(
                    'post_type'      => 'mobil',
                    'posts_per_page' => 6,
                    'post_status'    => 'publish',
                    'orderby'        => 'date',
                    'order'          => 'DESC',
                ) );

                if ( $cars_query->have_posts() ) :
                    while ( $cars_query->have_posts() ) : $cars_query->the_post();
                        get_template_part( 'template-parts/card-mobil' );
                    endwhile;
                    wp_reset_postdata();
                else :
                ?>
                    <div class="w-full py-12 text-center">
                        <p class="text-lg text-zinc-500">Belum ada unit mobil yang tersedia di katalog.</p>
                    </div>
                <?php endif; ?>
            </div>

            <div id="car-empty-state" class="hidden py-12 px-6 text-center bg-white rounded-2xl border border-[#e7e1d7] max-w-lg mx-auto mt-6">
                <i class="fas fa-car text-3xl text-gold mb-3" aria-hidden="true"></i>
                <h3 class="heading-font text-xl font-bold text-zinc-900 mb-2">Tidak ada unit yang sesuai filter</h3>
                <p class="text-sm text-zinc-600 mb-5">Coba ubah kata kunci pencarian, merek, atau rentang harga Anda.</p>
                <button type="button" onclick="resetCarFilters()" class="btn-secondary-custom px-6 py-2.5 rounded-xl text-sm font-semibold cursor-pointer">
                    Reset Filter
                </button>
            </div>

            <?php
            $count_posts = wp_count_posts( 'mobil' );
            $total_published_cars = isset( $count_posts->publish ) ? intval( $count_posts->publish ) : 0;
            $archive_cars_url = get_post_type_archive_link( 'mobil' );
            if ( empty( $archive_cars_url ) ) {
                $archive_cars_url = home_url( '/mobil/' );
            }
            ?>
            <div class="text-center mt-12 flex flex-wrap items-center justify-center gap-4" data-reveal="up">
                <?php if ( $total_published_cars > 6 ) : ?>
                    <button type="button" id="ae-load-more-cars" class="btn-secondary-custom min-h-[48px] px-7 py-3.5 rounded-2xl font-semibold text-sm sm:text-base inline-flex items-center gap-2 cursor-pointer">
                        <i class="fas fa-car" aria-hidden="true"></i>
                        <span>Muat Unit Lainnya (Live)</span>
                    </button>
                <?php endif; ?>
                <a class="group inline-flex items-center gap-3 min-h-[48px] px-8 py-4 bg-[#151923] hover:bg-[#0d0f14] text-white border border-white/15 hover:border-gold font-semibold text-base rounded-2xl shadow-lg transition-transform duration-200 hover:-translate-y-0.5" href="<?php echo esc_url( $archive_cars_url ); ?>">
                    <span>Lihat Semua Koleksi Mobil (<span id="ae-live-total-cars" class="tabular-nums"><?php echo esc_html( $total_published_cars ); ?></span> Unit)</span>
                    <i class="fas fa-arrow-right text-gold transition-transform group-hover:translate-x-1" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </section>

    <?php get_template_part( 'template-parts/section-credit-simulator' ); ?>

    <section class="py-20 ae-dark-section bg-[#0d0f14] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php
            $brands_title = get_theme_mod( 'autoelite_brands_title', 'Merek Eksklusif' );
            if ( stripos( $brands_title, 'Eksklusif' ) !== false ) {
                $brands_title_html = preg_replace( '/(Eksklusif)/i', '<span class="text-gold">$1</span>', esc_html( $brands_title ) );
            } else {
                $brands_title_html = esc_html( $brands_title );
            }
            ?>
            <div class="text-center max-w-3xl mx-auto mb-14" data-reveal="up">
                <h2 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold mb-4 brands-section-title"><?php echo wp_kses_post( $brands_title_html ); ?></h2>
                <p class="text-lg text-zinc-300 brands-section-desc"><?php echo esc_html( get_theme_mod( 'autoelite_brands_desc', 'Kami bermitra dengan merek-merek ternama untuk menghadirkan koleksi mobil mewah terbaik' ) ); ?></p>
            </div>
            <?php
            $brand_defaults = array(
                1 => array( 'name' => 'Mercedes-Benz', 'file' => 'mercedes-benz.svg' ),
                2 => array( 'name' => 'Toyota',        'file' => 'toyota.svg' ),
                3 => array( 'name' => 'Honda',         'file' => 'honda.svg' ),
                4 => array( 'name' => 'Mitsubishi',    'file' => 'mitsubishi.svg' ),
                5 => array( 'name' => 'Suzuki',        'file' => 'suzuki.svg' ),
                6 => array( 'name' => 'BMW',           'file' => 'bmw.svg' ),
            );
            ?>
            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-6 items-center" data-stagger="70">
                <?php for ( $b = 1; $b <= 6; $b++ ) :
                    $custom_logo = get_theme_mod( "autoelite_brand_logo_{$b}", '' );
                    $logo_src    = ! empty( $custom_logo ) ? $custom_logo : get_template_directory_uri() . '/images/brands/' . $brand_defaults[$b]['file'];
                ?>
                <div class="brand-logo-item-<?php echo $b; ?> ae-dark-card flex items-center justify-center p-6 rounded-2xl hover:border-gold transition duration-200">
                    <img alt="Logo <?php echo esc_attr( $brand_defaults[$b]['name'] ); ?>" class="brand-image h-12 w-auto object-contain" width="120" height="48" loading="lazy" decoding="async" src="<?php echo esc_url( $logo_src ); ?>"/>
                </div>
                <?php endfor; ?>
            </div>
        </div>
    </section>

    <?php get_template_part( 'template-parts/section-process' ); ?>

    <?php get_template_part( 'template-parts/section-testimonials' ); ?>

    <section class="py-20 bg-white" id="tentang">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php
            $about_title = get_theme_mod( 'autoelite_about_title', 'Tentang AutoElite' );
            if ( stripos( $about_title, 'AutoElite' ) !== false ) {
                $about_title_html = preg_replace( '/(AutoElite)/i', '<span class="text-gold">$1</span>', esc_html( $about_title ) );
            } else {
                $about_title_html = esc_html( $about_title );
            }
            ?>
            <div class="text-center max-w-3xl mx-auto mb-14" data-reveal="up">
                <h2 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold text-zinc-900 mb-4 about-section-title"><?php echo wp_kses_post( $about_title_html ); ?></h2>
                <p class="text-lg text-zinc-600 about-section-subtitle"><?php echo esc_html( get_theme_mod( 'autoelite_about_subtitle', 'Pusat mobil mewah dengan layanan eksklusif sejak 2010' ) ); ?></p>
            </div>
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center" data-stagger="110">
                <div>
                    <h3 class="text-2xl sm:text-3xl font-bold mb-4 heading-font text-zinc-900 about-story-title"><?php echo esc_html( get_theme_mod( 'autoelite_about_story_title', 'Kisah Kami' ) ); ?></h3>
                    <p class="text-zinc-600 leading-relaxed mb-6 about-story-text"><?php echo esc_html( get_theme_mod( 'autoelite_about_story_desc', 'Sejak 2010, AutoElite menjadi pelopor otomotif premium di Indonesia. Dengan visi menghadirkan pengalaman pembelian mobil mewah yang transparan dan elegan, kami kini dipercaya oleh lebih dari 12.000 klien eksklusif. Kami berkomitmen menghadirkan koleksi terbaik dengan inspeksi ketat dan layanan purna jual unggulan.' ) ); ?></p>
                    
                    <div class="p-6 bg-[#faf8f5] rounded-2xl border border-[#e7e1d7] space-y-4">
                        <div>
                            <h4 class="text-lg font-bold text-zinc-900 heading-font mb-1"><?php echo esc_html( get_theme_mod( 'autoelite_about_vision_title', 'Visi' ) ); ?></h4>
                            <p class="text-zinc-600 text-sm leading-relaxed about-vision-text"><?php echo esc_html( get_theme_mod( 'autoelite_about_vision_desc', 'Menjadi dealer mobil mewah terkemuka di Asia dengan layanan unggul, integritas tinggi, dan koleksi inovatif.' ) ); ?></p>
                        </div>
                        <div class="pt-3 border-t border-[#e7e1d7]">
                            <h4 class="text-lg font-bold text-zinc-900 heading-font mb-1"><?php echo esc_html( get_theme_mod( 'autoelite_about_mission_title', 'Misi' ) ); ?></h4>
                            <p class="text-zinc-600 text-sm leading-relaxed about-mission-text"><?php echo esc_html( get_theme_mod( 'autoelite_about_mission_desc', 'Memberikan pengalaman pembelian elegan, membangun kepercayaan jangka panjang, serta memastikan setiap transaksi berjalan mulus dan memuaskan.' ) ); ?></p>
                        </div>
                    </div>
                </div>
                <div class="about-image-container">
                    <?php
                    $default_about_local = get_template_directory_uri() . '/images/about-showroom.webp';
                    $about_img_raw       = get_theme_mod( 'autoelite_about_image', '' );
                    $about_img           = ! empty( $about_img_raw )
                        ? ( function_exists( 'autoelite_optimize_image_url' ) ? autoelite_optimize_image_url( $about_img_raw, 720, 70 ) : $about_img_raw )
                        : $default_about_local;
                    ?>
                    <img alt="Showroom AutoElite di Jakarta" class="w-full h-80 sm:h-96 object-cover rounded-2xl shadow-lg border border-[#e7e1d7]" width="720" height="480" loading="lazy" decoding="async" src="<?php echo esc_url( $about_img ); ?>"/>
                    <p class="text-center mt-3 text-sm text-zinc-600 font-medium">Showroom eksklusif kami di Jakarta</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 ae-dark-section bg-[#0d0f14] text-white" id="lokasi">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <?php
            $location_title = get_theme_mod( 'autoelite_location_title', 'Kunjungi Showroom Kami' );
            if ( stripos( $location_title, 'Showroom' ) !== false ) {
                $location_title_html = preg_replace( '/(Showroom)/i', '<span class="text-gold">$1</span>', esc_html( $location_title ) );
            } else {
                $location_title_html = esc_html( $location_title );
            }
            ?>
            <div class="text-center max-w-3xl mx-auto mb-14" data-reveal="up">
                <h2 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold mb-4 location-section-title"><?php echo wp_kses_post( $location_title_html ); ?></h2>
                <p class="text-lg text-zinc-300 location-section-desc"><?php echo esc_html( get_theme_mod( 'autoelite_location_desc', 'Temukan lokasi showroom eksklusif kami di jantung kota Jakarta' ) ); ?></p>
            </div>
            <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow-xl overflow-hidden text-zinc-900 border border-[#e7e1d7]" data-reveal="up">
                <div class="p-6 sm:p-8">
                    <?php
                    $embed_code = get_theme_mod( 'autoelite_map_embed_code', '' );
                    if ( empty( $embed_code ) ) {
                        $embed_code = get_theme_mod( 'autoelite_location_map_embed', '' );
                    }
                    if ( empty( $embed_code ) ) {
                        $embed_code = get_theme_mod( 'autoelite_maps_url', '' );
                    }

                    $loc_query = get_theme_mod( 'autoelite_custom_address', '' );
                    if ( empty( $loc_query ) ) {
                        $loc_query = get_theme_mod( 'autoelite_location_address', '' );
                    }
                    if ( empty( $loc_query ) ) {
                        $loc_query = get_theme_mod( 'autoelite_location_box_title', '' );
                    }
                    if ( empty( $loc_query ) ) {
                        $loc_query = 'Jakarta, Indonesia';
                    }

                    if ( ! empty( $embed_code ) ) {
                        if ( preg_match( '/src=["\']([^"\']+)["\']/', $embed_code, $matches ) ) {
                            $map_src = $matches[1];
                        } else {
                            $map_src = $embed_code;
                        }
                    } else {
                        $clean_query = urlencode( str_replace( '"', '', $loc_query ) );
                        $map_src     = 'https://maps.google.com/maps?q=' . $clean_query . '&t=&z=16&ie=UTF8&iwloc=B&output=embed';
                    }

                    $display_title = get_theme_mod( 'autoelite_location_box_title', 'Lokasi Utama Showroom' );
                    $display_addr  = ! empty( $loc_query ) ? $loc_query : $display_title;
                    ?>
                    <h3 class="text-xl sm:text-2xl font-bold mb-2 location-box-title autoelite-loc-box-title text-zinc-900"><?php echo esc_html( $display_title ); ?></h3>
                    <p class="text-zinc-600 flex items-center gap-2"><i class="fas fa-map-marker-alt text-gold" aria-hidden="true"></i><span class="location-address-text autoelite-loc-box-address"><?php echo esc_html( $display_addr ); ?></span></p>
                </div>

                <?php
                $maps_external_url = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode( $display_addr );
                ?>
                <div class="location-maps-iframe-container relative w-full h-[400px] overflow-hidden bg-[#151923]" data-map-src="<?php echo esc_url( $map_src ); ?>" data-map-title="Peta Lokasi Showroom <?php echo esc_attr( $display_title ); ?>">
                    <div id="ae-map-facade" class="w-full h-full flex flex-col items-center justify-center text-center p-8 text-white relative" style="background: radial-gradient(circle at 30% 20%, rgba(200, 150, 46, 0.22), transparent 55%), linear-gradient(135deg, #0d0f14 0%, #171c28 100%);">
                        <div class="w-16 h-16 rounded-2xl bg-white/5 border border-white/15 flex items-center justify-center text-gold text-2xl mb-4 shadow-lg">
                            <i class="fas fa-map-marked-alt" aria-hidden="true"></i>
                        </div>
                        <p class="heading-font text-xl sm:text-2xl font-bold text-white mb-2"><?php echo esc_html( $display_title ); ?></p>
                        <p class="text-sm text-zinc-300 max-w-md mb-6"><?php echo esc_html( $display_addr ); ?></p>
                        <div class="flex flex-wrap items-center justify-center gap-3">
                            <button type="button" id="ae-load-map-btn" class="btn-primary-custom min-h-[44px] px-6 py-3 rounded-xl font-semibold text-sm inline-flex items-center gap-2 cursor-pointer shadow-lg">
                                <i class="fas fa-location-dot" aria-hidden="true"></i> Muat Peta Interaktif
                            </button>
                            <a href="<?php echo esc_url( $maps_external_url ); ?>" target="_blank" rel="noopener noreferrer" class="btn-secondary-custom min-h-[44px] px-6 py-3 rounded-xl font-semibold text-sm inline-flex items-center gap-2">
                                <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i> Buka di Google Maps
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <?php get_template_part( 'template-parts/section-faq' ); ?>

    <?php get_template_part( 'template-parts/section-cta' ); ?>

</main>
<?php
get_footer();
