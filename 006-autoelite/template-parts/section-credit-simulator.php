<?php
/**
 * Interactive Luxury Car Credit & Installment Simulator
 * Auto-populated with published CPT `mobil` units and connected directly to WhatsApp Concierge.
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$sim_cars = get_posts( array(
	'post_type'      => 'mobil',
	'post_status'    => 'publish',
	'posts_per_page' => 20,
	'orderby'        => 'date',
	'order'          => 'DESC',
) );

$sim_options = array();
foreach ( $sim_cars as $sc ) {
	$raw_price = get_post_meta( $sc->ID, '_autoelite_harga', true );
	$price_rp  = 650000000;
	if ( ! empty( $raw_price ) ) {
		if ( stripos( $raw_price, 'Miliar' ) !== false ) {
			preg_match( '/([\d,\.]+)/', $raw_price, $m );
			$val      = isset( $m[1] ) ? (float) str_replace( ',', '.', $m[1] ) : 1;
			$price_rp = (int) round( $val * 1000000000 );
		} else {
			preg_match( '/([\d,\.]+)/', $raw_price, $m );
			$val = isset( $m[1] ) ? (float) str_replace( ',', '.', $m[1] ) : 650;
			$price_rp = $val > 100000 ? (int) round( $val ) : (int) round( $val * 1000000 );
		}
	}
	$sim_options[] = array(
		'id'       => $sc->ID,
		'title'    => $sc->post_title,
		'price_rp' => max( 150000000, min( 5000000000, $price_rp ) ),
		'label'    => $raw_price ?: 'Rp 650 Juta',
	);
}
$initial_price = ! empty( $sim_options ) ? $sim_options[0]['price_rp'] : 650000000;
?>
<section class="py-20 bg-white border-t border-[#e7e1d7]" id="simulasi-kredit">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="text-center max-w-3xl mx-auto mb-12" data-reveal="up">
			<span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#faf8f5] border border-[#e7e1d7] text-gold text-xs font-bold uppercase tracking-wider mb-3">
				<i class="fas fa-calculator" aria-hidden="true"></i> Kalkulator Pembiayaan Instan
			</span>
			<h2 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold text-zinc-900 mb-4">
				Simulasi <span class="text-gold">Kredit</span> Transparan
			</h2>
			<p class="text-base sm:text-lg text-zinc-600">
				Hitung estimasi DP dan cicilan bulanan unit impian Anda secara real-time, lalu ajukan langsung ke konsultan finansial kami.
			</p>
		</div>

		<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch" data-stagger="110">
			<!-- Left: Interactive Controls -->
			<div class="lg:col-span-7 bg-[#faf8f5] border border-[#e7e1d7] rounded-3xl p-6 sm:p-8 flex flex-col justify-between gap-6">
				<div class="space-y-6">
					<!-- Select Car Unit -->
					<div>
						<label for="sim-car-select" class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">
							Pilih Unit dari Katalog (Opsional)
						</label>
						<select id="sim-car-select" class="w-full px-4 py-3.5 bg-white border border-[#dfd8cc] rounded-xl text-zinc-900 text-sm font-medium">
							<option value="" data-price="<?php echo esc_attr( $initial_price ); ?>">-- Atur Harga Manual atau Pilih Unit --</option>
							<?php foreach ( $sim_options as $idx => $opt ) : ?>
								<option value="<?php echo esc_attr( $opt['title'] ); ?>" data-price="<?php echo esc_attr( $opt['price_rp'] ); ?>" <?php selected( 0 === $idx ); ?>>
									<?php echo esc_html( $opt['title'] . ' (' . $opt['label'] . ')' ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<!-- Car Price Slider -->
					<div>
						<div class="flex items-center justify-between gap-2 mb-2">
							<label for="sim-price-range" class="text-xs font-bold uppercase tracking-wider text-zinc-600">Harga Kendaraan (OTR)</label>
							<span id="sim-price-display" class="tabular-nums text-lg font-extrabold text-zinc-900">Rp 650.000.000</span>
						</div>
						<input id="sim-price-range" type="range" min="150000000" max="3000000000" step="10000000" value="<?php echo esc_attr( $initial_price ); ?>" class="ae-range-slider w-full" aria-label="Atur harga kendaraan" />
						<div class="flex justify-between text-xs text-zinc-600 tabular-nums mt-1">
							<span>Rp 150 Juta</span>
							<span>Rp 1,5 Miliar</span>
							<span>Rp 3 Miliar</span>
						</div>
					</div>

					<!-- Down Payment Slider + Quick Chips -->
					<div>
						<div class="flex items-center justify-between gap-2 mb-2">
							<label for="sim-dp-range" class="text-xs font-bold uppercase tracking-wider text-zinc-600">Uang Muka (DP)</label>
							<span class="tabular-nums text-base font-bold text-gold">
								<span id="sim-dp-percent-display">25%</span>
								<span class="text-zinc-600 font-medium text-xs ml-1">(<span id="sim-dp-amount-inline">Rp 162.500.000</span>)</span>
							</span>
						</div>
						<input id="sim-dp-range" type="range" min="20" max="60" step="5" value="25" class="ae-range-slider w-full" aria-label="Atur persentase DP" />
						<div class="flex flex-wrap gap-2 mt-2.5" role="group" aria-label="Pilihan cepat persentase DP">
							<button type="button" class="sim-dp-preset min-h-[44px] px-3.5 py-2 rounded-lg text-xs font-semibold border border-[#dfd8cc] bg-white text-zinc-700 cursor-pointer" data-dp="20">DP 20%</button>
							<button type="button" class="sim-dp-preset is-active min-h-[44px] px-3.5 py-2 rounded-lg text-xs font-semibold border border-[#dfd8cc] bg-white text-zinc-700 cursor-pointer" data-dp="25">DP 25%</button>
							<button type="button" class="sim-dp-preset min-h-[44px] px-3.5 py-2 rounded-lg text-xs font-semibold border border-[#dfd8cc] bg-white text-zinc-700 cursor-pointer" data-dp="30">DP 30%</button>
							<button type="button" class="sim-dp-preset min-h-[44px] px-3.5 py-2 rounded-lg text-xs font-semibold border border-[#dfd8cc] bg-white text-zinc-700 cursor-pointer" data-dp="40">DP 40%</button>
							<button type="button" class="sim-dp-preset min-h-[44px] px-3.5 py-2 rounded-lg text-xs font-semibold border border-[#dfd8cc] bg-white text-zinc-700 cursor-pointer" data-dp="50">DP 50%</button>
						</div>
					</div>

					<!-- Tenor Selector -->
					<div>
						<span class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Pilihan Tenor Cicilan</span>
						<div class="grid grid-cols-5 gap-2" id="sim-tenor-group" role="group" aria-label="Pilihan tenor cicilan">
							<button type="button" class="sim-tenor-btn min-h-[44px] py-2.5 px-2 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-white text-zinc-800 cursor-pointer" data-tenor="12" data-rate="4.2">1 Thn</button>
							<button type="button" class="sim-tenor-btn min-h-[44px] py-2.5 px-2 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-white text-zinc-800 cursor-pointer" data-tenor="24" data-rate="4.8">2 Thn</button>
							<button type="button" class="sim-tenor-btn min-h-[44px] py-2.5 px-2 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-white text-zinc-800 cursor-pointer" data-tenor="36" data-rate="5.2">3 Thn</button>
							<button type="button" class="sim-tenor-btn is-active min-h-[44px] py-2.5 px-2 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-white text-zinc-800 cursor-pointer" data-tenor="48" data-rate="5.6">4 Thn</button>
							<button type="button" class="sim-tenor-btn min-h-[44px] py-2.5 px-2 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-white text-zinc-800 cursor-pointer" data-tenor="60" data-rate="6.0">5 Thn</button>
						</div>
					</div>
				</div>

				<p class="text-xs text-zinc-600 leading-relaxed pt-3 border-t border-[#e7e1d7]">
					<i class="fas fa-info-circle text-gold mr-1" aria-hidden="true"></i>
					Perhitungan bersifat estimasi dengan bunga kompetitif partner leasing resmi (BCA Finance, Mandiri Tunas Finance, Adira, &amp; Maybank). Hubungi konsultan kami untuk hitungan presisi sesuai domisili.
				</p>
			</div>

			<!-- Right: Obsidian Live Result Summary -->
			<div class="lg:col-span-5 ae-dark-section bg-[#0d0f14] text-white rounded-3xl p-6 sm:p-8 border border-white/10 shadow-xl flex flex-col justify-between">
				<div>
					<div class="flex items-center justify-between gap-2 pb-4 mb-5 border-b border-white/10">
						<span class="text-xs font-bold uppercase tracking-wider text-zinc-400">Ringkasan Pembiayaan</span>
						<span id="sim-rate-badge" class="text-xs font-semibold px-2.5 py-1 rounded-full bg-white/5 border border-white/10 text-gold tabular-nums">Bunga ~5,6% / thn</span>
					</div>

					<p class="text-xs uppercase tracking-wider text-zinc-400 font-semibold mb-1">Estimasi Angsuran per Bulan</p>
					<div id="sim-monthly-output" class="heading-font tabular-nums text-3xl sm:text-4xl lg:text-[42px] font-bold text-gold leading-tight mb-6">
						Rp 12.431.250
					</div>

					<dl class="space-y-3 text-sm border-t border-white/10 pt-5">
						<div class="flex items-center justify-between gap-3">
							<dt class="text-zinc-400">Unit Dipilih</dt>
							<dd id="sim-summary-car" class="font-semibold text-white text-right truncate max-w-[210px]">Toyota Fortuner 2023</dd>
						</div>
						<div class="flex items-center justify-between gap-3">
							<dt class="text-zinc-400">Total Uang Muka (DP)</dt>
							<dd id="sim-summary-dp" class="font-semibold text-white tabular-nums">Rp 162.500.000</dd>
						</div>
						<div class="flex items-center justify-between gap-3">
							<dt class="text-zinc-400">Pokok Pinjaman</dt>
							<dd id="sim-summary-principal" class="font-semibold text-white tabular-nums">Rp 487.500.000</dd>
						</div>
						<div class="flex items-center justify-between gap-3">
							<dt class="text-zinc-400">Jangka Waktu</dt>
							<dd id="sim-summary-tenor" class="font-semibold text-white tabular-nums">48 Bulan (4 Tahun)</dd>
						</div>
					</dl>
				</div>

				<div class="mt-8 space-y-3">
					<button type="button" id="sim-send-wa-btn" class="ae-wa-cta-btn w-full py-4 px-5 rounded-2xl font-bold text-base flex items-center justify-center gap-2.5 cursor-pointer shadow-lg">
						<i class="fab fa-whatsapp text-2xl" aria-hidden="true"></i>
						<span>Ajukan Simulasi Ini via WhatsApp</span>
					</button>
					<button type="button" onclick="openTestDriveModal(document.getElementById('sim-summary-car') ? document.getElementById('sim-summary-car').textContent : '')" class="btn-secondary-custom w-full py-3.5 px-5 rounded-2xl font-semibold text-sm flex items-center justify-center gap-2 cursor-pointer">
						<i class="fas fa-calendar-check" aria-hidden="true"></i>
						<span>Sekalian Jadwalkan Test Drive</span>
					</button>
				</div>
			</div>
		</div>
	</div>
</section>
