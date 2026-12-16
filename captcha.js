/* =========================================================
   BloodLink – "I'm not a robot" security verification gate
   Step 1: tick the checkbox
   Step 2: solve a random +, −, × question (numbers 1–10)
   Wrong answer -> a new question is shown automatically.
   ========================================================= */
(function () {
  'use strict';

  var current = null;   // { a, b, op, answer, text }
  var lastText = '';

  function rand(min, max) { return Math.floor(Math.random() * (max - min + 1)) + min; }

  function newQuestion() {
    var q;
    do {
      var a = rand(1, 10), b = rand(1, 10);
      var ops = ['+', '-', '×'];
      var op = ops[rand(0, 2)];
      if (op === '-' && b > a) { var t = a; a = b; b = t; }   // keep result non-negative
      var ans = op === '+' ? a + b : op === '-' ? a - b : a * b;
      q = { a: a, b: b, op: op, answer: ans, text: a + ' ' + (op === '-' ? '−' : op) + ' ' + b };
    } while (q.text === lastText);                           // never repeat the same one twice
    lastText = q.text;
    return q;
  }

  function build() {
    var gate = document.createElement('div');
    gate.id = 'blc-gate';
    gate.setAttribute('role', 'dialog');
    gate.setAttribute('aria-modal', 'true');
    gate.setAttribute('aria-label', 'Security verification');
    gate.innerHTML =
      '<div class="blc-card">' +
        '<div class="blc-brand">' +
          '<svg viewBox="0 0 64 84" aria-hidden="true"><defs><linearGradient id="blcG" x1="0" y1="0" x2="0" y2="1">' +
          '<stop offset="0" stop-color="#ff5c8a"/><stop offset="1" stop-color="#e0174f"/></linearGradient></defs>' +
          '<path d="M32 2C32 2 4 38 4 56a28 28 0 0 0 56 0C60 38 32 2 32 2z" fill="url(#blcG)"/>' +
          '<path d="M18 54a14 14 0 0 0 9 14" stroke="#fff" stroke-opacity=".45" stroke-width="5" fill="none" stroke-linecap="round"/></svg>' +
          '<span>BloodLink</span>' +
        '</div>' +
        '<p class="blc-sub">Security Verification</p>' +
        '<div class="blc-box">' +
          '<div class="blc-head">' +
            '<div class="blc-shield">✓</div>' +
            '<div><h2>I\'m not a robot</h2><p>Help us keep BloodLink safe and secure.</p></div>' +
          '</div>' +
          '<p class="blc-text">This quick check helps protect donor information and prevent automated sign-in attempts. ' +
          'Please confirm that you are a real person, then solve the simple question below.</p>' +
          '<label class="blc-check">' +
            '<input type="checkbox" id="blc-cb"><span class="blc-tick"></span>' +
            '<span class="blc-lbl">I\'m not a robot</span><span class="blc-sec">Security check</span>' +
          '</label>' +
          '<div class="blc-math" id="blc-math">' +
            '<div class="blc-mrow">' +
              '<div><b>Quick math challenge</b><small>Solve this to continue signing in.</small></div>' +
              '<div class="blc-q" id="blc-q">?</div>' +
            '</div>' +
            '<input class="blc-input" id="blc-ans" type="number" inputmode="numeric" placeholder="Your answer" autocomplete="off">' +
            '<div class="blc-msg" id="blc-msg" aria-live="polite"></div>' +
          '</div>' +
          '<button class="blc-btn" id="blc-btn" disabled>Verify &amp; Continue</button>' +
        '</div>' +
        '<p class="blc-foot">Your verification helps keep the BloodLink community protected.</p>' +
        '<button class="blc-back" id="blc-back" type="button">Back to login</button>' +
      '</div>';
    document.body.appendChild(gate);
    document.body.classList.add('blc-lock');

    var cb   = document.getElementById('blc-cb');
    var math = document.getElementById('blc-math');
    var qEl  = document.getElementById('blc-q');
    var ans  = document.getElementById('blc-ans');
    var msg  = document.getElementById('blc-msg');
    var btn  = document.getElementById('blc-btn');
    var back = document.getElementById('blc-back');

    function showQuestion() {
      current = newQuestion();
      qEl.textContent = current.text;
      qEl.classList.remove('blc-new'); void qEl.offsetWidth; qEl.classList.add('blc-new');
      ans.value = '';
      updateBtn();
    }

    function updateBtn() {
      btn.disabled = !(cb.checked && ans.value.trim() !== '');
    }

    function reset() {
      cb.checked = false;
      math.classList.remove('blc-open');
      ans.value = '';
      ans.classList.remove('blc-bad');
      msg.textContent = ''; msg.className = 'blc-msg';
      updateBtn();
    }

    cb.addEventListener('change', function () {
      if (cb.checked) {
        math.classList.add('blc-open');
        showQuestion();
        setTimeout(function () { ans.focus(); }, 250);
      } else {
        reset();
      }
    });

    ans.addEventListener('input', function () {
      ans.classList.remove('blc-bad');
      if (msg.classList.contains('err')) { msg.textContent = ''; msg.className = 'blc-msg'; }
      updateBtn();
    });

    ans.addEventListener('keydown', function (e) {
      if (e.key === 'Enter' && !btn.disabled) { e.preventDefault(); verify(); }
    });

    function verify() {
      if (!cb.checked || !current) return;
      var val = Number(ans.value.trim());
      if (ans.value.trim() !== '' && val === current.answer) {
        msg.textContent = '✓ Verified! Welcome to BloodLink.';
        msg.className = 'blc-msg ok';
        btn.textContent = 'Verified ✓';
        btn.classList.add('blc-done');
        btn.disabled = true; ans.disabled = true; cb.disabled = true;
        setTimeout(function () {
          document.body.classList.add('blc-ok');
          document.body.classList.remove('blc-lock');
          gate.classList.add('blc-hide');
          setTimeout(function () { gate.remove(); }, 500);
        }, 700);
      } else {
        msg.textContent = '✗ Wrong answer. Please try this new question.';
        msg.className = 'blc-msg err';
        ans.classList.remove('blc-bad'); void ans.offsetWidth; ans.classList.add('blc-bad');
        showQuestion();
        ans.focus();
      }
    }

    btn.addEventListener('click', verify);
    back.addEventListener('click', reset);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', build);
  } else {
    build();
  }
})();
