(function(){
  "use strict";

  const DPI=300;
  const MIN_BOX=12;
  const ACCEPTED_TYPES=["image/jpeg","image/png","image/webp"];
  const state={
    img:null,naturalW:0,naturalH:0,
    zoom:1,minZoom:.02,maxZoom:8,panX:0,panY:0,
    ratio:null,outW:200,outH:220,unit:"px",
    crop:{x:0,y:0,w:0,h:0},
    hasImage:false,hasCropBox:false,
    interaction:null,resultBlob:null,
    isProcessing:false,isDone:false,
    format:"image/jpeg",quality:90
  };

  const app=document.getElementById("crop-image-app");
  if(!app)return;

  const dropPage=document.getElementById("drop-page");
  const dropZone=document.getElementById("drop-zone");
  const fileInput=document.getElementById("file-input");
  const workspacePage=document.getElementById("workspace-page");
  const fileNameLabel=document.getElementById("file-name-label");
  const viewport=document.getElementById("viewport");
  const editorEmpty=document.getElementById("editor-empty");
  const stageEl=document.getElementById("stage");
  const imgEl=document.getElementById("source-image");
  const cropBoxEl=document.getElementById("crop-box");
  const cropDimLabel=document.getElementById("crop-dim-label");
  const resultView=document.getElementById("result-view");
  const resultInlineImg=document.getElementById("result-inline-img");
  const resultChip=document.getElementById("result-chip");
  const zoomInBtn=document.getElementById("zoom-in");
  const zoomOutBtn=document.getElementById("zoom-out");
  const fitBtn=document.getElementById("fit-btn");
  const zoomReadout=document.getElementById("zoom-readout");
  const errorMsg=document.getElementById("error-msg");
  const btnCrop=document.getElementById("btn-crop");
  const btnLabel=document.getElementById("btn-label");
  const btnIcon=document.getElementById("btn-icon");
  const progressArea=document.getElementById("progress-area");
  const progressBar=document.getElementById("progress-bar");
  const progressText=document.getElementById("progress-text");
  const successArea=document.getElementById("success-area");
  const successDesc=document.getElementById("success-desc");
  const btnAgain=document.getElementById("btn-again");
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
  window.addEventListener("resize",()=>{placeSettings();if(state.hasImage){centerStage();applyStageTransform();}});

  const widthInput=settingsBlock.querySelector("#width-input");
  const heightInput=settingsBlock.querySelector("#height-input");
  const unitSelect=settingsBlock.querySelector("#unit-select");
  const ratioBadge=settingsBlock.querySelector("#ratio-badge");
  const fmtBtns=settingsBlock.querySelectorAll(".fmt-btn");
  const qualitySlider=settingsBlock.querySelector("#quality-slider");
  const qualityValue=settingsBlock.querySelector("#quality-value");

  function toPx(value,unit){
    if(unit==="in")return value*DPI;
    if(unit==="cm")return value/2.54*DPI;
    if(unit==="mm")return value/25.4*DPI;
    return value;
  }
  function fromPx(px,unit){
    if(unit==="in")return px/DPI;
    if(unit==="cm")return px/DPI*2.54;
    if(unit==="mm")return px/DPI*25.4;
    return px;
  }
  function roundForUnit(v,unit){return unit==="px"?Math.round(v):Math.round(v*100)/100;}
  function clamp(v,a,b){return Math.min(b,Math.max(a,v));}
  function fmtSize(b){return b<1024?b+" B":b<1048576?(b/1024).toFixed(1)+" KB":(b/1048576).toFixed(2)+" MB";}
  function gcd(a,b){return b?gcd(b,a%b):a;}
  function formatRatio(w,h){const g=gcd(Math.round(w),Math.round(h))||1;return Math.round(w)/g+":"+Math.round(h)/g;}
  function showError(m){errorMsg.textContent=m;errorMsg.style.display="block";}
  function hideError(){errorMsg.style.display="none";}

  function setDownloadMode(){
    btnCrop.classList.add("download-mode");
    btnLabel.textContent="Download Image";
    btnIcon.innerHTML='<i class="ti ti-download" aria-hidden="true"></i>';
    state.isDone=true;
  }
  function setCropMode(){
    btnCrop.classList.remove("download-mode");
    btnLabel.textContent="Crop Image";
    btnIcon.innerHTML='<i class="ti ti-arrow-right" aria-hidden="true"></i>';
    state.isDone=false;
    resultView.style.display="none";
    if(state.hasImage)stageEl.hidden=false;
  }
  function updateApplyState(){
    btnCrop.disabled=!(state.hasImage&&state.hasCropBox&&state.ratio);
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

  function handleFile(f){
    if(!ACCEPTED_TYPES.includes(f.type)){showError("Please select a valid JPG, PNG, or WebP image.");return;}
    hideError();
    fileNameLabel.textContent=f.name;
    const reader=new FileReader();
    reader.onload=e=>{
      const image=new Image();
      image.onload=()=>{
        state.img=image;
        state.naturalW=image.naturalWidth;
        state.naturalH=image.naturalHeight;
        state.hasImage=true;
        imgEl.src=image.src;
        imgEl.style.width=state.naturalW+"px";
        imgEl.style.height=state.naturalH+"px";
        stageEl.style.width=state.naturalW+"px";
        stageEl.style.height=state.naturalH+"px";
        editorEmpty.style.display="none";
        stageEl.hidden=false;
        resultView.style.display="none";
        dropPage.style.display="none";
        workspacePage.style.display="block";
        zoomInBtn.disabled=false;
        zoomOutBtn.disabled=false;
        fitBtn.disabled=false;
        successArea.style.display="none";
        progressArea.style.display="none";
        setCropMode();
        fitToScreen();
        readDimensions();
        if(state.ratio)initCropBox();
        updateApplyState();
      };
      image.onerror=()=>showError("Could not load that image. Please try a different file.");
      image.src=e.target.result;
    };
    reader.readAsDataURL(f);
  }

  function readDimensions(){
    const wRaw=parseFloat(widthInput.value);
    const hRaw=parseFloat(heightInput.value);
    const wValid=Number.isFinite(wRaw)&&wRaw>0;
    const hValid=Number.isFinite(hRaw)&&hRaw>0;
    if(!wValid||!hValid){
      state.ratio=null;
      ratioBadge.textContent="-";
      updateApplyState();
      return;
    }
    const wPx=clamp(Math.round(toPx(wRaw,state.unit)),1,10000);
    const hPx=clamp(Math.round(toPx(hRaw,state.unit)),1,10000);
    const ratioChanged=state.ratio!==wPx/hPx;
    state.outW=wPx;
    state.outH=hPx;
    state.ratio=wPx/hPx;
    ratioBadge.textContent=formatRatio(wPx,hPx);
    if(state.hasImage&&ratioChanged){
      if(state.hasCropBox)adjustCropBoxToRatio();
      else initCropBox();
    }
    if(state.isDone)setCropMode();
    updateApplyState();
  }
  widthInput.addEventListener("input",()=>{hideError();readDimensions();});
  heightInput.addEventListener("input",()=>{hideError();readDimensions();});
  unitSelect.addEventListener("change",()=>{
    const newUnit=unitSelect.value;
    const wPx=state.outW||toPx(parseFloat(widthInput.value)||0,state.unit);
    const hPx=state.outH||toPx(parseFloat(heightInput.value)||0,state.unit);
    state.unit=newUnit;
    widthInput.value=roundForUnit(fromPx(wPx,newUnit),newUnit);
    heightInput.value=roundForUnit(fromPx(hPx,newUnit),newUnit);
    const isPx=newUnit==="px";
    widthInput.step=isPx?"1":".01";
    heightInput.step=isPx?"1":".01";
    widthInput.min=isPx?"1":".01";
    heightInput.min=isPx?"1":".01";
    hideError();
    readDimensions();
  });

  fmtBtns.forEach(b=>b.addEventListener("click",()=>{
    fmtBtns.forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    state.format=b.dataset.fmt;
    const isPng=state.format==="image/png";
    qualitySlider.disabled=isPng;
    qualityValue.style.opacity=isPng?".4":"1";
    if(state.isDone)setCropMode();
  }));
  qualitySlider.addEventListener("input",()=>{
    qualityValue.textContent=qualitySlider.value;
    state.quality=parseInt(qualitySlider.value,10);
    if(state.isDone)setCropMode();
  });

  function initCropBox(){
    if(!state.hasImage||!state.ratio)return;
    const imgW=state.naturalW,imgH=state.naturalH;
    let w,h;
    if(imgW/imgH>state.ratio){h=imgH;w=h*state.ratio;}
    else{w=imgW;h=w/state.ratio;}
    state.crop={x:(imgW-w)/2,y:(imgH-h)/2,w,h};
    state.hasCropBox=true;
    cropBoxEl.hidden=false;
    renderCropBox();
    updateApplyState();
  }
  function adjustCropBoxToRatio(){
    const imgW=state.naturalW,imgH=state.naturalH;
    const c=state.crop;
    const cx=c.x+c.w/2,cy=c.y+c.h/2;
    const area=c.w*c.h;
    let newH=Math.sqrt(area/state.ratio);
    let newW=newH*state.ratio;
    if(newW>imgW){newW=imgW;newH=newW/state.ratio;}
    if(newH>imgH){newH=imgH;newW=newH*state.ratio;}
    const x=clamp(cx-newW/2,0,imgW-newW);
    const y=clamp(cy-newH/2,0,imgH-newH);
    state.crop={x,y,w:newW,h:newH};
    renderCropBox();
  }
  function applyStageTransform(){
    stageEl.style.transform="translate("+state.panX+"px, "+state.panY+"px) scale("+state.zoom+")";
    zoomReadout.textContent=Math.round(state.zoom*100)+"%";
    if(state.hasCropBox)renderCropBox();
  }
  function centerStage(){
    if(!state.hasImage)return;
    const rect=viewport.getBoundingClientRect();
    state.panX=(rect.width-state.naturalW*state.zoom)/2;
    state.panY=(rect.height-state.naturalH*state.zoom)/2;
  }
  function fitToScreen(){
    if(!state.hasImage)return;
    const rect=viewport.getBoundingClientRect();
    const pad=.92;
    const zx=rect.width/state.naturalW*pad;
    const zy=rect.height/state.naturalH*pad;
    state.zoom=clamp(Math.min(zx,zy),state.minZoom,state.maxZoom);
    centerStage();
    applyStageTransform();
  }
  function zoomBy(factor){
    if(!state.hasImage)return;
    state.zoom=clamp(state.zoom*factor,state.minZoom,state.maxZoom);
    centerStage();
    applyStageTransform();
  }
  viewport.addEventListener("wheel",e=>{
    if(!state.hasImage)return;
    e.preventDefault();
    zoomBy(Math.pow(1.0015,-e.deltaY));
  },{passive:false});
  zoomInBtn.addEventListener("click",()=>zoomBy(1.25));
  zoomOutBtn.addEventListener("click",()=>zoomBy(.8));
  fitBtn.addEventListener("click",fitToScreen);

  function clientToStage(clientX,clientY){
    const rect=viewport.getBoundingClientRect();
    return{x:(clientX-rect.left-state.panX)/state.zoom,y:(clientY-rect.top-state.panY)/state.zoom};
  }
  window.addEventListener("pointermove",e=>{
    const it=state.interaction;
    if(!it)return;
    if(it.type==="move")handleCropMove(e);
    else if(it.type==="resize")handleCropResize(e);
  });
  window.addEventListener("pointerup",()=>{state.interaction=null;});

  function renderCropBox(){
    const c=state.crop;
    cropBoxEl.style.left=state.panX+c.x*state.zoom+"px";
    cropBoxEl.style.top=state.panY+c.y*state.zoom+"px";
    cropBoxEl.style.width=c.w*state.zoom+"px";
    cropBoxEl.style.height=c.h*state.zoom+"px";
    cropDimLabel.textContent=Math.round(c.w)+" x "+Math.round(c.h)+" px";
    if(state.isDone)setCropMode();
  }

  cropBoxEl.addEventListener("pointerdown",e=>{
    if(e.target.classList.contains("handle"))return;
    e.stopPropagation();
    cropBoxEl.setPointerCapture(e.pointerId);
    const p=clientToStage(e.clientX,e.clientY);
    state.interaction={type:"move",grabDX:p.x-state.crop.x,grabDY:p.y-state.crop.y};
  });
  function handleCropMove(e){
    const it=state.interaction;
    const p=clientToStage(e.clientX,e.clientY);
    const c=state.crop;
    state.crop.x=clamp(p.x-it.grabDX,0,state.naturalW-c.w);
    state.crop.y=clamp(p.y-it.grabDY,0,state.naturalH-c.h);
    renderCropBox();
  }

  cropBoxEl.querySelectorAll(".handle").forEach(handle=>{
    handle.addEventListener("pointerdown",e=>{
      e.stopPropagation();
      cropBoxEl.setPointerCapture(e.pointerId);
      const dir=handle.dataset.dir;
      const c=state.crop;
      let anchorX,anchorY;
      if(dir.includes("w"))anchorX=c.x+c.w;
      else if(dir.includes("e"))anchorX=c.x;
      else anchorX=c.x+c.w/2;
      if(dir.includes("n"))anchorY=c.y+c.h;
      else if(dir.includes("s"))anchorY=c.y;
      else anchorY=c.y+c.h/2;
      state.interaction={type:"resize",dir,anchorX,anchorY};
    });
  });
  function handleCropResize(e){
    const it=state.interaction;
    const dir=it.dir;
    const p=clientToStage(e.clientX,e.clientY);
    const imgW=state.naturalW,imgH=state.naturalH;
    const ratio=state.ratio||state.crop.w/state.crop.h;
    const minH=Math.max(MIN_BOX,MIN_BOX/ratio);
    const minW=minH*ratio;
    let newW,newH,x,y;
    const isCorner=dir.length===2;
    const isVerticalEdge=dir==="n"||dir==="s";
    const isHorizontalEdge=dir==="e"||dir==="w";
    if(isCorner){
      const signX=dir.includes("w")?-1:1;
      const signY=dir.includes("n")?-1:1;
      let candW=Math.abs(p.x-it.anchorX);
      let candH=candW/ratio;
      const candH2=Math.abs(p.y-it.anchorY);
      const candW2=candH2*ratio;
      if(candW2>candW){candW=candW2;candH=candH2;}
      const availW=signX>0?imgW-it.anchorX:it.anchorX;
      const availH=signY>0?imgH-it.anchorY:it.anchorY;
      const maxW=Math.min(availW,availH*ratio);
      newW=clamp(candW,minW,maxW);
      newH=newW/ratio;
      x=signX>0?it.anchorX:it.anchorX-newW;
      y=signY>0?it.anchorY:it.anchorY-newH;
    }else if(isVerticalEdge){
      const signY=dir==="s"?1:-1;
      const candH=Math.abs(p.y-it.anchorY);
      const availH=signY>0?imgH-it.anchorY:it.anchorY;
      const availWSym=2*Math.min(it.anchorX,imgW-it.anchorX);
      const maxH=Math.min(availH,availWSym/ratio);
      newH=clamp(candH,minH,maxH);
      newW=newH*ratio;
      x=it.anchorX-newW/2;
      y=signY>0?it.anchorY:it.anchorY-newH;
    }else if(isHorizontalEdge){
      const signX=dir==="e"?1:-1;
      const candW=Math.abs(p.x-it.anchorX);
      const availW=signX>0?imgW-it.anchorX:it.anchorX;
      const availHSym=2*Math.min(it.anchorY,imgH-it.anchorY);
      const maxW=Math.min(availW,availHSym*ratio);
      newW=clamp(candW,minW,maxW);
      newH=newW/ratio;
      y=it.anchorY-newH/2;
      x=signX>0?it.anchorX:it.anchorX-newW;
    }
    x=clamp(x,0,imgW-newW);
    y=clamp(y,0,imgH-newH);
    state.crop={x,y,w:newW,h:newH};
    renderCropBox();
  }

  function stepDownResize(srcCanvas,outW,outH){
    let cur=srcCanvas,curW=srcCanvas.width,curH=srcCanvas.height;
    while(curW/2>outW&&curH/2>outH){
      const nw=Math.floor(curW/2),nh=Math.floor(curH/2);
      const tmp=document.createElement("canvas");
      tmp.width=nw;tmp.height=nh;
      const tctx=tmp.getContext("2d");
      tctx.imageSmoothingEnabled=true;
      tctx.imageSmoothingQuality="high";
      tctx.drawImage(cur,0,0,nw,nh);
      cur=tmp;curW=nw;curH=nh;
    }
    const final=document.createElement("canvas");
    final.width=outW;final.height=outH;
    const fctx=final.getContext("2d");
    fctx.imageSmoothingEnabled=true;
    fctx.imageSmoothingQuality="high";
    fctx.drawImage(cur,0,0,outW,outH);
    return final;
  }
  function getBlob(canvas,mime,quality){return new Promise(resolve=>canvas.toBlob(blob=>resolve(blob),mime,quality));}
  function setProgress(p,t){progressBar.style.width=p+"%";progressText.textContent=t;}

  async function runCrop(){
    hideError();
    if(!state.hasImage){showError("Please upload an image first.");return;}
    if(!state.ratio||!state.outW||!state.outH){showError("Please enter a valid width and height.");return;}
    if(!state.hasCropBox){showError("The crop area is invalid. Try adjusting it.");return;}
    const c=state.crop;
    if(c.w<1||c.h<1||c.x<0||c.y<0||c.x+c.w>state.naturalW+.5||c.y+c.h>state.naturalH+.5){
      showError("The crop area is invalid. Try adjusting it.");
      return;
    }
    state.isProcessing=true;
    btnCrop.disabled=true;
    progressArea.style.display="block";
    successArea.style.display="none";
    setProgress(10,"Extracting crop area...");
    try{
      const srcCanvas=document.createElement("canvas");
      srcCanvas.width=Math.round(c.w);
      srcCanvas.height=Math.round(c.h);
      const sctx=srcCanvas.getContext("2d");
      sctx.drawImage(state.img,c.x,c.y,c.w,c.h,0,0,srcCanvas.width,srcCanvas.height);
      setProgress(45,"Resizing to output size...");
      await new Promise(r=>setTimeout(r,60));
      const outW=state.outW,outH=state.outH;
      let finalCanvas;
      if(window.pica){
        const destCanvas=document.createElement("canvas");
        destCanvas.width=outW;
        destCanvas.height=outH;
        try{
          finalCanvas=await window.pica().resize(srcCanvas,destCanvas,{quality:3,alpha:state.format!=="image/jpeg"});
        }catch(e){
          finalCanvas=stepDownResize(srcCanvas,outW,outH);
        }
      }else{
        finalCanvas=stepDownResize(srcCanvas,outW,outH);
      }
      setProgress(85,"Encoding image...");
      const mime=state.format;
      const quality=mime==="image/png"?undefined:clamp(state.quality,1,100)/100;
      const blob=await getBlob(finalCanvas,mime,quality);
      if(!blob){
        progressArea.style.display="none";
        showError("Export failed while encoding the image. Please try a different format.");
        btnCrop.disabled=false;
        state.isProcessing=false;
        return;
      }
      state.resultBlob=blob;
      const url=URL.createObjectURL(blob);
      resultInlineImg.src=url;
      resultChip.textContent=outW+" x "+outH+" px · "+fmtSize(blob.size);
      stageEl.hidden=true;
      resultView.style.display="flex";
      setProgress(100,"Done!");
      setTimeout(()=>{
        progressArea.style.display="none";
        successDesc.textContent=outW+" x "+outH+" px - "+fmtSize(blob.size);
        successArea.style.display="block";
        btnCrop.disabled=false;
        state.isProcessing=false;
        setDownloadMode();
      },350);
    }catch(e){
      progressArea.style.display="none";
      showError("Something went wrong while processing the image. Please try again.");
      btnCrop.disabled=false;
      state.isProcessing=false;
    }
  }

  btnCrop.addEventListener("click",()=>{
    if(state.isProcessing)return;
    if(state.isDone){
      if(!state.resultBlob)return;
      const ext=state.format==="image/jpeg"?"jpg":state.format==="image/png"?"png":"webp";
      const a=document.createElement("a");
      a.href=URL.createObjectURL(state.resultBlob);
      a.download="cropped_"+state.outW+"x"+state.outH+"."+ext;
      a.click();
      return;
    }
    runCrop();
  });

  btnAgain.addEventListener("click",()=>{
    state.img=null;
    state.hasImage=false;
    state.hasCropBox=false;
    state.resultBlob=null;
    state.isProcessing=false;
    state.isDone=false;
    successArea.style.display="none";
    progressArea.style.display="none";
    resultView.style.display="none";
    stageEl.hidden=true;
    cropBoxEl.hidden=true;
    editorEmpty.style.display="flex";
    zoomInBtn.disabled=true;
    zoomOutBtn.disabled=true;
    fitBtn.disabled=true;
    zoomReadout.textContent="-";
    btnCrop.disabled=true;
    dropPage.style.display="flex";
    workspacePage.style.display="none";
    fileNameLabel.textContent="Image settings";
    setCropMode();
    hideError();
  });

  qualityValue.textContent=qualitySlider.value;
  readDimensions();
})();
