/**
 * Component: FAQ
 * Accessible accordion — one panel open at a time, full keyboard support
 * via native <button> semantics and aria-expanded/aria-controls.
 */
(function () {
  "use strict";

  const items = document.querySelectorAll("[data-faq-item]");
  if (!items.length) return;

  items.forEach((item) => {
    const trigger = item.querySelector("[data-faq-trigger]");
    const panel = item.querySelector(".faq__panel");
    if (!trigger || !panel) return;

    trigger.addEventListener("click", () => {
      const isOpen = trigger.getAttribute("aria-expanded") === "true";

      // Close any other open item (accordion behavior).
      items.forEach((other) => {
        if (other === item) return;
        const otherTrigger = other.querySelector("[data-faq-trigger]");
        const otherPanel = other.querySelector(".faq__panel");
        if (otherTrigger && otherTrigger.getAttribute("aria-expanded") === "true") {
          otherTrigger.setAttribute("aria-expanded", "false");
          otherPanel.hidden = true;
        }
      });

      trigger.setAttribute("aria-expanded", String(!isOpen));
      panel.hidden = isOpen;
    });
  });
})();
