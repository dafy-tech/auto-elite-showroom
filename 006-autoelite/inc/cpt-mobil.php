<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function autoelite_register_cpt_mobil() {
    $labels = array(
        'name'                  => _x( 'Daftar Mobil', 'Post type general name', 'autoelite' ),
        'singular_name'         => _x( 'Mobil', 'Post type singular name', 'autoelite' ),
        'menu_name'             => _x( 'Daftar Mobil', 'Admin Menu text', 'autoelite' ),
        'name_admin_bar'        => _x( 'Mobil', 'Add New on Toolbar', 'autoelite' ),
        'add_new'               => __( 'Tambah Mobil Baru', 'autoelite' ),
        'add_new_item'          => __( 'Tambah Unit Mobil Baru', 'autoelite' ),
        'new_item'              => __( 'Mobil Baru', 'autoelite' ),
        'edit_item'             => __( 'Edit Data Mobil', 'autoelite' ),
        'view_item'             => __( 'Lihat Unit Mobil', 'autoelite' ),
        'all_items'             => __( 'Semua Koleksi Mobil', 'autoelite' ),
        'search_items'          => __( 'Cari Mobil', 'autoelite' ),
        'parent_item_colon'     => __( 'Induk Mobil:', 'autoelite' ),
        'not_found'             => __( 'Tidak ada unit mobil ditemukan.', 'autoelite' ),
        'not_found_in_trash'    => __( 'Tidak ada unit mobil di kotak sampah.', 'autoelite' ),
        'featured_image'        => _x( 'Foto Utama Mobil', 'Overrides the “Set featured image” phrase', 'autoelite' ),
        'set_featured_image'    => _x( 'Pilih Foto Utama Mobil', 'Overrides the “Set featured image” phrase', 'autoelite' ),
        'remove_featured_image' => _x( 'Hapus Foto Utama', 'Overrides the “Remove featured image” phrase', 'autoelite' ),
        'use_featured_image'    => _x( 'Gunakan sebagai Foto Utama', 'Overrides the “Use as featured image” phrase', 'autoelite' ),
        'archives'              => _x( 'Arsip Mobil', 'The post type archive label used in nav menus', 'autoelite' ),
        'attributes'            => _x( 'Atribut Mobil', 'The post type attributes label used in nav menus', 'autoelite' ),
        'insert_into_item'      => _x( 'Sisipkan ke dalam data mobil', 'Overrides the “Insert into post”/”Insert into page” phrase', 'autoelite' ),
        'uploaded_to_this_item' => _x( 'Diunggah untuk mobil ini', 'Overrides the “Uploaded to this post”/”Uploaded to this page” phrase', 'autoelite' ),
        'filter_items_list'     => _x( 'Saring daftar mobil', 'Screen reader text for the filter links', 'autoelite' ),
        'items_list_navigation' => _x( 'Navigasi daftar mobil', 'Screen reader text for the pagination', 'autoelite' ),
        'items_list'            => _x( 'Daftar mobil', 'Screen reader text for the items list', 'autoelite' ),
    );

    $args = array(
        'labels'             => $labels,
        'public'             => true,
        'publicly_queryable' => true,
        'show_ui'            => true,
        'show_in_menu'       => true,
        'query_var'          => true,
        'rewrite'            => array( 'slug' => 'mobil' ),
        'capability_type'    => 'post',
        'has_archive'        => true,
        'hierarchical'       => false,
        'menu_position'      => 5,
        'menu_icon'          => 'dashicons-car',
        'supports'           => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
        'show_in_rest'       => true,
    );

    register_post_type( 'mobil', $args );
}
add_action( 'init', 'autoelite_register_cpt_mobil' );

