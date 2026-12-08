/**
 * Compress Image — Global behaviors
 * Scroll-reveal for any element marked [data-reveal].
 * Component-specific interactivity lives in its own JS file.
 */
(function () {
  "use strict";

  const revealTargets = document.querySelectorAll("[data-reveal]");

  if (!revealTargets.length) return;

  if (!("IntersectionObserver" in window)) {
    revealTargets.forEach((el) => el.classList.add("is-visible"));
    return;
  }

  const observer = new IntersectionObserver(
    (entries, obs) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          obs.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.15, rootMargin: "0px 0px -40px 0px" }
  );

  revealTargets.forEach((el, i) => {
    el.style.transitionDelay = Math.min(i % 4, 3) * 60 + "ms";
    observer.observe(el);
  });
})();
