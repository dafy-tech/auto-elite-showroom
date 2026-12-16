<?php
/**
 * Custom Post Type Testimoni / Ulasan & Moderation System
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * 1. Register Custom Post Type Testimoni
 */
function autoelite_register_cpt_testimoni() {
    $labels = array(
        'name'                  => _x( 'Testimoni', 'Post type general name', 'autoelite' ),
        'singular_name'         => _x( 'Testimoni', 'Post type singular name', 'autoelite' ),
        'menu_name'             => _x( 'Testimoni / Ulasan', 'Admin Menu text', 'autoelite' ),
        'name_admin_bar'        => _x( 'Testimoni', 'Add New on Toolbar', 'autoelite' ),
        'add_new'               => __( 'Tambah Testimoni Baru', 'autoelite' ),
        'add_new_item'          => __( 'Tambah Testimoni Klien Baru', 'autoelite' ),
        'new_item'              => __( 'Testimoni Baru', 'autoelite' ),
        'edit_item'             => __( 'Edit Testimoni', 'autoelite' ),
        'view_item'             => __( 'Lihat Testimoni', 'autoelite' ),
        'all_items'             => __( 'Semua Testimoni', 'autoelite' ),
        'search_items'          => __( 'Cari Testimoni', 'autoelite' ),
        'not_found'             => __( 'Belum ada testimoni klien.', 'autoelite' ),
        'not_found_in_trash'    => __( 'Tidak ada testimoni di kotak sampah.', 'autoelite' ),
        'featured_image'        => _x( 'Foto Klien', 'Overrides the “Set featured image” phrase', 'autoelite' ),
        'set_featured_image'    => _x( 'Pilih Foto Klien', 'Overrides the “Set featured image” phrase', 'autoelite' ),
        'remove_featured_image' => _x( 'Hapus Foto Klien', 'Overrides the “Remove featured image” phrase', 'autoelite' ),
        'use_featured_image'    => _x( 'Gunakan sebagai Foto Klien', 'Overrides the “Use as featured image” phrase', 'autoelite' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => false,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'testimoni' ),
        'capability_type'    => 'post',
        'has_archive'        => false,
        'hierarchical'       => false,
        'menu_position'      => 6,
        'menu_icon'          => 'dashicons-testimonial',
        'supports'           => array( 'title', 'editor', 'thumbnail' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'testimoni', $args );
}
add_action( 'init', 'autoelite_register_cpt_testimoni' );

/**
 * 2. Add Meta Boxes for Testimoni Details (Role/City & Star Rating)
 */
function autoelite_add_testimoni_metaboxes() {
    add_meta_box(
        'autoelite_testimoni_details_mb',
        __( 'Detail Ulasan & Rating Klien', 'autoelite' ),
        'autoelite_render_testimoni_metabox',
        'testimoni',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'autoelite_add_testimoni_metaboxes' );

function autoelite_render_testimoni_metabox( $post ) {
    wp_nonce_field( 'autoelite_save_testimoni_meta', 'autoelite_testimoni_nonce' );

    $role   = get_post_meta( $post->ID, '_client_role_city', true );
    if ( '' === $role ) {
        $role = get_post_meta( $post->ID, '_autoelite_testi_role', true );
    }

    $rating = get_post_meta( $post->ID, '_client_rating', true );
    if ( '' === $rating ) {
        $rating = get_post_meta( $post->ID, '_autoelite_testi_rating', true );
    }
    if ( '' === $rating ) {
        $rating = 5;
    }
    ?>
    <div style="padding: 12px 0; font-family: inherit;">
        <div style="margin-bottom: 16px;">
            <label for="autoelite_testi_role" style="display: block; font-weight: 600; margin-bottom: 6px; color: #1e293b;">
                <?php esc_html_e( 'Pekerjaan / Kota Klien (Opsional):', 'autoelite' ); ?>
            </label>
            <input type="text" id="autoelite_testi_role" name="autoelite_testi_role" value="<?php echo esc_attr( $role ); ?>" style="width: 100%; max-width: 500px; padding: 8px 12px; border-radius: 8px; border: 1px solid #cbd5e1;" placeholder="Contoh: Pengusaha, Jakarta Selatan" />
        </div>

        <div>
            <label for="autoelite_testi_rating" style="display: block; font-weight: 600; margin-bottom: 6px; color: #1e293b;">
                <?php esc_html_e( 'Rating Bintang (1 - 5):', 'autoelite' ); ?>
            </label>
            <select id="autoelite_testi_rating" name="autoelite_testi_rating" style="padding: 8px 12px; border-radius: 8px; border: 1px solid #cbd5e1;">
                <?php for ( $r = 5; $r >= 1; $r-- ) : ?>
                    <option value="<?php echo $r; ?>" <?php selected( intval( $rating ), $r ); ?>>
                        <?php echo $r . ' Bintang ' . str_repeat( '★', $r ); ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
    </div>
    <?php
}

function autoelite_save_testimoni_meta( $post_id ) {
    if ( ! isset( $_POST['autoelite_testimoni_nonce'] ) || ! wp_verify_nonce( $_POST['autoelite_testimoni_nonce'], 'autoelite_save_testimoni_meta' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( ! current_user_can( 'edit_post', $post_id ) ) {
        return;
    }

    if ( isset( $_POST['autoelite_testi_role'] ) ) {
        $role = sanitize_text_field( $_POST['autoelite_testi_role'] );
        update_post_meta( $post_id, '_client_role_city', $role );
        update_post_meta( $post_id, '_autoelite_testi_role', $role );
    }

    if ( isset( $_POST['autoelite_testi_rating'] ) ) {
        $rating = min( 5, max( 1, intval( $_POST['autoelite_testi_rating'] ) ) );
        update_post_meta( $post_id, '_client_rating', $rating );
        update_post_meta( $post_id, '_autoelite_testi_rating', $rating );
    }
}
add_action( 'save_post_testimoni', 'autoelite_save_testimoni_meta' );

/**
 * 3. Custom Admin Columns in Edit Screen
 */
function autoelite_testimoni_columns( $columns ) {
    $new_cols = array(
        'cb'          => $columns['cb'],
        'title'       => __( 'Nama Klien', 'autoelite' ),
        'rating'      => __( 'Rating', 'autoelite' ),
        'role'        => __( 'Pekerjaan / Kota', 'autoelite' ),
        'quote'       => __( 'Isi Ulasan', 'autoelite' ),
        'date'        => $columns['date'],
    );
    return $new_cols;
}
add_filter( 'manage_testimoni_posts_columns', 'autoelite_testimoni_columns' );

function autoelite_testimoni_custom_column( $column, $post_id ) {
    switch ( $column ) {
        case 'rating':
            $rating = intval( get_post_meta( $post_id, '_client_rating', true ) ?: ( get_post_meta( $post_id, '_autoelite_testi_rating', true ) ?: 5 ) );
            echo '<span style="color: #f59e0b; font-size: 16px;">' . str_repeat( '★', $rating ) . '</span> <span style="color: #94a3b8; font-size: 12px;">(' . $rating . '/5)</span>';
            break;
        case 'role':
            $role = get_post_meta( $post_id, '_client_role_city', true ) ?: get_post_meta( $post_id, '_autoelite_testi_role', true );
            echo ! empty( $role ) ? esc_html( $role ) : '<span style="color: #94a3b8;">-</span>';
            break;
        case 'quote':
            $content = get_post_field( 'post_content', $post_id );
            echo esc_html( wp_trim_words( $content, 12, '...' ) );
            break;
    }
}
add_action( 'manage_testimoni_posts_custom_column', 'autoelite_testimoni_custom_column', 10, 2 );

/**
 * 4. Helper Function: Render Single Testimonial Card HTML
 */
function autoelite_render_single_testimonial_card( $name, $role, $rating, $quote, $photo = '', $extra_class = '' ) {
    $rating = intval( $rating );
    if ( $rating < 1 ) $rating = 5;
    if ( $rating > 5 ) $rating = 5;
    ?>
    <div class="testimonial-card p-8 rounded-2xl bg-white flex flex-col justify-between <?php echo esc_attr( $extra_class ); ?>">
        <div>
            <div class="flex items-center gap-4 mb-4">
                <?php if ( ! empty( $photo ) ) : ?>
                    <img alt="Foto <?php echo esc_attr( $name ); ?>" class="w-14 h-14 rounded-full object-cover border-2 border-gold shadow-sm" width="56" height="56" src="<?php echo esc_url( $photo ); ?>" loading="lazy" decoding="async"/>
                <?php else : ?>
                    <div class="w-14 h-14 rounded-full bg-gold-gradient text-white font-bold text-xl flex items-center justify-center border-2 border-gold shadow-sm uppercase shrink-0" aria-hidden="true">
                        <?php echo esc_html( mb_substr( $name, 0, 1 ) ); ?>
                    </div>
                <?php endif; ?>
                <div>
                    <h3 class="font-bold text-zinc-900 text-lg leading-tight"><?php echo esc_html( $name ); ?></h3>
                    <?php if ( ! empty( $role ) ) : ?>
                        <p class="text-xs text-zinc-600 font-medium mt-0.5"><?php echo esc_html( $role ); ?></p>
                    <?php endif; ?>
                    <div role="img" class="flex items-center gap-1 text-gold text-sm mt-1" aria-label="Rating <?php echo esc_attr( $rating ); ?> dari 5 bintang">
                        <?php
                        for ( $s = 1; $s <= 5; $s++ ) {
                            if ( $s <= $rating ) {
                                echo '<i class="fas fa-star" aria-hidden="true"></i>';
                            } else {
                                echo '<i class="far fa-star text-zinc-300" aria-hidden="true"></i>';
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>
            <p class="text-zinc-600 leading-relaxed testi-card-quote">&ldquo;<?php echo esc_html( $quote ); ?>&rdquo;</p>
        </div>
    </div>
    <?php
}

/**
 * 5. AJAX Handler: Submit Review (Pending Review Moderation)
 */
function autoelite_submit_review_ajax_handler() {
    check_ajax_referer( 'autoelite_review_nonce', 'security' );

    $ip_key = 'ae_review_rl_' . md5( sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? 'unknown' ) ) );
    if ( get_transient( $ip_key ) ) {
        wp_send_json_error( array(
            'message' => __( 'Mohon tunggu beberapa saat sebelum mengirim ulasan berikutnya.', 'autoelite' ),
        ), 429 );
    }

    $nama      = mb_substr( sanitize_text_field( wp_unslash( $_POST['nama'] ?? '' ) ), 0, 100 );
    $role_city = mb_substr( sanitize_text_field( wp_unslash( $_POST['role_city'] ?? ( $_POST['role'] ?? '' ) ) ), 0, 120 );
    $rating    = min( 5, max( 1, intval( $_POST['rating'] ?? 5 ) ) );
    $pesan     = mb_substr( sanitize_textarea_field( wp_unslash( $_POST['pesan'] ?? ( $_POST['message'] ?? '' ) ) ), 0, 1000 );

    if ( empty( $nama ) || empty( $pesan ) ) {
        wp_send_json_error( array(
            'message' => __( 'Mohon lengkapi Nama Lengkap dan Pesan Ulasan Anda.', 'autoelite' ),
        ) );
    }

    // Insert new post into CPT testimoni with status PENDING (Pending Review Moderation)
    $post_id = wp_insert_post( array(
        'post_title'   => $nama,
        'post_content' => $pesan,
        'post_status'  => 'pending',
        'post_type'    => 'testimoni',
    ) );

    if ( is_wp_error( $post_id ) ) {
        wp_send_json_error( array(
            'message' => __( 'Gagal mengirim ulasan. Silakan coba lagi.', 'autoelite' ),
        ) );
    }

    set_transient( $ip_key, 1, 30 );

    // Save meta data (supporting both _client_* and _autoelite_* keys)
    update_post_meta( $post_id, '_client_role_city', $role_city );
    update_post_meta( $post_id, '_client_rating', $rating );
    update_post_meta( $post_id, '_autoelite_testi_role', $role_city );
    update_post_meta( $post_id, '_autoelite_testi_rating', $rating );

    wp_send_json_success( array(
        'status'  => 'success',
        'message' => __( 'Terima kasih! Ulasan Anda berhasil dikirim dan sedang menunggu persetujuan admin sebelum ditampilkan.', 'autoelite' ),
        'post_id' => $post_id,
    ) );
}
add_action( 'wp_ajax_autoelite_submit_review', 'autoelite_submit_review_ajax_handler' );
add_action( 'wp_ajax_nopriv_autoelite_submit_review', 'autoelite_submit_review_ajax_handler' );

/**
 * 6. Auto-Seeder: Insert 3 Default Published Testimonials
 */
function autoelite_seed_default_testimonials() {
    if ( get_option( 'autoelite_testimonials_seeded_v1' ) ) {
        return;
    }

    $default_items = array(
        array(
            'nama'   => 'Budi Santoso',
            'role'   => 'Klien Prioritas, Jakarta',
            'rating' => 5,
            'pesan'  => 'Pembelian mobil di AutoElite sangat eksklusif. Timnya profesional, mobil dalam kondisi sempurna, dan layanan VIP luar biasa.',
            'photo'  => 'https://randomuser.me/api/portraits/men/32.jpg',
        ),
        array(
            'nama'   => 'Sari Indah',
            'role'   => 'Eksekutif Muda, Surabaya',
            'rating' => 5,
            'pesan'  => 'Harga kompetitif dan proses pembiayaan sangat mudah. Saya mendapatkan mobil impian dengan pelayanan kelas dunia.',
            'photo'  => 'https://randomuser.me/api/portraits/women/44.jpg',
        ),
        array(
            'nama'   => 'Ahmad Fauzi',
            'role'   => 'Kolektor Mobil, Bandung',
            'rating' => 5,
            'pesan'  => 'Layanan purna jual sangat memuaskan. AutoElite benar-benar mengutamakan kepuasan klien.',
            'photo'  => 'https://randomuser.me/api/portraits/men/76.jpg',
        ),
    );

    foreach ( $default_items as $item ) {
        $existing_query = new WP_Query( array(
            'post_type'              => 'testimoni',
            'title'                  => $item['nama'],
            'post_status'            => 'any',
            'posts_per_page'         => 1,
            'no_found_rows'          => true,
            'update_post_meta_cache' => false,
            'update_post_term_cache' => false,
        ) );

        if ( ! $existing_query->have_posts() ) {
            $post_id = wp_insert_post( array(
                'post_title'   => $item['nama'],
                'post_content' => $item['pesan'],
                'post_status'  => 'publish',
                'post_type'    => 'testimoni',
            ) );

            if ( $post_id && ! is_wp_error( $post_id ) ) {
                update_post_meta( $post_id, '_client_role_city', $item['role'] );
                update_post_meta( $post_id, '_client_rating', $item['rating'] );
                update_post_meta( $post_id, '_autoelite_testi_role', $item['role'] );
                update_post_meta( $post_id, '_autoelite_testi_rating', $item['rating'] );
                update_post_meta( $post_id, '_client_avatar_url', $item['photo'] );
            }
        }
        wp_reset_postdata();
    }

    update_option( 'autoelite_testimonials_seeded_v1', 1 );
}
add_action( 'init', 'autoelite_seed_default_testimonials', 20 );

