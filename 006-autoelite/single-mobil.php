<?php
/**
 * The template for displaying all single mobil posts
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();

while ( have_posts() ) :
    the_post();

    $car_id       = get_the_ID();
    $car_title    = get_the_title();
    $car_slug     = get_post_field( 'post_name', $car_id );

    $car_img = get_the_post_thumbnail_url( $car_id, 'full' );
    if ( empty( $car_img ) ) {
        $car_img = get_post_meta( $car_id, '_autoelite_image_url', true );
    }
    if ( empty( $car_img ) ) {
        $car_img = get_post_meta( $car_id, '_autoelite_car_img', true );
    }
    if ( empty( $car_img ) ) {
        $car_img = 'https://images.unsplash.com/photo-1619767886645-0ae16581bf6b?auto=format&fit=crop&w=1200&q=80';
    }

    $car_price    = get_post_meta( $car_id, '_autoelite_harga', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_price', true ) ?: get_post_meta( $car_id, 'harga', true ) );
    $car_brand    = get_post_meta( $car_id, '_autoelite_brand', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_brand', true ) ?: get_post_meta( $car_id, 'brand', true ) );
    $car_fuel     = get_post_meta( $car_id, '_autoelite_bahan_bakar', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_fuel', true ) ?: get_post_meta( $car_id, 'bahan_bakar', true ) );
    $car_trans    = get_post_meta( $car_id, '_autoelite_transmisi', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_transmission', true ) ?: get_post_meta( $car_id, 'transmisi', true ) );
    $car_mileage  = get_post_meta( $car_id, '_autoelite_kilometer', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_mileage', true ) ?: get_post_meta( $car_id, 'jarak_tempuh', true ) );
    $car_eff      = get_post_meta( $car_id, '_autoelite_konsumsi_bbm', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_eff', true ) ?: get_post_meta( $car_id, 'konsumsi_bbm', true ) );
    $car_tahun    = get_post_meta( $car_id, '_autoelite_tahun', true ) ?: ( get_post_meta( $car_id, '_autoelite_year', true ) ?: '2023' );
    $car_badge    = get_post_meta( $car_id, '_autoelite_badge', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_badge', true ) ?: get_post_meta( $car_id, 'badge', true ) );
    $car_rating   = get_post_meta( $car_id, '_autoelite_rating', true ) ?: '5';

    $terms = get_the_terms( $car_id, 'kategori_mobil' );
    $category_name = '';
    $category_link = '';
    if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
        $first_term    = reset( $terms );
        $category_name = $first_term->name;
        $category_link = get_term_link( $first_term );
    }

    $badge_class = 'bg-[#0d0f14]/85 text-white border border-white/15';
    if ( 'Terlaris' === $car_badge ) {
        $badge_class = 'bg-[#b91c1c] text-white';
    } elseif ( 'Hemat' === $car_badge ) {
        $badge_class = 'bg-[#047857] text-white';
    } elseif ( 'Premium' === $car_badge ) {
        $badge_class = 'bg-[#1d4ed8] text-white';
    } elseif ( 'Eksklusif' === $car_badge ) {
        $badge_class = 'bg-[#6d28d9] text-white';
    } elseif ( 'Promo' === $car_badge ) {
        $badge_class = 'bg-[#0d0f14] text-[#e6bc5a] border border-[#c8962e]/60';
    }

    $target_whatsapp = function_exists( 'autoelite_get_wa_number' ) ? autoelite_get_wa_number() : '6281391123841';
    $wa_message      = sprintf(
        'Halo AutoElite, saya tertarik dan ingin konsultasi lebih lanjut mengenai unit %s (%s). Boleh minta info detail promo / simulasi kreditnya?',
        $car_title,
        $car_price ?: 'Harga Spesial'
    );
    $wa_url = 'https://api.whatsapp.com/send?phone=' . $target_whatsapp . '&text=' . rawurlencode( $wa_message );

    $price_num = 500;
    if ( ! empty( $car_price ) ) {
        if ( stripos( $car_price, 'Miliar' ) !== false ) {
            preg_match( '/([\d,\.]+)/', $car_price, $m );
            $val = isset( $m[1] ) ? (float) str_replace( ',', '.', $m[1] ) : 1;
            $price_num = (int) round( $val * 1000 );
        } else {
            preg_match( '/\d+/', $car_price, $m );
            $price_num = isset( $m[0] ) ? (int) $m[0] : 500;
        }
    }
    $sim_url = add_query_arg(
        array(
            'sim_car'   => $car_title,
            'sim_price' => $price_num,
        ),
        home_url( '/' )
    ) . '#simulasi-kredit';
?>

<main id="main-content" class="site-main ae-light-section min-h-screen">

    <!-- Hero & Breadcrumb Navigation -->
    <section class="relative ae-dark-section bg-[#0d0f14] text-white py-12 sm:py-16 border-b border-white/10 overflow-hidden">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-2 text-xs sm:text-sm text-zinc-400 mb-4">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="hover:text-gold transition-colors">Beranda</a>
                <span aria-hidden="true">/</span>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'mobil' ) ?: home_url( '/#mobil' ) ); ?>" class="hover:text-gold transition-colors">Katalog Mobil</a>
                <?php if ( ! empty( $category_name ) && ! is_wp_error( $category_link ) ) : ?>
                    <span aria-hidden="true">/</span>
                    <a href="<?php echo esc_url( $category_link ); ?>" class="hover:text-gold transition-colors"><?php echo esc_html( $category_name ); ?></a>
                <?php endif; ?>
                <span aria-hidden="true">/</span>
                <span class="text-gold font-medium truncate max-w-[220px] sm:max-w-none"><?php echo esc_html( $car_title ); ?></span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-5">
                <div>
                    <?php if ( ! empty( $car_brand ) ) : ?>
                        <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white/5 text-gold border border-white/15 text-xs font-bold uppercase tracking-wider mb-3">
                            <i class="fas fa-crown" aria-hidden="true"></i> <?php echo esc_html( strtoupper( $car_brand ) ); ?> OFFICIAL
                        </span>
                    <?php endif; ?>
                    <h1 class="heading-font text-2xl sm:text-4xl lg:text-5xl font-bold tracking-tight text-white">
                        <?php echo esc_html( $car_title ); ?>
                    </h1>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <button type="button" onclick="openTestDriveModal('<?php echo esc_js( $car_title ); ?>')" class="btn-primary-custom px-6 py-3.5 rounded-xl font-semibold shadow-md flex items-center gap-2 text-sm cursor-pointer">
                        <i class="fas fa-calendar-check" aria-hidden="true"></i> Booking Test Drive
                    </button>
                    <a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="ae-wa-cta-btn px-6 py-3.5 rounded-xl font-bold flex items-center gap-2.5 text-sm cursor-pointer shadow-lg">
                        <i class="fab fa-whatsapp text-xl" aria-hidden="true"></i> Chat WhatsApp VIP
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Detail Section (2 Columns) -->
    <section class="py-12 sm:py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

                <!-- Left Column: Gallery & Highlights (7 Cols) -->
                <div class="lg:col-span-7 space-y-6">
                    <div class="relative bg-white p-3 sm:p-4 rounded-3xl shadow-sm border border-[#e7e1d7] overflow-hidden">
                        <div class="relative h-72 sm:h-96 md:h-[450px] rounded-2xl overflow-hidden bg-zinc-100">
                            <?php $car_img_opt = function_exists( 'autoelite_optimize_image_url' ) ? autoelite_optimize_image_url( $car_img, 1000, 76 ) : $car_img; ?>
                            <img id="single-car-main-img" src="<?php echo esc_url( $car_img_opt ); ?>" alt="<?php echo esc_attr( $car_title ); ?>" width="1000" height="600" fetchpriority="high" decoding="sync" class="w-full h-full object-cover transition-opacity duration-300">
                            
                            <?php if ( ! empty( $car_badge ) ) : ?>
                                <span class="absolute top-4 right-4 <?php echo esc_attr( $badge_class ); ?> px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider shadow-md">
                                    <?php echo esc_html( $car_badge ); ?>
                                </span>
                            <?php endif; ?>
                        </div>

                        <!-- Thumbnails Row -->
                        <div class="flex items-center gap-3 mt-4 overflow-x-auto pb-1" id="single-car-thumbnails">
                            <button type="button" onclick="changeSingleCarImg('<?php echo esc_js( $car_img_opt ); ?>', this)" class="single-thumb active flex-shrink-0 w-20 h-16 rounded-xl overflow-hidden border-2 border-gold shadow-sm transition cursor-pointer" aria-label="Foto utama <?php echo esc_attr( $car_title ); ?>">
                                <img src="<?php echo esc_url( $car_img_opt ); ?>" alt="Foto 1 <?php echo esc_attr( $car_title ); ?>" width="80" height="64" decoding="async" class="w-full h-full object-cover">
                            </button>
                        </div>
                    </div>

                    <!-- Trust / Guarantee Badges -->
                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 p-6 bg-white rounded-3xl shadow-sm border border-[#e7e1d7]" data-stagger="75">
                        <div class="text-center p-2">
                            <div class="w-10 h-10 mx-auto mb-2 rounded-xl bg-[#faf8f5] border border-[#e7e1d7] text-gold flex items-center justify-center text-lg">
                                <i class="fas fa-certificate" aria-hidden="true"></i>
                            </div>
                            <h4 class="text-xs font-bold text-zinc-900">Lolos Inspeksi</h4>
                            <p class="text-[11px] text-zinc-500 mt-0.5">150+ Titik Pengecekan</p>
                        </div>
                        <div class="text-center p-2">
                            <div class="w-10 h-10 mx-auto mb-2 rounded-xl bg-[#faf8f5] border border-[#e7e1d7] text-gold flex items-center justify-center text-lg">
                                <i class="fas fa-shield-alt" aria-hidden="true"></i>
                            </div>
                            <h4 class="text-xs font-bold text-zinc-900">Garansi Mesin</h4>
                            <p class="text-[11px] text-zinc-500 mt-0.5">Resmi 1 Tahun</p>
                        </div>
                        <div class="text-center p-2">
                            <div class="w-10 h-10 mx-auto mb-2 rounded-xl bg-[#faf8f5] border border-[#e7e1d7] text-gold flex items-center justify-center text-lg">
                                <i class="fas fa-file-contract" aria-hidden="true"></i>
                            </div>
                            <h4 class="text-xs font-bold text-zinc-900">Dokumen Lengkap</h4>
                            <p class="text-[11px] text-zinc-500 mt-0.5">BPKB &amp; STNK Asli</p>
                        </div>
                        <div class="text-center p-2">
                            <div class="w-10 h-10 mx-auto mb-2 rounded-xl bg-[#faf8f5] border border-[#e7e1d7] text-gold flex items-center justify-center text-lg">
                                <i class="fas fa-truck" aria-hidden="true"></i>
                            </div>
                            <h4 class="text-xs font-bold text-zinc-900">Kirim Seluruh RI</h4>
                            <p class="text-[11px] text-zinc-500 mt-0.5">Towing Aman VIP</p>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Specs, Price, CTA (5 Cols) -->
                <div class="lg:col-span-5 space-y-6">
                    
                    <!-- Card Pricing & Status -->
                    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-[#e7e1d7]">
                        <div class="flex items-center justify-between pb-4 mb-5 border-b border-[#efe9df]">
                            <div>
                                <span class="text-xs uppercase tracking-wider text-zinc-500 font-semibold block">Harga Penawaran Eksklusif</span>
                                <span class="tabular-nums text-3xl sm:text-4xl font-extrabold text-gold heading-font">
                                    <?php echo esc_html( $car_price ?: 'Hubungi Kami' ); ?>
                                </span>
                            </div>
                            <div class="text-right">
                                <div role="img" class="flex items-center gap-1 text-gold text-sm justify-end mb-1" aria-label="Rating <?php echo esc_attr( $car_rating ); ?> dari 5 bintang">
                                    <?php
                                    $stars_count = (float) $car_rating;
                                    for ( $s = 1; $s <= 5; $s++ ) {
                                        if ( $stars_count >= $s ) {
                                            echo '<i class="fas fa-star" aria-hidden="true"></i>';
                                        } elseif ( $stars_count >= ( $s - 0.5 ) ) {
                                            echo '<i class="fas fa-star-half-alt" aria-hidden="true"></i>';
                                        } else {
                                            echo '<i class="far fa-star text-zinc-300" aria-hidden="true"></i>';
                                        }
                                    }
                                    ?>
                                </div>
                                <span class="text-xs font-bold text-[#047857] bg-[#ecfdf5] border border-[#a7f3d0] px-2.5 py-1 rounded-md">Status: Tersedia</span>
                            </div>
                        </div>

                        <h2 class="text-sm font-bold uppercase tracking-wider text-zinc-900 mb-3 flex items-center gap-2">
                            <i class="fas fa-tachometer-alt text-gold" aria-hidden="true"></i> Spesifikasi Utama Unit
                        </h2>
                        <div class="grid grid-cols-2 gap-3 mb-6" data-stagger="65">
                            <div class="p-3 bg-[#faf8f5] rounded-2xl border border-[#e7e1d7]">
                                <span class="text-[11px] font-semibold text-zinc-500 uppercase block">Tahun</span>
                                <span class="tabular-nums text-sm font-bold text-zinc-900 flex items-center gap-1.5 mt-0.5">
                                    <i class="fas fa-calendar text-gold text-xs" aria-hidden="true"></i> <?php echo esc_html( $car_tahun ); ?>
                                </span>
                            </div>
                            <div class="p-3 bg-[#faf8f5] rounded-2xl border border-[#e7e1d7]">
                                <span class="text-[11px] font-semibold text-zinc-500 uppercase block">Transmisi</span>
                                <span class="text-sm font-bold text-zinc-900 flex items-center gap-1.5 mt-0.5">
                                    <i class="fas fa-cog text-gold text-xs" aria-hidden="true"></i> <?php echo esc_html( $car_trans ?: 'Automatic' ); ?>
                                </span>
                            </div>
                            <div class="p-3 bg-[#faf8f5] rounded-2xl border border-[#e7e1d7]">
                                <span class="text-[11px] font-semibold text-zinc-500 uppercase block">Bahan Bakar</span>
                                <span class="text-sm font-bold text-zinc-900 flex items-center gap-1.5 mt-0.5">
                                    <i class="fas fa-gas-pump text-gold text-xs" aria-hidden="true"></i> <?php echo esc_html( $car_fuel ?: 'Bensin' ); ?>
                                </span>
                            </div>
                            <div class="p-3 bg-[#faf8f5] rounded-2xl border border-[#e7e1d7]">
                                <span class="text-[11px] font-semibold text-zinc-500 uppercase block">Jarak Tempuh</span>
                                <span class="tabular-nums text-sm font-bold text-zinc-900 flex items-center gap-1.5 mt-0.5">
                                    <i class="fas fa-road text-gold text-xs" aria-hidden="true"></i> <?php echo esc_html( $car_mileage ?: 'Rendah' ); ?>
                                </span>
                            </div>
                            <?php if ( ! empty( $car_eff ) ) : ?>
                                <div class="p-3 bg-[#faf8f5] rounded-2xl border border-[#e7e1d7]">
                                    <span class="text-[11px] font-semibold text-zinc-500 uppercase block">Efisiensi BBM</span>
                                    <span class="tabular-nums text-sm font-bold text-zinc-900 flex items-center gap-1.5 mt-0.5">
                                        <i class="fas fa-leaf text-gold text-xs" aria-hidden="true"></i> <?php echo esc_html( $car_eff ); ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                            <?php if ( ! empty( $category_name ) ) : ?>
                                <div class="p-3 bg-[#faf8f5] rounded-2xl border border-[#e7e1d7]">
                                    <span class="text-[11px] font-semibold text-zinc-500 uppercase block">Kategori</span>
                                    <span class="text-sm font-bold text-zinc-900 flex items-center gap-1.5 mt-0.5">
                                        <i class="fas fa-tags text-gold text-xs" aria-hidden="true"></i> <?php echo esc_html( $category_name ); ?>
                                    </span>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="space-y-3 pt-2">
                            <a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="ae-wa-cta-btn w-full py-4 rounded-xl font-bold text-center flex items-center justify-center gap-2.5 text-base cursor-pointer shadow-lg">
                                <i class="fab fa-whatsapp text-2xl" aria-hidden="true"></i> Konsultasi Langsung via WhatsApp
                            </a>

                            <button type="button" onclick="openTestDriveModal('<?php echo esc_js( $car_title ); ?>')" class="btn-primary-custom w-full py-4 rounded-xl font-bold shadow-sm flex items-center justify-center gap-2.5 text-base cursor-pointer">
                                <i class="fas fa-calendar-check text-lg" aria-hidden="true"></i> Booking Test Drive Sekarang
                            </button>

                            <a href="<?php echo esc_url( $sim_url ); ?>" class="btn-secondary-custom w-full py-3.5 rounded-xl font-semibold text-center flex items-center justify-center gap-2 text-sm cursor-pointer">
                                <i class="fas fa-calculator" aria-hidden="true"></i> Hitung Simulasi Kredit Unit Ini
                            </a>
                        </div>
                    </div>

                    <!-- Interactive 3-Tab Detail Panel (Deskripsi, Inspeksi 150+ Titik, Simulasi Cicilan Cepat) -->
                    <div class="bg-white p-6 sm:p-8 rounded-3xl shadow-sm border border-[#e7e1d7]" data-reveal="up" id="ae-single-detail-tabs">
                        <div class="flex flex-wrap gap-2 mb-5 pb-4 border-b border-[#efe9df]" role="tablist" aria-label="Informasi detail unit mobil">
                            <button type="button" role="tab" aria-selected="true" aria-controls="ae-tab-desc" data-detail-tab="desc" class="ae-detail-tab-btn is-active min-h-[44px] px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-[#faf8f5] text-zinc-800 cursor-pointer">
                                Deskripsi Unit
                            </button>
                            <button type="button" role="tab" aria-selected="false" aria-controls="ae-tab-inspect" data-detail-tab="inspect" class="ae-detail-tab-btn min-h-[44px] px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-[#faf8f5] text-zinc-800 cursor-pointer">
                                Inspeksi 150+ Titik
                            </button>
                            <button type="button" role="tab" aria-selected="false" aria-controls="ae-tab-credit" data-detail-tab="credit" class="ae-detail-tab-btn min-h-[44px] px-4 py-2 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-[#faf8f5] text-zinc-800 cursor-pointer">
                                Hitung Cicilan Cepat
                            </button>
                        </div>

                        <div id="ae-tab-desc" role="tabpanel" class="ae-tab-panel">
                            <h3 class="text-lg font-bold mb-3 heading-font text-gold">Deskripsi &amp; Keunggulan Unit</h3>
                            <div class="prose prose-sm text-zinc-600 leading-relaxed max-w-none">
                                <?php
                                $content = get_the_content();
                                if ( ! empty( $content ) ) {
                                    the_content();
                                } else {
                                    echo '<p>' . esc_html( $car_title ) . ' hadir dengan kualitas terbaik, interior mewah, kenyamanan berkendara maksimal, dan performa mesin yang sangat prima. Hubungi tim sales kami untuk informasi paket kredit, test drive langsung ke rumah Anda, atau tukar tambah (trade-in).</p>';
                                }
                                ?>
                            </div>
                        </div>

                        <div id="ae-tab-inspect" role="tabpanel" class="ae-tab-panel hidden">
                            <h3 class="text-lg font-bold mb-3 heading-font text-gold">Sertifikasi Inspeksi 150+ Titik</h3>
                            <ul class="space-y-2.5 text-sm text-zinc-700">
                                <li class="flex items-start gap-2.5"><i class="fas fa-check text-[#15803d] mt-1" aria-hidden="true"></i><span><strong>Bebas Tabrakan &amp; Banjir:</strong> Struktur rangka, pilar, dan lantai kabin lulus pemeriksaan laser &amp; visual.</span></li>
                                <li class="flex items-start gap-2.5"><i class="fas fa-check text-[#15803d] mt-1" aria-hidden="true"></i><span><strong>Mesin &amp; Transmisi Prima:</strong> Uji kompresi, kelistrikan ECU, dan perpindahan transmisi normal tanpa kebocoran oli.</span></li>
                                <li class="flex items-start gap-2.5"><i class="fas fa-check text-[#15803d] mt-1" aria-hidden="true"></i><span><strong>Legalitas Terverifikasi:</strong> Nomor rangka, nomor mesin, BPKB, STNK, dan faktur resmi terjamin keasliannya.</span></li>
                                <li class="flex items-start gap-2.5"><i class="fas fa-check text-[#15803d] mt-1" aria-hidden="true"></i><span><strong>Garansi Resmi 1 Tahun:</strong> Perlindungan mesin &amp; transmisi serta layanan darurat 24 jam.</span></li>
                            </ul>
                        </div>

                        <div id="ae-tab-credit" role="tabpanel" class="ae-tab-panel hidden" data-unit-title="<?php echo esc_attr( $car_title ); ?>" data-unit-price-m="<?php echo esc_attr( $price_num ); ?>">
                            <h3 class="text-lg font-bold mb-3 heading-font text-gold">Estimasi Cicilan <?php echo esc_html( $car_title ); ?></h3>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-4">
                                <div>
                                    <label for="single-sim-dp" class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-1.5">Uang Muka (DP)</label>
                                    <select id="single-sim-dp" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-[#faf8f5] border border-[#dfd8cc] text-sm font-semibold text-zinc-900">
                                        <option value="20">DP 20%</option>
                                        <option value="25" selected>DP 25% (Rekomendasi)</option>
                                        <option value="30">DP 30%</option>
                                        <option value="40">DP 40%</option>
                                        <option value="50">DP 50%</option>
                                    </select>
                                </div>
                                <div>
                                    <label for="single-sim-tenor" class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-1.5">Tenor Cicilan</label>
                                    <select id="single-sim-tenor" class="w-full min-h-[44px] px-3.5 py-2.5 rounded-xl bg-[#faf8f5] border border-[#dfd8cc] text-sm font-semibold text-zinc-900">
                                        <option value="12" data-rate="4.2">12 Bulan (1 Tahun)</option>
                                        <option value="24" data-rate="4.8">24 Bulan (2 Tahun)</option>
                                        <option value="36" data-rate="5.2">36 Bulan (3 Tahun)</option>
                                        <option value="48" data-rate="5.6" selected>48 Bulan (4 Tahun)</option>
                                        <option value="60" data-rate="6.0">60 Bulan (5 Tahun)</option>
                                    </select>
                                </div>
                            </div>
                            <div class="p-4 rounded-2xl bg-[#0d0f14] text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <span class="text-[11px] uppercase tracking-wider text-zinc-400 block">Estimasi Angsuran / Bulan</span>
                                    <strong id="single-sim-monthly" class="heading-font tabular-nums text-2xl text-gold">Rp 12.431.250</strong>
                                    <span id="single-sim-dp-rp" class="block text-xs text-zinc-300 tabular-nums mt-0.5">DP: Rp 162.500.000</span>
                                </div>
                                <button type="button" id="single-sim-wa" class="ae-wa-cta-btn min-h-[44px] px-5 py-2.5 rounded-xl text-xs font-bold inline-flex items-center justify-center gap-2 cursor-pointer shrink-0">
                                    <i class="fab fa-whatsapp text-base" aria-hidden="true"></i> Ajukan via WA
                                </button>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Related Cars Section -->
    <?php
    $related_args = array(
        'post_type'      => 'mobil',
        'posts_per_page' => 3,
        'post__not_in'   => array( $car_id ),
        'post_status'    => 'publish',
        'orderby'        => 'rand',
    );

    if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
        $related_args['tax_query'] = array(
            array(
                'taxonomy' => 'kategori_mobil',
                'field'    => 'term_id',
                'terms'    => wp_list_pluck( $terms, 'term_id' ),
            ),
        );
    }

    $related_query = new WP_Query( $related_args );
    if ( $related_query->have_posts() ) :
    ?>
    <section class="py-16 bg-white border-t border-[#e7e1d7]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-10 gap-4">
                <div>
                    <span class="text-xs uppercase tracking-wider text-gold font-bold block mb-1">Rekomendasi Terbaik</span>
                    <h2 class="heading-font text-2xl sm:text-3xl font-bold text-zinc-900">Unit Mobil Pilihan Lainnya</h2>
                </div>
                <a href="<?php echo esc_url( get_post_type_archive_link( 'mobil' ) ?: home_url( '/#mobil' ) ); ?>" class="text-sm font-semibold text-gold hover:underline flex items-center gap-1">
                    Lihat Semua Koleksi &rarr;
                </a>
            </div>

            <div class="flex flex-wrap justify-center gap-8" data-stagger="85">
                <?php
                while ( $related_query->have_posts() ) :
                    $related_query->the_post();
                    get_template_part( 'template-parts/card-mobil' );
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

</main>

<script>
function changeSingleCarImg(src, btn) {
    var mainImg = document.getElementById('single-car-main-img');
    if (mainImg && src) {
        mainImg.src = src;
    }
    var thumbs = document.querySelectorAll('#single-car-thumbnails .single-thumb');
    thumbs.forEach(function(t) {
        t.classList.remove('active', 'border-gold');
        t.classList.add('border-transparent');
    });
    if (btn) {
        btn.classList.add('active', 'border-gold');
        btn.classList.remove('border-transparent');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    var slug = '<?php echo esc_js( strtolower( $car_slug ) ); ?>';
    var galleryItems = (typeof getCarGalleryBySlug === 'function')
        ? getCarGalleryBySlug(slug)
        : (typeof carGallery !== 'undefined' && carGallery[slug] ? carGallery[slug] : null);

    if (galleryItems && galleryItems.length > 1) {
        var thumbsContainer = document.getElementById('single-car-thumbnails');
        if (thumbsContainer) {
            thumbsContainer.textContent = '';
            galleryItems.forEach(function(item, idx) {
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'single-thumb flex-shrink-0 w-20 h-16 rounded-xl overflow-hidden border-2 shadow-sm transition cursor-pointer ' + (idx === 0 ? 'active border-gold' : 'border-transparent');
                btn.addEventListener('click', function() { changeSingleCarImg(item.src, btn); });

                var img = document.createElement('img');
                img.src = item.src;
                img.alt = item.alt || 'Foto Galeri';
                img.className = 'w-full h-full object-cover';
                btn.appendChild(img);

                thumbsContainer.appendChild(btn);
            });
        }
    }
});
</script>

<?php
endwhile;

get_footer();
