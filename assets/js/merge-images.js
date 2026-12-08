(function(){
  "use strict";

  const SPACING_PX = { none:0, small:16, large:40 };

  let images=[];             // {id, file, url, img, rotation, bytes}
  let nextId=1;
  let outputBlob=null,outputUrl=null,isProcessing=false,isDone=false;
  let layout="horizontal",align="center",spacing="none",bgMode="white",bgColor="#ffffff";
  let dragSrcIndex=null;

  const app=document.getElementById("merge-images-app");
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
  const mergeGrid=document.getElementById("merge-grid");
  const mergedPreview=document.getElementById("merged-preview");
  const mergedImg=document.getElementById("merged-img");
  const mergedPlaceholder=document.getElementById("merged-placeholder");
  const outSizeEl=document.getElementById("out-size");
  const matchBadge=document.getElementById("match-badge");
  const statsRow=document.getElementById("stats-row");
  const errorMsg=document.getElementById("error-msg");
  const addMoreBtn=document.getElementById("btn-add-more");
  const addMoreInput=document.getElementById("add-more-input");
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

  const alignCard=settingsBlock.querySelector("#align-card");
  const bgCustom=settingsBlock.querySelector("#bg-custom");

  function setDLMode(){
    btnMain.classList.add("dl-mode");
    btnLabel.textContent="Download Image";
    btnIconWrap.innerHTML='<i class="ti ti-download" aria-hidden="true"></i>';
    isDone=true;
  }
  function setProcessMode(){
    btnMain.classList.remove("dl-mode");
    btnLabel.textContent="Merge Images";
    btnIconWrap.innerHTML='<i class="ti ti-arrow-right" aria-hidden="true"></i>';
    isDone=false;
  }

  function updateSettingsUI(){
    alignCard.classList.toggle("disabled",layout==="grid");
  }

  if(window.UploadLayout)window.UploadLayout.bindDropZone(dropZone,fileInput,handleFiles);
  else {
    ["dragenter","dragover"].forEach(ev=>dropZone.addEventListener(ev,e=>{
      e.preventDefault();
      dropZone.classList.add("dragover");
    }));
    ["dragleave","drop"].forEach(ev=>dropZone.addEventListener(ev,()=>dropZone.classList.remove("dragover")));
    dropZone.addEventListener("drop",e=>{
      e.preventDefault();
      if(e.dataTransfer.files.length)handleFiles(e.dataTransfer.files);
    });
    fileInput.addEventListener("change",()=>{
      if(fileInput.files.length)handleFiles(fileInput.files);
      fileInput.value="";
    });
  }

  addMoreBtn.addEventListener("click",()=>addMoreInput.click());
  addMoreInput.addEventListener("change",()=>{
    if(addMoreInput.files.length)handleFiles(addMoreInput.files);
    addMoreInput.value="";
  });

  settingsBlock.querySelectorAll('.fmt-btn[data-layout]').forEach(b=>b.addEventListener("click",()=>{
    settingsBlock.querySelectorAll('.fmt-btn[data-layout]').forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    layout=b.dataset.layout;
    updateSettingsUI();
    onSettingChanged();
  }));
  settingsBlock.querySelectorAll('.fmt-btn[data-align]').forEach(b=>b.addEventListener("click",()=>{
    settingsBlock.querySelectorAll('.fmt-btn[data-align]').forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    align=b.dataset.align;
    onSettingChanged();
  }));
  settingsBlock.querySelectorAll('.fmt-btn[data-spacing]').forEach(b=>b.addEventListener("click",()=>{
    settingsBlock.querySelectorAll('.fmt-btn[data-spacing]').forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    spacing=b.dataset.spacing;
    onSettingChanged();
  }));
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
  updateSettingsUI();

  function onSettingChanged(){
    if(isDone)setProcessMode();
    renderLivePreview();
  }

  function handleFiles(fileList){
    const files=Array.from(fileList).filter(f=>/^image\//.test(f.type));
    if(!files.length){
      showError("Please select valid image files.");
      return;
    }
    hideError();
    let remaining=files.length;
    files.forEach(f=>{
      const reader=new FileReader();
      reader.onload=e=>{
        const img=new Image();
        img.onload=()=>{
          images.push({id:nextId++,file:f,url:e.target.result,img:img,rotation:0,bytes:f.size});
          remaining--;
          if(remaining===0)onAllLoaded();
        };
        img.onerror=()=>{
          remaining--;
          if(remaining===0)onAllLoaded();
        };
        img.src=e.target.result;
      };
      reader.onerror=()=>{
        remaining--;
        if(remaining===0)onAllLoaded();
      };
      reader.readAsDataURL(f);
    });
  }

  function onAllLoaded(){
    dropPage.style.display="none";
    workspacePage.style.display="block";
    if(isDone)setProcessMode();
    successArea.style.display="none";
    matchBadge.className="match-badge";
    matchBadge.innerHTML="";
    statsRow.style.display="none";
    renderGrid();
    renderLivePreview();
  }

  function renderGrid(){
    fileNameLabel.textContent=images.length
      ? images.length+(images.length===1?" image selected":" images selected")
      : "Add images to merge";
    btnMain.disabled=images.length<2;

    if(!images.length){
      mergeGrid.innerHTML='<div class="merge-empty">No images yet — add some to get started.</div>';
      return;
    }

    mergeGrid.innerHTML="";
    images.forEach((p,idx)=>{
      const card=document.createElement("div");
      card.className="merge-card";
      card.draggable=true;
      card.dataset.id=p.id;

      const thumbWrap=document.createElement("div");
      thumbWrap.className="merge-thumb-wrap";
      const img=document.createElement("img");
      img.src=p.url;
      img.alt="Image "+(idx+1);
      img.style.transform="rotate("+p.rotation+"deg)";
      thumbWrap.appendChild(img);

      const num=document.createElement("div");
      num.className="merge-num";
      num.textContent=idx+1;

      const actions=document.createElement("div");
      actions.className="merge-actions";
      const rotateBtn=document.createElement("button");
      rotateBtn.type="button";
      rotateBtn.className="merge-action-btn rotate";
      rotateBtn.setAttribute("aria-label","Rotate image");
      rotateBtn.innerHTML='<i class="ti ti-rotate-clockwise" aria-hidden="true"></i>';
      rotateBtn.addEventListener("click",()=>{
        p.rotation=(p.rotation+90)%360;
        if(isDone)setProcessMode();
        renderGrid();
        renderLivePreview();
      });
      const removeBtn=document.createElement("button");
      removeBtn.type="button";
      removeBtn.className="merge-action-btn remove";
      removeBtn.setAttribute("aria-label","Remove image");
      removeBtn.innerHTML='<i class="ti ti-x" aria-hidden="true"></i>';
      removeBtn.addEventListener("click",()=>{
        images=images.filter(x=>x.id!==p.id);
        if(isDone)setProcessMode();
        renderGrid();
        renderLivePreview();
      });
      actions.appendChild(rotateBtn);
      actions.appendChild(removeBtn);

      const info=document.createElement("div");
      info.className="merge-info";
      info.textContent=fmtSize(p.bytes);

      card.appendChild(thumbWrap);
      card.appendChild(num);
      card.appendChild(actions);
      card.appendChild(info);

      card.addEventListener("dragstart",()=>{
        dragSrcIndex=idx;
        card.classList.add("dragging");
      });
      card.addEventListener("dragend",()=>{
        card.classList.remove("dragging");
        mergeGrid.querySelectorAll(".merge-card").forEach(c=>c.classList.remove("drag-over"));
      });
      card.addEventListener("dragover",e=>{
        e.preventDefault();
        card.classList.add("drag-over");
      });
      card.addEventListener("dragleave",()=>card.classList.remove("drag-over"));
      card.addEventListener("drop",e=>{
        e.preventDefault();
        card.classList.remove("drag-over");
        const destIndex=idx;
        if(dragSrcIndex===null||dragSrcIndex===destIndex)return;
        const moved=images.splice(dragSrcIndex,1)[0];
        images.splice(destIndex,0,moved);
        dragSrcIndex=null;
        if(isDone)setProcessMode();
        renderGrid();
        renderLivePreview();
      });

      mergeGrid.appendChild(card);
    });
  }

  function itemDims(p){
    const rotated=p.rotation===90||p.rotation===270;
    const iw=p.img.naturalWidth||p.img.width;
    const ih=p.img.naturalHeight||p.img.height;
    return { w: rotated?ih:iw, h: rotated?iw:ih };
  }

  function fillBg(ctx,w,h){
    if(bgMode!=="transparent"){
      ctx.fillStyle=bgColor;
      ctx.fillRect(0,0,w,h);
    }
  }

  function drawRotated(ctx,p,x,y,w,h){
    const iw=p.img.naturalWidth||p.img.width;
    const ih=p.img.naturalHeight||p.img.height;
    ctx.save();
    ctx.translate(x+w/2,y+h/2);
    ctx.rotate(p.rotation*Math.PI/180);
    ctx.drawImage(p.img,-iw/2,-ih/2,iw,ih);
    ctx.restore();
  }

  function drawMergedCanvas(){
    const n=images.length;
    if(n<2)return null;
    const gap=SPACING_PX[spacing];
    const items=images.map(p=>{ const d=itemDims(p); return {p,w:d.w,h:d.h}; });
    const canvas=document.createElement("canvas");
    let ctx;

    if(layout==="horizontal"){
      const maxH=Math.max.apply(null,items.map(it=>it.h));
      const totalW=items.reduce((s,it)=>s+it.w,0)+gap*(n-1);
      canvas.width=Math.max(1,Math.round(totalW));
      canvas.height=Math.max(1,Math.round(maxH));
      ctx=canvas.getContext("2d");
      fillBg(ctx,canvas.width,canvas.height);
      let x=0;
      items.forEach(it=>{
        let y;
        if(align==="start")y=0;
        else if(align==="end")y=maxH-it.h;
        else y=(maxH-it.h)/2;
        drawRotated(ctx,it.p,x,y,it.w,it.h);
        x+=it.w+gap;
      });
    }else if(layout==="vertical"){
      const maxW=Math.max.apply(null,items.map(it=>it.w));
      const totalH=items.reduce((s,it)=>s+it.h,0)+gap*(n-1);
      canvas.width=Math.max(1,Math.round(maxW));
      canvas.height=Math.max(1,Math.round(totalH));
      ctx=canvas.getContext("2d");
      fillBg(ctx,canvas.width,canvas.height);
      let y=0;
      items.forEach(it=>{
        let x;
        if(align==="start")x=0;
        else if(align==="end")x=maxW-it.w;
        else x=(maxW-it.w)/2;
        drawRotated(ctx,it.p,x,y,it.w,it.h);
        y+=it.h+gap;
      });
    }else{
      const cols=Math.max(1,Math.ceil(Math.sqrt(n)));
      const rows=Math.ceil(n/cols);
      const cellW=Math.max.apply(null,items.map(it=>it.w));
      const cellH=Math.max.apply(null,items.map(it=>it.h));
      canvas.width=Math.max(1,Math.round(cellW*cols+gap*(cols-1)));
      canvas.height=Math.max(1,Math.round(cellH*rows+gap*(rows-1)));
      ctx=canvas.getContext("2d");
      fillBg(ctx,canvas.width,canvas.height);
      items.forEach((it,idx)=>{
        const col=idx%cols;
        const row=Math.floor(idx/cols);
        const cellX=col*(cellW+gap);
        const cellY=row*(cellH+gap);
        const x=cellX+(cellW-it.w)/2;
        const y=cellY+(cellH-it.h)/2;
        drawRotated(ctx,it.p,x,y,it.w,it.h);
      });
    }
    return canvas;
  }

  function renderLivePreview(){
    const canvas=drawMergedCanvas();
    if(!canvas){
      mergedImg.style.display="none";
      mergedPlaceholder.style.display="flex";
      outSizeEl.textContent="-";
      return;
    }
    mergedImg.src=canvas.toDataURL(bgMode==="transparent"?"image/png":"image/jpeg",0.9);
    mergedImg.style.display="block";
    mergedPlaceholder.style.display="none";
    outSizeEl.textContent=canvas.width+"×"+canvas.height;
  }

  btnMain.addEventListener("click",async()=>{
    if(images.length<2||isProcessing)return;
    if(isDone){
      if(!outputBlob||!outputUrl)return;
      const a=document.createElement("a");
      a.href=outputUrl;
      const ext=bgMode==="transparent"?"png":"jpg";
      a.download="merged-images."+ext;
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
    setProgress(20,"Reading images...");

    try{
      await new Promise(r=>setTimeout(r,60));
      setProgress(55,"Laying out images...");
      const blob=await encodeOutputBlob();
      if(!blob)throw new Error("encode failed");
      await new Promise(r=>setTimeout(r,60));
      setProgress(90,"Almost done...");

      if(outputUrl)URL.revokeObjectURL(outputUrl);
      outputBlob=blob;
      outputUrl=URL.createObjectURL(blob);
      mergedImg.src=outputUrl;
      mergedImg.style.display="block";
      mergedPlaceholder.style.display="none";

      const origTotal=images.reduce((s,p)=>s+p.bytes,0);
      matchBadge.className="match-badge success";
      matchBadge.innerHTML='<i class="ti ti-circle-check" aria-hidden="true"></i> Merged '+images.length+" images into one file";

      const canvas=drawMergedCanvas();
      document.getElementById("st-count").textContent=images.length;
      document.getElementById("st-orig").textContent=fmtSize(origTotal);
      document.getElementById("st-out").textContent=fmtSize(blob.size);
      document.getElementById("st-dims").textContent=canvas.width+"×"+canvas.height;
      outSizeEl.textContent=canvas.width+"×"+canvas.height;
      statsRow.style.display="grid";

      setProgress(100,"Done!");
      setTimeout(()=>{
        progressArea.style.display="none";
        successDesc.textContent=images.length+" images -> 1 file ("+fmtSize(blob.size)+")";
        successArea.style.display="block";
        btnMain.disabled=false;
        isProcessing=false;
        setDLMode();
      },350);
    }catch(e){
      progressArea.style.display="none";
      showError("Merging failed. Please try different images.");
      btnMain.disabled=false;
      isProcessing=false;
    }
  });

  btnAgain.addEventListener("click",()=>{
    images=[];
    outputBlob=null;
    if(outputUrl)URL.revokeObjectURL(outputUrl);
    outputUrl=null;
    isProcessing=false;
    successArea.style.display="none";
    progressArea.style.display="none";
    matchBadge.className="match-badge";
    matchBadge.innerHTML="";
    statsRow.style.display="none";
    mergedImg.style.display="none";
    mergedPlaceholder.style.display="flex";
    outSizeEl.textContent="-";
    btnMain.disabled=true;
    dropPage.style.display="flex";
    workspacePage.style.display="none";
    fileNameLabel.textContent="Add images to merge";
    setProcessMode();
    hideError();
  });

  function setProgress(p,t){progressBar.style.width=p+"%";progressText.textContent=t;}

  function encodeOutputBlob(){
    return new Promise((resolve,reject)=>{
      const canvas=drawMergedCanvas();
      if(!canvas){reject(new Error("nothing to merge"));return;}
      const format=bgMode==="transparent"?"image/png":"image/jpeg";
      const q=format==="image/png"?undefined:0.92;
      canvas.toBlob(blob=>{
        if(blob)resolve(blob);else reject(new Error("toBlob returned null"));
      },format,q);
    });
  }

  function fmtSize(b){return b<1024?b+" B":b<1048576?(b/1024).toFixed(1)+" KB":(b/1048576).toFixed(2)+" MB";}
  function showError(m){errorMsg.textContent=m;errorMsg.style.display="block";}
  function hideError(){errorMsg.style.display="none";}

  renderGrid();
  renderLivePreview();
})();
