/**
 * 3D Card Tilt — Vanilla JS
 * Applies real perspective tilt on hover + lift glow
 */
(function () {
  'use strict';

  function initTilt(el) {
    const MAX = parseFloat(el.dataset.tiltMax || 14);
    const GLOW = el.dataset.tiltGlow !== 'false';

    el.style.transformStyle = 'preserve-3d';
    el.style.transition = 'transform .15s ease, box-shadow .15s ease';
    el.style.willChange = 'transform';

    el.addEventListener('mousemove', onMove);
    el.addEventListener('mouseleave', onLeave);
    el.addEventListener('touchmove', onTouch, { passive: true });
    el.addEventListener('touchend', onLeave);

    function onMove(e) {
      const rect = el.getBoundingClientRect();
      const cx = rect.left + rect.width / 2;
      const cy = rect.top  + rect.height / 2;
      const dx = e.clientX - cx;
      const dy = e.clientY - cy;
      const rotX = -(dy / (rect.height / 2)) * MAX;
      const rotY =  (dx / (rect.width  / 2)) * MAX;
      apply(rotX, rotY);
    }

    function onTouch(e) {
      if (!e.touches.length) return;
      const rect = el.getBoundingClientRect();
      const cx = rect.left + rect.width / 2;
      const cy = rect.top  + rect.height / 2;
      const dx = e.touches[0].clientX - cx;
      const dy = e.touches[0].clientY - cy;
      apply(-(dy/(rect.height/2))*MAX*0.5, (dx/(rect.width/2))*MAX*0.5);
    }

    function apply(rotX, rotY) {
      el.style.transform = `perspective(900px) rotateX(${rotX}deg) rotateY(${rotY}deg) translateZ(6px)`;
      if (GLOW) {
        const intensity = (Math.abs(rotX) + Math.abs(rotY)) / (MAX * 2);
        el.style.boxShadow = `
          0 ${12 + intensity * 20}px ${40 + intensity * 40}px rgba(0,0,0,.4),
          0 0 ${20 + intensity * 40}px rgba(79,70,229,${0.1 + intensity * 0.25}),
          0 0 0 1px rgba(79,70,229,${0.15 + intensity * 0.2})
        `;
      }
    }

    function onLeave() {
      el.style.transform = 'perspective(900px) rotateX(0deg) rotateY(0deg) translateZ(0)';
      if (GLOW) el.style.boxShadow = '';
      el.style.transition = 'transform .4s ease, box-shadow .4s ease';
      setTimeout(() => { el.style.transition = 'transform .15s ease, box-shadow .15s ease'; }, 400);
    }
  }

  /* ── Init all .tilt elements ───────────────────── */
  function initAll() {
    document.querySelectorAll('[data-tilt]').forEach(initTilt);
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initAll);
  } else {
    initAll();
  }

  /* ── Expose for dynamic elements ──────────────── */
  window.TiltEffect = { init: initTilt, initAll };
})();
