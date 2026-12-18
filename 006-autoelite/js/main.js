
const carGallery = {
    'toyota-fortuner': [
        { src: 'https://images.unsplash.com/photo-1619767886645-0ae16581bf6b?auto=format&fit=crop&w=800&q=80', alt: 'Toyota Fortuner 2023 tampak depan di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1670054953044-2605dbd0d747?auto=format&fit=crop&w=800&q=80', alt: 'Toyota Fortuner 2023 tampak samping di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1742697167580-af91e3ead35e?auto=format&fit=crop&w=800&q=80', alt: 'Toyota Fortuner 2023 interior di dealer AutoElite Jakarta' }
    ],
    'honda-civic': [
        { src: 'https://images.unsplash.com/photo-1605816988069-b11383b50717?auto=format&fit=crop&w=800&q=80', alt: 'Honda Civic 2023 tampak depan di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1610768583681-fc0ddc5c3986?auto=format&fit=crop&w=800&q=80', alt: 'Honda Civic 2023 tampak samping di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1570303278382-f5e39ff83114?auto=format&fit=crop&w=800&q=80', alt: 'Honda Civic 2023 interior di dealer AutoElite Jakarta' }
    ],
    'mitsubishi-xpander': [
        { src: 'https://images.unsplash.com/photo-1651446404130-104e68e2f39a?auto=format&fit=crop&w=800&q=80', alt: 'Mitsubishi Xpander 2023 tampak depan di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1596429924638-d1f8a252df7d?auto=format&fit=crop&w=800&q=80', alt: 'Mitsubishi Xpander 2023 tampak samping di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1579274930695-7acc29b8410c?auto=format&fit=crop&w=800&q=80', alt: 'Mitsubishi Xpander 2023 interior di dealer AutoElite Jakarta' }
    ],
    'bmw-x5': [
        { src: 'https://images.unsplash.com/photo-1609184166822-bd1f1b991a06?auto=format&fit=crop&w=800&q=80', alt: 'BMW X5 2023 tampak depan di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1652453456487-f5be1b89a38b?auto=format&fit=crop&w=800&q=80', alt: 'BMW X5 2023 tampak samping di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1635990215241-4d2805d729bb?auto=format&fit=crop&w=800&q=80', alt: 'BMW X5 2023 interior di dealer AutoElite Jakarta' }
    ],
    'mercedes-gle': [
        { src: 'https://images.unsplash.com/photo-1732347700505-e1231e0f7c94?auto=format&fit=crop&w=800&q=80', alt: 'Mercedes-Benz GLE 2023 tampak depan di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1732347700478-8fc2d25620d7?auto=format&fit=crop&w=800&q=80', alt: 'Mercedes-Benz GLE 2023 tampak samping di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1732427244178-bde7a633d09e?auto=format&fit=crop&w=800&q=80', alt: 'Mercedes-Benz GLE 2023 interior di dealer AutoElite Jakarta' }
    ],
    'toyota-gr86': [
        { src: 'https://images.unsplash.com/photo-1729462327310-44ebecf8a207?auto=format&fit=crop&w=800&q=80', alt: 'Toyota GR86 2023 tampak depan di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1687739152249-3609bf8e0b26?auto=format&fit=crop&w=800&q=80', alt: 'Toyota GR86 2023 tampak samping di dealer AutoElite Jakarta' },
        { src: 'https://images.unsplash.com/photo-1718724089539-3aa2d4397e06?auto=format&fit=crop&w=800&q=80', alt: 'Toyota GR86 2023 interior di dealer AutoElite Jakarta' }
    ]
};

const carDetails = {
    'toyota-fortuner': {
        title: 'Toyota Fortuner 2023',
        spec: 'SUV bertenaga dengan desain mewah. Cocok untuk petualangan dan mobilitas kota. Dilengkapi fitur keselamatan terkini dan mesin tangguh 2.4L Turbo Diesel.'
    },
    'honda-civic': {
        title: 'Honda Civic 2023',
        spec: 'Sedan sporty premium dengan kabin modern dan mesin 1.5L VTEC Turbo responsif. Dilengkapi teknologi keselamatan Honda Sensing untuk kenyamanan berkendara maksimal.'
    },
    'mitsubishi-xpander': {
        title: 'Mitsubishi Xpander 2023',
        spec: 'MPV serbaguna dengan desain futuristik dan ruang kabin 7 penumpang yang lega. Irit bahan bakar dan mudah dirawat. Cocok untuk keluarga modern.'
    },
    'bmw-x5': {
        title: 'BMW X5 2023',
        spec: 'SUV mewah high-end dengan performa sporty dan teknologi iDrive terbaru. Interior kulit eksklusif dan sistem bantuan pengemudi canggih. Mesin 3.0L TwinPower Turbo.'
    },
    'mercedes-gle': {
        title: 'Mercedes-Benz GLE 2023',
        spec: 'SUV premium dengan sentuhan kemewahan S-Class. Dilengkapi MBUX canggih dan suspensi udara adaptif. Kenyamanan kelas satu untuk perjalanan jauh.'
    },
    'toyota-gr86': {
        title: 'Toyota GR86 2023',
        spec: 'Coupe sport murni berpenggerak roda belakang (RWD) dengan mesin Boxer 2.4L naturally aspirated, pusat gravitasi ultra rendah, dan handling presisi.'
    }
};

function getCarGalleryBySlug(slug) {
    if (!slug) return null;
    const key = String(slug).toLowerCase().trim();
    return carGallery[key] || null;
}

function getCarDetailBySlug(slug) {
    if (!slug) return null;
    const key = String(slug).toLowerCase().trim();
    return carDetails[key] || null;
}

function getDealerWhatsappNumber() {
    if (typeof autoelite_ajax_obj !== 'undefined' && autoelite_ajax_obj.wa_number) {
        const cleaned = String(autoelite_ajax_obj.wa_number).replace(/[^0-9]/g, '');
        if (cleaned) return cleaned;
    }
    return '6281391123841';
}

function getDealerBrandName() {
    if (typeof autoelite_ajax_obj !== 'undefined' && autoelite_ajax_obj.site_name) {
        return String(autoelite_ajax_obj.site_name).trim() || 'AutoElite';
    }
    return 'AutoElite';
}

let currentImageIndex = 0;
let currentImages = [];

function toggleMobileMenu(forceState) {
    const mobileMenu = document.getElementById('mobile-nav-menu') || document.getElementById('mobile-menu');
    const menuBtn = document.getElementById('mobile-menu-btn') || document.querySelector('[onclick*="toggleMobileMenu"]');
    if (!mobileMenu) return;

    const iconBurger = menuBtn ? menuBtn.querySelector('.icon-burger') : document.querySelector('.icon-burger');
    const iconClose  = menuBtn ? menuBtn.querySelector('.icon-close') : document.querySelector('.icon-close');

    let shouldOpen;
    if (typeof forceState === 'boolean') {
        shouldOpen = forceState;
    } else {
        shouldOpen = mobileMenu.classList.contains('hidden');
    }

    if (shouldOpen) {
        mobileMenu.classList.remove('hidden');
        if (iconBurger) iconBurger.classList.add('hidden');
        if (iconClose) iconClose.classList.remove('hidden');
        if (menuBtn) menuBtn.setAttribute('aria-expanded', 'true');
    } else {
        mobileMenu.classList.add('hidden');
        if (iconBurger) iconBurger.classList.remove('hidden');
        if (iconClose) iconClose.classList.add('hidden');
        if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
    }
}

function toggleFaq(btn) {
    const item = btn.closest('.faq-item');
    if (!item) return;
    const bodyWrap = item.querySelector('.faq-body-wrap');
    const body     = item.querySelector('.faq-body');
    const icon     = item.querySelector('.faq-icon');
    if (!body && !bodyWrap) return;

    const isOpen = bodyWrap ? item.classList.contains('is-open') : !body.classList.contains('hidden');

    document.querySelectorAll('.faq-item').forEach(otherItem => {
        const otherWrap = otherItem.querySelector('.faq-body-wrap');
        const otherBody = otherItem.querySelector('.faq-body');
        const otherIcon = otherItem.querySelector('.faq-icon');
        const otherBtn  = otherItem.querySelector('button');
        otherItem.classList.remove('is-open');
        if (!otherWrap && otherBody) otherBody.classList.add('hidden');
        if (otherIcon) {
            otherIcon.classList.remove('rotate-180');
            otherIcon.style.transform = 'rotate(0deg)';
        }
        if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
    });

    if (!isOpen) {
        item.classList.add('is-open');
        if (!bodyWrap && body) body.classList.remove('hidden');
        if (icon) icon.style.transform = 'rotate(180deg)';
        btn.setAttribute('aria-expanded', 'true');
    }
}

let activeCategoryFilter = '';
let apiCatalogPage = 1;
let apiFilterTimer = null;
let apiAbortCtrl = null;
let initialCarNodesCache = [];
const apiCatalogCache = new Map();

function getRestApiBase() {
    if (typeof autoelite_ajax_obj !== 'undefined' && autoelite_ajax_obj.rest_url) {
        return String(autoelite_ajax_obj.rest_url).replace(/\/+$/, '') + '/';
    }
    return (window.location.origin || '') + '/wp-json/autoelite/v1/';
}

function getBadgeClassByName(badge) {
    if (badge === 'Terlaris') return 'bg-[#b91c1c] text-white';
    if (badge === 'Hemat') return 'bg-[#047857] text-white';
    if (badge === 'Premium') return 'bg-[#1d4ed8] text-white';
    if (badge === 'Eksklusif') return 'bg-[#6d28d9] text-white';
    if (badge === 'Promo') return 'bg-[#0d0f14] text-[#e6bc5a] border border-[#c8962e]/60';
    return 'bg-[#0d0f14]/85 text-white border border-white/15';
}

