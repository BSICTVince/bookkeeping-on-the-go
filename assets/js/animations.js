(function () {
  if (!window.gsap) { return; }
  if (window.ScrollTrigger) { gsap.registerPlugin(ScrollTrigger); }

  var mm = gsap.matchMedia();
  // Animations go inside this block: it is undone automatically when a visitor prefers reduced motion.
  mm.add('(prefers-reduced-motion: no-preference)', function () {
  });
})();
