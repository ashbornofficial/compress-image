(function(){
"use strict";

const app = document.getElementById("resize-image-app");
if(!app) return;

/* ============================================================
   ELEMENT REFS
   ============================================================ */
const dropPage        = document.getElementById("drop-page");
const dropZone         = document.getElementById("drop-zone");
const fileInput        = document.getElementById("file-input");
const workspacePage     = document.getElementById("workspace-page");
const fileNameLabel     = document.getElementById("file-name-label");

const btnMain           = document.getElementById("btn-main");
const btnLabel          = document.getElementById("btn-label");
const btnIconWrap       = document.getElementById("btn-icon-wrap");
const progressArea      = document.getElementById("progress-area");
const progressBar       = document.getElementById("progress-bar");
const progressText      = document.getElementById("progress-text");
const successArea       = document.getElementById("success-area");
const successDesc       = document.getElementById("success-desc");
const btnAgain          = document.getElementById("btn-again");
const errorMsg          = document.getElementById("error-msg");

const emptyPreview      = document.getElementById("empty-preview");
const beforeLayer        = document.getElementById("before-layer");
const afterLayer        = document.getElementById("after-layer");
const tagBefore          = document.getElementById("tag-before");
const tagAfter           = document.getElementById("tag-after");
const compareWrap       = document.getElementById("compare-wrap");
const compareHandle     = document.getElementById("compare-handle");
const sizeEst            = document.getElementById("size-est");
const estDims            = document.getElementById("est-dims");
const estFile            = document.getElementById("est-file");
const estReduction       = document.getElementById("est-reduction");
const zoomControls       = document.getElementById("zoom-controls");

const batchSection       = document.getElementById("batch-section");
const batchCountEl       = document.getElementById("batch-count");
const batchList          = document.getElementById("batch-list");
const downloadZipBtn     = document.getElementById("download-zip-btn");

const settingsTemplate  = document.getElementById("settings-block-template");
const settingsBlock     = settingsTemplate.content.firstElementChild.cloneNode(true);
const slotMobile         = document.getElementById("settings-slot-mobile");
const slotDesktop        = document.getElementById("settings-slot-desktop");
const desktopMQ          = window.matchMedia("(min-width:769px)");

function placeSettings(){
  const isDesktop = desktopMQ.matches;
  const target = isDesktop ? slotDesktop : slotMobile;
  if (target && settingsBlock.parentNode !== target) target.appendChild(settingsBlock);
  settingsBlock.classList.toggle("desktop", isDesktop);
}
placeSettings();
if (desktopMQ.addEventListener) desktopMQ.addEventListener("change", placeSettings);
else desktopMQ.addListener(placeSettings);
window.addEventListener("resize", placeSettings);

/* Settings controls now live inside the cloned template */
const tabBtns        = settingsBlock.querySelectorAll(".ri-tab");
const tabPanels       = settingsBlock.querySelectorAll(".ri-tab-panel");
const widthInput      = settingsBlock.querySelector("#width-input");
const heightInput     = settingsBlock.querySelector("#height-input");
const lockBtn         = settingsBlock.querySelector("#lock-btn");
const lockCheck       = settingsBlock.querySelector("#lock-check");
const percentChips    = settingsBlock.querySelectorAll(".chip");
const pctInput        = settingsBlock.querySelector("#pct-input");
const presetGrid      = settingsBlock.querySelector("#preset-grid");
const canvasW         = settingsBlock.querySelector("#canvas-w");
const canvasH         = settingsBlock.querySelector("#canvas-h");
const fmtBtns         = settingsBlock.querySelectorAll(".fmt-btn");
const qualitySlider   = settingsBlock.querySelector("#quality-slider");
const qualityVal      = settingsBlock.querySelector("#quality-val");
const bgSwatches      = settingsBlock.querySelectorAll(".swatch");
const bgPicker        = settingsBlock.querySelector("#bg-picker");
const dpiSelect       = settingsBlock.querySelector("#dpi-select");
const optSharpen      = settingsBlock.querySelector("#opt-sharpen");
const optSmooth       = settingsBlock.querySelector("#opt-smooth");
const optAutoOrient   = settingsBlock.querySelector("#opt-auto-orient");
const optWeb          = settingsBlock.querySelector("#opt-web");

/* ============================================================
   STATE
   ============================================================ */
const state = {
  files: [],          // {id,file,bitmap,w,h,name,size,type,resultBlob,resultUrl,resultW,resultH,status}
  activeId: null,
  mode: "pixels",
  lockRatio: true,
  quality: 0.85,
  format: "image/webp",
  bg: "transparent",
  activePreset: null,
  activePct: 50,
  isProcessing: false,
  isDone: false,
};

const PRESETS = [
  {name:"Instagram Post", w:1080, h:1080},
  {name:"Instagram Story", w:1080, h:1920},
  {name:"Facebook Post", w:1200, h:630},
  {name:"Facebook Cover", w:820, h:312},
  {name:"YouTube Thumbnail", w:1280, h:720},
  {name:"YouTube Banner", w:2560, h:1440},
  {name:"WhatsApp DP", w:500, h:500},
  {name:"Twitter / X Post", w:1600, h:900},
  {name:"LinkedIn Post", w:1200, h:627},
  {name:"Pinterest Pin", w:1000, h:1500},
  {name:"A4 (300dpi)", w:2480, h:3508},
  {name:"Passport Photo", w:600, h:600},
];

/* ============================================================
   HELPERS
   ============================================================ */
function fmtBytes(n){
  if (n < 1024) return n + " B";
  if (n < 1024*1024) return (n/1024).toFixed(1) + " KB";
  return (n/1024/1024).toFixed(2) + " MB";
}
function extFor(mime){ return {"image/jpeg":"jpg","image/png":"png","image/webp":"webp"}[mime] || "jpg"; }
function baseName(name){ return name.replace(/\.[^.]+$/, ""); }
function activeFile(){ return state.files.find(f => f.id === state.activeId); }

let toastEl, toastTimer;
function toast(msg, isError){
  if (!toastEl){
    toastEl = document.createElement("div");
    toastEl.className = "rz-toast";
    app.appendChild(toastEl);
  }
  toastEl.textContent = msg;
  toastEl.classList.toggle("error", !!isError);
  toastEl.classList.add("show");
  clearTimeout(toastTimer);
  toastTimer = setTimeout(()=> toastEl.classList.remove("show"), 2800);
}
function showError(m){ errorMsg.textContent = m; errorMsg.style.display = "block"; }
function hideError(){ errorMsg.style.display = "none"; }

/* ============================================================
   FILE INTAKE
   ============================================================ */
const ACCEPTED = ["image/jpeg","image/png","image/webp","image/avif","image/bmp","image/gif","image/tiff"];

if (window.UploadLayout) window.UploadLayout.bindDropZone(dropZone, fileInput, handleFiles);

async function handleFiles(fileOrFiles){
  const list = fileOrFiles instanceof FileList ? Array.from(fileOrFiles) : [fileOrFiles];
  const files = list.filter(f=>{
    const ok = ACCEPTED.includes(f.type) || /\.(jpe?g|png|webp|avif|bmp|gif|tiff?)$/i.test(f.name);
    if (!ok) toast(`Unsupported format: ${f.name}`, true);
    return ok;
  });
  if (!files.length) return;

  for (const file of files){
    if (file.size > 80*1024*1024) toast(`${file.name} is very large and may be slow`, false);
    try{
      const bitmap = await createImageBitmap(file, { imageOrientation: optAutoOrient.checked ? "from-image" : "none" }).catch(()=>null);
      if (!bitmap){ toast(`Could not read ${file.name}`, true); continue; }
      const id = "f" + Date.now() + Math.random().toString(36).slice(2,7);
      const rec = { id, file, bitmap, w:bitmap.width, h:bitmap.height, name:file.name, size:file.size, type:file.type, resultBlob:null, resultUrl:null, resultW:null, resultH:null, status:"queued" };
      state.files.push(rec);
      if (!state.activeId) state.activeId = id;
    }catch(err){
      toast(`Error reading ${file.name}`, true);
    }
  }
  if (state.files.length) onFilesReady();
}

function onFilesReady(){
  dropPage.style.display = "none";
  workspacePage.style.display = "block";
  hideError();
  fileNameLabel.textContent = state.files.length > 1 ? `${state.files.length} images selected` : state.files[0].name;
  btnMain.disabled = false;
  syncDimensionDefaults();
  renderBatchList();
  renderBeforePreview();
  setProcessMode();
  successArea.style.display = "none";
  progressArea.style.display = "none";
}

function syncDimensionDefaults(){
  const f = activeFile();
  if (!f) return;
  widthInput.value = f.w;
  heightInput.value = f.h;
  canvasW.value = f.w;
  canvasH.value = f.h;
}

/* ============================================================
   TABS
   ============================================================ */
tabBtns.forEach(btn=>{
  btn.addEventListener("click", ()=>{
    tabBtns.forEach(b=>b.classList.remove("active"));
    btn.classList.add("active");
    state.mode = btn.dataset.tab;
    tabPanels.forEach(p=>p.classList.toggle("active", p.dataset.panel === state.mode));
    if (state.isDone) setProcessMode();
    updateEstimate();
  });
});

/* ============================================================
   PIXELS / LOCK
   ============================================================ */
function setLock(on){
  state.lockRatio = on;
  lockCheck.checked = on;
  lockBtn.classList.toggle("on", on);
  lockBtn.setAttribute("aria-pressed", on);
}
lockBtn.addEventListener("click", ()=> setLock(!state.lockRatio));
lockCheck.addEventListener("change", ()=> setLock(lockCheck.checked));

widthInput.addEventListener("input", ()=>{
  const f = activeFile(); if (!f) return;
  if (state.lockRatio && widthInput.value) heightInput.value = Math.round(widthInput.value * (f.h/f.w));
  if (state.isDone) setProcessMode();
  updateEstimate();
});
heightInput.addEventListener("input", ()=>{
  const f = activeFile(); if (!f) return;
  if (state.lockRatio && heightInput.value) widthInput.value = Math.round(heightInput.value * (f.w/f.h));
  if (state.isDone) setProcessMode();
  updateEstimate();
});
[canvasW, canvasH].forEach(el=> el.addEventListener("input", ()=>{ if (state.isDone) setProcessMode(); updateEstimate(); }));

/* ============================================================
   PERCENT
   ============================================================ */
percentChips.forEach(chip=>{
  chip.addEventListener("click", ()=>{
    percentChips.forEach(c=>c.classList.remove("active"));
    chip.classList.add("active");
    state.activePct = Number(chip.dataset.pct);
    pctInput.value = state.activePct;
    if (state.isDone) setProcessMode();
    updateEstimate();
  });
});
pctInput.addEventListener("input", ()=>{
  state.activePct = Number(pctInput.value) || 1;
  percentChips.forEach(c=>c.classList.toggle("active", Number(c.dataset.pct) === state.activePct));
  if (state.isDone) setProcessMode();
  updateEstimate();
});

/* ============================================================
   PRESETS
   ============================================================ */
PRESETS.forEach(p=>{
  const card = document.createElement("button");
  card.type = "button";
  card.className = "preset-card";
  card.innerHTML = `<div class="p-name">${p.name}</div><div class="p-dim">${p.w} × ${p.h}</div>`;
  card.addEventListener("click", ()=>{
    presetGrid.querySelectorAll(".preset-card").forEach(c=>c.classList.remove("active"));
    card.classList.add("active");
    state.activePreset = p;
    if (state.isDone) setProcessMode();
    updateEstimate();
  });
  presetGrid.appendChild(card);
});

/* ============================================================
   FORMAT / QUALITY / BACKGROUND / ADVANCED
   ============================================================ */
fmtBtns.forEach(b=>{
  b.addEventListener("click", ()=>{
    fmtBtns.forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    state.format = b.dataset.fmt;
    if (state.isDone) setProcessMode();
    updateEstimate();
  });
});
qualitySlider.addEventListener("input", ()=>{
  state.quality = Number(qualitySlider.value)/100;
  qualityVal.textContent = qualitySlider.value + "%";
  if (state.isDone) setProcessMode();
  updateEstimate();
});
bgSwatches.forEach(sw=>{
  sw.addEventListener("click", ()=>{
    bgSwatches.forEach(s=>s.classList.remove("active"));
    sw.classList.add("active");
    state.bg = sw.dataset.bg;
    if (state.isDone) setProcessMode();
  });
});
bgPicker.addEventListener("input", ()=>{
  bgSwatches.forEach(s=>s.classList.remove("active"));
  state.bg = bgPicker.value;
  if (state.isDone) setProcessMode();
});
[optSharpen, optSmooth, optAutoOrient, optWeb, dpiSelect].forEach(el=>{
  if (!el) return;
  el.addEventListener("change", ()=>{ if (state.isDone) setProcessMode(); });
});

/* ============================================================
   TARGET RESOLUTION + ESTIMATE
   ============================================================ */
function resolveTarget(f){
  if (state.mode === "pixels") return { w: Math.max(1, Number(widthInput.value)||f.w), h: Math.max(1, Number(heightInput.value)||f.h), mode:"fit" };
  if (state.mode === "percent"){ const p = state.activePct/100; return { w: Math.max(1, Math.round(f.w*p)), h: Math.max(1, Math.round(f.h*p)), mode:"fit" }; }
  if (state.mode === "preset"){ const p = state.activePreset || PRESETS[0]; return { w: p.w, h: p.h, mode:"cover-canvas" }; }
  if (state.mode === "canvas") return { w: Math.max(1, Number(canvasW.value)||f.w), h: Math.max(1, Number(canvasH.value)||f.h), mode:"canvas" };
  return { w: f.w, h: f.h, mode:"fit" };
}

function updateEstimate(){
  const f = activeFile();
  if (!f) return;
  const t = resolveTarget(f);
  sizeEst.style.display = "grid";
  estDims.textContent = `${t.w} × ${t.h}`;
  const pixelRatio = (t.w*t.h) / (f.w*f.h);
  const qualityFactor = 0.35 + state.quality*0.9;
  const estBytes = Math.max(4000, f.size * pixelRatio * qualityFactor * (state.format==="image/png" ? 1.4 : 1));
  estFile.textContent = "~" + fmtBytes(estBytes);
  const reduction = Math.round((1 - estBytes/f.size) * 100);
  estReduction.textContent = (reduction > 0 ? "-" : "+") + Math.abs(reduction) + "%";
}

/* ============================================================
   PREVIEW (before / after compare)
   ============================================================ */
function renderBeforePreview(){
  const f = activeFile();
  if (!f) return;
  emptyPreview.style.display = "none";
  const c = document.createElement("canvas");
  c.width = f.bitmap.width; c.height = f.bitmap.height;
  c.getContext("2d").drawImage(f.bitmap, 0, 0);
  const url = c.toDataURL("image/jpeg", 0.85);
  beforeLayer.innerHTML = `<img src="${url}" alt="Original image preview">`;
  tagBefore.style.display = "block";
  afterLayer.innerHTML = "";
  tagAfter.style.display = "none";
  compareHandle.style.display = "none";
  updateEstimate();
}
function renderAfterPreview(url){
  afterLayer.innerHTML = `<img src="${url}" alt="Resized image preview">`;
  tagAfter.style.display = "block";
  compareHandle.style.display = "block";
  setSplit(50);
}

let dragging = false;
function setSplit(pct){
  pct = Math.max(0, Math.min(100, pct));
  afterLayer.style.clipPath = `inset(0 ${100-pct}% 0 0)`;
  compareHandle.style.left = pct + "%";
}
compareHandle.addEventListener("pointerdown", ()=>{ dragging = true; });
window.addEventListener("pointerup", ()=>{ dragging = false; });
window.addEventListener("pointermove", e=>{
  if (!dragging) return;
  const rect = compareWrap.getBoundingClientRect();
  setSplit(((e.clientX - rect.left)/rect.width)*100);
});

zoomControls.querySelectorAll("button").forEach(b=>{
  b.addEventListener("click", ()=>{
    zoomControls.querySelectorAll("button").forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    const z = b.dataset.zoom;
    compareWrap.style.aspectRatio = z === "fit" ? "4/3" : "1/1";
    compareWrap.querySelectorAll("img").forEach(img=>{
      img.style.objectFit = z === "fit" ? "contain" : "none";
      img.style.transform = z === "200" ? "scale(2)" : "scale(1)";
    });
  });
});

/* ============================================================
   FILTERS (sharpen / smooth) — simple convolution
   ============================================================ */
function applyConvolution(ctx, w, h, kernel){
  const src = ctx.getImageData(0,0,w,h);
  const dst = ctx.createImageData(w,h);
  const s = src.data, d = dst.data;
  const side = Math.round(Math.sqrt(kernel.length));
  const half = Math.floor(side/2);
  for (let y=0; y<h; y++){
    for (let x=0; x<w; x++){
      let r=0,g=0,b=0;
      for (let ky=0; ky<side; ky++){
        for (let kx=0; kx<side; kx++){
          const px = Math.min(w-1, Math.max(0, x+kx-half));
          const py = Math.min(h-1, Math.max(0, y+ky-half));
          const idx = (py*w+px)*4;
          const k = kernel[ky*side+kx];
          r += s[idx]*k; g += s[idx+1]*k; b += s[idx+2]*k;
        }
      }
      const o = (y*w+x)*4;
      d[o]=Math.min(255,Math.max(0,r)); d[o+1]=Math.min(255,Math.max(0,g)); d[o+2]=Math.min(255,Math.max(0,b)); d[o+3]=s[o+3];
    }
  }
  ctx.putImageData(dst,0,0);
}
const SHARPEN_KERNEL = [0,-1,0, -1,5,-1, 0,-1,0];
const SMOOTH_KERNEL  = [1/9,1/9,1/9, 1/9,1/9,1/9, 1/9,1/9,1/9];

/* ============================================================
   CORE RESIZE
   ============================================================ */
async function resizeOne(rec){
  const t = resolveTarget(rec);
  let canvas = document.createElement("canvas");
  let ctx;

  if (t.mode === "canvas"){
    canvas.width = t.w; canvas.height = t.h;
    ctx = canvas.getContext("2d");
    if (state.bg !== "transparent"){ ctx.fillStyle = state.bg; ctx.fillRect(0,0,t.w,t.h); }
    const scale = Math.min(t.w/rec.w, t.h/rec.h, 1);
    const dw = rec.w*scale, dh = rec.h*scale;
    ctx.imageSmoothingQuality = "high";
    ctx.drawImage(rec.bitmap, (t.w-dw)/2, (t.h-dh)/2, dw, dh);
  } else if (t.mode === "cover-canvas"){
    canvas.width = t.w; canvas.height = t.h;
    ctx = canvas.getContext("2d");
    if (state.bg !== "transparent"){ ctx.fillStyle = state.bg; ctx.fillRect(0,0,t.w,t.h); }
    const scale = Math.max(t.w/rec.w, t.h/rec.h);
    const dw = rec.w*scale, dh = rec.h*scale;
    ctx.imageSmoothingQuality = "high";
    ctx.drawImage(rec.bitmap, (t.w-dw)/2, (t.h-dh)/2, dw, dh);
  } else {
    canvas.width = t.w; canvas.height = t.h;
    ctx = canvas.getContext("2d");
    if (state.format === "image/jpeg"){
      ctx.fillStyle = (state.bg !== "transparent") ? state.bg : "#FFFFFF";
      ctx.fillRect(0,0,t.w,t.h);
    }
    ctx.imageSmoothingQuality = "high";
    ctx.drawImage(rec.bitmap, 0, 0, t.w, t.h);
  }

  if (optSmooth.checked) applyConvolution(ctx, canvas.width, canvas.height, SMOOTH_KERNEL);
  if (optSharpen.checked) applyConvolution(ctx, canvas.width, canvas.height, SHARPEN_KERNEL);

  const q = state.format === "image/png" ? undefined : state.quality;
  const blob = await new Promise(res => canvas.toBlob(res, state.format, q));
  return { blob, w: canvas.width, h: canvas.height };
}

/* ============================================================
   MAIN BUTTON / BATCH PROCESSING
   ============================================================ */
const STEPS = ["Reading image…","Analyzing…","Resizing…","Optimizing…","Generating preview…"];

function setDLMode(){
  btnMain.classList.add("dl-mode");
  btnLabel.textContent = state.files.length > 1 ? "Download All (.zip)" : "Download Image";
  btnIconWrap.innerHTML = '<i class="ti ti-download" aria-hidden="true"></i>';
  state.isDone = true;
}
function setProcessMode(){
  btnMain.classList.remove("dl-mode");
  btnLabel.textContent = state.files.length > 1 ? `Resize ${state.files.length} Images` : "Resize Image";
  btnIconWrap.innerHTML = '<i class="ti ti-arrow-right" aria-hidden="true"></i>';
  state.isDone = false;
}

btnMain.addEventListener("click", async ()=>{
  if (!state.files.length || state.isProcessing) return;

  if (state.isDone){
    if (state.files.length > 1){ downloadZipBtn.click(); }
    else {
      const f = activeFile();
      if (f && f.resultBlob) downloadBlob(f.resultBlob, baseName(f.name) + "-resized." + extFor(state.format));
    }
    return;
  }

  hideError();
  state.isProcessing = true;
  btnMain.disabled = true;
  progressArea.style.display = "block";
  successArea.style.display = "none";

  for (let i=0; i<state.files.length; i++){
    const rec = state.files[i];
    rec.status = "processing";
    renderBatchList();
    for (const step of STEPS){
      progressText.textContent = state.files.length > 1 ? `${step} (${i+1}/${state.files.length})` : step;
      progressBar.style.width = Math.round(((i + (STEPS.indexOf(step)+1)/STEPS.length) / state.files.length) * 100) + "%";
      await new Promise(r=>setTimeout(r, 50));
    }
    try{
      const { blob, w, h } = await resizeOne(rec);
      rec.resultBlob = blob;
      rec.resultW = w; rec.resultH = h;
      if (rec.resultUrl) URL.revokeObjectURL(rec.resultUrl);
      rec.resultUrl = URL.createObjectURL(blob);
      rec.status = "done";
    }catch(err){
      rec.status = "error";
      toast(`Failed to resize ${rec.name}`, true);
    }
    renderBatchList();
  }

  progressBar.style.width = "100%";
  progressText.textContent = "Done!";

  setTimeout(()=>{
    progressArea.style.display = "none";
    const done = state.files.filter(f=>f.resultBlob);
    const totalOrig = done.reduce((s,f)=>s+f.size,0);
    const totalOut  = done.reduce((s,f)=>s+f.resultBlob.size,0);
    successDesc.textContent = done.length > 1
      ? `${done.length} of ${state.files.length} images resized · ${fmtBytes(totalOrig)} → ${fmtBytes(totalOut)}`
      : (done.length ? `${fmtBytes(done[0].size)} → ${fmtBytes(done[0].resultBlob.size)}` : "Processing complete.");
    successArea.style.display = "block";
    btnMain.disabled = false;
    state.isProcessing = false;
    setDLMode();

    const f = activeFile();
    if (f && f.resultUrl){
      renderAfterPreview(f.resultUrl);
      estDims.textContent = `${f.resultW} × ${f.resultH}`;
      estFile.textContent = fmtBytes(f.resultBlob.size);
      const reduction = Math.round((1 - f.resultBlob.size/f.size)*100);
      estReduction.textContent = (reduction >= 0 ? "-" : "+") + Math.abs(reduction) + "%";
      sizeEst.style.display = "grid";
    }
  }, 300);

  toast("Resize complete");
});

btnAgain.addEventListener("click", resetAll);

function resetAll(){
  state.files.forEach(f=>{ if (f.resultUrl) URL.revokeObjectURL(f.resultUrl); });
  state.files = [];
  state.activeId = null;
  state.isProcessing = false;
  successArea.style.display = "none";
  progressArea.style.display = "none";
  hideError();
  emptyPreview.style.display = "flex";
  beforeLayer.innerHTML = ""; afterLayer.innerHTML = "";
  tagBefore.style.display = "none"; tagAfter.style.display = "none";
  compareHandle.style.display = "none";
  sizeEst.style.display = "none";
  btnMain.disabled = true;
  dropPage.style.display = "flex";
  workspacePage.style.display = "none";
  fileNameLabel.textContent = "Image settings";
  batchSection.style.display = "none";
  setProcessMode();
}

/* ============================================================
   BATCH LIST RENDER
   ============================================================ */
function renderBatchList(){
  if (state.files.length < 1){ batchSection.style.display = "none"; return; }
  batchSection.style.display = state.files.length > 1 ? "block" : "none";
  batchCountEl.textContent = state.files.length;
  batchList.innerHTML = "";
  state.files.forEach(rec=>{
    const item = document.createElement("div");
    item.className = "batch-item" + (rec.id === state.activeId ? " active-item" : "");
    const statusClass = {queued:"status-queued", processing:"status-processing", done:"status-done", error:"status-error"}[rec.status];
    const statusLabel = {queued:"Queued", processing:"Processing", done:"Done", error:"Error"}[rec.status];
    item.innerHTML = `
      <img class="batch-thumb" src="${rec.resultUrl || ''}" alt="">
      <div class="batch-meta">
        <div class="name">${rec.name}</div>
        <div class="dims">${rec.w}×${rec.h}${rec.resultW ? ' → '+rec.resultW+'×'+rec.resultH : ''} ${rec.resultBlob ? '· '+fmtBytes(rec.resultBlob.size) : ''}</div>
      </div>
      <span class="batch-status ${statusClass}">${statusLabel}</span>
      <button class="batch-dl" type="button" title="Download" ${rec.resultUrl ? '' : 'disabled'} aria-label="Download ${rec.name}">
        <i class="ti ti-download" aria-hidden="true"></i>
      </button>
    `;
    item.addEventListener("click", (e)=>{
      if (e.target.closest(".batch-dl")) return;
      state.activeId = rec.id;
      syncDimensionDefaults();
      renderBeforePreview();
      if (rec.resultUrl) renderAfterPreview(rec.resultUrl);
      renderBatchList();
    });
    const dlBtn = item.querySelector(".batch-dl");
    if (rec.resultUrl) dlBtn.addEventListener("click", (e)=>{ e.stopPropagation(); downloadBlob(rec.resultBlob, baseName(rec.name) + "-resized." + extFor(state.format)); });
    batchList.appendChild(item);
  });
}

function downloadBlob(blob, filename){
  const a = document.createElement("a");
  a.href = URL.createObjectURL(blob);
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  a.remove();
}

downloadZipBtn.addEventListener("click", async ()=>{
  const done = state.files.filter(f=>f.resultBlob);
  if (!done.length) return toast("Resize your images first", true);
  if (typeof JSZip === "undefined") return toast("ZIP library failed to load", true);
  const zip = new JSZip();
  done.forEach(f=> zip.file(baseName(f.name) + "-resized." + extFor(state.format), f.resultBlob));
  const blob = await zip.generateAsync({type:"blob"});
  downloadBlob(blob, "resized-images.zip");
  toast("ZIP ready for download");
});

})();
