(() => {
 const grid=document.querySelector('.tiles'), modal=document.querySelector('#album-view');
 const groups=[...document.querySelectorAll('.filters button')];
 const buttons=[...grid.children];
 let visible=buttons, pos=0;
 groups.forEach(button=>button.onclick=()=>{
  groups.forEach(b=>b.setAttribute('aria-pressed',String(b===button)));
  visible=buttons.filter(b=>{
   b.hidden=button.dataset.group!=='All' && button.dataset.group!==b.dataset.group;
   return !b.hidden;
  });
 });
 function display(i){
  pos=(i+visible.length)%visible.length;
  const target=visible[pos], photo=modal.querySelector('img');
  photo.src=target.querySelector('img').src;
  photo.alt=target.textContent.trim();
  modal.querySelector('output').textContent=photo.alt+' · '+(pos+1)+' / '+visible.length;
 }
 buttons.forEach(b=>b.onclick=()=>{display(visible.indexOf(b));modal.showModal()});
 modal.querySelector('.earlier').onclick=()=>display(pos-1);
 modal.querySelector('.later').onclick=()=>display(pos+1);
 modal.onkeydown=e=>{if(e.key==='ArrowLeft')display(pos-1);if(e.key==='ArrowRight')display(pos+1)};
 // Add approved entries as {quote: "...", name: "..."}.
 const reviews=[
  {name:"Arjun · Singur",quote:"I wanted something light for Puja mornings. The cotton Panjabi felt comfortable even after hours of walking from one pandal to the next."},
  {name:"Ritwik · Aarambag",quote:"We brought a piece of my fiancée’s sari to the shop. Seeing the thread colours beside it made choosing my wedding Panjabi so much easier."},
  {name:"Sourav · Tamluk",quote:"My father and I chose the same shade of blue for a family celebration. He went for a plain collar and I picked the embroidery."}
 ];
 if(reviews.length){
  const panel=document.querySelector('.voices');
  const nav=panel.querySelector('.quote-nav');
  panel.querySelector('h2').textContent='In our customers’ words';
  panel.querySelector('p').hidden=true;
  nav.hidden=reviews.length<2;
  const quote=panel.querySelector('blockquote'),name=panel.querySelector('cite');
  let index=0;
  function show(n){
    index=(n+reviews.length)%reviews.length;
    quote.textContent='“'+reviews[index].quote+'”';
    name.textContent=reviews[index].name;
  }
  nav.firstElementChild.onclick=()=>show(index-1);
  nav.lastElementChild.onclick=()=>show(index+1);
  show(0);
 }
})();
