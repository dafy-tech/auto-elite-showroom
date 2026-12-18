<?php
/**
 * AutoElite Role-Based Access Control (RBAC) & User Flow Rules
 *
 * Strictly separates Administrator (owner/IT full control) and Editor
 * (showroom sales/content operations) across login portal validation,
 * post-login redirect, sidebar menus, Customizer sections, direct URL
 * enforcement, and WP Admin bar identity indicators.
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Determine whether a user is a site Administrator.
 *
 * @param WP_User|int|null $user Optional user object or ID. Defaults to current user.
 * @return bool
 */
function autoelite_is_site_admin( $user = null ) {
	if ( null === $user ) {
		return current_user_can( 'manage_options' );
	}
	return user_can( $user, 'manage_options' );
}

/**
 * Determine whether a user is a showroom Editor (content & catalog operator, non-admin).
 *
 * @param WP_User|int|null $user Optional user object or ID. Defaults to current user.
 * @return bool
 */
function autoelite_is_site_editor( $user = null ) {
	if ( autoelite_is_site_admin( $user ) ) {
		return false;
	}
	if ( null === $user ) {
		return current_user_can( 'edit_pages' );
	}
	return user_can( $user, 'edit_pages' );
}

/**
 * Return structured metadata describing the user's AutoElite role.
 *
 * @param WP_User|int|null $user Optional user object or ID.
 * @return array
 */
function autoelite_get_user_role_meta( $user = null ) {
	if ( autoelite_is_site_admin( $user ) ) {
		return array(
			'slug'       => 'admin',
			'label'      => 'Administrator',
			'badge'      => 'ADMINISTRATOR • KONTROL PENUH',
			'short_tag'  => 'ROLE: ADMINISTRATOR',
			'portal_url' => add_query_arg( 'portal', 'admin', wp_login_url() ),
			'home_url'   => admin_url( 'index.php' ),
		);
	}

	if ( autoelite_is_site_editor( $user ) ) {
		return array(
			'slug'       => 'editor',
			'label'      => 'Editor Showroom',
			'badge'      => 'EDITOR • OPERASIONAL KONTEN & KATALOG',
			'short_tag'  => 'ROLE: EDITOR',
			'portal_url' => add_query_arg( 'portal', 'editor', wp_login_url() ),
			'home_url'   => admin_url( 'index.php' ),
		);
	}

	return array(
		'slug'       => 'other',
		'label'      => 'Pengguna Terbatas',
		'badge'      => 'AKSES TERBATAS',
		'short_tag'  => 'ROLE: USER',
		'portal_url' => wp_login_url(),
		'home_url'   => home_url( '/' ),
	);
}

/**
 * Enforce strict capability boundaries for the Editor role.
 *
 * Editors receive `edit_theme_options` solely to access safe Customizer controls
 * (texts, colors, promos, WA contact, FAQ) and AI Studio Content mode, while all
 * privileged system/theme/plugin/user capabilities remain strictly stripped.
 */
function autoelite_sync_role_capabilities() {
	$editor = get_role( 'editor' );
	if ( ! $editor ) {
		return;
	}

	if ( ! $editor->has_cap( 'edit_theme_options' ) ) {
		$editor->add_cap( 'edit_theme_options' );
	}

	$forbidden_caps = array(
		'manage_options',
		'switch_themes',
		'edit_themes',
		'install_themes',
		'delete_themes',
		'activate_plugins',
		'install_plugins',
		'edit_plugins',
		'delete_plugins',
		'list_users',
		'create_users',
		'edit_users',
		'delete_users',
		'promote_users',
		'update_core',
		'update_plugins',
		'update_themes',
		'import',
		'export',
	);

	foreach ( $forbidden_caps as $cap ) {
		if ( $editor->has_cap( $cap ) ) {
			$editor->remove_cap( $cap );
		}
	}
}
add_action( 'admin_init', 'autoelite_sync_role_capabilities', 5 );
add_action( 'after_switch_theme', 'autoelite_sync_role_capabilities' );

/**
 * Map of restricted wp-admin filenames for Editor role (slug => Indonesian label).
 *
 * @return array
 */
