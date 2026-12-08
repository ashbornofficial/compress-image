(function(){
  "use strict";

  let origFile=null,origBytes=0,outputBlob=null,outputUrl=null,isProcessing=false,isDone=false;
  let origImgEl=new Image();
  let rotation=0,flipH=false,flipV=false,bgMode="white",bgColor="#ffffff";

  const app=document.getElementById("rotate-image-app");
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

  const angleSlider=settingsBlock.querySelector("#angle-slider");
  const angleValue=settingsBlock.querySelector("#angle-value");
  const resetAngleBtn=settingsBlock.querySelector("#btn-reset-angle");
  const flipHBtn=settingsBlock.querySelector('[data-flip="h"]');
  const flipVBtn=settingsBlock.querySelector('[data-flip="v"]');
  const bgCard=settingsBlock.querySelector("#bg-card");
  const bgCustom=settingsBlock.querySelector("#bg-custom");
  const transparentSwatch=settingsBlock.querySelector('[data-bg="transparent"]');

  function setDLMode(){
    btnMain.classList.add("dl-mode");
    btnLabel.textContent="Download Image";
    btnIconWrap.innerHTML='<i class="ti ti-download" aria-hidden="true"></i>';
    isDone=true;
  }
  function setProcessMode(){
    btnMain.classList.remove("dl-mode");
    btnLabel.textContent="Rotate Image";
    btnIconWrap.innerHTML='<i class="ti ti-arrow-right" aria-hidden="true"></i>';
    isDone=false;
  }

  function normalizeAngle(a){
    let n=a%360;
    if(n>180)n-=360;
    if(n<-180)n+=360;
    return n;
  }

  function updateAngleUI(){
    angleSlider.value=normalizeAngle(rotation);
    angleValue.textContent=Math.round(normalizeAngle(rotation));
  }

  function updateBgUI(){
    const supportsAlpha=origFile&&(origFile.type==="image/png"||origFile.type==="image/webp"||origFile.type==="image/gif");
    if(transparentSwatch)transparentSwatch.style.display=supportsAlpha?"block":"none";
    if(!supportsAlpha&&bgMode==="transparent"){
      bgMode="white";
      bgColor="#ffffff";
      settingsBlock.querySelectorAll(".bg-swatch").forEach(x=>x.classList.remove("active"));
      const whiteSwatch=settingsBlock.querySelector('[data-bg="#ffffff"]');
      if(whiteSwatch)whiteSwatch.classList.add("active");
    }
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

  settingsBlock.querySelectorAll(".action-btn[data-action]").forEach(b=>b.addEventListener("click",()=>{
    if(b.dataset.action==="left")rotation-=90;
    if(b.dataset.action==="right")rotation+=90;
    if(b.dataset.action==="180")rotation+=180;
    rotation=normalizeAngle(rotation);
    updateAngleUI();
    onSettingChanged();
  }));

  angleSlider.addEventListener("input",()=>{
    rotation=parseInt(angleSlider.value,10);
    angleValue.textContent=rotation;
    onSettingChanged();
  });

  resetAngleBtn.addEventListener("click",()=>{
    rotation=0;
    flipH=false;
    flipV=false;
    updateAngleUI();
    flipHBtn.classList.remove("active");
    flipVBtn.classList.remove("active");
    onSettingChanged();
  });

  flipHBtn.addEventListener("click",()=>{
    flipH=!flipH;
    flipHBtn.classList.toggle("active",flipH);
    onSettingChanged();
  });
  flipVBtn.addEventListener("click",()=>{
    flipV=!flipV;
    flipVBtn.classList.toggle("active",flipV);
    onSettingChanged();
  });

  settingsBlock.querySelectorAll(".bg-swatch[data-bg]").forEach(b=>b.addEventListener("click",()=>{
    settingsBlock.querySelectorAll(".bg-swatch").forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    bgMode=b.dataset.bg==="transparent"?"transparent":"color";
    bgColor=b.dataset.bg==="transparent"?null:b.dataset.bg;
    if(bgCustom&&bgMode==="color")bgCustom.value=bgColor;
    onSettingChanged();
  }));
  if(bgCustom)bgCustom.addEventListener("input",()=>{
    settingsBlock.querySelectorAll(".bg-swatch").forEach(x=>x.classList.remove("active"));
    bgCustom.closest(".bg-swatch").classList.add("active");
    bgMode="color";
    bgColor=bgCustom.value;
    onSettingChanged();
  });

  function onSettingChanged(){
    if(!origFile)return;
    if(isDone)setProcessMode();
    renderLivePreview();
  }

  function handleFile(f){
    if(!/^image\//.test(f.type)){
      showError("Please select a valid image file.");
      return;
    }
    hideError();
    origFile=f;
    origBytes=f.size;
    fileNameLabel.textContent=f.name;
    rotation=0;flipH=false;flipV=false;bgMode="white";bgColor="#ffffff";
    updateAngleUI();
    flipHBtn.classList.remove("active");
    flipVBtn.classList.remove("active");
    settingsBlock.querySelectorAll(".bg-swatch").forEach(x=>x.classList.remove("active"));
    const whiteSwatch=settingsBlock.querySelector('[data-bg="#ffffff"]');
    if(whiteSwatch)whiteSwatch.classList.add("active");

    const reader=new FileReader();
    reader.onload=e=>{
      origImgEl=new Image();
      origImgEl.onload=()=>{
        origImg.src=e.target.result;
        origImg.style.display="block";
        origPlaceholder.style.display="none";
        origSizeEl.textContent=fmtSize(origBytes)+" · "+origImgEl.naturalWidth+"×"+origImgEl.naturalHeight;
        dropPage.style.display="none";
        workspacePage.style.display="block";
        btnMain.disabled=false;
        successArea.style.display="none";
        matchBadge.className="match-badge";
        matchBadge.innerHTML="";
        statsRow.style.display="none";
        updateBgUI();
        renderLivePreview();
        setProcessMode();
      };
      origImgEl.onerror=()=>showError("Could not load that image. Please try a different file.");
      origImgEl.src=e.target.result;
    };
    reader.onerror=()=>showError("Could not read that file. Please try again.");
    reader.readAsDataURL(f);
  }

  function drawTransformedCanvas(){
    const w=origImgEl.naturalWidth||origImgEl.width;
    const h=origImgEl.naturalHeight||origImgEl.height;
    const rad=rotation*Math.PI/180;
    const newW=Math.round(Math.abs(w*Math.cos(rad))+Math.abs(h*Math.sin(rad)));
    const newH=Math.round(Math.abs(w*Math.sin(rad))+Math.abs(h*Math.cos(rad)));
    const canvas=document.createElement("canvas");
    canvas.width=newW;
    canvas.height=newH;
    const ctx=canvas.getContext("2d");
    if(bgMode!=="transparent"){
      ctx.fillStyle=bgColor;
      ctx.fillRect(0,0,newW,newH);
    }
    ctx.save();
    ctx.translate(newW/2,newH/2);
    ctx.rotate(rad);
    ctx.scale(flipH?-1:1,flipV?-1:1);
    ctx.drawImage(origImgEl,-w/2,-h/2,w,h);
    ctx.restore();
    return canvas;
  }

  function renderLivePreview(){
    const canvas=drawTransformedCanvas();
    outImg.src=canvas.toDataURL(bgMode==="transparent"?"image/png":"image/jpeg",0.9);
    outImg.style.display="block";
    outPlaceholder.style.display="none";
    outSizeEl.textContent=canvas.width+"×"+canvas.height;
  }

  btnMain.addEventListener("click",async()=>{
    if(!origFile||isProcessing)return;
    if(isDone){
      if(!outputBlob||!outputUrl)return;
      const a=document.createElement("a");
      a.href=outputUrl;
      const ext=bgMode==="transparent"?"png":(origFile.type==="image/png"?"png":origFile.type==="image/webp"?"webp":"jpg");
      a.download=origFile.name.replace(/\.[^.]+$/,"")+"-rotated."+ext;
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
    setProgress(25,"Reading original file...");

    try{
      await new Promise(r=>setTimeout(r,60));
      setProgress(55,"Applying rotation...");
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

      matchBadge.className="match-badge success";
      matchBadge.innerHTML='<i class="ti ti-circle-check" aria-hidden="true"></i> Image rotated successfully';

      const canvas=drawTransformedCanvas();
      document.getElementById("st-orig").textContent=fmtSize(origBytes);
      document.getElementById("st-out").textContent=fmtSize(blob.size);
      document.getElementById("st-angle").textContent=Math.round(normalizeAngle(rotation))+"°";
      document.getElementById("st-flip").textContent=(flipH?"H":"")+(flipH&&flipV?" + ":"")+(flipV?"V":"")||"None";
      outSizeEl.textContent=canvas.width+"×"+canvas.height;
      statsRow.style.display="grid";

      setProgress(100,"Done!");
      setTimeout(()=>{
        progressArea.style.display="none";
        successDesc.textContent=fmtSize(origBytes)+" -> "+fmtSize(blob.size);
        successArea.style.display="block";
        btnMain.disabled=false;
        isProcessing=false;
        setDLMode();
      },400);
    }catch(e){
      progressArea.style.display="none";
      showError("Rotation failed. Please try a different file.");
      btnMain.disabled=false;
      isProcessing=false;
    }
  });

  btnAgain.addEventListener("click",()=>{
    origFile=null;
    origBytes=0;
    outputBlob=null;
    if(outputUrl)URL.revokeObjectURL(outputUrl);
    outputUrl=null;
    isProcessing=false;
    rotation=0;flipH=false;flipV=false;bgMode="white";bgColor="#ffffff";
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
    updateAngleUI();
    flipHBtn.classList.remove("active");
    flipVBtn.classList.remove("active");
    setProcessMode();
    hideError();
  });

  function setProgress(p,t){progressBar.style.width=p+"%";progressText.textContent=t;}

  function encodeOutputBlob(){
    return new Promise((resolve,reject)=>{
      const canvas=drawTransformedCanvas();
      const format=bgMode==="transparent"?"image/png":(origFile.type==="image/png"?"image/png":origFile.type==="image/webp"?"image/webp":"image/jpeg");
      const q=format==="image/png"?undefined:0.92;
      canvas.toBlob(blob=>{
        if(blob)resolve(blob);else reject(new Error("toBlob returned null"));
      },format,q);
    });
  }

  function fmtSize(b){return b<1024?b+" B":b<1048576?(b/1024).toFixed(1)+" KB":(b/1048576).toFixed(2)+" MB";}
  function showError(m){errorMsg.textContent=m;errorMsg.style.display="block";}
  function hideError(){errorMsg.style.display="none";}

  updateAngleUI();
})();
