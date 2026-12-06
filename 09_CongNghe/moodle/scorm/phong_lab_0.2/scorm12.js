/* Minimal SCORM 1.2 wrapper (viết cho khóa Canva, không dùng thư viện ngoài). */
var SCORM = (function () {
  var api = null, started = false;
  function find(win) {
    var tries = 0;
    while (win && !win.API && win.parent && win.parent !== win && tries < 10) { win = win.parent; tries++; }
    return win ? win.API || null : null;
  }
  function getAPI() {
    if (api) return api;
    api = find(window);
    if (!api && window.opener) api = find(window.opener);
    return api;
  }
  return {
    available: function () { return !!getAPI(); },
    init: function () {
      var a = getAPI(); if (!a) return false;
      started = a.LMSInitialize('') === 'true' || a.LMSInitialize('') === true;
      var st = a.LMSGetValue('cmi.core.lesson_status');
      if (st === 'not attempted' || st === '') a.LMSSetValue('cmi.core.lesson_status', 'incomplete');
      return true;
    },
    get: function (k) { var a = getAPI(); return a ? a.LMSGetValue(k) : ''; },
    set: function (k, v) { var a = getAPI(); return a ? a.LMSSetValue(k, String(v)) : false; },
    commit: function () { var a = getAPI(); return a ? a.LMSCommit('') : false; },
    finishScore: function (raw, passmark, extraStatus) {
      var a = getAPI(); if (!a) return;
      a.LMSSetValue('cmi.core.score.min', '0');
      a.LMSSetValue('cmi.core.score.max', '100');
      a.LMSSetValue('cmi.core.score.raw', String(Math.round(raw)));
      var status = extraStatus || (passmark == null ? 'completed' : (raw >= passmark ? 'passed' : 'failed'));
      a.LMSSetValue('cmi.core.lesson_status', status);
      a.LMSCommit('');
      // Báo trang Moodle (plugin local_edtech) để làm sáng nút "Học tiếp".
      if (status !== 'incomplete') { try { window.top.postMessage({edtech: 'scorm-done', status: status}, '*'); } catch (e) {} }
    },
    finish: function () { var a = getAPI(); if (a) { try { a.LMSCommit(''); a.LMSFinish(''); } catch (e) {} } }
  };
})();
window.addEventListener('beforeunload', function () { SCORM.finish(); });
