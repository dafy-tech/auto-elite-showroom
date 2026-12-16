/**
 * AutoElite AI Studio & Frontend Admin AI Drawer Controller
 * 100% DOM-safe (zero untrusted innerHTML interpolation).
 */
(function () {
    'use strict';

    if (typeof window.autoelite_ai_cfg === 'undefined') {
        return;
    }

    const cfg = window.autoelite_ai_cfg;
    const isFrontendDrawer = !!document.getElementById('ae-ai-frontend-root');

    const messagesEl      = document.getElementById('ae-ai-messages');
    const chatForm        = document.getElementById('ae-ai-chat-form');
    const inputEl         = document.getElementById('ae-ai-input');
    const sendBtn         = document.getElementById('ae-ai-send-btn');
    const autoApplyEl     = document.getElementById('ae-ai-auto-apply');
    const quickPromptsEl  = document.getElementById('ae-ai-quick-prompts');
    const undoQuickBtn    = document.getElementById('ae-ai-undo-quick');
    const resetChatBtn    = document.getElementById('ae-ai-reset-chat');
    const statusBadgeEl   = document.getElementById('ae-ai-status-badge');
    const emptyKeyBanner  = document.getElementById('ae-ai-empty-key-banner');

    // Admin Studio preview & history elements
    const previewIframe   = document.getElementById('ae-ai-preview-iframe');
    const iframeStage     = document.getElementById('ae-ai-iframe-stage');
    const reloadPrevBtn   = document.getElementById('ae-ai-reload-preview');
    const historyListEl   = document.getElementById('ae-ai-history-list');
    const historyCountEl  = document.getElementById('ae-ai-history-count');
    const clearCssBtn     = document.getElementById('ae-ai-clear-css-btn');

    // Settings modal elements (Admin Studio only)
    const settingsModal   = document.getElementById('ae-ai-settings-modal');
    const openSettingsBtn = document.getElementById('ae-ai-open-settings');
    const closeSettingsBtn= document.getElementById('ae-ai-close-settings');
    const settingsForm    = document.getElementById('ae-ai-settings-form');
    const apiKeyInput     = document.getElementById('ae-ai-api-key');
    const modelSelect     = document.getElementById('ae-ai-model-select');
    const customModelWrap = document.getElementById('ae-ai-custom-model-wrap');
    const customModelInput= document.getElementById('ae-ai-custom-model');
    const testBtn         = document.getElementById('ae-ai-test-btn');
    const saveSettingsBtn = document.getElementById('ae-ai-save-settings-btn');
    const clearKeyBtn     = document.getElementById('ae-ai-clear-key-btn');
    const settingsNotice  = document.getElementById('ae-ai-settings-notice');

    // Frontend drawer elements
    const fabBtn          = document.getElementById('ae-ai-fab');
    const drawerEl        = document.getElementById('ae-ai-drawer');
    const drawerBackdrop  = document.getElementById('ae-ai-drawer-backdrop');
    const drawerCloseBtn  = document.getElementById('ae-ai-drawer-close');

    let conversationHistory = [];
    let isSending = false;

    function postAjax(action, fields) {
        const fd = new FormData();
        fd.append('action', action);
        fd.append('nonce', cfg.nonce);
        Object.keys(fields || {}).forEach(function (k) {
            fd.append(k, fields[k]);
        });
        return fetch(cfg.ajax_url, {
            method: 'POST',
            credentials: 'same-origin',
            body: fd
        }).then(function (r) {
            return r.json();
        });
    }

    function scrollToBottom() {
        if (messagesEl) {
            messagesEl.scrollTop = messagesEl.scrollHeight;
        }
    }

    function refreshLiveSite() {
        if (previewIframe) {
            const sep = cfg.home_url.indexOf('?') === -1 ? '?' : '&';
            previewIframe.src = cfg.home_url + sep + 'ae_ai_preview=' + Date.now();
        } else if (isFrontendDrawer) {
            setTimeout(function () {
                window.location.reload();
            }, 950);
        }
    }

    function addTextMessage(role, text, isError) {
        if (!messagesEl) return null;
        const wrap = document.createElement('div');
        wrap.className = 'ae-ai-msg ' + (role === 'user' ? 'is-user' : 'is-assistant') + (isError ? ' is-error' : '');

        const bubble = document.createElement('div');
        bubble.className = 'ae-ai-bubble';
        bubble.textContent = text;
        wrap.appendChild(bubble);

        messagesEl.appendChild(wrap);
        scrollToBottom();
        return wrap;
    }

    function addTypingIndicator() {
        if (!messagesEl) return null;
        const el = document.createElement('div');
        el.className = 'ae-ai-typing';

        const dots = document.createElement('span');
        dots.className = 'ae-ai-dots';
        for (let i = 0; i < 3; i++) {
            dots.appendChild(document.createElement('span'));
        }
        const label = document.createElement('span');
        label.textContent = 'Gemini sedang menyusun perubahan...';

        el.appendChild(dots);
        el.appendChild(label);
        messagesEl.appendChild(el);
        scrollToBottom();
        return el;
    }

    function buildPlanCard(plan, userPrompt, autoApplied) {
        const mods   = Array.isArray(plan.theme_mods) ? plan.theme_mods : [];
        const css    = typeof plan.custom_css === 'string' ? plan.custom_css.trim() : '';
        const creates= Array.isArray(plan.cars_to_create) ? plan.cars_to_create : [];
        const updates= Array.isArray(plan.cars_to_update) ? plan.cars_to_update : [];
        const total  = mods.length + (css ? 1 : 0) + creates.length + updates.length;
        if (total === 0) return null;

        const card = document.createElement('div');
        card.className = 'ae-ai-plan-card';

        const head = document.createElement('div');
        head.className = 'ae-ai-plan-head';
        const headTitle = document.createElement('span');
        headTitle.textContent = autoApplied
            ? 'Perubahan Diterapkan (' + total + ' item)'
            : 'Rencana Perubahan Website (' + total + ' item)';
        head.appendChild(headTitle);
        card.appendChild(head);

        const list = document.createElement('div');
        list.className = 'ae-ai-plan-list';

        mods.forEach(function (m) {
            const row = document.createElement('div');
            row.className = 'ae-ai-diff-row';

            const lbl = document.createElement('div');
            lbl.className = 'ae-ai-diff-label';
            const lblText = document.createElement('span');
            lblText.textContent = m.label || m.key;
            const tag = document.createElement('span');
            tag.className = 'ae-ai-diff-tag';
            tag.textContent = m.group || 'Tema';
            lbl.appendChild(lblText);
            lbl.appendChild(tag);

            const val = document.createElement('div');
            val.className = 'ae-ai-diff-val';
            if (m.type === 'hex') {
                const sw = document.createElement('span');
                sw.className = 'ae-ai-swatch';
                sw.style.backgroundColor = m.value;
                val.appendChild(sw);
            }
            const valText = document.createElement('span');
            valText.textContent = m.value;
            val.appendChild(valText);

            row.appendChild(lbl);
            row.appendChild(val);
            list.appendChild(row);
        });

        creates.forEach(function (car) {
            const row = document.createElement('div');
            row.className = 'ae-ai-diff-row';
            const lbl = document.createElement('div');
            lbl.className = 'ae-ai-diff-label';
            const t = document.createElement('span');
            t.textContent = 'Tambah Mobil: ' + car.title;
            const tag = document.createElement('span');
            tag.className = 'ae-ai-diff-tag';
            tag.textContent = 'Katalog Baru';
            lbl.appendChild(t);
            lbl.appendChild(tag);

            const val = document.createElement('div');
            val.className = 'ae-ai-diff-val';
            val.textContent = [car.harga, car.tahun, car.transmisi, car.bahan_bakar, car.kategori].filter(Boolean).join(' • ');

            row.appendChild(lbl);
            row.appendChild(val);
            list.appendChild(row);
        });

        updates.forEach(function (upd) {
            const row = document.createElement('div');
            row.className = 'ae-ai-diff-row';
            const lbl = document.createElement('div');
            lbl.className = 'ae-ai-diff-label';
            const t = document.createElement('span');
            t.textContent = 'Update Mobil #' + upd.post_id + ': ' + (upd.current_title || upd.title || '');
            const tag = document.createElement('span');
            tag.className = 'ae-ai-diff-tag';
            tag.textContent = 'Edit Unit';
            lbl.appendChild(t);
            lbl.appendChild(tag);

            const parts = [];
            if (upd.title) parts.push('Nama: ' + upd.title);
            if (upd.harga) parts.push('Harga: ' + upd.harga);
            if (upd.badge) parts.push('Badge: ' + upd.badge);
            if (upd.tahun) parts.push('Tahun: ' + upd.tahun);

            const val = document.createElement('div');
            val.className = 'ae-ai-diff-val';
            val.textContent = parts.join(' • ');

            row.appendChild(lbl);
            row.appendChild(val);
            list.appendChild(row);
        });

        if (css) {
            const row = document.createElement('div');
            row.className = 'ae-ai-diff-row';
            const lbl = document.createElement('div');
            lbl.className = 'ae-ai-diff-label';
            const t = document.createElement('span');
            t.textContent = 'Custom CSS Tambahan';
            const tag = document.createElement('span');
            tag.className = 'ae-ai-diff-tag';
            tag.textContent = 'CSS';
            lbl.appendChild(t);
            lbl.appendChild(tag);

            const val = document.createElement('div');
            val.className = 'ae-ai-diff-val';
            val.textContent = css.length > 160 ? css.slice(0, 160) + '...' : css;
            row.appendChild(lbl);
            row.appendChild(val);
            list.appendChild(row);
        }

        card.appendChild(list);

        const actions = document.createElement('div');
        actions.className = 'ae-ai-plan-actions';

        if (autoApplied) {
            const doneTag = document.createElement('span');
            doneTag.className = 'ae-ai-applied-tag';
            doneTag.textContent = '✓ Sudah diterapkan ke website live';
            actions.appendChild(doneTag);
        } else {
            const applyBtn = document.createElement('button');
            applyBtn.type = 'button';
            applyBtn.className = 'ae-ai-btn ae-ai-btn-primary';
            applyBtn.textContent = 'Terapkan ke Website';

            const cancelBtn = document.createElement('button');
            cancelBtn.type = 'button';
            cancelBtn.className = 'ae-ai-btn ae-ai-btn-ghost';
            cancelBtn.textContent = 'Abaikan';

            applyBtn.addEventListener('click', function () {
                applyBtn.disabled = true;
                cancelBtn.disabled = true;
                applyBtn.textContent = 'Menerapkan...';

                postAjax('autoelite_ai_apply_plan', {
                    plan: JSON.stringify(plan),
                    summary: (userPrompt || 'Perubahan AI Studio').slice(0, 80)
                }).then(function (res) {
                    if (res && res.success) {
                        actions.textContent = '';
                        const ok = document.createElement('span');
                        ok.className = 'ae-ai-applied-tag';
                        ok.textContent = '✓ ' + (res.data.message || 'Perubahan diterapkan.');
                        actions.appendChild(ok);
                        if (res.data && Array.isArray(res.data.history)) {
                            renderHistory(res.data.history);
                        }
                        refreshLiveSite();
                    } else {
                        applyBtn.disabled = false;
                        cancelBtn.disabled = false;
                        applyBtn.textContent = 'Terapkan ke Website';
                        addTextMessage('assistant', (res && res.data && res.data.message) ? res.data.message : 'Gagal menerapkan perubahan.', true);
                    }
                }).catch(function () {
                    applyBtn.disabled = false;
                    cancelBtn.disabled = false;
                    applyBtn.textContent = 'Terapkan ke Website';
                    addTextMessage('assistant', 'Terjadi kesalahan koneksi saat menyimpan perubahan.', true);
                });
            });

            cancelBtn.addEventListener('click', function () {
                actions.textContent = '';
                const note = document.createElement('span');
                note.style.fontSize = '12px';
                note.style.color = '#a1a1aa';
                note.textContent = 'Rencana diabaikan (website tidak diubah).';
                actions.appendChild(note);
            });

            actions.appendChild(applyBtn);
            actions.appendChild(cancelBtn);
        }

        card.appendChild(actions);
        return card;
    }

    function sendPrompt(text) {
        const prompt = String(text || '').trim();
        if (!prompt || isSending) return;

        isSending = true;
        if (sendBtn) sendBtn.disabled = true;
        if (inputEl) inputEl.value = '';

        addTextMessage('user', prompt, false);
        const typingEl = addTypingIndicator();

        const autoApply = autoApplyEl && autoApplyEl.checked ? '1' : '0';

        postAjax('autoelite_ai_chat', {
            prompt: prompt,
            auto_apply: autoApply,
            history: JSON.stringify(conversationHistory.slice(-6))
        }).then(function (res) {
            if (typingEl && typingEl.parentNode) typingEl.parentNode.removeChild(typingEl);
            isSending = false;
            if (sendBtn) sendBtn.disabled = false;

            if (res && res.success && res.data) {
                const replyText = res.data.reply || 'Permintaan diproses.';
                const msgWrap = addTextMessage('assistant', replyText, false);

                conversationHistory.push({ role: 'user', text: prompt });
                conversationHistory.push({ role: 'assistant', text: replyText });

                if (res.data.plan && res.data.total_changes > 0 && msgWrap) {
                    const card = buildPlanCard(res.data.plan, prompt, !!res.data.auto_applied);
                    if (card) msgWrap.appendChild(card);
                    scrollToBottom();
                }

                if (res.data.auto_applied) {
                    if (Array.isArray(res.data.history)) {
                        renderHistory(res.data.history);
                    }
                    refreshLiveSite();
                }
            } else {
                const errMsg = (res && res.data && res.data.message) ? res.data.message : 'Gagal menghubungi Gemini API.';
                addTextMessage('assistant', errMsg, true);
                if (res && res.data && res.data.needs_setup && settingsModal) {
                    openSettingsModal();
                }
            }
        }).catch(function () {
            if (typingEl && typingEl.parentNode) typingEl.parentNode.removeChild(typingEl);
            isSending = false;
            if (sendBtn) sendBtn.disabled = false;
            addTextMessage('assistant', 'Koneksi ke server WordPress terputus. Coba kirim ulang.', true);
        });
    }

    function renderHistory(items) {
        const list = Array.isArray(items) ? items : [];
        if (historyCountEl) {
            historyCountEl.textContent = String(list.length);
        }
        if (!historyListEl) return;

        historyListEl.textContent = '';
        if (list.length === 0) {
            const empty = document.createElement('p');
            empty.style.color = '#a1a1aa';
            empty.style.fontSize = '13px';
            empty.textContent = 'Belum ada riwayat perubahan AI. Setiap perubahan yang diterapkan akan tercatat di sini.';
            historyListEl.appendChild(empty);
            return;
        }

        list.forEach(function (snap) {
            const row = document.createElement('div');
            row.className = 'ae-ai-history-item';

            const meta = document.createElement('div');
            meta.className = 'ae-ai-history-meta';

            const title = document.createElement('span');
            title.className = 'ae-ai-history-title';
            title.textContent = snap.summary || 'Perubahan AI';

            const sub = document.createElement('span');
            sub.className = 'ae-ai-history-sub';
            sub.textContent = (snap.timestamp || '') + ' • ' + (snap.count || 0) + ' item oleh ' + (snap.user || 'Admin');

            meta.appendChild(title);
            meta.appendChild(sub);

            const btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'ae-ai-btn ae-ai-btn-secondary';
            btn.textContent = 'Kembalikan (Undo)';
            btn.addEventListener('click', function () {
                performRollback(snap.id, btn);
            });

            row.appendChild(meta);
            row.appendChild(btn);
            historyListEl.appendChild(row);
        });
    }

    function performRollback(snapshotId, triggerBtn) {
        if (triggerBtn) triggerBtn.disabled = true;
        postAjax('autoelite_ai_rollback', { snapshot_id: snapshotId || '' })
            .then(function (res) {
                if (triggerBtn) triggerBtn.disabled = false;
                if (res && res.success) {
                    addTextMessage('assistant', res.data.message || 'Tampilan berhasil dikembalikan.', false);
                    if (res.data && Array.isArray(res.data.history)) {
                        renderHistory(res.data.history);
                    }
                    refreshLiveSite();
                } else {
                    addTextMessage('assistant', (res && res.data && res.data.message) ? res.data.message : 'Gagal mengembalikan snapshot.', true);
                }
            })
            .catch(function () {
                if (triggerBtn) triggerBtn.disabled = false;
                addTextMessage('assistant', 'Gagal menghubungi server saat melakukan rollback.', true);
            });
    }

    function showNotice(type, text) {
        if (!settingsNotice) return;
        settingsNotice.className = 'ae-ai-notice ' + (type === 'success' ? 'is-success' : 'is-error');
        settingsNotice.textContent = text;
        settingsNotice.hidden = false;
    }

    function openSettingsModal() {
        if (!settingsModal) return;
        settingsModal.hidden = false;
        if (settingsNotice) settingsNotice.hidden = true;
        if (apiKeyInput && !apiKeyInput.disabled) apiKeyInput.focus();
    }

    function closeSettingsModal() {
        if (!settingsModal) return;
        settingsModal.hidden = true;
    }

    function setDrawerOpen(open) {
        if (!drawerEl || !drawerBackdrop || !fabBtn) return;
        drawerEl.hidden = !open;
        drawerBackdrop.hidden = !open;
        fabBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        if (open && inputEl) {
            setTimeout(function () { inputEl.focus(); }, 60);
        }
    }

    function resetConversation() {
        conversationHistory = [];
        if (messagesEl) {
            messagesEl.textContent = '';
            addTextMessage(
                'assistant',
                'Halo! Saya AutoElite AI Studio. Ceritakan bagian tampilan, warna, promo, kontak, FAQ, atau unit mobil yang ingin Anda ubah — saya akan siapkan perubahannya untuk Anda tinjau sebelum diterapkan.',
                false
            );
        }
    }

    // Bind chat submission
    if (chatForm && inputEl) {
        chatForm.addEventListener('submit', function (e) {
            e.preventDefault();
            sendPrompt(inputEl.value);
        });
        inputEl.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                sendPrompt(inputEl.value);
            }
        });
    }

    // Quick prompt chips
    if (quickPromptsEl) {
        quickPromptsEl.addEventListener('click', function (e) {
            const chip = e.target.closest('.ae-ai-chip');
            if (!chip) return;
            const p = chip.getAttribute('data-prompt') || '';
            if (p) sendPrompt(p);
        });
    }

    if (undoQuickBtn) {
        undoQuickBtn.addEventListener('click', function () {
            performRollback('', undoQuickBtn);
        });
    }

    if (resetChatBtn) {
        resetChatBtn.addEventListener('click', resetConversation);
    }

    // Tabs (Preview vs History)
    document.querySelectorAll('.ae-ai-tab').forEach(function (tab) {
        tab.addEventListener('click', function () {
            const target = tab.getAttribute('data-tab');
            document.querySelectorAll('.ae-ai-tab').forEach(function (t) {
                const active = t === tab;
                t.classList.toggle('is-active', active);
                t.setAttribute('aria-selected', active ? 'true' : 'false');
            });
            const prevBody = document.getElementById('ae-ai-tab-preview');
            const histBody = document.getElementById('ae-ai-tab-history');
            const vpCtrl   = document.getElementById('ae-ai-viewport-controls');
            if (prevBody) prevBody.hidden = target !== 'preview';
            if (histBody) histBody.hidden = target !== 'history';
            if (vpCtrl) vpCtrl.style.visibility = target === 'preview' ? 'visible' : 'hidden';
        });
    });

    // Viewport switcher
    document.querySelectorAll('.ae-ai-vp-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const vp = btn.getAttribute('data-vp') || 'desktop';
            document.querySelectorAll('.ae-ai-vp-btn').forEach(function (b) {
                b.classList.toggle('is-active', b === btn);
            });
            if (iframeStage) {
                iframeStage.className = 'ae-ai-iframe-stage is-' + vp;
            }
        });
    });

    if (reloadPrevBtn) {
        reloadPrevBtn.addEventListener('click', refreshLiveSite);
    }

    if (clearCssBtn) {
        clearCssBtn.addEventListener('click', function () {
            if (!confirm('Hapus seluruh Custom CSS tambahan yang pernah dibuat AI?')) return;
            postAjax('autoelite_ai_clear_css', {}).then(function (res) {
                if (res && res.success) {
                    addTextMessage('assistant', res.data.message || 'Custom CSS dibersihkan.', false);
                    refreshLiveSite();
                }
            });
        });
    }

    // Settings Modal bindings
    if (openSettingsBtn) openSettingsBtn.addEventListener('click', openSettingsModal);
    document.querySelectorAll('.ae-ai-trigger-settings').forEach(function (b) {
        b.addEventListener('click', openSettingsModal);
    });
    if (closeSettingsBtn) closeSettingsBtn.addEventListener('click', closeSettingsModal);
    if (settingsModal) {
        settingsModal.addEventListener('click', function (e) {
            if (e.target === settingsModal) closeSettingsModal();
        });
    }

    if (modelSelect && customModelWrap) {
        modelSelect.addEventListener('change', function () {
            customModelWrap.hidden = modelSelect.value !== '__custom__';
        });
    }

    if (settingsForm) {
        settingsForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const chosenModel = (modelSelect && modelSelect.value === '__custom__')
                ? (customModelInput ? customModelInput.value.trim() : '')
                : (modelSelect ? modelSelect.value : 'gemini-4-hydrogen');

            if (!chosenModel) {
                showNotice('error', 'Masukkan nama Model ID Gemini terlebih dahulu.');
                return;
            }

            if (saveSettingsBtn) saveSettingsBtn.disabled = true;
            postAjax('autoelite_ai_save_settings', {
                api_key: (apiKeyInput && !apiKeyInput.disabled) ? apiKeyInput.value.trim() : '',
                model: chosenModel
            }).then(function (res) {
                if (saveSettingsBtn) saveSettingsBtn.disabled = false;
                if (res && res.success && res.data) {
                    showNotice('success', res.data.message);
                    cfg.has_key = !!res.data.has_key;
                    cfg.model = res.data.model;
                    if (apiKeyInput && !apiKeyInput.disabled) {
                        apiKeyInput.value = '';
                        apiKeyInput.placeholder = res.data.has_key
                            ? 'Tersimpan: ' + res.data.masked_key + ' (kosongkan jika tidak ingin mengganti)'
                            : 'Tempelkan AIzaSy... dari Google AI Studio';
                    }
                    if (statusBadgeEl) {
                        statusBadgeEl.className = 'ae-ai-status-pill ' + (res.data.has_key ? 'is-ready' : 'is-warn');
                        statusBadgeEl.textContent = res.data.has_key
                            ? 'Gemini Terhubung (' + res.data.model + ')'
                            : 'API Key Belum Diatur';
                    }
                    if (emptyKeyBanner && res.data.has_key) {
                        emptyKeyBanner.style.display = 'none';
                    }
                } else {
                    showNotice('error', (res && res.data && res.data.message) ? res.data.message : 'Gagal menyimpan pengaturan.');
                }
            }).catch(function () {
                if (saveSettingsBtn) saveSettingsBtn.disabled = false;
                showNotice('error', 'Terjadi kesalahan jaringan saat menyimpan.');
            });
        });
    }

    if (clearKeyBtn) {
        clearKeyBtn.addEventListener('click', function () {
            if (!confirm('Hapus Gemini API Key yang tersimpan di server?')) return;
            postAjax('autoelite_ai_save_settings', {
                api_key: '__CLEAR__',
                model: cfg.model || 'gemini-4-hydrogen'
            }).then(function (res) {
                if (res && res.success) {
                    showNotice('success', 'API Key berhasil dihapus.');
                    cfg.has_key = false;
                    if (apiKeyInput) apiKeyInput.placeholder = 'Tempelkan AIzaSy... dari Google AI Studio';
                    if (statusBadgeEl) {
                        statusBadgeEl.className = 'ae-ai-status-pill is-warn';
                        statusBadgeEl.textContent = 'API Key Belum Diatur';
                    }
                }
            });
        });
    }

    if (testBtn) {
        testBtn.addEventListener('click', function () {
            testBtn.disabled = true;
            showNotice('success', 'Menguji koneksi ke Google Gemini API...');
            postAjax('autoelite_ai_test_connection', {}).then(function (res) {
                testBtn.disabled = false;
                if (res && res.success) {
                    showNotice('success', res.data.message + (res.data.reply ? ' — "' + res.data.reply + '"' : ''));
                } else {
                    showNotice('error', (res && res.data && res.data.message) ? res.data.message : 'Uji koneksi gagal.');
                }
            }).catch(function () {
                testBtn.disabled = false;
                showNotice('error', 'Gagal terhubung ke server.');
            });
        });
    }

    // Frontend drawer bindings + WP Admin Bar trigger
    if (fabBtn) {
        fabBtn.addEventListener('click', function () {
            setDrawerOpen(drawerEl ? drawerEl.hidden : true);
        });
    }
    if (drawerCloseBtn) {
        drawerCloseBtn.addEventListener('click', function () { setDrawerOpen(false); });
    }
    if (drawerBackdrop) {
        drawerBackdrop.addEventListener('click', function () { setDrawerOpen(false); });
    }
    const adminBarTrigger = document.querySelector('#wp-admin-bar-autoelite-ai-studio-bar a');
    if (adminBarTrigger && isFrontendDrawer) {
        adminBarTrigger.addEventListener('click', function (e) {
            e.preventDefault();
            setDrawerOpen(true);
        });
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeSettingsModal();
            setDrawerOpen(false);
        }
    });

    // Init
    resetConversation();
    renderHistory(cfg.history || []);
    if (window.location.hash === '#settings' && settingsModal) {
        openSettingsModal();
    }
})();
