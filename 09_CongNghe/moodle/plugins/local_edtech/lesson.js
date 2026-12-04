/**
 * Gọn các trang đọc của khoá (module "Trang"): chia nội dung dài thành từng bước nhỏ, bỏ ghi chú nội bộ,
 * bỏ emoji, biến ô ☐ thành ô tick lưu trên máy. Không sửa nội dung trong cơ sở dữ liệu: chỉ đổi cách hiển thị.
 * Chạy khi trang có lớp body "edtech-skin" và vùng nội dung của module Trang.
 */
(function() {
    'use strict';
    if (!document.body.classList.contains('edtech-skin') || !document.body.classList.contains('path-mod-page')) {
        return;
    }
    var root = document.querySelector('#region-main .box .no-overflow, #region-main .no-overflow');
    if (!root || root.dataset.edtLesson) {
        return;
    }
    root.dataset.edtLesson = '1';
    var $$ = function(sel, el) { return Array.prototype.slice.call((el || root).querySelectorAll(sel)); };
    var el = function(tag, cls, html) {
        var e = document.createElement(tag);
        if (cls) { e.className = cls; }
        if (html) { e.innerHTML = html; }
        return e;
    };
    var key = 'edt-lesson-' + location.pathname + location.search;
    var store = {
        get: function(k) { try { return JSON.parse(localStorage.getItem(key + k) || 'null'); } catch (e) { return null; } },
        set: function(k, v) { try { localStorage.setItem(key + k, JSON.stringify(v)); } catch (e) { /* bỏ qua */ } }
    };

    /* 1. Bỏ emoji (giữ ✓ và ☐) trong chữ của trang. */
    var emoji = /[\u{1F000}-\u{1FAFF}\u{2300}-\u{23FF}\u{2600}-\u{27BF}\u{2B00}-\u{2BFF}\u{FE0F}\u{200D}]/gu;
    var keep = {'✓': 1, '☐': 1};
    var walker = document.createTreeWalker(root, NodeFilter.SHOW_TEXT);
    var nodes = [];
    while (walker.nextNode()) { nodes.push(walker.currentNode); }
    nodes.forEach(function(n) {
        if (n.parentNode && /^(STYLE|SCRIPT|TEXT)$/i.test(n.parentNode.nodeName)) { return; }
        var t = n.nodeValue.replace(emoji, function(c) { return keep[c] ? c : ''; });
        if (t !== n.nodeValue) { n.nodeValue = t.replace(/^\s+/, ''); }
    });

    /* Tiêu đề trang có số khoanh tròn đứng đầu (①, ②, ③): bỏ cho gọn. */
    Array.prototype.slice.call(document.querySelectorAll('#page-header h1, #page-header h2, .page-context-header h1')).forEach(function(h) {
        h.childNodes.forEach(function(n) {
            if (n.nodeType === 3) { n.nodeValue = n.nodeValue.replace(/^\s*[①-⑳⓪]\s*/, ''); }
        });
    });
    document.title = document.title.replace(/[①-⑳]\s*/, '');

    /* Bỏ tên tiếng Anh của mô hình 4C ở phụ đề từng bước ("Connect · khoảng 1 phút" thành "khoảng 1 phút"). */
    $$('.cv-step small').forEach(function(s) {
        s.textContent = s.textContent.replace(/^\s*(Connect|Concept|Concrete|Conclusion)\s*·\s*/i, '');
    });

    /* Bỏ nhãn nội bộ ([ẢNH MINH HOẠ SẼ BỔ SUNG]...) và dấu chấm giữa đứng ngay trước nó. */
    $$('.edtech-demo').forEach(function(d) {
        var p = d.previousSibling;
        if (p && p.nodeType === 3) { p.nodeValue = p.nodeValue.replace(/\s*[·•-]\s*$/, ''); }
        d.remove();
    });

    /* 2. Bỏ phần dành cho đội sản xuất và ghi chú nháp. */
    $$('details').forEach(function(d) {
        if (/đội sản xuất|Lesson Mapping/i.test(d.textContent)) { d.remove(); }
    });
    $$('.cv-video').forEach(function(v) { v.remove(); });
    $$('.cv-chips span').forEach(function(s, i) {
        if (i > 0) { s.remove(); }
    });

    /* 3. Ô tick thật cho phiếu hướng dẫn. */
    $$('.cv-table td').forEach(function(td, i) {
        if (td.textContent.trim() !== '☐') { return; }
        var id = 'c' + i;
        var cb = el('input');
        cb.type = 'checkbox';
        cb.className = 'cv-tick';
        cb.setAttribute('aria-label', 'Đã làm xong bước này');
        cb.checked = !!store.get(id);
        cb.addEventListener('change', function() { store.set(id, cb.checked); });
        td.textContent = '';
        td.appendChild(cb);
    });

    /* 4. Chia thành từng bước. Trang kiểu .cv có .cv-step; trang thường chia theo tiêu đề h3. */
    var cv = root.querySelector('.cv');
    var panes = [];
    var head;
    if (cv && cv.querySelector('.cv-step')) {
        head = el('div', 'cv-head');
        var cur = null;
        Array.prototype.slice.call(cv.childNodes).forEach(function(n) {
            if (n.nodeType === 1 && n.classList.contains('cv-step')) {
                cur = {title: n.querySelector('h3') ? n.querySelector('h3').textContent : 'Bước', sub: n.querySelector('small') ? n.querySelector('small').textContent : '', nodes: [n]};
                panes.push(cur);
            } else if (cur) {
                cur.nodes.push(n);
            } else {
                head.appendChild(n);
            }
        });
        cv.innerHTML = '';
        cv.appendChild(head);
    } else {
        var holder = root;
        if (root.children.length === 1 && root.firstElementChild.tagName === 'DIV' && !root.firstElementChild.querySelector('.cv')) {
            holder = root.firstElementChild;
        }
        var kids = Array.prototype.slice.call(holder.childNodes);
        var heads = kids.filter(function(n) { return n.nodeType === 1 && /^H[2-4]$/.test(n.nodeName); });
        if (heads.length < 2 || root.textContent.length < 1200) { return; }
        var lvl = null;
        ['H2', 'H3', 'H4'].forEach(function(L) {
            if (!lvl && heads.filter(function(h) { return h.nodeName === L; }).length >= 3) { lvl = L; }
        });
        if (!lvl) { return; }
        head = el('div', 'cv-head');
        var cur2 = null;
        kids.forEach(function(n) {
            if (n.nodeType === 1 && n.nodeName === lvl) {
                cur2 = {title: n.textContent, sub: '', nodes: [n]};
                panes.push(cur2);
            } else if (cur2) {
                cur2.nodes.push(n);
            } else {
                head.appendChild(n);
            }
        });
        holder.innerHTML = '';
        cv = el('div', 'cv cv-plain');
        holder.appendChild(cv);
        cv.appendChild(head);
    }
    if (panes.length < 2) { return; }

    var tabs = el('div', 'cv-tabs');
    tabs.setAttribute('role', 'tablist');
    var wrap = el('div', 'cv-panes');
    var buttons = [];
    var els = [];
    var show = function(i, scroll) {
        panes.forEach(function(p, j) {
            els[j].hidden = j !== i;
            buttons[j].classList.toggle('is-on', j === i);
            buttons[j].classList.toggle('is-done', j < i);
            buttons[j].setAttribute('aria-selected', j === i ? 'true' : 'false');
        });
        store.set('step', i);
        if (scroll) {
            tabs.scrollIntoView({behavior: 'smooth', block: 'start'});
        }
    };
    panes.forEach(function(p, i) {
        var b = el('button', 'cv-tab', '<span>' + (i + 1) + '</span><b>' + p.title.replace(/</g, '&lt;') + '</b>');
        b.type = 'button';
        b.setAttribute('role', 'tab');
        b.addEventListener('click', function() { show(i, true); });
        tabs.appendChild(b);
        buttons.push(b);
        var pane = el('section', 'cv-pane');
        p.nodes.forEach(function(n) { pane.appendChild(n); });
        var nav = el('div', 'cv-pane-nav');
        if (i > 0) {
            var back = el('button', 'btn btn-secondary', 'Quay lại: ' + panes[i - 1].title.replace(/</g, '&lt;'));
            back.type = 'button';
            back.addEventListener('click', function() { show(i - 1, true); });
            nav.appendChild(back);
        }
        if (i < panes.length - 1) {
            var next = el('button', 'btn btn-primary', 'Tiếp: ' + panes[i + 1].title.replace(/</g, '&lt;'));
            next.type = 'button';
            next.addEventListener('click', function() { show(i + 1, true); });
            nav.appendChild(next);
        }
        pane.appendChild(nav);
        wrap.appendChild(pane);
        els.push(pane);
    });
    cv.appendChild(tabs);
    cv.appendChild(wrap);
    var saved = store.get('step');
    show(typeof saved === 'number' && saved < panes.length ? saved : 0, false);
}());
