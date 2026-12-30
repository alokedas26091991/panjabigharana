(() => {
 for (const form of document.querySelectorAll('#request,#contact-request')) {
  const status=form.querySelector('.delivery'), button=form.querySelector('[type=submit]');
  form.addEventListener('input',()=>{status.textContent=''});
  form.closest('dialog')?.addEventListener('close',()=>{status.textContent=''});
  form.addEventListener('submit',async e=>{
   e.preventDefault();
   if(button.disabled)return;
   if(location.protocol==='file:'){
    status.textContent='Email requires the hosted website. Please call +91 98361 16907.';
    return;
   }
   button.disabled=true;
   status.textContent='Submitting…';
   const ts=form.querySelector('[name=_pg_ts]')?.value||'';
   const jsToken=form.querySelector('[name=_pg_js]');
   if(jsToken){jsToken.value='pg-'+ts;}
   const controller=new AbortController();
   const timeout=setTimeout(()=>controller.abort(),20000);
   try{
    const res=await fetch(form.action,{method:'POST',headers:{'X-PG-Form':'1'},body:new FormData(form),signal:controller.signal});
    const data=await res.json();
    if(!data.message)throw new Error();
    if(res.ok && data.ok){
     const selected=form.querySelector('select');
     const product=selected.value;
     form.reset();
     selected.value=product;
    }
    status.textContent=data.message;
    status.dataset.success=String(res.ok && data.ok);
   }catch{
    status.dataset.success='false';
    status.textContent='Delivery could not be confirmed. Call +91 98361 16907 or email info@panjabigharana.in.';
   }finally{
    clearTimeout(timeout);button.disabled=false;
   }
  });
 }
 document.querySelectorAll('.visit-card button').forEach((b,i)=>b.onclick=()=>{
  const select=document.querySelector('#contact-request select');
  select.selectedIndex=i+1;
  select.focus({preventScroll:true});
  document.querySelector('#contact-request').scrollIntoView({block:'center'});
 });
})();
(() => {
 const choices=[...document.querySelectorAll('.choices button')];
 if(!choices.length)return;
 const hints=['Tell us the shade you’re looking for. Bring a fabric sample when you visit.','Choose a simple collar, a detailed placket or a bolder pattern across the front.','Tell us how you like the sleeves and shoulders to sit, or bring a favourite Panjabi for reference.'];
 let index=0;
 choices.forEach((b,i)=>b.onclick=()=>{
  index=i;
  choices.forEach(c=>c.setAttribute('aria-pressed',String(c===b)));
  document.querySelector('.prompt').textContent=hints[i];
 });
 document.querySelector('.start-custom').onclick=()=>{
  const select=document.querySelector('#interest');
  const item=new Option('Custom order – '+choices[index].textContent);
  item.dataset.design='true';
  select.add(item);item.selected=true;
  document.querySelector('#enquiry').showModal();
 };
})();
