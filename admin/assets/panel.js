// admin/assets/panel.js
(function() {
    'use strict';

    function csrfToken() {
        return window.PANEL_CSRF || (document.querySelector('input[name="_csrf"]') || {}).value || '';
    }

    function tjs(key, params) {
        var s = (window.PANEL_I18N && window.PANEL_I18N[key]) || key;
        if (params) {
            for (var k in params) {
                if (Object.prototype.hasOwnProperty.call(params, k)) {
                    s = s.split('{' + k + '}').join(String(params[k]));
                }
            }
        }
        return s;
    }

    function showToast(msg, kind) {
        var t = document.createElement('div');
        t.className = 'toast ' + (kind || 'success');
        t.textContent = msg;
        document.body.appendChild(t);
        setTimeout(function() { t.remove(); }, 3000);
    }

    function cssEscape(s) {
        return (window.CSS && CSS.escape) ? CSS.escape(s) : s.replace(/[^a-zA-Z0-9_-]/g, '\\$&');
    }

    function escapeRegex(s) { return s.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'); }

    function adminUrl(path) { return (window.ADMIN_URL || '/admin') + path; }
    function publicUrl(path) {
        if (!path) return '';
        if (/^https?:\/\//i.test(path)) return path;
        if (path.indexOf('mailto:') === 0 || path.indexOf('tel:') === 0) return path;
        if (path.charAt(0) !== '/') return path;
        return (window.BASE_URL || '') + path;
    }

    // ---- Editor: form submit via AJAX + dirty tracking ----
    var editorForm = document.getElementById('editor-form');
    var formDirty = false;
    var dirtyDot = document.getElementById('dirty-dot');
    function markDirty() {
        formDirty = true;
        if (dirtyDot) dirtyDot.hidden = false;
    }
    function clearDirty() {
        formDirty = false;
        if (dirtyDot) dirtyDot.hidden = true;
    }
    // Expose for inline save script to clear dirty state after successful save
    window.PanelClearDirty = function() { clearDirty(); };

    // Save logic is implemented inline in editor.php (window.PanelSave).
    // Here we just route Enter-key submit + capture other contexts to that.
    function handleEditorSubmit(e) {
        if (e && typeof e.preventDefault === 'function') e.preventDefault();
        if (e && typeof e.stopImmediatePropagation === 'function') e.stopImmediatePropagation();
        if (typeof window.PanelSave === 'function') window.PanelSave();
        return false;
    }

    if (editorForm) {
        editorForm.addEventListener('input',  markDirty, true);
        editorForm.addEventListener('change', markDirty, true);

        // Submit event catches Enter key in text inputs — routes to inline PanelSave
        editorForm.addEventListener('submit', handleEditorSubmit, true);

        window.addEventListener('beforeunload', function(e) {
            if (formDirty) {
                e.preventDefault();
                e.returnValue = tjs('editor.unsaved_warning');
                return tjs('editor.unsaved_warning');
            }
        });
    }

    // ---- Quill richtext init ----
    function initQuill(field) {
        if (typeof Quill === 'undefined') return;
        var host = field.querySelector('.quill-host');
        if (!host || host._initialized) return;
        var initial = host.dataset.initial || '';
        host.innerHTML = initial;
        var q = new Quill(host, {
            theme: 'snow',
            modules: {
                toolbar: [
                    [{ 'header': [2, 3, false] }],
                    ['bold', 'italic', 'underline'],
                    [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                    ['link', 'blockquote'],
                    ['clean']
                ]
            }
        });
        // text-change marks form dirty (Quill doesn't trigger native input events)
        q.on('text-change', function(_d, _o, source) {
            if (source === 'user') markDirty();
        });
        host._initialized = true;
        field._quill = q;
    }

    function initAllQuills(scope) {
        var nodes = (scope || document).querySelectorAll('.field-richtext');
        for (var i = 0; i < nodes.length; i++) initQuill(nodes[i]);
    }

    // ---- Sortable for list items ----
    function initSortableLists(scope) {
        if (typeof Sortable === 'undefined') return;
        var lists = (scope || document).querySelectorAll('.field-list');
        for (var i = 0; i < lists.length; i++) {
            var field = lists[i];
            var items = field.querySelector('.list-items');
            if (!items || items._sortable) continue;
            (function(f, el) {
                el._sortable = new Sortable(el, {
                    handle: '.drag-handle',
                    animation: 150,
                    onEnd: function() { reindexList(f); }
                });
            })(field, items);
        }
    }

    function reindexList(field) {
        var listName = field.dataset.listName;
        var items = field.querySelectorAll(':scope > .list-items > .list-item');
        var rxBase = new RegExp('^' + escapeRegex(listName) + '\\[\\d+\\]');
        for (var i = 0; i < items.length; i++) {
            items[i].dataset.idx = String(i);
            var inputs = items[i].querySelectorAll('[name]');
            for (var j = 0; j < inputs.length; j++) {
                var input = inputs[j];
                input.name = input.name.replace(rxBase, listName + '[' + i + ']');
            }
        }
    }

    // ---- Click delegation: list add/remove/collapse, delete page, modal, image remove ----
    document.addEventListener('click', function(e) {
        var t = e.target;

        if (t.matches && t.matches('.list-add')) {
            var field = t.closest('.field-list');
            var tplEl = field.querySelector('template.list-item-template');
            var items = field.querySelector('.list-items');
            var newIdx = items.querySelectorAll(':scope > .list-item').length;
            var html = tplEl.innerHTML.replace(/__IDX__/g, String(newIdx));
            var div = document.createElement('div');
            div.innerHTML = html.trim();
            var newItem = div.firstElementChild;
            items.appendChild(newItem);
            initAllQuills(newItem);
            attachImageHandlers(newItem);
            return;
        }

        if (t.matches && t.matches('.list-item-toggle')) {
            t.closest('.list-item').classList.toggle('collapsed');
            return;
        }

        if (t.matches && t.matches('.list-item-remove')) {
            var item = t.closest('.list-item');
            var fld = t.closest('.field-list');
            if (confirm(tjs('editor.list_remove_confirm'))) {
                item.remove();
                reindexList(fld);
            }
            return;
        }

        if (t.matches && t.matches('.delete-page-btn')) {
            var slug = t.dataset.slug;
            if (!confirm(tjs('dashboard.delete_confirm', { slug: slug }))) return;
            var fd = new FormData();
            fd.append('_csrf', csrfToken());
            fd.append('slug', slug);
            fetch(adminUrl('/api/delete-page'), { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.ok) location.reload();
                    else showToast(data.error || tjs('status.error'), 'error');
                })
                .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
            return;
        }

        if (t.id === 'add-page-btn') {
            var dlg = document.getElementById('add-page-dialog');
            if (dlg) dlg.showModal();
            return;
        }
        if (t.id === 'add-page-cancel') {
            var dlg2 = document.getElementById('add-page-dialog');
            if (dlg2) dlg2.close();
            return;
        }
        if (t.matches && t.matches('.image-remove')) {
            var ifield = t.closest('.field-image');
            var hidden = ifield.querySelector('input[type=hidden]');
            var preview = ifield.querySelector('.image-preview');
            var fileInput = ifield.querySelector('.image-file-input');
            if (hidden) hidden.value = '';
            if (preview) preview.innerHTML = '<span class="empty">' + tjs('editor.image_empty') + '</span>';
            if (fileInput) fileInput.value = '';
            return;
        }

        // Language switcher
        if (t.matches && t.matches('.lang-btn[data-locale]')) {
            var locale = t.dataset.locale;
            var fd2 = new FormData();
            fd2.append('_csrf', csrfToken());
            fd2.append('locale', locale);
            fetch(adminUrl('/api/set-locale'), { method: 'POST', body: fd2 })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.ok) location.reload();
                    else showToast(data.error || tjs('status.error'), 'error');
                })
                .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
            return;
        }
    });

    // ---- Add page form submit ----
    var addPageForm = document.getElementById('add-page-form');
    if (addPageForm) {
        addPageForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var errEl = document.getElementById('add-page-error');
            errEl.hidden = true;
            var fd = new FormData(addPageForm);
            fetch(adminUrl('/api/create-page'), { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.ok) {
                        location.href = adminUrl('/editor?slug=' + encodeURIComponent(data.slug));
                    } else {
                        errEl.textContent = data.error || tjs('status.error');
                        errEl.hidden = false;
                    }
                })
                .catch(function() {
                    errEl.textContent = tjs('editor.network_error');
                    errEl.hidden = false;
                });
        });
    }

    // ---- Image upload ----
    function attachImageHandlers(scope) {
        var fields = (scope || document).querySelectorAll('.field-image');
        for (var i = 0; i < fields.length; i++) {
            var field = fields[i];
            var input = field.querySelector('.image-file-input');
            if (!input || input._bound) continue;
            input._bound = true;
            (function(f, ip) {
                ip.addEventListener('change', function(e) {
                    var file = e.target.files[0];
                    if (!file) return;
                    var maxMb = parseInt(f.dataset.maxMb || '5', 10);
                    if (file.size > maxMb * 1024 * 1024) {
                        showToast(tjs('editor.upload_too_large', { mb: maxMb }), 'error');
                        ip.value = '';
                        return;
                    }
                    var fd = new FormData();
                    fd.append('_csrf', csrfToken());
                    fd.append('image', file);
                    fetch(adminUrl('/api/upload'), { method: 'POST', body: fd })
                        .then(function(r) { return r.json(); })
                        .then(function(data) {
                            if (data.ok && data.path) {
                                f.querySelector('input[type=hidden]').value = data.path;
                                f.querySelector('.image-preview').innerHTML =
                                    '<img src="' + publicUrl(data.path) + '" alt="">';
                                showToast(tjs('editor.upload_success'), 'success');
                            } else {
                                showToast(data.error || tjs('editor.upload_error'), 'error');
                            }
                        })
                        .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
                });
            })(field, input);
        }
    }

    // ─── Image library modal ───────────────────────────
    var libraryDialog = null;
    var libraryGrid = null;
    var libraryEmpty = null;
    var libraryTargetField = null;

    function openImageLibrary(targetField) {
        libraryDialog = libraryDialog || document.getElementById('image-library-dialog');
        libraryGrid   = libraryGrid   || document.getElementById('image-library-grid');
        libraryEmpty  = libraryEmpty  || document.getElementById('image-library-empty');
        if (!libraryDialog) return;
        libraryTargetField = targetField;
        libraryGrid.innerHTML = '<div class="image-library-loading">…</div>';
        libraryEmpty.hidden = true;
        libraryDialog.showModal();

        fetch(adminUrl('/api/images'), { credentials: 'same-origin' })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                libraryGrid.innerHTML = '';
                if (!data.ok || !data.images || !data.images.length) {
                    libraryEmpty.hidden = false;
                    return;
                }
                data.images.forEach(function(img) {
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'image-library-item';
                    btn.dataset.path = img.path;
                    btn.title = img.name;
                    btn.innerHTML = '<img src="' + publicUrl(img.path) + '" alt="" loading="lazy">';
                    libraryGrid.appendChild(btn);
                });
            })
            .catch(function() {
                libraryEmpty.hidden = false;
            });
    }

    function closeImageLibrary() {
        if (libraryDialog && libraryDialog.open) libraryDialog.close();
        libraryTargetField = null;
    }

    function pickFromLibrary(path) {
        if (!libraryTargetField) return;
        var hidden  = libraryTargetField.querySelector('input[type=hidden]');
        var preview = libraryTargetField.querySelector('.image-preview');
        if (hidden)  { hidden.value = path; markDirty(); }
        if (preview) preview.innerHTML = '<img src="' + publicUrl(path) + '" alt="">';
        closeImageLibrary();
    }

    document.addEventListener('click', function(e) {
        var t = e.target;
        if (t.closest && t.closest('.image-library-btn')) {
            e.preventDefault();
            var f = t.closest('.field-image');
            if (f) openImageLibrary(f);
            return;
        }
        if (t.id === 'image-library-cancel') {
            closeImageLibrary();
            return;
        }
        var libItem = t.closest && t.closest('.image-library-item');
        if (libItem) {
            pickFromLibrary(libItem.dataset.path);
            return;
        }
    });

    // ─── Sortable for pages table (dashboard) ──────────
    function initPagesSortable() {
        if (typeof Sortable === 'undefined') return;
        var tbody = document.getElementById('pages-tbody');
        if (!tbody || tbody._sortable) return;
        tbody._sortable = new Sortable(tbody, {
            handle: '.row-drag-handle',
            animation: 150,
            ghostClass: 'sortable-ghost',
            onEnd: function() {
                var fd = new FormData();
                fd.append('_csrf', csrfToken());
                tbody.querySelectorAll('tr').forEach(function(row) {
                    if (row.dataset.slug) fd.append('slugs[]', row.dataset.slug);
                });
                fetch(adminUrl('/api/reorder-pages'), { method: 'POST', body: fd })
                    .then(function(r) { return r.json(); })
                    .then(function(data) {
                        if (!data.ok) showToast(data.error || tjs('status.error'), 'error');
                    })
                    .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
            }
        });
    }

    // ─── Duplicate page ────────────────────────────────
    document.addEventListener('click', function(e) {
        var t = e.target;
        var btn = t.closest && t.closest('.duplicate-page-btn');
        if (!btn) return;
        var slug = btn.dataset.slug;
        var fd = new FormData();
        fd.append('_csrf', csrfToken());
        fd.append('slug', slug);
        fetch(adminUrl('/api/duplicate-page'), { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.ok) location.href = adminUrl('/editor?slug=' + encodeURIComponent(data.slug));
                else showToast(data.error || tjs('status.error'), 'error');
            })
            .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
    });

    // ─── Toggle page visibility ────────────────────────
    document.addEventListener('click', function(e) {
        var t = e.target;
        var btn = t.closest && t.closest('.toggle-visibility-btn');
        if (!btn) return;
        var slug = btn.dataset.slug;
        var fd = new FormData();
        fd.append('_csrf', csrfToken());
        fd.append('slug', slug);
        fetch(adminUrl('/api/toggle-page-visibility'), { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.ok) location.reload();
                else showToast(data.error || tjs('status.error'), 'error');
            })
            .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
    });

    // ─── Search (sidebar input → modal results) ────────
    var searchForm = document.getElementById('sidebar-search-form');
    var searchInput = document.getElementById('sidebar-search-input');
    var searchDialog = document.getElementById('search-dialog');
    var searchResultsEl = document.getElementById('search-dialog-results');

    function performSearch(q) {
        if (!q || q.length < 2 || !searchDialog) return;
        searchResultsEl.innerHTML = '<p class="search-loading">…</p>';
        if (!searchDialog.open) searchDialog.showModal();
        fetch(adminUrl('/api/search?q=' + encodeURIComponent(q)))
            .then(function(r) { return r.json(); })
            .then(function(data) {
                renderSearchResults(data.results || [], q);
            })
            .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
    }

    function renderSearchResults(results, q) {
        if (!results.length) {
            searchResultsEl.innerHTML = '<p class="search-empty">' + tjs('search.no_results', { q: q }) + '</p>';
            return;
        }
        var html = '<p class="search-count">' + tjs('search.results_count', { count: results.length }) + '</p>';
        results.forEach(function(r) {
            html += '<a href="' + adminUrl('/editor?slug=' + encodeURIComponent(r.slug)) + '" class="search-result">';
            html += '<div class="search-result-label">' + escapeHtml(r.label) + '</div>';
            r.hits.forEach(function(h) {
                html += '<div class="search-result-snippet"><span class="search-result-field">' + escapeHtml(h.field) + ':</span> ' + escapeHtml(h.snippet) + '</div>';
            });
            html += '</a>';
        });
        searchResultsEl.innerHTML = html;
    }

    function escapeHtml(s) {
        return String(s).replace(/[&<>"']/g, function(c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            e.preventDefault();
            performSearch(searchInput.value.trim());
        });
        var searchTimer = null;
        searchInput.addEventListener('input', function() {
            if (searchTimer) clearTimeout(searchTimer);
            var q = searchInput.value.trim();
            if (q.length < 2) {
                if (searchDialog && searchDialog.open) searchDialog.close();
                return;
            }
            searchTimer = setTimeout(function() { performSearch(q); }, 250);
        });
    }
    var searchClose = document.getElementById('search-dialog-close');
    if (searchClose) {
        searchClose.addEventListener('click', function() {
            if (searchDialog && searchDialog.open) searchDialog.close();
        });
    }

    // ─── Version history (editor) ──────────────────────
    var versionsBtn = document.getElementById('versions-btn');
    var versionsDialog = document.getElementById('versions-dialog');
    var versionsList = document.getElementById('versions-list');
    var versionsEmpty = document.getElementById('versions-empty');

    function fmtTimestamp(ts) {
        var d = new Date(ts * 1000);
        return d.toLocaleString();
    }

    if (versionsBtn) {
        versionsBtn.addEventListener('click', function() {
            versionsList.innerHTML = '<p class="search-loading">…</p>';
            versionsEmpty.hidden = true;
            versionsDialog.showModal();
            fetch(adminUrl('/api/page-versions?slug=' + encodeURIComponent(window.PANEL_SLUG)))
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    var versions = data.versions || [];
                    if (!versions.length) {
                        versionsList.innerHTML = '';
                        versionsEmpty.hidden = false;
                        return;
                    }
                    versionsList.innerHTML = versions.map(function(v) {
                        return '<div class="version-row">'
                            + '<span class="version-time">' + escapeHtml(fmtTimestamp(v.ts)) + '</span>'
                            + '<div style="display:flex;gap:.4em;">'
                            + '<button type="button" class="btn-ghost btn-sm version-diff-btn" data-ts="' + v.ts + '">'
                            + tjs('editor.versions_diff') + '</button>'
                            + '<button type="button" class="btn-secondary btn-sm version-restore-btn" data-ts="' + v.ts + '">'
                            + tjs('editor.versions_restore') + '</button>'
                            + '</div>'
                            + '</div>';
                    }).join('');
                });
        });
    }

    document.addEventListener('click', function(e) {
        var t = e.target;
        if (t.id === 'versions-close') {
            if (versionsDialog && versionsDialog.open) versionsDialog.close();
            return;
        }
        var rb = t.closest && t.closest('.version-restore-btn');
        if (rb) {
            if (!confirm(tjs('editor.versions_confirm'))) return;
            var fd = new FormData();
            fd.append('_csrf', csrfToken());
            fd.append('slug', window.PANEL_SLUG);
            fd.append('ts', rb.dataset.ts);
            fetch(adminUrl('/api/restore-version'), { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.ok) {
                        showToast(data.message || tjs('editor.versions_restored'), 'success');
                        clearDirty();
                        setTimeout(function() { location.reload(); }, 700);
                    } else {
                        showToast(data.error || tjs('status.error'), 'error');
                    }
                })
                .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
        }
    });

    // ─── Media library page ────────────────────────────
    var mediaList = document.getElementById('media-list');
    if (mediaList) {
        var allImages = [];
        function fmtBytes(b) {
            if (b < 1024) return b + ' B';
            if (b < 1048576) return (b / 1024).toFixed(1).replace('.', ',') + ' KB';
            return (b / 1048576).toFixed(1).replace('.', ',') + ' MB';
        }
        function renderMedia() {
            if (!allImages.length) {
                mediaList.innerHTML = '<p class="empty-state-msg">' + tjs('media.no_files') + '</p>';
                return;
            }
            var html = '<table class="pages-table media-table"><thead><tr>'
                + '<th class="col-handle"><input type="checkbox" id="media-select-all"></th>'
                + '<th>' + tjs('media.col_name') + '</th>'
                + '<th>' + tjs('media.col_size') + '</th>'
                + '<th>' + tjs('media.col_modified') + '</th>'
                + '<th>' + tjs('media.col_usage') + '</th>'
                + '</tr></thead><tbody>';
            allImages.forEach(function(img) {
                var usedIn = img.used_in || [];
                var usageHtml;
                if (!usedIn.length) {
                    usageHtml = '<span class="usage-unused">' + tjs('media.usage_unused') + '</span>';
                } else {
                    usageHtml = usedIn.map(function(u) {
                        return u.slug === '__site__' ? escapeHtml(u.label) : '<span class="usage-page">' + escapeHtml(u.label) + '</span>';
                    }).join(', ');
                }
                html += '<tr data-name="' + escapeHtml(img.name) + '" data-used="' + (usedIn.length ? '1' : '0') + '">'
                    + '<td class="col-handle"><input type="checkbox" class="media-row-check"></td>'
                    + '<td><div class="media-name-cell"><img src="' + publicUrl(img.path) + '" alt="" class="media-thumb"><span>' + escapeHtml(img.name) + '</span></div></td>'
                    + '<td>' + fmtBytes(img.size) + '</td>'
                    + '<td>' + escapeHtml(new Date(img.mtime * 1000).toLocaleDateString()) + '</td>'
                    + '<td>' + usageHtml + '</td>'
                    + '</tr>';
            });
            html += '</tbody></table>';
            mediaList.innerHTML = html;
            updateMediaActionButtons();
        }
        function updateMediaActionButtons() {
            var selBtn = document.getElementById('media-delete-selected-btn');
            var unusedBtn = document.getElementById('media-delete-unused-btn');
            if (selBtn) {
                var checked = mediaList.querySelectorAll('.media-row-check:checked').length;
                selBtn.disabled = checked === 0;
                selBtn.dataset.count = checked;
            }
            if (unusedBtn) {
                var unused = mediaList.querySelectorAll('tr[data-used="0"]').length;
                unusedBtn.disabled = unused === 0;
                unusedBtn.dataset.count = unused;
            }
        }
        fetch(adminUrl('/api/images?with_usage=1'))
            .then(function(r) { return r.json(); })
            .then(function(data) {
                allImages = data.images || [];
                renderMedia();
            })
            .catch(function() { showToast(tjs('editor.network_error'), 'error'); });

        mediaList.addEventListener('change', function(e) {
            if (e.target.id === 'media-select-all') {
                var checked = e.target.checked;
                mediaList.querySelectorAll('.media-row-check').forEach(function(cb) { cb.checked = checked; });
            }
            updateMediaActionButtons();
        });

        function bulkDelete(names) {
            if (!names.length) return;
            if (!confirm(tjs('media.confirm_delete', { count: names.length }))) return;
            var fd = new FormData();
            fd.append('_csrf', csrfToken());
            names.forEach(function(n) { fd.append('names[]', n); });
            fetch(adminUrl('/api/delete-images'), { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.ok) location.reload();
                    else showToast(data.error || tjs('status.error'), 'error');
                })
                .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
        }

        var delSelBtn = document.getElementById('media-delete-selected-btn');
        if (delSelBtn) {
            delSelBtn.addEventListener('click', function() {
                var names = [];
                mediaList.querySelectorAll('.media-row-check:checked').forEach(function(cb) {
                    var row = cb.closest('tr');
                    if (row && row.dataset.name) names.push(row.dataset.name);
                });
                bulkDelete(names);
            });
        }
        var delUnusedBtn = document.getElementById('media-delete-unused-btn');
        if (delUnusedBtn) {
            delUnusedBtn.addEventListener('click', function() {
                var names = [];
                mediaList.querySelectorAll('tr[data-used="0"]').forEach(function(row) {
                    if (row.dataset.name) names.push(row.dataset.name);
                });
                bulkDelete(names);
            });
        }
    }

    // ─── Site settings form ────────────────────────────
    var settingsForm = document.getElementById('settings-form');
    if (settingsForm) {
        settingsForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var status = document.getElementById('settings-status');
            status.textContent = tjs('status.saving');
            status.className = 'form-status';
            var fd = new FormData(settingsForm);
            fetch(adminUrl('/api/site-settings'), { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.ok) {
                        status.textContent = data.message || tjs('settings.saved');
                        status.className = 'form-status success';
                    } else {
                        status.textContent = data.error || tjs('status.error');
                        status.className = 'form-status error';
                    }
                })
                .catch(function() {
                    status.textContent = tjs('editor.network_error');
                    status.className = 'form-status error';
                });
        });
    }

    // ─── Change password form (account page) ───────────
    var cpForm = document.getElementById('change-password-form');
    if (cpForm) {
        cpForm.addEventListener('submit', function(e) {
            e.preventDefault();
            var status = document.getElementById('cp-status');
            status.textContent = tjs('status.saving');
            status.className = 'form-status';
            var fd = new FormData(cpForm);
            fetch(adminUrl('/api/change-password'), { method: 'POST', body: fd })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.ok) {
                        status.textContent = data.message || tjs('account.password_changed');
                        status.className = 'form-status success';
                        cpForm.reset();
                    } else {
                        status.textContent = data.error || tjs('status.error');
                        status.className = 'form-status error';
                    }
                })
                .catch(function() {
                    status.textContent = tjs('editor.network_error');
                    status.className = 'form-status error';
                });
        });
    }

    // ─── Keyboard shortcuts ────────────────────────────
    var shortcutsDialog = document.getElementById('shortcuts-dialog');
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === '/') {
            e.preventDefault();
            if (shortcutsDialog) shortcutsDialog.showModal();
            return;
        }
        if (e.key === 'Escape') {
            document.querySelectorAll('dialog[open]').forEach(function(d) { d.close(); });
            return;
        }
        if ((e.ctrlKey || e.metaKey) && (e.key === 'p' || e.key === 'P')) {
            var preview = document.querySelector('.main-header .actions a[target="_blank"]');
            if (preview) {
                e.preventDefault();
                window.open(preview.href, '_blank');
            }
        }
    });
    var shortcutsClose = document.getElementById('shortcuts-close');
    if (shortcutsClose) shortcutsClose.addEventListener('click', function() {
        if (shortcutsDialog && shortcutsDialog.open) shortcutsDialog.close();
    });

    // ─── Auto-save to localStorage (editor only) ───────
    var AUTOSAVE_INTERVAL = 20000;
    var AUTOSAVE_KEY = 'panel_autosave_' + (window.PANEL_SLUG || '');

    function serializeEditor() {
        if (!editorForm) return null;
        document.querySelectorAll('.field-richtext').forEach(function(field) {
            var name = field.dataset.richtextName;
            var ed = field._quill;
            if (ed && name) {
                var hidden = field.querySelector('input[type=hidden][name="' + cssEscape(name) + '"]');
                if (hidden) hidden.value = ed.root.innerHTML;
            }
        });
        var fd = new FormData(editorForm);
        var obj = {};
        fd.forEach(function(value, key) {
            if (key.indexOf('_csrf') === 0) return;
            if (obj[key] !== undefined) {
                if (!Array.isArray(obj[key])) obj[key] = [obj[key]];
                obj[key].push(value);
            } else {
                obj[key] = value;
            }
        });
        return obj;
    }

    function restoreEditor(obj) {
        if (!editorForm || !obj) return;
        Object.keys(obj).forEach(function(key) {
            if (Array.isArray(obj[key])) return;
            var inputs = editorForm.querySelectorAll('[name="' + cssEscape(key) + '"]');
            inputs.forEach(function(input) {
                if (input.type === 'file' || input.type === 'submit') return;
                input.value = obj[key];
                var rtField = input.closest('.field-richtext');
                if (rtField && rtField._quill) rtField._quill.root.innerHTML = obj[key];
                if (input.type === 'hidden') {
                    var imgField = input.closest('.field-image');
                    if (imgField) {
                        var preview = imgField.querySelector('.image-preview');
                        if (preview) {
                            preview.innerHTML = obj[key]
                                ? '<img src="' + publicUrl(obj[key]) + '" alt="">'
                                : '<span class="empty">' + tjs('editor.image_empty') + '</span>';
                        }
                    }
                }
            });
        });
        markDirty();
    }

    function showAutosaveBanner(saved) {
        var banner = document.createElement('div');
        banner.className = 'autosave-banner';
        var ageMin = Math.round((Date.now() - saved.ts) / 60000);
        var ageStr = ageMin < 1 ? '<1m' : (ageMin < 60 ? ageMin + 'm' : Math.floor(ageMin / 60) + 'h');
        banner.innerHTML = '<span>' + tjs('editor.autosave_found') + ' <em>' + tjs('editor.autosave_age', { when: ageStr }) + '</em></span>'
            + '<button type="button" class="btn-primary btn-sm" id="autosave-restore">' + tjs('editor.autosave_restore') + '</button>'
            + '<button type="button" class="btn-ghost btn-sm" id="autosave-dismiss">' + tjs('editor.autosave_dismiss') + '</button>';
        var content = document.querySelector('.main-content');
        if (content) content.insertBefore(banner, content.firstChild);
        document.getElementById('autosave-restore').addEventListener('click', function() {
            restoreEditor(saved.data);
            banner.remove();
        });
        document.getElementById('autosave-dismiss').addEventListener('click', function() {
            try { localStorage.removeItem(AUTOSAVE_KEY); } catch (e) {}
            banner.remove();
        });
    }

    if (editorForm && window.PANEL_SLUG) {
        try {
            var saved = localStorage.getItem(AUTOSAVE_KEY);
            if (saved) {
                var data = JSON.parse(saved);
                if (data && data.ts && (Date.now() - data.ts) < 7 * 24 * 3600 * 1000) {
                    setTimeout(function() { showAutosaveBanner(data); }, 50);
                }
            }
        } catch (e) {}
        setInterval(function() {
            if (!formDirty) return;
            try {
                var snapshot = serializeEditor();
                if (snapshot) localStorage.setItem(AUTOSAVE_KEY, JSON.stringify({ ts: Date.now(), data: snapshot }));
            } catch (e) {}
        }, AUTOSAVE_INTERVAL);
        var origClearDirty2 = clearDirty;
        clearDirty = function() {
            origClearDirty2();
            try { localStorage.removeItem(AUTOSAVE_KEY); } catch (e) {}
        };
    }

    // ─── Drag-drop file upload zone ────────────────────
    document.addEventListener('dragover', function(e) {
        var t = e.target.closest && e.target.closest('[data-drop-target]');
        if (!t) return;
        e.preventDefault();
        t.classList.add('drop-active');
    });
    document.addEventListener('dragleave', function(e) {
        var t = e.target.closest && e.target.closest('[data-drop-target]');
        if (t) t.classList.remove('drop-active');
    });
    document.addEventListener('drop', function(e) {
        var t = e.target.closest && e.target.closest('[data-drop-target]');
        if (!t) return;
        e.preventDefault();
        t.classList.remove('drop-active');
        var field = t.closest('.field-image');
        if (!field) return;
        var files = e.dataTransfer && e.dataTransfer.files;
        if (!files || !files.length) return;
        uploadImageFile(field, files[0]);
    });

    function uploadImageFile(field, file) {
        var maxMb = parseInt(field.dataset.maxMb || '5', 10);
        if (file.size > maxMb * 1024 * 1024) {
            showToast(tjs('editor.upload_too_large', { mb: maxMb }), 'error');
            return;
        }
        var fd = new FormData();
        fd.append('_csrf', csrfToken());
        fd.append('image', file);
        fetch(adminUrl('/api/upload'), { method: 'POST', body: fd })
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (data.ok && data.path) {
                    field.querySelector('input[type=hidden]').value = data.path;
                    field.querySelector('.image-preview').innerHTML = '<img src="' + publicUrl(data.path) + '" alt="">';
                    showToast(tjs('editor.upload_success'), 'success');
                    markDirty();
                } else {
                    showToast(data.error || tjs('editor.upload_error'), 'error');
                }
            })
            .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
    }

    // ─── Embed preview ─────────────────────────────────
    function renderEmbedPreview(field) {
        var input = field.querySelector('input[type=url]');
        var preview = field.querySelector('.embed-preview');
        if (!input || !preview) return;
        var url = (input.value || '').trim();
        if (!url) { preview.hidden = true; preview.innerHTML = ''; return; }
        var html = embedHtml(url);
        if (html) { preview.hidden = false; preview.innerHTML = html; }
        else { preview.hidden = true; preview.innerHTML = ''; }
    }
    function embedHtml(url) {
        var ytMatch = url.match(/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([\w-]{11})/);
        if (ytMatch) return '<div class="embed-frame"><iframe src="https://www.youtube.com/embed/' + ytMatch[1] + '" allowfullscreen frameborder="0"></iframe></div>';
        var vmMatch = url.match(/vimeo\.com\/(?:video\/)?(\d+)/);
        if (vmMatch) return '<div class="embed-frame"><iframe src="https://player.vimeo.com/video/' + vmMatch[1] + '" allowfullscreen frameborder="0"></iframe></div>';
        if (/google\.[a-z.]+\/maps|maps\.google\.[a-z.]+|maps\.app\.goo\.gl/.test(url)) {
            return '<div class="embed-frame"><iframe src="' + url + '" allowfullscreen frameborder="0"></iframe></div>';
        }
        return null;
    }
    document.addEventListener('input', function(e) {
        if (e.target.closest && e.target.closest('.field-embed')) {
            renderEmbedPreview(e.target.closest('.field-embed'));
        }
    });

    // ─── Image lightbox (media library) ────────────────
    var lightboxDialog = document.getElementById('lightbox-dialog');
    var lightboxImage = document.getElementById('lightbox-image');
    document.addEventListener('click', function(e) {
        var thumb = e.target.closest && e.target.closest('.media-thumb');
        if (!thumb || !lightboxDialog || !lightboxImage) return;
        e.preventDefault();
        e.stopPropagation();
        lightboxImage.src = thumb.src;
        lightboxImage.alt = thumb.alt || '';
        lightboxDialog.showModal();
    });
    var lightboxClose = document.getElementById('lightbox-close');
    if (lightboxClose) lightboxClose.addEventListener('click', function() { lightboxDialog.close(); });
    if (lightboxDialog) lightboxDialog.addEventListener('click', function(e) {
        if (e.target === lightboxDialog) lightboxDialog.close();
    });

    // ─── Internal link picker (url fields) ─────────────
    var linkPickerDialog = document.getElementById('link-picker-dialog');
    var linkPickerList = document.getElementById('link-picker-list');
    var linkPickerTarget = null;

    function injectLinkPickButtons() {
        document.querySelectorAll('.field input[data-url-field]').forEach(function(inp) {
            if (inp._pickerInjected || !window.PANEL_PAGES) return;
            inp._pickerInjected = true;
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'btn-ghost btn-sm link-pick-btn';
            btn.textContent = tjs('editor.link_pick_btn');
            btn.addEventListener('click', function() { openLinkPicker(inp); });
            inp.parentNode.insertBefore(btn, inp.nextSibling);
        });
    }
    function openLinkPicker(input) {
        if (!linkPickerDialog) return;
        linkPickerTarget = input;
        var pages = window.PANEL_PAGES || [];
        if (!pages.length) {
            linkPickerList.innerHTML = '<p class="search-empty">—</p>';
        } else {
            linkPickerList.innerHTML = pages.map(function(p) {
                var url = p.slug === 'home' ? '/' : '/' + p.slug;
                return '<button type="button" class="link-pick-item" data-url="' + escapeHtml(url) + '">'
                    + '<span class="link-pick-label">' + escapeHtml(p.label) + '</span>'
                    + '<span class="link-pick-url">' + escapeHtml(url) + '</span>'
                    + '</button>';
            }).join('');
        }
        linkPickerDialog.showModal();
    }
    document.addEventListener('click', function(e) {
        if (e.target.id === 'link-picker-cancel') {
            if (linkPickerDialog && linkPickerDialog.open) linkPickerDialog.close();
            return;
        }
        var item = e.target.closest && e.target.closest('.link-pick-item');
        if (item && linkPickerTarget) {
            linkPickerTarget.value = item.dataset.url;
            linkPickerTarget.dispatchEvent(new Event('input', { bubbles: true }));
            if (linkPickerDialog && linkPickerDialog.open) linkPickerDialog.close();
        }
    });

    // ─── Diff view for versions ────────────────────────
    document.addEventListener('click', function(e) {
        var btn = e.target.closest && e.target.closest('.version-diff-btn');
        if (!btn) return;
        var ts = btn.dataset.ts;
        fetch(adminUrl('/api/version-content?slug=' + encodeURIComponent(window.PANEL_SLUG) + '&ts=' + ts))
            .then(function(r) { return r.json(); })
            .then(function(data) {
                if (!data.ok) { showToast(data.error || tjs('status.error'), 'error'); return; }
                renderDiff(data.version || {}, data.current || {});
            })
            .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
    });

    function renderDiff(versionContent, currentContent) {
        var allKeys = {};
        Object.keys(versionContent).forEach(function(k) { allKeys[k] = 1; });
        Object.keys(currentContent).forEach(function(k) { allKeys[k] = 1; });
        var html = '<h4 style="margin:0 0 1em">' + tjs('editor.versions_diff_heading') + '</h4>';
        var anyDiff = false;
        Object.keys(allKeys).forEach(function(k) {
            var oldStr = stringifyVal(versionContent[k]);
            var newStr = stringifyVal(currentContent[k]);
            if (oldStr === newStr) return;
            anyDiff = true;
            html += '<div class="diff-block">'
                + '<div class="diff-key">' + escapeHtml(k) + '</div>'
                + '<div class="diff-old">' + escapeHtml(truncateStr(oldStr, 300)) + '</div>'
                + '<div class="diff-new">' + escapeHtml(truncateStr(newStr, 300)) + '</div>'
                + '</div>';
        });
        if (!anyDiff) html += '<p class="search-empty">' + tjs('editor.versions_no_changes') + '</p>';
        var versionsList = document.getElementById('versions-list');
        if (versionsList) versionsList.innerHTML = html;
    }
    function stringifyVal(v) {
        if (v == null) return '';
        if (typeof v === 'string') return v;
        try { return JSON.stringify(v); } catch (e) { return String(v); }
    }
    function truncateStr(s, n) { return s.length > n ? s.substring(0, n) + '…' : s; }

    // ─── Messages page ─────────────────────────────────
    var messagesList = document.getElementById('messages-list');
    if (messagesList) {
        function renderMessages(items) {
            if (!items.length) {
                messagesList.innerHTML = '<p class="empty-state-msg">' + tjs('messages.empty') + '</p>';
                return;
            }
            messagesList.innerHTML = items.map(function(m) {
                var when = new Date(m.ts * 1000).toLocaleString();
                var hdr = '<div class="msg-meta">'
                    + '<strong>' + escapeHtml(m.name) + '</strong>'
                    + (m.email ? ' · <a href="mailto:' + encodeURIComponent(m.email) + '">' + escapeHtml(m.email) + '</a>' : '')
                    + (m.phone ? ' · <a href="tel:' + encodeURIComponent(m.phone) + '">' + escapeHtml(m.phone) + '</a>' : '')
                    + ' · <span class="msg-when">' + escapeHtml(when) + '</span>'
                    + (m.read ? '' : ' · <span class="msg-unread">' + tjs('messages.unread_badge') + '</span>')
                    + '</div>';
                var booking = '';
                if (m.service || m.preferred_date) {
                    booking = '<div class="msg-booking">';
                    if (m.service)        booking += '<strong>Usługa:</strong> ' + escapeHtml(m.service);
                    if (m.service && m.preferred_date) booking += ' · ';
                    if (m.preferred_date) booking += '<strong>Preferowany termin:</strong> ' + escapeHtml(m.preferred_date);
                    booking += '</div>';
                }
                var body = '<div class="msg-body">' + escapeHtml(m.message).replace(/\n/g, '<br>') + '</div>';
                var actions = '<div class="msg-actions">'
                    + '<button type="button" class="btn-secondary btn-sm msg-toggle-read-btn" data-id="' + m.id + '" data-action="' + (m.read ? 'mark_unread' : 'mark_read') + '">'
                    + (m.read ? tjs('messages.btn_mark_unread') : tjs('messages.btn_mark_read'))
                    + '</button>'
                    + '<button type="button" class="btn-danger btn-sm msg-delete-btn" data-id="' + m.id + '">' + tjs('messages.btn_delete') + '</button>'
                    + '</div>';
                return '<article class="message-card' + (m.read ? '' : ' unread') + '">' + hdr + booking + body + actions + '</article>';
            }).join('');
        }
        function loadMessages() {
            fetch(adminUrl('/api/messages'))
                .then(function(r) { return r.json(); })
                .then(function(data) { renderMessages(data.messages || []); })
                .catch(function() { showToast(tjs('editor.network_error'), 'error'); });
        }
        loadMessages();
        document.addEventListener('click', function(e) {
            var t = e.target;
            var b1 = t.closest && t.closest('.msg-toggle-read-btn');
            var b2 = t.closest && t.closest('.msg-delete-btn');
            if (b1) {
                var fd = new FormData();
                fd.append('_csrf', csrfToken());
                fd.append('id', b1.dataset.id);
                fd.append('action', b1.dataset.action);
                fetch(adminUrl('/api/message-update'), { method: 'POST', body: fd })
                    .then(function(r) { return r.json(); })
                    .then(function(data) { if (data.ok) loadMessages(); else showToast(data.error || tjs('status.error'), 'error'); });
            } else if (b2) {
                if (!confirm(tjs('messages.confirm_delete'))) return;
                var fd = new FormData();
                fd.append('_csrf', csrfToken());
                fd.append('id', b2.dataset.id);
                fd.append('action', 'delete');
                fetch(adminUrl('/api/message-update'), { method: 'POST', body: fd })
                    .then(function(r) { return r.json(); })
                    .then(function(data) { if (data.ok) loadMessages(); else showToast(data.error || tjs('status.error'), 'error'); });
            }
        });
    }

    // ---- Init on load ----
    function init() {
        initAllQuills();
        initSortableLists();
        initPagesSortable();
        attachImageHandlers();
        injectLinkPickButtons();
        document.querySelectorAll('.field-embed').forEach(renderEmbedPreview);
        // Collapse all but first list-item by default for cleaner editor
        var lists = document.querySelectorAll('.field-list');
        for (var i = 0; i < lists.length; i++) {
            var items = lists[i].querySelectorAll(':scope > .list-items > .list-item');
            for (var j = 1; j < items.length; j++) {
                items[j].classList.add('collapsed');
            }
        }
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
