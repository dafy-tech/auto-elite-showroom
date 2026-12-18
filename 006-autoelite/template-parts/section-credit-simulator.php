<?php
/**
 * Interactive Luxury Car Credit & Installment Simulator
 * Auto-populated with published CPT `mobil` units, manual OTR/DP inputs,
 * TDP breakdown, 1-5 year comparison matrix, and direct WhatsApp Concierge submission.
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
			$val      = isset( $m[1] ) ? (float) str_replace( ',', '.', $m[1] ) : 650;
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
$initial_car   = ! empty( $sim_options ) ? $sim_options[0]['title'] : 'Unit Pilihan Showroom';
$initial_dp    = (int) round( $initial_price * 0.25 );
?>
<section class="py-20 bg-white border-t border-[#e7e1d7]" id="simulasi-kredit">
	<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
		<div class="text-center max-w-3xl mx-auto mb-12" data-reveal="up">
			<span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#faf8f5] border border-[#e7e1d7] text-gold text-xs font-bold uppercase tracking-wider mb-3">
				<i class="fas fa-calculator" aria-hidden="true"></i> Kalkulator Pembiayaan Instan
			</span>
			<h2 class="heading-font text-3xl sm:text-4xl lg:text-5xl font-bold text-zinc-900 mb-4">
				Simulasi <span class="text-gold">Kredit</span> Tenor 1–5 Tahun
			</h2>
			<p class="text-base sm:text-lg text-zinc-600">
				Pilih unit mobil, atur nominal DP &amp; tenor 1–5 tahun, lihat rincian TDP dan tabel angsuran bulanan secara langsung, lalu ajukan ke WhatsApp.
			</p>
		</div>

		<div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch" data-stagger="110">
			<!-- Left: Interactive Controls -->
			<div class="lg:col-span-7 bg-[#faf8f5] border border-[#e7e1d7] rounded-3xl p-6 sm:p-8 flex flex-col justify-between gap-6">
				<div class="space-y-6">
					<!-- Select Car Unit -->
					<div>
						<label for="sim-car-select" class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">
							Pilih Unit dari Katalog
						</label>
						<select id="sim-car-select" class="w-full min-h-[46px] px-4 py-3 bg-white border border-[#dfd8cc] rounded-xl text-zinc-900 text-sm font-medium">
							<option value="" data-price="<?php echo esc_attr( $initial_price ); ?>">-- Atur Harga Manual atau Pilih Unit --</option>
							<?php foreach ( $sim_options as $idx => $opt ) : ?>
								<option value="<?php echo esc_attr( $opt['title'] ); ?>" data-price="<?php echo esc_attr( $opt['price_rp'] ); ?>" <?php selected( 0 === $idx ); ?>>
									<?php echo esc_html( $opt['title'] . ' (' . $opt['label'] . ')' ); ?>
								</option>
							<?php endforeach; ?>
						</select>
					</div>

					<!-- Car Price Slider + Direct Rupiah Input -->
					<div>
						<div class="flex flex-wrap items-center justify-between gap-2 mb-2">
							<label for="sim-price-input" class="text-xs font-bold uppercase tracking-wider text-zinc-600">Harga Kendaraan (OTR)</label>
							<div class="flex items-center gap-1.5 bg-white border border-[#dfd8cc] rounded-xl px-3 py-1.5">
								<span class="text-xs font-bold text-zinc-500">Rp</span>
								<input id="sim-price-input" type="text" inputmode="numeric" value="<?php echo esc_attr( number_format( $initial_price, 0, ',', '.' ) ); ?>" aria-label="Ketik harga OTR kendaraan dalam Rupiah" class="w-32 sm:w-36 text-right tabular-nums text-sm sm:text-base font-extrabold text-zinc-900 bg-transparent border-0 focus:outline-none" />
							</div>
						</div>
						<span id="sim-price-display" class="sr-only">Rp <?php echo esc_html( number_format( $initial_price, 0, ',', '.' ) ); ?></span>
						<input id="sim-price-range" type="range" min="150000000" max="5000000000" step="10000000" value="<?php echo esc_attr( $initial_price ); ?>" class="ae-range-slider w-full" aria-label="Geser harga kendaraan" />
						<div class="flex justify-between text-xs text-zinc-600 tabular-nums mt-1">
							<span>Rp 150 Juta</span>
							<span>Rp 2,5 Miliar</span>
							<span>Rp 5 Miliar</span>
						</div>
					</div>

					<!-- Down Payment Slider + Direct Rupiah Input + Quick Chips -->
					<div>
						<div class="flex flex-wrap items-center justify-between gap-2 mb-2">
							<label for="sim-dp-input" class="text-xs font-bold uppercase tracking-wider text-zinc-600">
								Uang Muka (DP) <span id="sim-dp-percent-display" class="ml-1 text-gold font-extrabold tabular-nums">25%</span>
							</label>
							<div class="flex items-center gap-1.5 bg-white border border-[#dfd8cc] rounded-xl px-3 py-1.5">
								<span class="text-xs font-bold text-zinc-500">Rp</span>
								<input id="sim-dp-input" type="text" inputmode="numeric" value="<?php echo esc_attr( number_format( $initial_dp, 0, ',', '.' ) ); ?>" aria-label="Ketik nominal Uang Muka DP dalam Rupiah" class="w-32 sm:w-36 text-right tabular-nums text-sm sm:text-base font-extrabold text-zinc-900 bg-transparent border-0 focus:outline-none" />
							</div>
						</div>
						<span id="sim-dp-amount-inline" class="sr-only">Rp <?php echo esc_html( number_format( $initial_dp, 0, ',', '.' ) ); ?></span>
						<input id="sim-dp-range" type="range" min="15" max="70" step="5" value="25" class="ae-range-slider w-full" aria-label="Geser persentase DP" />
						<div class="flex flex-wrap gap-2 mt-2.5" role="group" aria-label="Pilihan cepat persentase DP">
							<button type="button" class="sim-dp-preset min-h-[44px] px-3 py-2 rounded-lg text-xs font-semibold border border-[#dfd8cc] bg-white text-zinc-700 cursor-pointer" data-dp="15">DP 15%</button>
							<button type="button" class="sim-dp-preset min-h-[44px] px-3 py-2 rounded-lg text-xs font-semibold border border-[#dfd8cc] bg-white text-zinc-700 cursor-pointer" data-dp="20">DP 20%</button>
							<button type="button" class="sim-dp-preset is-active min-h-[44px] px-3 py-2 rounded-lg text-xs font-semibold border border-[#dfd8cc] bg-white text-zinc-700 cursor-pointer" data-dp="25">DP 25%</button>
							<button type="button" class="sim-dp-preset min-h-[44px] px-3 py-2 rounded-lg text-xs font-semibold border border-[#dfd8cc] bg-white text-zinc-700 cursor-pointer" data-dp="30">DP 30%</button>
							<button type="button" class="sim-dp-preset min-h-[44px] px-3 py-2 rounded-lg text-xs font-semibold border border-[#dfd8cc] bg-white text-zinc-700 cursor-pointer" data-dp="40">DP 40%</button>
							<button type="button" class="sim-dp-preset min-h-[44px] px-3 py-2 rounded-lg text-xs font-semibold border border-[#dfd8cc] bg-white text-zinc-700 cursor-pointer" data-dp="50">DP 50%</button>
						</div>
					</div>

					<!-- Tenor Selector (1 - 5 Tahun) & Insurance Type -->
					<div class="grid grid-cols-1 sm:grid-cols-12 gap-4">
						<div class="sm:col-span-8">
							<span class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Pilihan Tenor (1–5 Tahun)</span>
							<div class="grid grid-cols-5 gap-1.5 sm:gap-2" id="sim-tenor-group" role="group" aria-label="Pilihan tenor cicilan">
								<button type="button" class="sim-tenor-btn min-h-[44px] py-2.5 px-1.5 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-white text-zinc-800 cursor-pointer" data-tenor="12" data-rate="4.2">1 Thn</button>
								<button type="button" class="sim-tenor-btn min-h-[44px] py-2.5 px-1.5 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-white text-zinc-800 cursor-pointer" data-tenor="24" data-rate="4.8">2 Thn</button>
								<button type="button" class="sim-tenor-btn min-h-[44px] py-2.5 px-1.5 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-white text-zinc-800 cursor-pointer" data-tenor="36" data-rate="5.2">3 Thn</button>
								<button type="button" class="sim-tenor-btn is-active min-h-[44px] py-2.5 px-1.5 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-white text-zinc-800 cursor-pointer" data-tenor="48" data-rate="5.6">4 Thn</button>
								<button type="button" class="sim-tenor-btn min-h-[44px] py-2.5 px-1.5 rounded-xl text-xs sm:text-sm font-bold border border-[#dfd8cc] bg-white text-zinc-800 cursor-pointer" data-tenor="60" data-rate="6.0">5 Thn</button>
							</div>
						</div>
						<div class="sm:col-span-4">
							<label for="sim-insurance-select" class="block text-xs font-bold uppercase tracking-wider text-zinc-600 mb-2">Asuransi</label>
							<select id="sim-insurance-select" class="w-full min-h-[44px] px-3 py-2.5 bg-white border border-[#dfd8cc] rounded-xl text-zinc-900 text-xs sm:text-sm font-semibold">
								<option value="kombinasi" data-rate="1.4" selected>Kombinasi (1,4%)</option>
								<option value="allrisk" data-rate="2.4">All Risk (2,4%)</option>
								<option value="tlo" data-rate="0.7">TLO (0,7%)</option>
							</select>
						</div>
					</div>
				</div>

				<p class="text-xs text-zinc-600 leading-relaxed pt-3 border-t border-[#e7e1d7]">
					<i class="fas fa-info-circle text-gold mr-1" aria-hidden="true"></i>
					Estimasi menggunakan bunga flat kompetitif partner leasing resmi (BCA Finance, Mandiri Tunas Finance, Adira, &amp; Maybank). Hubungi konsultan kami untuk hitungan presisi sesuai domisili.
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
					<div id="sim-monthly-output" class="heading-font tabular-nums text-3xl sm:text-4xl lg:text-[42px] font-bold text-gold leading-tight mb-5">
						Rp 12.431.250
					</div>

					<dl class="space-y-2.5 text-sm border-t border-white/10 pt-4">
						<div class="flex items-center justify-between gap-3">
							<dt class="text-zinc-400">Unit Dipilih</dt>
							<dd id="sim-summary-car" class="font-semibold text-white text-right truncate max-w-[210px]"><?php echo esc_html( $initial_car ); ?></dd>
						</div>
						<div class="flex items-center justify-between gap-3">
							<dt class="text-zinc-400">Uang Muka (DP Murni)</dt>
							<dd id="sim-summary-dp" class="font-semibold text-white tabular-nums">Rp 162.500.000 (25%)</dd>
						</div>
						<div class="flex items-center justify-between gap-3">
							<dt class="text-zinc-400">Pokok Pinjaman</dt>
							<dd id="sim-summary-principal" class="font-semibold text-white tabular-nums">Rp 487.500.000</dd>
						</div>
						<div class="flex items-center justify-between gap-3">
							<dt class="text-zinc-400">Jangka Waktu</dt>
							<dd id="sim-summary-tenor" class="font-semibold text-white tabular-nums">48 Bulan (4 Tahun)</dd>
						</div>
						<div class="flex items-center justify-between gap-3">
							<dt class="text-zinc-400">Est. Asuransi + Admin</dt>
							<dd id="sim-summary-fees" class="font-semibold text-zinc-200 tabular-nums">Rp 12.600.000</dd>
						</div>
						<div class="flex items-center justify-between gap-3 pt-2.5 mt-2 border-t border-white/10">
							<dt class="text-zinc-200 font-bold">Total Bayar Pertama (TDP)</dt>
							<dd id="sim-summary-tdp" class="font-extrabold text-gold tabular-nums text-base">Rp 187.531.250</dd>
						</div>
					</dl>
				</div>

				<div class="mt-7 space-y-3">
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

		<!-- Full 1-5 Year Comparison Table (Auto-synced with OTR, DP & Insurance) -->
		<div class="mt-10 bg-[#faf8f5] border border-[#e7e1d7] rounded-3xl p-5 sm:p-7" data-reveal="up">
			<div class="flex flex-wrap items-center justify-between gap-2 mb-4">
				<div>
					<h3 class="heading-font text-xl sm:text-2xl font-bold text-zinc-900">Perbandingan Angsuran Tenor 1–5 Tahun</h3>
					<p class="text-xs sm:text-sm text-zinc-600 mt-0.5">Klik salah satu baris tenor di bawah untuk langsung memilih paket cicilan tersebut.</p>
				</div>
				<span id="sim-matrix-caption" class="text-xs font-semibold px-3 py-1.5 rounded-full bg-white border border-[#dfd8cc] text-zinc-700 tabular-nums">
					DP 25% • Asuransi Kombinasi
				</span>
			</div>

			<div class="overflow-x-auto rounded-2xl border border-[#e7e1d7] bg-white">
				<table class="w-full text-left border-collapse text-xs sm:text-sm" aria-label="Tabel perbandingan simulasi kredit tenor 1 sampai 5 tahun">
					<thead>
						<tr class="bg-[#0d0f14] text-zinc-200 uppercase text-[11px] tracking-wider">
							<th class="py-3.5 px-4 font-bold">Tenor</th>
							<th class="py-3.5 px-4 font-bold">Bunga / Thn</th>
							<th class="py-3.5 px-4 font-bold">Total Bayar Pertama (TDP)</th>
							<th class="py-3.5 px-4 font-bold text-right">Angsuran / Bulan</th>
						</tr>
					</thead>
					<tbody id="sim-tenor-matrix" class="divide-y divide-[#efe9df] tabular-nums"></tbody>
				</table>
			</div>
		</div>
	</div>
</section>
