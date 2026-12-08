(function(){
  "use strict";

  const PAGE_SIZES_PX = { a4:[794,1123], letter:[816,1056] };
  const MARGIN_PX = { none:0, small:38, large:76 };

  let pages=[];              // {id, file, url, img, rotation, bytes}
  let nextId=1;
  let outputBlob=null,outputUrl=null,isProcessing=false,isDone=false;
  let pageSize="a4",orientation="auto",margin="small";
  let dragSrcIndex=null;

  const app=document.getElementById("image-to-pdf-app");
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
  const pagesGrid=document.getElementById("pages-grid");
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

  const orientationCard=settingsBlock.querySelector("#orientation-card");

  function setDLMode(){
    btnMain.classList.add("dl-mode");
    btnLabel.textContent="Download PDF";
    btnIconWrap.innerHTML='<i class="ti ti-download" aria-hidden="true"></i>';
    isDone=true;
  }
  function setProcessMode(){
    btnMain.classList.remove("dl-mode");
    btnLabel.textContent="Convert to PDF";
    btnIconWrap.innerHTML='<i class="ti ti-arrow-right" aria-hidden="true"></i>';
    isDone=false;
  }

  function updateSettingsUI(){
    const isFit=pageSize==="fit";
    orientationCard.classList.toggle("disabled",isFit);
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

  settingsBlock.querySelectorAll('.fmt-btn[data-size]').forEach(b=>b.addEventListener("click",()=>{
    settingsBlock.querySelectorAll('.fmt-btn[data-size]').forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    pageSize=b.dataset.size;
    updateSettingsUI();
    if(isDone)setProcessMode();
  }));
  settingsBlock.querySelectorAll('.fmt-btn[data-orient]').forEach(b=>b.addEventListener("click",()=>{
    settingsBlock.querySelectorAll('.fmt-btn[data-orient]').forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    orientation=b.dataset.orient;
    if(isDone)setProcessMode();
  }));
  settingsBlock.querySelectorAll('.fmt-btn[data-margin]').forEach(b=>b.addEventListener("click",()=>{
    settingsBlock.querySelectorAll('.fmt-btn[data-margin]').forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    margin=b.dataset.margin;
    if(isDone)setProcessMode();
  }));
  updateSettingsUI();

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
          pages.push({id:nextId++,file:f,url:e.target.result,img:img,rotation:0,bytes:f.size});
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
    renderPages();
  }

  function renderPages(){
    fileNameLabel.textContent=pages.length
      ? pages.length+(pages.length===1?" image selected":" images selected")
      : "Add images to build your PDF";
    btnMain.disabled=pages.length===0;

    if(!pages.length){
      pagesGrid.innerHTML='<div class="pages-empty">No images yet — add some to get started.</div>';
      return;
    }

    pagesGrid.innerHTML="";
    pages.forEach((p,idx)=>{
      const card=document.createElement("div");
      card.className="page-card";
      card.draggable=true;
      card.dataset.id=p.id;

      const thumbWrap=document.createElement("div");
      thumbWrap.className="page-thumb-wrap";
      const img=document.createElement("img");
      img.src=p.url;
      img.alt="Page "+(idx+1);
      img.style.transform="rotate("+p.rotation+"deg)";
      thumbWrap.appendChild(img);

      const num=document.createElement("div");
      num.className="page-num";
      num.textContent=idx+1;

      const actions=document.createElement("div");
      actions.className="page-actions";
      const rotateBtn=document.createElement("button");
      rotateBtn.type="button";
      rotateBtn.className="page-action-btn rotate";
      rotateBtn.setAttribute("aria-label","Rotate image");
      rotateBtn.innerHTML='<i class="ti ti-rotate-clockwise" aria-hidden="true"></i>';
      rotateBtn.addEventListener("click",()=>{
        p.rotation=(p.rotation+90)%360;
        if(isDone)setProcessMode();
        renderPages();
      });
      const removeBtn=document.createElement("button");
      removeBtn.type="button";
      removeBtn.className="page-action-btn remove";
      removeBtn.setAttribute("aria-label","Remove image");
      removeBtn.innerHTML='<i class="ti ti-x" aria-hidden="true"></i>';
      removeBtn.addEventListener("click",()=>{
        pages=pages.filter(x=>x.id!==p.id);
        if(isDone)setProcessMode();
        renderPages();
      });
      actions.appendChild(rotateBtn);
      actions.appendChild(removeBtn);

      const info=document.createElement("div");
      info.className="page-info";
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
        pagesGrid.querySelectorAll(".page-card").forEach(c=>c.classList.remove("drag-over"));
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
        const moved=pages.splice(dragSrcIndex,1)[0];
        pages.splice(destIndex,0,moved);
        dragSrcIndex=null;
        if(isDone)setProcessMode();
        renderPages();
      });

      pagesGrid.appendChild(card);
    });
  }

  btnMain.addEventListener("click",async()=>{
    if(!pages.length||isProcessing)return;
    if(isDone){
      if(!outputBlob||!outputUrl)return;
      const a=document.createElement("a");
      a.href=outputUrl;
      a.download=(pages.length===1?pages[0].file.name.replace(/\.[^.]+$/,""):"images")+".pdf";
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
    setProgress(10,"Reading images...");

    try{
      await new Promise(r=>setTimeout(r,50));
      setProgress(35,"Laying out pages...");
      const blob=await buildPdf();
      await new Promise(r=>setTimeout(r,50));
      setProgress(85,"Almost done...");

      if(outputUrl)URL.revokeObjectURL(outputUrl);
      outputBlob=blob;
      outputUrl=URL.createObjectURL(blob);

      const origTotal=pages.reduce((s,p)=>s+p.bytes,0);
      matchBadge.className="match-badge success";
      matchBadge.innerHTML='<i class="ti ti-circle-check" aria-hidden="true"></i> Combined '+pages.length+(pages.length===1?" image":" images")+" into one PDF";

      document.getElementById("st-pages").textContent=pages.length;
      document.getElementById("st-orig").textContent=fmtSize(origTotal);
      document.getElementById("st-out").textContent=fmtSize(blob.size);
      document.getElementById("st-size").textContent=pageSize==="fit"?"Fit":pageSize.toUpperCase();
      statsRow.style.display="grid";

      setProgress(100,"Done!");
      setTimeout(()=>{
        progressArea.style.display="none";
        successDesc.textContent=pages.length+(pages.length===1?" image":" images")+" -> 1 PDF ("+fmtSize(blob.size)+")";
        successArea.style.display="block";
        btnMain.disabled=false;
        isProcessing=false;
        setDLMode();
      },350);
    }catch(e){
      progressArea.style.display="none";
      showError("Conversion failed. Please try different images.");
      btnMain.disabled=false;
      isProcessing=false;
    }
  });

  btnAgain.addEventListener("click",()=>{
    pages=[];
    outputBlob=null;
    if(outputUrl)URL.revokeObjectURL(outputUrl);
    outputUrl=null;
    isProcessing=false;
    successArea.style.display="none";
    progressArea.style.display="none";
    matchBadge.className="match-badge";
    matchBadge.innerHTML="";
    statsRow.style.display="none";
    btnMain.disabled=true;
    dropPage.style.display="flex";
    workspacePage.style.display="none";
    fileNameLabel.textContent="Add images to build your PDF";
    setProcessMode();
    hideError();
  });

  function setProgress(p,t){progressBar.style.width=p+"%";progressText.textContent=t;}

  function getRotatedCanvas(img,rotation){
    const w=img.naturalWidth||img.width,h=img.naturalHeight||img.height;
    const swapped=rotation===90||rotation===270;
    const canvas=document.createElement("canvas");
    canvas.width=swapped?h:w;
    canvas.height=swapped?w:h;
    const ctx=canvas.getContext("2d");
    ctx.fillStyle="#ffffff";
    ctx.fillRect(0,0,canvas.width,canvas.height);
    ctx.save();
    ctx.translate(canvas.width/2,canvas.height/2);
    ctx.rotate(rotation*Math.PI/180);
    ctx.drawImage(img,-w/2,-h/2,w,h);
    ctx.restore();
    return canvas;
  }

  function computeLayout(imgW,imgH){
    const marginPx=MARGIN_PX[margin];
    if(pageSize==="fit"){
      return {pageW:imgW+marginPx*2,pageH:imgH+marginPx*2,drawW:imgW,drawH:imgH,x:marginPx,y:marginPx};
    }
    let [baseW,baseH]=PAGE_SIZES_PX[pageSize];
    let orient=orientation;
    if(orient==="auto")orient=imgW>imgH?"landscape":"portrait";
    if(orient==="landscape"&&baseW<baseH)[baseW,baseH]=[baseH,baseW];
    if(orient==="portrait"&&baseW>baseH)[baseW,baseH]=[baseH,baseW];
    const availW=baseW-marginPx*2,availH=baseH-marginPx*2;
    const scale=Math.min(availW/imgW,availH/imgH);
    const drawW=imgW*scale,drawH=imgH*scale;
    const x=marginPx+(availW-drawW)/2,y=marginPx+(availH-drawH)/2;
    return {pageW:baseW,pageH:baseH,drawW,drawH,x,y};
  }

  function buildPdf(){
    return new Promise((resolve,reject)=>{
      try{
        const {jsPDF}=window.jspdf;
        let doc=null;
        pages.forEach(p=>{
          const canvas=getRotatedCanvas(p.img,p.rotation);
          const layout=computeLayout(canvas.width,canvas.height);
          const orientCode=layout.pageW>=layout.pageH?"l":"p";
          if(!doc){
            doc=new jsPDF({unit:"px",format:[layout.pageW,layout.pageH],orientation:orientCode,compress:true});
          }else{
            doc.addPage([layout.pageW,layout.pageH],orientCode);
          }
          const dataUrl=canvas.toDataURL("image/jpeg",0.92);
          doc.addImage(dataUrl,"JPEG",layout.x,layout.y,layout.drawW,layout.drawH);
        });
        resolve(doc.output("blob"));
      }catch(e){
        reject(e);
      }
    });
  }

  function fmtSize(b){return b<1024?b+" B":b<1048576?(b/1024).toFixed(1)+" KB":(b/1048576).toFixed(2)+" MB";}
  function showError(m){errorMsg.textContent=m;errorMsg.style.display="block";}
  function hideError(){errorMsg.style.display="none";}

  renderPages();
})();