function autoelite_register_taxonomy_kategori_mobil() {
    $labels = array(
        'name'              => _x( 'Kategori Mobil', 'taxonomy general name', 'autoelite' ),
        'singular_name'     => _x( 'Kategori Mobil', 'taxonomy singular name', 'autoelite' ),
        'search_items'      => __( 'Cari Kategori Mobil', 'autoelite' ),
        'all_items'         => __( 'Semua Kategori', 'autoelite' ),
        'parent_item'       => __( 'Induk Kategori', 'autoelite' ),
        'parent_item_colon' => __( 'Induk Kategori:', 'autoelite' ),
        'edit_item'         => __( 'Edit Kategori', 'autoelite' ),
        'update_item'       => __( 'Perbarui Kategori', 'autoelite' ),
        'add_new_item'      => __( 'Tambah Kategori Mobil Baru', 'autoelite' ),
        'new_item_name'     => __( 'Nama Kategori Baru', 'autoelite' ),
        'menu_name'         => __( 'Kategori Mobil', 'autoelite' ),
    );

    $args = array(
        'hierarchical'      => true,
        'labels'            => $labels,
        'show_ui'           => true,
        'show_admin_column' => true,
        'query_var'         => true,
        'rewrite'           => array( 'slug' => 'kategori-mobil' ),
        'show_in_rest'      => true,
    );

    register_taxonomy( 'kategori_mobil', array( 'mobil' ), $args );
}
add_action( 'init', 'autoelite_register_taxonomy_kategori_mobil' );

function autoelite_add_mobil_meta_boxes() {
    add_meta_box(
        'autoelite_mobil_specs',
        __( '⚡ Spesifikasi & Detail Mobil (AutoElite)', 'autoelite' ),
        'autoelite_render_mobil_specs_metabox',
        'mobil',
        'normal',
        'high'
    );
}
add_action( 'add_meta_boxes', 'autoelite_add_mobil_meta_boxes' );