function autoelite_get_editor_blocked_screens() {
	return array(
		'themes.php'               => 'Tema & Tampilan Sistem',
		'theme-install.php'        => 'Instalasi Tema',
		'theme-editor.php'         => 'Editor Kode Tema',
		'widgets.php'              => 'Widget Sistem',
		'site-editor.php'          => 'Full Site Editor',
		'nav-menus.php'            => 'Struktur Menu Sistem',
		'plugins.php'              => 'Plugin Website',
		'plugin-install.php'       => 'Instalasi Plugin',
		'plugin-editor.php'        => 'Editor Kode Plugin',
		'users.php'                => 'Manajemen Pengguna & Role',
		'user-new.php'             => 'Tambah Pengguna Baru',
		'tools.php'                => 'Alat Sistem',
		'import.php'               => 'Impor Data Sistem',
		'export.php'               => 'Ekspor Data Sistem',
		'site-health.php'          => 'Kesehatan Sistem',
		'export-personal-data.php' => 'Ekspor Data Pribadi',
		'erase-personal-data.php'  => 'Hapus Data Pribadi',
		'options-general.php'      => 'Pengaturan Umum Website',
		'options-writing.php'      => 'Pengaturan Penulisan',
		'options-reading.php'      => 'Pengaturan Pembacaan',
		'options-discussion.php'   => 'Pengaturan Diskusi',
		'options-media.php'        => 'Pengaturan Media Sistem',
		'options-permalink.php'    => 'Pengaturan Permalink',
		'options-privacy.php'      => 'Pengaturan Privasi',
		'options.php'              => 'Opsi Sistem Inti',
		'update-core.php'          => 'Pembaruan WordPress',
		'edit-comments.php'        => 'Komentar Sistem',
	);
}

/**
 * Determine whether a target URL belongs to an Admin-only wp-admin route.
 *
 * @param string $url Target URL to check.
 * @return bool
 */
function autoelite_is_admin_only_url( $url ) {
	if ( ! is_string( $url ) || '' === trim( $url ) ) {
		return false;
	}

	$parsed = wp_parse_url( $url );
	$path   = isset( $parsed['path'] ) ? basename( $parsed['path'] ) : '';
	$query  = array();
	if ( ! empty( $parsed['query'] ) ) {
		parse_str( $parsed['query'], $query );
	}

	$blocked_screens = autoelite_get_editor_blocked_screens();
	if ( '' !== $path && isset( $blocked_screens[ $path ] ) ) {
		return true;
	}

	$page = isset( $query['page'] ) ? sanitize_key( (string) $query['page'] ) : '';
	if ( '' !== $page && ( 0 === strpos( $page, 'w3tc_' ) || 0 === strpos( $page, 'loginizer' ) ) ) {
		return true;
	}

	$action = isset( $query['action'] ) ? sanitize_key( (string) $query['action'] ) : '';
	if ( 'autoelite_import_demo_cars' === $action ) {
		return true;
	}

	return false;
}

/**
 * Validate login portal choice AFTER WordPress verifies password validity.
 *
 * Running at priority 30 ensures invalid passwords still return standard generic
 * WordPress errors (preventing username or role enumeration). Once credentials
 * succeed, Admin accounts must log in via Portal Admin and Editor accounts via
 * Portal Editor when the portal tab selector is submitted.
 *
 * @param WP_User|WP_Error|null $user     Authenticated user or prior error.
 * @param string                $username Submitted login username.
 * @param string                $password Submitted password.
 * @return WP_User|WP_Error|null
 */
