<?php
/**
 * AutoElite SEO, Structured Data (JSON-LD), Core Web Vitals & Performance Engine
 *
 * - Eliminates render-blocking bloat (WP emoji, unused block CSS on custom templates, frontend jQuery)
 * - Preloads LCP hero image with responsive WebP srcset & fetchpriority="high"
 * - Outputs complete Meta Description, Canonical, Open Graph, Twitter Card & JSON-LD (AutoDealer, FAQPage, Vehicle)
 * - Provides lightweight anonymous full-page HTML cache with automatic invalidation
 * - Sends security headers and clean robots.txt rules
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. Optimize Unsplash image URLs to WebP with right-sized width
 */
function autoelite_optimize_image_url( $url, $width = 640, $quality = 74 ) {
	$url = trim( (string) $url );
	if ( empty( $url ) ) {
		return '';
	}
	if ( stripos( $url, 'images.unsplash.com' ) !== false ) {
		$url = remove_query_arg( array( 'w', 'q', 'fm' ), $url );
		$url = add_query_arg(
			array(
				'auto' => 'format',
				'fit'  => 'crop',
				'w'    => absint( $width ),
				'fm'   => 'webp',
				'q'    => absint( $quality ),
			),
			$url
		);
	}
	return $url;
}

/**
 * 2. Hero Image Asset Resolver (local WebP default + customizer override support)
 */
function autoelite_get_hero_image_data() {
	$default_desktop = get_template_directory_uri() . '/images/hero-showroom.webp';
	$default_mobile  = get_template_directory_uri() . '/images/hero-showroom-mobile.webp';
	$legacy_unsplash = 'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=2070&q=80';

	$custom = get_theme_mod( 'autoelite_hero_image', get_theme_mod( 'autoelite_hero_bg_image', '' ) );
	$custom = trim( (string) $custom );

	if ( empty( $custom ) || $custom === $legacy_unsplash || stripos( $custom, 'photo-1550355291-bbee04a92027' ) !== false ) {
		return array(
			'src'    => $default_desktop,
			'mobile' => $default_mobile,
			'srcset' => $default_mobile . ' 720w, ' . $default_desktop . ' 1280w',
		);
	}

	if ( stripos( $custom, 'images.unsplash.com' ) !== false ) {
		$m = autoelite_optimize_image_url( $custom, 720, 62 );
		$d = autoelite_optimize_image_url( $custom, 1280, 70 );
		return array(
			'src'    => $d,
			'mobile' => $m,
			'srcset' => $m . ' 720w, ' . $d . ' 1280w',
		);
	}

	return array(
		'src'    => $custom,
		'mobile' => $custom,
		'srcset' => '',
	);
}

/**
 * 3. Strip Unnecessary WordPress Head Bloat & Emoji Scripts on Frontend
 */
function autoelite_clean_wp_head() {
	if ( is_admin() ) {
		return;
	}
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
	remove_action( 'wp_head', 'rest_output_link_wp_head', 10 );
	remove_action( 'wp_head', 'wp_oembed_add_discovery_links', 10 );
	remove_action( 'wp_head', 'wp_oembed_add_host_js' );
	add_filter( 'emoji_svg_url', '__return_false' );
}
add_action( 'init', 'autoelite_clean_wp_head' );

/**
 * Dequeue heavy WP block styles & frontend jQuery for anonymous visitors on theme templates
 */
function autoelite_dequeue_unused_frontend_assets() {
	if ( is_admin() || is_customize_preview() ) {
		return;
	}

	// Dequeue unused block styles on custom PHP templates (keep on generic Pages if Gutenberg is used)
	if ( is_front_page() || is_post_type_archive( 'mobil' ) || is_tax( 'kategori_mobil' ) || is_singular( 'mobil' ) || is_404() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'wp-block-library-theme' );
		wp_dequeue_style( 'wc-blocks-style' );
		wp_dequeue_style( 'classic-theme-styles' );
		wp_dequeue_style( 'global-styles' );
	}

	// Remove jQuery on frontend for non-logged-in visitors (our main.js is 100% pure Vanilla JS)
	if ( ! is_user_logged_in() ) {
		wp_deregister_script( 'jquery' );
		wp_deregister_script( 'jquery-core' );
		wp_deregister_script( 'jquery-migrate' );
	}
}
add_action( 'wp_enqueue_scripts', 'autoelite_dequeue_unused_frontend_assets', 100 );

