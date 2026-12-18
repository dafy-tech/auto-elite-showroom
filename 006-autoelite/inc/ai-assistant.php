<?php
/**
 * AutoElite AI Studio — Gemini API Powered Visual & Content Assistant
 *
 * Allows website owners (Administrator / Editor) to customize colors, copy,
 * promos, contacts, FAQ, custom CSS, and car inventory via natural Indonesian
 * chat powered by Google Gemini API — with live preview, explicit diff approval,
 * and 1-click snapshot rollback.
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Available Gemini models selectable in AutoElite AI Studio.
 */
function autoelite_ai_get_supported_models() {
	return array(
		'gemini-4-hydrogen'     => 'Gemini 4 Hydrogen (Rekomendasi — Cepat & Seimbang)',
		'gemini-4-neon'         => 'Gemini 4 Neon (Cerdas & Presisi Tinggi)',
		'gemini-4-carbon'       => 'Gemini 4 Carbon (Penalaran Kompleks)',
		'gemini-3.5-flash-lite' => 'Gemini 3.5 Flash-Lite (Paling Cepat & Hemat)',
	);
}

/**
 * Retrieve stored Gemini API key (prefers wp-config.php constant if defined).
 */
function autoelite_ai_get_api_key() {
	if ( defined( 'AUTOELITE_GEMINI_API_KEY' ) && is_string( AUTOELITE_GEMINI_API_KEY ) && trim( AUTOELITE_GEMINI_API_KEY ) !== '' ) {
		return trim( AUTOELITE_GEMINI_API_KEY );
	}
	return trim( (string) get_option( 'autoelite_gemini_api_key', '' ) );
}

/**
 * Check if API key is locked via wp-config.php constant.
 */
function autoelite_ai_is_key_from_constant() {
	return defined( 'AUTOELITE_GEMINI_API_KEY' ) && is_string( AUTOELITE_GEMINI_API_KEY ) && trim( AUTOELITE_GEMINI_API_KEY ) !== '';
}

/**
 * Return a safe masked version of the API key for UI display.
 */
function autoelite_ai_get_masked_key() {
	$key = autoelite_ai_get_api_key();
	if ( '' === $key ) {
		return '';
	}
	$len = strlen( $key );
	if ( $len <= 8 ) {
		return str_repeat( '•', $len );
	}
	return substr( $key, 0, 5 ) . str_repeat( '•', max( 6, $len - 9 ) ) . substr( $key, -4 );
}

/**
 * Retrieve active Gemini model ID.
 */
function autoelite_ai_get_model() {
	$model = trim( (string) get_option( 'autoelite_gemini_model', 'gemini-4-hydrogen' ) );
	if ( '' === $model || ! preg_match( '/^[a-zA-Z0-9._-]+$/', $model ) ) {
		return 'gemini-4-hydrogen';
	}
	return $model;
}

/**
 * Strict allowlist of theme_mod keys the AI is permitted to inspect & update.
 * Format: key => [ 'label' => string, 'type' => 'hex'|'text'|'textarea'|'url'|'phone'|'email'|'html_safe', 'group' => string ]
 */
