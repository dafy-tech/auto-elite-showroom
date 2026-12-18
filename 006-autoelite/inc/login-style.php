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
 * Respects portal mismatch redirects first so users sent back from a wrong tab
 * automatically land on their matching portal tab, then POST/GET parameters.
 *
 * @return string 'admin'|'editor'
 */
function autoelite_get_active_login_portal() {
	if ( isset( $_GET['ae_portal_mismatch'] ) ) {
		$mismatch = sanitize_key( wp_unslash( $_GET['ae_portal_mismatch'] ) );
		if ( in_array( $mismatch, array( 'admin', 'editor' ), true ) ) {
			return $mismatch;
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

/**
 * Print high-specificity dark luxury login styles AFTER WordPress 7.x login.min.css
 * via login_head (priority 999) so core styles never revert form cards to white.
 */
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
		html {
			height: auto !important;
			min-height: 100% !important;
			background: #0d0f14 !important;
		}
		body.login {
			background: radial-gradient(circle at 20% 15%, rgba(200, 150, 46, 0.14), transparent 46%),
			            linear-gradient(160deg, #0b0d12 0%, #121620 55%, #0d0f14 100%) !important;
			background-attachment: fixed !important;
			font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif !important;
			color: #e4e4e7 !important;
			height: auto !important;
			min-height: 100vh !important;
			display: flex !important;
			flex-direction: column !important;
			justify-content: flex-start !important;
			box-sizing: border-box !important;
			transition: background 0.3s ease;
		}
		body.login.ae-portal-mode-editor {
			background: radial-gradient(circle at 80% 15%, rgba(56, 189, 248, 0.16), transparent 46%),
			            linear-gradient(160deg, #090e18 0%, #0f172a 55%, #0b1120 100%) !important;
			background-attachment: fixed !important;
		}
		body.login #login {
			width: 100% !important;
			max-width: 448px !important;
			padding: 36px 18px 32px !important;
			margin: auto !important;
			box-sizing: border-box !important;
		}
		body.login #login h1 {
			text-align: center !important;
			margin: 0 0 18px 0 !important;
		}
		body.login #login h1 a {
			<?php if ( ! empty( $logo_light ) ) : ?>
			background-image: url('<?php echo esc_url( $logo_light ); ?>') !important;
			background-size: contain !important;
			background-position: center !important;
			background-repeat: no-repeat !important;
			width: 240px !important;
			height: 64px !important;
			text-indent: -9999px !important;
			<?php else : ?>
			background-image: none !important;
			width: auto !important;
			height: auto !important;
			text-indent: 0 !important;
			font-family: 'Playfair Display', Georgia, serif !important;
			font-size: 34px !important;
			font-weight: 700 !important;
			letter-spacing: 0.04em !important;
			line-height: 1.2 !important;
			color: var(--ae-login-accent) !important;
			text-decoration: none !important;
			<?php endif; ?>
			margin: 0 auto !important;
			display: inline-block !important;
			box-shadow: none !important;
		}
		body.login.ae-portal-mode-editor #login h1 a {
			color: var(--ae-editor-accent) !important;
		}
		body.login #login h1 a:focus-visible {
			outline: 2px solid var(--ae-login-accent) !important;
			outline-offset: 4px !important;
			border-radius: 8px !important;
		}

		/* Dual-Portal Switcher Card */
		.ae-portal-box {
			background: #151923 !important;
			border: 1px solid rgba(255, 255, 255, 0.12) !important;
			border-radius: 18px !important;
			padding: 14px !important;
			margin: 0 0 12px 0 !important;
			box-shadow: 0 14px 36px rgba(0, 0, 0, 0.38) !important;
			box-sizing: border-box !important;
		}
		body.login.ae-portal-mode-editor .ae-portal-box {
			border-color: rgba(56, 189, 248, 0.3) !important;
		}
		.ae-portal-tabs {
			display: grid !important;
			grid-template-columns: 1fr 1fr !important;
			gap: 8px !important;
			background: #0d1017 !important;
			border: 1px solid rgba(255, 255, 255, 0.08) !important;
			border-radius: 13px !important;
			padding: 5px !important;
		}
		.ae-portal-tab {
			appearance: none !important;
			border: 1px solid transparent !important;
			background: transparent !important;
			color: #a1a1aa !important;
			border-radius: 10px !important;
			padding: 10px 12px !important;
			min-height: 48px !important;
			cursor: pointer !important;
			display: flex !important;
			flex-direction: column !important;
			align-items: center !important;
			justify-content: center !important;
			gap: 2px !important;
			text-align: center !important;
			font-family: inherit !important;
			transition: all 0.2s ease !important;
		}
		.ae-portal-tab:hover {
			color: #f8fafc !important;
			background: rgba(255, 255, 255, 0.05) !important;
		}
		.ae-portal-tab:focus-visible {
			outline: 2px solid var(--ae-login-accent) !important;
			outline-offset: 2px !important;
		}
		.ae-portal-tab-title {
			font-size: 13px !important;
			font-weight: 700 !important;
			line-height: 1.25 !important;
		}
		.ae-portal-tab-sub {
			font-size: 11px !important;
			font-weight: 500 !important;
			opacity: 0.88 !important;
		}
		.ae-portal-tab[data-portal="admin"].is-active {
			background: rgba(200, 150, 46, 0.18) !important;
			border-color: rgba(230, 188, 90, 0.5) !important;
			color: #f4d27a !important;
		}
		.ae-portal-tab[data-portal="editor"].is-active {
			background: rgba(56, 189, 248, 0.18) !important;
			border-color: rgba(56, 189, 248, 0.5) !important;
			color: #7dd3fc !important;
		}
		.ae-portal-scope {
			margin-top: 10px !important;
			padding: 11px 13px !important;
			border-radius: 12px !important;
			background: rgba(255, 255, 255, 0.035) !important;
			border: 1px solid rgba(255, 255, 255, 0.07) !important;
			font-size: 12.5px !important;
			line-height: 1.55 !important;
			color: #d4d4d8 !important;
		}
		.ae-portal-scope-head {
			display: flex !important;
			flex-wrap: wrap !important;
			align-items: center !important;
			justify-content: space-between !important;
			gap: 6px 10px !important;
			margin-bottom: 6px !important;
		}
		.ae-portal-badge {
			display: inline-block !important;
			font-size: 10.5px !important;
			font-weight: 700 !important;
			letter-spacing: 0.05em !important;
			text-transform: uppercase !important;
			padding: 3px 9px !important;
			border-radius: 999px !important;
			background: rgba(230, 188, 90, 0.18) !important;
			color: #f4d27a !important;
		}
		body.login.ae-portal-mode-editor .ae-portal-badge {
			background: rgba(56, 189, 248, 0.18) !important;
			color: #7dd3fc !important;
		}
		.ae-portal-flow-note {
			font-size: 11.5px !important;
			color: #cbd5e1 !important;
		}

		/* Portal Mismatch Alert Banner */
		.ae-portal-mismatch-alert {
			background: #221318 !important;
			border: 1px solid rgba(239, 68, 68, 0.35) !important;
			border-left: 4px solid #ef4444 !important;
			border-radius: 12px !important;
			color: #fecaca !important;
			padding: 12px 14px !important;
			margin: 0 0 12px 0 !important;
			font-size: 13px !important;
			line-height: 1.5 !important;
			box-shadow: 0 8px 24px rgba(0, 0, 0, 0.3) !important;
		}
		.ae-portal-mismatch-alert strong {
			color: #ffffff !important;
		}

		/* Override WordPress 7.x White Login Form & Notices */
		body.login #loginform,
		body.login #lostpasswordform,
		body.login form {
			background: #151923 !important;
			border: 1px solid rgba(255, 255, 255, 0.12) !important;
			border-radius: 20px !important;
			padding: 26px 24px !important;
			box-shadow: 0 24px 60px rgba(0, 0, 0, 0.48) !important;
			margin-top: 0 !important;
			color: #e4e4e7 !important;
			box-sizing: border-box !important;
		}
		body.login.ae-portal-mode-editor #loginform,
		body.login.ae-portal-mode-editor form {
			border-color: rgba(56, 189, 248, 0.3) !important;
		}
		body.login #loginform label,
		body.login #lostpasswordform label {
			color: #e4e4e7 !important;
			font-size: 13px !important;
			font-weight: 600 !important;
			margin-bottom: 6px !important;
			display: inline-block !important;
		}
		body.login #loginform .input,
		body.login #loginform input[type="text"],
		body.login #loginform input[type="password"],
		body.login #lostpasswordform input[type="text"] {
			background: #0d1017 !important;
			border: 1px solid rgba(255, 255, 255, 0.18) !important;
			border-radius: 12px !important;
			color: #f8fafc !important;
			font-size: 15px !important;
			padding: 10px 14px !important;
			min-height: 44px !important;
			box-shadow: none !important;
			transition: border-color 0.2s ease, box-shadow 0.2s ease !important;
		}
		body.login #loginform .input:focus,
		body.login #loginform input[type="text"]:focus,
		body.login #loginform input[type="password"]:focus {
			border-color: var(--ae-login-accent) !important;
			box-shadow: 0 0 0 3px rgba(200, 150, 46, 0.24) !important;
		}
		body.login.ae-portal-mode-editor #loginform .input:focus,
		body.login.ae-portal-mode-editor #loginform input[type="text"]:focus,
		body.login.ae-portal-mode-editor #loginform input[type="password"]:focus {
			border-color: var(--ae-editor-accent) !important;
			box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.24) !important;
		}
		body.login .button.wp-hide-pw {
			color: #cbd5e1 !important;
			background: transparent !important;
			border: none !important;
			top: 3px !important;
		}
		body.login .button.wp-hide-pw:hover {
			color: var(--ae-login-accent) !important;
		}
		body.login .forgetmenot {
			float: none !important;
			margin-bottom: 12px !important;
		}
		body.login .forgetmenot label {
			color: #cbd5e1 !important;
			font-weight: 500 !important;
		}
		body.login input[type="checkbox"] {
			background: #0d1017 !important;
			border-color: rgba(255, 255, 255, 0.3) !important;
		}
		body.login.wp-core-ui #wp-submit.button-primary,
		body.login.wp-core-ui .button-primary {
			background: var(--ae-login-primary) !important;
			border: 1px solid var(--ae-login-primary) !important;
			color: var(--ae-login-on-primary) !important;
			font-weight: 700 !important;
			font-size: 14px !important;
			border-radius: 12px !important;
			padding: 8px 20px !important;
			min-height: 46px !important;
			width: 100% !important;
			margin-top: 8px !important;
			float: none !important;
			text-shadow: none !important;
			box-shadow: none !important;
			transition: background-color 0.2s ease, border-color 0.2s ease !important;
		}
		body.login.wp-core-ui #wp-submit.button-primary:hover,
		body.login.wp-core-ui #wp-submit.button-primary:focus {
			background: var(--ae-login-hover) !important;
			border-color: var(--ae-login-hover) !important;
			color: var(--ae-login-on-primary) !important;
		}
		body.login.ae-portal-mode-editor.wp-core-ui #wp-submit.button-primary,
		body.login.ae-portal-mode-editor.wp-core-ui .button-primary {
			background: var(--ae-editor-primary) !important;
			border-color: var(--ae-editor-primary) !important;
			color: var(--ae-editor-on-primary) !important;
		}
		body.login.ae-portal-mode-editor.wp-core-ui #wp-submit.button-primary:hover,
		body.login.ae-portal-mode-editor.wp-core-ui #wp-submit.button-primary:focus {
			background: var(--ae-editor-hover) !important;
			border-color: var(--ae-editor-hover) !important;
			color: var(--ae-editor-on-primary) !important;
		}
		body.login #nav,
		body.login #backtoblog {
			text-align: center !important;
			padding: 0 !important;
			margin: 14px 0 0 !important;
		}
		body.login #nav a,
		body.login #backtoblog a {
			color: #cbd5e1 !important;
			font-size: 13px !important;
			text-decoration: none !important;
			transition: color 0.2s ease !important;
		}
		body.login #nav a:hover,
		body.login #backtoblog a:hover {
			color: var(--ae-login-accent) !important;
		}
		body.login.ae-portal-mode-editor #nav a:hover,
		body.login.ae-portal-mode-editor #backtoblog a:hover {
			color: var(--ae-editor-accent) !important;
		}
		body.login .message,
		body.login .notice,
		body.login .success {
			background: #151923 !important;
			border: 1px solid rgba(255, 255, 255, 0.1) !important;
			border-left: 4px solid var(--ae-login-accent) !important;
			border-radius: 12px !important;
			color: #f1f5f9 !important;
			padding: 12px 14px !important;
			margin: 0 0 12px 0 !important;
			box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28) !important;
		}
		body.login.ae-portal-mode-editor .message,
		body.login.ae-portal-mode-editor .notice,
		body.login.ae-portal-mode-editor .success {
			border-left-color: var(--ae-editor-accent) !important;
		}
		body.login #login_error {
			background: #221318 !important;
			border: 1px solid rgba(239, 68, 68, 0.35) !important;
			border-left: 4px solid #ef4444 !important;
			border-radius: 12px !important;
			color: #fecaca !important;
			padding: 12px 14px !important;
			margin: 0 0 12px 0 !important;
		}
		body.login #login_error a {
			color: #fde68a !important;
		}
		body.login .privacy-policy-page-link a {
			color: #9ca3af !important;
		}
		body.login .language-switcher {
			display: none !important;
		}
	</style>
	<?php
}
add_action( 'login_head', 'autoelite_custom_login_styles', 999 );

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
 * Render the Dual-Portal Selector card (and any wrong-portal alert) above the login form.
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

	$mismatch      = isset( $_GET['ae_portal_mismatch'] ) ? sanitize_key( wp_unslash( $_GET['ae_portal_mismatch'] ) ) : '';
	$mismatch_html = '';
	if ( 'admin' === $mismatch ) {
		$mismatch_html = '<div class="ae-portal-mismatch-alert" role="alert"><strong>Salah Portal Login:</strong> Akun Anda terdaftar sebagai <strong>Administrator</strong>. Tab telah otomatis dipindahkan ke <strong>Portal Admin</strong> &mdash; silakan masuk kembali.</div>';
	} elseif ( 'editor' === $mismatch ) {
		$mismatch_html = '<div class="ae-portal-mismatch-alert" role="alert"><strong>Salah Portal Login:</strong> Akun Anda terdaftar sebagai <strong>Editor</strong>. Tab telah otomatis dipindahkan ke <strong>Portal Editor</strong> &mdash; silakan masuk kembali.</div>';
	} elseif ( 'blocked' === $mismatch ) {
		$mismatch_html = '<div class="ae-portal-mismatch-alert" role="alert"><strong>Akses Ditolak:</strong> Role akun Anda tidak memiliki izin masuk ke panel pengelolaan showroom AutoElite.</div>';
	}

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
	return ob_get_clean() . $mismatch_html . $message;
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
					url.searchParams.delete('ae_portal_mismatch');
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
