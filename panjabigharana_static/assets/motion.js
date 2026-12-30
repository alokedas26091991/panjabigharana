(() => {
  const root=document.documentElement;
  const reduce=matchMedia('(prefers-reduced-motion: reduce)');
  const all=selector=>Array.from(document.querySelectorAll(selector));
  const mobile=()=>innerWidth<=767;
  const intro=document.querySelector('.intro');
  const welcome=document.querySelector('#welcome');
  let started=false, wow;
  function play(node,delay=0){
    if(!node||reduce.matches||!node.animate)return;
    node.animate([{opacity:.2,transform:'translateY(10px)'},{opacity:1,transform:'none'}],
      {duration:420,delay,easing:'ease-out',fill:'backwards'});
  }
  function refresh(){if(started && window.AOS)AOS.refresh()}
  function start(){
    if(started||reduce.matches||welcome?.open)return;
    started=true;
    root.classList.add('pg-ready');
    if(window.WOW){
      all('.story figure,.swatches,.why figure,.history figure,.craft span,.views button,.steps img,.range>small').forEach(el=>{
        const group=el.matches('.craft span,.views button');
        el.classList.add('wow',group?'pg-flourish':'pg-reveal');
        if(group) el.dataset.wowDelay=(Array.from(el.parentElement.children).indexOf(el)%4)*.07+'s';
      });
      wow=new WOW({animateClass:'pg-enter',offset:12,mobile:true,live:false});
      wow.init();
    }
    if(window.AOS){
      all('.pg-name,.story-copy,.range>h1,.range>h2,.design,.fitting>div:last-child,.why h2,.why li,.album h2,.voices>.container,.shops h2,.branches a,.history .split>div,.details h2,.steps h3,.hello,#contact-request,.boutiques h2,.visit-card>div').forEach(el=>{
        el.dataset.aos=el.matches('.pg-name')?'zoom-in':'pg-rise';
        el.dataset.aosOffset=el.matches('.pg-name')?'-100':'20';
        if(el.matches('.design,.branches a,.visit-card>div,.why li')){
          const idx=Array.from(el.parentElement.children).indexOf(el);
          el.dataset.aosDelay=String((idx%(mobile()?2:4))*50);
        }
      });
      AOS.init({duration:700,once:true,offset:20,easing:'ease-out-cubic',disableMutationObserver:true});
      requestAnimationFrame(refresh);
      document.fonts?.ready.then(refresh);
      if(window.ResizeObserver)new ResizeObserver(refresh).observe(document.body);
    }
    const tiles=document.querySelector('.tiles');
    if(tiles){
      function showTiles(){
        all('.tiles button:not([hidden])').forEach((item,i)=>play(item,i%4*60));
        requestAnimationFrame(refresh);
      }
      if(window.IntersectionObserver){
        const observer=new IntersectionObserver(entries=>{
          if(entries[0].isIntersecting){observer.disconnect();showTiles()}
        });
        observer.observe(tiles);
      }
      document.querySelector('.filters').addEventListener('click',showTiles);
    }
    for(const [control,target] of [['.quote-nav','.voices blockquote'],['.choices','.prompt']]){
      document.querySelector(control)?.addEventListener('click',()=>play(document.querySelector(target)));
    }
    all('#lookbook .large,#gallery img,#album-view img').forEach(el=>el.addEventListener('load',()=>play(el)));
  }
  // Start after the loader and any first-visit welcome dialog.
  welcome?.addEventListener('close',start);
  if(intro?.isConnected){
    const observer=new MutationObserver(()=>{
      if(!intro.isConnected){observer.disconnect();requestAnimationFrame(start)}
    });
    observer.observe(document.body,{childList:true});
  }else start();
  window.addEventListener('pageshow',refresh);
  window.addEventListener('scroll',()=>root.classList.toggle('pg-scrolled',scrollY>75),{passive:true});
  reduce.addEventListener('change',()=>{if(!reduce.matches)start()});
})();
