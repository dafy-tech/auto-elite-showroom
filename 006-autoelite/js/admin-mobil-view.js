
(function($) {
    'use strict';

    function escHtml(str) {
        return $('<div>').text(String(str || '')).html();
    }

    $(document).ready(function() {
        var $listTable = $('.wp-list-table');
        if (!$listTable.length) return;

        var $switcher = $('.autoelite-view-switcher');
        if ($switcher.length) {
            var $pageTitleAction = $('.wrap .page-title-action, .wrap .wp-heading-inline + a');
            if ($pageTitleAction.length) {
                $pageTitleAction.after($switcher);
            }
        }

        var $rows = $('#the-list tr');
        var $gridWrap = $('<div id="autoelite-mobil-grid-wrap"><div class="autoelite-mobil-grid-container"></div></div>');
        var $gridContainer = $gridWrap.find('.autoelite-mobil-grid-container');

        if ($rows.length && !$rows.hasClass('no-items')) {
            $rows.each(function() {
                var $row = $(this);
                var rowId = $row.attr('id') || '';
                var postId = rowId.replace('post-', '');
                if (!postId) return;

                var isChecked = $row.find('th.check-column input[type="checkbox"]').prop('checked');

                var $titleLink = $row.find('.row-title');
                var titleText = $titleLink.text() || 'Unit Mobil #' + postId;
                var editUrl = $titleLink.attr('href') || 'post.php?post=' + postId + '&action=edit';

                var imgUrl = $row.find('.column-thumbnail img').attr('src');
                if (!imgUrl) {
                    imgUrl = 'https://images.unsplash.com/photo-1550355291-bbee04a92027?auto=format&fit=crop&w=600&q=80';
                }

                var harga = $row.find('.column-harga').text().trim() || '-';
                var tahun = $row.find('.column-tahun').text().trim() || '';
                var brand = $row.find('.column-brand').text().trim() || '';
                var kategori = $row.find('.column-kategori').text().trim() || '';
                var badge = $row.find('.column-badge').text().trim() || '';
                if (badge === '-') badge = '';

                var trashUrl = $row.find('.trash a').attr('href') || '';
                var viewUrl = $row.find('.view a').attr('href') || '';

                var safePostId   = escHtml(postId);
                var safeTitle    = escHtml(titleText);
                var safeEditUrl  = escHtml(editUrl);
                var safeImgUrl   = escHtml(imgUrl);
                var safeHarga    = escHtml(harga !== '-' ? harga : 'Hubungi Kami');
                var safeTahun    = escHtml(tahun);
                var safeBrand    = escHtml(brand);
                var safeKategori = escHtml(kategori);
                var safeBadge    = escHtml(badge);
                var safeTrashUrl = escHtml(trashUrl);
                var safeViewUrl  = escHtml(viewUrl);

                var cardHtml = `
                <div class="autoelite-admin-card ${isChecked ? 'is-selected' : ''}" data-post-id="${safePostId}">
                    <div class="autoelite-card-media">
                        <img src="${safeImgUrl}" alt="${safeTitle}" class="autoelite-card-img" loading="lazy" />
                        <label class="autoelite-card-check" title="Pilih unit untuk aksi massal">
                            <input type="checkbox" class="autoelite-card-cb" value="${safePostId}" ${isChecked ? 'checked' : ''} />
                        </label>
                        ${badge ? `<div class="autoelite-card-badge">${safeBadge}</div>` : (kategori && kategori !== '-' ? `<div class="autoelite-card-badge category">${safeKategori}</div>` : '')}
                    </div>
                    <div class="autoelite-card-body">
                        <h3 class="autoelite-card-title">
                            <a href="${safeEditUrl}">${safeTitle}</a>
                        </h3>
                        <div class="autoelite-card-actions">
                            <a href="${safeEditUrl}" class="action-btn edit-btn"><i class="dashicons dashicons-edit"></i> Sunting</a>
                            <button type="button" class="action-btn quick-edit-btn" data-id="${safePostId}"><i class="dashicons dashicons-admin-generic"></i> Edit Cepat</button>
                            ${trashUrl ? `<a href="${safeTrashUrl}" class="action-btn trash-btn" onclick="return confirm('Apakah Anda yakin ingin membuang mobil ini ke kotak sampah?');"><i class="dashicons dashicons-trash"></i> Buang</a>` : ''}
                            ${viewUrl ? `<a href="${safeViewUrl}" target="_blank" rel="noopener noreferrer" class="action-btn view-btn"><i class="dashicons dashicons-visibility"></i> Lihat</a>` : ''}
                        </div>
                        <div class="autoelite-card-meta-price">
                            <span class="autoelite-price-tag">${safeHarga}</span>
                            ${tahun && tahun !== '-' ? `<span class="autoelite-year-tag">${safeTahun}</span>` : ''}
                        </div>
                        <div class="autoelite-card-meta-extra">
                            ${brand && brand !== '-' ? `<span class="autoelite-meta-pill"><i class="dashicons dashicons-tag"></i> ${safeBrand}</span>` : ''}
                            ${kategori && kategori !== '-' ? `<span class="autoelite-meta-pill"><i class="dashicons dashicons-category"></i> ${safeKategori}</span>` : ''}
                        </div>
                    </div>
                </div>
                `;

                $gridContainer.append(cardHtml);
            });
        } else {
            $gridContainer.append('<div class="autoelite-grid-empty"><span class="dashicons dashicons-car"></span><p>Tidak ada unit mobil ditemukan.</p></div>');
        }

        $listTable.before($gridWrap);

        var storageKey = 'autoelite_mobil_view_mode';
        var currentMode = localStorage.getItem(storageKey) || 'grid'; 

        function setViewMode(mode) {
            if (mode === 'grid') {
                $listTable.hide();
                $gridWrap.show();
                $('#btn-grid-view').addClass('button-primary').removeClass('button-secondary active');
                $('#btn-list-view').removeClass('button-primary').addClass('button-secondary');
            } else {
                $gridWrap.hide();
                $listTable.show();
                $('#btn-list-view').addClass('button-primary').removeClass('button-secondary active');
                $('#btn-grid-view').removeClass('button-primary').addClass('button-secondary');
            }
            localStorage.setItem(storageKey, mode);
        }

        setViewMode(currentMode);

        $(document).on('click', '#btn-grid-view', function(e) {
            e.preventDefault();
            setViewMode('grid');
        });

        $(document).on('click', '#btn-list-view', function(e) {
            e.preventDefault();
            setViewMode('list');
        });

        $(document).on('change', '.autoelite-card-cb', function(e) {
            var postId = $(this).val();
            var isChecked = $(this).is(':checked');
            var $card = $(this).closest('.autoelite-admin-card');

            $card.toggleClass('is-selected', isChecked);

            var $rowCheckbox = $('#post-' + postId).find('th.check-column input[type="checkbox"]');
            if ($rowCheckbox.length) {
                $rowCheckbox.prop('checked', isChecked).trigger('change');
            }
        });

        $(document).on('change', '#cb-select-all-1, #cb-select-all-2', function() {
            var isChecked = $(this).is(':checked');
            $('.autoelite-card-cb').prop('checked', isChecked);
            $('.autoelite-admin-card').toggleClass('is-selected', isChecked);
        });

        $(document).on('click', '.quick-edit-btn', function(e) {
            e.preventDefault();
            var postId = $(this).data('id');
            var $row = $('#post-' + postId);
            if ($row.length) {

                setViewMode('list');
                var $inlineBtn = $row.find('.editinline');
                if ($inlineBtn.length) {
                    $inlineBtn.trigger('click');
                    $('html, body').animate({
                        scrollTop: $row.offset().top - 100
                    }, 400);
                }
            }
        });
    });
})(jQuery);
