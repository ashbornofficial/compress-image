/**
 * Compress Image — File Transfer Helper
 * Lets the homepage upload dropzone hand a selected file over to a tool's
 * own workspace page (e.g. /pages/compress-image.php) across a normal
 * full-page navigation/redirect. Uses IndexedDB so it works for images of
 * any reasonable size (unlike sessionStorage, which chokes on base64 blobs).
 *
 * A "transfer expected" flag is also written to sessionStorage the moment
 * a hand-off starts, and only cleared once the receiving page has actually
 * picked the file up (or given up after retrying). Tool pages use this
 * flag to know whether they should keep waiting/retrying for the file
 * instead of immediately flashing an empty "no image" state — some
 * browsers (mobile Safari especially) can be slow to make an IndexedDB
 * write durable before the very next navigation reads it back.
 *
 * Usage:
 *   ImageToolTransfer.saveFileForTransfer(file).then(() => location.href = '...');
 *   ImageToolTransfer.takeTransferredFile().then(file => { ... file or null ... });
 *   ImageToolTransfer.isTransferExpected() // true if a hand-off was just started
 */
(function (global) {
  "use strict";

  const DB_NAME = "compressimage-transfer";
  const STORE_NAME = "files";
  const KEY = "pending-file";
  const FLAG_KEY = "compressimage-transfer-pending";

  function openDB() {
    return new Promise((resolve, reject) => {
      if (!("indexedDB" in global)) {
        reject(new Error("IndexedDB not supported"));
        return;
      }
      const req = indexedDB.open(DB_NAME, 1);
      req.onupgradeneeded = () => {
        if (!req.result.objectStoreNames.contains(STORE_NAME)) {
          req.result.createObjectStore(STORE_NAME);
        }
      };
      req.onsuccess = () => resolve(req.result);
      req.onerror = () => reject(req.error);
    });
  }

  function setFlag() {
    try { sessionStorage.setItem(FLAG_KEY, "1"); } catch (e) { /* ignore */ }
  }

  function clearFlag() {
    try { sessionStorage.removeItem(FLAG_KEY); } catch (e) { /* ignore */ }
  }

  function isTransferExpected() {
    try { return sessionStorage.getItem(FLAG_KEY) === "1"; } catch (e) { return false; }
  }

  function saveFileForTransfer(file) {
    setFlag();
    return openDB().then(
      (db) =>
        new Promise((resolve, reject) => {
          const tx = db.transaction(STORE_NAME, "readwrite");
          tx.objectStore(STORE_NAME).put(
            { name: file.name, type: file.type, size: file.size, blob: file },
            KEY
          );
          tx.oncomplete = () => resolve();
          tx.onerror = () => reject(tx.error);
        })
    ).catch((err) => {
      // Hand-off never made it into storage — don't leave the next page
      // waiting around forever for a file that's never coming.
      clearFlag();
      throw err;
    });
  }

  function readOnce() {
    return openDB().then(
      (db) =>
        new Promise((resolve, reject) => {
          const tx = db.transaction(STORE_NAME, "readwrite");
          const store = tx.objectStore(STORE_NAME);
          const getReq = store.get(KEY);
          getReq.onsuccess = () => {
            const record = getReq.result;
            if (record) store.delete(KEY);
            resolve(record || null);
          };
          getReq.onerror = () => reject(getReq.error);
        })
    );
  }

  function wait(ms) {
    return new Promise((resolve) => setTimeout(resolve, ms));
  }

  /**
   * Reads the handed-off file, retrying a few times with a short delay.
   * This protects against the (rare, but real on some mobile browsers)
   * case where the writing page navigated away a moment before its
   * IndexedDB write was fully durable, so the very first read on the
   * new page comes back empty even though a file really was sent.
   */
  function takeTransferredFile(retriesLeft, delayMs) {
    if (retriesLeft === undefined) retriesLeft = 6;
    if (delayMs === undefined) delayMs = 150;

    return readOnce()
      .then((record) => {
        if (record) {
          clearFlag();
          return new File([record.blob], record.name, { type: record.type });
        }
        if (retriesLeft > 0) {
          return wait(delayMs).then(() => takeTransferredFile(retriesLeft - 1, delayMs));
        }
        clearFlag();
        return null;
      })
      .catch((err) => {
        if (retriesLeft > 0) {
          return wait(delayMs).then(() => takeTransferredFile(retriesLeft - 1, delayMs));
        }
        clearFlag();
        throw err;
      });
  }

  global.ImageToolTransfer = {
    saveFileForTransfer,
    takeTransferredFile,
    isTransferExpected,
  };
})(window);