function createSafeCarCardElement(car, index) {
    const art = document.createElement('article');
    const slugClass = Array.isArray(car.category_slugs) ? car.category_slugs.join(' ') : (car.category_slug || '');
    art.className = 'car-item ae-card-enter w-full sm:w-[calc(50%-1rem)] lg:w-[calc(33.333%-1.5rem)] max-w-sm flex flex-col justify-between ' + slugClass;
    art.style.setProperty('--ae-delay', Math.min(index * 70, 350) + 'ms');
    art.dataset.id = String(car.id || '');
    art.dataset.slug = car.slug || '';
    art.dataset.title = car.title || '';
    art.dataset.brand = (car.brand || '').toLowerCase();
    art.dataset.category = car.category_slug || '';
    art.dataset.categoryName = car.category_name || 'Premium';
    art.dataset.price = String(car.price_num || 500);
    art.dataset.priceLabel = car.price_label || 'Hubungi Kami';
    art.dataset.rating = String(car.rating || 5);
    art.dataset.tahun = String(car.tahun || '2023');
    art.dataset.trans = car.trans || 'Automatic';
    art.dataset.fuel = car.fuel || 'Bensin';
    art.dataset.mileage = car.mileage || 'Rendah';
    art.dataset.eff = car.eff || '-';
    art.dataset.image = car.image || '';
    art.dataset.permalink = car.permalink || '#';

    const card = document.createElement('div');
    card.className = 'car-card h-full rounded-2xl overflow-hidden flex flex-col justify-between';

    const media = document.createElement('div');
    media.className = 'relative overflow-hidden bg-zinc-100';

    const imgLink = document.createElement('a');
    imgLink.href = car.permalink || '#';
    imgLink.className = 'block group';
    imgLink.setAttribute('aria-label', 'Lihat halaman lengkap ' + (car.title || 'Mobil'));

    const img = document.createElement('img');
    img.src = car.image || '';
    img.alt = (car.title || 'Mobil') + ' di dealer AutoElite';
    img.width = 600;
    img.height = 360;
    img.loading = 'lazy';
    img.decoding = 'async';
    img.className = 'w-full h-56 object-cover ae-img-outline transition-transform duration-300 group-hover:scale-105';
    imgLink.appendChild(img);
    media.appendChild(imgLink);

    const wishBtn = document.createElement('button');
    wishBtn.type = 'button';
    wishBtn.className = 'ae-wishlist-btn absolute top-3 left-3 w-11 h-11 rounded-full bg-[#0d0f14]/80 hover:bg-[#0d0f14] text-white border border-white/20 flex items-center justify-center backdrop-blur-sm cursor-pointer';
    wishBtn.setAttribute('data-car-id', String(car.id || ''));
    wishBtn.setAttribute('aria-pressed', 'false');
    wishBtn.setAttribute('aria-label', 'Simpan ' + (car.title || 'Mobil') + ' ke Garasi Favorit');
    wishBtn.title = 'Simpan ke Garasi Favorit';
    const heartIcon = document.createElement('i');
    heartIcon.className = 'far fa-heart text-base';
    heartIcon.setAttribute('aria-hidden', 'true');
    wishBtn.appendChild(heartIcon);
    media.appendChild(wishBtn);

    if (car.badge) {
        const badgeEl = document.createElement('span');
        badgeEl.className = 'absolute top-3 right-3 ' + getBadgeClassByName(car.badge) + ' px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider shadow-sm';
        badgeEl.textContent = car.badge;
        media.appendChild(badgeEl);
    }

    card.appendChild(media);

    const body = document.createElement('div');
    body.className = 'p-6 flex-1 flex flex-col justify-between';

    const topBlock = document.createElement('div');
    const metaRow = document.createElement('div');
    metaRow.className = 'flex items-center justify-between gap-2 mb-1.5';

    const catSpan = document.createElement('span');
    catSpan.className = 'text-[11px] font-bold uppercase tracking-wider text-zinc-600';
    catSpan.textContent = (car.category_name ? car.category_name + ' • ' : '') + (car.tahun || '2023');

    const cmpBtn = document.createElement('button');
    cmpBtn.type = 'button';
    cmpBtn.className = 'ae-compare-btn inline-flex items-center gap-1.5 text-xs font-bold min-h-[36px] px-3 py-1.5 rounded-full border border-[#dfd8cc] bg-[#faf8f5] text-zinc-700 hover:border-gold hover:text-gold transition-colors cursor-pointer';
    cmpBtn.setAttribute('data-car-id', String(car.id || ''));
    cmpBtn.setAttribute('aria-pressed', 'false');
    const cmpIcon = document.createElement('i');
    cmpIcon.className = 'fas fa-scale-balanced text-[10px]';
    cmpIcon.setAttribute('aria-hidden', 'true');
    const cmpLabel = document.createElement('span');
    cmpLabel.className = 'ae-compare-btn-label';
    cmpLabel.textContent = 'Bandingkan';
    cmpBtn.appendChild(cmpIcon);
    cmpBtn.appendChild(cmpLabel);

    metaRow.appendChild(catSpan);
    metaRow.appendChild(cmpBtn);
    topBlock.appendChild(metaRow);

    const h3 = document.createElement('h3');
    h3.className = 'text-xl font-bold text-zinc-900 heading-font mb-3';
    const titleLink = document.createElement('a');
    titleLink.href = car.permalink || '#';
    titleLink.className = 'hover:text-gold transition-colors';
    titleLink.textContent = car.title || '';
    h3.appendChild(titleLink);
    topBlock.appendChild(h3);

    const specList = document.createElement('div');
    specList.className = 'space-y-2 text-sm text-zinc-600 mb-5';
    [
        ['fas fa-gas-pump', car.fuel],
        ['fas fa-cog', car.trans],
        ['fas fa-tachometer-alt', car.mileage],
        ['fas fa-leaf', car.eff]
    ].forEach(([icoCls, val]) => {
        if (!val || val === '-') return;
        const row = document.createElement('div');
        row.className = 'flex items-center gap-2.5';
        const ic = document.createElement('i');
        ic.className = icoCls + ' text-gold w-4 text-center';
        ic.setAttribute('aria-hidden', 'true');
        const sp = document.createElement('span');
        sp.className = 'tabular-nums';
        sp.textContent = val;
        row.appendChild(ic);
        row.appendChild(sp);
        specList.appendChild(row);
    });
    topBlock.appendChild(specList);
    body.appendChild(topBlock);

    const bottomBlock = document.createElement('div');
    const priceRow = document.createElement('div');
    priceRow.className = 'flex justify-between items-center mb-3 pt-3 border-t border-[#efe9df]';

    const priceVal = document.createElement('span');
    priceVal.className = 'car-price-value tabular-nums text-2xl font-bold text-gold';
    priceVal.textContent = car.price_label || 'Hubungi Kami';

    const starsWrap = document.createElement('div');
    starsWrap.setAttribute('role', 'img');
    starsWrap.className = 'flex items-center gap-0.5 text-gold text-xs';
    starsWrap.setAttribute('aria-label', 'Rating ' + (car.rating || 5) + ' dari 5 bintang');
    const sc = parseFloat(car.rating) || 5;
    for (let s = 1; s <= 5; s++) {
        const si = document.createElement('i');
        if (sc >= s) si.className = 'fas fa-star';
        else if (sc >= s - 0.5) si.className = 'fas fa-star-half-alt';
        else si.className = 'far fa-star text-zinc-300';
        si.setAttribute('aria-hidden', 'true');
        starsWrap.appendChild(si);
    }

    priceRow.appendChild(priceVal);
    priceRow.appendChild(starsWrap);
    bottomBlock.appendChild(priceRow);

    const actions = document.createElement('div');
    actions.className = 'flex items-center gap-2';

    const detailBtn = document.createElement('button');
    detailBtn.type = 'button';
    detailBtn.className = 'btn-detail-mobil btn-primary-custom flex-1 py-3 px-3.5 rounded-xl font-semibold shadow-sm flex items-center justify-center gap-2 text-sm cursor-pointer';
    detailBtn.setAttribute('data-modal-target', '#carDetailModal');
    detailBtn.setAttribute('data-id', String(car.id || ''));
    detailBtn.setAttribute('data-slug', car.slug || '');
    detailBtn.setAttribute('data-permalink', car.permalink || '#');
    detailBtn.setAttribute('data-title', car.title || '');
    detailBtn.setAttribute('data-price', car.price_label || 'Hubungi Kami');
    detailBtn.setAttribute('data-brand', car.brand || '');
    detailBtn.setAttribute('data-image', car.image || '');
    detailBtn.setAttribute('data-tahun', String(car.tahun || '2023'));
    detailBtn.setAttribute('data-trans', car.trans || 'Automatic');
    detailBtn.setAttribute('data-fuel', car.fuel || 'Bensin');
    detailBtn.setAttribute('data-mileage', car.mileage || 'Rendah');
    detailBtn.setAttribute('data-eff', car.eff || '-');
    detailBtn.setAttribute('data-specs', car.excerpt || '');
    const eyeIco = document.createElement('i');
    eyeIco.className = 'fas fa-eye';
    eyeIco.setAttribute('aria-hidden', 'true');
    const detailTxt = document.createElement('span');
    detailTxt.className = 'car-btn-detail-text';
    detailTxt.textContent = 'Lihat Detail';
    detailBtn.appendChild(eyeIco);
    detailBtn.appendChild(detailTxt);

    const simBtn = document.createElement('button');
    simBtn.type = 'button';
    simBtn.className = 'ae-sim-jump-btn btn-secondary-custom min-w-[44px] min-h-[44px] py-3 px-3 rounded-xl text-sm flex items-center justify-center cursor-pointer';
    simBtn.setAttribute('data-title', car.title || '');
    simBtn.setAttribute('data-price-m', String(car.price_num || 500));
    simBtn.title = 'Simulasi cicilan ' + (car.title || '');
    simBtn.setAttribute('aria-label', 'Hitung simulasi cicilan ' + (car.title || ''));
    const calcIco = document.createElement('i');
    calcIco.className = 'fas fa-calculator';
    calcIco.setAttribute('aria-hidden', 'true');
    simBtn.appendChild(calcIco);

    const extLink = document.createElement('a');
    extLink.href = car.permalink || '#';
    extLink.className = 'btn-secondary-custom min-w-[44px] min-h-[44px] py-3 px-3 rounded-xl text-sm flex items-center justify-center';
    extLink.title = 'Halaman lengkap ' + (car.title || '');
    extLink.setAttribute('aria-label', 'Halaman lengkap ' + (car.title || ''));
    const extIco = document.createElement('i');
    extIco.className = 'fas fa-arrow-up-right-from-square';
    extIco.setAttribute('aria-hidden', 'true');
    extLink.appendChild(extIco);

    actions.appendChild(detailBtn);
    actions.appendChild(simBtn);
    actions.appendChild(extLink);
    bottomBlock.appendChild(actions);
    body.appendChild(bottomBlock);
    card.appendChild(body);
    art.appendChild(card);

    return art;
}

function snapshotInitialCarNodes() {
    if (initialCarNodesCache.length > 0) return initialCarNodesCache;
    const carGrid = document.getElementById('car-grid');
    if (!carGrid) return initialCarNodesCache;
    const nodes = Array.from(carGrid.querySelectorAll('.car-item'));
    nodes.forEach((node, idx) => {
        if (!node.dataset.origIndex) node.dataset.origIndex = String(idx);
    });
    initialCarNodesCache = nodes;
    return initialCarNodesCache;
}

function buildCatalogQueryParams(pageNum) {
    const carGrid     = document.getElementById('car-grid');
    const searchInput = document.getElementById('search-input');
    const brandFilter = document.getElementById('brand-filter');
    const priceFilter = document.getElementById('price-filter');
    const sortFilter  = document.getElementById('sort-filter');
    const perPage     = parseInt((carGrid && carGrid.getAttribute('data-per-page')) || '6', 10) || 6;

    const params = new URLSearchParams();
    params.set('page', String(pageNum || 1));
    params.set('per_page', String(perPage));
    if (searchInput && searchInput.value.trim()) params.set('search', searchInput.value.trim());
    if (brandFilter && brandFilter.value) params.set('brand', brandFilter.value);
    if (priceFilter && priceFilter.value) params.set('price', priceFilter.value);
    if (sortFilter && sortFilter.value && sortFilter.value !== 'default') params.set('sort', sortFilter.value);
    if (activeCategoryFilter) params.set('category', activeCategoryFilter);
    return params;
}

function renderCatalogApiData(data, appendMode) {
    const carGrid     = document.getElementById('car-grid');
    const loadMoreBtn = document.getElementById('ae-load-more-cars');
    const emptyState  = document.getElementById('car-empty-state');
    const countEl     = document.getElementById('car-results-count');
    if (!carGrid || !data || !Array.isArray(data.items)) return;

    const incomingIds = data.items.map(c => String(c.id || c.slug || '')).join(',');
    const currentVisibleNodes = Array.from(carGrid.querySelectorAll('.car-item:not(.hidden)'));
    const currentIds = currentVisibleNodes.map(el => String(el.dataset.id || el.dataset.slug || '')).join(',');

    if (appendMode || incomingIds !== currentIds) {
        if (!appendMode) {
            carGrid.textContent = '';
        }
        data.items.forEach((car, idx) => {
            carGrid.appendChild(createSafeCarCardElement(car, idx));
        });
        document.dispatchEvent(new CustomEvent('autoelite:cards-updated'));
    }

    const renderedCount = carGrid.querySelectorAll('.car-item:not(.hidden)').length;
    if (emptyState) emptyState.classList.toggle('hidden', renderedCount > 0);
    if (countEl) {
        countEl.textContent = `Menampilkan ${renderedCount} dari ${data.total} unit (Live Showroom)`;
    }
    if (loadMoreBtn) {
        loadMoreBtn.classList.toggle('hidden', !data.has_more);
    }
}

function filterCarsLocalFallback(deferEmptyState) {
    const searchInput = document.getElementById('search-input');
    const brandFilter = document.getElementById('brand-filter');
    const priceFilter = document.getElementById('price-filter');
    const sortFilter  = document.getElementById('sort-filter');
    const carGrid     = document.getElementById('car-grid');
    if (!searchInput || !brandFilter || !priceFilter || !carGrid) return 0;

    const searchValue = searchInput.value.toLowerCase().trim();
    const brandValue  = brandFilter.value.toLowerCase().trim();
    const priceValue  = priceFilter.value;
    const sortValue   = sortFilter ? sortFilter.value : 'default';

    // Always filter against the full initial catalog snapshot so switching Sport -> SUV never starts from 1 card!
    const pool = snapshotInitialCarNodes();
    const cars = pool.length > 0 ? pool : Array.from(carGrid.querySelectorAll('.car-item'));
    let visibleCount = 0;

    const sorted = cars.slice().sort((a, b) => {
        const pa = parseInt(a.dataset.price, 10) || 0;
        const pb = parseInt(b.dataset.price, 10) || 0;
        const ra = parseFloat(a.dataset.rating) || 0;
        const rb = parseFloat(b.dataset.rating) || 0;
        const ia = parseInt(a.dataset.origIndex, 10) || 0;
        const ib = parseInt(b.dataset.origIndex, 10) || 0;
        if (sortValue === 'price-asc') return pa - pb;
        if (sortValue === 'price-desc') return pb - pa;
        if (sortValue === 'rating-desc') return rb - ra;
        return ia - ib;
    });

    const frag = document.createDocumentFragment();
    sorted.forEach(car => {
        const brand = (car.dataset.brand || '').toLowerCase();
        const price = parseInt(car.dataset.price, 10) || 0;
        const cat   = (car.dataset.category || '').toLowerCase();

        const titleElement = car.querySelector('h3');
        const title = titleElement ? titleElement.textContent.toLowerCase() : '';

        let show = true;
        if (activeCategoryFilter && cat !== activeCategoryFilter && !car.classList.contains(activeCategoryFilter)) show = false;
        if (searchValue && !title.includes(searchValue) && !brand.includes(searchValue)) show = false;
        if (brandValue && brand !== brandValue) show = false;
        if (priceValue) {
            if (priceValue === 'under-400' && price >= 400) show = false;
            if (priceValue === '400-800' && (price < 400 || price > 800)) show = false;
            if (priceValue === 'over-800' && price <= 800) show = false;
        }

        if (show) {
            car.classList.remove('hidden', 'ae-reveal-pending', 'ae-card-enter');
            car.style.setProperty('--ae-delay', Math.min(visibleCount * 55, 275) + 'ms');
            car.classList.add('ae-card-enter');
            visibleCount++;
            frag.appendChild(car);
        }
    });

    carGrid.textContent = '';
    carGrid.appendChild(frag);
    document.dispatchEvent(new CustomEvent('autoelite:cards-updated'));

    const emptyState = document.getElementById('car-empty-state');
    if (emptyState) {
        if (deferEmptyState && visibleCount === 0) {
            emptyState.classList.add('hidden');
        } else {
            emptyState.classList.toggle('hidden', visibleCount > 0 || cars.length === 0);
        }
    }

    const countEl = document.getElementById('car-results-count');
    if (countEl && cars.length > 0) {
        if (deferEmptyState && visibleCount === 0) {
            countEl.textContent = 'Memeriksa stok unit di showroom...';
        } else {
            countEl.textContent = `Menampilkan ${visibleCount} dari ${cars.length} unit`;
        }
    }
    return visibleCount;
}