function autoelite_render_mobil_specs_metabox( $post ) {
    wp_nonce_field( 'autoelite_save_mobil_specs', 'autoelite_mobil_specs_nonce' );

    $harga        = get_post_meta( $post->ID, '_autoelite_harga', true );
    $tahun        = get_post_meta( $post->ID, '_autoelite_tahun', true );
    $transmisi    = get_post_meta( $post->ID, '_autoelite_transmisi', true );
    $bahan_bakar  = get_post_meta( $post->ID, '_autoelite_bahan_bakar', true );
    $kilometer    = get_post_meta( $post->ID, '_autoelite_kilometer', true );
    $konsumsi_bbm = get_post_meta( $post->ID, '_autoelite_konsumsi_bbm', true );
    $badge        = get_post_meta( $post->ID, '_autoelite_badge', true );
    $rating       = get_post_meta( $post->ID, '_autoelite_rating', true );
    $brand        = get_post_meta( $post->ID, '_autoelite_brand', true );
    ?>
    <div class="autoelite-metabox-container">
        
        <!-- Header Banner Meta Box -->
        <div class="autoelite-metabox-banner">
            <div class="autoelite-metabox-brand">
                <span class="brand-crown">👑</span>
                <span class="brand-name">AUTOELITE DEALER SPECIFICATIONS</span>
            </div>
            <p class="autoelite-metabox-tagline">
                Kelola spesifikasi detail, harga jual, parameter teknis, dan lencana promosi armada mobil mewah Anda secara terpadu.
            </p>
        </div>

        <!-- Section 1: Informasi Utama & Harga -->
        <div class="autoelite-metabox-card">
            <div class="autoelite-card-header">
                <div class="header-icon-wrap">
                    <span class="dashicons dashicons-money-alt"></span>
                </div>
                <div>
                    <h4 class="header-title">1. Informasi Utama &amp; Harga Unit</h4>
                    <p class="header-subtitle">Harga jual, merek kendaraan, dan tahun rilis unit mobil</p>
                </div>
            </div>

            <div class="autoelite-grid-3">
                <div class="autoelite-form-field">
                    <label for="autoelite_harga">
                        <span class="field-icon">💰</span> Harga Unit (Rp) <span class="req-star">*</span>
                    </label>
                    <input type="text" id="autoelite_harga" name="autoelite_harga" value="<?php echo esc_attr( $harga ); ?>" placeholder="Contoh: Rp 650 Juta atau 650.000.000" class="autoelite-input" />
                    <span class="field-hint">Tulis nominal harga (misal: "Rp 650 Juta" atau "Rp 1,2 Miliar").</span>
                </div>

                <div class="autoelite-form-field">
                    <label for="autoelite_brand">
                        <span class="field-icon">🏷️</span> Merek / Brand <span class="req-star">*</span>
                    </label>
                    <select id="autoelite_brand" name="autoelite_brand" class="autoelite-select">
                        <option value="">-- Pilih Merek --</option>
                        <option value="toyota" <?php selected( $brand, 'toyota' ); ?>>Toyota</option>
                        <option value="honda" <?php selected( $brand, 'honda' ); ?>>Honda</option>
                        <option value="mitsubishi" <?php selected( $brand, 'mitsubishi' ); ?>>Mitsubishi</option>
                        <option value="bmw" <?php selected( $brand, 'bmw' ); ?>>BMW</option>
                        <option value="mercedes" <?php selected( $brand, 'mercedes' ); ?>>Mercedes-Benz</option>
                        <option value="suzuki" <?php selected( $brand, 'suzuki' ); ?>>Suzuki</option>
                        <option value="lainnya" <?php selected( $brand, 'lainnya' ); ?>>Lainnya</option>
                    </select>
                    <span class="field-hint">Digunakan untuk filter merek di katalog.</span>
                </div>

                <div class="autoelite-form-field">
                    <label for="autoelite_tahun">
                        <span class="field-icon">📅</span> Tahun Rilis
                    </label>
                    <input type="text" id="autoelite_tahun" name="autoelite_tahun" value="<?php echo esc_attr( $tahun ); ?>" placeholder="Contoh: 2023" class="autoelite-input" />
                    <span class="field-hint">Tahun perakitan atau tahun registrasi mobil.</span>
                </div>
            </div>
        </div>

        <!-- Section 2: Spesifikasi Teknis -->
        <div class="autoelite-metabox-card">
            <div class="autoelite-card-header">
                <div class="header-icon-wrap">
                    <span class="dashicons dashicons-admin-generic"></span>
                </div>
                <div>
                    <h4 class="header-title">2. Spesifikasi Teknis Armada</h4>
                    <p class="header-subtitle">Dapur pacu, transmisi gigi, konsumsi bahan bakar, dan jarak tempuh</p>
                </div>
            </div>

            <div class="autoelite-grid-4">
                <div class="autoelite-form-field">
                    <label for="autoelite_transmisi">
                        <span class="field-icon">⚙️</span> Transmisi
                    </label>
                    <select id="autoelite_transmisi" name="autoelite_transmisi" class="autoelite-select">
                        <option value="Automatic" <?php selected( $transmisi, 'Automatic' ); ?>>Automatic (Matic)</option>
                        <option value="Manual" <?php selected( $transmisi, 'Manual' ); ?>>Manual</option>
                        <option value="Triptonic" <?php selected( $transmisi, 'Triptonic' ); ?>>Triptonic / Dual Clutch</option>
                    </select>
                    <span class="field-hint">Tipe sistem perpindahan transmisi gigi.</span>
                </div>

                <div class="autoelite-form-field">
                    <label for="autoelite_bahan_bakar">
                        <span class="field-icon">⛽</span> Bahan Bakar
                    </label>
                    <select id="autoelite_bahan_bakar" name="autoelite_bahan_bakar" class="autoelite-select">
                        <option value="Bensin" <?php selected( $bahan_bakar, 'Bensin' ); ?>>Bensin (Gasoline)</option>
                        <option value="Diesel" <?php selected( $bahan_bakar, 'Diesel' ); ?>>Diesel (Solar)</option>
                        <option value="Hybrid" <?php selected( $bahan_bakar, 'Hybrid' ); ?>>Hybrid (HEV / PHEV)</option>
                        <option value="Electric" <?php selected( $bahan_bakar, 'Electric' ); ?>>Electric (EV Baterai)</option>
                    </select>
                    <span class="field-hint">Jenis bahan bakar utama mesin.</span>
                </div>

                <div class="autoelite-form-field">
                    <label for="autoelite_kilometer">
                        <span class="field-icon">🛣️</span> Jarak Tempuh (KM)
                    </label>
                    <input type="text" id="autoelite_kilometer" name="autoelite_kilometer" value="<?php echo esc_attr( $kilometer ); ?>" placeholder="Contoh: 12.000 km / Baru (0 km)" class="autoelite-input" />
                    <span class="field-hint">Status odometer pemakaian unit.</span>
                </div>

                <div class="autoelite-form-field">
                    <label for="autoelite_konsumsi_bbm">
                        <span class="field-icon">🌿</span> Konsumsi BBM
                    </label>
                    <input type="text" id="autoelite_konsumsi_bbm" name="autoelite_konsumsi_bbm" value="<?php echo esc_attr( $konsumsi_bbm ); ?>" placeholder="Contoh: 8.9 km/liter" class="autoelite-input" />
                    <span class="field-hint">Rata-rata efisiensi bahan bakar.</span>
                </div>
            </div>
        </div>

        <!-- Section 3: Badge Promosi & Rating -->
        <div class="autoelite-metabox-card">
            <div class="autoelite-card-header">
                <div class="header-icon-wrap">
                    <span class="dashicons dashicons-star-filled"></span>
                </div>
                <div>
                    <h4 class="header-title">3. Badge Promosi &amp; Rating Kualitas</h4>
                    <p class="header-subtitle">Lencana promo visual pada card katalog dan skor rating bintang</p>
                </div>
            </div>

            <div class="autoelite-grid-2">
                <div class="autoelite-form-field">
                    <label for="autoelite_badge">
                        <span class="field-icon">🏷️</span> Status Lencana (Badge Card)
                    </label>
                    <select id="autoelite_badge" name="autoelite_badge" class="autoelite-select">
                        <option value="" <?php selected( $badge, '' ); ?>>-- Tanpa Badge --</option>
                        <option value="Terlaris" <?php selected( $badge, 'Terlaris' ); ?>>🔥 Terlaris (Merah)</option>
                        <option value="Hemat" <?php selected( $badge, 'Hemat' ); ?>>🌿 Hemat (Hijau)</option>
                        <option value="Premium" <?php selected( $badge, 'Premium' ); ?>>⭐ Premium (Biru)</option>
                        <option value="Eksklusif" <?php selected( $badge, 'Eksklusif' ); ?>>👑 Eksklusif (Ungu)</option>
                        <option value="Promo" <?php selected( $badge, 'Promo' ); ?>>🎁 Promo Diskon (Gold)</option>
                    </select>
                    <span class="field-hint">Ditampilkan di pojok kanan atas foto mobil pada katalog.</span>
                </div>

                <div class="autoelite-form-field">
                    <label for="autoelite_rating">
                        <span class="field-icon">⭐</span> Rating Unit (Bintang)
                    </label>
                    <select id="autoelite_rating" name="autoelite_rating" class="autoelite-select">
                        <option value="5" <?php selected( $rating, '5' ); ?>>⭐⭐⭐⭐⭐ (5.0 / 5.0 - Sempurna)</option>
                        <option value="4.5" <?php selected( $rating, '4.5' ); ?>>⭐⭐⭐⭐½ (4.5 / 5.0 - Sangat Baik)</option>
                        <option value="4" <?php selected( $rating, '4' ); ?>>⭐⭐⭐⭐ (4.0 / 5.0 - Baik)</option>
                        <option value="3.5" <?php selected( $rating, '3.5' ); ?>>⭐⭐⭐½ (3.5 / 5.0 - Standar)</option>
                    </select>
                    <span class="field-hint">Jumlah bintang kuning yang tampil di katalog &amp; halaman detail.</span>
                </div>
            </div>
        </div>

    </div>
    <?php
}

