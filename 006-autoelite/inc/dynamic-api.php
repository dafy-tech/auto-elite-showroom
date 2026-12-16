<?php
/**
 * AutoElite Semi-Static + Dynamic REST API Layer
 *
 * Exposes lightweight, sanitized public JSON endpoints under /wp-json/autoelite/v1/
 * so cached semi-static HTML shells can dynamically hydrate live car inventory,
 * server-side filtered/sorted catalog results, unit details, and real-time WIB showroom status.
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Parse formatted Indonesian Rupiah label ("Rp 650 Juta", "Rp 1,2 Miliar") into millions (int).
 */
function autoelite_parse_price_millions( $raw_price ) {
	$raw_price = trim( (string) $raw_price );
	if ( '' === $raw_price ) {
		return 500;
	}
	if ( stripos( $raw_price, 'Miliar' ) !== false ) {
		preg_match( '/([\d,\.]+)/', $raw_price, $m );
		$val = isset( $m[1] ) ? (float) str_replace( ',', '.', $m[1] ) : 1.0;
		return (int) round( $val * 1000 );
	}
	preg_match( '/([\d,\.]+)/', $raw_price, $m );
	$val = isset( $m[1] ) ? (float) str_replace( ',', '.', $m[1] ) : 500.0;
	if ( $val > 1000000 ) {
		return (int) round( $val / 1000000 );
	}
	return max( 1, (int) round( $val ) );
}

/**
 * Format a single `mobil` post into a clean, safe JSON object.
 */