function fetchLiveCatalogFromApi(appendMode, hasOptimisticHits) {
    const carGrid = document.getElementById('car-grid');
    if (!carGrid || carGrid.getAttribute('data-api-live') !== 'true') {
        filterCarsLocalFallback(false);
        return;
    }

    if (!appendMode) apiCatalogPage = 1;
    const params = buildCatalogQueryParams(apiCatalogPage);
    const queryKey = params.toString();

    // 0ms instant hit from in-memory API cache (no network lag, no empty-state flash!)
    if (!appendMode && apiCatalogCache.has(queryKey)) {
        carGrid.classList.remove('is-loading');
        renderCatalogApiData(apiCatalogCache.get(queryKey), false);
        return;
    }

    if (apiAbortCtrl) {
        try { apiAbortCtrl.abort(); } catch (e) {}
    }
    apiAbortCtrl = (typeof AbortController !== 'undefined') ? new AbortController() : null;

    // Only dim grid if we don't already have matching optimistic cards displayed
    if (!hasOptimisticHits || appendMode) {
        carGrid.classList.add('is-loading');
    }

    fetch(getRestApiBase() + 'cars?' + queryKey, {
        method: 'GET',
        headers: { 'Accept': 'application/json' },
        signal: apiAbortCtrl ? apiAbortCtrl.signal : undefined
    })
    .then(res => {
        if (!res.ok) throw new Error('HTTP ' + res.status);
        return res.json();
    })
    .then(data => {
        carGrid.classList.remove('is-loading');
        if (!data || !Array.isArray(data.items)) {
            filterCarsLocalFallback(false);
            return;
        }
        if (!appendMode) {
            apiCatalogCache.set(queryKey, data);
        }
        renderCatalogApiData(data, appendMode);
    })
    .catch(err => {
        if (err && err.name === 'AbortError') return;
        carGrid.classList.remove('is-loading');
        filterCarsLocalFallback(false);
    });
}

function filterCars(immediateSync) {
    const carGrid = document.getElementById('car-grid');
    const isApiLive = carGrid && carGrid.getAttribute('data-api-live') === 'true';
    apiCatalogPage = 1;
    const queryKey = buildCatalogQueryParams(1).toString();

    clearTimeout(apiFilterTimer);

    // 1. Instant 0ms render if exact query is already cached in memory
    if (isApiLive && apiCatalogCache.has(queryKey)) {
        if (apiAbortCtrl) {
            try { apiAbortCtrl.abort(); } catch (e) {}
        }
        carGrid.classList.remove('is-loading');
        renderCatalogApiData(apiCatalogCache.get(queryKey), false);
        return;
    }

    // 2. Instant (<2ms) local render from full catalog snapshot (never flashes empty state while API checks!)
    const localHits = filterCarsLocalFallback(isApiLive);

    // 3. Background live API sync (0ms for category/select clicks, 180ms debounce for text search)
    if (isApiLive) {
        const delay = immediateSync ? 0 : 180;
        apiFilterTimer = setTimeout(() => fetchLiveCatalogFromApi(false, localHits > 0), delay);
    }
}

function resetCarFilters() {
    const searchInput = document.getElementById('search-input');
    const brandFilter = document.getElementById('brand-filter');
    const priceFilter = document.getElementById('price-filter');
    const sortFilter  = document.getElementById('sort-filter');
    if (searchInput) searchInput.value = '';
    if (brandFilter) brandFilter.value = '';
    if (priceFilter) priceFilter.value = '';
    if (sortFilter) sortFilter.value = 'default';
    activeCategoryFilter = '';
    document.querySelectorAll('#category-pills .ae-cat-pill').forEach(p => {
        p.classList.toggle('is-active', (p.getAttribute('data-category') || '') === '');
    });
    filterCars(true);
}