function autoelite_ai_get_allowed_theme_mods() {
	return array(
		// Warna Tema
		'autoelite_primary_color'             => array( 'label' => 'Warna Utama Tema', 'type' => 'hex', 'group' => 'Warna' ),
		'autoelite_primary_hover'             => array( 'label' => 'Warna Hover Tombol', 'type' => 'hex', 'group' => 'Warna' ),
		'autoelite_text_accent'               => array( 'label' => 'Warna Teks Highlight', 'type' => 'hex', 'group' => 'Warna' ),

		// Header & Brand
		'autoelite_brand_title'               => array( 'label' => 'Nama Brand / Dealer', 'type' => 'text', 'group' => 'Header' ),
		'autoelite_nav_home_label'            => array( 'label' => 'Menu Beranda', 'type' => 'text', 'group' => 'Header' ),
		'autoelite_nav_cars_label'            => array( 'label' => 'Menu Mobil', 'type' => 'text', 'group' => 'Header' ),
		'autoelite_nav_about_label'           => array( 'label' => 'Menu Tentang Kami', 'type' => 'text', 'group' => 'Header' ),
		'autoelite_nav_location_label'        => array( 'label' => 'Menu Lokasi', 'type' => 'text', 'group' => 'Header' ),
		'autoelite_nav_testi_label'           => array( 'label' => 'Menu Testimoni', 'type' => 'text', 'group' => 'Header' ),
		'autoelite_nav_contact_label'         => array( 'label' => 'Menu Kontak', 'type' => 'text', 'group' => 'Header' ),
		'autoelite_header_cta_text'           => array( 'label' => 'Teks Tombol CTA Header', 'type' => 'text', 'group' => 'Header' ),

		// Hero Banner
		'autoelite_hero_title'                => array( 'label' => 'Judul Utama Hero', 'type' => 'text', 'group' => 'Hero' ),
		'autoelite_hero_desc'                 => array( 'label' => 'Deskripsi Hero', 'type' => 'textarea', 'group' => 'Hero' ),
		'autoelite_hero_image'                => array( 'label' => 'URL Gambar Banner Hero', 'type' => 'url', 'group' => 'Hero' ),
		'autoelite_hero_btn1_text'            => array( 'label' => 'Teks Tombol Hero 1', 'type' => 'text', 'group' => 'Hero' ),
		'autoelite_hero_btn2_text'            => array( 'label' => 'Teks Tombol Hero 2', 'type' => 'text', 'group' => 'Hero' ),

		// Keunggulan (Why Us)
		'autoelite_whyus_title'               => array( 'label' => 'Judul Keunggulan', 'type' => 'text', 'group' => 'Keunggulan' ),
		'autoelite_whyus_desc'                => array( 'label' => 'Deskripsi Keunggulan', 'type' => 'textarea', 'group' => 'Keunggulan' ),
		'autoelite_whyus_1_title'             => array( 'label' => 'Judul Keunggulan 1', 'type' => 'text', 'group' => 'Keunggulan' ),
		'autoelite_whyus_1_desc'              => array( 'label' => 'Deskripsi Keunggulan 1', 'type' => 'textarea', 'group' => 'Keunggulan' ),
		'autoelite_whyus_2_title'             => array( 'label' => 'Judul Keunggulan 2', 'type' => 'text', 'group' => 'Keunggulan' ),
		'autoelite_whyus_2_desc'              => array( 'label' => 'Deskripsi Keunggulan 2', 'type' => 'textarea', 'group' => 'Keunggulan' ),
		'autoelite_whyus_3_title'             => array( 'label' => 'Judul Keunggulan 3', 'type' => 'text', 'group' => 'Keunggulan' ),
		'autoelite_whyus_3_desc'              => array( 'label' => 'Deskripsi Keunggulan 3', 'type' => 'textarea', 'group' => 'Keunggulan' ),

		// Statistik
		'autoelite_stat1_num'                 => array( 'label' => 'Angka Statistik 1', 'type' => 'text', 'group' => 'Statistik' ),
		'autoelite_stat1_lbl'                 => array( 'label' => 'Label Statistik 1', 'type' => 'text', 'group' => 'Statistik' ),
		'autoelite_stat2_num'                 => array( 'label' => 'Angka Statistik 2', 'type' => 'text', 'group' => 'Statistik' ),
		'autoelite_stat2_lbl'                 => array( 'label' => 'Label Statistik 2', 'type' => 'text', 'group' => 'Statistik' ),
		'autoelite_stat3_num'                 => array( 'label' => 'Angka Statistik 3', 'type' => 'text', 'group' => 'Statistik' ),
		'autoelite_stat3_lbl'                 => array( 'label' => 'Label Statistik 3', 'type' => 'text', 'group' => 'Statistik' ),
		'autoelite_stat4_num'                 => array( 'label' => 'Angka Statistik 4', 'type' => 'text', 'group' => 'Statistik' ),
		'autoelite_stat4_lbl'                 => array( 'label' => 'Label Statistik 4', 'type' => 'text', 'group' => 'Statistik' ),

		// Promo
		'autoelite_promo_sec_title'           => array( 'label' => 'Judul Section Promo', 'type' => 'text', 'group' => 'Promo' ),
		'autoelite_promo_subtitle'            => array( 'label' => 'Subjudul Section Promo', 'type' => 'textarea', 'group' => 'Promo' ),
		'autoelite_promo1_title'              => array( 'label' => 'Judul Kartu Promo 1', 'type' => 'text', 'group' => 'Promo' ),
		'autoelite_promo1_desc'               => array( 'label' => 'Deskripsi Kartu Promo 1', 'type' => 'textarea', 'group' => 'Promo' ),
		'autoelite_promo2_title'              => array( 'label' => 'Judul Kartu Promo 2', 'type' => 'text', 'group' => 'Promo' ),
		'autoelite_promo2_desc'               => array( 'label' => 'Deskripsi Kartu Promo 2', 'type' => 'textarea', 'group' => 'Promo' ),
		'autoelite_promo3_title'              => array( 'label' => 'Judul Kartu Promo 3', 'type' => 'text', 'group' => 'Promo' ),
		'autoelite_promo3_desc'               => array( 'label' => 'Deskripsi Kartu Promo 3', 'type' => 'textarea', 'group' => 'Promo' ),
		'autoelite_promo_btn_text'            => array( 'label' => 'Teks Tombol Promo', 'type' => 'text', 'group' => 'Promo' ),

		// Katalog & Merek
		'autoelite_catalog_title'             => array( 'label' => 'Judul Katalog Mobil', 'type' => 'text', 'group' => 'Katalog' ),
		'autoelite_catalog_desc'              => array( 'label' => 'Deskripsi Katalog Mobil', 'type' => 'textarea', 'group' => 'Katalog' ),
		'autoelite_catalog_btn_detail'        => array( 'label' => 'Teks Tombol Detail Mobil', 'type' => 'text', 'group' => 'Katalog' ),
		'autoelite_brands_title'              => array( 'label' => 'Judul Merek Eksklusif', 'type' => 'text', 'group' => 'Katalog' ),
		'autoelite_brands_desc'               => array( 'label' => 'Deskripsi Merek Eksklusif', 'type' => 'textarea', 'group' => 'Katalog' ),

		// Proses Pembelian
		'autoelite_process_title'             => array( 'label' => 'Judul Proses Pembelian', 'type' => 'text', 'group' => 'Proses' ),
		'autoelite_process_subtitle'          => array( 'label' => 'Subjudul Proses Pembelian', 'type' => 'textarea', 'group' => 'Proses' ),
		'autoelite_process_1_title'           => array( 'label' => 'Judul Langkah 1', 'type' => 'text', 'group' => 'Proses' ),
		'autoelite_process_1_desc'            => array( 'label' => 'Deskripsi Langkah 1', 'type' => 'textarea', 'group' => 'Proses' ),
		'autoelite_process_2_title'           => array( 'label' => 'Judul Langkah 2', 'type' => 'text', 'group' => 'Proses' ),
		'autoelite_process_2_desc'            => array( 'label' => 'Deskripsi Langkah 2', 'type' => 'textarea', 'group' => 'Proses' ),
		'autoelite_process_3_title'           => array( 'label' => 'Judul Langkah 3', 'type' => 'text', 'group' => 'Proses' ),
		'autoelite_process_3_desc'            => array( 'label' => 'Deskripsi Langkah 3', 'type' => 'textarea', 'group' => 'Proses' ),
		'autoelite_process_4_title'           => array( 'label' => 'Judul Langkah 4', 'type' => 'text', 'group' => 'Proses' ),
		'autoelite_process_4_desc'            => array( 'label' => 'Deskripsi Langkah 4', 'type' => 'textarea', 'group' => 'Proses' ),

		// Testimoni
		'autoelite_testi_title'               => array( 'label' => 'Judul Testimoni', 'type' => 'text', 'group' => 'Testimoni' ),
		'autoelite_testi_desc'                => array( 'label' => 'Deskripsi Testimoni', 'type' => 'textarea', 'group' => 'Testimoni' ),

		// Tentang Kami
		'autoelite_about_title'               => array( 'label' => 'Judul Tentang Kami', 'type' => 'text', 'group' => 'Tentang' ),
		'autoelite_about_subtitle'            => array( 'label' => 'Subjudul Tentang Kami', 'type' => 'textarea', 'group' => 'Tentang' ),
		'autoelite_about_story_title'         => array( 'label' => 'Judul Kisah Kami', 'type' => 'text', 'group' => 'Tentang' ),
		'autoelite_about_story_desc'          => array( 'label' => 'Deskripsi Kisah Kami', 'type' => 'textarea', 'group' => 'Tentang' ),
		'autoelite_about_vision_title'        => array( 'label' => 'Judul Visi', 'type' => 'text', 'group' => 'Tentang' ),
		'autoelite_about_vision_desc'         => array( 'label' => 'Deskripsi Visi', 'type' => 'textarea', 'group' => 'Tentang' ),
		'autoelite_about_mission_title'       => array( 'label' => 'Judul Misi', 'type' => 'text', 'group' => 'Tentang' ),
		'autoelite_about_mission_desc'        => array( 'label' => 'Deskripsi Misi', 'type' => 'textarea', 'group' => 'Tentang' ),
		'autoelite_about_image'               => array( 'label' => 'URL Foto Showroom Tentang Kami', 'type' => 'url', 'group' => 'Tentang' ),

		// Lokasi & Kontak
		'autoelite_location_title'            => array( 'label' => 'Judul Lokasi Showroom', 'type' => 'text', 'group' => 'Kontak' ),
		'autoelite_location_desc'             => array( 'label' => 'Deskripsi Lokasi Showroom', 'type' => 'textarea', 'group' => 'Kontak' ),
		'autoelite_location_box_title'        => array( 'label' => 'Nama Lokasi Showroom', 'type' => 'text', 'group' => 'Kontak' ),
		'autoelite_custom_address'            => array( 'label' => 'Alamat Peta Showroom', 'type' => 'textarea', 'group' => 'Kontak' ),
		'autoelite_dealer_address'            => array( 'label' => 'Alamat Dealer di Footer', 'type' => 'textarea', 'group' => 'Kontak' ),
		'autoelite_phone_number'              => array( 'label' => 'Nomor Telepon Hotline', 'type' => 'text', 'group' => 'Kontak' ),
		'autoelite_wa_number'                 => array( 'label' => 'Nomor WhatsApp Utama', 'type' => 'phone', 'group' => 'Kontak' ),
		'autoelite_wa_floating_number'        => array( 'label' => 'Nomor WhatsApp Floating', 'type' => 'phone', 'group' => 'Kontak' ),
		'autoelite_wa_message'                => array( 'label' => 'Pesan Default WhatsApp', 'type' => 'textarea', 'group' => 'Kontak' ),
		'autoelite_email_address'             => array( 'label' => 'Email Dealer', 'type' => 'email', 'group' => 'Kontak' ),
		'autoelite_business_hours'            => array( 'label' => 'Jam Operasional', 'type' => 'text', 'group' => 'Kontak' ),

		// FAQ
		'autoelite_faq_title'                 => array( 'label' => 'Judul FAQ', 'type' => 'text', 'group' => 'FAQ' ),
		'autoelite_faq_desc'                  => array( 'label' => 'Deskripsi FAQ', 'type' => 'textarea', 'group' => 'FAQ' ),
		'autoelite_faq1_q'                    => array( 'label' => 'FAQ 1 Pertanyaan', 'type' => 'text', 'group' => 'FAQ' ),
		'autoelite_faq1_a'                    => array( 'label' => 'FAQ 1 Jawaban', 'type' => 'textarea', 'group' => 'FAQ' ),
		'autoelite_faq2_q'                    => array( 'label' => 'FAQ 2 Pertanyaan', 'type' => 'text', 'group' => 'FAQ' ),
		'autoelite_faq2_a'                    => array( 'label' => 'FAQ 2 Jawaban', 'type' => 'textarea', 'group' => 'FAQ' ),
		'autoelite_faq3_q'                    => array( 'label' => 'FAQ 3 Pertanyaan', 'type' => 'text', 'group' => 'FAQ' ),
		'autoelite_faq3_a'                    => array( 'label' => 'FAQ 3 Jawaban', 'type' => 'textarea', 'group' => 'FAQ' ),
		'autoelite_faq4_q'                    => array( 'label' => 'FAQ 4 Pertanyaan', 'type' => 'text', 'group' => 'FAQ' ),
		'autoelite_faq4_a'                    => array( 'label' => 'FAQ 4 Jawaban', 'type' => 'textarea', 'group' => 'FAQ' ),
		'autoelite_faq5_q'                    => array( 'label' => 'FAQ 5 Pertanyaan', 'type' => 'text', 'group' => 'FAQ' ),
		'autoelite_faq5_a'                    => array( 'label' => 'FAQ 5 Jawaban', 'type' => 'textarea', 'group' => 'FAQ' ),

		// CTA Bawah & Footer
		'autoelite_cta_title'                 => array( 'label' => 'Judul CTA Bawah', 'type' => 'text', 'group' => 'CTA & Footer' ),
		'autoelite_cta_desc'                  => array( 'label' => 'Deskripsi CTA Bawah', 'type' => 'html_safe', 'group' => 'CTA & Footer' ),
		'autoelite_cta_primary_text'          => array( 'label' => 'Teks Tombol CTA Telepon', 'type' => 'text', 'group' => 'CTA & Footer' ),
		'autoelite_cta_wa_text'               => array( 'label' => 'Teks Tombol CTA WhatsApp', 'type' => 'text', 'group' => 'CTA & Footer' ),
		'autoelite_footer_desc'               => array( 'label' => 'Deskripsi Footer', 'type' => 'textarea', 'group' => 'CTA & Footer' ),
		'autoelite_footer_copyright'          => array( 'label' => 'Teks Copyright Footer', 'type' => 'text', 'group' => 'CTA & Footer' ),
		'autoelite_social_instagram'          => array( 'label' => 'URL Instagram', 'type' => 'url', 'group' => 'CTA & Footer' ),
		'autoelite_social_facebook'           => array( 'label' => 'URL Facebook', 'type' => 'url', 'group' => 'CTA & Footer' ),
		'autoelite_social_tiktok'             => array( 'label' => 'URL TikTok', 'type' => 'url', 'group' => 'CTA & Footer' ),
		'autoelite_social_youtube'            => array( 'label' => 'URL YouTube', 'type' => 'url', 'group' => 'CTA & Footer' ),
	);
}

/**
 * Sanitize a single theme_mod value according to its schema type.
 */
function autoelite_ai_sanitize_mod_value( $type, $value ) {
	$val = is_scalar( $value ) ? trim( (string) $value ) : '';

	switch ( $type ) {
		case 'hex':
			$hex = sanitize_hex_color( $val );
			return $hex ? $hex : null;

		case 'url':
			if ( '' === $val ) {
				return '';
			}
			$parsed = wp_parse_url( $val );
			$scheme = strtolower( $parsed['scheme'] ?? '' );
			if ( ! in_array( $scheme, array( 'http', 'https' ), true ) ) {
				return null;
			}
			return esc_url_raw( $val );

		case 'phone':
			$digits = preg_replace( '/[^0-9]/', '', $val );
			return '' !== $digits ? $digits : null;

		case 'email':
			$email = sanitize_email( $val );
			return '' !== $email ? $email : null;

		case 'html_safe':
			return wp_kses(
				$val,
				array(
					'br'     => array(),
					'strong' => array(),
					'em'     => array(),
				)
			);

		case 'textarea':
			return sanitize_textarea_field( $val );

		case 'text':
		default:
			return sanitize_text_field( $val );
	}
}

/**
 * Strictly sanitize AI-generated custom CSS before saving & rendering.
 */
function autoelite_ai_sanitize_custom_css( $css ) {
	$css = trim( (string) $css );
	if ( '' === $css ) {
		return '';
	}
	// Strip tags and dangerous CSS directives/expressions.
	$css = wp_strip_all_tags( $css );
	$css = preg_replace( '/@import\b[^;]*;?/i', '', $css );
	$css = preg_replace( '/expression\s*\(/i', '', $css );
	$css = preg_replace( '/javascript\s*:/i', '', $css );
	$css = preg_replace( '/behavior\s*:/i', '', $css );
	$css = preg_replace( '/url\s*\(\s*[\'"]?\s*data:/i', 'url(', $css );
	return trim( mb_substr( $css, 0, 8000 ) );
}

/**
 * Output AI Studio custom CSS in frontend wp_head.
 */
function autoelite_ai_output_custom_css() {
	$css = get_option( 'autoelite_ai_custom_css', '' );
	if ( ! empty( $css ) ) {
		echo "\n<style id=\"autoelite-ai-custom-css\">\n" . wp_strip_all_tags( $css ) . "\n</style>\n";
	}
}
add_action( 'wp_head', 'autoelite_ai_output_custom_css', 99 );

/**
 * Build compact current-site context for Gemini so it edits accurately.
 */
