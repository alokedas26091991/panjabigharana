(() => {
  const root = document.querySelector('#showcase');
  const play = root.querySelector('.play');
  const carousel = new bootstrap.Carousel(root,{interval:6000,touch:true,pause:false});
  const choices = [...document.querySelectorAll('.slide-picker button')];
  choices.forEach((button, i) => button.addEventListener('click', () => carousel.to(i)));
  root.addEventListener('slid.bs.carousel', event => {
    choices.forEach((button,i) => button.setAttribute('aria-pressed', String(i === event.to)));
  });
  let automatic = !matchMedia('(prefers-reduced-motion: reduce)').matches;
  function update(){
    play.innerHTML = '<svg viewBox="0 0 24 24"><path style="fill:currentColor;stroke:none" d="'+(automatic?'M6 5h4v14H6zM14 5h4v14h-4z':'M7 4v16l13-8z')+'"></path></svg>';
    play.setAttribute('aria-label',automatic ? 'Pause carousel' : 'Play carousel');
    if(automatic && !document.querySelector('dialog[open]') && !root.querySelector('a:focus')) carousel.cycle();
    else carousel.pause();
  }
  play.onclick = () => {automatic = !automatic;update()};
  for(const event of ['focusin','focusout']) root.addEventListener(event,()=>setTimeout(update,0));
  const observer = new MutationObserver(update);
  document.querySelectorAll('dialog').forEach(d=>observer.observe(d,{attributes:true,attributeFilter:['open']}));
  update();
})();