function openCarDetail(target) {
    const titleElement       = document.getElementById('car-title');
    const priceElement       = document.getElementById('car-modal-price');
    const permalinkElement   = document.getElementById('car-detail-permalink');
    const mainImageElement   = document.getElementById('main-image');
    const thumbnailsElement  = document.getElementById('thumbnails');
    const descriptionElement = document.getElementById('car-description');
    const specYear           = document.getElementById('modal-spec-year');
    const specTrans          = document.getElementById('modal-spec-trans');
    const specFuel           = document.getElementById('modal-spec-fuel');
    const specMileage        = document.getElementById('modal-spec-mileage');
    const specEff            = document.getElementById('modal-spec-eff');

    let title = '';
    let price = '';
    let permalink = '';
    let spec = '';
    let image = '';
    let year = '2023';
    let trans = 'Automatic';
    let fuel = 'Bensin';
    let mileage = 'Rendah';
    let eff = '-';
    let gallery = [];

    if (target && (target instanceof HTMLElement || target.nodeType === 1)) {
        const el  = target.closest('.btn-detail-mobil, [data-modal-target]') || target;
        title     = el.getAttribute('data-title') || el.dataset.title || '';
        price     = el.getAttribute('data-price') || el.dataset.price || '';
        permalink = el.getAttribute('data-permalink') || el.dataset.permalink || '';
        spec      = el.getAttribute('data-specs') || el.dataset.specs || '';
        image     = el.getAttribute('data-image') || el.dataset.image || '';
        year      = el.getAttribute('data-tahun') || el.dataset.tahun || el.getAttribute('data-year') || el.dataset.year || '2023';
        trans     = el.getAttribute('data-trans') || el.dataset.trans || 'Automatic';
        fuel      = el.getAttribute('data-fuel') || el.dataset.fuel || 'Bensin';
        mileage   = el.getAttribute('data-mileage') || el.dataset.mileage || 'Rendah';
        eff       = el.getAttribute('data-eff') || el.dataset.eff || '-';

        const slug = el.getAttribute('data-slug') || el.dataset.slug || '';
        const matchedGallery = getCarGalleryBySlug(slug);
        const matchedDetail  = getCarDetailBySlug(slug);
        if (matchedGallery) {
            gallery = matchedGallery;
        }
        if (!spec && matchedDetail) {
            spec = matchedDetail.spec;
        }
        if (gallery.length === 0 && image) {
            gallery = [{ src: image, alt: title }];
        }
    } else if (typeof target === 'string') {
        const matchedDetail  = getCarDetailBySlug(target);
        const matchedGallery = getCarGalleryBySlug(target);
        if (matchedDetail) {
            title = matchedDetail.title;
            spec  = matchedDetail.spec;
        } else {
            title = target.replace(/-/g, ' ').toUpperCase();
            spec  = 'Detail spesifikasi mobil, fitur keamanan, dan kenyamanan premium. Setiap unit telah melalui inspeksi ketat untuk menjamin kualitas terbaik.';
        }
        if (matchedGallery) gallery = matchedGallery;
    } else if (typeof target === 'object' && target !== null) {
        title     = target.title || '';
        price     = target.price || '';
        permalink = target.permalink || '';
        spec      = target.spec || target.specs || '';
        image     = target.image || '';
        year      = target.tahun || target.year || '2023';
        trans     = target.trans || 'Automatic';
        fuel      = target.fuel || 'Bensin';
        mileage   = target.mileage || 'Rendah';
        eff       = target.eff || '-';
        if (target.gallery && Array.isArray(target.gallery)) {
            gallery = target.gallery;
        } else if (image) {
            gallery = [{ src: image, alt: title }];
        }
    }

    if (titleElement && title) titleElement.textContent = title;
    if (priceElement) priceElement.textContent = price || '';
    if (permalinkElement) {
        if (permalink) {
            permalinkElement.href = permalink;
            permalinkElement.classList.remove('hidden');
        } else {
            permalinkElement.classList.add('hidden');
        }
    }
    if (descriptionElement && spec) descriptionElement.textContent = spec;
    if (specYear) specYear.textContent = year;
    if (specTrans) specTrans.textContent = trans;
    if (specFuel) specFuel.textContent = fuel;
    if (specMileage) specMileage.textContent = mileage;
    if (specEff) specEff.textContent = eff;

    currentImages = gallery.length > 0 ? gallery : (image ? [{ src: image, alt: title }] : []);
    currentImageIndex = 0;

    if (mainImageElement) {
        if (currentImages.length > 0) {
            mainImageElement.src = currentImages[0].src;
            mainImageElement.alt = currentImages[0].alt || title;
        } else {
            mainImageElement.src = image || '';
            mainImageElement.alt = title || 'Foto mobil';
        }
    }

    if (thumbnailsElement) {
        thumbnailsElement.textContent = '';
        if (currentImages.length > 1) {
            thumbnailsElement.classList.remove('hidden');
            currentImages.forEach((imageObj, index) => {
                const thumb = document.createElement('img');
                thumb.src = imageObj.src;
                thumb.alt = imageObj.alt || title;
                thumb.classList.add('thumbnail');
                if (index === 0) thumb.classList.add('active');
                thumb.addEventListener('click', () => {
                    currentImageIndex = index;
                    updateGallery();
                });
                thumbnailsElement.appendChild(thumb);
            });
        } else {
            thumbnailsElement.classList.add('hidden');
        }
    }

    const modalEl = document.getElementById('carDetailModal');
    if (modalEl) {
        modalEl.classList.remove('hidden');
        modalEl.classList.add('flex');
        modalEl.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
}

function closeCarDetailModal() {
    const modalEl = document.getElementById('carDetailModal');
    if (modalEl) {
        modalEl.classList.add('hidden');
        modalEl.classList.remove('flex');
        modalEl.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }
}

function consultCarViaWhatsApp() {
    const titleElement = document.getElementById('car-title');
    const brandName    = getDealerBrandName();
    const carName      = (titleElement && titleElement.textContent.trim()) ? titleElement.textContent.trim() : ('Mobil Mewah ' + brandName);
    const targetWhatsapp = getDealerWhatsappNumber();
    const message = `Halo Admin ${brandName}, saya tertarik dan ingin konsultasi lebih lanjut mengenai unit ${carName}. Boleh minta info detail promo / simulasi kreditnya?`;
    const waUrl = 'https://api.whatsapp.com/send?phone=' + targetWhatsapp + '&text=' + encodeURIComponent(message);
    window.open(waUrl, '_blank', 'noopener,noreferrer');
}

function openTestDriveModal(carTitle) {
    let activeCar = carTitle;
    if (!activeCar) {
        const carTitleEl = document.getElementById('car-title');
        if (carTitleEl && carTitleEl.textContent.trim()) {
            activeCar = carTitleEl.textContent.trim();
        }
    }

    const carInput = document.getElementById('test-drive-car');
    if (carInput) {
        carInput.value = activeCar || '';
    }

    const dateInput = document.getElementById('test-drive-date');
    if (dateInput && !dateInput.min) {
        dateInput.min = new Date().toISOString().split('T')[0];
    }

    closeCarDetailModal();
    const modalEl = document.getElementById('testDriveModal');
    if (modalEl) {
        modalEl.classList.remove('hidden');
        modalEl.classList.add('flex');
        modalEl.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
}

function closeTestDriveModal() {
    const modalEl = document.getElementById('testDriveModal');
    if (modalEl) {
        modalEl.classList.add('hidden');
        modalEl.classList.remove('flex');
        modalEl.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }
}

function handleTestDriveSubmit(e) {
    if (e) e.preventDefault();

    const nameInput  = document.getElementById('test-drive-name');
    const phoneInput = document.getElementById('test-drive-phone');
    const carInput   = document.getElementById('test-drive-car');
    const dateInput  = document.getElementById('test-drive-date');

    const name  = nameInput  ? nameInput.value.trim()  : '';
    const phone = phoneInput ? phoneInput.value.trim() : '';
    const date  = dateInput  ? dateInput.value.trim()  : '';
    let car     = carInput   ? carInput.value.trim()   : '';
    const brandName = getDealerBrandName();

    if (!car) {
        const modalCarTitle = document.getElementById('car-title');
        car = (modalCarTitle && modalCarTitle.textContent.trim()) ? modalCarTitle.textContent.trim() : ('Unit Mobil ' + brandName);
    }

    if (!name || !phone || !date) {
        alert('Mohon lengkapi Nama Lengkap, Nomor WhatsApp, dan Tanggal Test Drive.');
        return false;
    }

    const targetWhatsapp = getDealerWhatsappNumber();
    const message = `Halo Admin ${brandName}, saya ingin melakukan pemesanan Booking Test Drive:\n- Nama: ${name}\n- No. WhatsApp: ${phone}\n- Pilihan Mobil: ${car}\n- Rencana Tanggal: ${date}\n\nMohon konfirmasi ketersediaan jadwal dan unitnya. Terima kasih!`;

    const waUrl = 'https://api.whatsapp.com/send?phone=' + targetWhatsapp + '&text=' + encodeURIComponent(message);
    window.open(waUrl, '_blank', 'noopener,noreferrer');

    const form = document.getElementById('testDriveForm');
    if (form) form.reset();
    closeTestDriveModal();
    return false;
}

function openReviewModal() {
    const modalEl = document.getElementById('reviewModal');
    if (modalEl) {
        modalEl.classList.remove('hidden');
        modalEl.classList.add('flex');
        modalEl.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }
}

function closeReviewModal() {
    const modalEl = document.getElementById('reviewModal');
    if (modalEl) {
        modalEl.classList.add('hidden');
        modalEl.classList.remove('flex');
        modalEl.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }
}

const ratingLabels = {
    1: '1 / 5 (Kurang Puas)',
    2: '2 / 5 (Cukup)',
    3: '3 / 5 (Baik)',
    4: '4 / 5 (Sangat Baik)',
    5: '5 / 5 (Sangat Puas)'
};

function renderStarButtons(rating) {
    const starBtns = document.querySelectorAll('#star-rating-stars .star-btn');
    starBtns.forEach(btn => {
        const btnRating = parseInt(btn.getAttribute('data-rating') || '0', 10);
        const icon = btn.querySelector('i');
        if (btnRating <= rating) {
            btn.classList.add('text-gold');
            btn.classList.remove('text-zinc-600');
            if (icon) icon.className = 'fas fa-star';
        } else {
            btn.classList.remove('text-gold');
            btn.classList.add('text-zinc-600');
            if (icon) icon.className = 'far fa-star';
        }
    });

    const labelEl = document.getElementById('star-rating-text');
    if (labelEl && ratingLabels[rating]) {
        labelEl.textContent = ratingLabels[rating];
    }
}

function setStarRating(rating) {
    const ratingInput = document.getElementById('review-rating');
    if (ratingInput) ratingInput.value = rating;
    renderStarButtons(rating);
}

function previewStarRating(rating) {
    renderStarButtons(rating);
}

function showReviewAlert(alertBox, type, titleText, messageText) {
    if (!alertBox) {
        alert(messageText);
        return;
    }
    alertBox.textContent = '';

    if (type === 'success') {
        alertBox.className = 'mt-4 p-4 rounded-2xl bg-emerald-500/15 border border-emerald-500/30 text-emerald-200 block text-sm leading-relaxed';
        const wrap = document.createElement('div');
        wrap.className = 'flex items-start gap-3';

        const iconWrap = document.createElement('span');
        iconWrap.className = 'w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 mt-0.5';
        const icon = document.createElement('i');
        icon.className = 'fas fa-check text-xs';
        icon.setAttribute('aria-hidden', 'true');
        iconWrap.appendChild(icon);

        const body = document.createElement('div');
        const heading = document.createElement('strong');
        heading.className = 'block text-emerald-100 font-semibold mb-0.5';
        heading.textContent = titleText;
        const msg = document.createElement('span');
        msg.textContent = messageText;
        body.appendChild(heading);
        body.appendChild(msg);

        wrap.appendChild(iconWrap);
        wrap.appendChild(body);
        alertBox.appendChild(wrap);
    } else {
        alertBox.className = 'mt-4 p-3.5 rounded-xl text-sm font-medium bg-red-500/15 border border-red-500/35 text-red-200 flex items-center gap-2';
        const icon = document.createElement('i');
        icon.className = 'fas fa-exclamation-circle shrink-0';
        icon.setAttribute('aria-hidden', 'true');
        const msg = document.createElement('span');
        msg.textContent = messageText;
        alertBox.appendChild(icon);
        alertBox.appendChild(msg);
    }
}

function setSubmitButtonLoading(submitBtn, isLoading) {
    if (!submitBtn) return;
    submitBtn.disabled = isLoading;
    const btnText = submitBtn.querySelector('.btn-text');
    const btnSpinner = submitBtn.querySelector('.btn-spinner');
    if (btnText) btnText.classList.toggle('hidden', isLoading);
    if (btnSpinner) {
        btnSpinner.classList.toggle('hidden', !isLoading);
        btnSpinner.classList.toggle('flex', isLoading);
    }
}

function handleReviewSubmit(e) {
    if (e) e.preventDefault();

    const form = document.getElementById('reviewForm');
    if (!form) return false;

    const nameInput    = document.getElementById('review-name');
    const roleInput    = document.getElementById('review-role');
    const ratingInput  = document.getElementById('review-rating');
    const messageInput = document.getElementById('review-message');
    const submitBtn    = document.getElementById('btn-submit-review');
    const alertBox     = document.getElementById('review-alert-box');

    const name    = nameInput ? nameInput.value.trim() : '';
    const role    = roleInput ? roleInput.value.trim() : '';
    const rating  = ratingInput ? ratingInput.value.trim() : '5';
    const message = messageInput ? messageInput.value.trim() : '';

    if (!name || !message) {
        showReviewAlert(alertBox, 'error', '', 'Mohon lengkapi Nama Lengkap dan Pesan Ulasan Anda.');
        return false;
    }

    setSubmitButtonLoading(submitBtn, true);
    if (alertBox) alertBox.classList.add('hidden');

    const ajaxUrl = (typeof autoelite_ajax_obj !== 'undefined' && autoelite_ajax_obj.ajax_url)
        ? autoelite_ajax_obj.ajax_url
        : '/wp-admin/admin-ajax.php';
    const nonce = (typeof autoelite_ajax_obj !== 'undefined' && autoelite_ajax_obj.nonce)
        ? autoelite_ajax_obj.nonce
        : '';

    const formData = new FormData();
    formData.append('action', 'autoelite_submit_review');
    formData.append('security', nonce);
    formData.append('nama', name);
    formData.append('role_city', role);
    formData.append('rating', rating);
    formData.append('pesan', message);

    fetch(ajaxUrl, {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(res => {
        setSubmitButtonLoading(submitBtn, false);

        if (res && res.success) {
            const successMsg = (res.data && res.data.message)
                ? res.data.message
                : 'Terima kasih! Ulasan Anda berhasil dikirim dan sedang menunggu persetujuan admin sebelum ditampilkan.';
            showReviewAlert(alertBox, 'success', 'Ulasan Terkirim!', successMsg);

            form.reset();
            setStarRating(5);

            setTimeout(() => {
                closeReviewModal();
                if (alertBox) alertBox.classList.add('hidden');
            }, 2500);
        } else {
            const errorMsg = (res && res.data && res.data.message)
                ? res.data.message
                : 'Terjadi kesalahan saat mengirim ulasan.';
            showReviewAlert(alertBox, 'error', '', errorMsg);
        }
    })
    .catch(err => {
        console.error('Review submit error:', err);
        setSubmitButtonLoading(submitBtn, false);
        showReviewAlert(alertBox, 'error', '', 'Gagal terhubung ke server. Silakan coba lagi.');
    });

    return false;
}

function updateGallery() {
    const mainImageElement = document.getElementById('main-image');
    const thumbnails = document.querySelectorAll('#thumbnails .thumbnail');

    if (mainImageElement && currentImages.length > 0) {
        mainImageElement.src = currentImages[currentImageIndex].src;
        mainImageElement.alt = currentImages[currentImageIndex].alt;
    }

    thumbnails.forEach((thumb, index) => {
        thumb.classList.toggle('active', index === currentImageIndex);
    });
}

function changeImage(direction) {
    if (currentImages.length === 0) return;
    currentImageIndex = (currentImageIndex + direction + currentImages.length) % currentImages.length;
    updateGallery();
}

/* ============================================================================
 * BUYER EXPERIENCE SUITE:
 * 1. Credit & Installment Simulator
 * 2. Car Comparison (up to 3 units, side-by-side)
 * 3. Saved Garage (Wishlist in localStorage)
 * 4. VIP WhatsApp Concierge Quick-Chat Popover
 * ============================================================================ */

function formatRupiah(num) {
    const rounded = Math.round(Number(num) || 0);
    return 'Rp ' + rounded.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function getCarObjectFromDom(carId) {
    const el = document.querySelector(`.car-item[data-id="${CSS.escape(String(carId))}"]`);
    if (!el) return null;
    return {
        id: String(el.dataset.id || carId),
        slug: el.dataset.slug || '',
        title: el.dataset.title || '',
        brand: el.dataset.brand || '',
        category: el.dataset.categoryName || 'Premium',
        priceNum: parseInt(el.dataset.price, 10) || 500,
        priceLabel: el.dataset.priceLabel || 'Hubungi Kami',
        rating: el.dataset.rating || '5',
        tahun: el.dataset.tahun || '2023',
        trans: el.dataset.trans || 'Automatic',
        fuel: el.dataset.fuel || 'Bensin',
        mileage: el.dataset.mileage || '-',
        eff: el.dataset.eff || '-',
        image: el.dataset.image || '',
        permalink: el.dataset.permalink || '#'
    };
}

function readStoredList(storageKey) {
    try {
        const raw = localStorage.getItem(storageKey);
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
        return [];
    }
}

function writeStoredList(storageKey, list) {
    try {
        localStorage.setItem(storageKey, JSON.stringify(list));
    } catch (e) {}
}

function initCreditSimulator() {
    const carSelect     = document.getElementById('sim-car-select');
    const priceRange    = document.getElementById('sim-price-range');
    const priceInput    = document.getElementById('sim-price-input');
    const dpRange       = document.getElementById('sim-dp-range');
    const dpInput       = document.getElementById('sim-dp-input');
    const insSelect     = document.getElementById('sim-insurance-select');
    const priceDisplay  = document.getElementById('sim-price-display');
    const dpPctDisplay  = document.getElementById('sim-dp-percent-display');
    const dpInline      = document.getElementById('sim-dp-amount-inline');
    const monthlyOut    = document.getElementById('sim-monthly-output');
    const sumCar        = document.getElementById('sim-summary-car');
    const sumDp         = document.getElementById('sim-summary-dp');
    const sumPrincipal  = document.getElementById('sim-summary-principal');
    const sumTenor      = document.getElementById('sim-summary-tenor');
    const sumFees       = document.getElementById('sim-summary-fees');
    const sumTdp        = document.getElementById('sim-summary-tdp');
    const rateBadge     = document.getElementById('sim-rate-badge');
    const matrixBody    = document.getElementById('sim-tenor-matrix');
    const matrixCaption = document.getElementById('sim-matrix-caption');
    const sendWaBtn     = document.getElementById('sim-send-wa-btn');

    const TENOR_TIERS = [
        { months: 12, years: 1, rate: 4.2 },
        { months: 24, years: 2, rate: 4.8 },
        { months: 36, years: 3, rate: 5.2 },
        { months: 48, years: 4, rate: 5.6 },
        { months: 60, years: 5, rate: 6.0 }
    ];
    const ADMIN_FEE_RP = 3500000;

    let selectedTenor = 48;
    let selectedRate  = 5.6;
    let customPrice   = priceRange ? (parseInt(priceRange.value, 10) || 650000000) : 650000000;
    let customDpRp    = null;

    function formatDigitsId(num) {
        return Math.round(num || 0).toLocaleString('id-ID');
    }

    function parseDigitsId(str) {
        const clean = String(str || '').replace(/[^0-9]/g, '');
        return clean ? parseInt(clean, 10) : 0;
    }

    function getInsuranceInfo() {
        if (!insSelect) return { label: 'Kombinasi', rate: 1.4 };
        const opt = insSelect.options[insSelect.selectedIndex];
        const rate = parseFloat(opt ? opt.getAttribute('data-rate') : '1.4') || 1.4;
        const label = opt ? opt.textContent.split('(')[0].trim() : 'Kombinasi';
        return { label, rate };
    }

    function calcForTier(price, dpAmount, tier, insRate) {
        const principal     = Math.max(0, price - dpAmount);
        const totalInterest = principal * (tier.rate / 100) * tier.years;
        const monthly       = Math.round((principal + totalInterest) / tier.months);
        const insuranceYr1  = Math.round(price * (insRate / 100));
        const fees          = insuranceYr1 + ADMIN_FEE_RP;
        const tdp           = dpAmount + monthly + fees;
        return { principal, monthly, fees, tdp };
    }

    function selectTenorTier(months, rate) {
        selectedTenor = months;
        selectedRate  = rate;
        document.querySelectorAll('.sim-tenor-btn').forEach(b => {
            b.classList.toggle('is-active', parseInt(b.dataset.tenor, 10) === selectedTenor);
        });
        recalc('tenor');
    }

    function recalc(source) {
        if (!priceRange || !dpRange || !monthlyOut) return;
        const price = Math.max(100000000, Math.min(10000000000, customPrice));
        let dpAmount;
        let dpPct;

        if (source === 'dp-input' && customDpRp !== null) {
            const minDp = Math.round(price * 0.10);
            const maxDp = Math.round(price * 0.80);
            dpAmount = Math.max(minDp, Math.min(maxDp, customDpRp));
            dpPct = Math.round((dpAmount / price) * 100);
            dpRange.value = String(Math.max(15, Math.min(70, Math.round(dpPct / 5) * 5)));
        } else {
            dpPct = parseInt(dpRange.value, 10) || 25;
            dpAmount = Math.round(price * (dpPct / 100));
            customDpRp = dpAmount;
        }

        const ins = getInsuranceInfo();
        const activeTier = TENOR_TIERS.find(t => t.months === selectedTenor) || { months: selectedTenor, years: selectedTenor / 12, rate: selectedRate };
        const calc = calcForTier(price, dpAmount, activeTier, ins.rate);
        const carTitle = (carSelect && carSelect.value) ? carSelect.value : 'Unit Pilihan Anda';

        if (source !== 'price-input' && priceInput) priceInput.value = formatDigitsId(price);
        if (source !== 'dp-input' && dpInput) dpInput.value = formatDigitsId(dpAmount);
        if (priceDisplay) priceDisplay.textContent = formatRupiah(price);
        if (dpPctDisplay) dpPctDisplay.textContent = dpPct + '%';
        if (dpInline) dpInline.textContent = formatRupiah(dpAmount);
        if (monthlyOut) monthlyOut.textContent = formatRupiah(calc.monthly);
        if (sumCar) sumCar.textContent = carTitle;
        if (sumDp) sumDp.textContent = formatRupiah(dpAmount) + ' (' + dpPct + '%)';
        if (sumPrincipal) sumPrincipal.textContent = formatRupiah(calc.principal);
        if (sumTenor) sumTenor.textContent = activeTier.months + ' Bulan (' + activeTier.years + ' Tahun)';
        if (sumFees) sumFees.textContent = formatRupiah(calc.fees) + ' (' + ins.label + ')';
        if (sumTdp) sumTdp.textContent = formatRupiah(calc.tdp);
        if (rateBadge) rateBadge.textContent = 'Bunga ~' + String(activeTier.rate).replace('.', ',') + '% / thn';
        if (matrixCaption) matrixCaption.textContent = 'OTR ' + formatRupiah(price) + ' • DP ' + dpPct + '% • Asuransi ' + ins.label;

        document.querySelectorAll('.sim-dp-preset').forEach(btn => {
            btn.classList.toggle('is-active', parseInt(btn.dataset.dp, 10) === dpPct);
        });

        // Rebuild 1-5 year comparison matrix safely via createElement & textContent
        if (matrixBody) {
            matrixBody.textContent = '';
            TENOR_TIERS.forEach(tier => {
                const rowCalc = calcForTier(price, dpAmount, tier, ins.rate);
                const isSelected = tier.months === selectedTenor;

                const tr = document.createElement('tr');
                tr.className = isSelected
                    ? 'bg-[#fbf5e6] font-bold text-zinc-900 cursor-pointer transition-colors'
                    : 'hover:bg-[#faf8f5] text-zinc-700 cursor-pointer transition-colors';
                tr.setAttribute('tabindex', '0');
                tr.setAttribute('role', 'button');
                tr.setAttribute('aria-pressed', isSelected ? 'true' : 'false');
                tr.addEventListener('click', () => selectTenorTier(tier.months, tier.rate));
                tr.addEventListener('keydown', (ev) => {
                    if (ev.key === 'Enter' || ev.key === ' ') {
                        ev.preventDefault();
                        selectTenorTier(tier.months, tier.rate);
                    }
                });

                const tdTenor = document.createElement('td');
                tdTenor.className = 'py-3.5 px-4 whitespace-nowrap';
                tdTenor.textContent = tier.years + ' Tahun (' + tier.months + ' bln)';
                if (isSelected) {
                    const badge = document.createElement('span');
                    badge.className = 'ml-2 inline-block px-2 py-0.5 rounded-full bg-gold text-[#0f1117] text-[10px] font-extrabold uppercase tracking-wider align-middle';
                    badge.textContent = 'Dipilih';
                    tdTenor.appendChild(badge);
                }

                const tdRate = document.createElement('td');
                tdRate.className = 'py-3.5 px-4 whitespace-nowrap text-zinc-600';
                tdRate.textContent = String(tier.rate).replace('.', ',') + '%';

                const tdTdp = document.createElement('td');
                tdTdp.className = 'py-3.5 px-4 whitespace-nowrap';
                tdTdp.textContent = formatRupiah(rowCalc.tdp);

                const tdMonthly = document.createElement('td');
                tdMonthly.className = isSelected
                    ? 'py-3.5 px-4 text-right whitespace-nowrap text-gold font-extrabold text-sm sm:text-base'
                    : 'py-3.5 px-4 text-right whitespace-nowrap font-bold text-zinc-900';
                tdMonthly.textContent = formatRupiah(rowCalc.monthly) + ' / bln';

                tr.appendChild(tdTenor);
                tr.appendChild(tdRate);
                tr.appendChild(tdTdp);
                tr.appendChild(tdMonthly);
                matrixBody.appendChild(tr);
            });
        }
    }

    // Jump from car card calculator icon into credit simulator (works on homepage, archive & single pages)
    document.addEventListener('click', (e) => {
        const jumpBtn = e.target.closest('.ae-sim-jump-btn');
        if (!jumpBtn) return;
        const simSection = document.getElementById('simulasi-kredit');
        const title = jumpBtn.getAttribute('data-title') || '';
        const priceMillions = parseInt(jumpBtn.getAttribute('data-price-m') || '650', 10);

        if (simSection && priceRange) {
            if (carSelect && title) {
                for (let i = 0; i < carSelect.options.length; i++) {
                    if (carSelect.options[i].value === title) {
                        carSelect.selectedIndex = i;
                        break;
                    }
                }
            }
            if (priceMillions > 0) {
                customPrice = Math.max(150000000, Math.min(5000000000, priceMillions * 1000000));
                priceRange.value = String(customPrice);
            }
            recalc('jump');
            simSection.scrollIntoView({ behavior: 'smooth' });
        } else {
            const params = new URLSearchParams();
            if (title) params.set('sim_car', title);
            if (priceMillions > 0) params.set('sim_price', String(priceMillions));
            window.location.href = (window.location.origin || '') + '/?' + params.toString() + '#simulasi-kredit';
        }
    });

    if (!priceRange || !dpRange || !monthlyOut) return;

    if (carSelect) {
        carSelect.addEventListener('change', () => {
            const opt = carSelect.options[carSelect.selectedIndex];
            const optPrice = opt ? parseInt(opt.getAttribute('data-price') || '0', 10) : 0;
            if (optPrice >= 150000000) {
                customPrice = Math.min(5000000000, optPrice);
                priceRange.value = String(customPrice);
            }
            recalc('car');
        });
    }

    priceRange.addEventListener('input', () => {
        customPrice = parseInt(priceRange.value, 10) || 650000000;
        recalc('price-range');
    });

    if (priceInput) {
        priceInput.addEventListener('input', () => {
            const val = parseDigitsId(priceInput.value);
            if (val >= 100000000) {
                customPrice = Math.min(10000000000, val);
                priceRange.value = String(Math.max(150000000, Math.min(5000000000, customPrice)));
                recalc('price-input');
            }
        });
        priceInput.addEventListener('blur', () => {
            priceInput.value = formatDigitsId(customPrice);
        });
    }

    dpRange.addEventListener('input', () => recalc('dp-range'));

    if (dpInput) {
        dpInput.addEventListener('input', () => {
            const val = parseDigitsId(dpInput.value);
            if (val > 0) {
                customDpRp = val;
                recalc('dp-input');
            }
        });
        dpInput.addEventListener('blur', () => {
            if (customDpRp !== null) dpInput.value = formatDigitsId(customDpRp);
        });
    }

    if (insSelect) {
        insSelect.addEventListener('change', () => recalc('insurance'));
    }

    document.querySelectorAll('.sim-dp-preset').forEach(btn => {
        btn.addEventListener('click', () => {
            dpRange.value = btn.dataset.dp || '25';
            recalc('dp-preset');
        });
    });

    document.querySelectorAll('.sim-tenor-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            selectTenorTier(parseInt(btn.dataset.tenor, 10) || 48, parseFloat(btn.dataset.rate) || 5.6);
        });
    });

    if (sendWaBtn) {
        sendWaBtn.addEventListener('click', () => {
            const brandName = getDealerBrandName();
            const waNum     = getDealerWhatsappNumber();
            const msg = `Halo Konsultan VIP ${brandName}, saya ingin mengajukan simulasi kredit berikut:\n- Unit: ${sumCar ? sumCar.textContent : 'Pilihan Showroom'}\n- Harga OTR: ${priceDisplay ? priceDisplay.textContent : ''}\n- Uang Muka (DP Murni): ${sumDp ? sumDp.textContent : ''}\n- Total Bayar Pertama (TDP): ${sumTdp ? sumTdp.textContent : ''}\n- Tenor: ${sumTenor ? sumTenor.textContent : ''}\n- Estimasi Angsuran: ${monthlyOut ? monthlyOut.textContent : ''}/bulan\n\nMohon info penawaran terbaik & syarat pengajuannya. Terima kasih!`;
            window.open('https://api.whatsapp.com/send?phone=' + waNum + '&text=' + encodeURIComponent(msg), '_blank', 'noopener,noreferrer');
        });
    }

    // Auto-select car/price when navigated from single car or archive page (?sim_car=...&sim_price=...)
    try {
        const urlParams = new URLSearchParams(window.location.search);
        const paramCar = urlParams.get('sim_car');
        const paramPrice = parseInt(urlParams.get('sim_price') || '0', 10);
        if (carSelect && paramCar) {
            for (let i = 0; i < carSelect.options.length; i++) {
                if (carSelect.options[i].value.toLowerCase() === paramCar.toLowerCase()) {
                    carSelect.selectedIndex = i;
                    break;
                }
            }
        }
        if (paramPrice > 0) {
            customPrice = Math.max(150000000, Math.min(5000000000, paramPrice * 1000000));
            priceRange.value = String(customPrice);
        }
    } catch (e) {}

    recalc('init');
}

function initCompareAndWishlist() {
    const COMPARE_KEY  = 'autoelite_compare_list';
    const WISHLIST_KEY = 'autoelite_wishlist_items';

    let compareList  = readStoredList(COMPARE_KEY);
    let wishlistList = readStoredList(WISHLIST_KEY);

    const dockEl         = document.getElementById('ae-compare-dock');
    const dockSlotsEl    = document.getElementById('ae-compare-dock-slots');
    const compareCountEl = document.getElementById('ae-compare-count');
    const openCompareBtn = document.getElementById('ae-open-compare-modal');
    const clearCompareBtn= document.getElementById('ae-clear-compare-btn');
    const compareModal   = document.getElementById('ae-compare-modal');
    const closeCompareBtn= document.getElementById('ae-close-compare-modal');
    const compareWrap    = document.getElementById('ae-compare-table-wrap');

    const navWishBtn     = document.getElementById('ae-open-wishlist-btn');
    const navWishCount   = document.getElementById('ae-nav-wishlist-count');
    const wishBackdrop   = document.getElementById('ae-wishlist-backdrop');
    const wishDrawer     = document.getElementById('ae-wishlist-drawer');
    const closeWishBtn   = document.getElementById('ae-close-wishlist');
    const wishListEl     = document.getElementById('ae-wishlist-list');
    const wishFooterEl   = document.getElementById('ae-wishlist-footer');
    const wishSendWaBtn  = document.getElementById('ae-wishlist-send-wa');
    const wishCompareAll = document.getElementById('ae-wishlist-compare-all');

    function syncCardButtons() {
        const cmpIds  = new Set(compareList.map(c => String(c.id)));
        const wishIds = new Set(wishlistList.map(c => String(c.id)));

        document.querySelectorAll('.ae-compare-btn').forEach(btn => {
            const id = String(btn.getAttribute('data-car-id') || '');
            const active = cmpIds.has(id);
            btn.classList.toggle('is-selected', active);
            btn.setAttribute('aria-pressed', active ? 'true' : 'false');
            const lbl = btn.querySelector('.ae-compare-btn-label');
            if (lbl) lbl.textContent = active ? 'Dibandingkan' : 'Bandingkan';
        });

        document.querySelectorAll('.ae-wishlist-btn').forEach(btn => {
            const id = String(btn.getAttribute('data-car-id') || '');
            const saved = wishIds.has(id);
            btn.classList.toggle('is-saved', saved);
            btn.setAttribute('aria-pressed', saved ? 'true' : 'false');
            const icon = btn.querySelector('i');
            if (icon) icon.className = saved ? 'fas fa-heart text-sm' : 'far fa-heart text-sm';
        });

        if (navWishCount) {
            navWishCount.textContent = String(wishlistList.length);
            navWishCount.classList.toggle('hidden', wishlistList.length === 0);
        }
    }

    function renderCompareDock() {
        if (!dockEl || !dockSlotsEl) return;
        dockSlotsEl.textContent = '';
        if (compareCountEl) compareCountEl.textContent = String(compareList.length);

        if (compareList.length === 0) {
            dockEl.classList.add('hidden');
            const btt = document.getElementById('ae-back-to-top');
            if (btt) btt.classList.remove('has-compare-dock');
            return;
        }
        dockEl.classList.remove('hidden');
        const btt = document.getElementById('ae-back-to-top');
        if (btt) btt.classList.add('has-compare-dock');

        compareList.forEach(car => {
            const chip = document.createElement('div');
            chip.className = 'ae-compare-slot-chip';

            if (car.image) {
                const img = document.createElement('img');
                img.src = car.image;
                img.alt = car.title;
                chip.appendChild(img);
            }
            const name = document.createElement('span');
            name.textContent = car.title.length > 18 ? car.title.slice(0, 18) + '…' : car.title;
            chip.appendChild(name);

            const rm = document.createElement('button');
            rm.type = 'button';
            rm.className = 'ae-compare-slot-remove';
            rm.setAttribute('aria-label', 'Hapus ' + car.title + ' dari perbandingan');
            rm.textContent = '×';
            rm.addEventListener('click', () => {
                compareList = compareList.filter(c => String(c.id) !== String(car.id));
                writeStoredList(COMPARE_KEY, compareList);
                syncCardButtons();
                renderCompareDock();
            });
            chip.appendChild(rm);
            dockSlotsEl.appendChild(chip);
        });
    }

    function openCompareModal() {
        if (!compareModal || !compareWrap) return;
        compareWrap.textContent = '';

        if (compareList.length < 1) {
            const p = document.createElement('p');
            p.className = 'text-center text-zinc-500 py-10';
            p.textContent = 'Pilih minimal 2 unit mobil pada katalog untuk mulai membandingkan spesifikasi.';
            compareWrap.appendChild(p);
        } else {
            const lowestPrice = Math.min.apply(null, compareList.map(c => c.priceNum || 99999));

            const table = document.createElement('table');
            table.className = 'w-full text-left border-collapse min-w-[600px]';

            // Header Row with Car Photos & Names
            const thead = document.createElement('thead');
            const headTr = document.createElement('tr');
            const cornerTh = document.createElement('th');
            cornerTh.className = 'p-3 text-xs uppercase tracking-wider text-zinc-500 border-b border-[#e7e1d7] w-40 align-bottom';
            cornerTh.textContent = 'Spesifikasi';
            headTr.appendChild(cornerTh);

            compareList.forEach(car => {
                const th = document.createElement('th');
                th.className = 'p-3 border-b border-[#e7e1d7] align-top';

                const img = document.createElement('img');
                img.src = car.image;
                img.alt = car.title;
                img.className = 'w-full h-32 object-cover rounded-xl mb-3 ae-img-outline';
                th.appendChild(img);

                const title = document.createElement('div');
                title.className = 'heading-font text-base font-bold text-zinc-900 mb-1';
                title.textContent = car.title;
                th.appendChild(title);

                if (compareList.length > 1 && car.priceNum === lowestPrice) {
                    const badge = document.createElement('span');
                    badge.className = 'inline-block text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#ecfdf5] text-[#047857] border border-[#a7f3d0] mb-1';
                    badge.textContent = 'Harga Terbaik';
                    th.appendChild(badge);
                }

                headTr.appendChild(th);
            });
            thead.appendChild(headTr);
            table.appendChild(thead);

            const rows = [
                ['Harga OTR', c => c.priceLabel, true],
                ['Kategori', c => c.category, false],
                ['Merek', c => (c.brand || '-').toUpperCase(), false],
                ['Tahun', c => c.tahun, false],
                ['Transmisi', c => c.trans, false],
                ['Bahan Bakar', c => c.fuel, false],
                ['Jarak Tempuh', c => c.mileage, false],
                ['Efisiensi BBM', c => c.eff, false],
                ['Rating', c => c.rating + ' / 5 ★', false]
            ];

            const tbody = document.createElement('tbody');
            rows.forEach((rowDef, idx) => {
                const tr = document.createElement('tr');
                tr.className = idx % 2 === 0 ? 'bg-[#faf8f5]' : 'bg-white';

                const tdLabel = document.createElement('td');
                tdLabel.className = 'p-3.5 text-xs font-bold uppercase tracking-wider text-zinc-600 border-b border-[#efe9df]';
                tdLabel.textContent = rowDef[0];
                tr.appendChild(tdLabel);

                compareList.forEach(car => {
                    const td = document.createElement('td');
                    td.className = 'p-3.5 text-sm border-b border-[#efe9df] tabular-nums ' + (rowDef[2] ? 'font-extrabold text-gold text-base' : 'font-medium text-zinc-800');
                    td.textContent = rowDef[1](car);
                    tr.appendChild(td);
                });
                tbody.appendChild(tr);
            });

            // Action row
            const actTr = document.createElement('tr');
            const actLbl = document.createElement('td');
            actLbl.className = 'p-3.5 text-xs font-bold uppercase tracking-wider text-zinc-600';
            actLbl.textContent = 'Aksi Cepat';
            actTr.appendChild(actLbl);

            compareList.forEach(car => {
                const td = document.createElement('td');
                td.className = 'p-3.5 space-y-2';

                const tdBtn = document.createElement('button');
                tdBtn.type = 'button';
                tdBtn.className = 'btn-primary-custom w-full py-2.5 px-3 rounded-xl text-xs font-bold cursor-pointer';
                tdBtn.textContent = 'Booking Test Drive';
                tdBtn.addEventListener('click', () => {
                    closeCompareModal();
                    openTestDriveModal(car.title);
                });

                const waBtn = document.createElement('button');
                waBtn.type = 'button';
                waBtn.className = 'ae-wa-cta-btn w-full py-2.5 px-3 rounded-xl text-xs font-bold cursor-pointer';
                waBtn.textContent = 'Tanya via WhatsApp';
                waBtn.addEventListener('click', () => {
                    const waNum = getDealerWhatsappNumber();
                    const msg = `Halo ${getDealerBrandName()}, saya sedang membandingkan unit dan tertarik dengan ${car.title} (${car.priceLabel}). Boleh minta penawaran terbaiknya?`;
                    window.open('https://api.whatsapp.com/send?phone=' + waNum + '&text=' + encodeURIComponent(msg), '_blank', 'noopener,noreferrer');
                });

                td.appendChild(tdBtn);
                td.appendChild(waBtn);
                actTr.appendChild(td);
            });
            tbody.appendChild(actTr);
            table.appendChild(tbody);
            compareWrap.appendChild(table);
        }

        compareModal.classList.remove('hidden');
        compareModal.classList.add('flex');
        compareModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
    }

    function closeCompareModal() {
        if (!compareModal) return;
        compareModal.classList.add('hidden');
        compareModal.classList.remove('flex');
        compareModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
    }

    function renderWishlistDrawer() {
        if (!wishListEl) return;
        wishListEl.textContent = '';

        if (wishlistList.length === 0) {
            if (wishFooterEl) wishFooterEl.classList.add('hidden');
            const empty = document.createElement('div');
            empty.className = 'text-center py-14 px-4';
            const icon = document.createElement('i');
            icon.className = 'far fa-heart text-4xl text-zinc-300 mb-3';
            icon.setAttribute('aria-hidden', 'true');
            const title = document.createElement('p');
            title.className = 'font-bold text-zinc-800 mb-1';
            title.textContent = 'Garasi Favorit masih kosong';
            const sub = document.createElement('p');
            sub.className = 'text-xs text-zinc-500';
            sub.textContent = 'Klik ikon hati pada kartu mobil mana saja untuk menyimpannya di sini.';
            empty.appendChild(icon);
            empty.appendChild(title);
            empty.appendChild(sub);
            wishListEl.appendChild(empty);
            return;
        }

        if (wishFooterEl) wishFooterEl.classList.remove('hidden');

        wishlistList.forEach(car => {
            const card = document.createElement('div');
            card.className = 'flex items-center gap-3 p-3 rounded-2xl bg-[#faf8f5] border border-[#e7e1d7]';

            const img = document.createElement('img');
            img.src = car.image;
            img.alt = car.title;
            img.className = 'w-20 h-16 object-cover rounded-xl shrink-0 ae-img-outline';
            card.appendChild(img);

            const info = document.createElement('div');
            info.className = 'flex-1 min-w-0';

            const link = document.createElement('a');
            link.href = car.permalink || '#';
            link.className = 'font-bold text-sm text-zinc-900 hover:text-gold block truncate';
            link.textContent = car.title;
            info.appendChild(link);

            const price = document.createElement('div');
            price.className = 'text-xs font-extrabold text-gold tabular-nums mt-0.5';
            price.textContent = car.priceLabel;
            info.appendChild(price);

            const meta = document.createElement('div');
            meta.className = 'text-[11px] text-zinc-500 mt-0.5';
            meta.textContent = [car.tahun, car.trans, car.fuel].filter(Boolean).join(' • ');
            info.appendChild(meta);

            card.appendChild(info);

            const rmBtn = document.createElement('button');
            rmBtn.type = 'button';
            rmBtn.className = 'w-8 h-8 rounded-lg text-zinc-400 hover:text-red-600 hover:bg-red-50 flex items-center justify-center shrink-0 cursor-pointer';
            rmBtn.setAttribute('aria-label', 'Hapus ' + car.title + ' dari favorit');
            const trash = document.createElement('i');
            trash.className = 'fas fa-trash-alt text-xs';
            trash.setAttribute('aria-hidden', 'true');
            rmBtn.appendChild(trash);
            rmBtn.addEventListener('click', () => {
                wishlistList = wishlistList.filter(c => String(c.id) !== String(car.id));
                writeStoredList(WISHLIST_KEY, wishlistList);
                syncCardButtons();
                renderWishlistDrawer();
            });
            card.appendChild(rmBtn);
            wishListEl.appendChild(card);
        });
    }

    function setWishlistOpen(open) {
        if (!wishDrawer || !wishBackdrop) return;
        if (open) renderWishlistDrawer();
        wishDrawer.classList.toggle('hidden', !open);
        wishBackdrop.classList.toggle('hidden', !open);
        wishDrawer.setAttribute('aria-hidden', open ? 'false' : 'true');
        document.body.style.overflow = open ? 'hidden' : '';
    }

    document.addEventListener('click', (e) => {
        const cmpBtn = e.target.closest('.ae-compare-btn');
        if (cmpBtn) {
            e.preventDefault();
            const id = String(cmpBtn.getAttribute('data-car-id') || '');
            const exists = compareList.some(c => String(c.id) === id);
            if (exists) {
                compareList = compareList.filter(c => String(c.id) !== id);
            } else {
                if (compareList.length >= 3) {
                    alert('Maksimal 3 unit mobil dapat dibandingkan bersamaan. Hapus salah satu unit di bar bawah terlebih dahulu.');
                    return;
                }
                const obj = getCarObjectFromDom(id);
                if (obj) compareList.push(obj);
            }
            writeStoredList(COMPARE_KEY, compareList);
            syncCardButtons();
            renderCompareDock();
            return;
        }

        const wishBtn = e.target.closest('.ae-wishlist-btn');
        if (wishBtn) {
            e.preventDefault();
            const id = String(wishBtn.getAttribute('data-car-id') || '');
            const exists = wishlistList.some(c => String(c.id) === id);
            if (exists) {
                wishlistList = wishlistList.filter(c => String(c.id) !== id);
            } else {
                const obj = getCarObjectFromDom(id);
                if (obj) wishlistList.push(obj);
            }
            writeStoredList(WISHLIST_KEY, wishlistList);
            syncCardButtons();
            renderWishlistDrawer();
        }
    });

    if (openCompareBtn) openCompareBtn.addEventListener('click', openCompareModal);
    if (closeCompareBtn) closeCompareBtn.addEventListener('click', closeCompareModal);
    if (compareModal) {
        compareModal.addEventListener('click', (e) => {
            if (e.target === compareModal) closeCompareModal();
        });
    }
    if (clearCompareBtn) {
        clearCompareBtn.addEventListener('click', () => {
            compareList = [];
            writeStoredList(COMPARE_KEY, compareList);
            syncCardButtons();
            renderCompareDock();
        });
    }

    if (navWishBtn) navWishBtn.addEventListener('click', () => setWishlistOpen(true));
    if (closeWishBtn) closeWishBtn.addEventListener('click', () => setWishlistOpen(false));
    if (wishBackdrop) wishBackdrop.addEventListener('click', () => setWishlistOpen(false));

    if (wishSendWaBtn) {
        wishSendWaBtn.addEventListener('click', () => {
            if (wishlistList.length === 0) return;
            const lines = wishlistList.map((c, idx) => `${idx + 1}. ${c.title} (${c.priceLabel})`);
            const msg = `Halo Konsultan VIP ${getDealerBrandName()}, saya tertarik dengan unit favorit berikut:\n${lines.join('\n')}\n\nBoleh minta informasi ketersediaan & penawaran terbaiknya?`;
            window.open('https://api.whatsapp.com/send?phone=' + getDealerWhatsappNumber() + '&text=' + encodeURIComponent(msg), '_blank', 'noopener,noreferrer');
        });
    }

    if (wishCompareAll) {
        wishCompareAll.addEventListener('click', () => {
            compareList = wishlistList.slice(0, 3);
            writeStoredList(COMPARE_KEY, compareList);
            syncCardButtons();
            renderCompareDock();
            setWishlistOpen(false);
            openCompareModal();
        });
    }

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeCompareModal();
            setWishlistOpen(false);
        }
    });

    document.addEventListener('autoelite:cards-updated', syncCardButtons);

    if (compareList.length > 0 || wishlistList.length > 0) {
        syncCardButtons();
        renderCompareDock();
    }
}