function autoelite_ai_build_site_context() {
	$allowed = autoelite_ai_get_allowed_theme_mods();
	$current = array();

	$priority_keys = array(
		'autoelite_primary_color',
		'autoelite_primary_hover',
		'autoelite_brand_title',
		'autoelite_hero_title',
		'autoelite_hero_desc',
		'autoelite_hero_btn1_text',
		'autoelite_hero_btn2_text',
		'autoelite_promo_sec_title',
		'autoelite_promo1_title',
		'autoelite_promo1_desc',
		'autoelite_promo2_title',
		'autoelite_promo2_desc',
		'autoelite_promo3_title',
		'autoelite_promo3_desc',
		'autoelite_catalog_title',
		'autoelite_about_title',
		'autoelite_location_box_title',
		'autoelite_dealer_address',
		'autoelite_phone_number',
		'autoelite_wa_number',
		'autoelite_email_address',
		'autoelite_business_hours',
		'autoelite_cta_title',
		'autoelite_footer_copyright',
	);

	foreach ( $priority_keys as $k ) {
		$val = get_theme_mod( $k, '' );
		if ( '' !== $val ) {
			$current[ $k ] = $val;
		}
	}

	// Include current published cars summary (up to 15) so AI can update existing cars by post_id.
	$cars = get_posts( array(
		'post_type'      => 'mobil',
		'post_status'    => 'publish',
		'posts_per_page' => 15,
		'orderby'        => 'date',
		'order'          => 'DESC',
	) );

	$car_list = array();
	foreach ( $cars as $car ) {
		$car_list[] = array(
			'post_id'     => $car->ID,
			'title'       => $car->post_title,
			'harga'       => get_post_meta( $car->ID, '_autoelite_harga', true ),
			'brand'       => get_post_meta( $car->ID, '_autoelite_brand', true ),
			'tahun'       => get_post_meta( $car->ID, '_autoelite_tahun', true ),
			'transmisi'   => get_post_meta( $car->ID, '_autoelite_transmisi', true ),
			'bahan_bakar' => get_post_meta( $car->ID, '_autoelite_bahan_bakar', true ),
			'badge'       => get_post_meta( $car->ID, '_autoelite_badge', true ),
		);
	}

	$key_catalog = array();
	foreach ( $allowed as $k => $meta ) {
		$key_catalog[] = $k . ' (' . $meta['group'] . ': ' . $meta['label'] . ', type=' . $meta['type'] . ')';
	}

	return array(
		'current_mods'   => $current,
		'current_css'    => get_option( 'autoelite_ai_custom_css', '' ),
		'existing_cars'  => $car_list,
		'allowed_schema' => $key_catalog,
	);
}

/**
 * Build the JSON schema enforced on Gemini API responses.
 */
function autoelite_ai_get_response_schema() {
	return array(
		'type'       => 'object',
		'properties' => array(
			'reply' => array(
				'type'        => 'string',
				'description' => 'Jawaban ramah, jelas, dan ringkas dalam bahasa Indonesia yang menjelaskan perubahan yang diusulkan atau menjawab pertanyaan pengguna.',
			),
			'theme_mods' => array(
				'type'        => 'array',
				'description' => 'Daftar perubahan setting tema WordPress dari allowlist. Kosongkan jika hanya menjawab pertanyaan.',
				'items'       => array(
					'type'       => 'object',
					'properties' => array(
						'key'   => array( 'type' => 'string', 'description' => 'Nama key persis dari allowlist autoelite_*' ),
						'value' => array( 'type' => 'string', 'description' => 'Nilai baru yang valid' ),
					),
					'required'   => array( 'key', 'value' ),
				),
			),
			'custom_css' => array(
				'type'        => 'string',
				'description' => 'CSS tambahan opsional (kosongkan jika tidak perlu mengubah gaya di luar theme_mods). Jangan masukkan tag <style>.',
			),
			'cars_to_create' => array(
				'type'        => 'array',
				'description' => 'Unit mobil baru untuk ditambahkan ke katalog CPT mobil jika diminta pengguna.',
				'items'       => array(
					'type'       => 'object',
					'properties' => array(
						'title'        => array( 'type' => 'string' ),
						'harga'        => array( 'type' => 'string' ),
						'brand'        => array( 'type' => 'string', 'description' => 'toyota|honda|mitsubishi|bmw|mercedes|suzuki|lainnya' ),
						'tahun'        => array( 'type' => 'string' ),
						'transmisi'    => array( 'type' => 'string', 'description' => 'Automatic|Manual|Triptonic' ),
						'bahan_bakar'  => array( 'type' => 'string', 'description' => 'Bensin|Diesel|Hybrid|Electric' ),
						'kilometer'    => array( 'type' => 'string' ),
						'konsumsi_bbm' => array( 'type' => 'string' ),
						'kategori'     => array( 'type' => 'string', 'description' => 'SUV|Sedan|MPV|Sport' ),
						'badge'        => array( 'type' => 'string', 'description' => 'Terlaris|Hemat|Premium|Eksklusif|Promo|' ),
						'excerpt'      => array( 'type' => 'string' ),
					),
					'required'   => array( 'title', 'harga', 'brand' ),
				),
			),
			'cars_to_update' => array(
				'type'        => 'array',
				'description' => 'Pembaruan unit mobil yang sudah ada berdasarkan post_id.',
				'items'       => array(
					'type'       => 'object',
					'properties' => array(
						'post_id'     => array( 'type' => 'integer' ),
						'title'       => array( 'type' => 'string' ),
						'harga'       => array( 'type' => 'string' ),
						'badge'       => array( 'type' => 'string' ),
						'tahun'       => array( 'type' => 'string' ),
						'transmisi'   => array( 'type' => 'string' ),
						'bahan_bakar' => array( 'type' => 'string' ),
					),
					'required'   => array( 'post_id' ),
				),
			),
		),
		'required' => array( 'reply', 'theme_mods', 'custom_css', 'cars_to_create', 'cars_to_update' ),
	);
}

/**
 * Call Google Gemini API (Interactions API v1 first, graceful fallback to generateContent v1beta).
 */
function autoelite_ai_call_gemini( $api_key, $model, $system_instruction, $user_message, $history = array(), $schema = null ) {
	$history_text = '';
	if ( ! empty( $history ) && is_array( $history ) ) {
		$recent = array_slice( $history, -6 );
		foreach ( $recent as $turn ) {
			$role = ( isset( $turn['role'] ) && 'assistant' === $turn['role'] ) ? 'Asisten' : 'Pemilik Website';
			$text = sanitize_textarea_field( (string) ( $turn['text'] ?? '' ) );
			if ( '' !== $text ) {
				$history_text .= $role . ': ' . mb_substr( $text, 0, 500 ) . "\n";
			}
		}
	}

	$combined_input = '' !== $history_text
		? "Riwayat percakapan singkat:\n" . $history_text . "\nPermintaan terbaru pemilik website:\n" . $user_message
		: $user_message;

	// 1. Primary: Gemini Interactions API (GA on v1)
	$interactions_payload = array(
		'model'              => $model,
		'system_instruction' => $system_instruction,
		'input'              => $combined_input,
		'store'              => false,
	);
	if ( is_array( $schema ) ) {
		$interactions_payload['response_format'] = array(
			'type'      => 'text',
			'mime_type' => 'application/json',
			'schema'    => $schema,
		);
	}

	$resp = wp_remote_post(
		'https://generativelanguage.googleapis.com/v1/interactions',
		array(
			'timeout' => 45,
			'headers' => array(
				'Content-Type'   => 'application/json',
				'x-goog-api-key' => $api_key,
				'Api-Revision'   => '2026-05-20',
			),
			'body'    => wp_json_encode( $interactions_payload ),
		)
	);

	if ( ! is_wp_error( $resp ) ) {
		$code = wp_remote_retrieve_response_code( $resp );
		$body = json_decode( wp_remote_retrieve_body( $resp ), true );

		if ( $code >= 200 && $code < 300 && is_array( $body ) ) {
			$extracted = autoelite_ai_extract_text_from_interaction( $body );
			if ( '' !== $extracted ) {
				return array(
					'ok'       => true,
					'text'     => $extracted,
					'endpoint' => 'v1/interactions',
				);
			}
		}

		// Auth errors (400 invalid key / 401 / 403) should surface directly without retrying fallback.
		if ( in_array( $code, array( 401, 403 ), true ) ) {
			$err_msg = $body['error']['message'] ?? 'API Key Gemini tidak valid atau tidak memiliki izin.';
			return array(
				'ok'    => false,
				'error' => $err_msg,
				'code'  => $code,
			);
		}
	}

	// 2. Fallback: Gemini generateContent REST API (v1beta) for older projects / custom model strings.
	$gc_payload = array(
		'systemInstruction' => array(
			'parts' => array(
				array( 'text' => $system_instruction ),
			),
		),
		'contents'          => array(
			array(
				'role'  => 'user',
				'parts' => array(
					array( 'text' => $combined_input ),
				),
			),
		),
		'generationConfig'  => array(
			'temperature' => 0.35,
		),
	);

	if ( is_array( $schema ) ) {
		$gc_payload['generationConfig']['responseMimeType'] = 'application/json';
		$gc_payload['generationConfig']['responseSchema']   = autoelite_ai_convert_schema_uppercase( $schema );
	}

	$gc_url  = 'https://generativelanguage.googleapis.com/v1beta/models/' . rawurlencode( $model ) . ':generateContent';
	$gc_resp = wp_remote_post(
		$gc_url,
		array(
			'timeout' => 45,
			'headers' => array(
				'Content-Type'   => 'application/json',
				'x-goog-api-key' => $api_key,
			),
			'body'    => wp_json_encode( $gc_payload ),
		)
	);

	if ( is_wp_error( $gc_resp ) ) {
		return array(
			'ok'    => false,
			'error' => 'Gagal terhubung ke server Google Gemini: ' . $gc_resp->get_error_message(),
			'code'  => 502,
		);
	}

	$gc_code = wp_remote_retrieve_response_code( $gc_resp );
	$gc_body = json_decode( wp_remote_retrieve_body( $gc_resp ), true );

	if ( $gc_code < 200 || $gc_code >= 300 || ! is_array( $gc_body ) ) {
		$err_msg = $gc_body['error']['message'] ?? ( 'Permintaan Gemini API gagal (HTTP ' . $gc_code . ').' );
		return array(
			'ok'    => false,
			'error' => $err_msg,
			'code'  => $gc_code,
		);
	}

	$text = '';
	if ( ! empty( $gc_body['candidates'][0]['content']['parts'] ) && is_array( $gc_body['candidates'][0]['content']['parts'] ) ) {
		foreach ( $gc_body['candidates'][0]['content']['parts'] as $part ) {
			if ( isset( $part['text'] ) && is_string( $part['text'] ) ) {
				$text .= $part['text'];
			}
		}
	}

	if ( '' === trim( $text ) ) {
		return array(
			'ok'    => false,
			'error' => 'Gemini tidak mengembalikan teks respons. Coba ulangi permintaan dengan lebih spesifik.',
			'code'  => 500,
		);
	}

	return array(
		'ok'       => true,
		'text'     => $text,
		'endpoint' => 'v1beta/generateContent',
	);
}

