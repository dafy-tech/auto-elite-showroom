
(function($) {
    'use strict';

    function escapeHtml(str) {
        return $('<div>').text(String(str || '')).html();
    }

    function formatHighlight(text, keyword) {
        if (!text) return '';
        var safeText = escapeHtml(text);
        var regex = new RegExp('(' + keyword + ')', 'gi');
        return safeText.replace(regex, '<span class="text-gold">$1</span>');
    }

    function parseHex(hex) {
        hex = String(hex || '#c8962e').replace('#', '').trim();
        if (hex.length === 3) hex = hex.split('').map(function(c) { return c + c; }).join('');
        if (!/^[0-9a-fA-F]{6}$/.test(hex)) return [200, 150, 46];
        return [parseInt(hex.slice(0, 2), 16), parseInt(hex.slice(2, 4), 16), parseInt(hex.slice(4, 6), 16)];
    }

    function rgbToHex(r, g, b) {
        return '#' + [r, g, b].map(function(v) {
            return Math.max(0, Math.min(255, Math.round(v))).toString(16).padStart(2, '0');
        }).join('');
    }

    function lum(hex) {
        var c = parseHex(hex).map(function(v) {
            var s = v / 255;
            return s <= 0.03928 ? s / 12.92 : Math.pow((s + 0.055) / 1.055, 2.4);
        });
        return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
    }

    function cr(a, b) {
        var l1 = lum(a), l2 = lum(b);
        return (Math.max(l1, l2) + 0.05) / (Math.min(l1, l2) + 0.05);
    }

    function adjustFactor(hex, factor) {
        var rgb = parseHex(hex);
        if (factor < 0) {
            var m = 1 + factor;
            return rgbToHex(rgb[0] * m, rgb[1] * m, rgb[2] * m);
        }
        return rgbToHex(rgb[0] + (255 - rgb[0]) * factor, rgb[1] + (255 - rgb[1]) * factor, rgb[2] + (255 - rgb[2]) * factor);
    }

    function getAccentOnLight(hex) {
        var c = hex;
        for (var i = 0; i < 14 && cr(c, '#ffffff') < 4.7; i++) c = adjustFactor(c, -0.10);
        return c;
    }

    function getAccentOnDark(hex) {
        var c = hex;
        for (var i = 0; i < 14 && cr(c, '#0d0f14') < 6.0; i++) c = adjustFactor(c, 0.14);
        return c;
    }

    function updateLiveCustomColors() {
        var prim = wp.customize('autoelite_primary_color') ? wp.customize('autoelite_primary_color').get() : '#c8962e';
        var hov  = wp.customize('autoelite_primary_hover') ? wp.customize('autoelite_primary_hover').get() : '#a8791d';
        var sec  = wp.customize('autoelite_secondary_color') ? wp.customize('autoelite_secondary_color').get() : '#0d0f14';
        var acc  = wp.customize('autoelite_text_accent') ? wp.customize('autoelite_text_accent').get() : prim;

        var onPrimary     = cr(prim, '#0f1117') >= cr(prim, '#ffffff') ? '#0f1117' : '#ffffff';
        var accentOnLight = getAccentOnLight(acc || prim);
        var accentOnDark  = getAccentOnDark(acc || prim);

        document.documentElement.style.setProperty('--color-primary', prim);
        document.documentElement.style.setProperty('--color-primary-hover', hov);
        document.documentElement.style.setProperty('--color-on-primary', onPrimary);
        document.documentElement.style.setProperty('--color-secondary', sec);
        document.documentElement.style.setProperty('--color-accent-on-light', accentOnLight);
        document.documentElement.style.setProperty('--color-accent-on-dark', accentOnDark);
        document.documentElement.style.setProperty('--color-text-accent', accentOnLight);
        document.documentElement.style.setProperty('--bs-gold', prim);
        document.documentElement.style.setProperty('--bs-dark-gold', hov);
        document.documentElement.style.setProperty('--accent', prim);
        document.documentElement.style.setProperty('--accent-dark', hov);
    }

    wp.customize('autoelite_primary_color', function(value) {
        value.bind(function(newVal) {
            updateLiveCustomColors();
        });
    });

    wp.customize('autoelite_primary_hover', function(value) {
        value.bind(function(newVal) {
            updateLiveCustomColors();
        });
    });

    wp.customize('autoelite_secondary_color', function(value) {
        value.bind(function(newVal) {
            updateLiveCustomColors();
        });
    });

    wp.customize('autoelite_text_accent', function(value) {
        value.bind(function(newVal) {
            updateLiveCustomColors();
        });
    });

    wp.customize('autoelite_brand_title', function(value) {
        value.bind(function(newVal) {
            $('.navbar-brand span').text(newVal);
        });
    });

    wp.customize('autoelite_header_cta_text', function(value) {
        value.bind(function(newVal) {
            $('.nav-header-cta-text').text(newVal);
        });
    });

    wp.customize('autoelite_hero_title', function(value) {
        value.bind(function(newVal) {
            $('.hero-bg h1').text(newVal);
        });
    });

    wp.customize('autoelite_hero_desc', function(value) {
        value.bind(function(newVal) {
            $('.hero-bg p.hero-desc').text(newVal);
        });
    });

    wp.customize('autoelite_hero_btn1_text', function(value) {
        value.bind(function(newVal) {
            $('.hero-cta-btn1').html('<i class="fas fa-car mr-2" aria-hidden="true"></i>' + escapeHtml(newVal));
        });
    });

    wp.customize('autoelite_hero_btn2_text', function(value) {
        value.bind(function(newVal) {
            $('.hero-cta-btn2').html('<i class="far fa-calendar-alt mr-2" aria-hidden="true"></i>' + escapeHtml(newVal));
        });
    });

    wp.customize('autoelite_whyus_title', function(value) {
        value.bind(function(newVal) {
            $('.whyus-section-title').html(formatHighlight(newVal, 'AutoElite\\??'));
        });
    });

    wp.customize('autoelite_whyus_desc', function(value) {
        value.bind(function(newVal) {
            $('.whyus-section-desc').text(newVal);
        });
    });

    wp.customize('autoelite_whyus_1_title', function(value) {
        value.bind(function(newVal) { $('.whyus-card-1-title').text(newVal); });
    });
    wp.customize('autoelite_whyus_1_desc', function(value) {
        value.bind(function(newVal) { $('.whyus-card-1-desc').text(newVal); });
    });

    wp.customize('autoelite_whyus_2_title', function(value) {
        value.bind(function(newVal) { $('.whyus-card-2-title').text(newVal); });
    });
    wp.customize('autoelite_whyus_2_desc', function(value) {
        value.bind(function(newVal) { $('.whyus-card-2-desc').text(newVal); });
    });

    wp.customize('autoelite_whyus_3_title', function(value) {
        value.bind(function(newVal) { $('.whyus-card-3-title').text(newVal); });
    });
    wp.customize('autoelite_whyus_3_desc', function(value) {
        value.bind(function(newVal) { $('.whyus-card-3-desc').text(newVal); });
    });

    wp.customize('autoelite_stat1_num', function(value) {
        value.bind(function(newVal) { $('.stats-card-1 .stat-number').text(newVal); });
    });
    wp.customize('autoelite_stat1_lbl', function(value) {
        value.bind(function(newVal) { $('.stats-card-1 .stat-label').text(newVal); });
    });

    wp.customize('autoelite_stat2_num', function(value) {
        value.bind(function(newVal) { $('.stats-card-2 .stat-number').text(newVal); });
    });
    wp.customize('autoelite_stat2_lbl', function(value) {
        value.bind(function(newVal) { $('.stats-card-2 .stat-label').text(newVal); });
    });

    wp.customize('autoelite_stat3_num', function(value) {
        value.bind(function(newVal) { $('.stats-card-3 .stat-number').text(newVal); });
    });
    wp.customize('autoelite_stat3_lbl', function(value) {
        value.bind(function(newVal) { $('.stats-card-3 .stat-label').text(newVal); });
    });

    wp.customize('autoelite_stat4_num', function(value) {
        value.bind(function(newVal) { $('.stats-card-4 .stat-number').text(newVal); });
    });
    wp.customize('autoelite_stat4_lbl', function(value) {
        value.bind(function(newVal) { $('.stats-card-4 .stat-label').text(newVal); });
    });

    wp.customize('autoelite_promo_sec_title', function(value) {
        value.bind(function(newVal) {
            $('.promo-section-title').html(formatHighlight(newVal, 'Eksklusif'));
        });
    });

    wp.customize('autoelite_promo_sec_desc', function(value) {
        value.bind(function(newVal) {
            $('.promo-section-desc, .promo-subtitle').text(newVal);
        });
    });

    wp.customize('autoelite_promo_subtitle', function(value) {
        value.bind(function(newVal) {
            $('.promo-subtitle, .promo-section-desc').text(newVal);
        });
    });

    wp.customize('autoelite_promo_btn_text', function(value) {
        value.bind(function(newVal) {
            $('.promo-btn-claim, .promo-cta-btn').html('<i class="fas fa-tags mr-2" aria-hidden="true"></i>' + escapeHtml(newVal));
        });
    });

    wp.customize('autoelite_promo1_title', function(value) {
        value.bind(function(newVal) { $('.promo-card-1-title').text(newVal); });
    });
    wp.customize('autoelite_promo1_desc', function(value) {
        value.bind(function(newVal) { $('.promo-card-1-desc').text(newVal); });
    });

    wp.customize('autoelite_promo2_title', function(value) {
        value.bind(function(newVal) { $('.promo-card-2-title').text(newVal); });
    });
    wp.customize('autoelite_promo2_desc', function(value) {
        value.bind(function(newVal) { $('.promo-card-2-desc').text(newVal); });
    });

    wp.customize('autoelite_promo3_title', function(value) {
        value.bind(function(newVal) { $('.promo-card-3-title').text(newVal); });
    });
    wp.customize('autoelite_promo3_desc', function(value) {
        value.bind(function(newVal) { $('.promo-card-3-desc').text(newVal); });
    });

    wp.customize('autoelite_catalog_title', function(value) {
        value.bind(function(newVal) {
            $('.catalog-section-title').html(formatHighlight(newVal, 'Premium'));
        });
    });

    wp.customize('autoelite_catalog_desc', function(value) {
        value.bind(function(newVal) {
            $('.catalog-section-desc').text(newVal);
        });
    });

    wp.customize('autoelite_catalog_btn_detail', function(value) {
        value.bind(function(newVal) {
            $('.car-btn-detail-text').text(newVal);
        });
    });

    for (var i = 1; i <= 6; i++) {
        (function(index) {
            wp.customize('autoelite_car_card_title_' + index, function(value) {
                value.bind(function(newVal) {
                    $('.car-card-title-' + index).text(newVal);
                });
            });

            wp.customize('autoelite_car_card_price_' + index, function(value) {
                value.bind(function(newVal) {
                    $('.car-card-price-' + index).text(newVal);
                });
            });

            wp.customize('autoelite_car_card_badge_' + index, function(value) {
                value.bind(function(newVal) {
                    var $badge = $('.car-card-badge-' + index);
                    if (newVal) {
                        $badge.text(newVal).removeClass('hidden');
                    } else {
                        $badge.addClass('hidden');
                    }
                });
            });

            wp.customize('autoelite_car_card_fuel_' + index, function(value) {
                value.bind(function(newVal) {
                    $('.car-card-fuel-' + index).text(newVal);
                });
            });

            wp.customize('autoelite_car_card_trans_' + index, function(value) {
                value.bind(function(newVal) {
                    $('.car-card-trans-' + index).text(newVal);
                });
            });

            wp.customize('autoelite_car_card_eff_' + index, function(value) {
                value.bind(function(newVal) {
                    $('.car-card-eff-' + index).text(newVal);
                });
            });
        })(i);
    }

    wp.customize('autoelite_brands_title', function(value) {
        value.bind(function(newVal) {
            $('.brands-section-title').html(formatHighlight(newVal, 'Eksklusif'));
        });
    });

    wp.customize('autoelite_brands_desc', function(value) {
        value.bind(function(newVal) {
            $('.brands-section-desc').text(newVal);
        });
    });

    wp.customize('autoelite_process_title', function(value) {
        value.bind(function(newVal) {
            $('.process-section-title').html(formatHighlight(newVal, 'Eksklusif'));
        });
    });

    wp.customize('autoelite_process_desc', function(value) {
        value.bind(function(newVal) {
            $('.process-section-desc, .process-subtitle').text(newVal);
        });
    });

    wp.customize('autoelite_process_subtitle', function(value) {
        value.bind(function(newVal) {
            $('.process-subtitle, .process-section-desc').text(newVal);
        });
    });

    for (var s = 1; s <= 4; s++) {
        (function(step) {
            wp.customize('autoelite_step' + step + '_title', function(value) {
                value.bind(function(newVal) {
                    $('.process-step-' + step + '-title').text(newVal);
                });
            });
            wp.customize('autoelite_process_' + step + '_title', function(value) {
                value.bind(function(newVal) {
                    $('.process-step-' + step + '-title').text(newVal);
                });
            });
            wp.customize('autoelite_step' + step + '_desc', function(value) {
                value.bind(function(newVal) {
                    $('.process-step-' + step + '-desc').text(newVal);
                });
            });
            wp.customize('autoelite_process_' + step + '_desc', function(value) {
                value.bind(function(newVal) {
                    $('.process-step-' + step + '-desc').text(newVal);
                });
            });
        })(s);
    }

    wp.customize('autoelite_testi_title', function(value) {
        value.bind(function(newVal) {
            $('.testi-section-title').html(formatHighlight(newVal, 'Klien Kami\\??'));
        });
    });

    wp.customize('autoelite_testi_desc', function(value) {
        value.bind(function(newVal) {
            $('.testi-section-desc').text(newVal);
        });
    });

    wp.customize('autoelite_about_title', function(value) {
        value.bind(function(newVal) {
            $('.about-section-title').html(formatHighlight(newVal, 'AutoElite'));
        });
    });

    wp.customize('autoelite_about_subtitle', function(value) {
        value.bind(function(newVal) {
            $('.about-section-subtitle').text(newVal);
        });
    });

    wp.customize('autoelite_about_story_title', function(value) {
        value.bind(function(newVal) {
            $('.about-story-title').text(newVal);
        });
    });

    wp.customize('autoelite_about_story_desc', function(value) {
        value.bind(function(newVal) {
            $('.about-story-text').text(newVal);
        });
    });

    wp.customize('autoelite_location_title', function(value) {
        value.bind(function(newVal) {
            $('.location-section-title').html(formatHighlight(newVal, 'Showroom'));
        });
    });

    wp.customize('autoelite_location_desc', function(value) {
        value.bind(function(newVal) {
            $('.location-section-desc').text(newVal);
        });
    });

    function updateMapWithPin(query) {
        if (query && query.trim() !== '') {
            const cleanQuery = query.replace(/"/g, ''); 
            const newSrc = 'https://maps.google.com/maps?q=' + encodeURIComponent(cleanQuery) + '&t=&z=16&ie=UTF8&iwloc=B&output=embed';
            $('#autoelite-google-map-iframe').attr('src', newSrc);
        }
    }

    function updateGoogleMapIframeSrc(query) {
        updateMapWithPin(query);
    }

    wp.customize('autoelite_location_box_title', function(value) {
        value.bind(function(newVal) {
            $('.autoelite-loc-box-title').text(newVal);
            if (newVal && newVal.trim() !== '') {
                var currentAddr = wp.customize('autoelite_custom_address') ? wp.customize('autoelite_custom_address').get() : '';
                if (!currentAddr || currentAddr.trim() === '') {
                    $('.autoelite-loc-box-address').text(newVal);
                    updateMapWithPin(newVal);
                }
            }
        });
    });

    wp.customize('autoelite_custom_address', function(value) {
        value.bind(function(newAddress) {
            $('.autoelite-loc-box-address, .location-address-text, .footer-contact-address').text(newAddress);
            if (newAddress && newAddress.trim() !== '') {
                var currentEmbed = wp.customize('autoelite_map_embed_code') ? wp.customize('autoelite_map_embed_code').get() : '';
                if (!currentEmbed || currentEmbed.trim() === '') {
                    updateMapWithPin(newAddress);
                }
            }
        });
    });

    wp.customize('autoelite_map_embed_code', function(value) {
        value.bind(function(newEmbed) {
            if (newEmbed && newEmbed.trim() !== '') {
                var match = newEmbed.match(/src=["']([^"']+)["']/);
                var mapSrc = match ? match[1] : newEmbed.trim();
                $('#autoelite-google-map-iframe').attr('src', mapSrc);
            } else {
                var currentAddress = wp.customize('autoelite_custom_address') ? wp.customize('autoelite_custom_address').get() : '';
                if (currentAddress) {
                    updateMapWithPin(currentAddress);
                }
            }
        });
    });

    wp.customize('autoelite_location_address', function(value) {
        value.bind(function(newAddress) {
            $('.autoelite-loc-box-address, .location-address-text, .footer-contact-address').text(newAddress);
            if (newAddress && newAddress.trim() !== '') {
                updateMapWithPin(newAddress);
            }
        });
    });

    wp.customize('autoelite_dealer_address', function(value) {
        value.bind(function(newAddress) {
            $('.autoelite-loc-box-address, .location-address-text, .footer-contact-address').text(newAddress);
            updateMapWithPin(newAddress);
        });
    });

    wp.customize('autoelite_maps_location', function(value) {
        value.bind(function(newLoc) {
            updateGoogleMapIframeSrc(newLoc);
        });
    });

    wp.customize('autoelite_maps_url', function(value) {
        value.bind(function(newUrl) {
            if (!newUrl) return;
            var match = newUrl.match(/src=["']([^"']+)["']/);
            var src = match ? match[1] : newUrl;
            $('#autoelite-google-map-iframe').attr('src', src);
        });
    });

    wp.customize('autoelite_phone_number', function(value) {
        value.bind(function(newVal) {
            $('.footer-contact-phone').text(newVal);
        });
    });

    wp.customize('autoelite_email_address', function(value) {
        value.bind(function(newVal) {
            $('.footer-contact-email').text(newVal);
        });
    });

    wp.customize('autoelite_business_hours', function(value) {
        value.bind(function(newVal) {
            $('.footer-contact-hours').text(newVal);
        });
    });

    wp.customize('autoelite_faq_title', function(value) {
        value.bind(function(newVal) {
            $('.faq-section-title').html(formatHighlight(newVal, 'Umum'));
        });
    });

    wp.customize('autoelite_faq_desc', function(value) {
        value.bind(function(newVal) {
            $('.faq-section-desc').text(newVal);
        });
    });

    wp.customize('autoelite_cta_title', function(value) {
        value.bind(function(newVal) {
            $('.bottom-cta-title').text(newVal);
        });
    });

    wp.customize('autoelite_cta_desc', function(value) {
        value.bind(function(newVal) {
            $('.bottom-cta-desc').html(newVal);
        });
    });

    wp.customize('autoelite_cta_primary_text', function(value) {
        value.bind(function(newVal) {
            $('.cta-primary-btn, .bottom-cta-btn1').html('<i class="fas fa-phone mr-2" aria-hidden="true"></i>' + escapeHtml(newVal));
        });
    });

    wp.customize('autoelite_cta_btn1_text', function(value) {
        value.bind(function(newVal) {
            $('.cta-primary-btn, .bottom-cta-btn1').html('<i class="fas fa-phone mr-2" aria-hidden="true"></i>' + escapeHtml(newVal));
        });
    });

    wp.customize('autoelite_cta_wa_text', function(value) {
        value.bind(function(newVal) {
            $('.cta-whatsapp-btn, #btn-cta-whatsapp, .bottom-cta-btn2').html('<i class="fab fa-whatsapp mr-2" aria-hidden="true"></i>' + escapeHtml(newVal));
        });
    });

    wp.customize('autoelite_cta_btn2_text', function(value) {
        value.bind(function(newVal) {
            $('.cta-whatsapp-btn, #btn-cta-whatsapp, .bottom-cta-btn2').html('<i class="fab fa-whatsapp mr-2" aria-hidden="true"></i>' + escapeHtml(newVal));
        });
    });

    wp.customize('autoelite_footer_desc', function(value) {
        value.bind(function(newVal) {
            $('.footer-about-text').text(newVal);
        });
    });

    wp.customize('autoelite_footer_copyright', function(value) {
        value.bind(function(newVal) {
            $('.footer-copyright-text').text(newVal);
        });
    });

})(jQuery);
