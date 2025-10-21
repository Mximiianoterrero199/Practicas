(function(){
  document.addEventListener('DOMContentLoaded', function(){
    var el = document.querySelector('#carouselSponsors');
    if (el && typeof bootstrap !== 'undefined') {
      new bootstrap.Carousel(el, { interval: 3000, ride: 'carousel', pause: 'hover', touch: true, wrap: true });
    }

    var nav = document.querySelector('.navbar');
    if (nav) {
      var onScroll = function(){
        if (window.scrollY > 10) nav.classList.add('scrolled'); else nav.classList.remove('scrolled');
      };
      onScroll();
      window.addEventListener('scroll', onScroll, { passive: true });
    }

    var candidates = [];
    candidates = candidates.concat(Array.from(document.querySelectorAll('#historia .col-md-6, #sponsors .carousel-item .col-6, #ubicacion .ratio, header .container')));
    candidates.forEach(function(n){ n.classList.add('reveal'); });

    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function(entries){
        entries.forEach(function(entry){ if (entry.isIntersecting) entry.target.classList.add('show'); });
      }, { threshold: 0.15 });
      document.querySelectorAll('.reveal').forEach(function(el){ io.observe(el); });
    } else {
      document.querySelectorAll('.reveal').forEach(function(el){ el.classList.add('show'); });
    }
  });
})();
