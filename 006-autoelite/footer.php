<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$home_url    = trailingslashit( home_url( '/' ) );
$home_prefix = is_front_page() ? '' : $home_url;
$brand_text  = trim( (string) get_theme_mod( 'autoelite_brand_title', 'AutoElite' ) );
if ( empty( $brand_text ) ) {
    $brand_text = 'AutoElite';
}
$privacy_url = function_exists( 'get_privacy_policy_url' ) && get_privacy_policy_url() ? get_privacy_policy_url() : ( $home_prefix . '#kontak' );
?>
    <footer class="ae-dark-section bg-[#0d0f14] text-zinc-100 pt-8 pb-32 md:pt-12 md:pb-10 border-t border-white/10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-x-5 gap-y-5 lg:gap-10 mb-5 md:mb-8">
                <div class="col-span-2 lg:col-span-1">
                    <div class="flex items-center justify-between gap-2 mb-2 lg:block">
                        <p class="heading-font text-xl sm:text-2xl font-bold lg:mb-2.5 text-white">
                            <?php if ( strcasecmp( $brand_text, 'AutoElite' ) === 0 ) : ?>
                                Auto<span class="text-gold">Elite</span>
                            <?php else : ?>
                                <span class="text-gold"><?php echo esc_html( $brand_text ); ?></span>
                            <?php endif; ?>
                        </p>
                        <div class="flex items-center gap-0.5 text-base lg:hidden">
                            <?php
                            $ig_url = get_theme_mod( 'autoelite_social_instagram', 'https://instagram.com/autoelite_id' );
                            $fb_url = get_theme_mod( 'autoelite_social_facebook', 'https://facebook.com/autoelite' );
                            $tk_url = get_theme_mod( 'autoelite_social_tiktok', 'https://tiktok.com/@autoelite_id' );
                            $tw_url = get_theme_mod( 'autoelite_social_twitter', '' );
                            $yt_url = get_theme_mod( 'autoelite_social_youtube', 'https://youtube.com/autoelite' );
                            ?>
                            <?php if ( ! empty( $ig_url ) ) : ?>
                                <a class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-zinc-300 hover:text-gold hover:bg-white/5 transition" href="<?php echo esc_url( $ig_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                            <?php endif; ?>
                            <?php if ( ! empty( $fb_url ) ) : ?>
                                <a class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-zinc-300 hover:text-gold hover:bg-white/5 transition" href="<?php echo esc_url( $fb_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                            <?php endif; ?>
                            <?php if ( ! empty( $tk_url ) ) : ?>
                                <a class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-zinc-300 hover:text-gold hover:bg-white/5 transition" href="<?php echo esc_url( $tk_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok" aria-hidden="true"></i></a>
                            <?php endif; ?>
                            <?php if ( ! empty( $tw_url ) ) : ?>
                                <a class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-zinc-300 hover:text-gold hover:bg-white/5 transition" href="<?php echo esc_url( $tw_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                            <?php endif; ?>
                            <?php if ( ! empty( $yt_url ) ) : ?>
                                <a class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-zinc-300 hover:text-gold hover:bg-white/5 transition" href="<?php echo esc_url( $yt_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a>
                            <?php endif; ?>
                        </div>
                    </div>
                    <p class="text-zinc-300 text-xs sm:text-sm leading-relaxed lg:mb-4 footer-about-text"><?php echo esc_html( get_theme_mod( 'autoelite_footer_desc', 'Dealer mobil mewah terpercaya dengan pengalaman 15 tahun melayani klien eksklusif di seluruh Indonesia.' ) ); ?></p>
                    <div class="hidden lg:flex items-center gap-1.5 text-lg">
                        <?php if ( ! empty( $ig_url ) ) : ?>
                            <a class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-zinc-300 hover:text-gold hover:bg-white/5 transition" href="<?php echo esc_url( $ig_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fab fa-instagram" aria-hidden="true"></i></a>
                        <?php endif; ?>
                        <?php if ( ! empty( $fb_url ) ) : ?>
                            <a class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-zinc-300 hover:text-gold hover:bg-white/5 transition" href="<?php echo esc_url( $fb_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fab fa-facebook-f" aria-hidden="true"></i></a>
                        <?php endif; ?>
                        <?php if ( ! empty( $tk_url ) ) : ?>
                            <a class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-zinc-300 hover:text-gold hover:bg-white/5 transition" href="<?php echo esc_url( $tk_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="TikTok"><i class="fab fa-tiktok" aria-hidden="true"></i></a>
                        <?php endif; ?>
                        <?php if ( ! empty( $tw_url ) ) : ?>
                            <a class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-zinc-300 hover:text-gold hover:bg-white/5 transition" href="<?php echo esc_url( $tw_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="Twitter"><i class="fab fa-twitter" aria-hidden="true"></i></a>
                        <?php endif; ?>
                        <?php if ( ! empty( $yt_url ) ) : ?>
                            <a class="w-11 h-11 inline-flex items-center justify-center rounded-xl text-zinc-300 hover:text-gold hover:bg-white/5 transition" href="<?php echo esc_url( $yt_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fab fa-youtube" aria-hidden="true"></i></a>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="footer-col1-wrap col-span-1">
                    <h2 class="text-xs sm:text-sm font-bold uppercase tracking-wider mb-2 text-gold footer-col1-title"><?php echo esc_html( get_theme_mod( 'autoelite_footer_col1_title', 'Tautan Cepat' ) ); ?></h2>
                    <ul class="space-y-1 text-xs sm:text-sm text-zinc-300">
                        <li><a class="inline-block py-0.5 hover:text-gold transition" href="<?php echo esc_url( $home_url ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_nav_home_label', 'Beranda' ) ); ?></a></li>
                        <li><a class="inline-block py-0.5 hover:text-gold transition" href="<?php echo esc_url( $home_prefix . '#mobil' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_nav_cars_label', 'Katalog Mobil' ) ); ?></a></li>
                        <li><a class="inline-block py-0.5 hover:text-gold transition" href="<?php echo esc_url( $home_prefix . '#simulasi-kredit' ); ?>">Simulasi Kredit</a></li>
                        <li><a class="inline-block py-0.5 hover:text-gold transition" href="<?php echo esc_url( $home_prefix . '#tentang' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_nav_about_label', 'Tentang Kami' ) ); ?></a></li>
                        <li><a class="inline-block py-0.5 hover:text-gold transition" href="<?php echo esc_url( $home_prefix . '#lokasi' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_nav_location_label', 'Lokasi' ) ); ?></a></li>
                    </ul>
                </div>

                <div class="footer-col2-wrap col-span-1">
                    <h2 class="text-xs sm:text-sm font-bold uppercase tracking-wider mb-2 text-gold footer-col2-title"><?php echo esc_html( get_theme_mod( 'autoelite_footer_col2_title', 'Layanan' ) ); ?></h2>
                    <ul class="space-y-1 text-xs sm:text-sm text-zinc-300">
                        <li><a class="inline-block py-0.5 hover:text-gold transition" href="<?php echo esc_url( $home_prefix . '#proses' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_footer_serv1_label', 'Jual Mobil' ) ); ?></a></li>
                        <li><a class="inline-block py-0.5 hover:text-gold transition" href="<?php echo esc_url( $home_prefix . '#proses' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_footer_serv2_label', 'Beli Mobil' ) ); ?></a></li>
                        <li><a class="inline-block py-0.5 hover:text-gold transition" href="<?php echo esc_url( $home_prefix . '#proses' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_footer_serv3_label', 'Trade-In' ) ); ?></a></li>
                        <li><a class="inline-block py-0.5 hover:text-gold transition" href="<?php echo esc_url( $home_prefix . '#simulasi-kredit' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_footer_serv4_label', 'Pembiayaan Mobil' ) ); ?></a></li>
                        <li><a class="inline-block py-0.5 hover:text-gold transition" href="<?php echo esc_url( $home_prefix . '#proses' ); ?>"><?php echo esc_html( get_theme_mod( 'autoelite_footer_serv5_label', 'Service & Perawatan' ) ); ?></a></li>
                    </ul>
                </div>

                <div id="kontak" class="col-span-2 lg:col-span-1 bg-white/[0.03] border border-white/10 rounded-2xl p-3.5 lg:bg-transparent lg:border-0 lg:p-0">
                    <h2 class="text-xs sm:text-sm font-bold uppercase tracking-wider mb-2 text-gold">Kontak Kami</h2>
                    <ul class="space-y-1.5 text-xs sm:text-sm text-zinc-300">
                        <li class="flex items-start gap-2.5">
                            <i class="fas fa-map-marker-alt text-gold mt-0.5" aria-hidden="true"></i>
                            <span class="footer-contact-address leading-snug"><?php echo esc_html( get_theme_mod( 'autoelite_dealer_address', 'Jl. Otomotif No. 123, Jakarta, Indonesia' ) ); ?></span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-phone text-gold" aria-hidden="true"></i>
                            <span class="footer-contact-phone"><?php echo esc_html( get_theme_mod( 'autoelite_phone_number', '(021) 1234-5678' ) ); ?></span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-envelope text-gold" aria-hidden="true"></i>
                            <span class="footer-contact-email"><?php echo esc_html( get_theme_mod( 'autoelite_email_address', 'info@autoelite.com' ) ); ?></span>
                        </li>
                        <li class="flex items-center gap-2.5">
                            <i class="fas fa-clock text-gold" aria-hidden="true"></i>
                            <span class="footer-contact-hours"><?php echo esc_html( get_theme_mod( 'autoelite_business_hours', 'Senin - Minggu: 08.00 - 20.00' ) ); ?></span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="pt-4 md:pt-6 border-t border-white/10 text-center text-xs text-zinc-300 leading-relaxed">
                <p>&copy; <?php echo esc_html( date( 'Y' ) ); ?> <span class="footer-copyright-text"><?php echo esc_html( get_theme_mod( 'autoelite_footer_copyright', 'AutoElite. All rights reserved.' ) ); ?></span> &middot; <a class="hover:text-gold transition" href="<?php echo esc_url( $privacy_url ); ?>">Privasi</a> &middot; <a class="hover:text-gold transition" href="<?php echo esc_url( $home_prefix . '#faq' ); ?>">FAQ</a></p>
            </div>
        </div>
    </footer>

    <?php get_template_part( 'template-parts/modal-detail-mobil' ); ?>
    <?php get_template_part( 'template-parts/widget-concierge-and-compare' ); ?>

    <?php
    $default_primary_hex = get_theme_mod( 'autoelite_primary_color', '#c8962e' );
    $default_hover_hex   = get_theme_mod( 'autoelite_primary_hover', '#a8791d' );
    ?>
    <div id="live-theme-switcher" class="fixed bottom-4 left-4 md:bottom-6 md:left-6 z-40" data-default-primary="<?php echo esc_attr( $default_primary_hex ); ?>" data-default-hover="<?php echo esc_attr( $default_hover_hex ); ?>">
        <button id="toggle-color-switcher" type="button" aria-label="Buka Pengatur Warna Tema" aria-expanded="false" aria-controls="color-switcher-panel" title="Ubah Warna Website" class="w-11 h-11 md:w-12 md:h-12 rounded-full bg-[#151923] text-gold border border-white/15 shadow-xl flex items-center justify-center hover:scale-105 transition duration-200 cursor-pointer">
            <i class="fas fa-palette text-lg md:text-xl" aria-hidden="true"></i>
        </button>

        <div id="color-switcher-panel" class="hidden absolute bottom-14 md:bottom-16 left-0 w-[calc(100vw-2rem)] max-w-[85vw] sm:w-64 bg-[#12151e]/95 backdrop-blur-md border border-white/15 text-white rounded-2xl p-4 shadow-2xl">
            <div class="flex items-center justify-between pb-2.5 mb-3 border-b border-white/10">
                <span class="text-xs font-bold uppercase tracking-wider text-zinc-200">Ubah Warna Tema</span>
                <button id="close-color-panel" type="button" aria-label="Tutup panel warna" class="text-zinc-300 hover:text-white text-xs w-9 h-9 flex items-center justify-center rounded-lg hover:bg-white/10 cursor-pointer"><i class="fas fa-times" aria-hidden="true"></i></button>
            </div>

            <label for="floating-color-input" class="block text-xs text-zinc-300 mb-1.5 font-medium">Pilih Warna Bebas:</label>
            <div class="flex items-center gap-3 mb-4 bg-[#0d0f14] p-2 rounded-xl border border-white/10">
                <input type="color" id="floating-color-input" value="<?php echo esc_attr( $default_primary_hex ); ?>" class="w-9 h-9 rounded-lg cursor-pointer border-0 bg-transparent p-0">
                <span id="floating-color-hex" class="text-xs font-mono font-bold text-gold"><?php echo esc_html( strtolower( $default_primary_hex ) ); ?></span>
            </div>

            <span class="block text-xs text-zinc-300 mb-2 font-medium">Preset Warna Showroom:</span>
            <div class="grid grid-cols-5 gap-2 mb-3">
                <button type="button" aria-label="Champagne Gold" class="w-9 h-9 rounded-full bg-[#c8962e] color-preset-btn border-2 border-white/50 shadow hover:scale-110 transition cursor-pointer" data-color="#c8962e" title="Champagne Gold (Default)"></button>
                <button type="button" aria-label="Midnight Sapphire" class="w-9 h-9 rounded-full bg-[#1d4ed8] color-preset-btn border-2 border-transparent shadow hover:scale-110 transition cursor-pointer" data-color="#1d4ed8" title="Midnight Sapphire"></button>
                <button type="button" aria-label="British Racing Green" class="w-9 h-9 rounded-full bg-[#047857] color-preset-btn border-2 border-transparent shadow hover:scale-110 transition cursor-pointer" data-color="#047857" title="British Racing Green"></button>
                <button type="button" aria-label="Rosso Corsa" class="w-9 h-9 rounded-full bg-[#be123c] color-preset-btn border-2 border-transparent shadow hover:scale-110 transition cursor-pointer" data-color="#be123c" title="Rosso Corsa"></button>
                <button type="button" aria-label="Royal Plum" class="w-9 h-9 rounded-full bg-[#6d28d9] color-preset-btn border-2 border-transparent shadow hover:scale-110 transition cursor-pointer" data-color="#6d28d9" title="Royal Plum"></button>
            </div>

            <button type="button" id="reset-default-color-btn" class="w-full min-h-[40px] py-2 text-center text-xs font-semibold bg-white/10 hover:bg-white/15 rounded-lg text-zinc-200 transition cursor-pointer">
                <i class="fas fa-undo mr-1" aria-hidden="true"></i> Reset ke Champagne Gold
            </button>
            <a id="ae-open-ai-studio-link" href="<?php echo esc_url( admin_url( 'admin.php?page=autoelite-ai-studio' ) ); ?>" class="mt-2 w-full min-h-[40px] py-2 px-3 rounded-lg bg-gold text-[#0f1117] font-bold text-xs flex items-center justify-center gap-1.5 hover:opacity-95 transition">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l1.9 5.1L19 10l-5.1 1.9L12 17l-1.9-5.1L5 10l5.1-1.9L12 3z"></path></svg>
                <span>Buka AI Studio (Gemini)</span>
            </a>
        </div>
    </div>

    <button id="ae-back-to-top" type="button" class="ae-back-to-top" aria-label="Kembali ke atas halaman" title="Kembali ke Atas" aria-hidden="true" tabindex="-1">
        <span class="ae-btt-icon" aria-hidden="true">
            <svg class="ae-btt-arrow" viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                <path d="M12 19V5"></path>
                <path d="M5.5 11.5L12 5l6.5 6.5"></path>
            </svg>
        </span>
        <span class="ae-btt-label">Ke Atas</span>
        <span class="ae-btt-track" aria-hidden="true"><span id="ae-btt-bar" class="ae-btt-bar"></span></span>
    </button>

    <?php wp_footer(); ?>
</body>
</html>