function initVipWhatsappConcierge() {
    const root      = document.getElementById('ae-wa-concierge');
    const fabBtn    = document.getElementById('floating-wa');
    const panel     = document.getElementById('ae-wa-panel');
    const closeBtn  = document.getElementById('ae-wa-panel-close');
    const quickForm = document.getElementById('ae-wa-quick-form');
    const quickIn   = document.getElementById('ae-wa-quick-input');

    if (!root || !fabBtn || !panel) return;

    function getWaNum() {
        const attr = (root.getAttribute('data-wa-number') || '').replace(/[^0-9]/g, '');
        return attr || getDealerWhatsappNumber();
    }

    function openWaMessage(message) {
        const url = 'https://api.whatsapp.com/send?phone=' + getWaNum() + '&text=' + encodeURIComponent(message);
        window.open(url, '_blank', 'noopener,noreferrer');
    }

    function setOpen(open) {
        panel.classList.toggle('hidden', !open);
        panel.setAttribute('aria-hidden', open ? 'false' : 'true');
        fabBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        const btt = document.getElementById('ae-back-to-top');
        if (btt) btt.classList.toggle('is-suppressed', open);
        if (open && quickIn) {
            setTimeout(() => quickIn.focus(), 80);
        }
    }

    fabBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        setOpen(panel.classList.contains('hidden'));
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            setOpen(false);
        });
    }

    document.addEventListener('click', (e) => {
        if (!panel.classList.contains('hidden') && !root.contains(e.target)) {
            setOpen(false);
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !panel.classList.contains('hidden')) {
            setOpen(false);
        }
    });

    root.querySelectorAll('.ae-wa-topic-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const msg = btn.getAttribute('data-msg') || ('Halo ' + getDealerBrandName() + ', saya ingin konsultasi unit mobil.');
            openWaMessage(msg);
        });
    });

    if (quickForm && quickIn) {
        quickForm.addEventListener('submit', (e) => {
            e.preventDefault();
            const txt = quickIn.value.trim();
            if (!txt) {
                quickIn.focus();
                return;
            }
            openWaMessage(txt);
            quickIn.value = '';
        });
    }
}

