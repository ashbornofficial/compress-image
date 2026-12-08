/**
 * Component: Hero
 * Drag-and-drop visual states for the upload dropzone, plus click/keyboard
 * activation of the hidden file input. Purely front-end: wire the actual
 * upload handler in where noted below.
 */
(function (global) {
  "use strict";

  const dropzone = document.querySelector("[data-dropzone]");
  const fileInput = document.querySelector("[data-file-input]");
  if (!dropzone || !fileInput) return;

  function openBrowser() {
    fileInput.click();
  }

  dropzone.addEventListener("click", openBrowser);
  dropzone.addEventListener("keydown", (e) => {
    if (e.key === "Enter" || e.key === " ") {
      e.preventDefault();
      openBrowser();
    }
  });

  ["dragenter", "dragover"].forEach((evt) => {
    dropzone.addEventListener(evt, (e) => {
      e.preventDefault();
      dropzone.classList.add("is-dragover");
    });
  });

  ["dragleave", "dragend"].forEach((evt) => {
    dropzone.addEventListener(evt, () => dropzone.classList.remove("is-dragover"));
  });

  dropzone.addEventListener("drop", (e) => {
    e.preventDefault();
    dropzone.classList.remove("is-dragover");
    const files = e.dataTransfer && e.dataTransfer.files;
    if (files && files.length) {
      handleFiles(files);
    }
  });

  fileInput.addEventListener("change", () => {
    if (fileInput.files.length) handleFiles(fileInput.files);
    // Allow re-selecting the same file twice in a row.
    fileInput.value = "";
  });

  const errorEl = dropzone.parentElement
    ? dropzone.parentElement.querySelector("[data-dropzone-error]")
    : null;

  function showDropzoneError(msg) {
    if (!errorEl) { console.warn(msg); return; }
    errorEl.textContent = msg;
    errorEl.hidden = false;
  }

  function clearDropzoneError() {
    if (errorEl) errorEl.hidden = true;
  }

  function handleFiles(files) {
    const file = files[0];
    if (!file) return;

    // Only the homepage hero (id="hero-upload") auto-routes to a tool.
    // Tool pages reuse this same dropzone markup/script but shouldn't
    // redirect themselves.
    const isHomeHero = dropzone.closest("#hero-upload") !== null;
    const isImage = /^image\//.test(file.type);

    if (!isImage) {
      showDropzoneError("Please choose an image file (JPG, PNG, WebP, GIF).");
      return;
    }
    clearDropzoneError();

    if (isHomeHero && global.ImageToolTransfer) {
      global.ImageToolTransfer
        .saveFileForTransfer(file)
        .then(() => {
          window.location.href = "/compress-image";
        })
        .catch((err) => {
          console.error("Compress Image: could not hand off image", err);
          showDropzoneError("Something went wrong reading that image. Please try again.");
        });
      return;
    }

    // Hook point: send `files` to the relevant tool page / upload endpoint.
    // Left intentionally minimal — wire this to the chosen tool's backend.
    console.log("Compress Image: file(s) ready for upload", files);
  }
})(window);