function autoelite_save_mobil_specs_data( $post_id ) {
    if ( ! isset( $_POST['autoelite_mobil_specs_nonce'] ) || ! wp_verify_nonce( $_POST['autoelite_mobil_specs_nonce'], 'autoelite_save_mobil_specs' ) ) {
        return;
    }

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return;
    }

    if ( isset( $_POST['post_type'] ) && 'mobil' === $_POST['post_type'] ) {
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }
    }

    $fields = array(
        'autoelite_harga'        => '_autoelite_harga',
        'autoelite_brand'        => '_autoelite_brand',
        'autoelite_tahun'        => '_autoelite_tahun',
        'autoelite_transmisi'    => '_autoelite_transmisi',
        'autoelite_bahan_bakar'  => '_autoelite_bahan_bakar',
        'autoelite_kilometer'    => '_autoelite_kilometer',
        'autoelite_konsumsi_bbm' => '_autoelite_konsumsi_bbm',
        'autoelite_badge'        => '_autoelite_badge',
        'autoelite_rating'       => '_autoelite_rating',
    );

    foreach ( $fields as $input_name => $meta_key ) {
        if ( isset( $_POST[ $input_name ] ) ) {
            update_post_meta( $post_id, $meta_key, sanitize_text_field( $_POST[ $input_name ] ) );
        }
    }
}
add_action( 'save_post_mobil', 'autoelite_save_mobil_specs_data' );