/**
 * Extract trailing model text from a Gemini Interactions API response object.
 */
function autoelite_ai_extract_text_from_interaction( $body ) {
	if ( ! empty( $body['output_text'] ) && is_string( $body['output_text'] ) ) {
		return $body['output_text'];
	}
	$collected = '';
	if ( ! empty( $body['steps'] ) && is_array( $body['steps'] ) ) {
		foreach ( $body['steps'] as $step ) {
			if ( isset( $step['type'] ) && 'model_output' === $step['type'] && ! empty( $step['content'] ) && is_array( $step['content'] ) ) {
				foreach ( $step['content'] as $chunk ) {
					if ( isset( $chunk['text'] ) && is_string( $chunk['text'] ) ) {
						$collected .= $chunk['text'];
					}
				}
			}
		}
	}
	if ( '' === $collected && ! empty( $body['outputs'] ) && is_array( $body['outputs'] ) ) {
		foreach ( $body['outputs'] as $out ) {
			if ( isset( $out['text'] ) && is_string( $out['text'] ) ) {
				$collected .= $out['text'];
			}
		}
	}
	return $collected;
}

/**
 * Convert JSON Schema lowercase types to OpenAPI uppercase types for v1beta generateContent.
 */
function autoelite_ai_convert_schema_uppercase( $node ) {
	if ( ! is_array( $node ) ) {
		return $node;
	}
	$out = array();
	foreach ( $node as $k => $v ) {
		if ( 'type' === $k && is_string( $v ) ) {
			$out[ $k ] = strtoupper( $v );
		} elseif ( is_array( $v ) ) {
			$out[ $k ] = autoelite_ai_convert_schema_uppercase( $v );
		} else {
			$out[ $k ] = $v;
		}
	}
	return $out;
}

/**
 * Parse and validate an AI JSON plan against the strict allowlist.
 */
function autoelite_ai_validate_plan( $raw_json_text ) {
	$clean = trim( (string) $raw_json_text );
	$clean = preg_replace( '/^```(?:json)?\s*/i', '', $clean );
	$clean = preg_replace( '/\s*```$/', '', $clean );

	$data = json_decode( $clean, true );
	if ( ! is_array( $data ) ) {
		return array(
			'reply'          => '' !== $clean ? $clean : 'Maaf, saya tidak dapat memproses format balasan AI. Silakan coba lagi.',
			'theme_mods'     => array(),
			'custom_css'     => '',
			'cars_to_create' => array(),
			'cars_to_update' => array(),
		);
	}

	$allowed        = autoelite_ai_get_allowed_theme_mods();
	$valid_mods     = array();
	$seen_keys      = array();

	if ( ! empty( $data['theme_mods'] ) && is_array( $data['theme_mods'] ) ) {
		foreach ( $data['theme_mods'] as $item ) {
			$key = isset( $item['key'] ) ? sanitize_key( $item['key'] ) : '';
			if ( '' === $key || ! isset( $allowed[ $key ] ) || isset( $seen_keys[ $key ] ) ) {
				continue;
			}
			$sanitized = autoelite_ai_sanitize_mod_value( $allowed[ $key ]['type'], $item['value'] ?? '' );
			if ( null === $sanitized ) {
				continue;
			}
			$seen_keys[ $key ] = true;
			$valid_mods[]      = array(
				'key'       => $key,
				'label'     => $allowed[ $key ]['label'],
				'group'     => $allowed[ $key ]['group'],
				'type'      => $allowed[ $key ]['type'],
				'old_value' => (string) get_theme_mod( $key, '' ),
				'value'     => $sanitized,
			);
		}
	}

	// Auto-sync primary_hover & text_accent if AI changed primary_color without specifying them.
	if ( isset( $seen_keys['autoelite_primary_color'] ) ) {
		$new_primary = '';
		foreach ( $valid_mods as $m ) {
			if ( 'autoelite_primary_color' === $m['key'] ) {
				$new_primary = $m['value'];
				break;
			}
		}
		if ( $new_primary && ! isset( $seen_keys['autoelite_primary_hover'] ) && function_exists( 'autoelite_adjust_hex_brightness' ) ) {
			$valid_mods[] = array(
				'key'       => 'autoelite_primary_hover',
				'label'     => $allowed['autoelite_primary_hover']['label'],
				'group'     => 'Warna',
				'type'      => 'hex',
				'old_value' => (string) get_theme_mod( 'autoelite_primary_hover', '' ),
				'value'     => autoelite_adjust_hex_brightness( $new_primary, -0.16 ),
			);
		}
		if ( $new_primary && ! isset( $seen_keys['autoelite_text_accent'] ) ) {
			$valid_mods[] = array(
				'key'       => 'autoelite_text_accent',
				'label'     => $allowed['autoelite_text_accent']['label'],
				'group'     => 'Warna',
				'type'      => 'hex',
				'old_value' => (string) get_theme_mod( 'autoelite_text_accent', '' ),
				'value'     => $new_primary,
			);
		}
	}

	$valid_css = '';
	if ( current_user_can( 'manage_options' ) && ! empty( $data['custom_css'] ) && is_string( $data['custom_css'] ) ) {
		$valid_css = autoelite_ai_sanitize_custom_css( $data['custom_css'] );
	}

	$valid_create = array();
	if ( ! empty( $data['cars_to_create'] ) && is_array( $data['cars_to_create'] ) ) {
		$allowed_brands = array( 'toyota', 'honda', 'mitsubishi', 'bmw', 'mercedes', 'suzuki', 'lainnya' );
		$allowed_trans  = array( 'Automatic', 'Manual', 'Triptonic' );
		$allowed_fuels  = array( 'Bensin', 'Diesel', 'Hybrid', 'Electric' );
		$allowed_badges = array( '', 'Terlaris', 'Hemat', 'Premium', 'Eksklusif', 'Promo' );

		foreach ( array_slice( $data['cars_to_create'], 0, 5 ) as $car ) {
			$title = sanitize_text_field( (string) ( $car['title'] ?? '' ) );
			$harga = sanitize_text_field( (string) ( $car['harga'] ?? '' ) );
			if ( '' === $title || '' === $harga ) {
				continue;
			}
			$brand = strtolower( sanitize_text_field( (string) ( $car['brand'] ?? 'lainnya' ) ) );
			if ( ! in_array( $brand, $allowed_brands, true ) ) {
				$brand = 'lainnya';
			}
			$trans = sanitize_text_field( (string) ( $car['transmisi'] ?? 'Automatic' ) );
			if ( ! in_array( $trans, $allowed_trans, true ) ) {
				$trans = 'Automatic';
			}
			$fuel = sanitize_text_field( (string) ( $car['bahan_bakar'] ?? 'Bensin' ) );
			if ( ! in_array( $fuel, $allowed_fuels, true ) ) {
				$fuel = 'Bensin';
			}
			$badge = sanitize_text_field( (string) ( $car['badge'] ?? '' ) );
			if ( ! in_array( $badge, $allowed_badges, true ) ) {
				$badge = '';
			}
			$valid_create[] = array(
				'title'        => $title,
				'harga'        => $harga,
				'brand'        => $brand,
				'tahun'        => sanitize_text_field( (string) ( $car['tahun'] ?? date( 'Y' ) ) ),
				'transmisi'    => $trans,
				'bahan_bakar'  => $fuel,
				'kilometer'    => sanitize_text_field( (string) ( $car['kilometer'] ?? '0 km (Baru)' ) ),
				'konsumsi_bbm' => sanitize_text_field( (string) ( $car['konsumsi_bbm'] ?? '12 km/liter' ) ),
				'kategori'     => sanitize_text_field( (string) ( $car['kategori'] ?? 'SUV' ) ),
				'badge'        => $badge,
				'excerpt'      => sanitize_textarea_field( (string) ( $car['excerpt'] ?? '' ) ),
			);
		}
	}

	$valid_update = array();
	if ( ! empty( $data['cars_to_update'] ) && is_array( $data['cars_to_update'] ) ) {
		foreach ( array_slice( $data['cars_to_update'], 0, 10 ) as $upd ) {
			$pid = intval( $upd['post_id'] ?? 0 );
			if ( $pid <= 0 || 'mobil' !== get_post_type( $pid ) ) {
				continue;
			}
			$entry = array(
				'post_id'       => $pid,
				'current_title' => get_the_title( $pid ),
			);
			foreach ( array( 'title', 'harga', 'badge', 'tahun', 'transmisi', 'bahan_bakar' ) as $f ) {
				if ( isset( $upd[ $f ] ) && '' !== trim( (string) $upd[ $f ] ) ) {
					$entry[ $f ] = sanitize_text_field( (string) $upd[ $f ] );
				}
			}
			if ( count( $entry ) > 2 ) {
				$valid_update[] = $entry;
			}
		}
	}

	return array(
		'reply'          => sanitize_textarea_field( (string) ( $data['reply'] ?? 'Perubahan berhasil disiapkan.' ) ),
		'theme_mods'     => $valid_mods,
		'custom_css'     => $valid_css,
		'cars_to_create' => $valid_create,
		'cars_to_update' => $valid_update,
	);
}

/**
 * Apply a validated AI change plan and record a rollback snapshot.
 */
