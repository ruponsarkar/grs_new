(function () {
  "use strict";

  var header = document.querySelector('.grs-header');

  // Mobile menu toggle
  var toggle = document.querySelector('.grs-nav-toggle');
  if (toggle && header) {
    toggle.addEventListener('click', function () {
      var open = header.classList.toggle('grs-nav-open');
      toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
      toggle.querySelector('i').className = open ? 'bi bi-x' : 'bi bi-list';
    });
  }

  // Dropdowns open on tap when the mobile menu is showing
  document.querySelectorAll('.grs-dropdown > a').forEach(function (link) {
    link.addEventListener('click', function (e) {
      if (header && header.classList.contains('grs-nav-open')) {
        e.preventDefault();
        link.parentElement.classList.toggle('grs-open');
      }
    });
  });

  // Back to top
  var toTop = document.querySelector('.grs-to-top');
  if (toTop) {
    var onScroll = function () { toTop.classList.toggle('grs-show', window.scrollY > 200); };
    window.addEventListener('scroll', onScroll);
    onScroll();
  }

  // Sliders still used by some inner pages
  if (window.Swiper) {
    if (document.querySelector('.indexing-slider')) {
      new Swiper('.indexing-slider', {
        speed: 400, loop: true, autoplay: { delay: 1500, disableOnInteraction: false },
        slidesPerView: 3, spaceBetween: 10,
        breakpoints: { 640: { slidesPerView: 4, spaceBetween: 30 }, 1200: { slidesPerView: 6, spaceBetween: 20 } }
      });
    }
    if (document.querySelector('.article-slider')) {
      new Swiper('.article-slider', {
        speed: 400, loop: true, autoplay: { delay: 5000, disableOnInteraction: false },
        slidesPerView: 1, spaceBetween: 20,
        pagination: { el: '.swiper-pagination', type: 'bullets', clickable: true }
      });
    }
  }

  // Animate on scroll (pages that use data-aos)
  window.addEventListener('load', function () {
    if (window.AOS) {
      AOS.init({ duration: 800, easing: 'ease-in-out', once: true, mirror: false });
    }
  });
})();