/**
 * Remove global-styles SVG filters & inline CSS on custom theme templates
 */
function autoelite_remove_global_styles_on_custom_views() {
	if ( is_admin() || is_customize_preview() ) {
		return;
	}
	if ( is_front_page() || is_post_type_archive( 'mobil' ) || is_tax( 'kategori_mobil' ) || is_singular( 'mobil' ) || is_404() ) {
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles', 1 );
		remove_action( 'wp_enqueue_scripts', 'wp_enqueue_global_styles', 10 );
		remove_action( 'wp_footer', 'wp_enqueue_global_styles', 1 );
		remove_action( 'wp_body_open', 'wp_global_styles_render_svg_filters' );
	}
}
add_action( 'wp', 'autoelite_remove_global_styles_on_custom_views' );

function autoelite_dequeue_global_styles_late() {
	if ( is_admin() || is_customize_preview() ) {
		return;
	}
	if ( is_front_page() || is_post_type_archive( 'mobil' ) || is_tax( 'kategori_mobil' ) || is_singular( 'mobil' ) || is_404() ) {
		wp_dequeue_style( 'global-styles' );
		wp_deregister_style( 'global-styles' );
	}
}
add_action( 'wp_enqueue_scripts', 'autoelite_dequeue_global_styles_late', 999 );

/**
 * 4. Non-Blocking Async CSS Loading for Third-Party Fonts & Icons + Defer JS
 */
function autoelite_async_third_party_styles( $html, $handle, $href, $media ) {
	if ( is_admin() ) {
		return $html;
	}
	$async_handles = array( 'google-fonts', 'font-awesome' );
	if ( in_array( $handle, $async_handles, true ) ) {
		$safe_href = esc_url( $href );
		return '<link rel="stylesheet" id="' . esc_attr( $handle ) . '-css" href="' . $safe_href . '" media="print" onload="this.media=\'all\'" />'
			. '<noscript><link rel="stylesheet" href="' . $safe_href . '" /></noscript>' . "\n";
	}
	return $html;
}
add_filter( 'style_loader_tag', 'autoelite_async_third_party_styles', 10, 4 );

