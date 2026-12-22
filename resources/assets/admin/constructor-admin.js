/* BlokForge editor — vanilla JS, no dependencies.
   Cards are rendered server-side from block schemas; this file wires
   adding, ordering, collapsing, duplication, deletion, media upload,
   live preview (debounced) and saving. */
(function () {
    'use strict';
    var cfg = window.__cb || {};
    var list = document.getElementById('cb-list');
    var uidCounter = 0;
    var previewTimers = {};

    function $(sel, root) { return (root || document).querySelector(sel); }
    function $$(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); }

    function freshUid() { uidCounter += 1; return 'n' + Date.now().toString(36) + uidCounter; }

    /* ---------- bracket-name -> nested object ---------- */
    function parseName(name) {
        // blocks[uid][data][items][0][title] -> ['data','items','0','title']
        var parts = [];
        var re = /\[([^\]]*)\]/g, m;
        while ((m = re.exec(name))) parts.push(m[1]);
        return parts.slice(1); // drop uid
    }
    function setDeep(obj, parts, value) {
        var cur = obj;
        for (var i = 0; i < parts.length; i++) {
            var key = parts[i];
            var last = i === parts.length - 1;
            if (last) { cur[key] = value; return; }
            var nextIsIndex = /^\d+$/.test(parts[i + 1]);
            if (cur[key] === undefined) cur[key] = nextIsIndex ? [] : {};
            cur = cur[key];
        }
    }
    function collectCard(card) {
        var data = {};
        $$('input, select, textarea', card).forEach(function (el) {
            if (el.disabled || el.type === 'file' || !el.name) return;
            var parts = parseName(el.name);
            if (parts[0] !== 'data') return;
            var value;
            if (el.type === 'checkbox') value = el.checked;
            else value = el.value;
            setDeep(data, parts.slice(1), value);
        });
        return data;
    }

    /* ---------- live preview ---------- */
    function refreshPreview(card, immediate) {
        var uid = card.dataset.uid;
        clearTimeout(previewTimers[uid]);
        var run = function () {
            var inner = $('.cb-admin-preview__inner', card);
            if (!inner) return;
            fetch(cfg.urls.preview, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
                body: JSON.stringify({ type: card.dataset.type, data: collectCard(card) }),
            })
                .then(function (r) { return r.json(); })
                .then(function (res) {
                    inner.innerHTML = res.html || '<p class="cb-admin-preview__loading">Пустой блок</p>';
                    scalePreview(card);
                })
                .catch(function () { inner.innerHTML = '<p class="cb-admin-preview__loading">Не удалось обновить предпросмотр</p>'; });
        };
        if (immediate) run(); else previewTimers[uid] = setTimeout(run, 700);
    }
    function scalePreview(card) {
        var viewport = $('.cb-admin-preview__viewport', card);
        var inner = $('.cb-admin-preview__inner', card);
        if (!viewport || !inner) return;
        var width = viewport.clientWidth || 600;
        var scale = Math.min(1, width / (cfg.previewWidth || 1200));
        inner.style.width = (cfg.previewWidth || 1200) + 'px';
        inner.style.transform = 'scale(' + scale + ')';
        inner.style.transformOrigin = 'top left';
        viewport.style.height = (inner.scrollHeight * scale + 8) + 'px';
    }
    function refreshAllPreviews() { $$('.cb-admin-card', list).forEach(function (c, i) { setTimeout(function () { refreshPreview(c, true); }, i * 120); }); }

    /* ---------- card actions (delegated) ---------- */
    list.addEventListener('input', function (e) {
        var card = e.target.closest('.cb-admin-card');
        if (card) refreshPreview(card, false);
    });
    list.addEventListener('change', function (e) {
        var card = e.target.closest('.cb-admin-card');
        if (!card) return;
        if (e.target.classList.contains('cb-admin-media__fileinput')) { uploadMedia(e.target, card); return; }
        if (e.target.classList.contains('cb-admin-action__type')) { syncActionValue(e.target, card); }
        refreshPreview(card, false);
    });
    list.addEventListener('click', function (e) {
        var btn = e.target.closest('button');
        if (!btn) return;
        var card = btn.closest('.cb-admin-card');
        if (btn.classList.contains('cb-admin-card__collapse')) { card.classList.toggle('cb-admin-card--collapsed'); }
        else if (btn.classList.contains('cb-admin-card__delete')) { if (confirm('Удалить этот блок?')) { card.remove(); toggleEmpty(); } }
        else if (btn.classList.contains('cb-admin-card__duplicate')) { duplicateCard(card); }
        else if (btn.classList.contains('cb-admin-card__up')) { if (card.previousElementSibling) list.insertBefore(card, card.previousElementSibling); }
        else if (btn.classList.contains('cb-admin-card__down')) { if (card.nextElementSibling) list.insertBefore(card.nextElementSibling, card); }
        else if (btn.classList.contains('cb-admin-preview__refresh')) { refreshPreview(card, true); }
        else if (btn.classList.contains('cb-admin-repeater__add')) { addRepeaterRow(btn); }
        else if (btn.classList.contains('cb-admin-repeater__remove')) { var row = btn.closest('.cb-admin-repeater__row'); if (row) { row.remove(); refreshPreview(card, false); } }
        else if (btn.classList.contains('cb-admin-media__remove')) { clearMedia(btn, card); }
    });

    function toggleEmpty() { var empty = document.getElementById('cb-empty'); if (empty) empty.hidden = $$('.cb-admin-card', list).length > 0; }

    function rewriteNames(root, oldUid, newUid) {
        $$('[name]', root).forEach(function (el) { el.name = el.name.replace('blocks[' + oldUid + ']', 'blocks[' + newUid + ']'); });
    }
    function duplicateCard(card) {
        var clone = card.cloneNode(true);
        var newUid = freshUid();
        rewriteNames(clone, card.dataset.uid, newUid);
        clone.dataset.uid = newUid;
        delete clone.dataset.id;
        list.insertBefore(clone, card.nextSibling);
        toggleEmpty();
        refreshPreview(clone, true);
    }

    /* ---------- repeater rows ---------- */
    function addRepeaterRow(btn) {
        var repeater = btn.closest('.cb-admin-repeater');
        var rows = $('.cb-admin-repeater__rows', repeater);
        var tpl = $('.cb-admin-repeater__template', repeater);
        var index = rows.children.length;
        var max = parseInt(repeater.dataset.max || '0', 10);
        if (max && index >= max) { alert('Не больше ' + max + '.'); return; }
        var html = tpl.innerHTML.replace(/__INDEX__/g, String(index));
        var wrap = document.createElement('div');
        wrap.innerHTML = html;
        var row = wrap.firstElementChild;
        rows.appendChild(row);
        var title = $('.cb-admin-repeater__row-title', row);
        if (title) title.textContent = '#' + (index + 1);
    }

    /* ---------- action field: value control depends on type ---------- */
    function syncActionValue(select, card) {
        var type = select.value;
        var holder = select.closest('.cb-admin-action').querySelector('.cb-admin-action__value');
        if (!holder) return;
        var baseName = select.name.replace('[action][type]', '[action][value]');
        if (type === 'form') {
            var options = Object.keys(cfg.forms || {}).map(function (k) { return '<option value="' + k + '">' + cfg.forms[k] + '</option>'; }).join('');
            holder.innerHTML = '<select class="cb-admin-input" name="' + baseName + '">' + options + '</select>';
        } else if (type === 'none') {
            holder.innerHTML = '';
        } else {
            var ph = type === 'tel' ? '+375 …' : (type === 'anchor' ? 'id блока' : 'Значение');
            holder.innerHTML = '<input type="text" class="cb-admin-input" name="' + baseName + '" placeholder="' + ph + '">';
        }
        holder.dataset.actionType = type;
    }

    /* ---------- media upload ---------- */
    function uploadMedia(input, card) {
        var file = input.files && input.files[0];
        if (!file) return;
        var media = input.closest('.cb-admin-media');
        var warn = $('.cb-admin-field__warning', media);
        var fd = new FormData();
        fd.append('file', file);
        fd.append('block_type', card.dataset.type);
        fd.append('field', media.dataset.mediaField || '');
        fetch(cfg.urls.media, { method: 'POST', headers: { 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' }, body: fd })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j }; }); })
            .then(function (res) {
                if (!res.ok) {
                    var msg = (res.j.errors && res.j.errors.file) ? res.j.errors.file[0] : 'Не удалось загрузить файл.';
                    if (warn) { warn.textContent = msg; warn.hidden = false; }
                    return;
                }
                $('.cb-admin-media__value', media).value = res.j.path;
                var preview = $('.cb-admin-media__preview', media);
                if (file.type.indexOf('image/') === 0) preview.innerHTML = '<img src="' + res.j.url + '" alt="">';
                else preview.innerHTML = '<span class="cb-admin-media__file">' + file.name + '</span>';
                if (warn) {
                    if (res.j.warnings && res.j.warnings.length) { warn.textContent = res.j.warnings.join(' '); warn.hidden = false; }
                    else warn.hidden = true;
                }
                refreshPreview(card, false);
            })
            .catch(function () { if (warn) { warn.textContent = 'Ошибка сети при загрузке.'; warn.hidden = false; } });
    }
    function clearMedia(btn, card) {
        var media = btn.closest('.cb-admin-media');
        $('.cb-admin-media__value', media).value = '';
        $('.cb-admin-media__preview', media).innerHTML = '<span class="cb-admin-media__empty">Файл не выбран</span>';
        refreshPreview(card, false);
    }

    /* ---------- color picker <-> hex sync ---------- */
    document.addEventListener('input', function (e) {
        if (e.target.matches('[data-color-picker]')) {
            var hex = e.target.closest('.cb-admin-color').querySelector('.cb-admin-color__hex');
            if (hex) hex.value = e.target.value;
        }
    });

    /* ---------- drag order ---------- */
    var dragged = null;
    list.addEventListener('dragstart', function (e) {
        var handle = e.target.closest('.cb-admin-card__drag');
        if (!handle) { e.preventDefault(); return; }
        dragged = handle.closest('.cb-admin-card');
        e.dataTransfer.effectAllowed = 'move';
    });
    list.addEventListener('dragover', function (e) {
        if (!dragged) return;
        e.preventDefault();
        var over = e.target.closest('.cb-admin-card');
        if (over && over !== dragged) {
            var rect = over.getBoundingClientRect();
            if (e.clientY < rect.top + rect.height / 2) list.insertBefore(dragged, over);
            else list.insertBefore(dragged, over.nextSibling);
        }
    });
    list.addEventListener('dragend', function () { dragged = null; });

    /* ---------- add modal ---------- */
    var modal = document.getElementById('cb-modal');
    document.getElementById('cb-add-open').addEventListener('click', function () { modal.hidden = false; });
    $$('[data-cb-modal-close]', modal).forEach(function (el) { el.addEventListener('click', function () { modal.hidden = true; }); });
    $('#cb-modal-search').addEventListener('input', function (e) {
        var q = e.target.value.trim().toLowerCase();
        $$('.cb-admin-modal__type', modal).forEach(function (b) { b.style.display = !q || (b.dataset.title || '').indexOf(q) !== -1 ? '' : 'none'; });
    });
    $$('.cb-admin-modal__type', modal).forEach(function (b) {
        b.addEventListener('click', function () {
            var tpl = document.getElementById('cb-tpl-' + b.dataset.type);
            var clone = tpl.content.firstElementChild.cloneNode(true);
            var newUid = freshUid();
            rewriteNames(clone, 'new-' + b.dataset.type, newUid);
            clone.dataset.uid = newUid;
            list.appendChild(clone);
            modal.hidden = true;
            toggleEmpty();
            clone.scrollIntoView({ behavior: 'smooth', block: 'center' });
            refreshPreview(clone, true);
        });
    });

    /* ---------- save ---------- */
    var status = document.getElementById('cb-save-status');
    document.getElementById('cb-save').addEventListener('click', function () {
        var blocks = $$('.cb-admin-card', list).map(function (card) {
            return {
                id: card.dataset.id || null,
                type: card.dataset.type,
                is_active: !!$('.cb-admin-card__active-input', card).checked,
                data: card.classList.contains('cb-admin-card--readonly') ? {} : collectCard(card),
            };
        });
        status.textContent = 'Сохранение…';
        fetch(cfg.urls.update, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': cfg.csrf, 'Accept': 'application/json' },
            body: JSON.stringify({ blocks: blocks }),
        })
            .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, j: j, status: r.status }; }); })
            .then(function (res) {
                if (res.ok) { status.textContent = 'Сохранено ' + new Date().toLocaleTimeString(); refreshAllPreviews(); }
                else {
                    var msg = (res.j && res.j.message) || ('Ошибка ' + res.status);
                    status.textContent = 'Ошибка: ' + msg;
                }
            })
            .catch(function () { status.textContent = 'Ошибка сети при сохранении.'; });
    });

    window.addEventListener('resize', function () { $$('.cb-admin-card', list).forEach(scalePreview); });
    refreshAllPreviews();
})();
