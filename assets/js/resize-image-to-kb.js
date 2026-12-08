/**
 * Resize Image to KB — browser-only tool
 * Exact width × height + maximum file size (KB) → JPG.
 * Nothing is uploaded: decode, resize, compress and download all use
 * File / Canvas / Blob APIs inside the visitor's browser.
 */
(function(){
"use strict";

const app = document.getElementById("resize-image-app");
if(!app) return;

/* ---------- Config ---------- */
const CFG = { minQ:0.10, maxQ:0.95, maxIter:10, maxDim:8000, maxPixels:32e6, maxFileMB:50 };
const ACCEPTED = ["image/jpeg","image/png","image/webp"];

/* ---------- Element refs ---------- */
const $ = id => document.getElementById(id);
const dropPage = $("drop-page"), dropZone = $("drop-zone"), fileInput = $("file-input");
const workspacePage = $("workspace-page"), fileNameLabel = $("file-name-label");
const btnMain = $("btn-main"), btnLabel = $("btn-label"), btnIconWrap = $("btn-icon-wrap");
const progressArea = $("progress-area"), progressBar = $("progress-bar"), progressText = $("progress-text");
const successArea = $("success-area"), successDesc = $("success-desc"), btnAgain = $("btn-again");
const errorMsg = $("error-msg"), failBox = $("fail-box");
const emptyPreview = $("empty-preview"), beforeLayer = $("before-layer"), afterLayer = $("after-layer");
const tagBefore = $("tag-before"), tagAfter = $("tag-after");
const compareWrap = $("compare-wrap"), compareHandle = $("compare-handle"), zoomControls = $("zoom-controls");
const sizeEst = $("size-est"), estDims = $("est-dims"), estFile = $("est-file"), estChange = $("est-reduction");

/* Settings block is cloned into the desktop sidebar or the mobile slot */
const settingsBlock = $("settings-block-template").content.firstElementChild.cloneNode(true);
const slotMobile = $("settings-slot-mobile"), slotDesktop = $("settings-slot-desktop");
const desktopMQ = window.matchMedia("(min-width:769px)");
function placeSettings(){
  const isDesktop = desktopMQ.matches;
  const target = isDesktop ? slotDesktop : slotMobile;
  if (target && settingsBlock.parentNode !== target) target.appendChild(settingsBlock);
  settingsBlock.classList.toggle("desktop", isDesktop);
}
placeSettings();
if (desktopMQ.addEventListener) desktopMQ.addEventListener("change", placeSettings); else desktopMQ.addListener(placeSettings);

const widthInput = settingsBlock.querySelector("#width-input");
const heightInput = settingsBlock.querySelector("#height-input");
const lockBtn = settingsBlock.querySelector("#lock-btn");
const lockCheck = settingsBlock.querySelector("#lock-check");
const stretchWarn = settingsBlock.querySelector("#stretch-warn");
const kbInput = settingsBlock.querySelector("#kb-input");
const kbChips = settingsBlock.querySelectorAll(".chip");
const bgSwatches = settingsBlock.querySelectorAll(".swatch");
const bgPicker = settingsBlock.querySelector("#bg-picker");

/* ---------- State ---------- */
const state = { file:null, img:null, srcUrl:null, w:0, h:0, lock:false, bg:"#FFFFFF",
                outBlob:null, outUrl:null, busy:false, done:false };

/* ---------- Helpers ---------- */
const fmtKB = b => (b/1024).toFixed(2) + " KB";
const fmtBytes = n => n < 1048576 ? fmtKB(n) : (n/1048576).toFixed(2) + " MB";
const baseName = n => n.replace(/\.[^.]+$/, "");
const tick = () => new Promise(r => setTimeout(r, 0));
function showError(m){ errorMsg.textContent = m; errorMsg.style.display = "block"; }
function hideError(){ errorMsg.style.display = "none"; failBox.classList.remove("fail"); failBox.textContent = ""; }
function revokeOut(){ if (state.outUrl){ URL.revokeObjectURL(state.outUrl); state.outUrl = null; } state.outBlob = null; }

let toastEl, toastTimer;
function toast(msg, isError){
  if (!toastEl){ toastEl = document.createElement("div"); toastEl.className = "rz-toast"; app.appendChild(toastEl); }
  toastEl.textContent = msg; toastEl.classList.toggle("error", !!isError); toastEl.classList.add("show");
  clearTimeout(toastTimer); toastTimer = setTimeout(()=> toastEl.classList.remove("show"), 2800);
}

/* ---------- File intake ---------- */
if (window.UploadLayout) window.UploadLayout.bindDropZone(dropZone, fileInput, handleFile);

function handleFile(fileOrList){
  const file = (fileOrList instanceof FileList) ? fileOrList[0] : fileOrList;
  if (!file) return;
  if (!ACCEPTED.includes(file.type)) return toast("Unsupported file. Please choose a JPG, PNG or WebP image.", true);
  if (file.size > CFG.maxFileMB*1048576) return toast("File is too large (limit " + CFG.maxFileMB + " MB).", true);

  const url = URL.createObjectURL(file), img = new Image();
  img.onload = function(){
    resetResult();
    if (state.srcUrl) URL.revokeObjectURL(state.srcUrl);
    state.file = file; state.img = img; state.srcUrl = url;
    state.w = img.naturalWidth; state.h = img.naturalHeight;
    widthInput.value = state.w; heightInput.value = state.h;
    fileNameLabel.textContent = file.name;
    const s = document.createElement("small");
    s.textContent = state.w + " × " + state.h + " px · " + fmtBytes(file.size);
    fileNameLabel.appendChild(s);
    dropPage.style.display = "none"; workspacePage.style.display = "block";
    btnMain.disabled = false; setProcessMode(); hideError(); renderBefore(); updateStretchWarn();
  };
  img.onerror = function(){ URL.revokeObjectURL(url); toast("This image could not be read. It may be corrupted.", true); };
  img.src = url;
}

/* ---------- Settings wiring ---------- */
function invalidate(){ if (state.done){ resetResult(); setProcessMode(); } }
function updateStretchWarn(){
  const w = Number(widthInput.value), h = Number(heightInput.value);
  if (!state.img || !w || !h){ stretchWarn.classList.remove("show"); return; }
  const diff = Math.abs((w/h) / (state.w/state.h) - 1);
  stretchWarn.classList.toggle("show", diff > 0.01);
}
function setLock(on){ state.lock = on; lockCheck.checked = on; lockBtn.classList.toggle("on", on); lockBtn.setAttribute("aria-pressed", on); }
function syncFromWidth(){ if (state.img && Number(widthInput.value) > 0) heightInput.value = Math.round(Number(widthInput.value) * state.h / state.w); }
lockBtn.addEventListener("click", ()=>{ setLock(!state.lock); if (state.lock) syncFromWidth(); updateStretchWarn(); invalidate(); });
lockCheck.addEventListener("change", ()=>{ setLock(lockCheck.checked); if (state.lock) syncFromWidth(); updateStretchWarn(); invalidate(); });
widthInput.addEventListener("input", ()=>{ if (state.lock) syncFromWidth(); updateStretchWarn(); invalidate(); });
heightInput.addEventListener("input", ()=>{
  if (state.lock && state.img && Number(heightInput.value) > 0) widthInput.value = Math.round(Number(heightInput.value) * state.w / state.h);
  updateStretchWarn(); invalidate();
});
kbInput.addEventListener("input", ()=>{
  kbChips.forEach(c => c.classList.toggle("active", c.dataset.kb === kbInput.value)); invalidate();
});
kbChips.forEach(c => c.addEventListener("click", ()=>{
  kbInput.value = c.dataset.kb; kbChips.forEach(x => x.classList.toggle("active", x === c)); invalidate();
}));
bgSwatches.forEach(sw => sw.addEventListener("click", ()=>{
  bgSwatches.forEach(s => s.classList.remove("active")); sw.classList.add("active"); state.bg = sw.dataset.bg; invalidate();
}));
bgPicker.addEventListener("input", ()=>{ bgSwatches.forEach(s => s.classList.remove("active")); state.bg = bgPicker.value; invalidate(); });

/* ---------- Preview (before / after) ---------- */
function renderBefore(){
  emptyPreview.style.display = "none";
  beforeLayer.innerHTML = ""; const i = document.createElement("img"); i.src = state.srcUrl; i.alt = "Original image preview"; beforeLayer.appendChild(i);
  tagBefore.style.display = "block"; afterLayer.innerHTML = ""; tagAfter.style.display = "none"; compareHandle.style.display = "none";
  sizeEst.style.display = "none";
}
function renderAfter(url){
  afterLayer.innerHTML = ""; const i = document.createElement("img"); i.src = url; i.alt = "Processed JPG preview"; afterLayer.appendChild(i);
  tagAfter.style.display = "block"; compareHandle.style.display = "block"; setSplit(50); applyZoom(zoomControls.querySelector(".active").dataset.zoom);
}
function setSplit(p){ p = Math.max(0, Math.min(100, p)); afterLayer.style.clipPath = "inset(0 " + (100-p) + "% 0 0)"; compareHandle.style.left = p + "%"; }
let dragging = false;
compareHandle.addEventListener("pointerdown", ()=>{ dragging = true; });
window.addEventListener("pointerup", ()=>{ dragging = false; });
window.addEventListener("pointermove", e=>{ if (!dragging) return; const r = compareWrap.getBoundingClientRect(); setSplit((e.clientX - r.left)/r.width*100); });
function applyZoom(z){
  compareWrap.style.aspectRatio = z === "fit" ? "4/3" : "1/1";
  compareWrap.querySelectorAll("img").forEach(img => { img.style.objectFit = z === "fit" ? "contain" : "none"; });
}
zoomControls.querySelectorAll("button").forEach(b => b.addEventListener("click", ()=>{
  zoomControls.querySelectorAll("button").forEach(x => x.classList.remove("active")); b.classList.add("active"); applyZoom(b.dataset.zoom);
}));

/* ---------- Validation ---------- */
function validate(){
  const w = Number(widthInput.value), h = Number(heightInput.value), kb = Number(kbInput.value);
  if (!widthInput.value || !heightInput.value || !kbInput.value) return {err:"Enter a width, height and maximum size."};
  if (!Number.isInteger(w) || !Number.isInteger(h) || w < 1 || h < 1) return {err:"Width and height must be whole numbers of 1 px or more."};
  if (w > CFG.maxDim || h > CFG.maxDim || w*h > CFG.maxPixels) return {err:"Those dimensions are too large for a browser canvas. Use at most " + CFG.maxDim + " px per side and " + (CFG.maxPixels/1e6) + " megapixels."};
  if (!isFinite(kb) || kb <= 0) return {err:"Maximum size must be a number greater than 0."};
  return {w, h, kb, maxBytes:Math.floor(kb*1024)};
}

/* ---------- Encoding ---------- */
function encode(canvas, q){
  return new Promise((res, rej) => {
    try{ canvas.toBlob(b => b ? res(b) : rej(new Error("Your browser could not export a JPG.")), "image/jpeg", q); }
    catch(e){ rej(e); }
  });
}
function setProgress(pct, text){ progressBar.style.width = pct + "%"; progressText.textContent = text; }

/* Highest JPEG quality whose real Blob size is <= maxBytes (bounded binary search). */
async function compress(canvas, maxBytes){
  setProgress(10, "Compressing… best quality");
  let best = await encode(canvas, CFG.maxQ), bestQ = CFG.maxQ;
  if (best.size <= maxBytes) return {blob:best, quality:bestQ};
  setProgress(25, "Checking lowest quality…");
  const low = await encode(canvas, CFG.minQ);
  if (low.size > maxBytes) return {blob:low, quality:CFG.minQ, tooBig:true};
  best = low; bestQ = CFG.minQ;
  let lo = CFG.minQ, hi = CFG.maxQ;
  for (let i = 0; i < CFG.maxIter && (hi - lo) >= 0.005; i++){
    const mid = (lo + hi)/2;
    setProgress(30 + Math.round((i+1)/CFG.maxIter*60), "Finding best quality… pass " + (i+1) + "/" + CFG.maxIter);
    await tick();
    const b = await encode(canvas, mid);
    if (b.size <= maxBytes){ best = b; bestQ = mid; lo = mid; } else hi = mid;
  }
  return {blob:best, quality:bestQ};
}

/* ---------- Main button ---------- */
function setDLMode(){ btnMain.classList.add("dl-mode"); btnLabel.textContent = "Download JPG"; btnIconWrap.innerHTML = '<i class="ti ti-download" aria-hidden="true"></i>'; state.done = true; }
function setProcessMode(){ btnMain.classList.remove("dl-mode"); btnLabel.textContent = "Resize & Compress"; btnIconWrap.innerHTML = '<i class="ti ti-arrow-right" aria-hidden="true"></i>'; state.done = false; }
function resetResult(){
  revokeOut(); state.done = false;
  successArea.style.display = "none"; progressArea.style.display = "none"; sizeEst.style.display = "none";
  afterLayer.innerHTML = ""; tagAfter.style.display = "none"; compareHandle.style.display = "none";
  failBox.classList.remove("fail"); failBox.textContent = "";
}
function download(){
  if (!state.outBlob || !state.outUrl) return;
  const a = document.createElement("a");
  a.href = state.outUrl; a.download = baseName(state.file.name) + "-resized.jpg";
  document.body.appendChild(a); a.click(); a.remove();
}

btnMain.addEventListener("click", async ()=>{
  if (state.busy || !state.img) return;
  if (state.done) return download();

  hideError();
  const v = validate();
  if (v.err) return showError(v.err);

  state.busy = true; btnMain.disabled = true; resetResult();
  progressArea.style.display = "block"; setProgress(5, "Resizing…");
  let canvas;
  try{
    await tick();
    canvas = document.createElement("canvas"); canvas.width = v.w; canvas.height = v.h;
    const ctx = canvas.getContext("2d");
    if (!ctx) throw new Error("Your browser could not create a canvas.");
    ctx.fillStyle = state.bg; ctx.fillRect(0, 0, v.w, v.h);   // transparent PNG/WebP → chosen colour, never black
    ctx.imageSmoothingEnabled = true; ctx.imageSmoothingQuality = "high";
    ctx.drawImage(state.img, 0, 0, v.w, v.h);

    const r = await compress(canvas, v.maxBytes);
    const blob = r.blob;
    if (blob.type !== "image/jpeg") throw new Error("Your browser did not produce a JPG.");

    if (r.tooBig || blob.size > v.maxBytes){
      progressArea.style.display = "none";
      failBox.textContent = "Cannot reach " + v.kb + " KB at " + v.w + " × " + v.h + " px. The smallest JPG this tool can make is " + fmtKB(blob.size) +
        ". Increase the maximum size or reduce the width/height and try again. No file was created, and your dimensions were not changed.";
      failBox.classList.add("fail");
      return;
    }

    // Verify the exact blob: decode it and confirm the pixel size.
    setProgress(95, "Verifying output…");
    const url = URL.createObjectURL(blob), chk = new Image();
    await new Promise((res, rej) => { chk.onload = res; chk.onerror = () => rej(new Error("The output could not be verified.")); chk.src = url; });
    if (chk.naturalWidth !== v.w || chk.naturalHeight !== v.h){ URL.revokeObjectURL(url); throw new Error("Output dimensions did not match the request."); }

    state.outBlob = blob; state.outUrl = url;
    renderAfter(url);
    estDims.textContent = v.w + " × " + v.h;
    estFile.textContent = fmtKB(blob.size);
    const red = Math.round((1 - blob.size/state.file.size)*100);
    estChange.textContent = (red >= 0 ? "-" : "+") + Math.abs(red) + "%";
    sizeEst.style.display = "grid";
    progressArea.style.display = "none";
    successDesc.textContent = fmtKB(blob.size) + " (limit " + v.kb + " KB) · JPG quality ≈ " + Math.round(r.quality*100);
    successArea.style.display = "block";
    setDLMode();
    toast("Done — " + fmtKB(blob.size));
  }catch(err){
    progressArea.style.display = "none";
    showError((err && err.message ? err.message : "Something went wrong.") + " Try smaller dimensions or another browser.");
  }finally{
    if (canvas){ canvas.width = canvas.height = 0; }  // release memory
    state.busy = false; btnMain.disabled = false;
  }
});

/* ---------- Start again ---------- */
btnAgain.addEventListener("click", ()=>{
  resetResult(); hideError();
  if (state.srcUrl){ URL.revokeObjectURL(state.srcUrl); state.srcUrl = null; }
  state.file = null; state.img = null;
  beforeLayer.innerHTML = ""; tagBefore.style.display = "none"; emptyPreview.style.display = "flex";
  btnMain.disabled = true; setProcessMode(); fileNameLabel.textContent = "Image settings";
  dropPage.style.display = "flex"; workspacePage.style.display = "none";
});

window.addEventListener("beforeunload", ()=>{ if (state.srcUrl) URL.revokeObjectURL(state.srcUrl); revokeOut(); });
})();
