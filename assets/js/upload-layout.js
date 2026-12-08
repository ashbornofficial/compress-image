/**
 * Upload Layout — shared drop-zone wiring
 * ─────────────────────────────────────────────────────────────────────
 * Handles drag & drop visual states and click-to-browse for the shared
 * upload-layout component (components/upload-layout.php). This is the
 * one place drag/drop behaviour lives, so it doesn't get copy/pasted
 * into every tool's own script.
 *
 * A tool's own JS still owns everything that happens AFTER a file is
 * picked (validation, preview, processing) — it just hands that off
 * through the onFile callback.
 *
 * Usage (inside a tool's own script, e.g. crop-image.js):
 *   const dropZone  = document.getElementById("drop-zone");
 *   const fileInput = document.getElementById("file-input");
 *   UploadLayout.bindDropZone(dropZone, fileInput, function (fileOrFiles) {
 *     // fileOrFiles is a single File, or a FileList when the <input>
 *     // has the "multiple" attribute.
 *   });
 */
(function (global) {
  "use strict";

  function bindDropZone(dropZone, fileInput, onFile) {
    if (!dropZone || !fileInput || typeof onFile !== "function") return;

    ["dragenter", "dragover"].forEach(function (evt) {
      dropZone.addEventListener(evt, function (e) {
        e.preventDefault();
        dropZone.classList.add("dragover");
      });
    });

    ["dragleave", "drop"].forEach(function (evt) {
      dropZone.addEventListener(evt, function () {
        dropZone.classList.remove("dragover");
      });
    });

    dropZone.addEventListener("drop", function (e) {
      e.preventDefault();
      const files = e.dataTransfer && e.dataTransfer.files;
      if (!files || !files.length) return;
      onFile(fileInput.multiple ? files : files[0]);
    });

    fileInput.addEventListener("change", function () {
      if (fileInput.files.length) {
        onFile(fileInput.multiple ? fileInput.files : fileInput.files[0]);
      }
      // Allow re-selecting the same file twice in a row.
      fileInput.value = "";
    });
  }

  global.UploadLayout = { bindDropZone: bindDropZone };
})(window);