function initLazyMapFacade() {
    const loadBtn = document.getElementById('ae-load-map-btn');
    const container = document.querySelector('.location-maps-iframe-container');
    if (!loadBtn || !container) return;

    loadBtn.addEventListener('click', () => {
        const src = container.getAttribute('data-map-src') || '';
        const title = container.getAttribute('data-map-title') || 'Peta Lokasi Showroom';
        if (!src || !/^https:\/\/(maps\.google\.|www\.google\.com\/maps)/i.test(src)) return;

        const iframe = document.createElement('iframe');
        iframe.id = 'autoelite-google-map-iframe';
        iframe.title = title;
        iframe.src = src;
        iframe.className = 'w-full h-[400px] rounded-b-2xl border-0';
        iframe.setAttribute('allowfullscreen', '');
        iframe.setAttribute('loading', 'lazy');
        iframe.setAttribute('referrerpolicy', 'no-referrer-when-downgrade');

        container.textContent = '';
        container.appendChild(iframe);
    });
}

function initLiveThemeSwitcher() {
    const rootWrap = document.getElementById('live-theme-switcher');
    if (!rootWrap) return;

    const defaultPrimary = rootWrap.getAttribute('data-default-primary') || '#c8962e';
    const defaultHover   = rootWrap.getAttribute('data-default-hover') || '#a8791d';

    function parseHex(hex) {
        hex = String(hex || '#c8962e').replace('#', '').trim();
        if (hex.length === 3) {
            hex = hex.split('').map(c => c + c).join('');
        }
        if (!/^[0-9a-fA-F]{6}$/.test(hex)) return [200, 150, 46];
        return [parseInt(hex.slice(0, 2), 16), parseInt(hex.slice(2, 4), 16), parseInt(hex.slice(4, 6), 16)];
    }

    function rgbToHex(r, g, b) {
        return '#' + [r, g, b].map(v => Math.max(0, Math.min(255, Math.round(v))).toString(16).padStart(2, '0')).join('');
    }

    function relativeLuminance(hex) {
        const rgb = parseHex(hex).map(v => {
            const s = v / 255;
            return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
        });
        return 0.2126 * rgb[0] + 0.7152 * rgb[1] + 0.0722 * rgb[2];
    }

    function contrastRatio(hexA, hexB) {
        const l1 = relativeLuminance(hexA);
        const l2 = relativeLuminance(hexB);
        return (Math.max(l1, l2) + 0.05) / (Math.min(l1, l2) + 0.05);
    }

    function adjustFactor(hex, factor) {
        const rgb = parseHex(hex);
        if (factor < 0) {
            const mult = 1 + factor;
            return rgbToHex(rgb[0] * mult, rgb[1] * mult, rgb[2] * mult);
        }
        return rgbToHex(
            rgb[0] + (255 - rgb[0]) * factor,
            rgb[1] + (255 - rgb[1]) * factor,
            rgb[2] + (255 - rgb[2]) * factor
        );
    }

    function getContrastInk(bgHex) {
        return contrastRatio(bgHex, '#0f1117') >= contrastRatio(bgHex, '#ffffff') ? '#0f1117' : '#ffffff';
    }

    function getAccentOnLight(hex) {
        let c = hex;
        for (let i = 0; i < 14 && contrastRatio(c, '#ffffff') < 4.7; i++) c = adjustFactor(c, -0.10);
        return c;
    }

    function getAccentOnDark(hex) {
        let c = hex;
        for (let i = 0; i < 14 && contrastRatio(c, '#0d0f14') < 6.0; i++) c = adjustFactor(c, 0.14);
        return c;
    }

    const switcherToggle = document.getElementById('toggle-color-switcher');
    const switcherPanel  = document.getElementById('color-switcher-panel');
    const closePanelBtn  = document.getElementById('close-color-panel');
    const colorInput     = document.getElementById('floating-color-input');
    const colorHexSpan   = document.getElementById('floating-color-hex');
    const presetBtns     = document.querySelectorAll('.color-preset-btn');
    const resetBtn       = document.getElementById('reset-default-color-btn');

    function applyLiveThemeColor(colorHex, isReset) {
        const hoverHex      = isReset ? defaultHover : adjustFactor(colorHex, -0.16);
        const onPrimary     = getContrastInk(colorHex);
        const accentOnLight = getAccentOnLight(colorHex);
        const accentOnDark  = getAccentOnDark(colorHex);

        const root = document.documentElement;
        root.classList.add('ae-theme-switching');
        root.style.setProperty('--color-primary', colorHex);
        root.style.setProperty('--color-primary-hover', hoverHex);
        root.style.setProperty('--color-on-primary', onPrimary);
        root.style.setProperty('--color-accent-on-light', accentOnLight);
        root.style.setProperty('--color-accent-on-dark', accentOnDark);
        root.style.setProperty('--color-text-accent', accentOnLight);
        root.style.setProperty('--bs-gold', colorHex);
        root.style.setProperty('--bs-dark-gold', hoverHex);
        root.style.setProperty('--accent', colorHex);
        root.style.setProperty('--accent-dark', hoverHex);
        requestAnimationFrame(() => root.classList.remove('ae-theme-switching'));

        if (colorInput) colorInput.value = colorHex;
        if (colorHexSpan) {
            colorHexSpan.textContent = colorHex.toLowerCase();
            colorHexSpan.style.color = accentOnDark;
        }
        if (switcherToggle) switcherToggle.style.color = accentOnDark;

        presetBtns.forEach(btn => {
            const match = (btn.getAttribute('data-color') || '').toLowerCase() === colorHex.toLowerCase();
            btn.classList.toggle('border-white', match);
            btn.classList.toggle('scale-110', match);
            btn.classList.toggle('border-transparent', !match);
        });

        try {
            if (!isReset) {
                localStorage.setItem('autoelite_live_theme_color', colorHex);
            } else {
                localStorage.removeItem('autoelite_live_theme_color');
                localStorage.removeItem('autoelite-theme');
                localStorage.removeItem('site-theme');
            }
        } catch (e) {}
    }

    function setPanelOpen(open) {
        if (!switcherPanel || !switcherToggle) return;
        switcherPanel.classList.toggle('hidden', !open);
        switcherToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    if (switcherToggle && switcherPanel) {
        switcherToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            setPanelOpen(switcherPanel.classList.contains('hidden'));
        });
    }
    if (closePanelBtn) {
        closePanelBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            setPanelOpen(false);
        });
    }
    document.addEventListener('click', (e) => {
        if (switcherPanel && switcherToggle && !switcherPanel.contains(e.target) && !switcherToggle.contains(e.target)) {
            setPanelOpen(false);
        }
    });
    if (colorInput) {
        colorInput.addEventListener('input', (e) => applyLiveThemeColor(e.target.value, false));
        colorInput.addEventListener('change', (e) => applyLiveThemeColor(e.target.value, false));
    }
    presetBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            applyLiveThemeColor(btn.getAttribute('data-color'), false);
        });
    });
    if (resetBtn) {
        resetBtn.addEventListener('click', (e) => {
            e.preventDefault();
            applyLiveThemeColor(defaultPrimary, true);
        });
    }

    window.__aeApplyLiveColor = applyLiveThemeColor;

    try {
        const savedLiveColor = localStorage.getItem('autoelite_live_theme_color');
        if (savedLiveColor) {
            applyLiveThemeColor(savedLiveColor, false);
        } else if (switcherToggle) {
            switcherToggle.style.color = getAccentOnDark(defaultPrimary);
        }
    } catch (e) {}

    initAiStudioLiveBridge();
}