function autoelite_defer_theme_scripts( $tag, $handle, $src ) {
	if ( is_admin() ) {
		return $tag;
	}
	if ( 'autoelite-main-js' === $handle && strpos( $tag, 'defer' ) === false ) {
		return str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'autoelite_defer_theme_scripts', 10, 3 );

/**
 * 5. Preconnect, Hero LCP Preload, SEO Meta Tags, Open Graph, Canonical & JSON-LD
 */
function autoelite_output_head_seo_and_hints() {
	if ( is_admin() ) {
		return;
	}

	// Self-hosted font preloads + inline SVG favicon (zero third-party font/CDN latency)
	$theme_uri = get_template_directory_uri();
	echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url( $theme_uri . '/fonts/plus-jakarta-sans-400.woff2' ) . '" crossorigin />' . "\n";
	echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url( $theme_uri . '/fonts/playfair-display-700.woff2' ) . '" crossorigin />' . "\n";
	echo '<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns=\'http://www.w3.org/2000/svg\' viewBox=\'0 0 32 32\'%3E%3Crect width=\'32\' height=\'32\' rx=\'8\' fill=\'%230d0f14\'/%3E%3Cpath d=\'M6 22h20l-2-10-5 4-3-6-3 6-5-4-2 10z\' fill=\'%23c8962e\'/%3E%3C/svg%3E" />' . "\n";
	echo '<meta name="theme-color" content="#0d0f14" />' . "\n";

	// Preload LCP Hero image on homepage with strict mobile/desktop media queries
	if ( is_front_page() ) {
		$hero = autoelite_get_hero_image_data();
		if ( ! empty( $hero['mobile'] ) && $hero['mobile'] !== $hero['src'] ) {
			echo '<link rel="preload" as="image" media="(max-width: 768px)" href="' . esc_url( $hero['mobile'] ) . '" fetchpriority="high" />' . "\n";
			echo '<link rel="preload" as="image" media="(min-width: 769px)" href="' . esc_url( $hero['src'] ) . '" fetchpriority="high" />' . "\n";
		} elseif ( ! empty( $hero['src'] ) ) {
			echo '<link rel="preload" as="image" href="' . esc_url( $hero['src'] ) . '" fetchpriority="high" />' . "\n";
		}
	}

	// Skip meta/OG/JSON-LD if a dedicated SEO plugin is active
	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) ) {
		return;
	}

	$brand_name = trim( (string) get_theme_mod( 'autoelite_brand_title', 'AutoElite' ) ) ?: 'AutoElite';
	$site_url   = trailingslashit( home_url( '/' ) );
	$hero_data  = autoelite_get_hero_image_data();
	$og_image   = $hero_data['src'];
	$og_type    = 'website';
	$canonical  = $site_url;
	$title      = wp_get_document_title();
	$desc       = sprintf(
		'%s — Showroom dealer mobil mewah & premium bergaransi resmi. Cek katalog unit, simulasi kredit transparan, bandingkan mobil, dan konsultasi WhatsApp VIP.',
		$brand_name
	);

	if ( is_singular( 'mobil' ) ) {
		$car_id    = get_queried_object_id();
		$car_title = get_the_title( $car_id );
		$car_price = get_post_meta( $car_id, '_autoelite_harga', true ) ?: 'Harga Spesial';
		$car_tahun = get_post_meta( $car_id, '_autoelite_tahun', true ) ?: '2023';
		$car_trans = get_post_meta( $car_id, '_autoelite_transmisi', true ) ?: 'Automatic';
		$car_fuel  = get_post_meta( $car_id, '_autoelite_bahan_bakar', true ) ?: 'Bensin';
		$car_img   = get_the_post_thumbnail_url( $car_id, 'large' ) ?: get_post_meta( $car_id, '_autoelite_image_url', true );

		$canonical = get_permalink( $car_id );
		$og_type   = 'product';
		if ( ! empty( $car_img ) ) {
			$og_image = autoelite_optimize_image_url( $car_img, 1200, 78 );
		}
		$desc = sprintf(
			'Beli %s (%s) di %s — Tahun %s, %s, %s. Lolos 150+ titik inspeksi, garansi resmi 1 tahun, tersedia simulasi kredit & VIP Test Drive.',
			$car_title,
			$car_price,
			$brand_name,
			$car_tahun,
			$car_trans,
			$car_fuel
		);
	} elseif ( is_post_type_archive( 'mobil' ) ) {
		$canonical = get_post_type_archive_link( 'mobil' ) ?: home_url( '/mobil/' );
		$desc      = sprintf(
			'Jelajahi katalog lengkap mobil mewah & premium di %s. Filter berdasarkan kategori, merek, harga, bandingkan hingga 3 unit, dan hitung simulasi cicilan.',
			$brand_name
		);
	} elseif ( is_tax( 'kategori_mobil' ) ) {
		$term      = get_queried_object();
		$term_link = get_term_link( $term );
		if ( ! is_wp_error( $term_link ) ) {
			$canonical = $term_link;
		}
		$desc = sprintf(
			'Koleksi mobil %s pilihan di %s dengan inspeksi ketat 150+ titik, garansi mesin resmi, dan penawaran kredit kompetitif.',
			$term ? $term->name : 'Premium',
			$brand_name
		);
	} elseif ( is_singular() ) {
		$post_id   = get_queried_object_id();
		$canonical = get_permalink( $post_id );
		$excerpt   = wp_strip_all_tags( get_the_excerpt( $post_id ) );
		if ( ! empty( $excerpt ) ) {
			$desc = wp_trim_words( $excerpt, 26, '...' );
		}
	} elseif ( is_404() ) {
		$desc = sprintf( 'Halaman tidak ditemukan di %s. Kembali ke beranda atau jelajahi koleksi mobil premium kami.', $brand_name );
	}

	echo '<meta name="description" content="' . esc_attr( $desc ) . '" />' . "\n";
	if ( ! is_404() ) {
		echo '<link rel="canonical" href="' . esc_url( $canonical ) . '" />' . "\n";
	}
	echo '<meta property="og:locale" content="id_ID" />' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $og_type ) . '" />' . "\n";
	echo '<meta property="og:site_name" content="' . esc_attr( $brand_name ) . '" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '" />' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $canonical ) . '" />' . "\n";
	if ( ! empty( $og_image ) ) {
		echo '<meta property="og:image" content="' . esc_url( $og_image ) . '" />' . "\n";
	}
	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $title ) . '" />' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $desc ) . '" />' . "\n";
	if ( ! empty( $og_image ) ) {
		echo '<meta name="twitter:image" content="' . esc_url( $og_image ) . '" />' . "\n";
	}

	// JSON-LD Structured Data
	$phone   = get_theme_mod( 'autoelite_phone_number', '(021) 1234-5678' );
	$email   = get_theme_mod( 'autoelite_email_address', 'info@autoelite.com' );
	$address = get_theme_mod( 'autoelite_dealer_address', 'Jl. Otomotif No. 123, Jakarta, Indonesia' );

	$dealer_node = array(
		'@type'          => 'AutoDealer',
		'@id'            => $site_url . '#autodealer',
		'name'           => $brand_name,
		'url'            => $site_url,
		'image'          => $og_image,
		'telephone'      => $phone,
		'email'          => $email,
		'priceRange'     => '$$$',
		'address'        => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => $address,
			'addressCountry'  => 'ID',
		),
	);

	$graph = array( $dealer_node );

	if ( is_front_page() ) {
		$faq_items = array();
		$faq_defaults = array(
			1 => array( 'Bagaimana cara membeli mobil di sini?', 'Prosesnya mudah! Pilih mobil impianmu di situs kami, isi formulir pemesanan, dan tim kami siap membantu sampai mobilmu dikirim ke rumah.' ),
			2 => array( 'Apakah ada garansi untuk mobil bekas?', 'Ya, mobil bekas kami dilengkapi garansi mesin 1 tahun dan laporan inspeksi lengkap.' ),
			3 => array( 'Bagaimana cara trade-in mobil lama?', 'Bawa mobil Anda ke showroom untuk penilaian gratis. Nilai trade-in dapat digunakan sebagai pembayaran untuk mobil baru.' ),
			4 => array( 'Apakah melayani pengiriman ke luar kota / pulau?', 'Ya, kami melayani pengiriman unit mobil ke seluruh wilayah Indonesia dengan asuransi pengiriman penuh dan towing khusus.' ),
			5 => array( 'Bagaimana metode pembayaran yang tersedia?', 'Kami menerima pembayaran tunai (cash), transfer bank resmi perusahaan, serta pembiayaan kredit melalui partner leasing terpercaya dengan bunga kompetitif.' ),
		);
		foreach ( $faq_defaults as $i => $pair ) {
			$q = get_theme_mod( "autoelite_faq{$i}_q", $pair[0] );
			$a = get_theme_mod( "autoelite_faq{$i}_a", $pair[1] );
			if ( ! empty( $q ) && ! empty( $a ) ) {
				$faq_items[] = array(
					'@type'          => 'Question',
					'name'           => $q,
					'acceptedAnswer' => array(
						'@type' => 'Answer',
						'text'  => $a,
					),
				);
			}
		}
		if ( ! empty( $faq_items ) ) {
			$graph[] = array(
				'@type'      => 'FAQPage',
				'mainEntity' => $faq_items,
			);
		}
	} elseif ( is_singular( 'mobil' ) ) {
		$car_id    = get_queried_object_id();
		$car_price = get_post_meta( $car_id, '_autoelite_harga', true );
		$price_rp  = 650000000;
		if ( ! empty( $car_price ) ) {
			if ( stripos( $car_price, 'Miliar' ) !== false ) {
				preg_match( '/([\d,\.]+)/', $car_price, $m );
				$val      = isset( $m[1] ) ? (float) str_replace( ',', '.', $m[1] ) : 1;
				$price_rp = (int) round( $val * 1000000000 );
			} else {
				preg_match( '/([\d,\.]+)/', $car_price, $m );
				$val      = isset( $m[1] ) ? (float) str_replace( ',', '.', $m[1] ) : 650;
				$price_rp = $val > 100000 ? (int) round( $val ) : (int) round( $val * 1000000 );
			}
		}
		$graph[] = array(
			'@type'               => 'Car',
			'name'                => get_the_title( $car_id ),
			'url'                 => $canonical,
			'image'               => $og_image,
			'vehicleModelDate'    => get_post_meta( $car_id, '_autoelite_tahun', true ) ?: '2023',
			'vehicleTransmission' => get_post_meta( $car_id, '_autoelite_transmisi', true ) ?: 'Automatic',
			'fuelType'            => get_post_meta( $car_id, '_autoelite_bahan_bakar', true ) ?: 'Bensin',
			'brand'               => array(
				'@type' => 'Brand',
				'name'  => ucfirst( (string) ( get_post_meta( $car_id, '_autoelite_brand', true ) ?: $brand_name ) ),
			),
			'offers'              => array(
				'@type'         => 'Offer',
				'priceCurrency' => 'IDR',
				'price'         => $price_rp,
				'availability'  => 'https://schema.org/InStock',
				'url'           => $canonical,
				'seller'        => array( '@id' => $site_url . '#autodealer' ),
			),
		);
	}

	$schema = array(
		'@context' => 'https://schema.org',
		'@graph'   => $graph,
	);
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'autoelite_output_head_seo_and_hints', 2 );