function autoelite_import_demo_cars( $force = false ) {
    $demo_cars = array(
        array(
            'title'        => 'Toyota Fortuner 2023',
            'slug'         => 'toyota-fortuner',
            'content'      => 'Toyota Fortuner 2023 adalah SUV tangguh dan bertenaga dengan desain gagah dan mewah. Dilengkapi dengan mesin bertenaga tinggi, kabin luas 7-penumpang berbalut material premium, sistem infotainment canggih, dan fitur keselamatan lengkap untuk kenyamanan berkendara di segala medan.',
            'excerpt'      => 'SUV bertenaga dengan desain mewah. Cocok untuk petualangan dan mobilitas kota dengan kenyamanan kelas atas.',
            'category'     => 'SUV',
            'brand'        => 'toyota',
            'harga'        => 'Rp 650 Juta',
            'tahun'        => '2023',
            'transmisi'    => 'Automatic',
            'bahan_bakar'  => 'Diesel',
            'kilometer'    => '12.000 km',
            'konsumsi_bbm' => '8.9 km/liter',
            'badge'        => 'Terlaris',
            'rating'       => '5',
            'image'        => 'https://images.unsplash.com/photo-1619767886645-0ae16581bf6b?auto=format&fit=crop&w=800&q=80',
        ),
        array(
            'title'        => 'Honda Civic 2023',
            'slug'         => 'honda-civic',
            'content'      => 'Honda Civic 2023 menghadirkan sensasi berkendara sporty dan elegan. Ditenagai mesin turbo responsif, interior berbalut material berkualitas tinggi dengan dashboard modern, serta teknologi keselamatan Honda Sensing untuk proteksi maksimal.',
            'excerpt'      => 'Sedan premium sporty dengan kabin modern dan performa turbo responsif untuk kenyamanan berkendara terbaik.',
            'category'     => 'Sedan',
            'brand'        => 'honda',
            'harga'        => 'Rp 580 Juta',
            'tahun'        => '2023',
            'transmisi'    => 'Automatic',
            'bahan_bakar'  => 'Bensin',
            'kilometer'    => '8.500 km',
            'konsumsi_bbm' => '12.7 km/liter',
            'badge'        => 'Promo',
            'rating'       => '4.5',
            'image'        => 'https://images.unsplash.com/photo-1605816988069-b11383b50717?auto=format&fit=crop&w=800&q=80',
        ),
        array(
            'title'        => 'Mitsubishi Xpander 2023',
            'slug'         => 'mitsubishi-xpander',
            'content'      => 'Mitsubishi Xpander 2023 merupakan MPV idaman keluarga modern yang menggabungkan kenyamanan sedan dan ketangguhan SUV. Dilengkapi ground clearance tinggi, suspensi empuk, kabin senyap berkapasitas 7 penumpang, dan efisiensi bahan bakar yang luar biasa.',
            'excerpt'      => 'MPV serbaguna dengan kabin 7 penumpang yang lega, irit bahan bakar, dan nyaman untuk perjalanan keluarga.',
            'category'     => 'MPV',
            'brand'        => 'mitsubishi',
            'harga'        => 'Rp 320 Juta',
            'tahun'        => '2023',
            'transmisi'    => 'Manual',
            'bahan_bakar'  => 'Bensin',
            'kilometer'    => '15.000 km',
            'konsumsi_bbm' => '15.1 km/liter',
            'badge'        => 'Hemat',
            'rating'       => '5',
            'image'        => 'https://images.unsplash.com/photo-1651446404130-104e68e2f39a?auto=format&fit=crop&w=800&q=80',
        ),
        array(
            'title'        => 'BMW X5 2023',
            'slug'         => 'bmw-x5',
            'content'      => 'BMW X5 2023 adalah SUV mewah teratas dengan performa dinamis dan keanggunan khas Bavaria. Ditenagai mesin BMW TwinPower Turbo bertenaga tinggi, sistem penggerak cerdas all-wheel drive, panoramic sunroof, serta sistem kokpit digital canggih.',
            'excerpt'      => 'SUV mewah high-end dengan performa sporty dan teknologi mutakhir untuk kenyamanan berkendara kelas satu.',
            'category'     => 'SUV',
            'brand'        => 'bmw',
            'harga'        => 'Rp 1,2 Miliar',
            'tahun'        => '2023',
            'transmisi'    => 'Automatic',
            'bahan_bakar'  => 'Bensin',
            'kilometer'    => '5.200 km',
            'konsumsi_bbm' => '7.5 km/liter',
            'badge'        => 'Premium',
            'rating'       => '5',
            'image'        => 'https://images.unsplash.com/photo-1609184166822-bd1f1b991a06?auto=format&fit=crop&w=800&q=80',
        ),
        array(
            'title'        => 'Mercedes-Benz GLE 2023',
            'slug'         => 'mercedes-gle',
            'content'      => 'Mercedes-Benz GLE 2023 menghadirkan puncak kemewahan dan inovasi. Dilengkapi dengan interior kulit Nappa eksklusif, sistem suspensi udara adaptif AIRMATIC, teknologi bantuan berkendara tingkat lanjut, dan sistem multimedia MBUX layar ganda.',
            'excerpt'      => 'SUV premium dengan sentuhan kemewahan S-Class dan kenyamanan suspensi udara tak tertandingi.',
            'category'     => 'SUV',
            'brand'        => 'mercedes',
            'harga'        => 'Rp 1,5 Miliar',
            'tahun'        => '2023',
            'transmisi'    => 'Automatic',
            'bahan_bakar'  => 'Bensin',
            'kilometer'    => '4.100 km',
            'konsumsi_bbm' => '6.8 km/liter',
            'badge'        => 'Eksklusif',
            'rating'       => '5',
            'image'        => 'https://images.unsplash.com/photo-1732347700505-e1231e0f7c94?auto=format&fit=crop&w=800&q=80',
        ),
        array(
            'title'        => 'Toyota GR86 2023',
            'slug'         => 'toyota-gr86',
            'content'      => 'Toyota GR86 2023 dirancang khusus untuk pecinta adrenalin murni. Dibekali mesin Boxer 2.4L naturally aspirated dengan penggerak roda belakang (RWD), pusat gravitasi ultra rendah, sasis rigid, dan transmisi manual 6-percepatan.',
            'excerpt'      => 'Mobil sport murni dengan handling presisi, distribusi bobot seimbang, dan sensasi berkendara penuh adrenalin.',
            'category'     => 'Sport',
            'brand'        => 'toyota',
            'harga'        => 'Rp 980 Juta',
            'tahun'        => '2023',
            'transmisi'    => 'Manual',
            'bahan_bakar'  => 'Bensin',
            'kilometer'    => '3.000 km',
            'konsumsi_bbm' => '10.5 km/liter',
            'badge'        => 'Eksklusif',
            'rating'       => '5',
            'image'        => 'https://images.unsplash.com/photo-1729462327310-44ebecf8a207?auto=format&fit=crop&w=800&q=80',
        ),
    );

    $categories = array( 'SUV', 'Sedan', 'MPV', 'Sport' );
    foreach ( $categories as $cat_name ) {
        if ( ! term_exists( $cat_name, 'kategori_mobil' ) ) {
            wp_insert_term( $cat_name, 'kategori_mobil' );
        }
    }

    $imported_count = 0;

    foreach ( $demo_cars as $car ) {
        $existing_query = new WP_Query( array(
            'post_type'      => 'mobil',
            'post_status'    => 'any',
            'title'          => $car['title'],
            'posts_per_page' => 1,
            'no_found_rows'  => true,
        ) );

        $existing_id = 0;
        if ( $existing_query->have_posts() ) {
            $existing_id = $existing_query->posts[0]->ID;
        }

        if ( $existing_id && ! $force ) {
            continue;
        }

        $post_data = array(
            'post_title'   => $car['title'],
            'post_name'    => $car['slug'],
            'post_content' => $car['content'],
            'post_excerpt' => $car['excerpt'],
            'post_status'  => 'publish',
            'post_type'    => 'mobil',
            'post_author'  => get_current_user_id() ? get_current_user_id() : 1,
        );

        if ( $existing_id && $force ) {
            $post_data['ID'] = $existing_id;
            $post_id = wp_update_post( $post_data );
        } else {
            $post_id = wp_insert_post( $post_data );
        }

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            wp_set_object_terms( $post_id, $car['category'], 'kategori_mobil' );

            update_post_meta( $post_id, '_autoelite_harga', $car['harga'] );
            update_post_meta( $post_id, '_autoelite_brand', $car['brand'] );
            update_post_meta( $post_id, '_autoelite_tahun', $car['tahun'] );
            update_post_meta( $post_id, '_autoelite_transmisi', $car['transmisi'] );
            update_post_meta( $post_id, '_autoelite_bahan_bakar', $car['bahan_bakar'] );
            update_post_meta( $post_id, '_autoelite_kilometer', $car['kilometer'] );
            update_post_meta( $post_id, '_autoelite_konsumsi_bbm', $car['konsumsi_bbm'] );
            update_post_meta( $post_id, '_autoelite_badge', $car['badge'] );
            update_post_meta( $post_id, '_autoelite_rating', $car['rating'] );
            update_post_meta( $post_id, '_autoelite_image_url', $car['image'] );

            if ( ! has_post_thumbnail( $post_id ) && ! empty( $car['image'] ) && function_exists( 'media_sideload_image' ) ) {
                $attachment_id = media_sideload_image( $car['image'], $post_id, $car['title'], 'id' );
                if ( ! is_wp_error( $attachment_id ) ) {
                    set_post_thumbnail( $post_id, $attachment_id );
                }
            }

            $imported_count++;
        }
    }

    update_option( 'autoelite_demo_cars_imported', 1 );
    return $imported_count;
}