function autoelite_ai_apply_plan( $plan, $summary_label = '' ) {
	$allowed = autoelite_ai_get_allowed_theme_mods();

	$snapshot = array(
		'id'              => 'snap_' . wp_generate_password( 8, false ),
		'timestamp'       => current_time( 'mysql' ),
		'summary'         => sanitize_text_field( $summary_label ?: 'Perubahan AI Studio' ),
		'user'            => wp_get_current_user()->display_name ?: 'Admin',
		'prev_mods'       => array(),
		'had_css'         => false,
		'prev_css'        => '',
		'created_car_ids' => array(),
		'updated_cars'    => array(),
	);

	$applied_count = 0;

	// 1. Apply theme_mods
	if ( ! empty( $plan['theme_mods'] ) && is_array( $plan['theme_mods'] ) ) {
		foreach ( $plan['theme_mods'] as $item ) {
			$key = sanitize_key( $item['key'] ?? '' );
			if ( '' === $key || ! isset( $allowed[ $key ] ) ) {
				continue;
			}
			$sanitized = autoelite_ai_sanitize_mod_value( $allowed[ $key ]['type'], $item['value'] ?? '' );
			if ( null === $sanitized ) {
				continue;
			}
			$sentinel = '__AE_UNSET__';
			$old_val  = get_theme_mod( $key, $sentinel );
			$snapshot['prev_mods'][ $key ] = $old_val;
			set_theme_mod( $key, $sanitized );
			$applied_count++;
		}
	}

	// 2. Apply custom CSS if provided (strictly Administrator only)
	if ( current_user_can( 'manage_options' ) && isset( $plan['custom_css'] ) && '' !== trim( (string) $plan['custom_css'] ) ) {
		$snapshot['had_css']  = true;
		$snapshot['prev_css'] = (string) get_option( 'autoelite_ai_custom_css', '' );
		$new_css              = autoelite_ai_sanitize_custom_css( $plan['custom_css'] );
		$merged_css           = '' !== $snapshot['prev_css'] ? ( $snapshot['prev_css'] . "\n\n" . $new_css ) : $new_css;
		update_option( 'autoelite_ai_custom_css', autoelite_ai_sanitize_custom_css( $merged_css ), false );
		$applied_count++;
	}

	// 3. Create new cars
	if ( ! empty( $plan['cars_to_create'] ) && is_array( $plan['cars_to_create'] ) && current_user_can( 'edit_posts' ) ) {
		foreach ( $plan['cars_to_create'] as $car ) {
			$title = sanitize_text_field( (string) ( $car['title'] ?? '' ) );
			if ( '' === $title ) {
				continue;
			}
			$post_id = wp_insert_post( array(
				'post_title'   => $title,
				'post_excerpt' => sanitize_textarea_field( (string) ( $car['excerpt'] ?? '' ) ),
				'post_content' => sanitize_textarea_field( (string) ( $car['excerpt'] ?? ( $title . ' tersedia di showroom kami dengan inspeksi menyeluruh dan garansi resmi.' ) ) ),
				'post_status'  => 'publish',
				'post_type'    => 'mobil',
				'post_author'  => get_current_user_id(),
			) );
			if ( $post_id && ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, '_autoelite_harga', sanitize_text_field( (string) ( $car['harga'] ?? 'Hubungi Kami' ) ) );
				update_post_meta( $post_id, '_autoelite_brand', sanitize_text_field( (string) ( $car['brand'] ?? 'lainnya' ) ) );
				update_post_meta( $post_id, '_autoelite_tahun', sanitize_text_field( (string) ( $car['tahun'] ?? date( 'Y' ) ) ) );
				update_post_meta( $post_id, '_autoelite_transmisi', sanitize_text_field( (string) ( $car['transmisi'] ?? 'Automatic' ) ) );
				update_post_meta( $post_id, '_autoelite_bahan_bakar', sanitize_text_field( (string) ( $car['bahan_bakar'] ?? 'Bensin' ) ) );
				update_post_meta( $post_id, '_autoelite_kilometer', sanitize_text_field( (string) ( $car['kilometer'] ?? '0 km' ) ) );
				update_post_meta( $post_id, '_autoelite_konsumsi_bbm', sanitize_text_field( (string) ( $car['konsumsi_bbm'] ?? '-' ) ) );
				update_post_meta( $post_id, '_autoelite_badge', sanitize_text_field( (string) ( $car['badge'] ?? '' ) ) );
				update_post_meta( $post_id, '_autoelite_rating', '5' );
				update_post_meta( $post_id, '_autoelite_image_url', 'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=800&q=80' );

				if ( ! empty( $car['kategori'] ) ) {
					$cat = sanitize_text_field( (string) $car['kategori'] );
					if ( ! term_exists( $cat, 'kategori_mobil' ) ) {
						wp_insert_term( $cat, 'kategori_mobil' );
					}
					wp_set_object_terms( $post_id, $cat, 'kategori_mobil' );
				}

				$snapshot['created_car_ids'][] = $post_id;
				$applied_count++;
			}
		}
	}

	// 4. Update existing cars
	if ( ! empty( $plan['cars_to_update'] ) && is_array( $plan['cars_to_update'] ) && current_user_can( 'edit_posts' ) ) {
		$meta_map = array(
			'harga'       => '_autoelite_harga',
			'badge'       => '_autoelite_badge',
			'tahun'       => '_autoelite_tahun',
			'transmisi'   => '_autoelite_transmisi',
			'bahan_bakar' => '_autoelite_bahan_bakar',
		);
		foreach ( $plan['cars_to_update'] as $upd ) {
			$pid = intval( $upd['post_id'] ?? 0 );
			if ( $pid <= 0 || 'mobil' !== get_post_type( $pid ) || ! current_user_can( 'edit_post', $pid ) ) {
				continue;
			}
			$prev_car = array(
				'post_id' => $pid,
				'title'   => get_the_title( $pid ),
				'meta'    => array(),
			);
			foreach ( $meta_map as $field => $meta_key ) {
				$prev_car['meta'][ $meta_key ] = get_post_meta( $pid, $meta_key, true );
			}
			$snapshot['updated_cars'][] = $prev_car;

			if ( ! empty( $upd['title'] ) ) {
				wp_update_post( array(
					'ID'         => $pid,
					'post_title' => sanitize_text_field( (string) $upd['title'] ),
				) );
			}
			foreach ( $meta_map as $field => $meta_key ) {
				if ( isset( $upd[ $field ] ) ) {
					update_post_meta( $pid, $meta_key, sanitize_text_field( (string) $upd[ $field ] ) );
				}
			}
			$applied_count++;
		}
	}

	if ( $applied_count > 0 ) {
		$history = get_option( 'autoelite_ai_history', array() );
		if ( ! is_array( $history ) ) {
			$history = array();
		}
		array_unshift( $history, $snapshot );
		$history = array_slice( $history, 0, 15 );
		update_option( 'autoelite_ai_history', $history, false );
		do_action( 'autoelite_ai_studio_applied' );
	}

	return array(
		'applied_count' => $applied_count,
		'snapshot_id'   => $applied_count > 0 ? $snapshot['id'] : '',
	);
}

/**
 * Rollback a saved snapshot by ID (or the latest snapshot if ID empty).
 */
function autoelite_ai_rollback_snapshot( $snapshot_id = '' ) {
	$history = get_option( 'autoelite_ai_history', array() );
	if ( ! is_array( $history ) || empty( $history ) ) {
		return new WP_Error( 'no_history', 'Belum ada riwayat perubahan AI yang bisa dikembalikan.' );
	}

	$target_idx = -1;
	if ( '' === $snapshot_id ) {
		$target_idx = 0;
	} else {
		foreach ( $history as $idx => $item ) {
			if ( isset( $item['id'] ) && $item['id'] === $snapshot_id ) {
				$target_idx = $idx;
				break;
			}
		}
	}

	if ( $target_idx < 0 ) {
		return new WP_Error( 'not_found', 'Snapshot perubahan tidak ditemukan.' );
	}

	$snap = $history[ $target_idx ];

	if ( ! empty( $snap['prev_mods'] ) && is_array( $snap['prev_mods'] ) ) {
		foreach ( $snap['prev_mods'] as $key => $old_val ) {
			if ( '__AE_UNSET__' === $old_val ) {
				remove_theme_mod( $key );
			} else {
				set_theme_mod( $key, $old_val );
			}
		}
	}

	if ( ! empty( $snap['had_css'] ) && current_user_can( 'manage_options' ) ) {
		update_option( 'autoelite_ai_custom_css', (string) ( $snap['prev_css'] ?? '' ), false );
	}

	if ( ! empty( $snap['created_car_ids'] ) && is_array( $snap['created_car_ids'] ) ) {
		foreach ( $snap['created_car_ids'] as $pid ) {
			if ( 'mobil' === get_post_type( intval( $pid ) ) && current_user_can( 'delete_post', intval( $pid ) ) ) {
				wp_trash_post( intval( $pid ) );
			}
		}
	}

	if ( ! empty( $snap['updated_cars'] ) && is_array( $snap['updated_cars'] ) ) {
		foreach ( $snap['updated_cars'] as $prev ) {
			$pid = intval( $prev['post_id'] ?? 0 );
			if ( $pid > 0 && 'mobil' === get_post_type( $pid ) && current_user_can( 'edit_post', $pid ) ) {
				if ( isset( $prev['title'] ) ) {
					wp_update_post( array( 'ID' => $pid, 'post_title' => $prev['title'] ) );
				}
				if ( ! empty( $prev['meta'] ) && is_array( $prev['meta'] ) ) {
					foreach ( $prev['meta'] as $mk => $mv ) {
						update_post_meta( $pid, $mk, $mv );
					}
				}
			}
		}
	}

	array_splice( $history, $target_idx, 1 );
	update_option( 'autoelite_ai_history', $history, false );
	do_action( 'autoelite_ai_studio_applied' );

	return array(
		'restored_summary' => $snap['summary'] ?? 'Perubahan sebelumnya',
		'remaining_count'  => count( $history ),
	);
}

/**
 * Format rollback history list for UI response (safe metadata only).
 */
function autoelite_ai_get_history_summary() {
	$history = get_option( 'autoelite_ai_history', array() );
	if ( ! is_array( $history ) ) {
		return array();
	}
	$list = array();
	foreach ( $history as $snap ) {
		$count = count( $snap['prev_mods'] ?? array() )
			+ ( ! empty( $snap['had_css'] ) ? 1 : 0 )
			+ count( $snap['created_car_ids'] ?? array() )
			+ count( $snap['updated_cars'] ?? array() );
		$list[] = array(
			'id'        => $snap['id'] ?? '',
			'timestamp' => $snap['timestamp'] ?? '',
			'summary'   => $snap['summary'] ?? 'Perubahan AI',
			'user'      => $snap['user'] ?? 'Admin',
			'count'     => $count,
		);
	}
	return $list;
}

/* ============================================================================
 * AJAX HANDLERS (Authenticated Admin / Editor ONLY — ZERO nopriv hooks!)
 * ============================================================================ */

function autoelite_ai_ajax_save_settings() {
	check_ajax_referer( 'autoelite_ai_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Hanya Administrator yang dapat mengubah API Key Gemini.' ), 403 );
	}

	$model = isset( $_POST['model'] ) ? sanitize_text_field( wp_unslash( $_POST['model'] ) ) : 'gemini-4-hydrogen';
	if ( ! preg_match( '/^[a-zA-Z0-9._-]+$/', $model ) ) {
		wp_send_json_error( array( 'message' => 'Format nama model Gemini tidak valid.' ), 400 );
	}
	update_option( 'autoelite_gemini_model', $model, false );

	if ( ! autoelite_ai_is_key_from_constant() && isset( $_POST['api_key'] ) ) {
		$raw_key = trim( sanitize_text_field( wp_unslash( $_POST['api_key'] ) ) );
		if ( '__CLEAR__' === $raw_key ) {
			delete_option( 'autoelite_gemini_api_key' );
		} elseif ( '' !== $raw_key ) {
			if ( strlen( $raw_key ) < 16 ) {
				wp_send_json_error( array( 'message' => 'API Key terlalu pendek. Salin API Key lengkap dari Google AI Studio.' ), 400 );
			}
			update_option( 'autoelite_gemini_api_key', $raw_key, false );
		}
	}

	wp_send_json_success( array(
		'message'       => 'Pengaturan Gemini API berhasil disimpan.',
		'has_key'       => '' !== autoelite_ai_get_api_key(),
		'masked_key'    => autoelite_ai_get_masked_key(),
		'model'         => autoelite_ai_get_model(),
		'from_constant' => autoelite_ai_is_key_from_constant(),
	) );
}
add_action( 'wp_ajax_autoelite_ai_save_settings', 'autoelite_ai_ajax_save_settings' );