function autoelite_format_car_api_item( $post, $include_detail = false ) {
	$car_id    = (int) $post->ID;
	$car_title = get_the_title( $car_id );
	$car_slug  = $post->post_name;
	$permalink = get_permalink( $car_id );

	$car_img = get_the_post_thumbnail_url( $car_id, 'large' );
	if ( empty( $car_img ) ) {
		$car_img = get_post_meta( $car_id, '_autoelite_image_url', true );
	}
	if ( empty( $car_img ) ) {
		$car_img = get_post_meta( $car_id, '_autoelite_car_img', true );
	}
	if ( empty( $car_img ) ) {
		$car_img = 'https://images.unsplash.com/photo-1619767886645-0ae16581bf6b?auto=format&fit=crop&w=600&fm=webp&q=74';
	} elseif ( function_exists( 'autoelite_optimize_image_url' ) ) {
		$car_img = autoelite_optimize_image_url( $car_img, $include_detail ? 1000 : 600, 74 );
	}

	$car_price   = get_post_meta( $car_id, '_autoelite_harga', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_price', true ) ?: get_post_meta( $car_id, 'harga', true ) );
	$car_brand   = get_post_meta( $car_id, '_autoelite_brand', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_brand', true ) ?: get_post_meta( $car_id, 'brand', true ) );
	$car_fuel    = get_post_meta( $car_id, '_autoelite_bahan_bakar', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_fuel', true ) ?: get_post_meta( $car_id, 'bahan_bakar', true ) );
	$car_trans   = get_post_meta( $car_id, '_autoelite_transmisi', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_transmission', true ) ?: get_post_meta( $car_id, 'transmisi', true ) );
	$car_mileage = get_post_meta( $car_id, '_autoelite_kilometer', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_mileage', true ) ?: get_post_meta( $car_id, 'jarak_tempuh', true ) );
	$car_eff     = get_post_meta( $car_id, '_autoelite_konsumsi_bbm', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_eff', true ) ?: get_post_meta( $car_id, 'konsumsi_bbm', true ) );
	$car_tahun   = get_post_meta( $car_id, '_autoelite_tahun', true ) ?: ( get_post_meta( $car_id, '_autoelite_year', true ) ?: '2023' );
	$car_badge   = get_post_meta( $car_id, '_autoelite_badge', true ) ?: ( get_post_meta( $car_id, '_autoelite_car_badge', true ) ?: get_post_meta( $car_id, 'badge', true ) );
	$car_rating  = (float) ( get_post_meta( $car_id, '_autoelite_rating', true ) ?: 5 );

	$excerpt = trim( (string) $post->post_excerpt );
	if ( '' === $excerpt ) {
		$excerpt = wp_trim_words( wp_strip_all_tags( (string) $post->post_content ), 24, '...' );
	}
	if ( '' === $excerpt ) {
		$excerpt = sprintf( '%s menawarkan kenyamanan mewah dengan performa tangguh dan fitur keselamatan terlengkap.', $car_title );
	}

	$terms        = get_the_terms( $car_id, 'kategori_mobil' );
	$cat_slugs    = array();
	$primary_slug = '';
	$primary_name = 'Premium';
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		$cat_slugs    = array_values( wp_list_pluck( $terms, 'slug' ) );
		$primary_slug = $terms[0]->slug;
		$primary_name = $terms[0]->name;
	}

	$price_num     = autoelite_parse_price_millions( $car_price );
	$price_rp      = $price_num * 1000000;
	$principal     = $price_rp * 0.75; // default 25% DP
	$monthly_est   = (int) round( ( $principal + ( $principal * 0.056 * 4 ) ) / 48 );
	$monthly_label = 'Rp ' . number_format( $monthly_est, 0, ',', '.' ) . '/bln';

	$item = array(
		'id'               => $car_id,
		'slug'             => $car_slug,
		'title'            => $car_title,
		'permalink'        => esc_url_raw( $permalink ),
		'image'            => esc_url_raw( $car_img ),
		'price_label'      => $car_price ?: 'Hubungi Kami',
		'price_num'        => $price_num,
		'monthly_estimate' => $monthly_label,
		'brand'            => strtolower( (string) $car_brand ),
		'category_slug'    => $primary_slug,
		'category_slugs'   => $cat_slugs,
		'category_name'    => $primary_name,
		'tahun'            => (string) $car_tahun,
		'trans'            => $car_trans ?: 'Automatic',
		'fuel'             => $car_fuel ?: 'Bensin',
		'mileage'          => $car_mileage ?: 'Rendah',
		'eff'              => $car_eff ?: '-',
		'badge'            => (string) $car_badge,
		'rating'           => $car_rating,
		'excerpt'          => $excerpt,
	);

	if ( $include_detail ) {
		$item['description'] = wp_strip_all_tags( (string) $post->post_content ) ?: $excerpt;
		$item['credit_presets'] = array(
			array( 'dp_pct' => 20, 'tenor' => 60, 'rate' => 6.0 ),
			array( 'dp_pct' => 25, 'tenor' => 48, 'rate' => 5.6 ),
			array( 'dp_pct' => 30, 'tenor' => 36, 'rate' => 5.2 ),
		);
	}

	return $item;
}

/**
 * Register custom public read-only REST endpoints under `autoelite/v1`.
 */
function autoelite_register_dynamic_rest_routes() {
	register_rest_route(
		'autoelite/v1',
		'/cars',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'autoelite_rest_get_cars',
			'permission_callback' => '__return_true',
			'args'                => array(
				'search'   => array( 'sanitize_callback' => 'sanitize_text_field' ),
				'brand'    => array( 'sanitize_callback' => 'sanitize_key' ),
				'category' => array( 'sanitize_callback' => 'sanitize_title' ),
				'price'    => array( 'sanitize_callback' => 'sanitize_key' ),
				'sort'     => array( 'sanitize_callback' => 'sanitize_key' ),
				'page'     => array( 'sanitize_callback' => 'absint', 'default' => 1 ),
				'per_page' => array( 'sanitize_callback' => 'absint', 'default' => 12 ),
			),
		)
	);

	register_rest_route(
		'autoelite/v1',
		'/cars/(?P<id>\d+)',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'autoelite_rest_get_single_car',
			'permission_callback' => '__return_true',
			'args'                => array(
				'id' => array( 'sanitize_callback' => 'absint' ),
			),
		)
	);

	register_rest_route(
		'autoelite/v1',
		'/showroom-meta',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'autoelite_rest_get_showroom_meta',
			'permission_callback' => '__return_true',
		)
	);
}
add_action( 'rest_api_init', 'autoelite_register_dynamic_rest_routes' );

/**
 * GET /wp-json/autoelite/v1/cars — live filtered, sorted, paginated car catalog.
 */
function autoelite_rest_get_cars( WP_REST_Request $request ) {
	$search   = strtolower( trim( (string) $request->get_param( 'search' ) ) );
	$brand    = strtolower( trim( (string) $request->get_param( 'brand' ) ) );
	$category = strtolower( trim( (string) $request->get_param( 'category' ) ) );
	$price    = strtolower( trim( (string) $request->get_param( 'price' ) ) );
	$sort     = strtolower( trim( (string) $request->get_param( 'sort' ) ) ) ?: 'default';
	$page     = max( 1, (int) $request->get_param( 'page' ) );
	$per_page = min( 24, max( 1, (int) $request->get_param( 'per_page' ) ) );

	$query_args = array(
		'post_type'      => 'mobil',
		'post_status'    => 'publish',
		'posts_per_page' => 100,
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( '' !== $category ) {
		$query_args['tax_query'] = array(
			array(
				'taxonomy' => 'kategori_mobil',
				'field'    => 'slug',
				'terms'    => $category,
			),
		);
	}

	$posts = get_posts( $query_args );
	$items = array();
	foreach ( $posts as $p ) {
		$item = autoelite_format_car_api_item( $p, false );

		if ( '' !== $search ) {
			$haystack = strtolower( $item['title'] . ' ' . $item['brand'] . ' ' . $item['category_name'] . ' ' . $item['fuel'] . ' ' . $item['trans'] );
			if ( strpos( $haystack, $search ) === false ) {
				continue;
			}
		}

		if ( '' !== $brand && $item['brand'] !== $brand ) {
			continue;
		}

		if ( 'under-400' === $price && $item['price_num'] >= 400 ) {
			continue;
		} elseif ( '400-800' === $price && ( $item['price_num'] < 400 || $item['price_num'] > 800 ) ) {
			continue;
		} elseif ( 'over-800' === $price && $item['price_num'] <= 800 ) {
			continue;
		}

		$items[] = $item;
	}

	if ( 'price-asc' === $sort ) {
		usort( $items, function ( $a, $b ) { return $a['price_num'] <=> $b['price_num']; } );
	} elseif ( 'price-desc' === $sort ) {
		usort( $items, function ( $a, $b ) { return $b['price_num'] <=> $a['price_num']; } );
	} elseif ( 'rating-desc' === $sort ) {
		usort( $items, function ( $a, $b ) { return $b['rating'] <=> $a['rating']; } );
	}

	$total       = count( $items );
	$total_pages = max( 1, (int) ceil( $total / $per_page ) );
	$offset      = ( $page - 1 ) * $per_page;
	$paged_items = array_slice( $items, $offset, $per_page );

	$response = new WP_REST_Response(
		array(
			'items'       => array_values( $paged_items ),
			'total'       => $total,
			'page'        => $page,
			'per_page'    => $per_page,
			'total_pages' => $total_pages,
			'has_more'    => $page < $total_pages,
		),
		200
	);
	$response->header( 'Cache-Control', 'public, max-age=30, stale-while-revalidate=120' );
	return $response;
}

/**
 * GET /wp-json/autoelite/v1/cars/<id> — live detail for a single car unit.
 */
function autoelite_rest_get_single_car( WP_REST_Request $request ) {
	$car_id = (int) $request->get_param( 'id' );
	$post   = get_post( $car_id );
	if ( ! $post || 'mobil' !== $post->post_type || 'publish' !== $post->post_status ) {
		return new WP_REST_Response( array( 'message' => 'Unit mobil tidak ditemukan.' ), 404 );
	}

	$response = new WP_REST_Response( autoelite_format_car_api_item( $post, true ), 200 );
	$response->header( 'Cache-Control', 'public, max-age=60, stale-while-revalidate=180' );
	return $response;
}

/**
 * GET /wp-json/autoelite/v1/showroom-meta — live WIB open/closed telemetry & counts.
 */
function autoelite_rest_get_showroom_meta() {
	$counts       = wp_count_posts( 'mobil' );
	$total_cars   = isset( $counts->publish ) ? (int) $counts->publish : 0;
	$t_counts     = wp_count_posts( 'testimoni' );
	$total_testis = isset( $t_counts->publish ) ? (int) $t_counts->publish : 0;

	$cats_data = array();
	$terms     = get_terms( array( 'taxonomy' => 'kategori_mobil', 'hide_empty' => false ) );
	if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$cats_data[] = array(
				'slug'  => $term->slug,
				'name'  => $term->name,
				'count' => (int) $term->count,
			);
		}
	}

	try {
		$tz   = new DateTimeZone( 'Asia/Jakarta' );
		$now  = new DateTimeImmutable( 'now', $tz );
		$hour = (int) $now->format( 'G' );
		$time_wib = $now->format( 'H:i' ) . ' WIB';
	} catch ( Exception $e ) {
		$hour     = 12;
		$time_wib = 'WIB';
	}

	$is_open = ( $hour >= 8 && $hour < 20 );
	$hours   = get_theme_mod( 'autoelite_business_hours', 'Senin - Minggu: 08.00 - 20.00' );

	$response = new WP_REST_Response(
		array(
			'total_cars'     => $total_cars,
			'total_reviews'  => $total_testis,
			'categories'     => $cats_data,
			'is_open_now'    => $is_open,
			'time_wib'       => $time_wib,
			'status_label'   => $is_open ? 'Showroom Buka Sekarang' : 'Layanan WhatsApp 24 Jam',
			'business_hours' => $hours,
		),
		200
	);
	$response->header( 'Cache-Control', 'public, max-age=30, stale-while-revalidate=60' );
	return $response;
}
