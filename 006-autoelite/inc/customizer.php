<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit; }

function autoelite_customize_register( $wp_customize ) {

                $wp_customize->add_panel( 'panel_autoelite_settings', array(
        'title'       => __( '⚙️ Pengaturan Seluruh Section Website', 'autoelite' ),
        'description' => __( 'Kelola seluruh konten, teks, gambar banner, foto mobil, logo, promo, katalog, testimoni, FAQ, dan kontak website secara visual dan live.', 'autoelite' ),
        'priority'    => 20,
    ) );

                $wp_customize->add_section( 'autoelite_theme_colors_section', array(
        'title'       => __( '🎨 Pengaturan Warna Tema (Color Picker)', 'autoelite' ),
        'description' => __( 'Pilih warna bebas apa saja dari palet warna atau masukkan kode HEX (misal: ungu, oranye, tosca, pink, dll). Warna ini akan otomatis diterapkan ke seluruh tombol, badge kartu, border, ikon bintang, dan teks sorotan.', 'autoelite' ),
        'panel'       => 'panel_autoelite_settings',
        'priority'    => 15,
    ) );

        $wp_customize->add_setting( 'autoelite_primary_color', array(
        'default'           => '#c8962e',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'autoelite_primary_color', array(
        'label'       => __( 'Pilih Warna Utama Website (Color Picker)', 'autoelite' ),
        'description' => __( 'Pilih warna bebas apa saja dari palet warna atau masukkan kode HEX (misal: emas, biru, hijau, merah marun, dll). Warna teks tombol dan sorotan akan menyesuaikan kontras secara otomatis.', 'autoelite' ),
        'section'     => 'autoelite_theme_colors_section',
    ) ) );

        $wp_customize->add_setting( 'autoelite_primary_hover', array(
        'default'           => '#a8791d',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'autoelite_primary_hover', array(
        'label'       => __( 'Warna Efek Hover Tombol', 'autoelite' ),
        'description' => __( 'Warna saat kursor mouse diarahkan ke tombol utama.', 'autoelite' ),
        'section'     => 'autoelite_theme_colors_section',
    ) ) );

        $wp_customize->add_setting( 'autoelite_text_accent', array(
        'default'           => '#c8962e',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'autoelite_text_accent', array(
        'label'       => __( 'Warna Teks Highlight / Judul', 'autoelite' ),
        'description' => __( 'Warna sorotan kata emas pada judul section, bintang rating testimoni, dan ikon spesifikasi.', 'autoelite' ),
        'section'     => 'autoelite_theme_colors_section',
    ) ) );

                $wp_customize->add_section( 'autoelite_sec_header', array(
        'title'    => __( 'Section A: Header, Navbar & Kontak Cepat', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 10,
    ) );

        $wp_customize->add_setting( 'autoelite_brand_title', array(
        'default'           => 'AutoElite',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_brand_title', array(
        'label'       => __( 'Nama Brand / Dealer', 'autoelite' ),
        'section'     => 'autoelite_sec_header',
        'type'        => 'text',
    ) );

        $wp_customize->add_setting( 'autoelite_logo_light', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_logo_light', array(
        'label'       => __( 'Upload Logo Navbar (Opsional)', 'autoelite' ),
        'description' => __( 'Jika diunggah, logo gambar ini akan menggantikan teks brand di navbar.', 'autoelite' ),
        'section'     => 'autoelite_sec_header',
    ) ) );

        $wp_customize->add_setting( 'autoelite_nav_home_label', array( 'default' => 'Beranda', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_nav_home_label', array( 'label' => __( 'Menu 1: Label Beranda', 'autoelite' ), 'section' => 'autoelite_sec_header', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_nav_cars_label', array( 'default' => 'Mobil', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_nav_cars_label', array( 'label' => __( 'Menu 2: Label Mobil', 'autoelite' ), 'section' => 'autoelite_sec_header', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_nav_about_label', array( 'default' => 'Tentang Kami', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_nav_about_label', array( 'label' => __( 'Menu 3: Label Tentang Kami', 'autoelite' ), 'section' => 'autoelite_sec_header', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_nav_location_label', array( 'default' => 'Lokasi', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_nav_location_label', array( 'label' => __( 'Menu 4: Label Lokasi', 'autoelite' ), 'section' => 'autoelite_sec_header', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_nav_testi_label', array( 'default' => 'Testimoni', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_nav_testi_label', array( 'label' => __( 'Menu 5: Label Testimoni', 'autoelite' ), 'section' => 'autoelite_sec_header', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_nav_contact_label', array( 'default' => 'Kontak', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_nav_contact_label', array( 'label' => __( 'Menu 6: Label Kontak', 'autoelite' ), 'section' => 'autoelite_sec_header', 'type' => 'text' ) );

        $wp_customize->add_setting( 'autoelite_header_cta_text', array(
        'default'           => 'Hubungi Kami',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_header_cta_text', array(
        'label'       => __( 'Teks Tombol CTA Navbar', 'autoelite' ),
        'section'     => 'autoelite_sec_header',
        'type'        => 'text',
    ) );

        $wp_customize->add_setting( 'autoelite_header_cta_link', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( 'autoelite_header_cta_link', array(
        'label'       => __( 'Custom Link Tombol CTA Navbar (Opsional)', 'autoelite' ),
        'description' => __( 'Kosongkan untuk otomatis memanggil nomor telepon hotline di bawah.', 'autoelite' ),
        'section'     => 'autoelite_sec_header',
        'type'        => 'text',
    ) );

        $wp_customize->add_setting( 'autoelite_phone_number', array(
        'default'           => '(021) 1234-5678',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_phone_number', array(
        'label'       => __( 'Nomor Telepon Hotline Dealer', 'autoelite' ),
        'section'     => 'autoelite_sec_header',
        'type'        => 'text',
    ) );

        $wp_customize->add_setting( 'autoelite_business_hours', array(
        'default'           => 'Senin - Minggu: 08.00 - 20.00',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_business_hours', array(
        'label'       => __( 'Jam Operasional Dealer', 'autoelite' ),
        'section'     => 'autoelite_sec_header',
        'type'        => 'text',
    ) );

                $wp_customize->add_section( 'autoelite_sec_hero', array(
        'title'    => __( 'Section B: Hero Banner Utama', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 20,
    ) );

        $wp_customize->add_setting( 'autoelite_hero_title', array(
        'default'           => 'Wujudkan Impian Anda dengan Mobil Mewah',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_hero_title', array(
        'label'       => __( 'Judul Utama Hero', 'autoelite' ),
        'section'     => 'autoelite_sec_hero',
        'type'        => 'text',
    ) );

        $wp_customize->add_setting( 'autoelite_hero_desc', array(
        'default'           => 'AutoElite menawarkan koleksi mobil premium dengan layanan eksklusif, harga kompetitif, dan pengalaman pembelian yang tak tertandingi.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_hero_desc', array(
        'label'       => __( 'Subjudul / Deskripsi Hero', 'autoelite' ),
        'section'     => 'autoelite_sec_hero',
        'type'        => 'textarea',
    ) );

        $wp_customize->add_setting( 'autoelite_hero_image', array(
        'default'           => 'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=2070&q=80',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_hero_image', array(
        'label'       => __( 'Gambar Mobil / Background Banner Hero', 'autoelite' ),
        'description' => __( 'Unggah atau pilih gambar mobil mewah beresolusi tinggi untuk background banner utama.', 'autoelite' ),
        'section'     => 'autoelite_sec_hero',
    ) ) );

        $wp_customize->add_setting( 'autoelite_hero_btn1_text', array( 'default' => 'Jelajahi Koleksi', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_hero_btn1_text', array( 'label' => __( 'Teks Tombol CTA 1', 'autoelite' ), 'section' => 'autoelite_sec_hero', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_hero_btn1_url', array( 'default' => '#mobil', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'autoelite_hero_btn1_url', array( 'label' => __( 'Link Tombol CTA 1', 'autoelite' ), 'section' => 'autoelite_sec_hero', 'type' => 'text' ) );

        $wp_customize->add_setting( 'autoelite_hero_btn2_text', array( 'default' => 'Booking Test Drive', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_hero_btn2_text', array( 'label' => __( 'Teks Tombol CTA 2', 'autoelite' ), 'section' => 'autoelite_sec_hero', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_hero_btn2_url', array( 'default' => '#test-drive', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'autoelite_hero_btn2_url', array( 'label' => __( 'Link Tombol CTA 2', 'autoelite' ), 'section' => 'autoelite_sec_hero', 'type' => 'text' ) );

                $wp_customize->add_section( 'autoelite_sec_whyus', array(
        'title'    => __( 'Section C: Keunggulan Dealer (Why Us)', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 30,
    ) );

    $wp_customize->add_setting( 'autoelite_whyus_title', array( 'default' => 'Mengapa AutoElite?', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_whyus_title', array( 'label' => __( 'Judul Section Keunggulan', 'autoelite' ), 'section' => 'autoelite_sec_whyus', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_whyus_desc', array( 'default' => 'Kami menghadirkan pengalaman pembelian mobil mewah dengan layanan kelas dunia dan kualitas tak tertandingi.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_whyus_desc', array( 'label' => __( 'Subjudul / Deskripsi Keunggulan', 'autoelite' ), 'section' => 'autoelite_sec_whyus', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_whyus_1_icon', array( 'default' => 'fas fa-shield-alt', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'autoelite_whyus_1_icon', array( 'label' => __( 'Ikon Keunggulan 1 (FontAwesome Class)', 'autoelite' ), 'section' => 'autoelite_sec_whyus', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_whyus_1_title', array( 'default' => 'Garansi Premium', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_whyus_1_title', array( 'label' => __( 'Judul Keunggulan 1', 'autoelite' ), 'section' => 'autoelite_sec_whyus', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_whyus_1_desc', array( 'default' => 'Setiap mobil dilengkapi garansi resmi dan sertifikasi keaslian untuk ketenangan Anda.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_whyus_1_desc', array( 'label' => __( 'Deskripsi Keunggulan 1', 'autoelite' ), 'section' => 'autoelite_sec_whyus', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_whyus_2_icon', array( 'default' => 'fas fa-hand-holding-usd', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'autoelite_whyus_2_icon', array( 'label' => __( 'Ikon Keunggulan 2 (FontAwesome Class)', 'autoelite' ), 'section' => 'autoelite_sec_whyus', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_whyus_2_title', array( 'default' => 'Pengiriman Aman', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_whyus_2_title', array( 'label' => __( 'Judul Keunggulan 2', 'autoelite' ), 'section' => 'autoelite_sec_whyus', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_whyus_2_desc', array( 'default' => 'Mobil Anda diantar dengan aman hingga ke tangan Anda. Garansi 100% untuk kenyamanan Anda.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_whyus_2_desc', array( 'label' => __( 'Deskripsi Keunggulan 2', 'autoelite' ), 'section' => 'autoelite_sec_whyus', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_whyus_3_icon', array( 'default' => 'fas fa-concierge-bell', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'autoelite_whyus_3_icon', array( 'label' => __( 'Ikon Keunggulan 3 (FontAwesome Class)', 'autoelite' ), 'section' => 'autoelite_sec_whyus', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_whyus_3_title', array( 'default' => 'Layanan VIP 24/7', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_whyus_3_title', array( 'label' => __( 'Judul Keunggulan 3', 'autoelite' ), 'section' => 'autoelite_sec_whyus', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_whyus_3_desc', array( 'default' => 'Tim kami selalu siap melayani Anda kapan saja dengan dukungan penuh, kapan saja Anda butuhkan.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_whyus_3_desc', array( 'label' => __( 'Deskripsi Keunggulan 3', 'autoelite' ), 'section' => 'autoelite_sec_whyus', 'type' => 'textarea' ) );

                $wp_customize->add_section( 'autoelite_sec_stats', array(
        'title'    => __( 'Section D: Counter Pencapaian / Statistik', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 40,
    ) );

        $wp_customize->add_setting( 'autoelite_stat1_num', array( 'default' => '12,000+', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_stat1_num', array( 'label' => __( 'Statistik 1 - Angka', 'autoelite' ), 'section' => 'autoelite_sec_stats', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_stat1_lbl', array( 'default' => 'Pelanggan Puas', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_stat1_lbl', array( 'label' => __( 'Statistik 1 - Label', 'autoelite' ), 'section' => 'autoelite_sec_stats', 'type' => 'text' ) );

        $wp_customize->add_setting( 'autoelite_stat2_num', array( 'default' => '700+', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_stat2_num', array( 'label' => __( 'Statistik 2 - Angka', 'autoelite' ), 'section' => 'autoelite_sec_stats', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_stat2_lbl', array( 'default' => 'Mobil Premium', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_stat2_lbl', array( 'label' => __( 'Statistik 2 - Label', 'autoelite' ), 'section' => 'autoelite_sec_stats', 'type' => 'text' ) );

        $wp_customize->add_setting( 'autoelite_stat3_num', array( 'default' => '15', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_stat3_num', array( 'label' => __( 'Statistik 3 - Angka', 'autoelite' ), 'section' => 'autoelite_sec_stats', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_stat3_lbl', array( 'default' => 'Tahun Keunggulan', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_stat3_lbl', array( 'label' => __( 'Statistik 3 - Label', 'autoelite' ), 'section' => 'autoelite_sec_stats', 'type' => 'text' ) );

        $wp_customize->add_setting( 'autoelite_stat4_num', array( 'default' => '60+', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_stat4_num', array( 'label' => __( 'Statistik 4 - Angka', 'autoelite' ), 'section' => 'autoelite_sec_stats', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_stat4_lbl', array( 'default' => 'Merek Eksklusif', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_stat4_lbl', array( 'label' => __( 'Statistik 4 - Label', 'autoelite' ), 'section' => 'autoelite_sec_stats', 'type' => 'text' ) );

                $wp_customize->add_section( 'autoelite_sec_about', array(
        'title'    => __( 'Section E: Visi & Misi / Tentang Kami', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 50,
    ) );

        $wp_customize->add_setting( 'autoelite_about_title', array( 'default' => 'Tentang AutoElite', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_about_title', array( 'label' => __( 'Judul Section Tentang Kami', 'autoelite' ), 'section' => 'autoelite_sec_about', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_about_subtitle', array( 'default' => 'Pusat mobil mewah dengan layanan eksklusif sejak 2010', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_about_subtitle', array( 'label' => __( 'Subjudul Tentang Kami', 'autoelite' ), 'section' => 'autoelite_sec_about', 'type' => 'text' ) );

        $wp_customize->add_setting( 'autoelite_about_story_title', array( 'default' => 'Kisah Kami', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_about_story_title', array( 'label' => __( 'Judul Kisah Kami', 'autoelite' ), 'section' => 'autoelite_sec_about', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_about_story_desc', array(
        'default'           => 'Sejak 2010, AutoElite menjadi pelopor otomotif premium di Indonesia. Dengan visi menghadirkan pengalaman pembelian mobil mewah yang transparan dan elegan, kami kini dipercaya oleh lebih dari 12.000 klien eksklusif. Kami berkomitmen menghadirkan koleksi terbaik dengan inspeksi ketat dan layanan purna jual unggulan.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_about_story_desc', array( 'label' => __( 'Teks Kisah Kami', 'autoelite' ), 'section' => 'autoelite_sec_about', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_about_vision_title', array( 'default' => 'Visi', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_about_vision_title', array( 'label' => __( 'Judul Visi', 'autoelite' ), 'section' => 'autoelite_sec_about', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_about_vision_desc', array(
        'default'           => 'Menjadi dealer mobil mewah terkemuka di Asia dengan layanan unggul, integritas tinggi, dan koleksi inovatif.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_about_vision_desc', array( 'label' => __( 'Deskripsi Visi Perusahaan', 'autoelite' ), 'section' => 'autoelite_sec_about', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_about_mission_title', array( 'default' => 'Misi', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_about_mission_title', array( 'label' => __( 'Judul Misi', 'autoelite' ), 'section' => 'autoelite_sec_about', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_about_mission_desc', array(
        'default'           => 'Memberikan pengalaman pembelian elegan, membangun kepercayaan jangka panjang, serta memastikan setiap transaksi berjalan mulus dan memuaskan.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_about_mission_desc', array( 'label' => __( 'Deskripsi Misi Perusahaan', 'autoelite' ), 'section' => 'autoelite_sec_about', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_about_image', array(
        'default'           => 'https://images.unsplash.com/photo-1707330605372-d5cc7f2f7e07',
        'sanitize_callback' => 'esc_url_raw',
    ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_about_image', array(
        'label'       => __( 'Foto Showroom Dealer', 'autoelite' ),
        'section'     => 'autoelite_sec_about',
    ) ) );

                $wp_customize->add_section( 'autoelite_sec_promo', array(
        'title'    => __( 'Section F: Penawaran Eksklusif / Promo', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 60,
    ) );

    $wp_customize->add_setting( 'autoelite_promo_sec_title', array( 'default' => 'Penawaran Eksklusif', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_promo_sec_title', array( 'label' => __( 'Judul Section Promo', 'autoelite' ), 'section' => 'autoelite_sec_promo', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_promo_sec_desc', array( 'default' => 'Manfaatkan promo terbatas untuk koleksi mobil premium kami', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_promo_sec_desc', array( 'label' => __( 'Subjudul / Deskripsi Promo', 'autoelite' ), 'section' => 'autoelite_sec_promo', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'autoelite_promo_subtitle', array( 'default' => 'Manfaatkan promo terbatas untuk koleksi mobil premium kami', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_promo_subtitle', array( 'label' => __( 'Subjudul Promo', 'autoelite' ), 'section' => 'autoelite_sec_promo', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_promo1_title', array( 'default' => 'Diskon Rp 25 Juta', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_promo1_title', array( 'label' => __( 'Promo 1 - Judul', 'autoelite' ), 'section' => 'autoelite_sec_promo', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_promo1_desc', array( 'default' => 'Untuk semua SUV premium', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_promo1_desc', array( 'label' => __( 'Promo 1 - Deskripsi', 'autoelite' ), 'section' => 'autoelite_sec_promo', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_promo2_title', array( 'default' => 'Garansi Resmi 1 Tahun', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_promo2_title', array( 'label' => __( 'Promo 2 - Judul', 'autoelite' ), 'section' => 'autoelite_sec_promo', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_promo2_desc', array( 'default' => 'Perlindungan penuh untuk kenyamanan Anda', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_promo2_desc', array( 'label' => __( 'Promo 2 - Deskripsi', 'autoelite' ), 'section' => 'autoelite_sec_promo', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_promo3_title', array( 'default' => 'Servis Gratis 2 Tahun', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_promo3_title', array( 'label' => __( 'Promo 3 - Judul', 'autoelite' ), 'section' => 'autoelite_sec_promo', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_promo3_desc', array( 'default' => 'Untuk pembelian bulan ini', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_promo3_desc', array( 'label' => __( 'Promo 3 - Deskripsi', 'autoelite' ), 'section' => 'autoelite_sec_promo', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_promo_btn_text', array( 'default' => 'Claim Promo Sekarang', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_promo_btn_text', array( 'label' => __( 'Teks Tombol Promo', 'autoelite' ), 'section' => 'autoelite_sec_promo', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_promo_btn_url', array( 'default' => '#kontak', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'autoelite_promo_btn_url', array( 'label' => __( 'Link Tombol Promo', 'autoelite' ), 'section' => 'autoelite_sec_promo', 'type' => 'text' ) );

                $wp_customize->add_section( 'autoelite_sec_catalog', array(
        'title'    => __( 'Section G: Katalog Koleksi Mobil & Slot Card', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 70,
    ) );

    $wp_customize->add_setting( 'autoelite_catalog_title', array( 'default' => 'Koleksi Mobil Premium', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_catalog_title', array( 'label' => __( 'Judul Section Katalog', 'autoelite' ), 'section' => 'autoelite_sec_catalog', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_catalog_desc', array( 'default' => 'Jelajahi koleksi mobil mewah kami dengan kualitas terbaik dan harga kompetitif', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_catalog_desc', array( 'label' => __( 'Subjudul / Deskripsi Katalog', 'autoelite' ), 'section' => 'autoelite_sec_catalog', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'autoelite_catalog_search_placeholder', array( 'default' => 'Cari mobil (misal: BMW)', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'autoelite_catalog_search_placeholder', array( 'label' => __( 'Placeholder Kolom Pencarian', 'autoelite' ), 'section' => 'autoelite_sec_catalog', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_catalog_filter_btn_text', array( 'default' => 'Filter', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_catalog_filter_btn_text', array( 'label' => __( 'Teks Tombol Filter', 'autoelite' ), 'section' => 'autoelite_sec_catalog', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_catalog_btn_detail', array( 'default' => 'Lihat Detail', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_catalog_btn_detail', array( 'label' => __( 'Teks Tombol Aksi Card (Lihat Detail)', 'autoelite' ), 'section' => 'autoelite_sec_catalog', 'type' => 'text' ) );

        $card_defaults = array(
        1 => array(
            'title' => 'Toyota Fortuner 2023',
            'price' => 'Rp 650 Juta',
            'badge' => 'Terlaris',
            'fuel'  => 'Bensin',
            'trans' => 'Automatic',
            'eff'   => '8.9 km/liter',
            'img'   => 'https://images.unsplash.com/photo-1619767886645-0ae16581bf6b?auto=format&fit=crop&w=800&q=80',
        ),
        2 => array(
            'title' => 'Honda Civic 2023',
            'price' => 'Rp 580 Juta',
            'badge' => '',
            'fuel'  => 'Bensin',
            'trans' => 'Automatic',
            'eff'   => '12.7 km/liter',
            'img'   => 'https://images.unsplash.com/photo-1605816988069-b11383b50717?auto=format&fit=crop&w=800&q=80',
        ),
        3 => array(
            'title' => 'Mitsubishi Xpander 2023',
            'price' => 'Rp 320 Juta',
            'badge' => 'Hemat',
            'fuel'  => 'Bensin',
            'trans' => 'Manual',
            'eff'   => '15.1 km/liter',
            'img'   => 'https://images.unsplash.com/photo-1651446404130-104e68e2f39a?auto=format&fit=crop&w=800&q=80',
        ),
        4 => array(
            'title' => 'BMW X5 2023',
            'price' => 'Rp 1,2 Miliar',
            'badge' => 'Premium',
            'fuel'  => 'Bensin',
            'trans' => 'Automatic',
            'eff'   => '7.5 km/liter',
            'img'   => 'https://images.unsplash.com/photo-1609184166822-bd1f1b991a06?auto=format&fit=crop&w=800&q=80',
        ),
        5 => array(
            'title' => 'Mercedes-Benz GLE 2023',
            'price' => 'Rp 1,5 Miliar',
            'badge' => 'Eksklusif',
            'fuel'  => 'Bensin',
            'trans' => 'Automatic',
            'eff'   => '6.8 km/liter',
            'img'   => 'https://images.unsplash.com/photo-1732347700505-e1231e0f7c94?auto=format&fit=crop&w=800&q=80',
        ),
        6 => array(
            'title' => 'Toyota GR86 2023',
            'price' => 'Rp 450 Juta',
            'badge' => '',
            'fuel'  => 'Bensin',
            'trans' => 'Manual',
            'eff'   => '14 km/liter',
            'img'   => 'https://images.unsplash.com/photo-1729462327310-44ebecf8a207?auto=format&fit=crop&w=800&q=80',
        ),
    );

        for ( $i = 1; $i <= 6; $i++ ) {
        $c = $card_defaults[$i];

                $wp_customize->add_setting( "autoelite_car_card_img_{$i}", array(
            'default'           => $c['img'],
            'sanitize_callback' => 'esc_url_raw',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "autoelite_car_card_img_{$i}", array(
            'label'       => sprintf( __( 'Card %d: Foto Mobil (%s)', 'autoelite' ), $i, $c['title'] ),
            'section'     => 'autoelite_sec_catalog',
        ) ) );

                $wp_customize->add_setting( "autoelite_car_card_title_{$i}", array(
            'default'           => $c['title'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_control( "autoelite_car_card_title_{$i}", array(
            'label'       => sprintf( __( 'Card %d: Nama Unit Mobil', 'autoelite' ), $i ),
            'section'     => 'autoelite_sec_catalog',
            'type'        => 'text',
        ) );

                $wp_customize->add_setting( "autoelite_car_card_price_{$i}", array(
            'default'           => $c['price'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_control( "autoelite_car_card_price_{$i}", array(
            'label'       => sprintf( __( 'Card %d: Harga Unit', 'autoelite' ), $i ),
            'section'     => 'autoelite_sec_catalog',
            'type'        => 'text',
        ) );

                $wp_customize->add_setting( "autoelite_car_card_badge_{$i}", array(
            'default'           => $c['badge'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_control( "autoelite_car_card_badge_{$i}", array(
            'label'       => sprintf( __( 'Card %d: Badge Status (Opsional)', 'autoelite' ), $i ),
            'description' => __( 'Kosongkan jika tidak ingin menampilkan badge.', 'autoelite' ),
            'section'     => 'autoelite_sec_catalog',
            'type'        => 'text',
        ) );

                $wp_customize->add_setting( "autoelite_car_card_fuel_{$i}", array(
            'default'           => $c['fuel'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_control( "autoelite_car_card_fuel_{$i}", array(
            'label'       => sprintf( __( 'Card %d: Bahan Bakar', 'autoelite' ), $i ),
            'section'     => 'autoelite_sec_catalog',
            'type'        => 'text',
        ) );

                $wp_customize->add_setting( "autoelite_car_card_trans_{$i}", array(
            'default'           => $c['trans'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_control( "autoelite_car_card_trans_{$i}", array(
            'label'       => sprintf( __( 'Card %d: Transmisi', 'autoelite' ), $i ),
            'section'     => 'autoelite_sec_catalog',
            'type'        => 'text',
        ) );

                $wp_customize->add_setting( "autoelite_car_card_eff_{$i}", array(
            'default'           => $c['eff'],
            'sanitize_callback' => 'sanitize_text_field',
            'transport'         => 'postMessage',
        ) );
        $wp_customize->add_control( "autoelite_car_card_eff_{$i}", array(
            'label'       => sprintf( __( 'Card %d: Konsumsi BBM / Spesifikasi', 'autoelite' ), $i ),
            'section'     => 'autoelite_sec_catalog',
            'type'        => 'text',
        ) );
    }

                $wp_customize->add_section( 'autoelite_sec_process', array(
        'title'    => __( 'Section H: Proses Pembelian Eksklusif', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 80,
    ) );

    $wp_customize->add_setting( 'autoelite_process_title', array( 'default' => 'Proses Pembelian Eksklusif', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_process_title', array( 'label' => __( 'Judul Section Proses', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_process_desc', array( 'default' => 'Nikmati proses pembelian mobil yang mudah, cepat, dan transparan', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_process_desc', array( 'label' => __( 'Subjudul Proses', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'autoelite_process_subtitle', array( 'default' => 'Nikmati proses pembelian mobil yang mudah, cepat, dan transparan', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_process_subtitle', array( 'label' => __( 'Subjudul Proses Pembelian', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'autoelite_process_1_title', array( 'default' => 'Pilih Mobil', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_process_1_title', array( 'label' => __( 'Langkah 1 - Judul', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_process_1_desc', array( 'default' => 'Jelajahi koleksi premium kami secara online atau di showroom', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_process_1_desc', array( 'label' => __( 'Langkah 1 - Deskripsi', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'autoelite_process_2_title', array( 'default' => 'Test Drive', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_process_2_title', array( 'label' => __( 'Langkah 2 - Judul', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_process_2_desc', array( 'default' => 'Rasakan pengalaman mengemudi dengan test drive eksklusif', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_process_2_desc', array( 'label' => __( 'Langkah 2 - Deskripsi', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'autoelite_process_3_title', array( 'default' => 'Proses Transaksi', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_process_3_title', array( 'label' => __( 'Langkah 3 - Judul', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_process_3_desc', array( 'default' => 'Pilih skema pembayaran terbaik Anda dan selesaikan administrasi dengan cepat.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_process_3_desc', array( 'label' => __( 'Langkah 3 - Deskripsi', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'autoelite_process_4_title', array( 'default' => 'Pengiriman Aman', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_process_4_title', array( 'label' => __( 'Langkah 4 - Judul', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_process_4_desc', array( 'default' => 'Mobil Anda diantar dengan aman hingga ke tangan Anda', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_process_4_desc', array( 'label' => __( 'Langkah 4 - Deskripsi', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_step1_icon', array( 'default' => 'fas fa-search', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'autoelite_step1_icon', array( 'label' => __( 'Langkah 1 - Ikon FontAwesome', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_step1_title', array( 'default' => 'Pilih Mobil', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_step1_title', array( 'label' => __( 'Langkah 1 - Judul', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_step1_desc', array( 'default' => 'Jelajahi koleksi premium kami secara online atau di showroom', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_step1_desc', array( 'label' => __( 'Langkah 1 - Deskripsi', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_step2_icon', array( 'default' => 'fas fa-calendar-check', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'autoelite_step2_icon', array( 'label' => __( 'Langkah 2 - Ikon FontAwesome', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_step2_title', array( 'default' => 'Test Drive', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_step2_title', array( 'label' => __( 'Langkah 2 - Judul', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_step2_desc', array( 'default' => 'Rasakan pengalaman mengemudi dengan test drive eksklusif', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_step2_desc', array( 'label' => __( 'Langkah 2 - Deskripsi', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_step3_icon', array( 'default' => 'fas fa-file-contract', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'autoelite_step3_icon', array( 'label' => __( 'Langkah 3 - Ikon FontAwesome', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_step3_title', array( 'default' => 'Proses Transaksi', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_step3_title', array( 'label' => __( 'Langkah 3 - Judul', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_step3_desc', array( 'default' => 'Pilih skema pembayaran terbaik Anda dan selesaikan administrasi dengan cepat.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_step3_desc', array( 'label' => __( 'Langkah 3 - Deskripsi', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_step4_icon', array( 'default' => 'fas fa-truck', 'sanitize_callback' => 'sanitize_text_field' ) );
    $wp_customize->add_control( 'autoelite_step4_icon', array( 'label' => __( 'Langkah 4 - Ikon FontAwesome', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_step4_title', array( 'default' => 'Pengiriman Aman', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_step4_title', array( 'label' => __( 'Langkah 4 - Judul', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_step4_desc', array( 'default' => 'Mobil Anda diantar dengan aman hingga ke tangan Anda', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_step4_desc', array( 'label' => __( 'Langkah 4 - Deskripsi', 'autoelite' ), 'section' => 'autoelite_sec_process', 'type' => 'textarea' ) );

                $wp_customize->add_section( 'autoelite_sec_brands', array(
        'title'    => __( 'Section I: Merek Mobil Eksklusif', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 90,
    ) );

    $wp_customize->add_setting( 'autoelite_brands_title', array( 'default' => 'Merek Eksklusif', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_brands_title', array( 'label' => __( 'Judul Section Merek', 'autoelite' ), 'section' => 'autoelite_sec_brands', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_brands_desc', array( 'default' => 'Kami bermitra dengan merek-merek ternama untuk menghadirkan koleksi mobil mewah terbaik', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_brands_desc', array( 'label' => __( 'Subjudul Merek', 'autoelite' ), 'section' => 'autoelite_sec_brands', 'type' => 'textarea' ) );

        $brand_names = array(
        1 => 'Mercedes-Benz',
        2 => 'Toyota',
        3 => 'Honda',
        4 => 'Mitsubishi',
        5 => 'Suzuki',
        6 => 'BMW'
    );
    for ( $i = 1; $i <= 6; $i++ ) {
        $wp_customize->add_setting( "autoelite_brand_logo_{$i}", array(
            'default'           => '',
            'sanitize_callback' => 'esc_url_raw',
        ) );
        $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, "autoelite_brand_logo_{$i}", array(
            'label'       => sprintf( __( 'Logo Merek %d: %s', 'autoelite' ), $i, $brand_names[$i] ),
            'description' => __( 'Unggah logo custom jika ingin mengganti logo SVG bawaan tema.', 'autoelite' ),
            'section'     => 'autoelite_sec_brands',
        ) ) );
    }

                $wp_customize->add_section( 'autoelite_sec_testimonials', array(
        'title'    => __( 'Section J: Testimoni Pelanggan', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 100,
    ) );

    $wp_customize->add_setting( 'autoelite_testi_title', array( 'default' => 'Apa Kata Klien Kami?', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_testi_title', array( 'label' => __( 'Judul Section Testimoni', 'autoelite' ), 'section' => 'autoelite_sec_testimonials', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_testi_desc', array( 'default' => 'Cerita nyata dari klien kami yang telah merasakan layanan premium AutoElite', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_testi_desc', array( 'label' => __( 'Subjudul Testimoni', 'autoelite' ), 'section' => 'autoelite_sec_testimonials', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_testi1_name', array( 'default' => 'Budi Santoso', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_testi1_name', array( 'label' => __( 'Klien 1 - Nama', 'autoelite' ), 'section' => 'autoelite_sec_testimonials', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_testi1_photo', array( 'default' => 'https://randomuser.me/api/portraits/men/32.jpg', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_testi1_photo', array( 'label' => __( 'Klien 1 - Foto', 'autoelite' ), 'section' => 'autoelite_sec_testimonials' ) ) );
    $wp_customize->add_setting( 'autoelite_testi1_quote', array( 'default' => 'Pembelian mobil di AutoElite sangat eksklusif. Timnya profesional, mobil dalam kondisi sempurna, dan layanan VIP luar biasa.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_testi1_quote', array( 'label' => __( 'Klien 1 - Kutipan Testimoni', 'autoelite' ), 'section' => 'autoelite_sec_testimonials', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_testi2_name', array( 'default' => 'Sari Indah', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_testi2_name', array( 'label' => __( 'Klien 2 - Nama', 'autoelite' ), 'section' => 'autoelite_sec_testimonials', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_testi2_photo', array( 'default' => 'https://randomuser.me/api/portraits/women/44.jpg', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_testi2_photo', array( 'label' => __( 'Klien 2 - Foto', 'autoelite' ), 'section' => 'autoelite_sec_testimonials' ) ) );
    $wp_customize->add_setting( 'autoelite_testi2_quote', array( 'default' => 'Harga kompetitif dan proses pembiayaan sangat mudah. Saya mendapatkan mobil impian dengan pelayanan kelas dunia.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_testi2_quote', array( 'label' => __( 'Klien 2 - Kutipan Testimoni', 'autoelite' ), 'section' => 'autoelite_sec_testimonials', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_testi3_name', array( 'default' => 'Ahmad Fauzi', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_testi3_name', array( 'label' => __( 'Klien 3 - Nama', 'autoelite' ), 'section' => 'autoelite_sec_testimonials', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_testi3_photo', array( 'default' => 'https://randomuser.me/api/portraits/men/76.jpg', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_testi3_photo', array( 'label' => __( 'Klien 3 - Foto', 'autoelite' ), 'section' => 'autoelite_sec_testimonials' ) ) );
    $wp_customize->add_setting( 'autoelite_testi3_quote', array( 'default' => 'Layanan purna jual sangat memuaskan. AutoElite benar-benar mengutamakan kepuasan klien.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_testi3_quote', array( 'label' => __( 'Klien 3 - Kutipan Testimoni', 'autoelite' ), 'section' => 'autoelite_sec_testimonials', 'type' => 'textarea' ) );

                $wp_customize->add_section( 'autoelite_sec_faq', array(
        'title'    => __( 'Section K: FAQ (Tanya Jawab)', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 110,
    ) );

    $wp_customize->add_setting( 'autoelite_faq_title', array( 'default' => 'Pertanyaan Umum', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq_title', array( 'label' => __( 'Judul Section FAQ', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_faq_desc', array( 'default' => 'Jawaban atas pertanyaan Anda tentang pembelian mobil di AutoElite', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq_desc', array( 'label' => __( 'Subjudul FAQ', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_faq1_q', array( 'default' => 'Bagaimana cara membeli mobil di sini?', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq1_q', array( 'label' => __( 'FAQ 1 - Pertanyaan', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_faq1_a', array( 'default' => 'Prosesnya mudah! Pilih mobil impianmu di situs kami, isi formulir pemesanan, dan tim kami siap membantu sampai mobilmu dikirim ke rumah.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq1_a', array( 'label' => __( 'FAQ 1 - Jawaban', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_faq2_q', array( 'default' => 'Apakah ada garansi untuk mobil bekas?', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq2_q', array( 'label' => __( 'FAQ 2 - Pertanyaan', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_faq2_a', array( 'default' => 'Ya, mobil bekas kami dilengkapi garansi mesin 1 tahun dan laporan inspeksi lengkap.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq2_a', array( 'label' => __( 'FAQ 2 - Jawaban', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_faq3_q', array( 'default' => 'Bagaimana cara trade-in mobil lama?', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq3_q', array( 'label' => __( 'FAQ 3 - Pertanyaan', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_faq3_a', array( 'default' => 'Bawa mobil Anda ke showroom untuk penilaian gratis. Nilai trade-in dapat digunakan sebagai pembayaran untuk mobil baru.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq3_a', array( 'label' => __( 'FAQ 3 - Jawaban', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_faq4_q', array( 'default' => 'Apakah melayani pengiriman ke luar kota / pulau?', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq4_q', array( 'label' => __( 'FAQ 4 - Pertanyaan', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_faq4_a', array( 'default' => 'Ya, kami melayani pengiriman unit mobil ke seluruh wilayah Indonesia dengan asuransi pengiriman penuh dan towing khusus.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq4_a', array( 'label' => __( 'FAQ 4 - Jawaban', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'textarea' ) );

        $wp_customize->add_setting( 'autoelite_faq5_q', array( 'default' => 'Bagaimana metode pembayaran yang tersedia?', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq5_q', array( 'label' => __( 'FAQ 5 - Pertanyaan', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_faq5_a', array( 'default' => 'Kami menerima pembayaran tunai (cash), transfer bank resmi perusahaan, serta pembiayaan kredit melalui partner leasing terpercaya dengan bunga kompetitif.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_faq5_a', array( 'label' => __( 'FAQ 5 - Jawaban', 'autoelite' ), 'section' => 'autoelite_sec_faq', 'type' => 'textarea' ) );

                $wp_customize->add_section( 'autoelite_sec_contact', array(
        'title'    => __( 'Section L: Lokasi & Floating WhatsApp', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 120,
    ) );

        $wp_customize->add_setting( 'autoelite_location_title', array( 'default' => 'Kunjungi Showroom Kami', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_location_title', array( 'label' => __( 'Judul Section Lokasi', 'autoelite' ), 'section' => 'autoelite_sec_contact', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_location_desc', array( 'default' => 'Temukan lokasi showroom eksklusif kami di jantung kota Jakarta', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_location_desc', array( 'label' => __( 'Subjudul Lokasi', 'autoelite' ), 'section' => 'autoelite_sec_contact', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'autoelite_location_box_title', array( 'default' => 'Lokasi Utama AutoElite Jakarta', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_location_box_title', array( 'label' => __( 'Judul Kotak Lokasi', 'autoelite' ), 'section' => 'autoelite_sec_contact', 'type' => 'text' ) );

        $wp_customize->add_setting( 'autoelite_custom_address', array(
        'default'           => 'Prestige Motorcars, Jl. Pluit Selatan Raya No.8A, Jakarta Utara',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_custom_address', array(
        'label'       => __( 'Custom Alamat', 'autoelite' ),
        'section'     => 'autoelite_sec_contact',
        'type'        => 'textarea',
    ) );

        $wp_customize->add_setting( 'autoelite_map_share_link', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_map_share_link', array(
        'label'       => __( 'Link Bagikan Google Maps (Auto-Fill / Opsional)', 'autoelite' ),
        'description' => __( 'Tempelkan link share (maps.app.goo.gl/...) untuk mendeteksi lokasi otomatis.', 'autoelite' ),
        'section'     => 'autoelite_sec_contact',
        'type'        => 'url',
    ) );

        $wp_customize->add_setting( 'autoelite_map_embed_code', array(
        'default'           => '',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_map_embed_code', array(
        'label'       => __( 'Kode Embed / URL Iframe Google Maps', 'autoelite' ),
        'description' => __( 'Pilih "Bagikan" -> "Sematkan peta" di Google Maps lalu salin kode HTML-nya ke sini, atau salin hanya URL dari src-nya. Jika kosong, peta akan menggunakan pencarian berdasarkan "Custom Alamat" di atas.', 'autoelite' ),
        'section'     => 'autoelite_sec_contact',
        'type'        => 'textarea',
    ) );

        $wp_customize->add_setting( 'autoelite_location_address', array(
        'default'           => 'Prestige Motorcars, Jl. Pluit Selatan Raya No.8A, Jakarta Utara',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_setting( 'autoelite_dealer_address', array(
        'default'           => 'Prestige Motorcars, Jl. Pluit Selatan Raya No.8A, Jakarta Utara',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );

        $wp_customize->add_setting( 'autoelite_wa_number', array(
        'default'           => '628123456789',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_wa_number', array(
        'label'       => __( 'Nomor WhatsApp Sales (Format 62xxx)', 'autoelite' ),
        'section'     => 'autoelite_sec_contact',
        'type'        => 'text',
    ) );

    $wp_customize->add_setting( 'autoelite_wa_message', array(
        'default'           => 'Halo AutoElite, saya tertarik untuk konsultasi unit mobil mewah.',
        'sanitize_callback' => 'sanitize_text_field',
    ) );
    $wp_customize->add_control( 'autoelite_wa_message', array(
        'label'       => __( 'Pesan Pembuka Otomatis WhatsApp', 'autoelite' ),
        'section'     => 'autoelite_sec_contact',
        'type'        => 'text',
    ) );

        $wp_customize->add_setting( 'autoelite_email_address', array(
        'default'           => 'info@autoelite.com',
        'sanitize_callback' => 'sanitize_email',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_email_address', array(
        'label'       => __( 'Alamat Email Dealer', 'autoelite' ),
        'section'     => 'autoelite_sec_contact',
        'type'        => 'email',
    ) );

                $wp_customize->add_section( 'autoelite_sec_bottom_cta', array(
        'title'    => __( 'Section CTA: Wujudkan Mobil Impian', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 125,
    ) );

    $wp_customize->add_setting( 'autoelite_cta_title', array( 'default' => 'Wujudkan Mobil Impian Anda Sekarang', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_cta_title', array( 'label' => __( 'Judul CTA Section', 'autoelite' ), 'section' => 'autoelite_sec_bottom_cta', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_cta_desc', array( 'default' => 'Hubungi kami untuk konsultasi eksklusif dan penawaran terbaik. Tim VIP kami siap melayani Anda.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_cta_desc', array( 'label' => __( 'Deskripsi Ajakan CTA', 'autoelite' ), 'section' => 'autoelite_sec_bottom_cta', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'autoelite_cta_btn1_text', array( 'default' => 'Hubungi Sekarang', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_cta_btn1_text', array( 'label' => __( 'Teks Tombol 1 (Telepon)', 'autoelite' ), 'section' => 'autoelite_sec_bottom_cta', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_cta_btn1_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'autoelite_cta_btn1_url', array( 'label' => __( 'Custom Link Tombol 1 (Opsional)', 'autoelite' ), 'section' => 'autoelite_sec_bottom_cta', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_cta_primary_text', array( 'default' => 'Hubungi Sekarang', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_cta_primary_text', array( 'label' => __( 'Teks Tombol Primary (Telepon)', 'autoelite' ), 'section' => 'autoelite_sec_bottom_cta', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_cta_primary_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'autoelite_cta_primary_url', array( 'label' => __( 'Custom Link Tombol Primary', 'autoelite' ), 'section' => 'autoelite_sec_bottom_cta', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_cta_btn2_text', array( 'default' => 'Chat WhatsApp', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_cta_btn2_text', array( 'label' => __( 'Teks Tombol 2 (WhatsApp)', 'autoelite' ), 'section' => 'autoelite_sec_bottom_cta', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_cta_wa_text', array( 'default' => 'Chat WhatsApp', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_cta_wa_text', array( 'label' => __( 'Teks Tombol WhatsApp CTA', 'autoelite' ), 'section' => 'autoelite_sec_bottom_cta', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_cta_wa_number', array( 'default' => '6281391123841', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_cta_wa_number', array( 'label' => __( 'Nomor WhatsApp Tombol CTA', 'autoelite' ), 'section' => 'autoelite_sec_bottom_cta', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_wa_floating_number', array( 'default' => '6281391123841', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_wa_floating_number', array( 'label' => __( 'Nomor WhatsApp Floating Button (Pojok Kanan Bawah)', 'autoelite' ), 'section' => 'autoelite_sec_contact', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_cta_btn2_url', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'autoelite_cta_btn2_url', array( 'label' => __( 'Custom Link Tombol 2 (Opsional)', 'autoelite' ), 'section' => 'autoelite_sec_bottom_cta', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_cta_bg_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_cta_bg_image', array(
        'label'       => __( 'Background Image CTA (Opsional)', 'autoelite' ),
        'section'     => 'autoelite_sec_bottom_cta',
    ) ) );

                $wp_customize->add_section( 'autoelite_sec_footer', array(
        'title'    => __( 'Section M: Footer & Hak Cipta', 'autoelite' ),
        'panel'    => 'panel_autoelite_settings',
        'priority' => 130,
    ) );

        $wp_customize->add_setting( 'autoelite_footer_desc', array(
        'default'           => 'Dealer mobil mewah terpercaya dengan pengalaman 15 tahun melayani klien eksklusif di seluruh Indonesia.',
        'sanitize_callback' => 'sanitize_textarea_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_footer_desc', array(
        'label'       => __( 'Deskripsi Singkat Footer', 'autoelite' ),
        'section'     => 'autoelite_sec_footer',
        'type'        => 'textarea',
    ) );

        $wp_customize->add_setting( 'autoelite_footer_col1_title', array( 'default' => 'Tautan Cepat', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_footer_col1_title', array( 'label' => __( 'Judul Kolom 1 (Tautan Cepat)', 'autoelite' ), 'section' => 'autoelite_sec_footer', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_footer_col2_title', array( 'default' => 'Layanan', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_footer_col2_title', array( 'label' => __( 'Judul Kolom 2 (Layanan)', 'autoelite' ), 'section' => 'autoelite_sec_footer', 'type' => 'text' ) );

        $wp_customize->add_setting( 'autoelite_footer_serv1_label', array( 'default' => 'Jual Mobil', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_footer_serv1_label', array( 'label' => __( 'Layanan 1 - Label', 'autoelite' ), 'section' => 'autoelite_sec_footer', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_footer_serv2_label', array( 'default' => 'Beli Mobil', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_footer_serv2_label', array( 'label' => __( 'Layanan 2 - Label', 'autoelite' ), 'section' => 'autoelite_sec_footer', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_footer_serv3_label', array( 'default' => 'Trade-In', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_footer_serv3_label', array( 'label' => __( 'Layanan 3 - Label', 'autoelite' ), 'section' => 'autoelite_sec_footer', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_footer_serv4_label', array( 'default' => 'Pembiayaan Mobil', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_footer_serv4_label', array( 'label' => __( 'Layanan 4 - Label', 'autoelite' ), 'section' => 'autoelite_sec_footer', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_footer_serv5_label', array( 'default' => 'Service & Perawatan', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_footer_serv5_label', array( 'label' => __( 'Layanan 5 - Label', 'autoelite' ), 'section' => 'autoelite_sec_footer', 'type' => 'text' ) );

        $wp_customize->add_setting( 'autoelite_footer_copyright', array(
        'default'           => 'AutoElite. All rights reserved.',
        'sanitize_callback' => 'sanitize_text_field',
        'transport'         => 'postMessage',
    ) );
    $wp_customize->add_control( 'autoelite_footer_copyright', array(
        'label'       => __( 'Teks Hak Cipta / Copyright', 'autoelite' ),
        'section'     => 'autoelite_sec_footer',
        'type'        => 'text',
    ) );

        $wp_customize->add_setting( 'autoelite_social_instagram', array( 'default' => 'https://instagram.com/autoelite_id', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'autoelite_social_instagram', array( 'label' => __( 'Link Instagram', 'autoelite' ), 'section' => 'autoelite_sec_footer', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_social_facebook', array( 'default' => 'https://facebook.com/autoelite', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'autoelite_social_facebook', array( 'label' => __( 'Link Facebook', 'autoelite' ), 'section' => 'autoelite_sec_footer', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_social_tiktok', array( 'default' => 'https://tiktok.com/@autoelite_id', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'autoelite_social_tiktok', array( 'label' => __( 'Link TikTok', 'autoelite' ), 'section' => 'autoelite_sec_footer', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_social_youtube', array( 'default' => 'https://youtube.com/autoelite', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( 'autoelite_social_youtube', array( 'label' => __( 'Link YouTube', 'autoelite' ), 'section' => 'autoelite_sec_footer', 'type' => 'text' ) );

    // ==========================================
    // SECTION: Halaman Tentang Kami (About Showroom)
    // ==========================================
    $wp_customize->add_section( 'autoelite_about_section', array(
        'title'       => __( '🏢 Pengaturan Halaman Tentang Kami', 'autoelite' ),
        'description' => __( 'Kelola seluruh konten, teks visi misi, 3 pilar keunggulan, dan foto-foto showroom pada halaman Tentang Kami / Sample Page.', 'autoelite' ),
        'panel'       => 'panel_autoelite_settings',
        'priority'    => 135,
    ) );

    // Blok 1: Hero Showroom
    $wp_customize->add_setting( 'autoelite_about_hero_badge', array( 'default' => 'OFFICIAL SHOWROOM & DEALERSHIP', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_about_hero_badge', array( 'label' => __( 'Blok 1: Lencana / Badge Hero', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_about_hero_title', array( 'default' => 'Mewujudkan Standar Kemewahan & Performa Terbaik', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_about_hero_title', array( 'label' => __( 'Blok 1: Judul Utama Hero', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_about_hero_desc', array( 'default' => 'AutoElite hadir sebagai pusat kurasi kendaraan premium dan mobil mewah pilihan. Kami menjembatani gairah berkendara Anda dengan unit eksklusif bergaransi serta layanan personal kelas satu.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_about_hero_desc', array( 'label' => __( 'Blok 1: Deskripsi Hero', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'autoelite_about_hero_image', array( 'default' => 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=800&q=80', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_about_hero_image', array(
        'label'       => __( 'Blok 1: Foto Mobil Hero', 'autoelite' ),
        'section'     => 'autoelite_about_section',
    ) ) );

    // Blok 2: Dedikasi Kualitas
    $wp_customize->add_setting( 'autoelite_about_quality_badge', array( 'default' => 'STANDAR SHOWROOM TERTINGGI', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_about_quality_badge', array( 'label' => __( 'Blok 2: Lencana / Badge Kualitas', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_about_quality_title', array( 'default' => 'Dedikasi Kualitas Tanpa Kompromi', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_about_quality_title', array( 'label' => __( 'Blok 2: Judul Kualitas', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'text' ) );

    $wp_customize->add_setting( 'autoelite_about_quality_desc', array( 'default' => 'Setiap unit di AutoElite bukan sekadar kendaraan, melainkan sebuah mahakarya presisi. Kami memastikan setiap mobil yang tiba di showroom melalui 150+ titik inspeksi komprehensif—mencakup integritas sasis, riwayat servis resmi, sistem kelistrikan, hingga keabsahan dokumen legalitas 100%.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_about_quality_desc', array( 'label' => __( 'Blok 2: Deskripsi Kualitas', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'textarea' ) );

    $wp_customize->add_setting( 'autoelite_about_quality_image', array( 'default' => 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_about_quality_image', array(
        'label'       => __( 'Blok 2: Foto Inspeksi Kualitas', 'autoelite' ),
        'section'     => 'autoelite_about_section',
    ) ) );

    // Blok 3: 3 Pilar Keunggulan
    // Pilar 1
    $wp_customize->add_setting( 'autoelite_pillar_1_image', array( 'default' => 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=600&q=80', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_pillar_1_image', array(
        'label'       => __( 'Pilar 1: Foto Header', 'autoelite' ),
        'section'     => 'autoelite_about_section',
    ) ) );
    $wp_customize->add_setting( 'autoelite_pillar_1_title', array( 'default' => '01. Kurasi Eksklusif', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_pillar_1_title', array( 'label' => __( 'Pilar 1: Judul', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_pillar_1_desc', array( 'default' => 'Hanya unit dengan kondisi prima, bebas tabrakan besar, dan bebas banjir yang layak berada di jajaran koleksi showroom kami.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_pillar_1_desc', array( 'label' => __( 'Pilar 1: Deskripsi', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'textarea' ) );

    // Pilar 2
    $wp_customize->add_setting( 'autoelite_pillar_2_image', array( 'default' => 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=600&q=80', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_pillar_2_image', array(
        'label'       => __( 'Pilar 2: Foto Header', 'autoelite' ),
        'section'     => 'autoelite_about_section',
    ) ) );
    $wp_customize->add_setting( 'autoelite_pillar_2_title', array( 'default' => '02. Transparansi Dokumen', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_pillar_2_title', array( 'label' => __( 'Pilar 2: Judul', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_pillar_2_desc', array( 'default' => 'Jaminan keaslian faktur, BPKB, dan STNK yang valid serta siap proses balik nama secara aman dan cepat.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_pillar_2_desc', array( 'label' => __( 'Pilar 2: Deskripsi', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'textarea' ) );

    // Pilar 3
    $wp_customize->add_setting( 'autoelite_pillar_3_image', array( 'default' => 'https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&w=600&q=80', 'sanitize_callback' => 'esc_url_raw' ) );
    $wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'autoelite_pillar_3_image', array(
        'label'       => __( 'Pilar 3: Foto Header', 'autoelite' ),
        'section'     => 'autoelite_about_section',
    ) ) );
    $wp_customize->add_setting( 'autoelite_pillar_3_title', array( 'default' => '03. Layanan VIP', 'sanitize_callback' => 'sanitize_text_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_pillar_3_title', array( 'label' => __( 'Pilar 3: Judul', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'text' ) );
    $wp_customize->add_setting( 'autoelite_pillar_3_desc', array( 'default' => 'Konsultasi personal kebutuhan armada, fasilitas test drive fleksibel, hingga penawaran opsi kredit eksklusif.', 'sanitize_callback' => 'sanitize_textarea_field', 'transport' => 'postMessage' ) );
    $wp_customize->add_control( 'autoelite_pillar_3_desc', array( 'label' => __( 'Pilar 3: Deskripsi', 'autoelite' ), 'section' => 'autoelite_about_section', 'type' => 'textarea' ) );

    if ( isset( $wp_customize->selective_refresh ) ) {

                $wp_customize->selective_refresh->add_partial( 'autoelite_brand_title', array(
            'selector'        => '.navbar-brand',
            'render_callback' => function() {
                $logo = get_theme_mod( 'autoelite_logo_light', '' );
                $brand = get_theme_mod( 'autoelite_brand_title', 'AutoElite' );
                if ( ! empty( $logo ) ) {
                    return '<img src="' . esc_url( $logo ) . '" alt="' . esc_attr( $brand ) . '" style="max-height: 40px;">';
                }
                return '<h1 class="heading-font fs-3 fw-bold text-gold mb-0">Auto<span class="text-white">Elite</span></h1>';
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_nav_home_label', array(
            'selector'        => '.nav-link-home',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_nav_home_label', 'Beranda' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_nav_cars_label', array(
            'selector'        => '.nav-link-cars',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_nav_cars_label', 'Mobil' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_nav_about_label', array(
            'selector'        => '.nav-link-about',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_nav_about_label', 'Tentang Kami' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_nav_location_label', array(
            'selector'        => '.nav-link-location',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_nav_location_label', 'Lokasi' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_nav_testi_label', array(
            'selector'        => '.nav-link-testi',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_nav_testi_label', 'Testimoni' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_nav_contact_label', array(
            'selector'        => '.nav-link-contact',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_nav_contact_label', 'Kontak' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_header_cta_text', array(
            'selector'        => '.nav-header-cta-btn',
            'render_callback' => function() {
                return '<i class="fas fa-phone me-2"></i><span class="nav-header-cta-text">' . esc_html( get_theme_mod( 'autoelite_header_cta_text', 'Hubungi Kami' ) ) . '</span>';
            },
        ) );

                $wp_customize->selective_refresh->add_partial( 'autoelite_hero_image', array(
            'selector'            => 'section.hero-bg',
            'container_inclusive' => true,
            'render_callback'     => 'autoelite_render_hero_section_partial',
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_hero_title', array(
            'selector'        => '.hero-bg h1.heading-font',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_hero_title', 'Wujudkan Impian Anda dengan Mobil Mewah' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_hero_desc', array(
            'selector'        => '.hero-bg p.hero-desc',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_hero_desc', 'AutoElite menawarkan koleksi mobil premium dengan layanan eksklusif, harga kompetitif, dan pengalaman pembelian yang tak tertandingi.' ) );
            },
        ) );

        // Shortcut Tombol 1: Jelajahi Koleksi
        $wp_customize->selective_refresh->add_partial( 'hero_btn1_partial', array(
            'selector'            => '.hero-btn-primary',
            'settings'            => array( 'autoelite_hero_btn1_text', 'autoelite_hero_btn1_url' ),
            'render_callback'     => function() {
                return '<i class="fas fa-car mr-2"></i>' . esc_html( get_theme_mod( 'autoelite_hero_btn1_text', 'Jelajahi Koleksi' ) );
            },
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        // Shortcut Tombol 2: Booking Test Drive
        $wp_customize->selective_refresh->add_partial( 'hero_btn2_partial', array(
            'selector'            => '.hero-btn-secondary',
            'settings'            => array( 'autoelite_hero_btn2_text', 'autoelite_hero_btn2_url' ),
            'render_callback'     => function() {
                return '<i class="far fa-calendar-alt mr-2"></i>' . esc_html( get_theme_mod( 'autoelite_hero_btn2_text', 'Booking Test Drive' ) );
            },
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

                $wp_customize->selective_refresh->add_partial( 'autoelite_whyus_title', array(
            'selector'        => '.whyus-section-title',
            'render_callback' => function() {
                $title = get_theme_mod( 'autoelite_whyus_title', 'Mengapa AutoElite?' );
                if ( stripos( $title, 'AutoElite' ) !== false ) {
                    return preg_replace( '/(AutoElite\??)/i', '<span class="text-amber-500 text-gold">$1</span>', esc_html( $title ) );
                }
                return esc_html( $title );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_whyus_desc', array(
            'selector'        => '.whyus-section-desc',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_whyus_desc', 'Kami menghadirkan pengalaman pembelian mobil mewah dengan layanan kelas dunia dan kualitas tak tertandingi.' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_whyus_1_title', array(
            'selector'        => '.whyus-card-1-title',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_whyus_1_title', 'Garansi Premium' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_whyus_2_title', array(
            'selector'        => '.whyus-card-2-title',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_whyus_2_title', 'Pengiriman Aman' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_whyus_3_title', array(
            'selector'        => '.whyus-card-3-title',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_whyus_3_title', 'Layanan VIP 24/7' ) );
            },
        ) );

                $wp_customize->selective_refresh->add_partial( 'autoelite_stat1_num', array(
            'selector'        => '.stats-card-1 .stat-number',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_stat1_num', '12,000+' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_stat2_num', array(
            'selector'        => '.stats-card-2 .stat-number',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_stat2_num', '700+' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_stat3_num', array(
            'selector'        => '.stats-card-3 .stat-number',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_stat3_num', '15' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_stat4_num', array(
            'selector'        => '.stats-card-4 .stat-number',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_stat4_num', '60+' ) );
            },
        ) );

                $wp_customize->selective_refresh->add_partial( 'autoelite_about_title', array(
            'selector'        => '.about-section-title',
            'render_callback' => function() {
                $title = get_theme_mod( 'autoelite_about_title', 'Tentang AutoElite' );
                if ( stripos( $title, 'AutoElite' ) !== false ) {
                    return preg_replace( '/(AutoElite)/i', '<span class="text-amber-500 text-gold">$1</span>', esc_html( $title ) );
                }
                return esc_html( $title );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_about_subtitle', array(
            'selector'        => '.about-section-subtitle',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_about_subtitle', 'Pusat mobil mewah dengan layanan eksklusif sejak 2010' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_about_story_desc', array(
            'selector'        => '.about-story-text',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_about_story_desc', 'Sejak 2010, AutoElite menjadi pelopor otomotif premium di Indonesia...' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_about_vision_desc', array(
            'selector'        => '.about-vision-text',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_about_vision_desc', 'Menjadi dealer mobil mewah terkemuka di Asia...' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_about_mission_desc', array(
            'selector'        => '.about-mission-text',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_about_mission_desc', 'Memberikan pengalaman pembelian elegan...' ) );
            },
        ) );

                $wp_customize->selective_refresh->add_partial( 'autoelite_promo_sec_title', array(
            'selector'        => '.promo-section-title',
            'render_callback' => function() {
                $title = get_theme_mod( 'autoelite_promo_sec_title', 'Penawaran Eksklusif' );
                if ( stripos( $title, 'Eksklusif' ) !== false ) {
                    return preg_replace( '/(Eksklusif)/i', '<span class="text-amber-500 text-gold">$1</span>', esc_html( $title ) );
                }
                return esc_html( $title );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_promo1_title', array(
            'selector'        => '.promo-card-1-title',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_promo1_title', 'Diskon Rp 25 Juta' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_promo2_title', array(
            'selector'        => '.promo-card-2-title',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_promo2_title', 'Garansi Resmi 1 Tahun' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_promo3_title', array(
            'selector'        => '.promo-card-3-title',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_promo3_title', 'Servis Gratis 2 Tahun' ) );
            },
        ) );

                $wp_customize->selective_refresh->add_partial( 'autoelite_catalog_title', array(
            'selector'        => '.catalog-section-title',
            'render_callback' => function() {
                $title = get_theme_mod( 'autoelite_catalog_title', 'Koleksi Mobil Premium' );
                if ( stripos( $title, 'Premium' ) !== false ) {
                    return preg_replace( '/(Premium)/i', '<span class="text-amber-500 text-gold">$1</span>', esc_html( $title ) );
                }
                return esc_html( $title );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_catalog_btn_detail', array(
            'selector'        => '.car-btn-detail-text',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_catalog_btn_detail', 'Lihat Detail' ) );
            },
        ) );

                for ( $i = 1; $i <= 6; $i++ ) {
            $wp_customize->selective_refresh->add_partial( "autoelite_car_card_img_{$i}", array(
                'selector'        => ".car-card-img-wrap-{$i}",
                'render_callback' => function() use ( $i ) {
                    $img = get_theme_mod( "autoelite_car_card_img_{$i}", '' );
                    $title = get_theme_mod( "autoelite_car_card_title_{$i}", 'Mobil' );
                    $badge = get_theme_mod( "autoelite_car_card_badge_{$i}", '' );
                    $html = '<img alt="' . esc_attr( $title ) . '" class="img-fluid" src="' . esc_url( $img ) . '" style="height: 224px; width: 100%; object-fit: cover;"/>';
                    if ( ! empty( $badge ) ) {
                        $html .= '<span class="position-absolute top-0 end-0 mt-3 me-3 bg-danger text-white px-3 py-1 rounded-pill fw-semibold small car-card-badge-' . $i . '">' . esc_html( $badge ) . '</span>';
                    }
                    return $html;
                },
            ) );

            $wp_customize->selective_refresh->add_partial( "autoelite_car_card_title_{$i}", array(
                'selector'        => ".car-card-title-{$i}",
                'render_callback' => function() use ( $i ) {
                    return esc_html( get_theme_mod( "autoelite_car_card_title_{$i}", 'Mobil' ) );
                },
            ) );

            $wp_customize->selective_refresh->add_partial( "autoelite_car_card_price_{$i}", array(
                'selector'        => ".car-card-price-{$i}",
                'render_callback' => function() use ( $i ) {
                    return esc_html( get_theme_mod( "autoelite_car_card_price_{$i}", 'Rp 0' ) );
                },
            ) );

            $wp_customize->selective_refresh->add_partial( "autoelite_car_card_badge_{$i}", array(
                'selector'        => ".car-card-badge-{$i}",
                'render_callback' => function() use ( $i ) {
                    return esc_html( get_theme_mod( "autoelite_car_card_badge_{$i}", '' ) );
                },
            ) );
        }

                $wp_customize->selective_refresh->add_partial( 'autoelite_process_title', array(
            'selector'        => '.process-section-title',
            'render_callback' => function() {
                $title = get_theme_mod( 'autoelite_process_title', 'Proses Pembelian Eksklusif' );
                if ( stripos( $title, 'Eksklusif' ) !== false ) {
                    return preg_replace( '/(Eksklusif)/i', '<span class="text-amber-500 text-gold">$1</span>', esc_html( $title ) );
                }
                return esc_html( $title );
            },
        ) );

                $wp_customize->selective_refresh->add_partial( 'autoelite_brands_title', array(
            'selector'        => '.brands-section-title',
            'render_callback' => function() {
                $title = get_theme_mod( 'autoelite_brands_title', 'Merek Eksklusif' );
                if ( stripos( $title, 'Eksklusif' ) !== false ) {
                    return preg_replace( '/(Eksklusif)/i', '<span class="text-amber-500 text-gold">$1</span>', esc_html( $title ) );
                }
                return esc_html( $title );
            },
        ) );

        for ( $b = 1; $b <= 6; $b++ ) {
            $wp_customize->selective_refresh->add_partial( "autoelite_brand_logo_{$b}", array(
                'selector'        => ".brand-logo-item-{$b}",
                'render_callback' => function() use ( $b ) {
                    $custom_logo = get_theme_mod( "autoelite_brand_logo_{$b}", '' );
                    $defaults = array( 1 => 'mercedes-benz.svg', 2 => 'toyota.svg', 3 => 'honda.svg', 4 => 'mitsubishi.svg', 5 => 'suzuki.svg', 6 => 'bmw.svg' );
                    $src = ! empty( $custom_logo ) ? $custom_logo : get_template_directory_uri() . '/images/brands/' . $defaults[$b];
                    return '<img alt="Brand Logo ' . $b . '" class="brand-image" src="' . esc_url( $src ) . '"/>';
                },
            ) );
        }

                $wp_customize->selective_refresh->add_partial( 'autoelite_testi_title', array(
            'selector'        => '.testi-section-title',
            'render_callback' => function() {
                $title = get_theme_mod( 'autoelite_testi_title', 'Apa Kata Klien Kami?' );
                if ( stripos( $title, 'Klien Kami' ) !== false ) {
                    return preg_replace( '/(Klien Kami\??)/i', '<span class="text-amber-500 text-gold">$1</span>', esc_html( $title ) );
                }
                return esc_html( $title );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_testi1_quote', array(
            'selector'        => '.testi-card-1-quote',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_testi1_quote', 'Pembelian mobil di AutoElite sangat eksklusif...' ) );
            },
        ) );

                $wp_customize->selective_refresh->add_partial( 'autoelite_faq_title', array(
            'selector'        => '.faq-section-title',
            'render_callback' => function() {
                $title = get_theme_mod( 'autoelite_faq_title', 'Pertanyaan Umum' );
                if ( stripos( $title, 'Umum' ) !== false ) {
                    return preg_replace( '/(Umum)/i', '<span class="text-amber-500 text-gold">$1</span>', esc_html( $title ) );
                }
                return esc_html( $title );
            },
        ) );

                $wp_customize->selective_refresh->add_partial( 'autoelite_location_title', array(
            'selector'        => '.location-section-title',
            'render_callback' => function() {
                $title = get_theme_mod( 'autoelite_location_title', 'Kunjungi Showroom Kami' );
                if ( stripos( $title, 'Showroom' ) !== false ) {
                    return preg_replace( '/(Showroom)/i', '<span class="text-amber-500 text-gold">$1</span>', esc_html( $title ) );
                }
                return esc_html( $title );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_dealer_address', array(
            'selector'        => '.footer-contact-address',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_dealer_address', 'Jl. Otomotif No. 123, Jakarta, Indonesia' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_maps_iframe', array(
            'selector'        => '.location-maps-iframe-container',
            'settings'        => array( 'autoelite_maps_url', 'autoelite_maps_location', 'autoelite_maps_embed_url' ),
            'render_callback' => function() {
                $maps_src = autoelite_get_maps_embed_src();
                return '<iframe allowfullscreen="" aria-label="Peta lokasi AutoElite di Jakarta" class="w-full h-full border-0" loading="lazy" src="' . esc_url( $maps_src ) . '"></iframe>';
            },
        ) );

                $wp_customize->selective_refresh->add_partial( 'autoelite_cta_title', array(
            'selector'        => '.bottom-cta-title',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_cta_title', 'Wujudkan Mobil Impian Anda Sekarang' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_cta_desc', array(
            'selector'        => '.bottom-cta-desc',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_cta_desc', 'Hubungi kami untuk konsultasi eksklusif dan penawaran terbaik. Tim VIP kami siap melayani Anda.' ) );
            },
        ) );

        // Tombol Primary CTA
        $wp_customize->selective_refresh->add_partial( 'autoelite_cta_primary_btn_partial', array(
            'selector'            => '.cta-primary-btn',
            'settings'            => array( 'autoelite_cta_primary_text', 'autoelite_cta_primary_url', 'autoelite_cta_btn1_text', 'autoelite_cta_btn1_url' ),
            'render_callback'     => function() {
                $text = get_theme_mod( 'autoelite_cta_primary_text', get_theme_mod( 'autoelite_cta_btn1_text', 'Hubungi Sekarang' ) );
                return '<i class="fas fa-phone mr-2"></i>' . esc_html( $text );
            },
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        // Tombol Chat WhatsApp CTA
        $wp_customize->selective_refresh->add_partial( 'autoelite_cta_wa_btn_partial', array(
            'selector'            => '.cta-whatsapp-btn, #btn-cta-whatsapp',
            'settings'            => array( 'autoelite_cta_wa_text', 'autoelite_cta_wa_number', 'autoelite_cta_btn2_text' ),
            'render_callback'     => function() {
                $text = get_theme_mod( 'autoelite_cta_wa_text', get_theme_mod( 'autoelite_cta_btn2_text', 'Chat WhatsApp' ) );
                return '<i class="fab fa-whatsapp mr-2"></i>' . esc_html( $text );
            },
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        // Section Promo Partials
        $wp_customize->selective_refresh->add_partial( 'autoelite_promo_subtitle_partial', array(
            'selector'            => '.promo-subtitle',
            'settings'            => array( 'autoelite_promo_subtitle', 'autoelite_promo_sec_desc' ),
            'render_callback'     => function() {
                return esc_html( get_theme_mod( 'autoelite_promo_subtitle', get_theme_mod( 'autoelite_promo_sec_desc', 'Manfaatkan promo terbatas untuk koleksi mobil premium kami' ) ) );
            },
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_promo_btn_partial', array(
            'selector'            => '.promo-btn-claim',
            'settings'            => array( 'autoelite_promo_btn_text', 'autoelite_promo_btn_url' ),
            'render_callback'     => function() {
                return '<i class="fas fa-tags mr-2"></i>' . esc_html( get_theme_mod( 'autoelite_promo_btn_text', 'Claim Promo Sekarang' ) );
            },
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        // Section Process Partials
        $wp_customize->selective_refresh->add_partial( 'autoelite_process_subtitle_partial', array(
            'selector'            => '.process-subtitle',
            'settings'            => array( 'autoelite_process_subtitle', 'autoelite_process_desc' ),
            'render_callback'     => function() {
                return esc_html( get_theme_mod( 'autoelite_process_subtitle', get_theme_mod( 'autoelite_process_desc', 'Nikmati proses pembelian mobil yang mudah, cepat, dan transparan' ) ) );
            },
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_process_step_1_partial', array(
            'selector'            => '.process-step-1',
            'settings'            => array( 'autoelite_process_1_title', 'autoelite_process_1_desc', 'autoelite_step1_title', 'autoelite_step1_desc' ),
            'render_callback'     => function() {
                $icon  = get_theme_mod( 'autoelite_step1_icon', 'fas fa-search' );
                $title = get_theme_mod( 'autoelite_process_1_title', get_theme_mod( 'autoelite_step1_title', 'Pilih Mobil' ) );
                $desc  = get_theme_mod( 'autoelite_process_1_desc', get_theme_mod( 'autoelite_step1_desc', 'Jelajahi koleksi premium kami secara online atau di showroom' ) );
                return '<div class="feature-icon mx-auto mb-6"><i class="' . esc_attr( $icon ) . ' text-2xl"></i></div><h3 class="text-xl font-bold text-gray-900 mb-3 process-step-1-title">' . esc_html( $title ) . '</h3><p class="text-gray-600 leading-relaxed process-step-1-desc">' . esc_html( $desc ) . '</p>';
            },
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_process_step_2_partial', array(
            'selector'            => '.process-step-2',
            'settings'            => array( 'autoelite_process_2_title', 'autoelite_process_2_desc', 'autoelite_step2_title', 'autoelite_step2_desc' ),
            'render_callback'     => function() {
                $icon  = get_theme_mod( 'autoelite_step2_icon', 'fas fa-calendar-check' );
                $title = get_theme_mod( 'autoelite_process_2_title', get_theme_mod( 'autoelite_step2_title', 'Test Drive' ) );
                $desc  = get_theme_mod( 'autoelite_process_2_desc', get_theme_mod( 'autoelite_step2_desc', 'Rasakan pengalaman mengemudi dengan test drive eksklusif' ) );
                return '<div class="feature-icon mx-auto mb-6"><i class="' . esc_attr( $icon ) . ' text-2xl"></i></div><h3 class="text-xl font-bold text-gray-900 mb-3 process-step-2-title">' . esc_html( $title ) . '</h3><p class="text-gray-600 leading-relaxed process-step-2-desc">' . esc_html( $desc ) . '</p>';
            },
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_process_step_3_partial', array(
            'selector'            => '.process-step-3',
            'settings'            => array( 'autoelite_process_3_title', 'autoelite_process_3_desc', 'autoelite_step3_title', 'autoelite_step3_desc' ),
            'render_callback'     => function() {
                $icon  = get_theme_mod( 'autoelite_step3_icon', 'fas fa-file-contract' );
                $title = get_theme_mod( 'autoelite_process_3_title', get_theme_mod( 'autoelite_step3_title', 'Proses Transaksi' ) );
                $desc  = get_theme_mod( 'autoelite_process_3_desc', get_theme_mod( 'autoelite_step3_desc', 'Pilih skema pembayaran terbaik Anda dan selesaikan administrasi dengan cepat.' ) );
                return '<div class="feature-icon mx-auto mb-6"><i class="' . esc_attr( $icon ) . ' text-2xl"></i></div><h3 class="text-xl font-bold text-gray-900 mb-3 process-step-3-title">' . esc_html( $title ) . '</h3><p class="text-gray-600 leading-relaxed process-step-3-desc">' . esc_html( $desc ) . '</p>';
            },
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_process_step_4_partial', array(
            'selector'            => '.process-step-4',
            'settings'            => array( 'autoelite_process_4_title', 'autoelite_process_4_desc', 'autoelite_step4_title', 'autoelite_step4_desc' ),
            'render_callback'     => function() {
                $icon  = get_theme_mod( 'autoelite_step4_icon', 'fas fa-truck' );
                $title = get_theme_mod( 'autoelite_process_4_title', get_theme_mod( 'autoelite_step4_title', 'Pengiriman Aman' ) );
                $desc  = get_theme_mod( 'autoelite_process_4_desc', get_theme_mod( 'autoelite_step4_desc', 'Mobil Anda diantar dengan aman hingga ke tangan Anda' ) );
                return '<div class="feature-icon mx-auto mb-6"><i class="' . esc_attr( $icon ) . ' text-2xl"></i></div><h3 class="text-xl font-bold text-gray-900 mb-3 process-step-4-title">' . esc_html( $title ) . '</h3><p class="text-gray-600 leading-relaxed process-step-4-desc">' . esc_html( $desc ) . '</p>';
            },
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        // Section FAQ Accordion Partial
        $wp_customize->selective_refresh->add_partial( 'autoelite_faq_accordion_partial', array(
            'selector'            => '.faq-accordion-container',
            'settings'            => array(
                'autoelite_faq1_q', 'autoelite_faq1_a',
                'autoelite_faq2_q', 'autoelite_faq2_a',
                'autoelite_faq3_q', 'autoelite_faq3_a',
                'autoelite_faq4_q', 'autoelite_faq4_a',
                'autoelite_faq5_q', 'autoelite_faq5_a',
            ),
            'render_callback'     => 'autoelite_render_faq_accordion_partial',
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        // Floating WhatsApp Button (Pojok Kanan Bawah)
        $wp_customize->selective_refresh->add_partial( 'autoelite_floating_wa_partial', array(
            'selector'            => '.floating-whatsapp-btn, #floating-wa',
            'settings'            => array( 'autoelite_wa_floating_number', 'autoelite_wa_number' ),
            'render_callback'     => '__return_false',
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

                $wp_customize->selective_refresh->add_partial( 'autoelite_footer_desc', array(
            'selector'        => '.footer-about-text',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_footer_desc', 'Dealer mobil mewah terpercaya dengan pengalaman 15 tahun melayani klien eksklusif di seluruh Indonesia.' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_footer_col1_title', array(
            'selector'        => '.footer-col1-title',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_footer_col1_title', 'Tautan Cepat' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_footer_col2_title', array(
            'selector'        => '.footer-col2-title',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_footer_col2_title', 'Layanan' ) );
            },
        ) );

        $wp_customize->selective_refresh->add_partial( 'autoelite_footer_copyright', array(
            'selector'        => '.footer-copyright-text',
            'render_callback' => function() {
                return esc_html( get_theme_mod( 'autoelite_footer_copyright', 'AutoElite. All rights reserved.' ) );
            },
        ) );

        // Shortcut Hero Box
        $wp_customize->selective_refresh->add_partial( 'about_hero_partial', array(
            'selector'            => '.about-hero-box',
            'settings'            => array( 'autoelite_about_hero_badge', 'autoelite_about_hero_title', 'autoelite_about_hero_desc', 'autoelite_about_hero_image' ),
            'render_callback'     => 'autoelite_render_about_hero_partial',
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        // Shortcut Quality Box
        $wp_customize->selective_refresh->add_partial( 'about_quality_partial', array(
            'selector'            => '.about-quality-box',
            'settings'            => array( 'autoelite_about_quality_badge', 'autoelite_about_quality_title', 'autoelite_about_quality_desc', 'autoelite_about_quality_image' ),
            'render_callback'     => 'autoelite_render_about_quality_partial',
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );

        // Shortcut Kartu Pilar
        $wp_customize->selective_refresh->add_partial( 'about_pillars_partial', array(
            'selector'            => '.about-pillars-grid',
            'settings'            => array(
                'autoelite_pillar_1_image', 'autoelite_pillar_1_title', 'autoelite_pillar_1_desc',
                'autoelite_pillar_2_image', 'autoelite_pillar_2_title', 'autoelite_pillar_2_desc',
                'autoelite_pillar_3_image', 'autoelite_pillar_3_title', 'autoelite_pillar_3_desc',
            ),
            'render_callback'     => 'autoelite_render_about_pillars_partial',
            'container_inclusive' => false,
            'fallback_refresh'    => true,
        ) );
    }
}
add_action( 'customize_register', 'autoelite_customize_register' );

function autoelite_render_about_hero_partial() {
    $badge = get_theme_mod( 'autoelite_about_hero_badge', 'OFFICIAL SHOWROOM & DEALERSHIP' );
    $title = get_theme_mod( 'autoelite_about_hero_title', 'Mewujudkan Standar Kemewahan & Performa Terbaik' );
    $desc  = get_theme_mod( 'autoelite_about_hero_desc', 'AutoElite hadir sebagai pusat kurasi kendaraan premium dan mobil mewah pilihan. Kami menjembatani gairah berkendara Anda dengan unit eksklusif bergaransi serta layanan personal kelas satu.' );
    $img   = get_theme_mod( 'autoelite_about_hero_image', 'https://images.unsplash.com/photo-1617788138017-80ad40651399?auto=format&fit=crop&w=800&q=80' );
    ?>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-7 space-y-4">
            <span class="inline-flex items-center gap-2 px-3.5 py-1 text-xs font-bold uppercase tracking-wider text-gold bg-white/5 border border-white/15 rounded-full">
                <i class="fas fa-crown" aria-hidden="true"></i> <?php echo esc_html( $badge ); ?>
            </span>
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white tracking-tight leading-tight heading-font">
                <?php echo esc_html( $title ); ?>
            </h1>
            <p class="text-slate-300 text-base sm:text-lg leading-relaxed">
                <?php echo wp_kses_post( $desc ); ?>
            </p>
        </div>
        <div class="lg:col-span-5">
            <div class="relative rounded-2xl overflow-hidden shadow-2xl border border-amber-500/20 h-64 sm:h-80 lg:h-[280px]">
                <img src="<?php echo esc_url( $img ); ?>" alt="Mobil Sport Mewah AutoElite" class="w-full h-full object-cover transform hover:scale-105 transition duration-500" loading="lazy" />
            </div>
        </div>
    </div>
    <?php
}

function autoelite_render_about_quality_partial() {
    $badge = get_theme_mod( 'autoelite_about_quality_badge', 'STANDAR SHOWROOM TERTINGGI' );
    $title = get_theme_mod( 'autoelite_about_quality_title', 'Dedikasi Kualitas Tanpa Kompromi' );
    $desc  = get_theme_mod( 'autoelite_about_quality_desc', 'Setiap unit di <strong class="text-white">AutoElite</strong> bukan sekadar kendaraan, melainkan sebuah mahakarya presisi. Kami memastikan setiap mobil yang tiba di showroom melalui <strong class="text-amber-400">150+ titik inspeksi komprehensif</strong>—mencakup integritas sasis, riwayat servis resmi, sistem kelistrikan, hingga keabsahan dokumen legalitas 100%.' );
    $img   = get_theme_mod( 'autoelite_about_quality_image', 'https://images.unsplash.com/photo-1503376780353-7e6692767b70?auto=format&fit=crop&w=800&q=80' );
    ?>
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
        <div class="lg:col-span-5 order-2 lg:order-1">
            <div class="relative rounded-2xl overflow-hidden shadow-xl border border-slate-700 h-64 sm:h-72 lg:h-[260px]">
                <img src="<?php echo esc_url( $img ); ?>" alt="Inspeksi Detail Mobil AutoElite" class="w-full h-full object-cover transform hover:scale-105 transition duration-500" loading="lazy" />
                <span class="absolute bottom-3 left-3 bg-black/70 backdrop-blur-sm text-amber-400 text-xs font-bold px-3 py-1 rounded-lg border border-amber-500/30">
                    <i class="fas fa-certificate mr-1"></i> 150+ Poin Inspeksi
                </span>
            </div>
        </div>
        <div class="lg:col-span-7 order-1 lg:order-2 space-y-4">
            <span class="text-xs font-bold uppercase tracking-wider text-amber-500 block"><?php echo esc_html( $badge ); ?></span>
            <h2 class="text-2xl sm:text-3xl font-bold text-white heading-font border-b border-slate-800 pb-3">
                <?php echo esc_html( $title ); ?>
            </h2>
            <p class="text-slate-300 leading-relaxed text-sm sm:text-base">
                <?php echo wp_kses_post( $desc ); ?>
            </p>
        </div>
    </div>
    <?php
}

function autoelite_render_about_pillars_partial() {
    $p1_img   = get_theme_mod( 'autoelite_pillar_1_image', 'https://images.unsplash.com/photo-1533473359331-0135ef1b58bf?auto=format&fit=crop&w=600&q=80' );
    $p1_title = get_theme_mod( 'autoelite_pillar_1_title', '01. Kurasi Eksklusif' );
    $p1_desc  = get_theme_mod( 'autoelite_pillar_1_desc', 'Hanya unit dengan kondisi prima, bebas tabrakan besar, dan bebas banjir yang layak berada di jajaran koleksi showroom kami.' );

    $p2_img   = get_theme_mod( 'autoelite_pillar_2_image', 'https://images.unsplash.com/photo-1552519507-da3b142c6e3d?auto=format&fit=crop&w=600&q=80' );
    $p2_title = get_theme_mod( 'autoelite_pillar_2_title', '02. Transparansi Dokumen' );
    $p2_desc  = get_theme_mod( 'autoelite_pillar_2_desc', 'Jaminan keaslian faktur, BPKB, dan STNK yang valid serta siap proses balik nama secara aman dan cepat.' );

    $p3_img   = get_theme_mod( 'autoelite_pillar_3_image', 'https://images.unsplash.com/photo-1563720223185-11003d516935?auto=format&fit=crop&w=600&q=80' );
    $p3_title = get_theme_mod( 'autoelite_pillar_3_title', '03. Layanan VIP' );
    $p3_desc  = get_theme_mod( 'autoelite_pillar_3_desc', 'Konsultasi personal kebutuhan armada, fasilitas test drive fleksibel, hingga penawaran opsi kredit eksklusif.' );
    ?>
    <div class="bg-slate-900/90 rounded-2xl border border-slate-800 hover:border-amber-500/40 transition duration-300 overflow-hidden flex flex-col justify-between shadow-lg group">
        <div>
            <div class="overflow-hidden">
                <img src="<?php echo esc_url( $p1_img ); ?>" alt="<?php echo esc_attr( $p1_title ); ?>" class="w-full h-44 object-cover rounded-t-xl mb-4 group-hover:scale-105 transition duration-500" loading="lazy" />
            </div>
            <div class="px-6 pb-6">
                <div class="text-amber-400 text-xl font-bold mb-2 heading-font"><?php echo esc_html( $p1_title ); ?></div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    <?php echo esc_html( $p1_desc ); ?>
                </p>
            </div>
        </div>
    </div>

    <div class="bg-slate-900/90 rounded-2xl border border-slate-800 hover:border-amber-500/40 transition duration-300 overflow-hidden flex flex-col justify-between shadow-lg group">
        <div>
            <div class="overflow-hidden">
                <img src="<?php echo esc_url( $p2_img ); ?>" alt="<?php echo esc_attr( $p2_title ); ?>" class="w-full h-44 object-cover rounded-t-xl mb-4 group-hover:scale-105 transition duration-500" loading="lazy" />
            </div>
            <div class="px-6 pb-6">
                <div class="text-amber-400 text-xl font-bold mb-2 heading-font"><?php echo esc_html( $p2_title ); ?></div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    <?php echo esc_html( $p2_desc ); ?>
                </p>
            </div>
        </div>
    </div>

    <div class="bg-slate-900/90 rounded-2xl border border-slate-800 hover:border-amber-500/40 transition duration-300 overflow-hidden flex flex-col justify-between shadow-lg group">
        <div>
            <div class="overflow-hidden">
                <img src="<?php echo esc_url( $p3_img ); ?>" alt="<?php echo esc_attr( $p3_title ); ?>" class="w-full h-44 object-cover rounded-t-xl mb-4 group-hover:scale-105 transition duration-500" loading="lazy" />
            </div>
            <div class="px-6 pb-6">
                <div class="text-amber-400 text-xl font-bold mb-2 heading-font"><?php echo esc_html( $p3_title ); ?></div>
                <p class="text-sm text-slate-400 leading-relaxed">
                    <?php echo esc_html( $p3_desc ); ?>
                </p>
            </div>
        </div>
    </div>
    <?php
}

function autoelite_render_hero_section_partial() {
    $hero_image_default = 'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=2070&q=80';
    $hero_image = get_theme_mod( 'autoelite_hero_image', $hero_image_default );
    $hero_style = ! empty( $hero_image ) ? 'style="background: linear-gradient(rgba(0, 0, 0, 0.75), rgba(0, 0, 0, 0.75)), url(' . esc_url( $hero_image ) . ') no-repeat center center/cover;"' : '';
    ?>
    <section class="hero-bg text-white py-20 lg:py-32 flex items-center min-h-[600px]" <?php echo $hero_style; ?>>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full">
            <div class="max-w-3xl">
                <h1 class="heading-font text-4xl sm:text-5xl lg:text-6xl font-bold tracking-tight text-white mb-6 leading-tight"><?php echo esc_html( get_theme_mod( 'autoelite_hero_title', 'Wujudkan Impian Anda dengan Mobil Mewah' ) ); ?></h1>
                <p class="text-lg sm:text-xl text-gray-200 mb-8 leading-relaxed hero-desc"><?php echo esc_html( get_theme_mod( 'autoelite_hero_desc', 'AutoElite menawarkan koleksi mobil premium dengan layanan eksklusif, harga kompetitif, dan pengalaman pembelian yang tak tertandingi.' ) ); ?></p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a class="hero-btn-primary btn-primary-custom inline-flex items-center justify-center px-6 py-4 rounded-xl text-base font-semibold text-white shadow-lg hero-cta-btn1" href="<?php echo esc_url( get_theme_mod( 'autoelite_hero_btn1_url', '#mobil' ) ); ?>">
                        <i class="fas fa-car mr-2"></i><?php echo esc_html( get_theme_mod( 'autoelite_hero_btn1_text', 'Jelajahi Koleksi' ) ); ?>
                    </a>
                    <a class="hero-btn-secondary btn-secondary-custom inline-flex items-center justify-center px-6 py-4 rounded-xl text-base font-semibold hero-cta-btn2" href="<?php echo esc_url( get_theme_mod( 'autoelite_hero_btn2_url', '#kontak' ) ); ?>">
                        <i class="far fa-calendar-alt mr-2"></i><?php echo esc_html( get_theme_mod( 'autoelite_hero_btn2_text', 'Booking Test Drive' ) ); ?>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <?php
}

function autoelite_render_faq_accordion_partial() {
    $faqs = array(
        1 => array(
            'q' => get_theme_mod( 'autoelite_faq1_q', 'Bagaimana cara membeli mobil di sini?' ),
            'a' => get_theme_mod( 'autoelite_faq1_a', 'Prosesnya mudah! Pilih mobil impianmu di situs kami, isi formulir pemesanan, dan tim kami siap membantu sampai mobilmu dikirim ke rumah.' ),
        ),
        2 => array(
            'q' => get_theme_mod( 'autoelite_faq2_q', 'Apakah ada garansi untuk mobil bekas?' ),
            'a' => get_theme_mod( 'autoelite_faq2_a', 'Ya, mobil bekas kami dilengkapi garansi mesin 1 tahun dan laporan inspeksi lengkap.' ),
        ),
        3 => array(
            'q' => get_theme_mod( 'autoelite_faq3_q', 'Bagaimana cara trade-in mobil lama?' ),
            'a' => get_theme_mod( 'autoelite_faq3_a', 'Bawa mobil Anda ke showroom untuk penilaian gratis. Nilai trade-in dapat digunakan sebagai pembayaran untuk mobil baru.' ),
        ),
        4 => array(
            'q' => get_theme_mod( 'autoelite_faq4_q', 'Apakah melayani pengiriman ke luar kota / pulau?' ),
            'a' => get_theme_mod( 'autoelite_faq4_a', 'Ya, kami melayani pengiriman unit mobil ke seluruh wilayah Indonesia dengan asuransi pengiriman penuh dan towing khusus.' ),
        ),
        5 => array(
            'q' => get_theme_mod( 'autoelite_faq5_q', 'Bagaimana metode pembayaran yang tersedia?' ),
            'a' => get_theme_mod( 'autoelite_faq5_a', 'Kami menerima pembayaran tunai (cash), transfer bank resmi perusahaan, serta pembiayaan kredit melalui partner leasing terpercaya dengan bunga kompetitif.' ),
        ),
    );

    foreach ( $faqs as $idx => $faq ) :
        $is_first = ( 1 === $idx );
    ?>
        <div class="faq-item <?php echo $is_first ? 'is-open' : ''; ?> bg-white rounded-2xl shadow-sm border border-[#e7e1d7] overflow-hidden transition-colors">
            <button aria-expanded="<?php echo $is_first ? 'true' : 'false'; ?>" class="w-full min-h-[56px] px-6 py-5 text-left font-semibold text-zinc-900 flex justify-between items-center hover:bg-[#faf8f5] transition cursor-pointer" onclick="toggleFaq(this)" type="button">
                <span><?php echo esc_html( $faq['q'] ); ?></span>
                <i class="fas fa-chevron-down faq-icon text-gold transition-transform duration-300 <?php echo $is_first ? 'transform rotate-180' : ''; ?>" aria-hidden="true"></i>
            </button>
            <div class="faq-body-wrap">
                <div class="faq-body-inner">
                    <div class="faq-body px-6 pb-6 pt-3 text-zinc-600 leading-relaxed border-t border-[#f0ebe2]">
                        <?php echo esc_html( $faq['a'] ); ?>
                    </div>
                </div>
            </div>
        </div>
    <?php
    endforeach;
}

function autoelite_add_customizer_admin_bar( $wp_admin_bar ) {
    if ( ! is_user_logged_in() || ! current_user_can( 'edit_posts' ) ) {
        return;
    }

    $request_uri = isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '';

    $wp_admin_bar->add_node( array(
        'id'    => 'custom-layout',
        'title' => '<span class="ab-icon dashicons dashicons-edit"></span> ' . __( 'Custom Layout', 'autoelite' ),
        'href'  => admin_url( 'customize.php?return=' . urlencode( $request_uri ) ),
        'meta'  => array(
            'title' => __( 'Kustomisasi Layout Tema', 'autoelite' ),
            'class' => 'autoelite-custom-layout-bar-btn',
        ),
    ) );
}
add_action( 'admin_bar_menu', 'autoelite_add_customizer_admin_bar', 80 );

function autoelite_get_maps_embed_src() {
    $embed_input = get_theme_mod( 'autoelite_map_embed_code', '' );
    if ( empty( $embed_input ) ) {
        $embed_input = get_theme_mod( 'autoelite_maps_url', '' );
    }

    if ( ! empty( $embed_input ) ) {
        if ( preg_match( '/src=["\']([^"\']+)["\']/', $embed_input, $matches ) ) {
            return esc_url( $matches[1] );
        }
        return esc_url( $embed_input );
    }

    $address = get_theme_mod( 'autoelite_custom_address', '' );
    if ( empty( $address ) ) {
        $address = get_theme_mod( 'autoelite_location_address', '' );
    }
    if ( empty( $address ) ) {
        $address = get_theme_mod( 'autoelite_dealer_address', '' );
    }
    if ( empty( $address ) ) {
        $address = get_theme_mod( 'autoelite_location_box_title', 'Prestige Motorcars, Jl. Pluit Selatan Raya No.8A, Jakarta Utara' );
    }

    return 'https://maps.google.com/maps?q=' . rawurlencode( $address ) . '&t=&z=16&ie=UTF8&iwloc=B&output=embed';
}

function autoelite_customize_controls_scripts() {
    wp_enqueue_script(
        'autoelite-customizer-controls-js',
        get_template_directory_uri() . '/js/customizer-controls.js',
        array( 'jquery', 'customize-controls' ),
        '1.0.0',
        true
    );

    wp_localize_script(
        'autoelite-customizer-controls-js',
        'autoelite_customizer_obj',
        array(
            'ajaxurl' => admin_url( 'admin-ajax.php' ),
            'nonce'   => wp_create_nonce( 'autoelite_customizer_nonce' ),
        )
    );
}
add_action( 'customize_controls_enqueue_scripts', 'autoelite_customize_controls_scripts' );

function autoelite_resolve_map_link_handler() {
    check_ajax_referer( 'autoelite_customizer_nonce', 'nonce' );

    if ( ! current_user_can( 'edit_theme_options' ) ) {
        wp_send_json_error( array( 'message' => __( 'Anda tidak memiliki izin untuk aksi ini.', 'autoelite' ) ), 403 );
    }

    $raw_url = isset( $_POST['url'] ) ? esc_url_raw( wp_unslash( $_POST['url'] ) ) : '';
    if ( empty( $raw_url ) ) {
        wp_send_json_error( array( 'message' => __( 'URL kosong', 'autoelite' ) ) );
    }

    $parsed = wp_parse_url( $raw_url );
    $scheme = strtolower( $parsed['scheme'] ?? '' );
    $host   = strtolower( $parsed['host'] ?? '' );

    $allowed_hosts = array(
        'maps.app.goo.gl',
        'goo.gl',
        'maps.google.com',
        'www.google.com',
        'google.com',
        'maps.google.co.id',
        'www.google.co.id',
    );

    if ( ! in_array( $scheme, array( 'http', 'https' ), true ) || ! in_array( $host, $allowed_hosts, true ) ) {
        wp_send_json_error( array( 'message' => __( 'Hanya tautan Google Maps resmi yang diizinkan.', 'autoelite' ) ), 400 );
    }

    $response = wp_safe_remote_get( $raw_url, array(
        'redirection' => 5,
        'timeout'     => 15,
        'user-agent'  => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120.0.0.0 Safari/537.36',
    ) );

    if ( is_wp_error( $response ) ) {
        wp_send_json_error( array( 'message' => __( 'Gagal mengambil data lokasi', 'autoelite' ) ) );
    }

    $effective_url = wp_remote_retrieve_header( $response, 'location' );
    if ( empty( $effective_url ) && isset( $response['http_response'] ) && is_object( $response['http_response'] ) ) {
        $response_obj = $response['http_response']->get_response_object();
        if ( ! empty( $response_obj->url ) ) {
            $effective_url = $response_obj->url;
        }
    }
    if ( empty( $effective_url ) ) {
        $effective_url = $raw_url;
    }

    $place_name = '';

        if ( preg_match( '/\/place\/([^\/\?@]+)/', $effective_url, $matches ) ) {
        $place_name = urldecode( str_replace( '+', ' ', $matches[1] ) );
    }

        if ( empty( $place_name ) && preg_match( '/[?&]q=([^&]+)/', $effective_url, $matches ) ) {
        $place_name = urldecode( str_replace( '+', ' ', $matches[1] ) );
    }

        if ( empty( $place_name ) ) {
        $body = wp_remote_retrieve_body( $response );
        if ( ! empty( $body ) && preg_match( '/<title>([^<]+)<\/title>/i', $body, $matches ) ) {
            $title = trim( html_entity_decode( $matches[1], ENT_QUOTES, 'UTF-8' ) );
            $title = preg_replace( '/\s*[-–—|]\s*Google\s*Maps.*$/i', '', $title );
            if ( ! empty( $title ) && stripos( $title, 'Google Maps' ) === false ) {
                $place_name = $title;
            }
        }
    }

    wp_send_json_success( array(
        'resolved_url' => esc_url_raw( $effective_url ),
        'place_name'   => sanitize_text_field( $place_name ),
    ) );
}
add_action( 'wp_ajax_autoelite_resolve_map_link', 'autoelite_resolve_map_link_handler' );