function animateStatCounter(el) {
    if (!el || el.dataset.counted === '1') return;
    el.dataset.counted = '1';
    const raw = (el.textContent || '').trim();
    const match = raw.match(/^([\d,\.]+)(.*)$/);
    if (!match) return;
    const numStr = match[1];
    const suffix = match[2] || '';
    const hasComma = numStr.includes(',');
    const target = parseInt(numStr.replace(/[,\.]/g, ''), 10);
    if (!target || target <= 1) return;

    const duration = 900;
    const start = performance.now();
    function tick(now) {
        const t = Math.min(1, (now - start) / duration);
        const eased = 1 - Math.pow(1 - t, 3);
        const val = Math.round(target * eased);
        el.textContent = (hasComma ? val.toLocaleString('en-US') : String(val)) + suffix;
        if (t < 1) requestAnimationFrame(tick);
        else el.textContent = raw;
    }
    requestAnimationFrame(tick);
}

function initSmoothMotionAndReveal() {
    const prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const progressEl = document.getElementById('ae-scroll-progress');
    const headerEl   = document.getElementById('site-header');
    const bttBtn     = document.getElementById('ae-back-to-top');
    const bttBar     = document.getElementById('ae-btt-bar');

    let revealArmed = false;
    let revealObserver = null;
    const pendingRevealSet = new Set();

    function revealNode(node) {
        if (!node || !pendingRevealSet.has(node)) return;
        pendingRevealSet.delete(node);
        node.classList.remove('ae-reveal-pending');
        node.classList.add('ae-revealed');
        const counter = node.querySelector && node.querySelector('[data-countup]');
        if (counter) animateStatCounter(counter);
        if (node.hasAttribute('data-countup')) animateStatCounter(node);
        if (revealObserver) revealObserver.unobserve(node);
    }

    // Sweep any pending nodes already inside or above the viewport (handles rapid scroll jumps & hash anchors)
    function sweepVisibleReveals() {
        if (pendingRevealSet.size === 0) return;
        const thresholdY = window.innerHeight * 0.96;
        const ready = [];
        pendingRevealSet.forEach(node => {
            if (node.getBoundingClientRect().top <= thresholdY) {
                ready.push(node);
            }
        });
        ready.forEach(revealNode);
    }

    // 1. GPU-composited scroll progress bar, Back-to-Top button & sticky header depth
    let scrollTicking = false;
    function onScrollUpdate() {
        scrollTicking = false;
        const y = window.scrollY || window.pageYOffset || 0;
        const docH = Math.max(1, document.documentElement.scrollHeight - window.innerHeight);
        const ratio = Math.max(0, Math.min(1, y / docH));
        if (headerEl) {
            headerEl.classList.toggle('is-scrolled', y > 24);
        }
        if (progressEl && !prefersReduced) {
            progressEl.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
        }
        if (bttBtn) {
            const showBtt = y > 260;
            const wasShown = bttBtn.classList.contains('is-visible');
            if (showBtt !== wasShown) {
                bttBtn.classList.toggle('is-visible', showBtt);
                bttBtn.setAttribute('aria-hidden', showBtt ? 'false' : 'true');
                bttBtn.tabIndex = showBtt ? 0 : -1;
            }
            if (bttBar) {
                bttBar.style.transform = 'scaleX(' + ratio.toFixed(4) + ')';
            }
        }
        sweepVisibleReveals();
    }
    window.addEventListener('scroll', () => {
        if (!scrollTicking) {
            scrollTicking = true;
            requestAnimationFrame(onScrollUpdate);
        }
    }, { passive: true });

    if (bttBtn) {
        bttBtn.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: prefersReduced ? 'auto' : 'smooth' });
        });
    }

    if (prefersReduced || typeof IntersectionObserver === 'undefined') {
        return;
    }

    // 2. Arm staggered upward scroll reveal on first user scroll/wheel/touch (0ms TBT during initial load!)
    function armScrollReveals() {
        if (revealArmed) return;
        revealArmed = true;

        const viewportCutoff = window.innerHeight * 0.98;
        const pendingNodes = [];

        document.querySelectorAll('[data-reveal]').forEach(el => {
            if (el.getBoundingClientRect().top > viewportCutoff) {
                pendingNodes.push({ el, delay: 0 });
            }
        });

        document.querySelectorAll('[data-stagger]').forEach(group => {
            const step = parseInt(group.getAttribute('data-stagger') || '85', 10) || 85;
            Array.from(group.children).forEach((child, idx) => {
                if (child.getBoundingClientRect().top > viewportCutoff) {
                    pendingNodes.push({ el: child, delay: Math.min(idx * step, 420) });
                }
            });
        });

        if (pendingNodes.length === 0) return;

        pendingNodes.forEach(({ el, delay }) => {
            if (delay > 0) el.style.setProperty('--ae-delay', delay + 'ms');
            el.classList.add('ae-reveal-pending');
            pendingRevealSet.add(el);
        });

        revealObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting && entry.boundingClientRect.top >= window.innerHeight) return;
                revealNode(entry.target);
            });
        }, { threshold: 0.06, rootMargin: '0px 0px -24px 0px' });

        pendingNodes.forEach(({ el }) => revealObserver.observe(el));
    }

    ['wheel', 'touchstart', 'scroll', 'keydown'].forEach(evt => {
        window.addEventListener(evt, armScrollReveals, { once: true, passive: true });
    });
}

function initDynamicShowroomMeta() {
    const statusText = document.getElementById('ae-hero-live-text');
    const statusDot  = document.getElementById('ae-hero-live-dot');
    const totalEl    = document.getElementById('ae-live-total-cars');
    if (!statusText && !totalEl) return;

    fetch(getRestApiBase() + 'showroom-meta', {
        method: 'GET',
        headers: { 'Accept': 'application/json' }
    })
    .then(r => (r.ok ? r.json() : null))
    .then(meta => {
        if (!meta) return;
        if (statusText && meta.status_label) {
            const unitSuffix = meta.total_cars ? ` • ${meta.total_cars} Unit Ready` : '';
            statusText.textContent = `${meta.status_label} (${meta.time_wib || 'WIB'})${unitSuffix}`;
        }
        if (statusDot) {
            statusDot.classList.toggle('is-closed', !meta.is_open_now);
        }
        if (totalEl && typeof meta.total_cars === 'number' && meta.total_cars > 0) {
            totalEl.textContent = String(meta.total_cars);
        }
    })
    .catch(() => {});
}

