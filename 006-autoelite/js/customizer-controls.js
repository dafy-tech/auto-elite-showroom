
(function($) {
    'use strict';

    wp.customize.bind('ready', function() {

        wp.customize('autoelite_location_box_title', function(setting) {
            setting.bind(function(newVal) {

                if (wp.customize.control('autoelite_custom_address')) {
                    wp.customize('autoelite_custom_address').set(newVal);
                    $('textarea[data-customize-setting-link="autoelite_custom_address"], input[data-customize-setting-link="autoelite_custom_address"]').val(newVal);
                }
                if (wp.customize.control('autoelite_location_address')) {
                    wp.customize('autoelite_location_address').set(newVal);
                    $('textarea[data-customize-setting-link="autoelite_location_address"], input[data-customize-setting-link="autoelite_location_address"]').val(newVal);
                }
            });
        });

        var resolveTimeout = null;

        function resolveGoogleMapsLink(url) {
            if (!url || typeof autoelite_customizer_obj === 'undefined') return;
            url = url.trim();
            if (!url.startsWith('http://') && !url.startsWith('https://')) return;

            if (!url.includes('goo.gl') && !url.includes('google.com/maps') && !url.includes('maps.google.')) {
                return;
            }

            var $shareInput = $('input[data-customize-setting-link="autoelite_map_share_link"]');
            if (!$('#autoelite-map-resolving-notice').length) {
                $shareInput.after('<div id="autoelite-map-resolving-notice" style="margin-top:6px; font-size:11px; color:#f59e0b; display:flex; align-items:center; gap:5px;"><span class="spinner is-active" style="float:none; margin:0;"></span> Membaca lokasi dari Google Maps...</div>');
            }

            $.ajax({
                url: autoelite_customizer_obj.ajaxurl,
                type: 'POST',
                data: {
                    action: 'autoelite_resolve_map_link',
                    nonce: autoelite_customizer_obj.nonce,
                    url: url
                },
                success: function(response) {
                    $('#autoelite-map-resolving-notice').remove();
                    if (response && response.success && response.data) {
                        var placeName = response.data.place_name;
                        if (placeName && placeName.trim() !== '') {

                            if (wp.customize.control('autoelite_location_box_title')) {
                                wp.customize('autoelite_location_box_title').set(placeName);
                                $('input[data-customize-setting-link="autoelite_location_box_title"]').val(placeName).trigger('change');
                            }

                            if (wp.customize.control('autoelite_custom_address')) {
                                wp.customize('autoelite_custom_address').set(placeName);
                                $('textarea[data-customize-setting-link="autoelite_custom_address"]').val(placeName).trigger('change');
                            }
                            if (wp.customize.control('autoelite_location_address')) {
                                wp.customize('autoelite_location_address').set(placeName);
                                $('textarea[data-customize-setting-link="autoelite_location_address"]').val(placeName).trigger('change');
                            }

                            $('#autoelite-map-success-notice').remove();
                            $shareInput.after('<div id="autoelite-map-success-notice" style="margin-top:6px; font-size:11px; color:#10b981; font-weight:600;"><span class="dashicons dashicons-yes-alt" style="font-size:14px; vertical-align:middle;"></span> Lokasi berhasil diekstrak: ' + $('<div>').text(placeName).html() + '</div>');
                            setTimeout(function() {
                                $('#autoelite-map-success-notice').fadeOut(400, function() { $(this).remove(); });
                            }, 5000);
                        }
                    }
                },
                error: function() {
                    $('#autoelite-map-resolving-notice').remove();
                }
            });
        }

        wp.customize('autoelite_map_share_link', function(setting) {
            setting.bind(function(newVal) {
                clearTimeout(resolveTimeout);
                resolveTimeout = setTimeout(function() {
                    resolveGoogleMapsLink(newVal);
                }, 400);
            });
        });

        $(document).on('paste input change', 'input[data-customize-setting-link="autoelite_map_share_link"]', function() {
            var val = $(this).val();
            clearTimeout(resolveTimeout);
            resolveTimeout = setTimeout(function() {
                resolveGoogleMapsLink(val);
            }, 400);
        });

        function parseEmbedPlaceName(embedVal) {
            if (!embedVal || embedVal.trim() === '') return;

            var placeName = '';
            var match2s = embedVal.match(/!2s([^!]+)/);
            if (match2s && match2s[1]) {
                try {
                    placeName = decodeURIComponent(match2s[1].replace(/\+/g, ' '));
                } catch(e) {
                    placeName = match2s[1];
                }
            }

            if (!placeName) {
                var matchQ = embedVal.match(/[?&]q=([^&"']+)/);
                if (matchQ && matchQ[1]) {
                    try {
                        placeName = decodeURIComponent(matchQ[1].replace(/\+/g, ' '));
                    } catch(e) {
                        placeName = matchQ[1];
                    }
                }
            }

            if (placeName && placeName.trim() !== '') {
                placeName = placeName.replace(/["'“”]/g, '').trim();

                if (wp.customize.control('autoelite_location_box_title')) {
                    wp.customize('autoelite_location_box_title').set(placeName);
                    $('input[data-customize-setting-link="autoelite_location_box_title"]').val(placeName).trigger('change');
                }

                if (wp.customize.control('autoelite_custom_address')) {
                    wp.customize('autoelite_custom_address').set(placeName);
                    $('textarea[data-customize-setting-link="autoelite_custom_address"]').val(placeName).trigger('change');
                }
                if (wp.customize.control('autoelite_location_address')) {
                    wp.customize('autoelite_location_address').set(placeName);
                    $('textarea[data-customize-setting-link="autoelite_location_address"]').val(placeName).trigger('change');
                }
            }
        }

        wp.customize('autoelite_map_embed_code', function(setting) {
            setting.bind(function(embedVal) {
                parseEmbedPlaceName(embedVal);
            });
        });

        $(document).on('paste input change', 'textarea[data-customize-setting-link="autoelite_map_embed_code"]', function() {
            parseEmbedPlaceName($(this).val());
        });
    });
})(jQuery);