/**
 * 6. Clean robots.txt Output for Search Engines & AI Search Crawlers
 */
function autoelite_robots_txt( $output, $public ) {
	if ( ! $public ) {
		return $output;
	}
	$lines = array(
		'User-agent: *',
		'Allow: /',
		'Disallow: /wp-admin/',
		'Allow: /wp-admin/admin-ajax.php',
		'',
		'Sitemap: ' . home_url( '/wp-sitemap.xml' ),
	);
	return implode( "\n", $lines ) . "\n";
}
add_filter( 'robots_txt', 'autoelite_robots_txt', 20, 2 );

/**
 * 7. Security & Performance HTTP Headers
 */
function autoelite_send_security_headers() {
	if ( is_admin() || headers_sent() ) {
		return;
	}
	header( 'X-Content-Type-Options: nosniff' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
}
add_action( 'send_headers', 'autoelite_send_security_headers' );

/**
 * 8. Lightweight Anonymous Full-Page HTML Cache (Production-Safe + Auto-Purge)
 */
function autoelite_get_page_cache_dir() {
	return WP_CONTENT_DIR . '/cache/autoelite';
}

function autoelite_is_cacheable_request() {
	if ( is_admin() || is_user_logged_in() || is_customize_preview() || wp_doing_ajax() || wp_doing_cron() ) {
		return false;
	}
	if ( ( $_SERVER['REQUEST_METHOD'] ?? 'GET' ) !== 'GET' ) {
		return false;
	}
	if ( ! empty( $_SERVER['QUERY_STRING'] ) ) {
		return false;
	}
	if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
		return false;
	}
	foreach ( $_COOKIE as $cookie_name => $val ) {
		if (
			stripos( $cookie_name, 'wordpress_logged_in_' ) === 0
			|| stripos( $cookie_name, 'wp-postpass_' ) === 0
			|| stripos( $cookie_name, 'comment_author_' ) === 0
		) {
			return false;
		}
	}
	return true;
}

