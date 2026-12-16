<?php
/**
 * Template part for displaying the Testimonial / Review submission modal (AJAX DB version)
 *
 * @package AutoElite
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<!-- Modal Beri Ulasan / Testimoni -->
<div role="dialog" aria-modal="true" aria-labelledby="reviewModalTitle" aria-hidden="true" class="fixed inset-0 z-50 items-center justify-center bg-black/80 backdrop-blur-sm p-4 hidden" id="reviewModal">
    <div class="relative w-full max-w-lg bg-[#151923] border border-white/15 rounded-3xl shadow-2xl p-6 sm:p-8 text-white max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between pb-4 border-b border-white/10">
            <div class="flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-gold">
                    <i class="fas fa-star text-sm" aria-hidden="true"></i>
                </span>
                <div>
                    <h3 id="reviewModalTitle" class="heading-font text-xl sm:text-2xl font-bold text-white">Beri Ulasan / Testimoni</h3>
                    <p class="text-xs text-zinc-400">Bagikan pengalaman Anda bersama AutoElite</p>
                </div>
            </div>
            <button aria-label="Tutup form ulasan" class="text-zinc-400 hover:text-white text-2xl w-9 h-9 rounded-full flex items-center justify-center hover:bg-white/10 transition cursor-pointer" onclick="closeReviewModal()" type="button">&times;</button>
        </div>

        <div id="review-alert-box" role="alert" aria-live="polite" class="hidden mt-4 p-3.5 rounded-xl text-sm font-medium"></div>

        <form id="reviewForm" class="mt-5 space-y-4">
            <div>
                <label for="review-name" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">
                    Nama Lengkap <span class="text-gold">*</span>
                </label>
                <input id="review-name" name="nama" maxlength="100" autocomplete="name" class="w-full px-4 py-3 bg-[#0d0f14] border border-white/15 rounded-xl text-white placeholder-zinc-500 text-sm transition" placeholder="Masukkan nama lengkap Anda" type="text" required/>
            </div>

            <div>
                <label for="review-role" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">
                    Pekerjaan / Kota <span class="text-zinc-500 lowercase font-normal">(opsional)</span>
                </label>
                <input id="review-role" name="role_city" maxlength="120" class="w-full px-4 py-3 bg-[#0d0f14] border border-white/15 rounded-xl text-white placeholder-zinc-500 text-sm transition" placeholder="Contoh: Pengusaha, Jakarta Selatan" type="text"/>
            </div>

            <div>
                <span class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">
                    Pilihan Rating Bintang <span class="text-gold">*</span>
                </span>
                <div class="flex items-center gap-2 p-3 bg-[#0d0f14] rounded-xl border border-white/10" id="star-rating-container">
                    <input type="hidden" id="review-rating" name="rating" value="5"/>
                    <div class="flex items-center gap-1 text-2xl text-gold" id="star-rating-stars">
                        <button type="button" aria-label="Beri 1 Bintang" class="star-btn cursor-pointer transition transform hover:scale-110 text-gold" data-rating="1" title="1 Bintang"><i class="fas fa-star" aria-hidden="true"></i></button>
                        <button type="button" aria-label="Beri 2 Bintang" class="star-btn cursor-pointer transition transform hover:scale-110 text-gold" data-rating="2" title="2 Bintang"><i class="fas fa-star" aria-hidden="true"></i></button>
                        <button type="button" aria-label="Beri 3 Bintang" class="star-btn cursor-pointer transition transform hover:scale-110 text-gold" data-rating="3" title="3 Bintang"><i class="fas fa-star" aria-hidden="true"></i></button>
                        <button type="button" aria-label="Beri 4 Bintang" class="star-btn cursor-pointer transition transform hover:scale-110 text-gold" data-rating="4" title="4 Bintang"><i class="fas fa-star" aria-hidden="true"></i></button>
                        <button type="button" aria-label="Beri 5 Bintang" class="star-btn cursor-pointer transition transform hover:scale-110 text-gold" data-rating="5" title="5 Bintang"><i class="fas fa-star" aria-hidden="true"></i></button>
                    </div>
                    <span id="star-rating-text" class="text-xs font-semibold text-gold ml-2">5 / 5 (Sangat Puas)</span>
                </div>
            </div>

            <div>
                <label for="review-message" class="block text-xs font-semibold uppercase tracking-wider text-zinc-300 mb-1.5">
                    Pesan Ulasan / Testimoni <span class="text-gold">*</span>
                </label>
                <textarea id="review-message" name="pesan" rows="4" maxlength="1000" class="w-full px-4 py-3 bg-[#0d0f14] border border-white/15 rounded-xl text-white placeholder-zinc-500 text-sm transition resize-none" placeholder="Tuliskan pengalaman Anda mengenai pelayanan, unit mobil, atau proses transaksi di AutoElite..." required></textarea>
            </div>

            <button id="btn-submit-review" class="btn-primary-custom w-full py-3.5 font-bold rounded-xl shadow-md transition flex items-center justify-center gap-2 cursor-pointer mt-2 disabled:opacity-60 disabled:cursor-not-allowed" type="submit">
                <span class="btn-text flex items-center gap-2">
                    <i class="fas fa-paper-plane text-base" aria-hidden="true"></i> Kirim Ulasan Sekarang
                </span>
                <span class="btn-spinner hidden items-center gap-2">
                    <i class="fas fa-circle-notch fa-spin text-base" aria-hidden="true"></i> Mengirim Ulasan...
                </span>
            </button>
        </form>

        <div class="mt-4 text-center">
            <button class="text-xs text-zinc-400 hover:text-zinc-200 cursor-pointer transition" onclick="closeReviewModal()" type="button">Batal</button>
        </div>
    </div>
</div>
