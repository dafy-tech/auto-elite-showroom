<?php
/**
 * Custom AutoElite Dual-Portal Login Screen (/wp-login.php).
 *
 * Visually and functionally differentiates Portal Admin (Administrator) vs
 * Portal Editor (Showroom Content & Catalog Staff) while preserving 100% of
 * native WordPress authentication, nonces, and brute-force protection.
 *
 * Direct URLs:
 * - /wp-login.php?portal=admin
 * - /wp-login.php?portal=editor
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Resolve the active login portal tab ('admin' or 'editor').
 *
 * Respects mismatch errors first so users redirected from a wrong portal
 * automatically land on the matching tab, then POST/GET parameters.
 *
 * @return string 'admin'|'editor'
 */
function autoelite_get_active_login_portal() {
	global $errors;

	if ( isset( $errors ) && is_wp_error( $errors ) ) {
		if ( in_array( 'ae_portal_mismatch_editor', $errors->get_error_codes(), true ) ) {
			return 'editor';
		}
		if ( in_array( 'ae_portal_mismatch_admin', $errors->get_error_codes(), true ) ) {
			return 'admin';
		}
	}

	if ( isset( $_POST['ae_login_portal'] ) ) {
		$posted = sanitize_key( wp_unslash( $_POST['ae_login_portal'] ) );
		if ( in_array( $posted, array( 'admin', 'editor' ), true ) ) {
			return $posted;
		}
	}

	if ( isset( $_GET['portal'] ) ) {
		$query_portal = sanitize_key( wp_unslash( $_GET['portal'] ) );
		if ( in_array( $query_portal, array( 'admin', 'editor' ), true ) ) {
			return $query_portal;
		}
	}

	return 'admin';
}

/**
 * Check whether the current wp-login.php view is the standard sign-in form.
 *
 * @return bool
 */
function autoelite_is_standard_login_view() {
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( wp_unslash( $_REQUEST['action'] ) ) : 'login';
	return '' === $action || 'login' === $action;
}