function autoelite_maybe_auto_import_demo_cars() {
    if ( ! is_admin() ) {
        return;
    }

    $count = wp_count_posts( 'mobil' );
    $total_publish = isset( $count->publish ) ? intval( $count->publish ) : 0;

    if ( $total_publish === 0 && ! get_option( 'autoelite_demo_cars_imported' ) ) {
        autoelite_import_demo_cars();
    }
}
add_action( 'admin_init', 'autoelite_maybe_auto_import_demo_cars' );
add_action( 'after_switch_theme', 'autoelite_import_demo_cars' );

function autoelite_handle_manual_import_demo_cars() {
    if ( ! isset( $_GET['action'] ) || 'autoelite_import_demo_cars' !== $_GET['action'] ) {
        return;
    }

    if ( ! current_user_can( 'manage_options' ) ) {
        wp_die( __( 'Anda tidak memiliki izin untuk melakukan tindakan ini.', 'autoelite' ) );
    }

    check_admin_referer( 'autoelite_import_demo_cars_action' );

    $count = autoelite_import_demo_cars( true );

    wp_safe_redirect( add_query_arg( array(
        'post_type'     => 'mobil',
        'imported_cars' => $count,
    ), admin_url( 'edit.php' ) ) );
    exit;
}
add_action( 'admin_init', 'autoelite_handle_manual_import_demo_cars' );

