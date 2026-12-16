<?php
/**
 * Buyer Experience Suite:
 * 1. VIP WhatsApp Concierge (Large Pill + Expandable Quick-Chat Popover Card)
 * 2. Floating Car Compare Dock & Side-by-Side Comparison Modal (up to 3 cars)
 * 3. Saved Garage (Wishlist) Slide-Over Drawer
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$wa_number      = function_exists( 'autoelite_get_wa_number' ) ? autoelite_get_wa_number() : '6281391123841';
$floating_wa    = preg_replace( '/[^0-9]/', '', (string) get_theme_mod( 'autoelite_wa_floating_number', '' ) );
$target_wa      = ! empty( $floating_wa ) ? $floating_wa : $wa_number;
$brand_title    = get_theme_mod( 'autoelite_brand_title', 'AutoElite' );
$business_hours = get_theme_mod( 'autoelite_business_hours', 'Senin - Minggu: 08.00 - 20.00' );
$wa_default_msg = get_theme_mod( 'autoelite_wa_message', 'Halo ' . $brand_title . ', saya tertarik untuk konsultasi unit mobil mewah.' );
$direct_wa_url  = 'https://api.whatsapp.com/send?phone=' . esc_attr( $target_wa ) . '&text=' . rawurlencode( $wa_default_msg );
?>

<!-- 1. Floating Compare Dock (appears cleanly at bottom-center when >= 1 car selected) -->
<div id="ae-compare-dock" class="ae-compare-dock hidden" role="region" aria-label="Daftar perbandingan mobil">
	<div class="ae-compare-dock-inner">
		<div class="ae-compare-dock-slots" id="ae-compare-dock-slots"></div>
		<div class="ae-compare-dock-actions">
			<button type="button" id="ae-open-compare-modal" class="btn-primary-custom px-4 py-2.5 rounded-xl text-xs sm:text-sm font-bold inline-flex items-center gap-2 cursor-pointer">
				<i class="fas fa-scale-balanced" aria-hidden="true"></i>
				<span>Bandingkan (<span id="ae-compare-count" class="tabular-nums">0</span>/3)</span>
			</button>
			<button type="button" id="ae-clear-compare-btn" class="text-xs font-semibold text-zinc-400 hover:text-white px-2.5 py-2 rounded-lg hover:bg-white/10 transition-colors cursor-pointer" aria-label="Hapus semua perbandingan">
				Reset
			</button>
		</div>
	</div>
</div>

<!-- 2. Side-by-Side Comparison Modal -->
<div id="ae-compare-modal" role="dialog" aria-modal="true" aria-labelledby="ae-compare-modal-title" aria-hidden="true" class="fixed inset-0 z-50 items-center justify-center bg-black/80 backdrop-blur-sm p-4 hidden">
	<div class="relative w-full max-w-5xl bg-white rounded-3xl shadow-2xl border border-[#e7e1d7] max-h-[90vh] flex flex-col overflow-hidden text-zinc-900">
		<div class="flex items-center justify-between px-6 py-5 border-b border-[#efe9df] bg-[#faf8f5]">
			<div>
				<h2 id="ae-compare-modal-title" class="heading-font text-2xl sm:text-3xl font-bold text-zinc-900">Perbandingan Unit Mobil</h2>
				<p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Bandingkan spesifikasi, harga, dan efisiensi bahan bakar secara berdampingan.</p>
			</div>
			<button type="button" id="ae-close-compare-modal" aria-label="Tutup perbandingan mobil" class="w-11 h-11 rounded-full text-zinc-600 hover:text-zinc-900 hover:bg-zinc-200/70 flex items-center justify-center text-2xl transition-colors cursor-pointer">&times;</button>
		</div>
		<div class="p-6 overflow-auto flex-1" id="ae-compare-table-wrap"></div>
	</div>
</div>

<!-- 3. Saved Garage (Wishlist) Slide-Over Drawer -->
<div id="ae-wishlist-backdrop" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm hidden" aria-hidden="true"></div>
<aside id="ae-wishlist-drawer" role="dialog" aria-modal="true" aria-labelledby="ae-wishlist-title" aria-hidden="true" class="ae-wishlist-drawer hidden">
	<div class="flex items-center justify-between px-6 py-5 border-b border-[#efe9df] bg-[#faf8f5]">
		<div>
			<h2 id="ae-wishlist-title" class="heading-font text-xl font-bold text-zinc-900 flex items-center gap-2">
				<i class="fas fa-heart text-gold" aria-hidden="true"></i> Garasi Favorit Anda
			</h2>
			<p class="text-xs text-zinc-500 mt-0.5">Unit yang Anda simpan tetap tersimpan di perangkat ini.</p>
		</div>
		<button type="button" id="ae-close-wishlist" aria-label="Tutup garasi favorit" class="w-11 h-11 rounded-full text-zinc-600 hover:text-zinc-900 hover:bg-zinc-200/70 flex items-center justify-center text-xl transition-colors cursor-pointer">&times;</button>
	</div>
	<div id="ae-wishlist-list" class="flex-1 overflow-y-auto p-5 space-y-3"></div>
	<div id="ae-wishlist-footer" class="p-5 border-t border-[#efe9df] bg-[#faf8f5] space-y-2.5 hidden">
		<button type="button" id="ae-wishlist-send-wa" class="ae-wa-cta-btn w-full py-3.5 px-4 rounded-xl font-bold text-sm flex items-center justify-center gap-2 cursor-pointer">
			<i class="fab fa-whatsapp text-xl" aria-hidden="true"></i>
			<span>Tanyakan Semua Favorit via WhatsApp</span>
		</button>
		<button type="button" id="ae-wishlist-compare-all" class="btn-secondary-custom w-full py-2.5 px-4 rounded-xl font-semibold text-xs flex items-center justify-center gap-2 cursor-pointer">
			<i class="fas fa-scale-balanced" aria-hidden="true"></i>
			<span>Bandingkan Unit Favorit</span>
		</button>
	</div>
</aside>

<!-- 4. VIP WhatsApp Concierge Widget (Large, Compelling, Showroom-Grade) -->
<div id="ae-wa-concierge" class="ae-wa-concierge" data-wa-number="<?php echo esc_attr( $target_wa ); ?>">
	<!-- Expandable Quick-Chat Popover Card -->
	<div id="ae-wa-panel" class="ae-wa-panel hidden" role="dialog" aria-label="Konsultasi WhatsApp VIP <?php echo esc_attr( $brand_title ); ?>" aria-hidden="true">
		<div class="ae-wa-panel-head">
			<div class="ae-wa-agent-info">
				<div class="ae-wa-agent-avatar">
					<i class="fab fa-whatsapp" aria-hidden="true"></i>
					<span class="ae-wa-online-dot" aria-hidden="true"></span>
				</div>
				<div>
					<p class="ae-wa-agent-name">VIP Concierge <?php echo esc_html( $brand_title ); ?></p>
					<p class="ae-wa-agent-sub">Online • <?php echo esc_html( $business_hours ); ?></p>
				</div>
			</div>
			<button type="button" id="ae-wa-panel-close" class="ae-wa-close-btn w-11 h-11" aria-label="Tutup kotak chat WhatsApp">&times;</button>
		</div>

		<div class="ae-wa-panel-body">
			<div class="ae-wa-welcome-bubble">
				Halo! Butuh info harga OTR terbaik, simulasi kredit DP ringan, atau jadwal test drive ke rumah? Pilih topik cepat di bawah atau tulis pesan Anda.
			</div>

			<div class="ae-wa-topics" role="group" aria-label="Topik konsultasi cepat">
				<button type="button" class="ae-wa-topic-btn" data-msg="Halo <?php echo esc_attr( $brand_title ); ?>, boleh minta daftar harga OTR & promo terbaik bulan ini?">
					<i class="fas fa-tags" aria-hidden="true"></i>
					<span>Tanya Harga &amp; Promo Terbaik</span>
				</button>
				<button type="button" class="ae-wa-topic-btn" data-msg="Halo <?php echo esc_attr( $brand_title ); ?>, saya ingin konsultasi simulasi kredit & DP ringan.">
					<i class="fas fa-calculator" aria-hidden="true"></i>
					<span>Simulasi Kredit &amp; DP Ringan</span>
				</button>
				<button type="button" class="ae-wa-topic-btn" data-msg="Halo <?php echo esc_attr( $brand_title ); ?>, saya ingin jadwalkan VIP Test Drive di showroom atau ke lokasi saya.">
					<i class="fas fa-car" aria-hidden="true"></i>
					<span>Jadwalkan VIP Test Drive</span>
				</button>
				<button type="button" class="ae-wa-topic-btn" data-msg="Halo <?php echo esc_attr( $brand_title ); ?>, saya tertarik layanan tukar tambah (Trade-In) mobil lama saya.">
					<i class="fas fa-repeat" aria-hidden="true"></i>
					<span>Tukar Tambah (Trade-In)</span>
				</button>
			</div>

			<form id="ae-wa-quick-form" class="ae-wa-quick-form">
				<label for="ae-wa-quick-input" class="sr-only">Tulis pesan WhatsApp</label>
				<input id="ae-wa-quick-input" type="text" placeholder="Atau ketik pesan Anda di sini..." autocomplete="off" />
				<button type="submit" class="ae-wa-send-inline" aria-label="Kirim pesan ke WhatsApp">
					<i class="fas fa-paper-plane" aria-hidden="true"></i>
				</button>
			</form>

			<a href="<?php echo esc_url( $direct_wa_url ); ?>" target="_blank" rel="noopener noreferrer" class="ae-wa-direct-link">
				<i class="fab fa-whatsapp text-lg" aria-hidden="true"></i>
				<span>Lanjut ke Aplikasi WhatsApp</span>
				<i class="fas fa-arrow-up-right-from-square text-xs" aria-hidden="true"></i>
			</a>
		</div>
	</div>

	<!-- Large Prominent VIP WhatsApp Trigger Pill -->
	<button type="button" id="floating-wa" class="ae-wa-fab floating-whatsapp-btn" aria-expanded="false" aria-controls="ae-wa-panel">
		<span class="ae-wa-fab-icon-wrap" aria-hidden="true">
			<i class="fab fa-whatsapp"></i>
			<span class="ae-wa-fab-status"></span>
		</span>
		<span class="ae-wa-fab-text">
			<strong class="ae-wa-fab-title">Chat WhatsApp</strong>
			<span class="ae-wa-fab-sub">Konsultasi VIP • Online</span>
		</span>
	</button>
</div>