function autoelite_ai_ajax_test_connection() {
	check_ajax_referer( 'autoelite_ai_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Hanya Administrator yang dapat menguji koneksi API.' ), 403 );
	}

	$api_key = autoelite_ai_get_api_key();
	if ( '' === $api_key ) {
		wp_send_json_error( array( 'message' => 'API Key Gemini belum diisi. Simpan API Key Anda terlebih dahulu.' ), 400 );
	}

	$model = autoelite_ai_get_model();
	$res   = autoelite_ai_call_gemini(
		$api_key,
		$model,
		'Balas singkat dalam 1 kalimat bahasa Indonesia bahwa koneksi aktif.',
		'Halo, uji koneksi AutoElite AI Studio.'
	);

	if ( empty( $res['ok'] ) ) {
		wp_send_json_error( array(
			'message' => $res['error'] ?? 'Koneksi ke Gemini API gagal.',
		), 400 );
	}

	wp_send_json_success( array(
		'message'  => 'Koneksi Gemini API berhasil! Model ' . $model . ' aktif (' . ( $res['endpoint'] ?? 'REST' ) . ').',
		'reply'    => wp_strip_all_tags( $res['text'] ),
		'endpoint' => $res['endpoint'] ?? '',
	) );
}
add_action( 'wp_ajax_autoelite_ai_test_connection', 'autoelite_ai_ajax_test_connection' );

function autoelite_ai_ajax_chat() {
	check_ajax_referer( 'autoelite_ai_nonce', 'nonce' );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( array( 'message' => 'Anda tidak memiliki izin untuk mengubah tampilan website.' ), 403 );
	}

	$api_key    = autoelite_ai_get_api_key();
	$can_manage = current_user_can( 'manage_options' );
	if ( '' === $api_key ) {
		$empty_msg = $can_manage
			? 'API Key Gemini belum diatur. Klik tombol "Pengaturan Gemini API" di kanan atas untuk memasukkan API Key dari Google AI Studio.'
			: 'API Key Gemini belum diatur oleh Administrator. Hubungi Administrator showroom untuk mengaktifkan AI Studio.';
		wp_send_json_error( array(
			'message'     => $empty_msg,
			'needs_setup' => $can_manage,
		), 400 );
	}

	$prompt = isset( $_POST['prompt'] ) ? trim( sanitize_textarea_field( wp_unslash( $_POST['prompt'] ) ) ) : '';
	if ( '' === $prompt ) {
		wp_send_json_error( array( 'message' => 'Tuliskan instruksi perubahan tampilan yang Anda inginkan.' ), 400 );
	}
	$prompt = mb_substr( $prompt, 0, 2000 );

	$auto_apply = ! empty( $_POST['auto_apply'] ) && '1' === (string) $_POST['auto_apply'];
	$history    = array();
	if ( ! empty( $_POST['history'] ) ) {
		$decoded = json_decode( wp_unslash( $_POST['history'] ), true );
		if ( is_array( $decoded ) ) {
			$history = $decoded;
		}
	}

	$css_rule = $can_manage
		? "4. Gunakan `custom_css` HANYA jika pengguna meminta perubahan gaya visual yang tidak dicakup `theme_mods` (misalnya ukuran font, radius sudut, menyembunyikan elemen tertentu, warna latar spesifik). Kosongkan string `custom_css` jika tidak diperlukan.\n"
		: "4. Pengguna saat ini berstatus Editor (bukan Administrator): SELALU kosongkan string `custom_css` dan hanya ubah `theme_mods` atau katalog mobil.\n";

	$context = autoelite_ai_build_site_context();
	$system_instruction =
		"Kamu adalah AutoElite AI Studio, asisten desain dan konten profesional untuk pemilik website dealer mobil WordPress tema 006-AutoElite.\n"
		. "Tugasmu membantu pengelola website mengubah tampilan (warna, teks, promo, kontak, FAQ, Tentang Kami) atau mengelola katalog unit mobil tanpa perlu menghubungi jasa pembuatan website.\n\n"
		. "ATURAN WAJIB:\n"
		. "1. Selalu jawab dengan bahasa Indonesia yang sopan, ringkas, jelas, dan membantu.\n"
		. "2. Hanya gunakan key yang ada di daftar ALLOWLIST berikut untuk array `theme_mods`. Jangan pernah mengarang key baru.\n"
		. "3. Jika mengubah warna tema, gunakan kode HEX 6 digit yang elegan dan kontras baik (contoh: #c8962e, #1d4ed8, #047857, #be123c, #6d28d9) pada `autoelite_primary_color`.\n"
		. $css_rule
		. "5. Jika pengguna meminta menambah unit mobil baru, isi `cars_to_create`. Jika mengubah harga/judul/badge mobil yang sudah ada, gunakan `post_id` dari daftar mobil saat ini ke `cars_to_update`.\n"
		. "6. Jika pengguna hanya bertanya atau berdiskusi tanpa meminta perubahan, kosongkan `theme_mods`, `custom_css`, `cars_to_create`, dan `cars_to_update`.\n\n"
		. "SETTING WEBSITE SAAT INI (JSON):\n" . wp_json_encode( $context['current_mods'] ) . "\n\n"
		. "UNIT MOBIL YANG ADA SAAT INI (JSON):\n" . wp_json_encode( $context['existing_cars'] ) . "\n\n"
		. "ALLOWLIST KEY YANG DIIZINKAN:\n- " . implode( "\n- ", $context['allowed_schema'] );

	$model  = autoelite_ai_get_model();
	$schema = autoelite_ai_get_response_schema();
	$res    = autoelite_ai_call_gemini( $api_key, $model, $system_instruction, $prompt, $history, $schema );

	if ( empty( $res['ok'] ) ) {
		wp_send_json_error( array(
			'message' => $res['error'] ?? 'Gagal memanggil Gemini API.',
		), 500 );
	}

	$plan = autoelite_ai_validate_plan( $res['text'] );
	$total_changes = count( $plan['theme_mods'] )
		+ ( '' !== $plan['custom_css'] ? 1 : 0 )
		+ count( $plan['cars_to_create'] )
		+ count( $plan['cars_to_update'] );

	$applied_info = null;
	if ( $auto_apply && $total_changes > 0 ) {
		$applied_info = autoelite_ai_apply_plan( $plan, mb_substr( $prompt, 0, 80 ) );
	}

	wp_send_json_success( array(
		'reply'         => $plan['reply'],
		'plan'          => $plan,
		'total_changes' => $total_changes,
		'auto_applied'  => (bool) $applied_info,
		'applied_info'  => $applied_info,
		'history'       => autoelite_ai_get_history_summary(),
		'endpoint'      => $res['endpoint'] ?? '',
	) );
}
add_action( 'wp_ajax_autoelite_ai_chat', 'autoelite_ai_ajax_chat' );

function autoelite_ai_ajax_apply_plan() {
	check_ajax_referer( 'autoelite_ai_nonce', 'nonce' );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( array( 'message' => 'Anda tidak memiliki izin untuk menerapkan perubahan.' ), 403 );
	}

	$raw_plan = isset( $_POST['plan'] ) ? json_decode( wp_unslash( $_POST['plan'] ), true ) : null;
	$summary  = isset( $_POST['summary'] ) ? sanitize_text_field( wp_unslash( $_POST['summary'] ) ) : 'Perubahan AI Studio';

	if ( ! is_array( $raw_plan ) ) {
		wp_send_json_error( array( 'message' => 'Data perubahan tidak valid.' ), 400 );
	}

	$result = autoelite_ai_apply_plan( $raw_plan, $summary );
	if ( empty( $result['applied_count'] ) ) {
		wp_send_json_error( array( 'message' => 'Tidak ada perubahan valid yang dapat diterapkan.' ), 400 );
	}

	wp_send_json_success( array(
		'message'       => 'Berhasil menerapkan ' . $result['applied_count'] . ' perubahan ke website live.',
		'applied_count' => $result['applied_count'],
		'snapshot_id'   => $result['snapshot_id'],
		'history'       => autoelite_ai_get_history_summary(),
	) );
}
add_action( 'wp_ajax_autoelite_ai_apply_plan', 'autoelite_ai_ajax_apply_plan' );

function autoelite_ai_ajax_rollback() {
	check_ajax_referer( 'autoelite_ai_nonce', 'nonce' );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_send_json_error( array( 'message' => 'Anda tidak memiliki izin untuk mengembalikan perubahan.' ), 403 );
	}

	$snap_id = isset( $_POST['snapshot_id'] ) ? sanitize_text_field( wp_unslash( $_POST['snapshot_id'] ) ) : '';
	$res     = autoelite_ai_rollback_snapshot( $snap_id );

	if ( is_wp_error( $res ) ) {
		wp_send_json_error( array( 'message' => $res->get_error_message() ), 400 );
	}

	wp_send_json_success( array(
		'message' => 'Tampilan berhasil dikembalikan sebelum: "' . $res['restored_summary'] . '".',
		'history' => autoelite_ai_get_history_summary(),
	) );
}
add_action( 'wp_ajax_autoelite_ai_rollback', 'autoelite_ai_ajax_rollback' );

function autoelite_ai_ajax_clear_css() {
	check_ajax_referer( 'autoelite_ai_nonce', 'nonce' );

	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Hanya Administrator yang dapat mengelola atau menghapus Custom CSS AI.' ), 403 );
	}

	delete_option( 'autoelite_ai_custom_css' );
	wp_send_json_success( array( 'message' => 'Custom CSS AI berhasil dibersihkan.' ) );
}
add_action( 'wp_ajax_autoelite_ai_clear_css', 'autoelite_ai_ajax_clear_css' );

/* ============================================================================
 * WP ADMIN MENU, ADMIN BAR, ASSETS & FRONTEND ADMIN-ONLY DRAWER
 * ============================================================================ */

function autoelite_ai_register_admin_menu() {
	add_menu_page(
		__( 'AutoElite AI Studio', 'autoelite' ),
		__( 'AI Studio', 'autoelite' ),
		'edit_theme_options',
		'autoelite-ai-studio',
		'autoelite_ai_render_admin_page',
		'dashicons-superhero-alt',
		3
	);
}
add_action( 'admin_menu', 'autoelite_ai_register_admin_menu' );

