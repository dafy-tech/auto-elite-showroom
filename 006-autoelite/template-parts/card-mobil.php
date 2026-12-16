<?php
/**
 * Template part for displaying a car card with Wishlist, Compare, Credit Sim, Quick View & Single link
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$car_id        = get_the_ID();
$car_title     = get_the_title();
$car_slug      = get_post_field( 'post_name', $car_id );
$car_permalink = get_permalink( $car_id );

$car_img       = get_the_post_thumbnail_url( $car_id, 'large' );
if ( empty( $car_img ) ) {
    $car_img = get_post_meta( $car_id, '_autoelite_image_url', true );
}
if ( empty( $car_img ) ) {
    $car_img = get_post_meta( $car_id, '_autoelite_car_img', true );
}
if ( empty( $car_img ) ) {
    $car_img = 'https://images.unsplash.com/photo-1619767886645-0ae16581bf6b?auto=format&fit=crop&w=800&q=80';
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

$car_excerpt  = get_the_excerpt();
if ( empty( $car_excerpt ) ) {
    $raw_content = get_the_content();
    $car_excerpt = wp_strip_all_tags( $raw_content );
}
if ( empty( $car_excerpt ) ) {
    $car_excerpt = sprintf( __( '%s menawarkan kenyamanan mewah dengan performa tangguh dan fitur keselamatan terlengkap.', 'autoelite' ), $car_title );
}

$terms         = get_the_terms( $car_id, 'kategori_mobil' );
$term_classes  = '';
$primary_cat   = '';
$primary_slug  = '';
if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
    $term_slugs   = wp_list_pluck( $terms, 'slug' );
    $term_classes = implode( ' ', $term_slugs );
    $primary_cat  = $terms[0]->name;
    $primary_slug = $terms[0]->slug;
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
$car_img_display = function_exists( 'autoelite_optimize_image_url' ) ? autoelite_optimize_image_url( $car_img, 600, 74 ) : $car_img;
?>
<article
    class="car-item w-full sm:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.5rem)] max-w-sm flex flex-col justify-between <?php echo esc_attr( $term_classes ); ?>"
    data-id="<?php echo esc_attr( $car_id ); ?>"
    data-slug="<?php echo esc_attr( $car_slug ); ?>"
    data-title="<?php echo esc_attr( $car_title ); ?>"
    data-brand="<?php echo esc_attr( strtolower( (string) $car_brand ) ); ?>"
    data-category="<?php echo esc_attr( $primary_slug ); ?>"
    data-category-name="<?php echo esc_attr( $primary_cat ?: 'Premium' ); ?>"
    data-price="<?php echo esc_attr( $price_num ); ?>"
    data-price-label="<?php echo esc_attr( $car_price ?: 'Hubungi Kami' ); ?>"
    data-rating="<?php echo esc_attr( $car_rating ); ?>"
    data-tahun="<?php echo esc_attr( $car_tahun ); ?>"
    data-trans="<?php echo esc_attr( $car_trans ?: 'Automatic' ); ?>"
    data-fuel="<?php echo esc_attr( $car_fuel ?: 'Bensin' ); ?>"
    data-mileage="<?php echo esc_attr( $car_mileage ?: 'Rendah' ); ?>"
    data-eff="<?php echo esc_attr( $car_eff ?: '-' ); ?>"
    data-image="<?php echo esc_url( $car_img_display ); ?>"
    data-permalink="<?php echo esc_url( $car_permalink ); ?>"
>
    <div class="car-card h-full rounded-2xl overflow-hidden flex flex-col justify-between">
        <div class="relative overflow-hidden bg-zinc-100">
            <a href="<?php echo esc_url( $car_permalink ); ?>" class="block group" aria-label="Lihat halaman lengkap <?php echo esc_attr( $car_title ); ?>">
                <?php if ( ! empty( $car_img_display ) ) : ?>
                    <img alt="<?php echo esc_attr( $car_title ); ?> di dealer AutoElite" class="w-full h-56 object-cover ae-img-outline transition-transform duration-300 group-hover:scale-105" width="600" height="360" loading="lazy" decoding="async" src="<?php echo esc_url( $car_img_display ); ?>"/>
                <?php else : ?>
                    <div class="w-full h-56 bg-zinc-200 flex items-center justify-center text-zinc-600">Tidak ada foto</div>
                <?php endif; ?>
            </a>

            <!-- Save to Wishlist (Garasi Favorit) Button -->
            <button
                type="button"
                class="ae-wishlist-btn absolute top-3 left-3 w-11 h-11 rounded-full bg-[#0d0f14]/80 hover:bg-[#0d0f14] text-white border border-white/20 flex items-center justify-center backdrop-blur-sm cursor-pointer"
                data-car-id="<?php echo esc_attr( $car_id ); ?>"
                aria-pressed="false"
                aria-label="Simpan <?php echo esc_attr( $car_title ); ?> ke Garasi Favorit"
                title="Simpan ke Garasi Favorit"
            >
                <i class="far fa-heart text-base" aria-hidden="true"></i>
            </button>

            <?php if ( ! empty( $car_badge ) ) : ?>
                <span class="absolute top-3 right-3 <?php echo esc_attr( $badge_class ); ?> px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm">
                    <?php echo esc_html( $car_badge ); ?>
                </span>
            <?php endif; ?>
        </div>

        <div class="p-6 flex-1 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between gap-2 mb-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-zinc-600">
                        <?php echo esc_html( $primary_cat ? $primary_cat . ' • ' . $car_tahun : $car_tahun ); ?>
                    </span>
                    <button
                        type="button"
                        class="ae-compare-btn inline-flex items-center gap-1.5 text-xs font-bold min-h-[36px] px-3 py-1.5 rounded-full border border-[#dfd8cc] bg-[#faf8f5] text-zinc-700 hover:border-gold hover:text-gold transition-colors cursor-pointer"
                        data-car-id="<?php echo esc_attr( $car_id ); ?>"
                        aria-pressed="false"
                    >
                        <i class="fas fa-scale-balanced text-[10px]" aria-hidden="true"></i>
                        <span class="ae-compare-btn-label">Bandingkan</span>
                    </button>
                </div>

                <h3 class="text-xl font-bold text-zinc-900 heading-font mb-3">
                    <a href="<?php echo esc_url( $car_permalink ); ?>" class="hover:text-gold transition-colors">
                        <?php echo esc_html( $car_title ); ?>
                    </a>
                </h3>

                <div class="space-y-2 text-sm text-zinc-600 mb-5">
                    <?php if ( ! empty( $car_fuel ) ) : ?>
                        <div class="flex items-center gap-2.5">
                            <i class="fas fa-gas-pump text-gold w-4 text-center" aria-hidden="true"></i>
                            <span><?php echo esc_html( $car_fuel ); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ( ! empty( $car_trans ) ) : ?>
                        <div class="flex items-center gap-2.5">
                            <i class="fas fa-cog text-gold w-4 text-center" aria-hidden="true"></i>
                            <span><?php echo esc_html( $car_trans ); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ( ! empty( $car_mileage ) ) : ?>
                        <div class="flex items-center gap-2.5">
                            <i class="fas fa-tachometer-alt text-gold w-4 text-center" aria-hidden="true"></i>
                            <span class="tabular-nums"><?php echo esc_html( $car_mileage ); ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ( ! empty( $car_eff ) ) : ?>
                        <div class="flex items-center gap-2.5">
                            <i class="fas fa-leaf text-gold w-4 text-center" aria-hidden="true"></i>
                            <span class="tabular-nums"><?php echo esc_html( $car_eff ); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div>
                <div class="flex justify-between items-center mb-3 pt-3 border-t border-[#efe9df]">
                    <span class="car-price-value tabular-nums text-2xl font-bold text-gold"><?php echo esc_html( $car_price ?: 'Hubungi Kami' ); ?></span>
                    <div role="img" class="flex items-center gap-0.5 text-gold text-xs" aria-label="Rating <?php echo esc_attr( $car_rating ); ?> dari 5 bintang">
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
                </div>

                <div class="flex items-center gap-2">
                    <button 
                        type="button"
                        class="btn-detail-mobil btn-primary-custom flex-1 py-3 px-3.5 rounded-xl font-semibold shadow-sm flex items-center justify-center gap-2 text-sm cursor-pointer"
                        data-modal-target="#carDetailModal"
                        data-id="<?php echo esc_attr( $car_id ); ?>"
                        data-slug="<?php echo esc_attr( $car_slug ); ?>"
                        data-permalink="<?php echo esc_url( $car_permalink ); ?>"
                        data-title="<?php echo esc_attr( $car_title ); ?>"
                        data-price="<?php echo esc_attr( $car_price ?: 'Hubungi Kami' ); ?>"
                        data-brand="<?php echo esc_attr( $car_brand ); ?>"
                        data-image="<?php echo esc_url( $car_img ); ?>"
                        data-tahun="<?php echo esc_attr( $car_tahun ); ?>"
                        data-trans="<?php echo esc_attr( $car_trans ?: 'Automatic' ); ?>"
                        data-fuel="<?php echo esc_attr( $car_fuel ?: 'Bensin' ); ?>"
                        data-mileage="<?php echo esc_attr( $car_mileage ?: 'Rendah' ); ?>"
                        data-eff="<?php echo esc_attr( $car_eff ?: '-' ); ?>"
                        data-specs="<?php echo esc_attr( $car_excerpt ); ?>"
                    >
                        <i class="fas fa-eye" aria-hidden="true"></i><span class="car-btn-detail-text"><?php echo esc_html( get_theme_mod( 'autoelite_catalog_btn_detail', 'Lihat Detail' ) ); ?></span>
                    </button>
                    <button
                        type="button"
                        class="ae-sim-jump-btn btn-secondary-custom min-w-[44px] min-h-[44px] py-3 px-3 rounded-xl text-sm flex items-center justify-center cursor-pointer"
                        data-title="<?php echo esc_attr( $car_title ); ?>"
                        data-price-m="<?php echo esc_attr( $price_num ); ?>"
                        title="Simulasi cicilan <?php echo esc_attr( $car_title ); ?>"
                        aria-label="Hitung simulasi cicilan <?php echo esc_attr( $car_title ); ?>"
                    >
                        <i class="fas fa-calculator" aria-hidden="true"></i>
                    </button>
                    <a href="<?php echo esc_url( $car_permalink ); ?>" class="btn-secondary-custom min-w-[44px] min-h-[44px] py-3 px-3 rounded-xl text-sm flex items-center justify-center" title="Halaman lengkap <?php echo esc_attr( $car_title ); ?>" aria-label="Halaman lengkap <?php echo esc_attr( $car_title ); ?>">
                        <i class="fas fa-arrow-up-right-from-square" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</article>
