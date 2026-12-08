(function(){
  "use strict";

  let origFile=null,origBytes=0,outputBlob=null,outputUrl=null,outputExt="jpg",isProcessing=false,isDone=false;
  let targetUnit="kb",outputFmt="image/jpeg";

  const app=document.getElementById("image-size-increaser-app");
  if(!app)return;
  const csrfToken=app.dataset.csrfToken||"";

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

  const targetSizeInput=settingsBlock.querySelector("#target-size");

  function setDLMode(){
    btnMain.classList.add("dl-mode");
    btnLabel.textContent="Download Image";
    btnIconWrap.innerHTML='<i class="ti ti-download" aria-hidden="true"></i>';
    isDone=true;
  }
  function setProcessMode(){
    btnMain.classList.remove("dl-mode");
    btnLabel.textContent="Increase Size";
    btnIconWrap.innerHTML='<i class="ti ti-arrow-right" aria-hidden="true"></i>';
    isDone=false;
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

  settingsBlock.querySelectorAll(".unit-btn").forEach(b=>b.addEventListener("click",()=>{
    settingsBlock.querySelectorAll(".unit-btn").forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    targetUnit=b.dataset.unit;
    if(isDone)setProcessMode();
  }));
  settingsBlock.querySelectorAll(".fmt-btn").forEach(b=>b.addEventListener("click",()=>{
    settingsBlock.querySelectorAll(".fmt-btn").forEach(x=>x.classList.remove("active"));
    b.classList.add("active");
    outputFmt=b.dataset.fmt;
    if(isDone)setProcessMode();
  }));
  targetSizeInput.addEventListener("input",()=>{if(isDone)setProcessMode();});

  // Basic client-side validation only — the server re-validates everything.
  function handleFile(f){
    if(!/^image\/(jpeg|png|webp)$/.test(f.type)){
      showError("Please select a valid JPG, PNG, or WebP image.");
      return;
    }
    hideError();
    origFile=f;
    origBytes=f.size;
    fileNameLabel.textContent=f.name;
    const reader=new FileReader();
    reader.onload=e=>{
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
    reader.onerror=()=>showError("Could not load that image. Please try a different file.");
    reader.readAsDataURL(f);
  }

  btnMain.addEventListener("click",async()=>{
    if(!origFile||isProcessing)return;
    if(isDone){
      if(!outputBlob||!outputUrl)return;
      const a=document.createElement("a");
      a.href=outputUrl;
      a.download="increased_"+fmtSize(outputBlob.size).replace(" ","_")+"."+outputExt;
      a.click();
      return;
    }

    const targetVal=parseFloat(targetSizeInput.value)||500;
    const targetBytes=Math.round(targetUnit==="mb"?targetVal*1024*1024:targetVal*1024);
    if(targetBytes<=origBytes){
      showError("Target size must be larger than original ("+fmtSize(origBytes)+").");
      return;
    }
    if(targetBytes>100000*1024){
      showError("Please choose a smaller target size.");
      return;
    }

    hideError();
    isProcessing=true;
    btnMain.disabled=true;
    progressArea.style.display="block";
    successArea.style.display="none";
    statsRow.style.display="none";
    matchBadge.className="match-badge";
    setProgress(15,"Uploading image...");

    try{
      const formData=new FormData();
      formData.append("image",origFile);
      formData.append("target_value",String(targetVal));
      formData.append("target_unit",targetUnit);
      formData.append("format",outputFmt);
      formData.append("csrf_token",csrfToken);

      setProgress(45,"Processing on server...");
      const response=await fetch("/api/image-size-increaser.php",{
        method:"POST",
        body:formData,
        headers:{"X-Requested-With":"XMLHttpRequest"}
      });

      if(!response.ok){
        let message="Processing failed. Please try again.";
        try{
          const data=await response.json();
          if(data&&data.error)message=data.error;
        }catch(_){/* non-JSON error body, keep default message */}
        throw new Error(message);
      }

      setProgress(80,"Finishing up...");
      const finalBlob=await response.blob();

      if(outputUrl)URL.revokeObjectURL(outputUrl);
      outputBlob=finalBlob;
      outputUrl=URL.createObjectURL(finalBlob);
      outputExt=outputFmt==="image/webp"?"webp":"jpg";

      outImg.src=origImg.src;
      outImg.style.display="block";
      outPlaceholder.style.display="none";
      outSizeEl.textContent=fmtSize(finalBlob.size);

      matchBadge.className="match-badge success";
      matchBadge.innerHTML='<i class="ti ti-trophy" aria-hidden="true"></i> Exact match! '+fmtSize(finalBlob.size)+" achieved";
      document.getElementById("st-orig").textContent=fmtSize(origBytes);
      document.getElementById("st-out").textContent=fmtSize(finalBlob.size);
      const incPct=((finalBlob.size-origBytes)/origBytes*100).toFixed(1);
      document.getElementById("st-inc").textContent="+"+incPct+"%";
      document.getElementById("st-added").textContent=fmtSize(finalBlob.size-origBytes);
      statsRow.style.display="grid";

      setProgress(100,"Done!");
      setTimeout(()=>{
        progressArea.style.display="none";
        successDesc.textContent=fmtSize(origBytes)+" -> "+fmtSize(finalBlob.size);
        successArea.style.display="block";
        btnMain.disabled=false;
        isProcessing=false;
        setDLMode();
      },300);
    }catch(e){
      progressArea.style.display="none";
      showError(e&&e.message?e.message:"Processing failed. Please try again.");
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
  function fmtSize(b){return b<1024?b+" B":b<1048576?(b/1024).toFixed(1)+" KB":(b/1048576).toFixed(2)+" MB";}
  function showError(m){errorMsg.textContent=m;errorMsg.style.display="block";}
  function hideError(){errorMsg.style.display="none";}
})();
