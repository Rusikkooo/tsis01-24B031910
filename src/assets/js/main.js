// Theme switch and mobile menu. Language switching is done by PHP, not here.
(function () {
  var root = document.documentElement;

  document.getElementById('theme').addEventListener('click', function () {
    var next = root.dataset.theme === 'dark' ? 'light' : 'dark';
    root.dataset.theme = next;
    try { localStorage.setItem('theme', next); } catch (e) {}
  });

  var menu = document.querySelector('[data-testid="menu"]');
  var nav = document.getElementById('nav');
  function setMenu(open) {
    nav.classList.toggle('open', open);
    menu.setAttribute('aria-expanded', open);
  }
  menu.addEventListener('click', function () { setMenu(!nav.classList.contains('open')); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setMenu(false); });

  // Hover circle: starts where the pointer enters, shrinks back to where it leaves.
  document.querySelectorAll('.nav a, .langs button, .theme, .menu, .btn').forEach(function (el) {
    el.classList.add('fx');
    function place(e) {
      var r = el.getBoundingClientRect();
      el.style.setProperty('--x', (e.clientX - r.left) + 'px');
      el.style.setProperty('--y', (e.clientY - r.top) + 'px');
      el.style.setProperty('--d', 2.2 * Math.hypot(r.width, r.height) + 'px');
    }
    el.addEventListener('pointerenter', function (e) { if (e.pointerType === 'mouse') { place(e); el.classList.add('hot'); } });
    el.addEventListener('pointerleave', function (e) { place(e); el.classList.remove('hot'); });
  });
})();
