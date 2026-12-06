// This file is part of Moodle - https://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.

/**
 * Giao diện riêng của khoá Canva: ếch Tếch, ô ôn tập kiểu Anki, chuỗi ngày học, âm thanh, cài đặt,
 * góp ý, lời thoại video, trang đăng nhập/đăng ký.
 *
 * Viết dạng AMD thuần (không cần bước build). File amd/build/app.min.js là bản sao của file này.
 *
 * @module     local_edtech/app
 * @copyright  2026 CLB EdTech Bách Khoa
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
/* eslint-disable */
define('local_edtech/app', ['core/ajax'], function(Ajax) {
    'use strict';

    var CFG = {prefs: {}};
    var reduce = false;

    var $ = function(sel, root) { return (root || document).querySelector(sel); };
    var $$ = function(sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };
    var call = function(method, args, nologin) {
        return Ajax.call([{methodname: method, args: args || {}}], true, !nologin)[0];
    };
    var esc = function(s) {
        return String(s).replace(/[&<>"']/g, function(c) {
            return {'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c];
        });
    };

    // ------------------------------------------------------------------ Âm thanh (tổng hợp bằng Web Audio, bản DEMO)
    var Sound = (function() {
        var ctx = null, musicNodes = null, musicTimer = null, master = {};
        function getCtx() {
            if (!ctx) {
                var C = window.AudioContext || window.webkitAudioContext;
                if (!C) { return null; }
                ctx = new C();
            }
            if (ctx.state === 'suspended') { ctx.resume(); }
            return ctx;
        }
        function vol(kind) {
            var p = CFG.prefs || {};
            if (kind === 'sfx') { return p.sfx ? (p.sfxvol || 0) / 100 : 0; }
            if (kind === 'voice') { return p.voice ? (p.voicevol || 0) / 100 : 0; }
            if (kind === 'music') { return p.music ? (p.musicvol || 0) / 100 : 0; }
            return 0;
        }
        function note(c, dest, freq, t, dur, type, peak, freqEnd) {
            var o = c.createOscillator(), g = c.createGain();
            o.type = type || 'sine';
            o.frequency.setValueAtTime(freq, t);
            if (freqEnd) { o.frequency.exponentialRampToValueAtTime(freqEnd, t + dur); }
            g.gain.setValueAtTime(0.0001, t);
            g.gain.exponentialRampToValueAtTime(peak || 0.3, t + 0.012);
            g.gain.exponentialRampToValueAtTime(0.0001, t + dur);
            o.connect(g); g.connect(dest);
            o.start(t); o.stop(t + dur + 0.05);
        }
        function sfx(name) {
            var v = vol('sfx'), c;
            if (!v || !(c = getCtx())) { return; }
            var out = c.createGain(), t = c.currentTime;
            out.gain.value = v * 0.6; out.connect(c.destination);
            if (name === 'click') { note(c, out, 1100, t, 0.06, 'triangle', 0.25); }
            else if (name === 'success') { note(c, out, 659, t, 0.14); note(c, out, 988, t + 0.09, 0.22); }
            else if (name === 'error') { note(c, out, 260, t, 0.22, 'square', 0.08, 170); }
            else if (name === 'star') { [1047, 1319, 1568, 2093].forEach(function(f, i) { note(c, out, f, t + i * 0.06, 0.18, 'sine', 0.22); }); }
            else if (name === 'streak') { [523, 659, 784, 1047, 1319].forEach(function(f, i) { note(c, out, f, t + i * 0.09, i === 4 ? 0.5 : 0.16, 'triangle', 0.25); }); }
            else if (name === 'pop') { note(c, out, 420, t, 0.08, 'sine', 0.3, 900); }
            else if (name === 'open') { note(c, out, 520, t, 0.08, 'sine', 0.2, 780); }
        }
        function ribbit() {
            var v = vol('voice'), c;
            if (!v || !(c = getCtx())) { return; }
            var t = c.currentTime, out = c.createGain();
            out.gain.value = v * 0.55; out.connect(c.destination);
            [0, 0.2].forEach(function(off, i) {
                var o = c.createOscillator(), f = c.createBiquadFilter(), g = c.createGain(), lfo = c.createOscillator(), lg = c.createGain();
                o.type = 'sawtooth';
                o.frequency.setValueAtTime(i ? 210 : 170, t + off);
                o.frequency.exponentialRampToValueAtTime(i ? 150 : 115, t + off + 0.16);
                f.type = 'bandpass'; f.frequency.value = 850; f.Q.value = 6;
                lfo.frequency.value = 38; lg.gain.value = 0.5; lfo.connect(lg); lg.connect(g.gain);
                g.gain.setValueAtTime(0.0001, t + off);
                g.gain.exponentialRampToValueAtTime(0.7, t + off + 0.02);
                g.gain.exponentialRampToValueAtTime(0.0001, t + off + 0.17);
                o.connect(f); f.connect(g); g.connect(out);
                o.start(t + off); lfo.start(t + off); o.stop(t + off + 0.2); lfo.stop(t + off + 0.2);
            });
        }
        // Nhạc nền: bốn hợp âm êm (Cmaj7 - Am7 - Fmaj7 - G6) và vài nốt rải, lặp lại.
        var CHORDS = [[261.6, 329.6, 392.0, 493.9], [220.0, 261.6, 329.6, 392.0], [174.6, 220.0, 261.6, 329.6], [196.0, 246.9, 293.7, 329.6]];
        function musicStart() {
            var c = getCtx();
            if (!c || musicNodes) { return; }
            master.gain = c.createGain(); master.gain.gain.value = 0;
            master.filter = c.createBiquadFilter(); master.filter.type = 'lowpass'; master.filter.frequency.value = 1400;
            master.filter.connect(master.gain); master.gain.connect(c.destination);
            musicNodes = true;
            var step = 0;
            var play = function() {
                var cc = getCtx(), t = cc.currentTime, chord = CHORDS[step % 4];
                chord.forEach(function(f) {
                    [-4, 4].forEach(function(det) {
                        var o = cc.createOscillator(), g = cc.createGain();
                        o.type = 'triangle'; o.frequency.value = f / 2; o.detune.value = det;
                        g.gain.setValueAtTime(0.0001, t);
                        g.gain.linearRampToValueAtTime(0.05, t + 1.2);
                        g.gain.linearRampToValueAtTime(0.0001, t + 4.2);
                        o.connect(g); g.connect(master.filter); o.start(t); o.stop(t + 4.3);
                    });
                });
                for (var i = 0; i < 4; i++) {
                    if (Math.random() < 0.6) {
                        var o2 = cc.createOscillator(), g2 = cc.createGain(), tt = t + 0.5 + i * 0.9;
                        o2.type = 'sine'; o2.frequency.value = chord[Math.floor(Math.random() * 4)] * 2;
                        g2.gain.setValueAtTime(0.0001, tt); g2.gain.exponentialRampToValueAtTime(0.06, tt + 0.02);
                        g2.gain.exponentialRampToValueAtTime(0.0001, tt + 1.1);
                        o2.connect(g2); g2.connect(master.filter); o2.start(tt); o2.stop(tt + 1.2);
                    }
                }
                step++;
            };
            play();
            musicTimer = setInterval(play, 4000);
            musicVolume();
        }
        function musicStop() {
            if (musicTimer) { clearInterval(musicTimer); musicTimer = null; }
            if (master.gain) {
                var c = getCtx();
                master.gain.gain.linearRampToValueAtTime(0, c.currentTime + 0.6);
                var g = master.gain;
                setTimeout(function() { try { g.disconnect(); } catch (e) { /* đã ngắt */ } }, 800);
            }
            master = {}; musicNodes = null;
        }
        function musicVolume() {
            if (!master.gain) { return; }
            var c = getCtx();
            master.gain.gain.linearRampToValueAtTime(vol('music') * 0.9, c.currentTime + 0.5);
        }
        return {sfx: sfx, ribbit: ribbit, musicStart: musicStart, musicStop: musicStop, musicVolume: musicVolume,
            playing: function() { return !!musicNodes; }};
    })();

    // ------------------------------------------------------------------ Thông báo nhỏ, pháo giấy
    function toast(text, pose) {
        var box = $('[data-region="edtech-toasts"]');
        if (!box || !text) { return; }
        var el = document.createElement('div');
        el.className = 'edtech-toast';
        el.innerHTML = '<img src="' + esc((CFG.frogs || {})[pose || 'cheer'] || '') + '" alt="" width="40" height="40"><p>' + esc(text) + '</p>';
        box.appendChild(el);
        requestAnimationFrame(function() { el.classList.add('is-in'); });
        setTimeout(function() { el.classList.remove('is-in'); setTimeout(function() { el.remove(); }, 400); }, 5200);
    }

    function confetti(originEl) {
        if (reduce) { return; }
        var canvas = document.createElement('canvas'), c = canvas.getContext('2d');
        canvas.className = 'edtech-confetti';
        canvas.width = window.innerWidth; canvas.height = window.innerHeight;
        document.body.appendChild(canvas);
        var r = originEl ? originEl.getBoundingClientRect() : {left: innerWidth / 2, top: innerHeight / 3, width: 0, height: 0};
        var ox = r.left + r.width / 2, oy = r.top + r.height / 2;
        var colors = ['#00C4CC', '#5A32FA', '#FF4B4B', '#FFC800', '#FF9600'];
        var parts = [];
        for (var i = 0; i < 90; i++) {
            var a = Math.random() * Math.PI * 2, s = 4 + Math.random() * 7;
            parts.push({x: ox, y: oy, vx: Math.cos(a) * s, vy: Math.sin(a) * s - 5, w: 5 + Math.random() * 6, h: 3 + Math.random() * 4,
                r: Math.random() * 6, vr: (Math.random() - 0.5) * 0.4, col: colors[i % colors.length]});
        }
        var t0 = performance.now();
        (function frame(t) {
            c.clearRect(0, 0, canvas.width, canvas.height);
            parts.forEach(function(p) {
                p.vy += 0.22; p.vx *= 0.99; p.x += p.vx; p.y += p.vy; p.r += p.vr;
                c.save(); c.translate(p.x, p.y); c.rotate(p.r); c.fillStyle = p.col; c.fillRect(-p.w / 2, -p.h / 2, p.w, p.h); c.restore();
            });
            if (t - t0 < 2200) { requestAnimationFrame(frame); } else { canvas.remove(); }
        })(t0);
    }

    // ------------------------------------------------------------------ Bảng nổi (góp ý, cài đặt)
    var openPanel = null, opener = null;
    function showPanel(panel, btn) {
        if (openPanel && openPanel !== panel) { hidePanel(); }
        openPanel = panel; opener = btn || document.activeElement;
        panel.hidden = false;
        requestAnimationFrame(function() { panel.classList.add('is-open'); });
        if (btn) { btn.setAttribute('aria-expanded', 'true'); }
        var f = panel.querySelector('textarea, input:not([type=hidden]), button');
        if (f) { setTimeout(function() { f.focus(); }, 60); }
        Sound.sfx('open');
    }
    function hidePanel() {
        if (!openPanel) { return; }
        var p = openPanel;
        p.classList.remove('is-open');
        setTimeout(function() { p.hidden = true; }, 220);
        $$('[aria-controls="' + p.id + '"]').forEach(function(b) { b.setAttribute('aria-expanded', 'false'); });
        openPanel = null;
        if (opener && opener.focus) { opener.focus(); }
    }
    function initPanels() {
        document.addEventListener('keydown', function(e) { if (e.key === 'Escape') { hidePanel(); } });
        document.addEventListener('click', function(e) {
            if (openPanel && !openPanel.contains(e.target) && !e.target.closest('[aria-controls="' + openPanel.id + '"]')) { hidePanel(); }
            if (e.target.closest('[data-action="edtech-panel-close"]')) { hidePanel(); }
        });
        var fab = $('[data-action="edtech-feedback-toggle"]'), fb = $('#edtech-feedback');
        if (fab && fb) {
            fab.addEventListener('click', function() { if (openPanel === fb) { hidePanel(); } else { showPanel(fb, fab); } });
        }
    }

    function initFeedback() {
        var form = $('[data-region="edtech-feedback-form"]');
        if (!form) { return; }
        var status = $('[data-region="edtech-feedback-status"]');
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var msg = form.message.value.trim();
            if (msg.length < 3) { status.textContent = 'Bạn viết thêm vài chữ nhé.'; form.message.focus(); return; }
            var kind = (form.querySelector('input[name=kind]:checked') || {}).value || 'gopy';
            var btn = form.querySelector('button[type=submit]');
            btn.disabled = true; status.textContent = 'Đang gửi…';
            call('local_edtech_send_feedback', {kind: kind, message: msg, email: form.email ? form.email.value.trim() : '',
                pageurl: location.href}, !CFG.loggedin).then(function(r) {
                status.textContent = r.text;
                if (r.ok) { form.message.value = ''; Sound.sfx('success'); toast(r.text, 'letter'); setTimeout(hidePanel, 1400); }
                return r;
            }).catch(function() {
                status.textContent = 'Chưa gửi được. Thử lại sau ít phút nhé.';
            }).then(function() { btn.disabled = false; });
        });
    }

    // ------------------------------------------------------------------ Sáng / tối
    function resolveMode(mode) {
        if (mode === 'auto') { return window.matchMedia && matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'; }
        return mode === 'dark' ? 'dark' : 'light';
    }
    function currentMode() {
        var root = document.documentElement;
        return root.getAttribute('data-colourmode') || root.getAttribute('data-bs-theme') || 'light';
    }
    function setMode(mode) {
        var core = $('[data-action="set-colourmode"][data-colourmode="' + mode + '"]');
        if (core && CFG.loggedin) {
            core.click();
        } else {
            var root = document.documentElement;
            root.setAttribute('data-colourmode', mode);
            root.setAttribute('data-bs-theme', resolveMode(mode));
            var secure = location.protocol === 'https:' ? '; Secure' : '';
            document.cookie = 'theme_boost_colourmode=' + mode + '; path=/; max-age=31536000; SameSite=Lax' + secure;
            if (CFG.loggedin) {
                call('core_user_set_user_preferences', {preferences: [{name: 'theme_boost_colourmode', value: mode, userid: 0}]})
                    .catch(function() { /* bỏ qua */ });
            }
        }
        syncModeButtons();
    }
    function syncModeButtons() {
        var mode = currentMode();
        $$('[data-region="edtech-theme"] [data-mode]').forEach(function(b) { b.setAttribute('aria-checked', b.dataset.mode === mode ? 'true' : 'false'); });
    }

    // ------------------------------------------------------------------ Cài đặt
    var saveTimer = null;
    function savePrefs() {
        clearTimeout(saveTimer);
        saveTimer = setTimeout(function() {
            call('local_edtech_save_prefs', {prefs: JSON.stringify(CFG.prefs)}).catch(function() { /* bỏ qua */ });
        }, 500);
    }
    function applyPrefs() {
        var root = document.documentElement;
        reduce = !!CFG.prefs.reducemotion || (window.matchMedia && matchMedia('(prefers-reduced-motion: reduce)').matches);
        if (CFG.prefs.reducemotion) { root.setAttribute('data-edtech-motion', 'reduce'); } else { root.removeAttribute('data-edtech-motion'); }
        if (CFG.prefs.font === 'lg' || CFG.prefs.font === 'xl') { root.setAttribute('data-edtech-font', CFG.prefs.font); } else { root.removeAttribute('data-edtech-font'); }
        if (CFG.prefs.music) { if (Sound.playing()) { Sound.musicVolume(); } } else if (Sound.playing()) { Sound.musicStop(); }
    }
    function initSettings() {
        if (!CFG.loggedin) { return; }
        var panel = $('#edtech-settings');
        if (!panel) { return; }
        // Nút bánh răng cạnh ảnh đại diện.
        var nav = $('#usernavigation') || $('.navbar .usernav') || $('.navbar-nav.ms-auto');
        if (nav && !$('.edtech-navbtn')) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.className = 'edtech-navbtn';
            btn.setAttribute('aria-label', 'Cài đặt âm thanh và giao diện');
            btn.setAttribute('aria-controls', 'edtech-settings');
            btn.setAttribute('aria-expanded', 'false');
            btn.innerHTML = '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><path fill="currentColor" d="M19.4 13a7.6 7.6 0 0 0 0-2l2.1-1.6-2-3.4-2.5 1a7.4 7.4 0 0 0-1.7-1L15 3.3h-4L10.7 6a7.4 7.4 0 0 0-1.7 1l-2.5-1-2 3.4L6.6 11a7.6 7.6 0 0 0 0 2l-2.1 1.6 2 3.4 2.5-1a7.4 7.4 0 0 0 1.7 1l.3 2.7h4l.3-2.7a7.4 7.4 0 0 0 1.7-1l2.5 1 2-3.4zM13 15.5a3.5 3.5 0 1 1 0-7 3.5 3.5 0 0 1 0 7z" transform="translate(-1 0)"/></svg>';
            var um = nav.querySelector('[data-region="usermenu"], .usermenu-container, .usermenu');
            if (um) { nav.insertBefore(btn, um); } else { nav.appendChild(btn); }
            btn.addEventListener('click', function(e) {
                e.stopPropagation();
                if (openPanel === panel) { hidePanel(); } else { syncModeButtons(); showPanel(panel, btn); }
            });
        }
        panel.addEventListener('click', function(e) {
            var m = e.target.closest('[data-mode]');
            if (m) { setMode(m.dataset.mode); Sound.sfx('click'); }
            var f = e.target.closest('[data-font]');
            if (f) {
                CFG.prefs.font = f.dataset.font;
                $$('[data-font]', panel).forEach(function(b) { b.setAttribute('aria-checked', b === f ? 'true' : 'false'); });
                applyPrefs(); savePrefs(); Sound.sfx('click');
            }
            if (e.target.closest('[data-action="edtech-sound-test"]')) { Sound.sfx('success'); setTimeout(Sound.ribbit, 350); }
        });
        $$('[data-pref]', panel).forEach(function(input) {
            input.addEventListener(input.type === 'range' ? 'input' : 'change', function() {
                var k = input.dataset.pref;
                CFG.prefs[k] = input.type === 'checkbox' ? (input.checked ? 1 : 0) : parseInt(input.value, 10);
                if (k === 'music' && CFG.prefs.music) { Sound.musicStart(); }
                applyPrefs(); savePrefs();
                if (k === 'sfx' && input.checked) { Sound.sfx('success'); }
                if (k === 'voice' && input.checked) { Sound.ribbit(); }
            });
        });
        syncModeButtons();
    }

    // Trình duyệt chỉ cho phát âm thanh sau thao tác đầu tiên của người dùng.
    function initMusicGesture() {
        if (!CFG.loggedin || !CFG.prefs.music) { return; }
        var start = function() {
            Sound.musicStart();
            document.removeEventListener('pointerdown', start);
            document.removeEventListener('keydown', start);
        };
        document.addEventListener('pointerdown', start);
        document.addEventListener('keydown', start);
    }

    // ------------------------------------------------------------------ Ếch Tếch ở trang khoá học
    function typeText(el, html) {
        if (reduce) { el.innerHTML = html; return; }
        var tmp = document.createElement('div');
        tmp.innerHTML = html;
        var full = tmp.textContent;
        el.innerHTML = '';
        el.setAttribute('aria-busy', 'true');
        var i = 0;
        var timer = setInterval(function() {
            i += 2;
            el.textContent = full.slice(0, i);
            if (i >= full.length) { clearInterval(timer); el.innerHTML = html; el.removeAttribute('aria-busy'); }
        }, 18);
    }
    function openCourseIndex() {
        var t = $('[data-toggler="drawers"][data-target="theme_boost-drawers-courseindex"]')
            || $('.drawer-toggler.drawer-left-toggle button') || $('[data-target="theme_boost-drawers-courseindex"]');
        if (t && !$('#theme_boost-drawers-courseindex.show')) { t.click(); }
    }
    function pointToIndex(on) {
        var tries = 0;
        var find = function() {
            var links = $$('#courseindex a.courseindex-link, #courseindex .courseindex-section-title a');
            var target = links.filter(function(a) { return /mở đầu/i.test(a.textContent); })[0];
            if (target) {
                var item = target.closest('.courseindex-section-title') || target.closest('li') || target;
                item.classList.toggle('edtech-pulse', on);
            } else if (tries++ < 20) {
                setTimeout(find, 400);
            }
        };
        find();
    }
    function initHero() {
        var hero = $('#edtech-hero');
        if (!hero) { return; }
        var main = $('#region-main [role="main"]') || $('#region-main') || $('#page-content');
        if (!main) { return; }
        main.insertBefore(hero, main.firstChild);
        hero.hidden = false;
        var lines = [];
        try { lines = JSON.parse(hero.getAttribute('data-lines') || '[]'); } catch (e) { lines = []; }
        var img = $('.edtech-hero__frog', hero), text = $('.edtech-hero__text', hero), dots = $$('.edtech-hero__dots span', hero);
        var idx = 0, auto = null, hover = false;
        var show = function(i, sound) {
            idx = (i + lines.length) % lines.length;
            var l = lines[idx];
            if (!l) { return; }
            dots.forEach(function(d, k) { d.classList.toggle('is-on', k === idx); });
            if (img.getAttribute('src') !== l.pose) {
                img.classList.remove('is-pop'); void img.offsetWidth; img.classList.add('is-pop');
                img.src = l.pose;
            } else if (!reduce) {
                img.classList.remove('is-hop'); void img.offsetWidth; img.classList.add('is-hop');
            }
            typeText(text, l.text);
            hero.classList.toggle('is-pointing', !!l.pointer);
            pointToIndex(!!l.pointer);
            if (sound) { Sound.ribbit(); }
        };
        if (CFG.prefs && CFG.prefs.frog === 0) { hero.classList.add('is-quiet'); }
        show(0, false);
        if (lines.length > 1 && !reduce) {
            auto = setInterval(function() { if (!hover && document.visibilityState === 'visible') { show(idx + 1, false); } }, 9000);
        }
        hero.addEventListener('mouseenter', function() { hover = true; });
        hero.addEventListener('mouseleave', function() { hover = false; });
        hero.addEventListener('click', function(e) {
            if (e.target.closest('[data-action="edtech-frog"]')) { show(idx + 1, true); }
            if (e.target.closest('[data-action="edtech-open-index"]')) { openCourseIndex(); pointToIndex(true); }
            var all = e.target.closest('[data-action="edtech-showall"]');
            if (all) {
                var root = document.documentElement, showing = !root.hasAttribute('data-edtech-hero');
                if (showing) { root.setAttribute('data-edtech-hero', '1'); } else { root.removeAttribute('data-edtech-hero'); }
                all.setAttribute('aria-expanded', showing ? 'false' : 'true');
                all.textContent = showing ? 'Xem toàn bộ nội dung khoá ở trang này' : 'Thu gọn, chỉ để ếch Tếch';
            }
        });
        // Người mới: ếch chào bằng tiếng kêu sau thao tác đầu tiên (trình duyệt chặn âm thanh tự phát).
        if (hero.classList.contains('is-new')) {
            var once = function() { Sound.ribbit(); document.removeEventListener('pointerdown', once); };
            document.addEventListener('pointerdown', once);
        }
    }

    // ------------------------------------------------------------------ Cột phải: ôn tập, chuỗi, thẻ bảo vệ, bảng xếp hạng
    function renderReview(box, p) {
        var body = $('[data-region="edtech-review-body"]', box), chip = $('[data-region="edtech-due"]', box);
        if (chip) { chip.textContent = p.due + ' câu đến hạn'; }
        // Ô ở cột phải chỉ báo số câu; câu hỏi hiện trong popup giữa màn hình.
        box.classList.toggle('is-due', p.due > 0);
        var num = $('[data-region="edtech-due-num"]', box), go = $('[data-action="edtech-review-open"]', box);
        if (num) { num.textContent = p.due; }
        if (go) { go.hidden = !p.hascard; }
        if (!p.hascard) {
            body.innerHTML = p.total
                ? '<div class="edtech-empty is-done"><i class="edt-i3d edt-i3d--dau-tick edt-i3d--lg" aria-hidden="true"></i><p>Hết câu cần ôn rồi! ' + esc(p.nextdue || '') + '</p></div>'
                : '<div class="edtech-empty"><i class="edt-i3d edt-i3d--bong-den edt-i3d--lg" aria-hidden="true"></i><p>Câu hỏi từ <b>bài kiểm tra nhanh</b> sẽ về đây để bạn ôn.</p></div>';
            return;
        }
        var c = p.card;
        var html = '<div class="edtech-q">' + c.question + '</div>'
            + (c.mode === 'multi' ? '<p class="edtech-muted">Chọn tất cả đáp án đúng.</p>' : '')
            + '<ul class="edtech-opts" role="list">';
        c.options.forEach(function(o) {
            html += '<li><button type="button" class="edtech-opt" data-correct="' + (o.correct ? 1 : 0) + '">' + o.text + '</button></li>';
        });
        html += '</ul>';
        if (c.mode === 'multi') { html += '<button type="button" class="edtech-btn edtech-btn--soft edtech-btn--block" data-action="edtech-check">Kiểm tra</button>'; }
        html += '<div class="edtech-grades" hidden><p class="edtech-grades__title"></p><div class="edtech-grades__row">';
        c.grades.forEach(function(g) {
            html += '<button type="button" class="edtech-grade edtech-grade--' + g.grade + '" data-grade="' + g.grade + '"><b>' + esc(g.label) + '</b><small>' + esc(g.interval) + '</small></button>';
        });
        html += '</div></div>';
        body.innerHTML = html;
        body.classList.remove('is-in'); void body.offsetWidth; body.classList.add('is-in');

        var opts = $$('.edtech-opt', body), grades = $('.edtech-grades', body), answered = false;
        var reveal = function() {
            if (answered) { return; }
            answered = true;
            var ok = true;
            opts.forEach(function(o) {
                var correct = o.dataset.correct === '1', picked = o.classList.contains('is-picked');
                if (correct !== picked) { ok = false; }
                o.classList.add(correct ? 'is-correct' : (picked ? 'is-wrong' : 'is-dim'));
                o.disabled = true;
            });
            var check = $('[data-action="edtech-check"]', body);
            if (check) { check.remove(); }
            Sound.sfx(ok ? 'success' : 'error');
            $('.edtech-grades__title', body).textContent = ok ? 'Đúng rồi! Câu này với bạn thế nào?' : 'Chưa đúng. Hẹn ôn lại sớm nhé.';
            $$('.edtech-grade', body).forEach(function(g) {
                if (!ok && (g.dataset.grade === 'good' || g.dataset.grade === 'easy')) { g.disabled = true; }
                if ((ok && g.dataset.grade === 'good') || (!ok && g.dataset.grade === 'again')) { g.classList.add('is-suggested'); }
            });
            grades.hidden = false;
        };
        opts.forEach(function(o) {
            o.addEventListener('click', function() {
                if (answered) { return; }
                if (c.mode === 'multi') { o.classList.toggle('is-picked'); Sound.sfx('click'); return; }
                o.classList.add('is-picked'); reveal();
            });
        });
        var check = $('[data-action="edtech-check"]', body);
        if (check) { check.addEventListener('click', reveal); }
        $$('.edtech-grade', body).forEach(function(g) {
            g.addEventListener('click', function() {
                $$('.edtech-grade', body).forEach(function(x) { x.disabled = true; });
                Sound.sfx('click');
                call('local_edtech_srs_answer', {cardid: c.id, grade: g.dataset.grade}).then(function(next) {
                    renderReview(box, next);
                    return next;
                }).catch(function() { toast('Chưa lưu được, thử lại nhé.', 'magnifier'); });
            });
        });
    }
    // Chọn độ khó ngay sau khi trả lời (trang xem lại bài kiểm tra, câu hỏi trong video): xếp lịch ôn câu đó.
    function rateBar(kind, cmid, item) {
        var bar = document.createElement('div');
        bar.className = 'edtech-grades edt-rate';
        var html = '<p class="edtech-grades__title">Câu này với bạn thế nào? Chọn để hẹn ngày ôn lại.</p><div class="edtech-grades__row">';
        item.grades.forEach(function(g) {
            html += '<button type="button" class="edtech-grade edtech-grade--' + g.grade + '" data-grade="' + g.grade + '"><b>'
                + esc(g.label) + '</b><small>' + esc(g.interval) + '</small></button>';
        });
        bar.innerHTML = html + '</div>';
        var send = function(grade, tries) {
            call('local_edtech_rate', {kind: kind, cmid: cmid, refid: item.refid, grade: grade}).then(function(r) {
                if (r.status === 'pending' && tries < 4) {
                    setTimeout(function() { send(grade, tries + 1); }, 1500);
                    return r;
                }
                bar.innerHTML = '<p class="edt-rate__done">' + esc(r.status === 'pending'
                    ? 'Câu này sẽ vào ô Ôn tập nhanh trong ít phút nữa.' : r.message) + '</p>';
                return r;
            }).catch(function() {
                $$('.edtech-grade', bar).forEach(function(x) { x.disabled = false; });
                toast('Chưa lưu được, thử lại nhé.', 'magnifier');
            });
        };
        $$('.edtech-grade', bar).forEach(function(g) {
            g.addEventListener('click', function() {
                $$('.edtech-grade', bar).forEach(function(x) { x.disabled = true; });
                Sound.sfx('click');
                send(g.dataset.grade, 0);
            });
        });
        return bar;
    }
    // Trang chơi SCORM (phòng lab, game, bài tự kiểm tra): nút "Học tiếp" cạnh "Thoát khỏi hoạt động".
    // Gói SCORM báo xong bằng postMessage({edtech: 'scorm-done'}) thì nút sáng lên và có lời nhắc.
    function initScormNext() {
        if (CFG.modname !== 'scorm' || !CFG.next || location.pathname.indexOf('/mod/scorm/player.php') < 0) { return; }
        var exit = $('a.btn[href*="/mod/scorm/view.php"]');
        if (!exit) { return; }
        var go = document.createElement('a');
        go.className = 'edt-nextbtn';
        go.href = CFG.next.url;
        go.innerHTML = '<span>Học tiếp: <b>' + esc(CFG.next.name) + '</b></span><span aria-hidden="true">→</span>';
        exit.parentNode.insertBefore(go, exit.nextSibling);
        var done = false;
        window.addEventListener('message', function(e) {
            if (done || e.origin !== location.origin || !e.data || e.data.edtech !== 'scorm-done') { return; }
            done = true;
            go.classList.add('is-ready');
            toast('Xong rồi! Bấm "Học tiếp" để sang: ' + CFG.next.name + '.', 'cheer');
        });
    }

    // Bài đọc (hoạt động Trang): hai nút xem / tải bản PDF của bài, nằm ngay dưới tiêu đề.
    function initPagePdf() {
        if (CFG.modname !== 'page' || !CFG.pdf) { return; }
        var bar = document.createElement('div');
        bar.className = 'edt-pdfbar';
        var icon = '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
        bar.innerHTML = '<a class="edt-pdfbar__btn" href="' + esc(CFG.pdf.view) + '" target="_blank" rel="noopener">'
            + icon + '<path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>Xem PDF</a>'
            + '<a class="edt-pdfbar__btn edt-pdfbar__btn--main" href="' + esc(CFG.pdf.download) + '" download>'
            + icon + '<path d="M12 3v12m0 0-4-4m4 4 4-4M4 20h16"/></svg>Tải PDF</a>';
        bar.addEventListener('click', function(e) {
            var a = e.target.closest('a');
            if (!a) { return; }
            var span = document.createElement('span');
            span.className = 'edt-pdfbar__wait';
            span.textContent = 'Đang chuẩn bị PDF, lần đầu có thể mất vài giây…';
            bar.appendChild(span);
            setTimeout(function() { span.remove(); }, 9000);
        });
        var anchor = $('.activity-header') || $('[role="main"] h1') || $('#region-main');
        if (!anchor) { return; }
        if (anchor.classList.contains('activity-header')) { anchor.appendChild(bar); } else { anchor.parentNode.insertBefore(bar, anchor.nextSibling); }
    }

    function initRate() {
        var r = CFG.rate;
        if (!r || !r.items || !r.items.length || r.kind !== 'quiz') { return; }
        r.items.forEach(function(it) {
            var q = document.getElementById('question-' + r.usage + '-' + it.slot);
            if (q) { (q.querySelector('.content') || q).appendChild(rateBar('quiz', 0, it)); }
        });
    }
    // Popup câu hỏi trong video: khi video đã ghi nhận câu trả lời ("Completed") thì thêm phần cuối popup gồm
    // hàng chọn độ khó (nếu câu chưa chọn) và nút "Tiếp tục xem video" (đóng popup, video tự chạy tiếp).
    function initVideoPopup() {
        if (CFG.modname !== 'interactivevideo') { return; }
        var r = CFG.rate && CFG.rate.kind === 'video' ? CFG.rate : {items: [], cmid: CFG.cmid};
        var items = {};
        (r.items || []).forEach(function(it) { items[String(it.refid)] = it; });
        var scan = function() {
            $$('#message[data-id]').forEach(function(msg) {
                var id = msg.getAttribute('data-id');
                if (msg.querySelector('.edt-popend') || !msg.querySelector('#completiontoggle.mark-undone')) { return; }
                var end = document.createElement('div');
                end.className = 'edt-popend';
                if (items[id]) {
                    end.appendChild(rateBar('video', r.cmid, items[id]));
                    delete items[id];
                }
                var go = document.createElement('button');
                go.type = 'button';
                go.className = 'edt-continue';
                go.innerHTML = 'Tiếp tục xem video <svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M8 5v14l11-7z"/></svg>';
                go.addEventListener('click', function() {
                    var close = document.getElementById('close-' + id) || msg.querySelector('[id^="close-"]');
                    if (close) { close.click(); }
                });
                end.appendChild(go);
                (msg.querySelector('.modal-content') || msg).appendChild(end);
            });
        };
        new MutationObserver(scan).observe(document.body,
            {childList: true, subtree: true, attributes: true, attributeFilter: ['class']});
        scan();
    }
    function initReview() {
        var box = $('[data-region="edtech-review"]');
        if (!box) { return; }
        var modal = $('[data-region="edtech-review-modal"]', box);
        if (modal) {
            box.addEventListener('click', function(e) {
                if (e.target.closest('[data-action="edtech-review-open"]') && modal.showModal) { modal.showModal(); Sound.sfx('click'); }
                if (e.target.closest('[data-action="edtech-review-close"]')) { modal.close(); }
            });
            modal.addEventListener('click', function(e) { if (e.target === modal) { modal.close(); } });
        }
        var p = null;
        try { p = JSON.parse(box.getAttribute('data-initial') || 'null'); } catch (e) { p = null; }
        if (p) { renderReview(box, p); } else {
            call('local_edtech_srs_next', {}).then(function(r) { renderReview(box, r); return r; }).catch(function() { /* bỏ qua */ });
        }
    }
    function updateStats(d) {
        $$('[data-region="edtech-streak"]').forEach(function(el) { el.textContent = d.streak; });
        $$('[data-region="edtech-stars"]').forEach(function(el) { el.textContent = d.stars; });
        $$('[data-region="edtech-today"]').forEach(function(el) { el.textContent = d.todayminutes; });
        $$('[data-region="edtech-todaybar"]').forEach(function(el) { el.style.width = d.percent + '%'; });
        if (typeof d.freezes === 'number') {
            $$('[data-region="edtech-slot"]').forEach(function(el, i) { el.classList.toggle('is-filled', i < d.freezes); });
        }
        if (d.earnedtoday) { $$('.edtech-flame').forEach(function(el) { el.classList.add('is-lit'); }); }
    }
    function initHub() {
        document.addEventListener('click', function(e) {
            var buy = e.target.closest('[data-action="edtech-buyfreeze"]');
            if (buy) {
                if (buy.getAttribute('aria-disabled') === 'true') {
                    buy.classList.remove('is-shake'); void buy.offsetWidth; buy.classList.add('is-shake');
                    var note = $('[data-region="edtech-freeze-note"]');
                    toast(note ? note.textContent : 'Chưa đủ sao.', 'magnifier');
                    Sound.sfx('error');
                    return;
                }
                buy.disabled = true;
                call('local_edtech_buy_freeze', {}).then(function(r) {
                    toast(r.message, r.ok ? 'cheer' : 'magnifier');
                    if (r.ok) { Sound.sfx('star'); confetti(buy); }
                    updateStats({streak: parseInt(($('[data-region="edtech-streak"]') || {}).textContent || '0', 10), stars: r.stars,
                        todayminutes: ($('[data-region="edtech-today"]') || {}).textContent || 0, percent: parseInt((($('[data-region="edtech-todaybar"]') || {}).style || {}).width || '0', 10), freezes: r.freezes});
                    var price = parseInt((buy.textContent.match(/\d+/) || ['100'])[0], 10);
                    var max = $$('[data-region="edtech-slot"]').length;
                    var canbuy = r.stars >= price && r.freezes < max;
                    buy.setAttribute('aria-disabled', canbuy ? 'false' : 'true');
                    var note2 = $('[data-region="edtech-freeze-note"]');
                    if (note2) { note2.textContent = r.freezes >= max ? 'Đang giữ tối đa ' + max + ' thẻ.' : (r.stars < price ? 'Còn thiếu ' + (price - r.stars) + ' sao.' : ''); }
                    return r;
                }).catch(function() { toast('Chưa đổi được, thử lại nhé.', 'magnifier'); }).then(function() { buy.disabled = false; });
            }
            var tab = e.target.closest('[data-action="edtech-board-tab"]');
            if (tab) {
                var box = tab.closest('.edtech-board');
                $$('[data-action="edtech-board-tab"]', box).forEach(function(t) { t.setAttribute('aria-selected', t === tab ? 'true' : 'false'); });
                $$('[data-board]', box).forEach(function(p) { p.hidden = p.dataset.board !== tab.dataset.key; });
            }
            if (e.target.closest('[data-sfx]')) { Sound.sfx(e.target.closest('[data-sfx]').dataset.sfx); }
        });
    }

    // ------------------------------------------------------------------ Nhịp học 30 giây (tính chuỗi)
    function initHeartbeat() {
        if (!CFG.heartbeat) { return; }
        var last = Date.now();
        ['pointermove', 'keydown', 'scroll', 'touchstart', 'pointerdown'].forEach(function(ev) {
            document.addEventListener(ev, function() { last = Date.now(); }, {passive: true});
        });
        window.addEventListener('blur', function() { if (document.activeElement && document.activeElement.tagName === 'IFRAME') { last = Date.now(); } });
        var watching = function() {
            return $$('video').some(function(v) { return !v.paused && !v.ended && v.readyState > 2; });
        };
        var beat = function() {
            if (document.visibilityState !== 'visible') { return; }
            var inFrame = document.activeElement && document.activeElement.tagName === 'IFRAME';
            if (Date.now() - last > 120000 && !watching() && !inFrame) { return; }
            call('local_edtech_heartbeat', {courseid: CFG.courseid, seconds: 30, cmid: CFG.modname === 'interactivevideo' ? CFG.cmid : 0})
                .then(function(d) {
                    updateStats(d);
                    if (d.justearned) {
                        Sound.sfx('streak'); confetti($('.edtech-flame') || null);
                        toast('Giữ chuỗi thành công! ' + d.streak + ' ngày liên tiếp.', 'cheer');
                    }
                    if (d.starsearned > 0) { Sound.sfx('star'); toast('+' + d.starsearned + ' sao từ câu hỏi trong video!', 'cheer'); }
                    return d;
                }).catch(function() { /* mạng chập chờn: bỏ qua nhịp này */ });
        };
        setInterval(beat, 30000);
    }

    // ------------------------------------------------------------------ Lời thoại video (khung bên phải)
    function fmt(s) { s = Math.floor(s); return Math.floor(s / 60) + ':' + ('0' + (s % 60)).slice(-2); }
    function initTranscript() {
        var data = $('#edtech-transcript');
        if (!data) { return; }
        var cues = [];
        try { cues = JSON.parse(data.textContent); } catch (e) { return; }
        if (!cues.length) { return; }
        var textOf = function(c) {
            if (!c.w) { return '<span class="edtech-tx__text">' + esc(c.t) + '</span>'; }
            return '<span class="edtech-tx__text">' + c.w.map(function(w, j) {
                return '<span class="edtech-tx__w" data-j="' + j + '">' + esc(w[1]) + '</span>';
            }).join(' ') + '</span>';
        };
        var panel = document.createElement('aside');
        panel.className = 'edtech-tx';
        panel.setAttribute('aria-label', 'Lời thoại video');
        panel.innerHTML = '<header class="edtech-tx__head"><h2>Lời thoại</h2>'
            + '<button type="button" class="edtech-cc-btn" data-action="edtech-cc" aria-pressed="false" title="Bật/tắt phụ đề trên video">Phụ đề</button>'
            + '<button type="button" class="edtech-x" data-action="edtech-tx-toggle" aria-label="Ẩn lời thoại"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><path fill="currentColor" d="M6.4 5 5 6.4 10.6 12 5 17.6 6.4 19l5.6-5.6 5.6 5.6 1.4-1.4-5.6-5.6L19 6.4 17.6 5 12 10.6z"/></svg></button></header>'
            + '<label class="edtech-tx__search"><span class="visually-hidden">Tìm trong lời thoại</span><input type="search" placeholder="Tìm trong lời thoại…"></label>'
            + '<ol class="edtech-tx__list">' + cues.map(function(c, i) {
                return '<li><button type="button" data-i="' + i + '" data-t="' + c.s + '"><span class="edtech-tx__time">' + fmt(c.s) + '</span>' + textOf(c) + '</button></li>';
            }).join('') + '</ol>'
            + '<p class="edtech-note">Bấm một câu để tua tới đoạn đó.</p>';
        document.body.appendChild(panel);
        var tab = document.createElement('button');
        tab.type = 'button'; tab.className = 'edtech-tx-tab'; tab.textContent = 'Lời thoại';
        tab.setAttribute('aria-label', 'Hiện lời thoại video');
        document.body.appendChild(tab);
        var root = document.documentElement;
        var setOpen = function(open) {
            root.classList.toggle('edtech-tx-open', open);
            tab.hidden = open;
            try { localStorage.setItem('edtech-tx', open ? '1' : '0'); } catch (e) { /* trình duyệt chặn */ }
        };
        var pref = '1';
        try { pref = localStorage.getItem('edtech-tx') || (window.innerWidth >= 1200 ? '1' : '0'); } catch (e) { pref = '1'; }
        setOpen(pref === '1');
        tab.addEventListener('click', function() { setOpen(true); });
        panel.querySelector('[data-action="edtech-tx-toggle"]').addEventListener('click', function() { setOpen(false); });

        var items = $$('.edtech-tx__list button', panel), list = $('.edtech-tx__list', panel), userScroll = 0;
        list.addEventListener('wheel', function() { userScroll = Date.now(); }, {passive: true});
        list.addEventListener('touchmove', function() { userScroll = Date.now(); }, {passive: true});
        $('input', panel).addEventListener('input', function(e) {
            var q = e.target.value.trim().toLowerCase();
            items.forEach(function(b, i) { b.parentNode.hidden = q && cues[i].t.toLowerCase().indexOf(q) === -1; });
        });

        // Phụ đề trên video: một lớp chữ đặt đè lên khung video, bật/tắt bằng nút "Phụ đề" (nhớ lựa chọn trên máy).
        var cc = document.createElement('div');
        cc.className = 'edtech-cc';
        cc.setAttribute('aria-hidden', 'true');
        var ccOn = true;
        try { ccOn = localStorage.getItem('edtech-cc') !== '0'; } catch (e) { ccOn = true; }
        var ccBtns = [panel.querySelector('[data-action="edtech-cc"]')];
        // Nút trong thanh điều khiển của video (cạnh tốc độ), cùng kiểu với các nút có sẵn; còn hiện khi toàn màn hình.
        var ccFloat = document.createElement('button');
        ccFloat.type = 'button'; ccFloat.className = 'btn border-0 btn-sm btn-control text-white edtech-cc-ctl';
        ccFloat.setAttribute('data-action', 'edtech-cc');
        ccFloat.title = 'Phụ đề tiếng Việt';
        ccFloat.innerHTML = '<svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path fill="currentColor" d="M19 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Zm-8 7H9.5v-.5h-2v3h2V13H11v1a1 1 0 0 1-1 1H7a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v1Zm7 0h-1.5v-.5h-2v3h2V13H18v1a1 1 0 0 1-1 1h-3a1 1 0 0 1-1-1v-4a1 1 0 0 1 1-1h3a1 1 0 0 1 1 1v1Z"/></svg>';
        ccBtns.push(ccFloat);
        var paintCC = function() {
            cc.hidden = !ccOn;
            ccBtns.forEach(function(b) {
                b.setAttribute('aria-pressed', ccOn ? 'true' : 'false');
                b.setAttribute('aria-label', ccOn ? 'Tắt phụ đề tiếng Việt' : 'Bật phụ đề tiếng Việt');
                b.classList.toggle('is-on', ccOn);
            });
        };
        ccBtns.forEach(function(b) {
            b.addEventListener('click', function() {
                ccOn = !ccOn;
                try { localStorage.setItem('edtech-cc', ccOn ? '1' : '0'); } catch (e) { /* trình duyệt chặn */ }
                paintCC();
            });
        });
        paintCC();

        var video = null, current = -1, word = -1, tries = 0, raf = 0;
        var tick = function() {
            var t = video.currentTime, i = -1;
            for (var k = 0; k < cues.length; k++) { if (t >= cues[k].s && t < cues[k].e) { i = k; break; } }
            if (i !== current) {
                if (current >= 0 && items[current]) {
                    items[current].classList.remove('is-now');
                    $$('.edtech-tx__w', items[current]).forEach(function(w) { w.classList.remove('is-said', 'is-word'); });
                }
                current = i; word = -1;
                cc.innerHTML = i >= 0 ? '<span class="edtech-cc__line">' + textOf(cues[i]) + '</span>' : '';
                if (i >= 0 && items[i]) {
                    items[i].classList.add('is-now');
                    if (Date.now() - userScroll > 4000) {
                        var off = items[i].getBoundingClientRect().top - list.getBoundingClientRect().top + list.scrollTop;
                        list.scrollTo({top: off - list.clientHeight / 3, behavior: reduce ? 'auto' : 'smooth'});
                    }
                }
            }
            var c = cues[current];
            if (c && c.w) {
                var j = -1;
                for (var m = 0; m < c.w.length; m++) { if (t >= c.w[m][0]) { j = m; } else { break; } }
                if (j !== word) {
                    word = j;
                    [items[current], cc].forEach(function(box) {
                        $$('.edtech-tx__w', box).forEach(function(w, n) {
                            w.classList.toggle('is-said', n <= j);
                            w.classList.toggle('is-word', n === j);
                        });
                    });
                }
            }
        };
        var loop = function() {
            tick();
            raf = video && !video.paused ? requestAnimationFrame(loop) : 0;
        };
        var find = function() {
            video = $('video');
            if (!video && tries++ < 60) { setTimeout(find, 500); return; }
            if (!video) { return; }
            var host = video.parentElement;
            if (getComputedStyle(host).position === 'static') { host.style.position = 'relative'; }
            host.appendChild(cc);
            var rate = document.getElementById('changerate');
            if (rate && rate.parentElement) {
                rate.parentElement.insertBefore(ccFloat, rate);
            } else {
                host.appendChild(ccFloat);
                ccFloat.classList.add('is-loose');
            }
            // Cỡ chữ phụ đề theo bề rộng khung video (khung nhỏ hay toàn màn hình đều cân), không theo cửa sổ.
            var fit = function() {
                var w = video.getBoundingClientRect().width || host.getBoundingClientRect().width;
                cc.style.fontSize = Math.max(11, Math.min(34, Math.round(w * 0.0162))) + 'px';
            };
            fit();
            if (window.ResizeObserver) { new ResizeObserver(fit).observe(video); } else { window.addEventListener('resize', fit); }
            document.addEventListener('fullscreenchange', function() { setTimeout(fit, 150); });
            video.addEventListener('play', function() { if (!raf) { raf = requestAnimationFrame(loop); } });
            video.addEventListener('timeupdate', tick);
            video.addEventListener('seeked', tick);
            tick();
        };
        find();
        list.addEventListener('click', function(e) {
            var b = e.target.closest('button[data-t]');
            if (!b || !video) { return; }
            video.currentTime = parseFloat(b.dataset.t) + 0.05;
            var pr = video.play();
            if (pr && pr.catch) { pr.catch(function() { /* bị chặn tự phát */ }); }
        });
    }

    // ------------------------------------------------------------------ Trang đăng nhập / đăng ký
    function initLogin() {
        var src = $('#edtech-login');
        if (!src) { return; }
        var root = document.documentElement;
        root.classList.add('edtech-auth');
        var card = $('.login-container') || $('#region-main .card') || $('#region-main');
        var page = $('#page') || document.body;
        var bar = $('[data-part="bar"]', src), intro = $('[data-part="intro"]', src), frog = $('[data-part="frog"]', src);
        page.insertBefore(bar, page.firstChild);
        if (card) {
            card.classList.add('edtech-authcard');
            card.insertBefore(intro, card.firstChild);
            card.appendChild(frog);
        }
        src.remove();
        var img = $('img', frog), say = $('.edtech-login__say', frog);
        var pose = function(name, line) {
            var url = name === 'back' ? (CFG.frogs || {}).back : (name === 'wave' ? img.dataset.wave : img.dataset.default);
            if (url && img.getAttribute('src') !== url) {
                img.classList.remove('is-pop'); void img.offsetWidth; img.classList.add('is-pop'); img.src = url;
            }
            if (line && say) { say.textContent = line; }
        };
        $$('input[type="password"]').forEach(function(p) {
            p.addEventListener('focus', function() { pose('back', 'Ếch quay đi rồi, gõ mật khẩu đi!'); });
            p.addEventListener('blur', function() { pose('default', 'Sẵn sàng chưa? Bấm nút là vào học!'); });
        });
        var u = $('#username') || $('#id_username');
        if (u) { u.addEventListener('focus', function() { pose('wave', 'Nhập tên đăng nhập hoặc Gmail của bạn.'); }); }
        var email = $('#id_email');
        if (email) {
            var hint = document.createElement('p');
            hint.className = 'edtech-hint';
            hint.textContent = 'Dùng địa chỉ Gmail (…@gmail.com): thư xác nhận, thông báo, chứng nhận và phần thưởng đều gửi về đây.';
            var grp = email.closest('.fitem') || email.parentNode;
            grp.appendChild(hint);
        }
        $$('[data-action="edtech-theme-toggle"]').forEach(function(b) {
            b.addEventListener('click', function() { setMode(resolveMode(currentMode()) === 'dark' ? 'light' : 'dark'); Sound.sfx('click'); });
        });
        frog.addEventListener('click', function() {
            frog.classList.remove('is-hop'); void frog.offsetWidth; frog.classList.add('is-hop');
        });
        initRoleCards(pose);
    }
    function initRoleCards(pose) {
        var sel = $('#id_profile_field_vaitro');
        if (!sel) { return; }
        var grp = sel.closest('.fitem') || sel.parentNode;
        var opts = Array.prototype.slice.call(sel.options).filter(function(o) { return o.value; });
        var wrap = document.createElement('div');
        wrap.className = 'edtech-roles';
        wrap.setAttribute('role', 'radiogroup');
        wrap.setAttribute('aria-label', 'Bạn đăng ký với vai trò');
        var info = {
            'học viên': ['<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 10 12 5 2 10l10 5 10-5z"/><path d="M6 12v5c3 2 9 2 12 0v-5"/></svg>', 'Vào học ngay sau khi xác nhận email.'],
            'giáo viên': ['<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg>', 'Gửi yêu cầu, ban quản trị duyệt rồi mới dạy được.']
        };
        wrap.innerHTML = '<p class="edtech-roles__label">Bạn đăng ký với vai trò</p>' + opts.map(function(o) {
            var k = o.text.toLowerCase(), d = info[k] || ['', ''];
            return '<button type="button" role="radio" class="edtech-role" data-value="' + esc(o.value) + '" aria-checked="false">'
                + '<span class="edtech-role__icon" aria-hidden="true">' + d[0] + '</span><b>' + esc(o.text) + '</b><small>' + esc(d[1]) + '</small></button>';
        }).join('');
        // Đưa lựa chọn vai trò lên đầu form đăng ký; nhóm "Thông tin đăng ký" cũ chỉ còn trường ẩn nên giấu luôn.
        var form = sel.closest('form');
        var first = form ? form.querySelector('fieldset .fcontainer') : null;
        var oldset = grp.closest('fieldset');
        if (first && (!oldset || !oldset.contains(first))) {
            first.insertBefore(wrap, first.firstChild);
            if (oldset) { oldset.classList.add('edtech-hidden-field'); }
        } else {
            grp.parentNode.insertBefore(wrap, grp);
        }
        grp.classList.add('edtech-hidden-field');
        var pick = function(btn) {
            $$('.edtech-role', wrap).forEach(function(b) { b.setAttribute('aria-checked', b === btn ? 'true' : 'false'); });
            sel.value = btn.dataset.value;
            sel.dispatchEvent(new Event('change', {bubbles: true}));
            var teacher = /giáo viên/i.test(btn.textContent);
            if (pose) { pose(teacher ? 'wave' : 'default', teacher ? 'Giáo viên cần được duyệt. Ếch sẽ báo ban quản trị ngay!' : 'Tuyệt! Xác nhận email xong là học được luôn.'); }
            Sound.sfx('click');
        };
        $$('.edtech-role', wrap).forEach(function(b) {
            b.addEventListener('click', function() { pick(b); });
            if (b.dataset.value === sel.value) { b.setAttribute('aria-checked', 'true'); }
        });
        if (!sel.value) {
            var student = $$('.edtech-role', wrap).filter(function(b) { return /học viên/i.test(b.textContent); })[0];
            if (student) { pick(student); }
        }
    }

    return {
        init: function() {
            if (window.edtechInitDone) { return; }
            window.edtechInitDone = true;
            var el = $('#edtech-config');
            try { CFG = el ? JSON.parse(el.textContent) : {}; } catch (e) { CFG = {}; }
            CFG.prefs = CFG.prefs || {};
            // Nút Góp ý, hộp góp ý, cài đặt và thông báo nổi phải nằm ngoài #page-content: Moodle thấy phần tử đang
            // được focus nằm trong #page-content mà chồng lên thanh bên phải thì đẩy thanh bên văng ra ngoài trang.
            $$('.edtech-toasts, .edtech-fab, .edtech-panel').forEach(function(n) { document.body.appendChild(n); });
            applyPrefs();
            initPanels();
            initFeedback();
            initSettings();
            initLogin();
            initHero();
            initReview();
            initRate();
            initVideoPopup();
            initScormNext();
            initPagePdf();
            initHub();
            initHeartbeat();
            initTranscript();
            initMusicGesture();
            (CFG.toasts || []).forEach(function(t, i) {
                setTimeout(function() { toast(t, 'cheer'); Sound.sfx('star'); }, 600 + i * 900);
            });
        }
    };
});