function initSingleCarInteractiveDetail() {
    const tabRoot = document.getElementById('ae-single-detail-tabs');
    if (!tabRoot) return;

    const tabBtns   = tabRoot.querySelectorAll('[data-detail-tab]');
    const tabPanels = tabRoot.querySelectorAll('.ae-tab-panel');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const key = btn.getAttribute('data-detail-tab');
            tabBtns.forEach(b => {
                const active = b === btn;
                b.classList.toggle('is-active', active);
                b.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            tabPanels.forEach(p => {
                p.classList.toggle('hidden', p.id !== 'ae-tab-' + key);
            });
        });
    });

    const creditPanel = document.getElementById('ae-tab-credit');
    const dpSelect    = document.getElementById('single-sim-dp');
    const tenorSelect = document.getElementById('single-sim-tenor');
    const monthlyEl   = document.getElementById('single-sim-monthly');
    const dpRpEl      = document.getElementById('single-sim-dp-rp');
    const waBtn       = document.getElementById('single-sim-wa');

    if (creditPanel && dpSelect && tenorSelect && monthlyEl) {
        const unitTitle = creditPanel.getAttribute('data-unit-title') || 'Unit AutoElite';
        const priceM    = parseInt(creditPanel.getAttribute('data-unit-price-m') || '650', 10) || 650;
        const priceRp   = priceM * 1000000;

        function calcSingle() {
            const dpPct   = parseInt(dpSelect.value, 10) || 25;
            const tenor   = parseInt(tenorSelect.value, 10) || 48;
            const selOpt  = tenorSelect.options[tenorSelect.selectedIndex];
            const rate    = parseFloat(selOpt ? selOpt.getAttribute('data-rate') : '5.6') || 5.6;
            const dpAmt   = Math.round(priceRp * (dpPct / 100));
            const princ   = Math.max(0, priceRp - dpAmt);
            const monthly = Math.round((princ + princ * (rate / 100) * (tenor / 12)) / tenor);
            monthlyEl.textContent = formatRupiah(monthly);
            if (dpRpEl) dpRpEl.textContent = 'DP ' + dpPct + '%: ' + formatRupiah(dpAmt) + ' • Tenor ' + tenor + ' bln';
        }

        dpSelect.addEventListener('change', calcSingle);
        tenorSelect.addEventListener('change', calcSingle);
        calcSingle();

        if (waBtn) {
            waBtn.addEventListener('click', () => {
                const msg = `Halo Konsultan VIP ${getDealerBrandName()}, saya tertarik simulasi kredit untuk ${unitTitle}:\n- Harga: ${formatRupiah(priceRp)}\n- ${dpRpEl ? dpRpEl.textContent : ''}\n- Estimasi Cicilan: ${monthlyEl.textContent}/bulan\n\nMohon info penawaran terbaiknya.`;
                window.open('https://api.whatsapp.com/send?phone=' + getDealerWhatsappNumber() + '&text=' + encodeURIComponent(msg), '_blank', 'noopener,noreferrer');
            });
        }
    }
}

function applyAiStudioOverrides(overrides) {
    if (!overrides || typeof overrides !== 'object') return;

    function setBtnLabelKeepIcon(selector, text) {
        if (!text) return;
        document.querySelectorAll(selector).forEach(el => {
            const icon = el.querySelector('i');
            el.textContent = '';
            if (icon) {
                el.appendChild(icon);
                el.appendChild(document.createTextNode(' ' + text));
            } else {
                el.textContent = text;
            }
        });
    }

    if (overrides.primary_color && /^#[0-9a-fA-F]{6}$/.test(overrides.primary_color)) {
        const hex = overrides.primary_color.toLowerCase();
        if (typeof window.__aeApplyLiveColor === 'function') {
            window.__aeApplyLiveColor(hex, false);
        } else {
            document.documentElement.style.setProperty('--color-primary', hex);
        }
    }

    if (overrides.brand_title) {
        const brand = String(overrides.brand_title).trim();
        document.querySelectorAll('.navbar-brand span, footer .heading-font').forEach(el => {
            el.textContent = brand;
        });
    }
    if (overrides.hero_title) {
        const h1 = document.querySelector('.hero-bg h1');
        if (h1) h1.textContent = overrides.hero_title;
    }
    if (overrides.hero_desc) {
        const desc = document.querySelector('.hero-desc');
        if (desc) desc.textContent = overrides.hero_desc;
    }
    if (overrides.hero_btn1_text) setBtnLabelKeepIcon('.hero-cta-btn1', overrides.hero_btn1_text);
    if (overrides.hero_btn2_text) setBtnLabelKeepIcon('.hero-cta-btn2', overrides.hero_btn2_text);
    if (overrides.header_cta_text) {
        document.querySelectorAll('.nav-header-cta-text').forEach(el => { el.textContent = overrides.header_cta_text; });
    }
    if (overrides.cta_title) {
        const el = document.querySelector('.bottom-cta-title');
        if (el) el.textContent = overrides.cta_title;
    }
    if (overrides.cta_desc) {
        const el = document.querySelector('.bottom-cta-desc');
        if (el) el.textContent = overrides.cta_desc;
    }
    if (overrides.footer_desc) {
        document.querySelectorAll('.footer-about-text').forEach(el => { el.textContent = overrides.footer_desc; });
    }
    if (overrides.dealer_address) {
        document.querySelectorAll('.footer-contact-address').forEach(el => { el.textContent = overrides.dealer_address; });
    }
    if (overrides.phone_number) {
        document.querySelectorAll('.footer-contact-phone').forEach(el => { el.textContent = overrides.phone_number; });
    }
    if (overrides.business_hours) {
        document.querySelectorAll('.footer-contact-hours').forEach(el => { el.textContent = overrides.business_hours; });
    }
    if (overrides.wa_number) {
        const wa = String(overrides.wa_number).replace(/[^0-9]/g, '');
        if (wa.length >= 9) {
            const conc = document.getElementById('ae-wa-concierge');
            if (conc) conc.setAttribute('data-wa-number', wa);
            const ctaWa = document.getElementById('btn-cta-whatsapp');
            if (ctaWa) ctaWa.href = 'https://api.whatsapp.com/send?phone=' + wa + '&text=' + encodeURIComponent('Halo, saya tertarik konsultasi unit mobil mewah.');
            document.querySelectorAll('.ae-wa-direct-link').forEach(a => {
                a.href = 'https://api.whatsapp.com/send?phone=' + wa + '&text=' + encodeURIComponent('Halo, saya tertarik konsultasi unit mobil mewah.');
            });
        }
    }
}

function initAiStudioLiveBridge() {
    try {
        const saved = localStorage.getItem('autoelite_ai_studio_overrides');
        if (saved) {
            const parsed = JSON.parse(saved);
            if (parsed && typeof parsed === 'object') {
                applyAiStudioOverrides(parsed);
            }
        }
    } catch (e) {}

    window.addEventListener('message', (event) => {
        if (event.origin !== window.location.origin) return;
        const msg = event.data;
        if (!msg || typeof msg !== 'object') return;
        if (msg.type === 'AUTOELITE_AI_PREVIEW' && msg.overrides) {
            applyAiStudioOverrides(msg.overrides);
        } else if (msg.type === 'AUTOELITE_AI_RESET') {
            try {
                localStorage.removeItem('autoelite_ai_studio_overrides');
                localStorage.removeItem('autoelite_live_theme_color');
            } catch (e) {}
            window.location.reload();
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('search-input');
    const brandFilter = document.getElementById('brand-filter');
    const priceFilter = document.getElementById('price-filter');
    const sortFilter  = document.getElementById('sort-filter');
    const loadMoreBtn = document.getElementById('ae-load-more-cars');

    snapshotInitialCarNodes();

    if (searchInput) {
        searchInput.addEventListener('input', () => filterCars(false));
        searchInput.addEventListener('keyup', (e) => {
            if (e.key === 'Enter') filterCars(true);
        });
    }
    if (brandFilter) brandFilter.addEventListener('change', () => filterCars(true));
    if (priceFilter) priceFilter.addEventListener('change', () => filterCars(true));
    if (sortFilter) sortFilter.addEventListener('change', () => filterCars(true));
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', () => {
            apiCatalogPage += 1;
            fetchLiveCatalogFromApi(true, false);
        });
    }

    document.querySelectorAll('#category-pills .ae-cat-pill').forEach(pill => {
        pill.addEventListener('click', () => {
            activeCategoryFilter = (pill.getAttribute('data-category') || '').toLowerCase();
            document.querySelectorAll('#category-pills .ae-cat-pill').forEach(p => {
                p.classList.toggle('is-active', p === pill);
            });
            filterCars(true);
        });
    });

    // Update initial counter cleanly without forcing layout thrash or DOM re-order on load
    const initialCountEl = document.getElementById('car-results-count');
    if (initialCountEl) {
        const totalInitial = document.querySelectorAll('#car-grid .car-item').length;
        if (totalInitial > 0) {
            initialCountEl.textContent = `Menampilkan ${totalInitial} dari ${totalInitial} unit showroom`;
        }
    }

    // Yield widget initializers across short macrotasks (~0-28ms) so buttons work immediately while keeping TBT ~0ms
    setTimeout(initVipWhatsappConcierge, 0);
    setTimeout(initCompareAndWishlist, 4);
    setTimeout(initCreditSimulator, 8);
    setTimeout(initLazyMapFacade, 12);
    setTimeout(initLiveThemeSwitcher, 16);
    setTimeout(initSingleCarInteractiveDetail, 20);
    setTimeout(initSmoothMotionAndReveal, 28);

    // Hydrate live WIB showroom status & inventory telemetry on first user interaction (0 impact on initial load/TBT)
    let metaFetched = false;
    function triggerMetaHydration() {
        if (metaFetched) return;
        metaFetched = true;
        initDynamicShowroomMeta();
    }
    ['scroll', 'pointerdown', 'touchstart', 'keydown'].forEach(evt => {
        window.addEventListener(evt, triggerMetaHydration, { once: true, passive: true });
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeCarDetailModal();
            closeTestDriveModal();
            closeReviewModal();
        }
    });

    const carModal = document.getElementById('carDetailModal');
    if (carModal) {
        carModal.addEventListener('click', (e) => {
            if (e.target === carModal) closeCarDetailModal();
        });
    }

    const testModal = document.getElementById('testDriveModal');
    if (testModal) {
        testModal.addEventListener('click', (e) => {
            if (e.target === testModal) closeTestDriveModal();
        });
    }

    const reviewModal = document.getElementById('reviewModal');
    if (reviewModal) {
        reviewModal.addEventListener('click', (e) => {
            if (e.target === reviewModal) closeReviewModal();
        });
    }

    const openReviewBtn = document.getElementById('btn-open-review-modal');
    if (openReviewBtn) {
        openReviewBtn.addEventListener('click', (e) => {
            e.preventDefault();
            openReviewModal();
        });
    }

    const starBtns = document.querySelectorAll('#star-rating-stars .star-btn');
    const starContainer = document.getElementById('star-rating-stars');

    starBtns.forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const rating = parseInt(btn.getAttribute('data-rating') || '5', 10);
            setStarRating(rating);
        });

        btn.addEventListener('mouseenter', () => {
            const rating = parseInt(btn.getAttribute('data-rating') || '5', 10);
            previewStarRating(rating);
        });
    });

    if (starContainer) {
        starContainer.addEventListener('mouseleave', () => {
            const ratingInput = document.getElementById('review-rating');
            const currentRating = ratingInput ? parseInt(ratingInput.value || '5', 10) : 5;
            setStarRating(currentRating);
        });
    }

    document.addEventListener('click', (e) => {
        const detailBtn = e.target.closest('.btn-detail-mobil, [data-modal-target="#carDetailModal"]');
        if (detailBtn) {
            e.preventDefault();
            openCarDetail(detailBtn);
        }
    });

    const testDriveForm = document.getElementById('testDriveForm');
    if (testDriveForm) {
        testDriveForm.addEventListener('submit', handleTestDriveSubmit);
    }

    const reviewForm = document.getElementById('reviewForm');
    if (reviewForm) {
        reviewForm.addEventListener('submit', handleReviewSubmit);
    }

    const mobileLinks = document.querySelectorAll('#mobile-nav-menu a, #mobile-menu a');
    mobileLinks.forEach(link => {
        link.addEventListener('click', () => {
            toggleMobileMenu(false);
        });
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 1024) {
            toggleMobileMenu(false);
        }
    });
});

window.toggleMobileMenu = toggleMobileMenu;
window.toggleFaq = toggleFaq;
window.filterCars = filterCars;
window.resetCarFilters = resetCarFilters;
window.getCarGalleryBySlug = getCarGalleryBySlug;
window.openCarDetail = openCarDetail;
window.closeCarDetailModal = closeCarDetailModal;
window.consultCarViaWhatsApp = consultCarViaWhatsApp;
window.openTestDriveModal = openTestDriveModal;
window.closeTestDriveModal = closeTestDriveModal;
window.handleTestDriveSubmit = handleTestDriveSubmit;
window.openReviewModal = openReviewModal;
window.closeReviewModal = closeReviewModal;
window.setStarRating = setStarRating;
window.previewStarRating = previewStarRating;
window.handleReviewSubmit = handleReviewSubmit;
window.updateGallery = updateGallery;
window.changeImage = changeImage;
