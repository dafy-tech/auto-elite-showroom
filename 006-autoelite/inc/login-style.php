<?php
/**
 * Custom AutoElite styling for the native WordPress login screen (/wp-login.php).
 * Preserves 100% of core WordPress authentication, security, and accessibility.
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function autoelite_custom_login_styles() {
	$primary      = get_theme_mod( 'autoelite_primary_color', '#c8962e' );
	$hover        = get_theme_mod( 'autoelite_primary_hover', '#a8791d' );
	$on_primary   = function_exists( 'autoelite_get_contrast_color' ) ? autoelite_get_contrast_color( $primary ) : '#0f1117';
	$accent_dark  = function_exists( 'autoelite_get_accent_for_dark_bg' ) ? autoelite_get_accent_for_dark_bg( $primary ) : '#e6bc5a';
	$logo_light   = get_theme_mod( 'autoelite_logo_light', '' );
	$brand_title  = get_theme_mod( 'autoelite_brand_title', 'AutoElite' );
	?>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" />
	<style id="autoelite-login-styles">
		:root {
			--ae-login-primary: <?php echo esc_attr( $primary ); ?>;
			--ae-login-hover: <?php echo esc_attr( $hover ); ?>;
			--ae-login-on-primary: <?php echo esc_attr( $on_primary ); ?>;
			--ae-login-accent: <?php echo esc_attr( $accent_dark ); ?>;
		}
		body.login {
			background: radial-gradient(circle at 20% 15%, rgba(200, 150, 46, 0.12), transparent 45%),
			            linear-gradient(160deg, #0b0d12 0%, #121620 55%, #0d0f14 100%);
			font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
			color: #e4e4e7;
			min-height: 100vh;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}
		#login {
			width: 100%;
			max-width: 420px;
			padding: 24px 16px;
			margin: auto;
		}
		.login h1 {
			margin-bottom: 20px;
		}
		.login h1 a {
			<?php if ( ! empty( $logo_light ) ) : ?>
			background-image: url('<?php echo esc_url( $logo_light ); ?>');
			background-size: contain;
			background-position: center;
			width: 240px;
			height: 64px;
			text-indent: -9999px;
			<?php else : ?>
			background-image: none;
			width: auto;
			height: auto;
			text-indent: 0;
			font-family: 'Playfair Display', Georgia, serif;
			font-size: 30px;
			font-weight: 700;
			letter-spacing: 0.04em;
			color: var(--ae-login-accent);
			text-decoration: none;
			<?php endif; ?>
			margin: 0 auto;
			display: inline-block;
		}
		.login h1 a:focus-visible {
			outline: 2px solid var(--ae-login-accent);
			outline-offset: 4px;
			border-radius: 8px;
			box-shadow: none;
		}
		.login form {
			background: #151923;
			border: 1px solid rgba(255, 255, 255, 0.1);
			border-radius: 20px;
			padding: 32px 28px;
			box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
			margin-top: 8px;
		}
		.login form label {
			color: #d4d4d8;
			font-size: 13px;
			font-weight: 600;
			margin-bottom: 6px;
			display: inline-block;
		}
		.login form .input,
		.login input[type="text"],
		.login input[type="password"] {
			background: #0d1017;
			border: 1px solid rgba(255, 255, 255, 0.14);
			border-radius: 12px;
			color: #f8fafc;
			font-size: 15px;
			padding: 10px 14px;
			box-shadow: none;
			transition: border-color 0.2s ease, box-shadow 0.2s ease;
		}
		.login form .input:focus,
		.login input[type="text"]:focus,
		.login input[type="password"]:focus {
			border-color: var(--ae-login-accent);
			box-shadow: 0 0 0 3px rgba(200, 150, 46, 0.22);
		}
		.login .button.wp-hide-pw {
			color: #a1a1aa;
			top: 3px;
		}
		.login .button.wp-hide-pw:hover {
			color: var(--ae-login-accent);
		}
		.login .forgetmenot label {
			color: #a1a1aa;
			font-weight: 500;
		}
		.wp-core-ui .button-primary {
			background: var(--ae-login-primary);
			border-color: var(--ae-login-primary);
			color: var(--ae-login-on-primary);
			font-weight: 700;
			font-size: 14px;
			border-radius: 12px;
			padding: 6px 20px;
			min-height: 44px;
			width: 100%;
			margin-top: 12px;
			text-shadow: none;
			box-shadow: none;
			transition: background-color 0.2s ease, transform 0.15s ease;
		}
		.wp-core-ui .button-primary:hover,
		.wp-core-ui .button-primary:focus {
			background: var(--ae-login-hover);
			border-color: var(--ae-login-hover);
			color: var(--ae-login-on-primary);
		}
		.login #nav,
		.login #backtoblog {
			text-align: center;
			padding: 0;
			margin: 16px 0 0;
		}
		.login #nav a,
		.login #backtoblog a {
			color: #a1a1aa;
			font-size: 13px;
			transition: color 0.2s ease;
		}
		.login #nav a:hover,
		.login #backtoblog a:hover {
			color: var(--ae-login-accent);
		}
		.login .message,
		.login .notice,
		.login .success {
			background: #151923;
			border-left: 4px solid var(--ae-login-accent);
			border-radius: 12px;
			color: #e4e4e7;
			box-shadow: 0 8px 24px rgba(0, 0, 0, 0.25);
		}
		.login #login_error {
			background: #221318;
			border-left: 4px solid #ef4444;
			border-radius: 12px;
			color: #fecaca;
		}
		.login .privacy-policy-page-link a {
			color: #9ca3af;
		}
		.language-switcher {
			display: none;
		}
	</style>
	<?php
}
add_action( 'login_enqueue_scripts', 'autoelite_custom_login_styles' );

function autoelite_login_header_url() {
	return home_url( '/' );
}
add_filter( 'login_headerurl', 'autoelite_login_header_url' );

function autoelite_login_header_text() {
	return get_theme_mod( 'autoelite_brand_title', 'AutoElite' );
}
add_filter( 'login_headertext', 'autoelite_login_header_text' );