function autoelite_start_page_cache_buffer() {
	if ( ! autoelite_is_cacheable_request() ) {
		return;
	}
	if ( is_404() || is_search() || is_feed() ) {
		return;
	}

	$path = wp_parse_url( $_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH ) ?: '/';
	$key  = md5( $path );

	ob_start( function ( $html ) use ( $key ) {
		if ( strlen( $html ) > 500 && stripos( $html, '</html>' ) !== false && http_response_code() === 200 ) {
			$dir = autoelite_get_page_cache_dir();
			if ( ! is_dir( $dir ) ) {
				wp_mkdir_p( $dir );
			}
			if ( is_dir( $dir ) && is_writable( $dir ) ) {
				$tmp  = $dir . '/' . $key . '.tmp';
				$dest = $dir . '/' . $key . '.html';
				if ( file_put_contents( $tmp, $html, LOCK_EX ) !== false ) {
					@rename( $tmp, $dest );
				}
			}
		}
		return $html;
	} );
}
add_action( 'template_redirect', 'autoelite_start_page_cache_buffer', 0 );

function autoelite_purge_page_cache() {
	$dir = autoelite_get_page_cache_dir();
	if ( ! is_dir( $dir ) ) {
		return;
	}
	$files = glob( $dir . '/*.html' );
	if ( is_array( $files ) ) {
		foreach ( $files as $file ) {
			@unlink( $file );
		}
	}
}
add_action( 'save_post', 'autoelite_purge_page_cache' );
add_action( 'deleted_post', 'autoelite_purge_page_cache' );
add_action( 'customize_save_after', 'autoelite_purge_page_cache' );
add_action( 'switch_theme', 'autoelite_purge_page_cache' );
add_action( 'autoelite_ai_studio_applied', 'autoelite_purge_page_cache' );
