(function(){
  "use strict";

  let origFile=null,origBytes=0,outputBlob=null,outputUrl=null,isProcessing=false,isDone=false;
  let selectedFormat="image/jpeg",selectedExt="jpg",quality=90,bgColor="#ffffff";
  let actualExt="jpg",didFallback=false;
  let origImgEl=new Image();

  const app=document.getElementById("convert-image-app");
  if(!app)return;

  const dropPage=document.getElementById("drop-page");
  const dropZone=document.getElementById("drop-zone");
  const fileInput=document.getElementById("file-input");
  const workspacePage=document.getElementById("workspace-page");
  const fileNameLabel=document.getElementById("file-name-label");
  const btnMain=document.getElementById("btn-main");
  const btnLabel=document.getElementById("btn-label");
  const btnIconWrap=document.getElementById("btn-icon-wrap");
  const progressArea=document.getElementById("progress-area");
  const progressBar=document.getElementById("progress-bar");
  const progressText=document.getElementById("progress-text");
  const successArea=document.getElementById("success-area");
  const successDesc=document.getElementById("success-desc");
  const btnAgain=document.getElementById("btn-again");
  const origImg=document.getElementById("orig-img");
  const outImg=document.getElementById("out-img");
  const origPlaceholder=document.getElementById("orig-placeholder");
  const outPlaceholder=document.getElementById("out-placeholder");
  const origSizeEl=document.getElementById("orig-size");
  const outSizeEl=document.getElementById("out-size");
  const matchBadge=document.getElementById("match-badge");
  const statsRow=document.getElementById("stats-row");
  const errorMsg=document.getElementById("error-msg");
  const workCanvas=document.getElementById("work-canvas");
  const ctx=workCanvas.getContext("2d");
  const settingsTemplate=document.getElementById("settings-block-template");
  const settingsBlock=settingsTemplate.content.firstElementChild.cloneNode(true);
  const slotMobile=document.getElementById("settings-slot-mobile");
  const slotDesktop=document.getElementById("settings-slot-desktop");
  const desktopMQ=window.matchMedia("(min-width:769px)");

  function placeSettings(){
    const isDesktop=desktopMQ.matches;
    const target=isDesktop?slotDesktop:slotMobile;
    if(target&&settingsBlock.parentNode!==target)target.appendChild(settingsBlock);
    settingsBlock.classList.toggle("desktop",isDesktop);
  }
  placeSettings();
  if(desktopMQ.addEventListener)desktopMQ.addEventListener("change",placeSettings);
  else desktopMQ.addListener(placeSettings);
  window.addEventListener("resize",placeSettings);

  const qualityCard=settingsBlock.querySelector("#quality-card");
  const qualitySlider=settingsBlock.querySelector("#quality-slider");
  const qualityValue=settingsBlock.querySelector("#quality-value");
  const bgCard=settingsBlock.querySelector("#bg-card");
  const bgCustom=settingsBlock.querySelector("#bg-custom");
  const fmtNote=settingsBlock.querySelector("#fmt-note");

  const MIME_TO_EXT={"image/jpeg":"jpg","image/png":"png","image/webp":"webp","image/avif":"avif","image/gif":"gif"};
  const LOSSLESS_FORMATS=["image/png","image/gif"];
  const MAY_FALLBACK_FORMATS=["image/avif","image/gif"];

  function setDLMode(){
    btnMain.classList.add("dl-mode");
    btnLabel.textContent="Download Image";
    btnIconWrap.innerHTML='<i class="ti ti-download" aria-hidden="true"></i>';
    isDone=true;
  }
  function setProcessMode(){
    btnMain.classList.remove("dl-mode");
    btnLabel.textContent="Convert Image";
    btnIconWrap.innerHTML='<i class="ti ti-arrow-right" aria-hidden="true"></i>';
    isDone=false;
  }

  function updateFormatUI(){
    const lossless=LOSSLESS_FORMATS.indexOf(selectedFormat)!==-1;
    qualityCard.classList.toggle("disabled",lossless);
    qualitySlider.disabled=lossless;
    // Background fill only matters when flattening onto an opaque JPG.
    bgCard.style.display=selectedFormat==="image/jpeg"?"flex":"none";
    // AVIF/GIF encoding support varies by browser; warn it may fall back to PNG.
    if(fmtNote)fmtNote.style.display=MAY_FALLBACK_FORMATS.indexOf(selectedFormat)!==-1?"block":"none";
  }

  if(window.UploadLayout)window.UploadLayout.bindDropZone(dropZone,fileInput,handleFile);
  else {
    ["dragenter","dragover"].forEach(ev=>dropZone.addEventListener(ev,e=>{
      e.preventDefault();
      dropZone.classList.add("dragover");
    }));
    ["dragleave","drop"].forEach(ev=>dropZone.addEventListener(ev,()=>dropZone.classList.remove("dragover")));
    dropZone.addEventListener("drop",e=>{
      e.preventDefault();
      if(e.dataTransfer.files.length)handleFile(e.dataTransfer.files[0]);
    });
    fileInput.addEventListener("change",()=>{
      if(fileInput.files.length)handleFile(fileInput.files[0]);
      fileInput.value="";
    });
  }

  settingsBlock.querySelectorAll(".fmt-btn").forEach(b=>b.addEventListener("click",()=>{
    settingsBlock.querySelectorAll(".fmt-btn").forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    selectedFormat=b.dataset.fmt;
    selectedExt=b.dataset.ext;
    updateFormatUI();
    if(isDone)setProcessMode();
  }));

  qualitySlider.addEventListener("input",()=>{
    quality=parseInt(qualitySlider.value,10);
    qualityValue.textContent=quality;
    if(isDone)setProcessMode();
  });

  settingsBlock.querySelectorAll(".bg-swatch[data-bg]").forEach(b=>b.addEventListener("click",()=>{
    settingsBlock.querySelectorAll(".bg-swatch").forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    bgColor=b.dataset.bg;
    if(bgCustom)bgCustom.value=bgColor;
    if(isDone)setProcessMode();
  }));
  if(bgCustom)bgCustom.addEventListener("input",()=>{
    settingsBlock.querySelectorAll(".bg-swatch").forEach(x=>x.classList.remove("active"));
    bgCustom.closest(".bg-swatch").classList.add("active");
    bgColor=bgCustom.value;
    if(isDone)setProcessMode();
  });

  updateFormatUI();

  function handleFile(f){
    if(!/^image\//.test(f.type)){
      showError("Please select a valid image file.");
      return;
    }
    hideError();
    origFile=f;
    origBytes=f.size;
    fileNameLabel.textContent=f.name;
    const reader=new FileReader();
    reader.onload=e=>{
      origImgEl=new Image();
      origImgEl.onload=()=>{
        workCanvas.width=origImgEl.naturalWidth||origImgEl.width;
        workCanvas.height=origImgEl.naturalHeight||origImgEl.height;
        origImg.src=e.target.result;
        origImg.style.display="block";
        origPlaceholder.style.display="none";
        origSizeEl.textContent=fmtSize(origBytes);
        dropPage.style.display="none";
        workspacePage.style.display="block";
        btnMain.disabled=false;
        successArea.style.display="none";
        matchBadge.className="match-badge";
        matchBadge.innerHTML="";
        statsRow.style.display="none";
        outImg.style.display="none";
        outPlaceholder.style.display="flex";
        outSizeEl.textContent="-";
        setProcessMode();
      };
      origImgEl.onerror=()=>showError("Could not load that image. Please try a different file.");
      origImgEl.src=e.target.result;
    };
    reader.onerror=()=>showError("Could not read that file. Please try again.");
    reader.readAsDataURL(f);
  }

  btnMain.addEventListener("click",async()=>{
    if(!origFile||isProcessing)return;
    if(isDone){
      if(!outputBlob||!outputUrl)return;
      const a=document.createElement("a");
      a.href=outputUrl;
      a.download=origFile.name.replace(/\.[^.]+$/,"")+"."+actualExt;
      a.click();
      return;
    }

    hideError();
    isProcessing=true;
    btnMain.disabled=true;
    progressArea.style.display="block";
    successArea.style.display="none";
    statsRow.style.display="none";
    matchBadge.className="match-badge";
    setProgress(20,"Reading original file...");

    try{
      await new Promise(r=>setTimeout(r,60));
      setProgress(55,"Converting to "+selectedExt.toUpperCase()+"...");
      const blob=await encodeOutputBlob();
      if(!blob)throw new Error("encode failed");
      await new Promise(r=>setTimeout(r,60));
      setProgress(90,"Almost done...");

      if(outputUrl)URL.revokeObjectURL(outputUrl);
      outputBlob=blob;
      outputUrl=URL.createObjectURL(blob);
      outImg.src=outputUrl;
      outImg.style.display="block";
      outPlaceholder.style.display="none";
      outSizeEl.textContent=fmtSize(blob.size);

      // Canvas silently substitutes an unsupported requested type with PNG —
      // detect that and label the result with what was actually produced.
      actualExt=MIME_TO_EXT[blob.type]||selectedExt;
      didFallback=(blob.type&&blob.type!==selectedFormat);

      matchBadge.className="match-badge success";
      if(didFallback){
        matchBadge.innerHTML='<i class="ti ti-alert-circle" aria-hidden="true"></i> Your browser can\'t encode '+selectedExt.toUpperCase()+" — saved as "+actualExt.toUpperCase()+" instead";
      }else{
        matchBadge.innerHTML='<i class="ti ti-circle-check" aria-hidden="true"></i> Converted to '+actualExt.toUpperCase()+" successfully";
      }

      const diff=blob.size-origBytes;
      const pct=origBytes?((Math.abs(diff)/origBytes)*100).toFixed(1):"0.0";
      document.getElementById("st-orig").textContent=fmtSize(origBytes);
      document.getElementById("st-out").textContent=fmtSize(blob.size);
      document.getElementById("st-inc").textContent=(diff<=0?"-":"+")+pct+"%";
      document.getElementById("st-added").textContent=fmtSize(Math.abs(diff));
      statsRow.style.display="grid";

      setProgress(100,"Done!");
      setTimeout(()=>{
        progressArea.style.display="none";
        successDesc.textContent=fmtSize(origBytes)+" -> "+fmtSize(blob.size)+" ("+actualExt.toUpperCase()+")";
        successArea.style.display="block";
        btnMain.disabled=false;
        isProcessing=false;
        setDLMode();
      },400);
    }catch(e){
      progressArea.style.display="none";
      showError("Conversion failed. Please try a different file or format.");
      btnMain.disabled=false;
      isProcessing=false;
    }
  });

  btnAgain.addEventListener("click",()=>{
    origFile=null;
    origBytes=0;
    outputBlob=null;
    didFallback=false;
    if(outputUrl)URL.revokeObjectURL(outputUrl);
    outputUrl=null;
    isProcessing=false;
    successArea.style.display="none";
    progressArea.style.display="none";
    matchBadge.className="match-badge";
    matchBadge.innerHTML="";
    statsRow.style.display="none";
    origImg.style.display="none";
    origPlaceholder.style.display="flex";
    outImg.style.display="none";
    outPlaceholder.style.display="flex";
    origSizeEl.textContent="-";
    outSizeEl.textContent="-";
    btnMain.disabled=true;
    dropPage.style.display="flex";
    workspacePage.style.display="none";
    fileNameLabel.textContent="Image settings";
    setProcessMode();
    hideError();
  });

  function setProgress(p,t){progressBar.style.width=p+"%";progressText.textContent=t;}

  function encodeOutputBlob(){
    return new Promise((resolve,reject)=>{
      const canvas=document.createElement("canvas");
      canvas.width=origImgEl.naturalWidth||origImgEl.width;
      canvas.height=origImgEl.naturalHeight||origImgEl.height;
      const outCtx=canvas.getContext("2d");
      if(selectedFormat==="image/jpeg"){
        outCtx.fillStyle=bgColor;
        outCtx.fillRect(0,0,canvas.width,canvas.height);
      }
      outCtx.drawImage(origImgEl,0,0);
      const q=LOSSLESS_FORMATS.indexOf(selectedFormat)!==-1?undefined:quality/100;
      canvas.toBlob(blob=>{
        if(blob)resolve(blob);else reject(new Error("toBlob returned null"));
      },selectedFormat,q);
    });
  }

  function fmtSize(b){return b<1024?b+" B":b<1048576?(b/1024).toFixed(1)+" KB":(b/1048576).toFixed(2)+" MB";}
  function showError(m){errorMsg.textContent=m;errorMsg.style.display="block";}
  function hideError(){errorMsg.style.display="none";}
})();