function autoelite_enforce_login_portal_rules( $user, $username, $password ) {
	if ( ! ( $user instanceof WP_User ) ) {
		return $user;
	}

	$is_admin  = autoelite_is_site_admin( $user );
	$is_editor = autoelite_is_site_editor( $user );

	if ( ! $is_admin && ! $is_editor ) {
		wp_safe_redirect(
			add_query_arg(
				array(
					'ae_portal_mismatch' => 'blocked',
				),
				wp_login_url()
			)
		);
		exit;
	}

	if ( ! isset( $_POST['ae_login_portal'] ) ) {
		return $user;
	}

	$portal = sanitize_key( wp_unslash( $_POST['ae_login_portal'] ) );

	// Redirect cleanly instead of returning WP_Error so valid credentials on the
	// wrong portal tab NEVER trigger wp_login_failed / Loginizer IP lockouts.
	if ( 'admin' === $portal && ! $is_admin ) {
		wp_safe_redirect(
			add_query_arg(
				array(
					'portal'             => 'editor',
					'ae_portal_mismatch' => 'editor',
				),
				wp_login_url()
			)
		);
		exit;
	}

	if ( 'editor' === $portal && $is_admin ) {
		wp_safe_redirect(
			add_query_arg(
				array(
					'portal'             => 'admin',
					'ae_portal_mismatch' => 'admin',
				),
				wp_login_url()
			)
		);
		exit;
	}

	return $user;
}
add_filter( 'authenticate', 'autoelite_enforce_login_portal_rules', 30, 3 );

/**
 * Route Administrator and Editor cleanly after successful login.
 *
 * @param string           $redirect_to           Default destination URL.
 * @param string           $requested_redirect_to Requested redirect_to query parameter.
 * @param WP_User|WP_Error $user                  Authenticated user object.
 * @return string
 */
function autoelite_role_login_redirect( $redirect_to, $requested_redirect_to, $user ) {
	if ( ! ( $user instanceof WP_User ) ) {
		return $redirect_to;
	}

	if ( autoelite_is_site_admin( $user ) ) {
		if ( ! empty( $requested_redirect_to ) && false !== strpos( $requested_redirect_to, '/wp-admin' ) ) {
			return $requested_redirect_to;
		}
		return admin_url( 'index.php' );
	}

	if ( autoelite_is_site_editor( $user ) ) {
		if (
			! empty( $requested_redirect_to )
			&& false !== strpos( $requested_redirect_to, '/wp-admin' )
			&& ! autoelite_is_admin_only_url( $requested_redirect_to )
		) {
			return $requested_redirect_to;
		}
		return admin_url( 'index.php' );
	}

	return home_url( '/' );
}
add_filter( 'login_redirect', 'autoelite_role_login_redirect', 20, 3 );

/**
 * Send users back to their matching login portal tab after logging out.
 *
 * @param string           $redirect_to           Default logout redirect URL.
 * @param string           $requested_redirect_to Requested redirect URL.
 * @param WP_User|WP_Error $user                  User who just logged out.
 * @return string
 */
function autoelite_role_logout_redirect( $redirect_to, $requested_redirect_to, $user ) {
	if ( ! empty( $requested_redirect_to ) ) {
		return $requested_redirect_to;
	}
	if ( $user instanceof WP_User ) {
		$portal = autoelite_is_site_admin( $user ) ? 'admin' : ( autoelite_is_site_editor( $user ) ? 'editor' : '' );
		if ( '' !== $portal ) {
			return add_query_arg(
				array(
					'portal'    => $portal,
					'loggedout' => 'true',
				),
				wp_login_url()
			);
		}
	}
	return $redirect_to;
}
add_filter( 'logout_redirect', 'autoelite_role_logout_redirect', 20, 3 );

/**
 * Server-side direct URL access guard inside /wp-admin for Editor role.
 *
 * Even if an Editor manually types /wp-admin/plugins.php, /wp-admin/users.php,
 * /wp-admin/themes.php, /wp-admin/options-general.php, or W3TC/Loginizer URLs,
 * access is blocked server-side and redirected safely to Editor Hub with a notice.
 */
