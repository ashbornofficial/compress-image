/**
 * Component: Popular Tools
 * No visual behavior needed beyond CSS hover states. This hook is kept
 * so tool selection can be tracked/analysed without touching markup.
 */
(function () {
  "use strict";

  const cards = document.querySelectorAll(".tool-card");
  if (!cards.length) return;

  cards.forEach((card) => {
    card.addEventListener("click", () => {
      const toolName = card.querySelector(".tool-card__name");
      if (toolName) {
        // Hook point: send this to your analytics provider of choice.
        console.log("Compress Image: tool selected ->", toolName.textContent.trim());
      }
    });
  });
})();
