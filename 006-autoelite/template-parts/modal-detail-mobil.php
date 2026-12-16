<?php
/**
 * Template part for displaying the car detail modal & test drive booking modal
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- Modal Detail Spesifikasi Mobil -->
<div role="dialog" aria-modal="true" aria-labelledby="car-title" aria-hidden="true" class="fixed inset-0 z-50 items-center justify-center bg-black/80 backdrop-blur-sm p-4 hidden" id="carDetailModal">
    <div class="relative w-full max-w-2xl bg-white rounded-3xl shadow-2xl p-6 sm:p-8 max-h-[90vh] overflow-y-auto text-zinc-900 border border-[#e7e1d7]">
        <div class="flex items-center justify-between pb-4 border-b border-[#efe9df]">
            <div>
                <h2 class="heading-font text-2xl sm:text-3xl font-bold text-zinc-900" id="car-title"></h2>
                <p id="car-modal-price" class="text-base font-bold text-gold tabular-nums mt-0.5"></p>
            </div>
            <button aria-label="Tutup detail mobil" class="text-zinc-600 hover:text-zinc-900 text-2xl w-11 h-11 rounded-full flex items-center justify-center hover:bg-zinc-100 transition cursor-pointer" onclick="closeCarDetailModal()" type="button">&times;</button>
        </div>
        <div class="pt-5">
            <div class="gallery-container relative w-full h-64 sm:h-80 rounded-2xl overflow-hidden mb-4 bg-zinc-100">
                <img alt="Gambar utama mobil" class="gallery-image active w-full h-full object-cover" id="main-image" width="800" height="500" decoding="async" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"/>
                <button aria-label="Foto sebelumnya" class="gallery-nav gallery-prev absolute left-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full flex items-center justify-center transition cursor-pointer" onclick="changeImage(-1)" type="button"><i class="fas fa-chevron-left" aria-hidden="true"></i></button>
                <button aria-label="Foto berikutnya" class="gallery-nav gallery-next absolute right-3 top-1/2 -translate-y-1/2 w-11 h-11 rounded-full flex items-center justify-center transition cursor-pointer" onclick="changeImage(1)" type="button"><i class="fas fa-chevron-right" aria-hidden="true"></i></button>
            </div>
            <div class="flex gap-3 justify-center mb-5 overflow-x-auto py-1" id="thumbnails"></div>

            <div class="mt-4">
                <div class="flex items-center justify-between gap-2 mb-2">
                    <h3 class="font-bold text-xl heading-font text-gold">Spesifikasi Detail</h3>
                    <a id="car-detail-permalink" href="#" class="hidden text-xs font-semibold text-gold hover:underline inline-flex items-center gap-1">
                        Halaman Lengkap <i class="fas fa-arrow-right text-[10px]" aria-hidden="true"></i>
                    </a>
                </div>
                <p class="text-zinc-600 text-sm leading-relaxed mb-4" id="car-description">Detail spesifikasi mobil, fitur keamanan, dan kenyamanan premium akan ditampilkan di sini. Setiap unit telah melalui inspeksi ketat untuk menjamin kualitas terbaik.</p>
                <ul class="space-y-1.5 text-sm text-zinc-700 bg-[#faf8f5] p-4 rounded-xl border border-[#e7e1d7]" id="car-spec-list">
                    <li><strong class="font-semibold text-zinc-900">Tahun:</strong> <span id="modal-spec-year" class="tabular-nums">2023</span></li>
                    <li><strong class="font-semibold text-zinc-900">Transmisi:</strong> <span id="modal-spec-trans">Automatic / Manual</span></li>
                    <li><strong class="font-semibold text-zinc-900">Bahan Bakar:</strong> <span id="modal-spec-fuel">Bensin / Diesel</span></li>
                    <li><strong class="font-semibold text-zinc-900">Jarak Tempuh:</strong> <span id="modal-spec-mileage" class="tabular-nums">Rendah (Tergantung Unit)</span></li>
                    <li><strong class="font-semibold text-zinc-900">Konsumsi / Info:</strong> <span id="modal-spec-eff" class="tabular-nums">Tersedia garansi unit</span></li>
                </ul>
            </div>
        </div>
        <div class="mt-6 pt-4 border-t border-[#efe9df] flex flex-col sm:flex-row gap-3">
            <button class="btn-primary-custom flex-1 py-3.5 rounded-xl font-semibold text-center shadow-sm flex items-center justify-center gap-2 cursor-pointer" onclick="openTestDriveModal()" type="button">
                <i class="fas fa-calendar-check" aria-hidden="true"></i>Booking Test Drive
            </button>
            <button id="car-detail-wa-btn" class="btn-secondary-custom flex-1 py-3.5 rounded-xl font-semibold text-center flex items-center justify-center gap-2 cursor-pointer" onclick="consultCarViaWhatsApp()" type="button">
                <i class="fab fa-whatsapp text-lg" aria-hidden="true"></i>Konsultasi WhatsApp
            </button>
        </div>
    </div>
</div>

<!-- Modal Booking Test Drive -->
<div role="dialog" aria-modal="true" aria-labelledby="testDriveModalLabel" aria-hidden="true" class="fixed inset-0 z-50 items-center justify-center bg-black/80 backdrop-blur-sm p-4 hidden" id="testDriveModal">
    <div class="relative w-full max-w-md bg-white rounded-3xl shadow-2xl p-6 sm:p-8 text-zinc-900 border border-[#e7e1d7]">
        <div class="flex items-center justify-between pb-4 border-b border-[#efe9df]">
            <h2 class="heading-font text-2xl font-bold text-zinc-900" id="testDriveModalLabel">Booking Test Drive</h2>
            <button aria-label="Tutup form test drive" class="text-zinc-600 hover:text-zinc-900 text-2xl w-11 h-11 rounded-full flex items-center justify-center hover:bg-zinc-100 transition cursor-pointer" onclick="closeTestDriveModal()" type="button">&times;</button>
        </div>
        <div class="pt-5">
            <form id="testDriveForm" class="space-y-4">
                <div>
                    <label for="test-drive-name" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Nama Lengkap</label>
                    <input id="test-drive-name" name="nama" autocomplete="name" class="w-full px-4 py-3 rounded-xl bg-[#faf8f5] border border-[#e2dcd0] text-zinc-900 text-sm" placeholder="Nama Anda" type="text" required/>
                </div>
                <div>
                    <label for="test-drive-phone" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Nomor WhatsApp / Telepon</label>
                    <input id="test-drive-phone" name="telepon" autocomplete="tel" class="w-full px-4 py-3 rounded-xl bg-[#faf8f5] border border-[#e2dcd0] text-zinc-900 text-sm" placeholder="08xxxxxxxxxx" type="tel" required/>
                </div>
                <div>
                    <label for="test-drive-car" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Unit Mobil</label>
                    <input id="test-drive-car" name="mobil" class="w-full px-4 py-3 rounded-xl bg-[#faf8f5] border border-[#e2dcd0] text-zinc-900 text-sm" placeholder="Pilihan Mobil (misal: BMW X5 2023)" type="text"/>
                </div>
                <div>
                    <label for="test-drive-date" class="block text-xs font-semibold uppercase tracking-wider text-zinc-600 mb-1">Pilih Tanggal</label>
                    <input id="test-drive-date" name="tanggal" class="w-full px-4 py-3 rounded-xl bg-[#faf8f5] border border-[#e2dcd0] text-zinc-900 text-sm" type="date" required/>
                </div>
                <button class="btn-primary-custom w-full py-3.5 rounded-xl font-semibold shadow-sm mt-2 flex items-center justify-center gap-2 cursor-pointer" type="submit">
                    <i class="fab fa-whatsapp text-lg" aria-hidden="true"></i> Kirim Pemesanan
                </button>
            </form>
        </div>
        <div class="mt-4 text-center">
            <button class="text-sm text-zinc-500 hover:text-zinc-900 cursor-pointer" onclick="closeTestDriveModal()" type="button">Batal</button>
        </div>
    </div>
</div>