function autoelite_guard_editor_direct_admin_urls() {
	if ( ! is_admin() || wp_doing_ajax() || ( defined( 'DOING_CRON' ) && DOING_CRON ) ) {
		return;
	}

	if ( ! is_user_logged_in() || autoelite_is_site_admin() ) {
		return;
	}

	if ( ! autoelite_is_site_editor() ) {
		wp_safe_redirect( home_url( '/' ) );
		exit;
	}

	global $pagenow;
	$current_file    = is_string( $pagenow ) ? $pagenow : '';
	$blocked_screens = autoelite_get_editor_blocked_screens();
	$blocked_area    = '';

	if ( '' !== $current_file && isset( $blocked_screens[ $current_file ] ) ) {
		$blocked_area = $current_file;
	}

	if ( '' === $blocked_area && isset( $_GET['page'] ) ) {
		$page = sanitize_key( wp_unslash( $_GET['page'] ) );
		if ( 0 === strpos( $page, 'w3tc_' ) ) {
			$blocked_area = 'w3tc';
		} elseif ( 0 === strpos( $page, 'loginizer' ) ) {
			$blocked_area = 'loginizer';
		}
	}

	if ( '' === $blocked_area && isset( $_GET['action'] ) ) {
		$action = sanitize_key( wp_unslash( $_GET['action'] ) );
		if ( 'autoelite_import_demo_cars' === $action ) {
			$blocked_area = 'demo_import';
		}
	}

	if ( '' !== $blocked_area ) {
		wp_safe_redirect(
			add_query_arg(
				array(
					'ae_restricted' => sanitize_key( $blocked_area ),
				),
				admin_url( 'index.php' )
			)
		);
		exit;
	}
}
add_action( 'admin_init', 'autoelite_guard_editor_direct_admin_urls', 1 );
add_action( 'admin_page_access_denied', 'autoelite_guard_editor_direct_admin_urls', 1 );

/**
 * Tailor sidebar menu for Editor so only showroom operational menus appear,
 * replacing the Appearance submenu clutter with a direct "Edit Tampilan" entry.
 */
function autoelite_filter_editor_admin_menu() {
	if ( autoelite_is_site_admin() || ! autoelite_is_site_editor() ) {
		return;
	}

	$menus_to_remove = array(
		'themes.php',
		'plugins.php',
		'users.php',
		'tools.php',
		'options-general.php',
		'edit-comments.php',
		'w3tc_dashboard',
		'loginizer',
	);

	foreach ( $menus_to_remove as $slug ) {
		remove_menu_page( $slug );
	}

	add_menu_page(
		__( 'Edit Tampilan Showroom', 'autoelite' ),
		__( 'Edit Tampilan', 'autoelite' ),
		'edit_theme_options',
		'customize.php',
		'',
		'dashicons-admin-customizer',
		59
	);
}
add_action( 'admin_menu', 'autoelite_filter_editor_admin_menu', 999 );

/**
 * Remove privileged Customizer sections (Additional CSS & Theme Switcher) for Editors.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function autoelite_restrict_editor_customizer( $wp_customize ) {
	if ( autoelite_is_site_admin() ) {
		return;
	}
	$wp_customize->remove_section( 'custom_css' );
	$wp_customize->remove_panel( 'themes' );
}
add_action( 'customize_register', 'autoelite_restrict_editor_customizer', 999 );

/**
 * Clean up WP Admin Bar nodes for Editors and add a clear Role Identity Pill
 * for both Administrator and Editor across every /wp-admin screen.
 *
 * @param WP_Admin_Bar $wp_admin_bar Admin bar object.
 */
function autoelite_customize_role_admin_bar( $wp_admin_bar ) {
	if ( ! is_admin() || ! is_user_logged_in() ) {
		return;
	}

	$role_meta = autoelite_get_user_role_meta();

	if ( 'editor' === $role_meta['slug'] ) {
		$nodes_to_remove = array(
			'updates',
			'comments',
			'new-user',
			'themes',
			'widgets',
			'menus',
			'w3tc',
			'performance',
		);
		foreach ( $nodes_to_remove as $node_id ) {
			$wp_admin_bar->remove_node( $node_id );
		}
	}

	if ( in_array( $role_meta['slug'], array( 'admin', 'editor' ), true ) ) {
		$wp_admin_bar->add_node(
			array(
				'id'     => 'autoelite-role-pill',
				'parent' => 'top-secondary',
				'title'  => '<span class="ae-bar-role-pill ae-bar-role-pill--' . esc_attr( $role_meta['slug'] ) . '">' . esc_html( $role_meta['short_tag'] ) . '</span>',
				'href'   => admin_url( 'index.php' ),
				'meta'   => array(
					'title' => sprintf(
						/* translators: %s: active role label */
						__( 'Anda login dengan role %s', 'autoelite' ),
						$role_meta['label']
					),
				),
			)
		);
	}
}
add_action( 'admin_bar_menu', 'autoelite_customize_role_admin_bar', 999 );

