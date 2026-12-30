(() => {
 const list=[...document.querySelectorAll('.design')];
 const viewer=document.querySelector('#lookbook');
 const form=document.querySelector('#enquiry');
 const interest=document.querySelector('#interest');
 let current=0;
 function enquire(i){
   const title=list[i].querySelector('h3').textContent;
   viewer.close();
   const opt=new Option(title,title);
   opt.dataset.design='true';
   interest.add(opt);
   interest.value=title;
   form.showModal();
 }
 form.addEventListener('close',()=>{
   if(interest.querySelector('[data-design]')){
    interest.querySelector('[data-design]').remove();
    interest.value=document.querySelector('.catalog [aria-current]')?.textContent.trim() || 'General enquiry';
   }
 });
 function select(i){
   current=(i+list.length)%list.length;
   const card=list[current];
   const photo=viewer.querySelector('.large');
   photo.src=card.querySelector('img').src;
   photo.parentElement.style.setProperty("--photo", "url("+JSON.stringify(photo.src)+")");
   photo.alt=card.querySelector('h3').textContent;
   viewer.querySelector('h2').textContent=photo.alt;
   const note=viewer.querySelector('.note');
   if(note){note.textContent=card.dataset.description||'Ask us about colours, sizing and custom details for this design.';}
   viewer.querySelector('output').textContent=(current+1)+' / '+list.length;
   viewer.querySelectorAll('.thumbs button').forEach((b,n)=>b.setAttribute('aria-pressed',n===current));
   const active=viewer.querySelector('[aria-pressed=true]');
   active.parentElement.scrollLeft=active.offsetLeft-(active.parentElement.clientWidth-active.clientWidth)/2;
 }
 list.forEach((card,i)=>{
  card.querySelectorAll('.preview,.view').forEach(btn=>btn.onclick=()=>{viewer.showModal();select(i)});
  card.querySelector('.ask').onclick=()=>enquire(i);
  const thumb=document.createElement('button');
  thumb.append(card.querySelector('img').cloneNode());
  thumb.firstChild.loading='eager';
  thumb.onclick=()=>select(i);
  viewer.querySelector('.thumbs').append(thumb);
 });
 viewer.querySelector('.ask').onclick=()=>enquire(current);
 viewer.querySelector('.back').onclick=()=>select(current-1);
 viewer.querySelector('.forward').onclick=()=>select(current+1);
 viewer.onkeydown=e=>{
  if(e.key==='ArrowRight'||e.key==='ArrowLeft'){e.preventDefault();select(current+(e.key==='ArrowRight'?1:-1))}
 };
 let start;
 viewer.ontouchstart=e=>{start=e.target.matches('.large')?e.touches[0].clientX:null};
 viewer.ontouchend=e=>{const dx=e.changedTouches[0].clientX-start;if(start!==null&&Math.abs(dx)>48)select(current-Math.sign(dx))};
})();
