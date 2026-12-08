(function () {
  "use strict";

  let origFile=null,origImage=null,origBytes=0,compressedBlob=null;
  let targetUnit='kb',outputFmt='image/jpeg',isProcessing=false,isDone=false;

  const loadingState=document.getElementById('ci-loading-state');
  const emptyState=document.getElementById('ci-empty-state');
  const workspacePage=document.getElementById('ci-workspace');
  const fileNameLabel=document.getElementById('file-name-label');
  const btnCompress=document.getElementById('btn-compress');
  const btnLabel=document.getElementById('btn-label');
  const btnIcon=document.getElementById('btn-icon');
  const progressArea=document.getElementById('progress-area');
  const progressBar=document.getElementById('progress-bar');
  const progressText=document.getElementById('progress-text');
  const successArea=document.getElementById('success-area');
  const successDesc=document.getElementById('success-desc');
  const btnAgain=document.getElementById('btn-again');
  const origImg=document.getElementById('orig-img');
  const compImg=document.getElementById('comp-img');
  const origPlaceholder=document.getElementById('orig-placeholder');
  const compPlaceholder=document.getElementById('comp-placeholder');
  const origSizeEl=document.getElementById('orig-size');
  const compSizeEl=document.getElementById('comp-size');
  const matchBadge=document.getElementById('match-badge');
  const statsRow=document.getElementById('stats-row');
  const errorMsg=document.getElementById('error-msg');

  const settingsTemplate=document.getElementById('settings-block-template');
  const settingsBlock=settingsTemplate.content.firstElementChild.cloneNode(true);
  const slotMobile=document.getElementById('settings-slot-mobile');
  const slotDesktop=document.getElementById('settings-slot-desktop');
  const desktopMQ=window.matchMedia('(min-width:769px)');

  function placeSettings(){
    const isDesktop=desktopMQ.matches;
    const target=isDesktop?slotDesktop:slotMobile;
    if(target && settingsBlock.parentNode!==target)target.appendChild(settingsBlock);
    settingsBlock.classList.toggle('desktop',isDesktop);
  }
  placeSettings();
  desktopMQ.addEventListener?desktopMQ.addEventListener('change',placeSettings):desktopMQ.addListener(placeSettings);
  window.addEventListener('resize',placeSettings);

  // Must be looked up only after placeSettings() has cloned the settings
  // block out of the <template> and into the live DOM — this element
  // doesn't exist yet before that point.
  const targetSizeInput=document.getElementById('target-size');

  function setDownloadMode(){
    btnCompress.classList.add('download-mode');
    btnLabel.textContent='Download Image';
    btnIcon.innerHTML='<i class="ti ti-download" aria-hidden="true"></i>';
    isDone=true;
  }

  function setCompressMode(){
    btnCompress.classList.remove('download-mode');
    btnLabel.textContent='Compress Image';
    btnIcon.innerHTML='<i class="ti ti-arrow-right" aria-hidden="true"></i>';
    isDone=false;
  }

  document.querySelectorAll('.unit-btn').forEach(b=>b.addEventListener('click',()=>{
    document.querySelectorAll('.unit-btn').forEach(x=>x.classList.remove('active'));
    b.classList.add('active');targetUnit=b.dataset.unit;
    if(isDone)setCompressMode();
  }));

  document.querySelectorAll('.fmt-btn').forEach(b=>b.addEventListener('click',()=>{
    document.querySelectorAll('.fmt-btn').forEach(x=>x.classList.remove('active'));
    b.classList.add('active');outputFmt=b.dataset.fmt;
    if(isDone)setCompressMode();
  }));

  targetSizeInput.addEventListener('input',()=>{if(isDone)setCompressMode()});

  function showLoadingState(){
    if(loadingState)loadingState.style.display='flex';
    emptyState.style.display='none';
    workspacePage.style.display='none';
  }

  function showWorkspace(){
    if(loadingState)loadingState.style.display='none';
    emptyState.style.display='none';
    workspacePage.style.display='block';
  }

  function showEmptyState(){
    if(loadingState)loadingState.style.display='none';
    workspacePage.style.display='none';
    emptyState.style.display='flex';
  }

  function handleFile(f){
    if(!f.type.match('image.*')){showError('Please select a valid image file.');return}
    hideError();origFile=f;origBytes=f.size;
    fileNameLabel.textContent=f.name;
    const reader=new FileReader();
    reader.onload=e=>{
      origImage=new Image();
      origImage.onload=()=>{
        origImg.src=origImage.src;origImg.style.display='block';
        origPlaceholder.style.display='none';
        origSizeEl.textContent=fmtSize(origBytes);
        showWorkspace();
        btnCompress.disabled=false;
        successArea.style.display='none';matchBadge.className='match-badge';
        statsRow.style.display='none';compImg.style.display='none';
        compPlaceholder.style.display='flex';compSizeEl.textContent='—';
        setCompressMode();
      };
      origImage.src=e.target.result;
    };
    reader.readAsDataURL(f);
  }

  btnCompress.addEventListener('click',async()=>{
    if(!origImage||isProcessing)return;

    if(isDone){
      if(!compressedBlob)return;
      const ext=outputFmt.split('/')[1]==='jpeg'?'jpg':outputFmt.split('/')[1];
      const a=document.createElement('a');
      a.href=URL.createObjectURL(compressedBlob);
      a.download='compressed_'+fmtSize(compressedBlob.size).replace(' ','_')+'.'+ext;
      a.click();
      return;
    }

    const targetVal=parseFloat(targetSizeInput.value)||100;
    const targetBytes=targetUnit==='mb'?targetVal*1024*1024:targetVal*1024;
    if(targetBytes>=origBytes){showError('Target size must be smaller than original ('+fmtSize(origBytes)+').');return}
    hideError();isProcessing=true;btnCompress.disabled=true;
    progressArea.style.display='block';successArea.style.display='none';
    statsRow.style.display='none';matchBadge.className='match-badge';
    setProgress(5,'Starting compression…');

    try{
      const canvas=document.createElement('canvas');
      const ctx=canvas.getContext('2d');
      canvas.width=origImage.width;canvas.height=origImage.height;
      ctx.drawImage(origImage,0,0);

      let bestBlob=null,closestDiff=Infinity;
      let lo=0.01,hi=1.0,mid=0.5;
      const maxAttempts=15;

      for(let i=1;i<=maxAttempts;i++){
        setProgress(5+Math.round((i/maxAttempts)*88),'Attempt '+i+' of '+maxAttempts+'…');
        const blob=await getBlob(canvas,outputFmt,mid);
        if(!blob)continue;
        const diff=Math.abs(blob.size-targetBytes);
        if(diff<closestDiff){closestDiff=diff;bestBlob=blob}
        if(diff<targetBytes*0.01)break;
        if(blob.size>targetBytes){hi=mid;mid=(lo+mid)/2}
        else{lo=mid;mid=(mid+hi)/2}
        if(i>5&&Math.abs(mid-lo)<0.005){
          const sc=0.95;canvas.width=Math.max(50,Math.round(canvas.width*sc));
          canvas.height=Math.max(50,Math.round(canvas.height*sc));
          ctx.drawImage(origImage,0,0,canvas.width,canvas.height);
          lo=0.01;hi=1.0;mid=0.5;
        }
        await new Promise(r=>setTimeout(r,50));
      }

      setProgress(100,'Done!');
      if(bestBlob){
        compressedBlob=bestBlob;
        const url=URL.createObjectURL(bestBlob);
        compImg.src=url;compImg.style.display='block';compPlaceholder.style.display='none';
        compSizeEl.textContent=fmtSize(bestBlob.size);

        const diff=bestBlob.size-targetBytes;
        const pct=(Math.abs(diff)/targetBytes*100).toFixed(1);
        if(Math.abs(diff)<targetBytes*0.01){
          matchBadge.className='match-badge success';
          matchBadge.innerHTML='<i class="ti ti-trophy" aria-hidden="true"></i> Perfect match! '+fmtSize(bestBlob.size)+' achieved ('+pct+'% diff)';
        }else{
          matchBadge.className='match-badge warning';
          matchBadge.innerHTML='<i class="ti ti-check" aria-hidden="true"></i> Close match! '+fmtSize(bestBlob.size)+' ('+pct+'% '+(diff>0?'larger':'smaller')+' than target)';
        }

        document.getElementById('st-orig').textContent=fmtSize(origBytes);
        document.getElementById('st-comp').textContent=fmtSize(bestBlob.size);
        document.getElementById('st-red').textContent=((origBytes-bestBlob.size)/origBytes*100).toFixed(1)+'%';
        document.getElementById('st-saved').textContent=fmtSize(origBytes-bestBlob.size);
        statsRow.style.display='grid';

        setTimeout(()=>{
          progressArea.style.display='none';
          successDesc.textContent=fmtSize(origBytes)+' → '+fmtSize(bestBlob.size);
          successArea.style.display='block';
          btnCompress.disabled=false;
          isProcessing=false;
          setDownloadMode();
        },400);
      }
    }catch(e){
      progressArea.style.display='none';
      showError('Compression failed. Please try again.');
      btnCompress.disabled=false;isProcessing=false;
    }
  });

  // No local dropzone on this page anymore — "compress another image"
  // sends the user back to the homepage upload area to start over.
  btnAgain.addEventListener('click',()=>{
    window.location.href='/#hero-upload';
  });

  function getBlob(canvas,mime,q){return new Promise(r=>canvas.toBlob(b=>r(b),mime,q))}
  function setProgress(p,t){progressBar.style.width=p+'%';progressText.textContent=t}
  function fmtSize(b){return b<1024?b+' B':b<1048576?(b/1024).toFixed(1)+' KB':(b/1048576).toFixed(2)+' MB'}
  function showError(m){errorMsg.textContent=m;errorMsg.style.display='block'}
  function hideError(){errorMsg.style.display='none'}

  // ---- Load the file handed off from the homepage hero dropzone ----
  // Shows a loading state (rather than an immediate "no image" message)
  // while we wait, since the transfer helper retries for a moment in
  // case the write from the previous page hasn't landed yet.
  document.addEventListener('DOMContentLoaded',()=>{
    if(!window.ImageToolTransfer){showEmptyState();return}
    showLoadingState();
    window.ImageToolTransfer.takeTransferredFile().then(file=>{
      if(file){handleFile(file)}else{showEmptyState()}
    }).catch(()=>{showEmptyState()});
  });
})();