/**
 * Add role CSS class to WP Admin <body> element.
 *
 * @param string $classes Existing body classes.
 * @return string
 */
function autoelite_add_role_admin_body_class( $classes ) {
	$role_meta = autoelite_get_user_role_meta();
	if ( 'admin' === $role_meta['slug'] ) {
		$classes .= ' ae-role-admin';
	} elseif ( 'editor' === $role_meta['slug'] ) {
		$classes .= ' ae-role-editor';
	}
	return $classes;
}
add_filter( 'admin_body_class', 'autoelite_add_role_admin_body_class' );

/**
 * Inline styles for the WP Admin Bar Role Pill across all wp-admin pages.
 */
function autoelite_role_admin_bar_styles() {
	if ( ! is_admin() || ! is_user_logged_in() ) {
		return;
	}
	?>
	<style id="autoelite-role-bar-css">
		#wp-admin-bar-autoelite-role-pill > a.ab-item {
			display: inline-flex !important;
			align-items: center !important;
			height: 32px !important;
			padding: 0 8px !important;
			background: transparent !important;
		}
		.ae-bar-role-pill {
			display: inline-flex;
			align-items: center;
			padding: 3px 10px;
			border-radius: 999px;
			font-size: 11px;
			font-weight: 700;
			letter-spacing: 0.06em;
			line-height: 1.2;
		}
		.ae-bar-role-pill--admin {
			background: rgba(230, 188, 90, 0.18);
			color: #f4d27a;
			border: 1px solid rgba(230, 188, 90, 0.45);
		}
		.ae-bar-role-pill--editor {
			background: rgba(56, 189, 248, 0.18);
			color: #7dd3fc;
			border: 1px solid rgba(56, 189, 248, 0.45);
		}
		.ae-restricted-notice {
			border-left-color: #0284c7 !important;
			background: #f0f9ff !important;
			color: #0c4a6e !important;
			padding: 12px 16px !important;
			border-radius: 8px;
		}
	</style>
	<?php
}
add_action( 'admin_head', 'autoelite_role_admin_bar_styles' );

/**
 * Show a clear Indonesian notice when an Editor is redirected from a restricted Admin-only page.
 */
function autoelite_render_restricted_access_notice() {
	if ( ! isset( $_GET['ae_restricted'] ) || ! autoelite_is_site_editor() ) {
		return;
	}

	$key             = sanitize_key( wp_unslash( $_GET['ae_restricted'] ) );
	$blocked_screens = autoelite_get_editor_blocked_screens();

	$extra_labels = array(
		'w3tc'        => 'Pengaturan Cache & Performa (W3 Total Cache)',
		'loginizer'   => 'Pengaturan Keamanan Login (Loginizer)',
		'demo_import' => 'Impor / Reset Data Demo Mobil',
	);

	// Restore dot for filenames sanitized via sanitize_key (e.g. pluginsphp -> plugins.php)
	$area_label = 'Halaman Sistem Administrator';
	if ( isset( $extra_labels[ $key ] ) ) {
		$area_label = $extra_labels[ $key ];
	} else {
		foreach ( $blocked_screens as $file => $label ) {
			if ( sanitize_key( $file ) === $key ) {
				$area_label = $label;
				break;
			}
		}
	}
	?>
	<div class="notice notice-warning is-dismissible ae-restricted-notice">
		<p>
			<strong>Akses Dibatasi (Role Editor):</strong> Halaman <strong><?php echo esc_html( $area_label ); ?></strong> hanya dapat diakses oleh <strong>Administrator</strong>. Gunakan menu operasional Editor (Daftar Mobil, Testimoni, Edit Tampilan, atau AI Studio) atau hubungi Administrator showroom bila membutuhkan perubahan sistem.
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'autoelite_render_restricted_access_notice' );