function autoelite_custom_login_styles() {
	$primary      = get_theme_mod( 'autoelite_primary_color', '#c8962e' );
	$hover        = get_theme_mod( 'autoelite_primary_hover', '#a8791d' );
	$on_primary   = function_exists( 'autoelite_get_contrast_color' ) ? autoelite_get_contrast_color( $primary ) : '#0f1117';
	$accent_dark  = function_exists( 'autoelite_get_accent_for_dark_bg' ) ? autoelite_get_accent_for_dark_bg( $primary ) : '#e6bc5a';
	$logo_light   = get_theme_mod( 'autoelite_logo_light', '' );
	?>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" />
	<style id="autoelite-login-styles">
		:root {
			--ae-login-primary: <?php echo esc_attr( $primary ); ?>;
			--ae-login-hover: <?php echo esc_attr( $hover ); ?>;
			--ae-login-on-primary: <?php echo esc_attr( $on_primary ); ?>;
			--ae-login-accent: <?php echo esc_attr( $accent_dark ); ?>;
			--ae-editor-primary: #0284c7;
			--ae-editor-hover: #0369a1;
			--ae-editor-accent: #38bdf8;
			--ae-editor-on-primary: #ffffff;
		}
		body.login {
			background: radial-gradient(circle at 20% 15%, rgba(200, 150, 46, 0.13), transparent 46%),
			            linear-gradient(160deg, #0b0d12 0%, #121620 55%, #0d0f14 100%);
			font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
			color: #e4e4e7;
			min-height: 100vh;
			display: flex;
			flex-direction: column;
			justify-content: center;
			transition: background 0.3s ease;
		}
		body.login.ae-portal-mode-editor {
			background: radial-gradient(circle at 80% 15%, rgba(56, 189, 248, 0.14), transparent 46%),
			            linear-gradient(160deg, #090e18 0%, #0f172a 55%, #0b1120 100%);
		}
		#login {
			width: 100%;
			max-width: 460px;
			padding: 24px 16px;
			margin: auto;
			box-sizing: border-box;
		}
		.login h1 {
			margin-bottom: 16px;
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

		/* Dual-Portal Switcher Card */
		.ae-portal-box {
			background: #151923;
			border: 1px solid rgba(255, 255, 255, 0.1);
			border-radius: 18px;
			padding: 14px;
			margin-bottom: 12px;
			box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
		}
		.ae-portal-tabs {
			display: grid;
			grid-template-columns: 1fr 1fr;
			gap: 8px;
			background: #0d1017;
			border: 1px solid rgba(255, 255, 255, 0.08);
			border-radius: 13px;
			padding: 5px;
		}
		.ae-portal-tab {
			appearance: none;
			border: 1px solid transparent;
			background: transparent;
			color: #a1a1aa;
			border-radius: 10px;
			padding: 10px 12px;
			min-height: 46px;
			cursor: pointer;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 2px;
			text-align: center;
			font-family: inherit;
			transition: all 0.2s ease;
		}
		.ae-portal-tab:hover {
			color: #f8fafc;
			background: rgba(255, 255, 255, 0.04);
		}
		.ae-portal-tab:focus-visible {
			outline: 2px solid var(--ae-login-accent);
			outline-offset: 2px;
		}
		.ae-portal-tab-title {
			font-size: 13px;
			font-weight: 700;
			line-height: 1.2;
		}
		.ae-portal-tab-sub {
			font-size: 11px;
			font-weight: 500;
			opacity: 0.85;
		}
		.ae-portal-tab[data-portal="admin"].is-active {
			background: rgba(200, 150, 46, 0.16);
			border-color: rgba(230, 188, 90, 0.45);
			color: #f4d27a;
		}
		.ae-portal-tab[data-portal="editor"].is-active {
			background: rgba(56, 189, 248, 0.16);
			border-color: rgba(56, 189, 248, 0.45);
			color: #7dd3fc;
		}
		.ae-portal-scope {
			margin-top: 10px;
			padding: 10px 12px;
			border-radius: 11px;
			background: rgba(255, 255, 255, 0.03);
			border: 1px solid rgba(255, 255, 255, 0.06);
			font-size: 12px;
			line-height: 1.5;
			color: #cbd5e1;
		}
		.ae-portal-scope-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 8px;
			margin-bottom: 4px;
		}
		.ae-portal-badge {
			display: inline-block;
			font-size: 10px;
			font-weight: 700;
			letter-spacing: 0.06em;
			text-transform: uppercase;
			padding: 2px 8px;
			border-radius: 999px;
			background: rgba(230, 188, 90, 0.16);
			color: #f4d27a;
		}
		body.login.ae-portal-mode-editor .ae-portal-badge {
			background: rgba(56, 189, 248, 0.16);
			color: #7dd3fc;
		}
		.ae-portal-flow-note {
			font-size: 11px;
			color: #94a3b8;
		}

		.login form {
			background: #151923;
			border: 1px solid rgba(255, 255, 255, 0.1);
			border-radius: 20px;
			padding: 28px 26px;
			box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
			margin-top: 0;
		}
		body.login.ae-portal-mode-editor .login form {
			border-color: rgba(56, 189, 248, 0.25);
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
		body.login.ae-portal-mode-editor .login form .input:focus,
		body.login.ae-portal-mode-editor .login input[type="text"]:focus,
		body.login.ae-portal-mode-editor .login input[type="password"]:focus {
			border-color: var(--ae-editor-accent);
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.22);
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
			transition: background-color 0.2s ease, border-color 0.2s ease;
		}
		.wp-core-ui .button-primary:hover,
		.wp-core-ui .button-primary:focus {
			background: var(--ae-login-hover);
			border-color: var(--ae-login-hover);
			color: var(--ae-login-on-primary);
		}
		body.login.ae-portal-mode-editor .wp-core-ui .button-primary {
			background: var(--ae-editor-primary);
			border-color: var(--ae-editor-primary);
			color: var(--ae-editor-on-primary);
		}
		body.login.ae-portal-mode-editor .wp-core-ui .button-primary:hover,
		body.login.ae-portal-mode-editor .wp-core-ui .button-primary:focus {
			background: var(--ae-editor-hover);
			border-color: var(--ae-editor-hover);
			color: var(--ae-editor-on-primary);
		}
		.login #nav,
		.login #backtoblog {
			text-align: center;
			padding: 0;
			margin: 14px 0 0;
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
		body.login.ae-portal-mode-editor .login #nav a:hover,
		body.login.ae-portal-mode-editor .login #backtoblog a:hover {
			color: var(--ae-editor-accent);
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

/**
 * Add body class reflecting the active login portal tab.
 *
 * @param array $classes Existing login body classes.
 * @return array
 */
function autoelite_login_portal_body_class( $classes ) {
	if ( autoelite_is_standard_login_view() ) {
		$portal    = autoelite_get_active_login_portal();
		$classes[] = 'ae-portal-mode-' . $portal;
	}
	return $classes;
}
add_filter( 'login_body_class', 'autoelite_login_portal_body_class' );

/**
 * Render the Dual-Portal Selector card above the native login form.
 *
 * @param string $message Existing WordPress login message HTML.
 * @return string
 */
function autoelite_render_login_portal_switcher( $message ) {
	if ( ! autoelite_is_standard_login_view() ) {
		return $message;
	}

	$portal      = autoelite_get_active_login_portal();
	$is_editor   = ( 'editor' === $portal );
	$badge_label = $is_editor ? 'Akses Operasional Konten' : 'Akses Kontrol Penuh';
	$flow_note   = $is_editor ? 'Arahkan ke Workspace Editor' : 'Arahkan ke Panel Administrator';
	$scope_copy  = $is_editor
		? 'Untuk Tim Sales & Staf Konten: tambah/edit katalog mobil, moderasi testimoni, edit promo & teks tampilan, serta AI Studio mode konten.'
		: 'Untuk Pemilik & Super Admin: kelola sistem, akun pengguna & role, plugin, tema, Gemini API Key, Custom CSS, dan seluruh data showroom.';

	ob_start();
	?>
	<div class="ae-portal-box" id="ae-portal-switcher">
		<div class="ae-portal-tabs" role="tablist" aria-label="Pilih Portal Login AutoElite">
			<button
				type="button"
				role="tab"
				id="ae-tab-admin"
				class="ae-portal-tab <?php echo ! $is_editor ? 'is-active' : ''; ?>"
				data-portal="admin"
				aria-selected="<?php echo ! $is_editor ? 'true' : 'false'; ?>"
			>
				<span class="ae-portal-tab-title">Portal Admin</span>
				<span class="ae-portal-tab-sub">Pemilik &amp; Sistem</span>
			</button>
			<button
				type="button"
				role="tab"
				id="ae-tab-editor"
				class="ae-portal-tab <?php echo $is_editor ? 'is-active' : ''; ?>"
				data-portal="editor"
				aria-selected="<?php echo $is_editor ? 'true' : 'false'; ?>"
			>
				<span class="ae-portal-tab-title">Portal Editor</span>
				<span class="ae-portal-tab-sub">Sales &amp; Konten</span>
			</button>
		</div>
		<div class="ae-portal-scope" aria-live="polite">
			<div class="ae-portal-scope-head">
				<span class="ae-portal-badge" id="ae-portal-badge"><?php echo esc_html( $badge_label ); ?></span>
				<span class="ae-portal-flow-note" id="ae-portal-flow-note"><?php echo esc_html( $flow_note ); ?></span>
			</div>
			<div id="ae-portal-scope-desc"><?php echo esc_html( $scope_copy ); ?></div>
		</div>
	</div>
	<?php
	return ob_get_clean() . $message;
}
add_filter( 'login_message', 'autoelite_render_login_portal_switcher', 5 );

/**
 * Output hidden portal input inside the native login form so server-side
 * authenticate rules can validate Admin vs Editor portal selection.
 */
function autoelite_render_login_portal_hidden_field() {
	$portal = autoelite_get_active_login_portal();
	echo '<input type="hidden" name="ae_login_portal" id="ae-login-portal" value="' . esc_attr( $portal ) . '" />';
}
add_action( 'login_form', 'autoelite_render_login_portal_hidden_field' );

/**
 * Lightweight vanilla JS controller for switching between Portal Admin & Portal Editor tabs.
 */
function autoelite_login_portal_script() {
	if ( ! autoelite_is_standard_login_view() ) {
		return;
	}
	?>
	<script id="autoelite-login-portal-js">
	(function () {
		'use strict';
		var hiddenInput = document.getElementById('ae-login-portal');
		var tabs        = document.querySelectorAll('.ae-portal-tab');
		var badgeEl     = document.getElementById('ae-portal-badge');
		var flowEl      = document.getElementById('ae-portal-flow-note');
		var descEl      = document.getElementById('ae-portal-scope-desc');
		var submitBtn   = document.getElementById('wp-submit');

		if (!hiddenInput || !tabs.length) {
			return;
		}

		var meta = {
			admin: {
				badge: 'Akses Kontrol Penuh',
				flow: 'Arahkan ke Panel Administrator',
				desc: 'Untuk Pemilik & Super Admin: kelola sistem, akun pengguna & role, plugin, tema, Gemini API Key, Custom CSS, dan seluruh data showroom.',
				btn: 'Masuk ke Portal Admin'
			},
			editor: {
				badge: 'Akses Operasional Konten',
				flow: 'Arahkan ke Workspace Editor',
				desc: 'Untuk Tim Sales & Staf Konten: tambah/edit katalog mobil, moderasi testimoni, edit promo & teks tampilan, serta AI Studio mode konten.',
				btn: 'Masuk ke Portal Editor'
			}
		};

		function setPortal(mode, syncUrl) {
			var active = (mode === 'editor') ? 'editor' : 'admin';
			hiddenInput.value = active;

			document.body.classList.remove('ae-portal-mode-admin', 'ae-portal-mode-editor');
			document.body.classList.add('ae-portal-mode-' + active);

			tabs.forEach(function (btn) {
				var isCurrent = btn.getAttribute('data-portal') === active;
				btn.classList.toggle('is-active', isCurrent);
				btn.setAttribute('aria-selected', isCurrent ? 'true' : 'false');
			});

			if (badgeEl) badgeEl.textContent = meta[active].badge;
			if (flowEl)  flowEl.textContent  = meta[active].flow;
			if (descEl)  descEl.textContent  = meta[active].desc;
			if (submitBtn) submitBtn.value   = meta[active].btn;

			if (syncUrl && window.history && typeof window.history.replaceState === 'function') {
				try {
					var url = new URL(window.location.href);
					url.searchParams.set('portal', active);
					window.history.replaceState({}, '', url.toString());
				} catch (e) {}
			}
		}

		tabs.forEach(function (btn) {
			btn.addEventListener('click', function () {
				setPortal(btn.getAttribute('data-portal'), true);
			});
		});

		setPortal(hiddenInput.value || 'admin', false);
	})();
	</script>
	<?php
}
add_action( 'login_footer', 'autoelite_login_portal_script' );

function autoelite_login_header_url() {
	return home_url( '/' );
}
add_filter( 'login_headerurl', 'autoelite_login_header_url' );

function autoelite_login_header_text() {
	return get_theme_mod( 'autoelite_brand_title', 'AutoElite' );
}
add_filter( 'login_headertext', 'autoelite_login_header_text' );
