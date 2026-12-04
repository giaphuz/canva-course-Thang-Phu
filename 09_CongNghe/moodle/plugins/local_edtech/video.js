/**
 * Toàn màn hình cho video tương tác. Plugin gốc chỉ dùng Fullscreen API: iPhone, một số trình duyệt nhúng và
 * trình duyệt bị chặn quyền sẽ không vào được toàn màn hình (và còn xoá luôn nút). Ở đây thử Fullscreen API trước,
 * nếu không được thì phóng khung video phủ kín màn hình bằng CSS (lớp "edt-fs").
 */
(function() {
    'use strict';
    if (!document.body.classList.contains('path-mod-interactivevideo')) {
        return;
    }
    var pseudo = false;
    var oldPad = '';

    var els = function() {
        return {
            w: document.getElementById('wrapper'),
            c: document.getElementById('interactivevideo-container'),
            v: document.getElementById('video-wrapper'),
            b: document.getElementById('fullscreen')
        };
    };

    var flipIcon = function(b) {
        var i = b && b.querySelector('i');
        if (i) {
            i.classList.toggle('bi-fullscreen');
            i.classList.toggle('bi-fullscreen-exit');
        }
    };

    var enter = function() {
        var e = els();
        if (!e.w || pseudo) { return; }
        pseudo = true;
        oldPad = e.v ? e.v.style.paddingBottom : '';
        e.w.classList.add('fullscreen', 'edt-fs');
        if (e.c) { e.c.classList.add('fullscreen'); }
        if (e.v) { e.v.style.paddingBottom = '0'; }
        document.body.classList.add('edt-fs-on');
        flipIcon(e.b);
        window.dispatchEvent(new Event('resize'));
    };

    var leave = function() {
        var e = els();
        if (!pseudo) { return; }
        pseudo = false;
        if (e.w) { e.w.classList.remove('fullscreen', 'edt-fs'); }
        if (e.c) { e.c.classList.remove('fullscreen'); }
        if (e.v) { e.v.style.paddingBottom = oldPad; }
        document.body.classList.remove('edt-fs-on');
        flipIcon(e.b);
        window.dispatchEvent(new Event('resize'));
    };

    document.addEventListener('click', function(ev) {
        var btn = ev.target.closest && ev.target.closest('#fullscreen');
        if (!btn) { return; }
        ev.preventDefault();
        ev.stopImmediatePropagation();
        var e = els();
        if (pseudo) { leave(); return; }
        if (document.fullscreenElement || document.webkitFullscreenElement) {
            (document.exitFullscreen || document.webkitExitFullscreen).call(document);
            return;
        }
        var req = e.w && (e.w.requestFullscreen || e.w.webkitRequestFullscreen);
        if (!req) { enter(); return; }
        try {
            var p = req.call(e.w);
            if (p && p.catch) { p.catch(enter); }
        } catch (err) {
            enter();
        }
    }, true);

    document.addEventListener('keydown', function(ev) {
        if (ev.key === 'Escape' && pseudo) { leave(); }
    });
}());