function autoelite_ai_add_admin_bar_button( $wp_admin_bar ) {
	if ( ! is_user_logged_in() || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$wp_admin_bar->add_node( array(
		'id'    => 'autoelite-ai-studio-bar',
		'title' => '<span class="ab-icon dashicons dashicons-superhero-alt"></span> ' . __( 'Edit dengan AI', 'autoelite' ),
		'href'  => is_admin() ? admin_url( 'admin.php?page=autoelite-ai-studio' ) : '#autoelite-ai-drawer',
		'meta'  => array(
			'title' => __( 'Ubah tampilan & konten website menggunakan Gemini AI', 'autoelite' ),
			'class' => is_admin() ? 'autoelite-ai-bar-link' : 'autoelite-ai-bar-trigger',
		),
	) );
}
add_action( 'admin_bar_menu', 'autoelite_ai_add_admin_bar_button', 85 );

function autoelite_ai_get_js_config() {
	$can_manage = current_user_can( 'manage_options' );
	return array(
		'ajax_url'      => admin_url( 'admin-ajax.php' ),
		'nonce'         => wp_create_nonce( 'autoelite_ai_nonce' ),
		'home_url'      => home_url( '/' ),
		'studio_url'    => admin_url( 'admin.php?page=autoelite-ai-studio' ),
		'has_key'       => '' !== autoelite_ai_get_api_key(),
		'masked_key'    => $can_manage ? autoelite_ai_get_masked_key() : '',
		'from_constant' => $can_manage ? autoelite_ai_is_key_from_constant() : false,
		'model'         => autoelite_ai_get_model(),
		'models'        => autoelite_ai_get_supported_models(),
		'can_manage'    => $can_manage,
		'role'          => $can_manage ? 'admin' : 'editor',
		'history'       => autoelite_ai_get_history_summary(),
		'has_css'       => $can_manage && '' !== trim( (string) get_option( 'autoelite_ai_custom_css', '' ) ),
	);
}

function autoelite_ai_enqueue_admin_assets( $hook_suffix ) {
	if ( 'toplevel_page_autoelite-ai-studio' !== $hook_suffix ) {
		return;
	}
	wp_enqueue_style(
		'autoelite-ai-css',
		get_template_directory_uri() . '/css/admin-ai.css',
		array( 'dashicons' ),
		'1.0.0'
	);
	wp_enqueue_script(
		'autoelite-ai-js',
		get_template_directory_uri() . '/js/admin-ai.js',
		array(),
		'1.0.0',
		true
	);
	wp_localize_script( 'autoelite-ai-js', 'autoelite_ai_cfg', autoelite_ai_get_js_config() );
}
add_action( 'admin_enqueue_scripts', 'autoelite_ai_enqueue_admin_assets' );

/**
 * Enqueue lightweight AI slide-over drawer ONLY for logged-in admins/editors on frontend.
 */
function autoelite_ai_enqueue_frontend_admin_assets() {
	if ( is_admin() || ! is_user_logged_in() || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	wp_enqueue_style(
		'autoelite-ai-css',
		get_template_directory_uri() . '/css/admin-ai.css',
		array( 'dashicons' ),
		'1.0.0'
	);
	wp_enqueue_script(
		'autoelite-ai-js',
		get_template_directory_uri() . '/js/admin-ai.js',
		array(),
		'1.0.0',
		true
	);
	wp_localize_script( 'autoelite-ai-js', 'autoelite_ai_cfg', autoelite_ai_get_js_config() );
}
// Frontend floating AI button intentionally kept disabled so public site stays 100% clean; AI Studio lives strictly inside /wp-admin.

/**
 * Render the Admin-only slide-over AI Editor Drawer on frontend pages.
 */
function autoelite_ai_render_frontend_drawer() {
	if ( is_admin() || ! is_user_logged_in() || ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$has_key = '' !== autoelite_ai_get_api_key();
	?>
	<div id="ae-ai-frontend-root" class="ae-ai-frontend-root">
		<button type="button" id="ae-ai-fab" class="ae-ai-fab" aria-label="Buka Asisten AI Edit Website" aria-expanded="false" aria-controls="ae-ai-drawer">
			<span class="dashicons dashicons-superhero-alt" aria-hidden="true"></span>
			<span>Edit dengan AI</span>
		</button>

		<div id="ae-ai-drawer-backdrop" class="ae-ai-drawer-backdrop" hidden></div>
		<aside id="ae-ai-drawer" class="ae-ai-drawer" role="dialog" aria-modal="true" aria-labelledby="ae-ai-drawer-title" hidden>
			<div class="ae-ai-drawer-header">
				<div class="ae-ai-drawer-brand">
					<span class="dashicons dashicons-superhero-alt" aria-hidden="true"></span>
					<div>
						<h2 id="ae-ai-drawer-title">AutoElite AI Editor</h2>
						<span class="ae-ai-status-pill <?php echo $has_key ? 'is-ready' : 'is-warn'; ?>" id="ae-ai-status-badge">
							<?php echo $has_key ? 'Gemini Aktif' : 'API Key Belum Diatur'; ?>
						</span>
					</div>
				</div>
				<div class="ae-ai-drawer-header-actions">
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=autoelite-ai-studio' ) ); ?>" class="ae-ai-icon-btn" title="Buka AI Studio Penuh">
						<span class="dashicons dashicons-external" aria-hidden="true"></span>
					</a>
					<button type="button" id="ae-ai-drawer-close" class="ae-ai-icon-btn" aria-label="Tutup panel AI">
						<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
					</button>
				</div>
			</div>

			<?php if ( ! $has_key ) : ?>
				<div class="ae-ai-setup-banner">
					<p>Hubungkan <strong>Gemini API Key</strong> Anda untuk mulai mengubah tampilan &amp; teks website langsung lewat chat.</p>
					<a href="<?php echo esc_url( admin_url( 'admin.php?page=autoelite-ai-studio#settings' ) ); ?>" class="ae-ai-btn ae-ai-btn-primary">Atur Gemini API Key</a>
				</div>
			<?php endif; ?>

			<div class="ae-ai-chat-messages" id="ae-ai-messages" aria-live="polite"></div>

			<div class="ae-ai-quick-prompts" id="ae-ai-quick-prompts">
				<button type="button" class="ae-ai-chip" data-prompt="Ubah warna tema utama menjadi biru elegan (#1d4ed8) agar terlihat modern">Warna Biru Elegan</button>
				<button type="button" class="ae-ai-chip" data-prompt="Ganti judul hero menjadi lebih mewah dan ubah tombol utamanya jadi Lihat Koleksi VIP">Segarkan Judul Hero</button>
				<button type="button" class="ae-ai-chip" data-prompt="Perbarui promo menjadi Diskon Akhir Tahun Rp 30 Juta dan Gratis Servis 3 Tahun">Update Promo</button>
			</div>

			<form id="ae-ai-chat-form" class="ae-ai-composer">
				<div class="ae-ai-composer-options">
					<label class="ae-ai-toggle">
						<input type="checkbox" id="ae-ai-auto-apply" />
						<span>Terapkan otomatis</span>
					</label>
					<button type="button" id="ae-ai-undo-quick" class="ae-ai-text-btn" title="Batalkan perubahan AI terakhir">
						<span class="dashicons dashicons-undo" aria-hidden="true"></span> Undo Terakhir
					</button>
				</div>
				<div class="ae-ai-input-row">
					<textarea id="ae-ai-input" rows="2" placeholder="Contoh: Ubah warna tombol ke hijau emerald dan ganti nomor WA jadi 6281299998888..." required></textarea>
					<button type="submit" id="ae-ai-send-btn" class="ae-ai-btn ae-ai-btn-primary" aria-label="Kirim instruksi ke AI">
						<span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span>
					</button>
				</div>
			</form>
		</aside>
	</div>
	<?php
}
// Frontend AI drawer intentionally kept disabled; access AutoElite AI Studio cleanly via /wp-admin/admin.php?page=autoelite-ai-studio.

/**
 * Render the full split-screen AutoElite AI Studio page inside WP Admin.
 */
function autoelite_ai_render_admin_page() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Anda tidak memiliki izin untuk mengakses halaman ini.', 'autoelite' ) );
	}

	$has_key       = '' !== autoelite_ai_get_api_key();
	$masked_key    = autoelite_ai_get_masked_key();
	$from_constant = autoelite_ai_is_key_from_constant();
	$current_model = autoelite_ai_get_model();
	$models        = autoelite_ai_get_supported_models();
	$can_manage    = current_user_can( 'manage_options' );
	?>
	<div class="wrap ae-ai-studio-wrap">
		<header class="ae-ai-topbar">
			<div class="ae-ai-topbar-left">
				<div class="ae-ai-logo-badge">
					<span class="dashicons dashicons-superhero-alt" aria-hidden="true"></span>
				</div>
				<div>
					<h1>
						AutoElite AI Studio
						<span class="ae-ai-status-pill <?php echo $can_manage ? 'is-ready' : ''; ?>" style="margin-left:8px;vertical-align:middle;font-size:11px;<?php echo $can_manage ? '' : 'background:rgba(56,189,248,0.16);color:#7dd3fc;border:1px solid rgba(56,189,248,0.4);'; ?>">
							<?php echo $can_manage ? 'Mode Administrator (Penuh)' : 'Mode Editor (Konten & Katalog)'; ?>
						</span>
					</h1>
					<p>
						<?php if ( $can_manage ) : ?>
							Akses penuh Administrator: ubah warna, teks, promo, kontak, FAQ, katalog mobil, Custom CSS, dan atur Gemini API Key.
						<?php else : ?>
							Akses Editor: ubah teks, promo, warna tema, kontak, FAQ, dan katalog mobil via chat AI (API Key &amp; Custom CSS dikelola Administrator).
						<?php endif; ?>
					</p>
				</div>
			</div>
			<div class="ae-ai-topbar-right">
				<span class="ae-ai-status-pill <?php echo $has_key ? 'is-ready' : 'is-warn'; ?>" id="ae-ai-status-badge">
					<?php echo $has_key ? 'Gemini Terhubung (' . esc_html( $current_model ) . ')' : 'API Key Belum Diatur'; ?>
				</span>
				<button type="button" id="ae-ai-undo-quick" class="ae-ai-btn ae-ai-btn-ghost">
					<span class="dashicons dashicons-undo" aria-hidden="true"></span> Undo Terakhir
				</button>
				<?php if ( $can_manage ) : ?>
					<button type="button" id="ae-ai-open-settings" class="ae-ai-btn ae-ai-btn-secondary">
						<span class="dashicons dashicons-admin-network" aria-hidden="true"></span> Pengaturan Gemini API
					</button>
				<?php endif; ?>
			</div>
		</header>

		<div class="ae-ai-workspace">
			<!-- Left Panel: AI Chat Assistant -->
			<section class="ae-ai-chat-panel" aria-label="Asisten Chat AI">
				<div class="ae-ai-panel-head">
					<div class="ae-ai-panel-title">
						<span class="dashicons dashicons-format-chat" aria-hidden="true"></span>
						<h2>Asisten Desain &amp; Konten</h2>
					</div>
					<div class="ae-ai-panel-actions">
						<label class="ae-ai-toggle" title="Jika aktif, perubahan langsung diterapkan tanpa tombol konfirmasi">
							<input type="checkbox" id="ae-ai-auto-apply" />
							<span>Terapkan otomatis</span>
						</label>
						<button type="button" id="ae-ai-reset-chat" class="ae-ai-text-btn">Chat Baru</button>
					</div>
				</div>

				<?php if ( ! $has_key ) : ?>
					<div class="ae-ai-setup-banner" id="ae-ai-empty-key-banner">
						<div>
							<?php if ( $can_manage ) : ?>
								<strong>Langkah Pertama (Administrator): Masukkan Gemini API Key Anda</strong>
								<p>Dapatkan API Key gratis/berbayar dari <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener noreferrer">Google AI Studio</a>, lalu tempelkan di Pengaturan API. Kunci disimpan aman di server dan tidak pernah dibagikan ke pengunjung.</p>
							<?php else : ?>
								<strong>Menunggu Aktivasi Gemini API Key oleh Administrator</strong>
								<p>Pengaturan API Key hanya tersedia untuk akun <strong>Administrator</strong>. Hubungi Administrator showroom agar mengaktifkan koneksi Gemini, atau lanjutkan edit katalog langsung melalui menu <strong>Daftar Mobil</strong> dan <strong>Edit Tampilan</strong>.</p>
							<?php endif; ?>
						</div>
						<?php if ( $can_manage ) : ?>
							<button type="button" class="ae-ai-btn ae-ai-btn-primary ae-ai-trigger-settings">Atur API Key Sekarang</button>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<div class="ae-ai-chat-messages" id="ae-ai-messages" aria-live="polite"></div>

				<div class="ae-ai-quick-prompts" id="ae-ai-quick-prompts">
					<button type="button" class="ae-ai-chip" data-prompt="Ubah warna tema utama menjadi hijau British Racing Green (#047857) agar terkesan klasik dan mewah">Warna Racing Green</button>
					<button type="button" class="ae-ai-chip" data-prompt="Ganti promo menjadi Cashback Rp 35 Juta untuk SUV, Garansi Mesin 2 Tahun, dan Gratis Servis Berkala 3 Tahun">Update Kartu Promo</button>
					<button type="button" class="ae-ai-chip" data-prompt="Ubah judul hero menjadi Showroom Mobil Premium Pilihan Eksekutif dan buat deskripsinya lebih ringkas &amp; meyakinkan">Edit Copy Hero</button>
					<button type="button" class="ae-ai-chip" data-prompt="Tambahkan unit mobil baru Toyota Alphard Hybrid 2024 harga Rp 1,65 Miliar, transmisi Automatic, bahan bakar Hybrid, kategori MPV, badge Eksklusif">Tambah Unit Mobil</button>
					<button type="button" class="ae-ai-chip" data-prompt="Ganti nomor WhatsApp ke 6281234567890, jam buka Senin-Minggu 09.00-21.00, dan alamat showroom di Jl. Sudirman Kav. 88, Jakarta">Update Kontak &amp; Alamat</button>
				</div>

				<form id="ae-ai-chat-form" class="ae-ai-composer">
					<div class="ae-ai-input-row">
						<textarea id="ae-ai-input" rows="2" placeholder="Ketik perubahan yang Anda inginkan... (Enter untuk kirim, Shift+Enter untuk baris baru)" required></textarea>
						<button type="submit" id="ae-ai-send-btn" class="ae-ai-btn ae-ai-btn-primary">
							<span class="dashicons dashicons-arrow-up-alt2" aria-hidden="true"></span>
							<span>Kirim</span>
						</button>
					</div>
				</form>
			</section>

			<!-- Right Panel: Live Preview & Rollback History -->
			<section class="ae-ai-preview-panel" aria-label="Pratinjau Live Website">
				<div class="ae-ai-panel-head">
					<div class="ae-ai-tabs" role="tablist">
						<button type="button" role="tab" aria-selected="true" class="ae-ai-tab is-active" data-tab="preview">
							<span class="dashicons dashicons-desktop" aria-hidden="true"></span> Pratinjau Live
						</button>
						<button type="button" role="tab" aria-selected="false" class="ae-ai-tab" data-tab="history">
							<span class="dashicons dashicons-backup" aria-hidden="true"></span> Riwayat &amp; Undo (<span id="ae-ai-history-count">0</span>)
						</button>
					</div>

					<div class="ae-ai-preview-controls" id="ae-ai-viewport-controls">
						<button type="button" class="ae-ai-vp-btn is-active" data-vp="desktop" title="Tampilan Desktop" aria-label="Viewport Desktop">
							<span class="dashicons dashicons-desktop" aria-hidden="true"></span>
						</button>
						<button type="button" class="ae-ai-vp-btn" data-vp="tablet" title="Tampilan Tablet" aria-label="Viewport Tablet">
							<span class="dashicons dashicons-tablet" aria-hidden="true"></span>
						</button>
						<button type="button" class="ae-ai-vp-btn" data-vp="mobile" title="Tampilan Mobile" aria-label="Viewport Mobile">
							<span class="dashicons dashicons-smartphone" aria-hidden="true"></span>
						</button>
						<button type="button" id="ae-ai-reload-preview" class="ae-ai-icon-btn" title="Muat Ulang Pratinjau" aria-label="Muat ulang pratinjau">
							<span class="dashicons dashicons-update" aria-hidden="true"></span>
						</button>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener noreferrer" class="ae-ai-icon-btn" title="Buka Website di Tab Baru" aria-label="Buka website di tab baru">
							<span class="dashicons dashicons-external" aria-hidden="true"></span>
						</a>
					</div>
				</div>

				<div class="ae-ai-tab-body" id="ae-ai-tab-preview">
					<div class="ae-ai-iframe-stage is-desktop" id="ae-ai-iframe-stage">
						<iframe id="ae-ai-preview-iframe" title="Pratinjau Live Website AutoElite" src="<?php echo esc_url( home_url( '/' ) ); ?>"></iframe>
					</div>
				</div>

				<div class="ae-ai-tab-body" id="ae-ai-tab-history" hidden>
					<div class="ae-ai-history-wrap">
						<div class="ae-ai-history-head">
							<div>
								<h3>Snapshot Perubahan AI</h3>
								<p>Setiap kali AI menerapkan perubahan, versi sebelumnya tersimpan otomatis agar Anda selalu bisa kembali dengan 1 klik.</p>
							</div>
							<?php if ( $can_manage ) : ?>
								<button type="button" id="ae-ai-clear-css-btn" class="ae-ai-btn ae-ai-btn-ghost">Bersihkan Custom CSS AI</button>
							<?php endif; ?>
						</div>
						<div id="ae-ai-history-list" class="ae-ai-history-list"></div>
					</div>
				</div>
			</section>
		</div>

		<?php if ( $can_manage ) : ?>
		<!-- Modal Pengaturan Gemini API -->
		<div id="ae-ai-settings-modal" class="ae-ai-modal" role="dialog" aria-modal="true" aria-labelledby="ae-ai-settings-title" hidden>
			<div class="ae-ai-modal-card">
				<div class="ae-ai-modal-head">
					<div>
						<h2 id="ae-ai-settings-title">Pengaturan Google Gemini API</h2>
						<p>API Key disimpan secara aman di sisi server WordPress (tidak pernah diekspos ke browser pengunjung).</p>
					</div>
					<button type="button" id="ae-ai-close-settings" class="ae-ai-icon-btn" aria-label="Tutup pengaturan">
						<span class="dashicons dashicons-no-alt" aria-hidden="true"></span>
					</button>
				</div>

				<div id="ae-ai-settings-notice" class="ae-ai-notice" hidden></div>

				<form id="ae-ai-settings-form" class="ae-ai-settings-form">
					<div class="ae-ai-field">
						<label for="ae-ai-api-key">Gemini API Key</label>
						<?php if ( $from_constant ) : ?>
							<input type="text" id="ae-ai-api-key" value="Diatur melalui wp-config.php (AUTOELITE_GEMINI_API_KEY)" disabled />
						<?php else : ?>
							<input type="password" id="ae-ai-api-key" autocomplete="off" placeholder="<?php echo $has_key ? esc_attr( 'Tersimpan: ' . $masked_key . ' (kosongkan jika tidak ingin mengganti)' ) : 'Tempelkan AIzaSy... dari Google AI Studio'; ?>" />
							<small class="ae-ai-field-hint">
								Belum punya API Key? Buat gratis di <a href="https://aistudio.google.com/apikey" target="_blank" rel="noopener noreferrer">aistudio.google.com/apikey</a>.
								<?php if ( $has_key ) : ?>
									<button type="button" id="ae-ai-clear-key-btn" class="ae-ai-danger-link">Hapus API Key tersimpan</button>
								<?php endif; ?>
							</small>
						<?php endif; ?>
					</div>

					<div class="ae-ai-field">
						<label for="ae-ai-model-select">Model Gemini</label>
						<select id="ae-ai-model-select">
							<?php
							$matched_preset = false;
							foreach ( $models as $mid => $mlabel ) :
								if ( $mid === $current_model ) {
									$matched_preset = true;
								}
							?>
								<option value="<?php echo esc_attr( $mid ); ?>" <?php selected( $current_model, $mid ); ?>><?php echo esc_html( $mlabel ); ?></option>
							<?php endforeach; ?>
							<option value="__custom__" <?php selected( ! $matched_preset ); ?>>Custom Model ID...</option>
						</select>
					</div>

					<div class="ae-ai-field" id="ae-ai-custom-model-wrap" <?php echo $matched_preset ? 'hidden' : ''; ?>>
						<label for="ae-ai-custom-model">Custom Model ID</label>
						<input type="text" id="ae-ai-custom-model" value="<?php echo esc_attr( ! $matched_preset ? $current_model : '' ); ?>" placeholder="Contoh: gemini-4-hydrogen" />
					</div>

					<div class="ae-ai-modal-actions">
						<button type="button" id="ae-ai-test-btn" class="ae-ai-btn ae-ai-btn-secondary">
							<span class="dashicons dashicons-yes-alt" aria-hidden="true"></span> Uji Koneksi API
						</button>
						<button type="submit" id="ae-ai-save-settings-btn" class="ae-ai-btn ae-ai-btn-primary">
							Simpan Pengaturan
						</button>
					</div>
				</form>
			</div>
		</div>
		<?php endif; ?>
	</div>
	<?php
}