function autoelite_demo_cars_imported_admin_notice() {
    if ( isset( $_GET['imported_cars'] ) && isset( $_GET['post_type'] ) && 'mobil' === $_GET['post_type'] ) {
        $count = intval( $_GET['imported_cars'] );
        ?>
        <div class="notice notice-success is-dismissible">
            <p><strong>✨ Berhasil!</strong> Sebanyak <?php echo $count; ?> data mobil demo AutoElite telah berhasil diimpor lengkap dengan spesifikasi, kategori, dan gambar.</p>
        </div>
        <?php
    }
}
add_action( 'admin_notices', 'autoelite_demo_cars_imported_admin_notice' );

function autoelite_mobil_posts_columns( $columns ) {
    $new_columns = array();
    $new_columns['cb']        = '<input type="checkbox" />';
    $new_columns['thumbnail'] = __( 'Foto', 'autoelite' );
    $new_columns['title']     = __( 'Nama Mobil', 'autoelite' );
    $new_columns['harga']     = __( 'Harga', 'autoelite' );
    $new_columns['tahun']     = __( 'Tahun', 'autoelite' );
    $new_columns['brand']     = __( 'Brand', 'autoelite' );
    $new_columns['kategori']  = __( 'Kategori', 'autoelite' );
    $new_columns['badge']     = __( 'Badge', 'autoelite' );
    $new_columns['date']      = __( 'Tanggal', 'autoelite' );

    return $new_columns;
}
add_filter( 'manage_mobil_posts_columns', 'autoelite_mobil_posts_columns' );

