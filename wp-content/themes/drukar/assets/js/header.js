/* DRUKAR header: mega menu, signature line, mobile accordion. */
(function () {
  'use strict';
  var header = document.getElementById('header');
  if (!header) return;
  var nav = header.querySelector('.nav');
  var line = header.querySelector('.header__line');
  var items = Array.prototype.slice.call(header.querySelectorAll('.nav__item'));

  function closeAll(except) {
    items.forEach(function (li) {
      if (li === except) return;
      li.classList.remove('open');
      var a = li.querySelector('.nav__link[aria-expanded]');
      if (a) a.setAttribute('aria-expanded', 'false');
    });
  }

  // Фірмова лінія «тягнеться» до пункту під курсором.
  items.forEach(function (li) {
    li.addEventListener('mouseenter', function () {
      var r = li.getBoundingClientRect();
      line.style.setProperty('--line-w', (r.left + r.width / 2) + 'px');
    });
  });
  if (nav) nav.addEventListener('mouseleave', function () { line.style.removeProperty('--line-w'); });

  // Клік / клавіатура: відкрити підменю (на десктопі ще й :hover у CSS).
  items.forEach(function (li) {
    if (!li.classList.contains('has-mega')) return;
    var a = li.querySelector('.nav__link');
    a.addEventListener('click', function (e) {
      e.preventDefault();
      var open = !li.classList.contains('open');
      closeAll(li);
      li.classList.toggle('open', open);
      a.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
  document.addEventListener('click', function (e) { if (!e.target.closest('.nav')) closeAll(); });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeAll(); document.body.classList.remove('menu-open'); }
  });

  // Тінь при прокрутці.
  var onScroll = function () { header.classList.toggle('scrolled', window.scrollY > 8); };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Мобільне меню.
  var burger = document.getElementById('burger');
  if (burger) {
    burger.addEventListener('click', function () {
      var open = document.body.classList.toggle('menu-open');
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  }
  Array.prototype.forEach.call(document.querySelectorAll('.m-acc > button'), function (b) {
    b.addEventListener('click', function () {
      var open = b.parentElement.classList.toggle('open');
      b.setAttribute('aria-expanded', open ? 'true' : 'false');
    });
  });
})();