function autoelite_mobil_posts_custom_column( $column, $post_id ) {
    switch ( $column ) {
        case 'thumbnail':
            $thumb = get_the_post_thumbnail_url( $post_id, 'thumbnail' );
            if ( ! $thumb ) {
                $thumb = get_post_meta( $post_id, '_autoelite_image_url', true );
            }
            if ( ! $thumb ) {
                $thumb = 'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=300&q=80';
            }
            echo '<div class="autoelite-table-thumb-wrap"><img src="' . esc_url( $thumb ) . '" alt="" /></div>';
            break;

        case 'harga':
            $harga = get_post_meta( $post_id, '_autoelite_harga', true );
            echo '<strong>' . esc_html( $harga ? $harga : '-' ) . '</strong>';
            break;

        case 'tahun':
            $tahun = get_post_meta( $post_id, '_autoelite_tahun', true );
            echo esc_html( $tahun ? $tahun : '-' );
            break;

        case 'brand':
            $brand = get_post_meta( $post_id, '_autoelite_brand', true );
            echo esc_html( $brand ? ucfirst( $brand ) : '-' );
            break;

        case 'kategori':
            $terms = get_the_terms( $post_id, 'kategori_mobil' );
            if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
                $term_names = wp_list_pluck( $terms, 'name' );
                echo esc_html( implode( ', ', $term_names ) );
            } else {
                echo '-';
            }
            break;

        case 'badge':
            $badge = get_post_meta( $post_id, '_autoelite_badge', true );
            if ( $badge ) {
                echo '<span class="autoelite-badge-pill">' . esc_html( $badge ) . '</span>';
            } else {
                echo '-';
            }
            break;
    }
}
add_action( 'manage_mobil_posts_custom_column', 'autoelite_mobil_posts_custom_column', 10, 2 );

function autoelite_render_mobil_admin_view_switcher() {
    $screen = get_current_screen();
    if ( $screen && 'mobil' === $screen->post_type && 'edit' === $screen->base ) {
        ?>
        <div class="autoelite-view-switcher">
            <button type="button" id="btn-list-view" class="button" title="<?php esc_attr_e( 'Tampilan Tabel (List View)', 'autoelite' ); ?>">
                <i class="dashicons dashicons-list-view"></i> <?php esc_html_e( 'List View', 'autoelite' ); ?>
            </button>
            <button type="button" id="btn-grid-view" class="button button-primary" title="<?php esc_attr_e( 'Tampilan Kartu Grid (Grid View)', 'autoelite' ); ?>">
                <i class="dashicons dashicons-grid-view"></i> <?php esc_html_e( 'Grid View', 'autoelite' ); ?>
            </button>
        </div>
        <?php
    }
}
add_action( 'all_admin_notices', 'autoelite_render_mobil_admin_view_switcher' );
