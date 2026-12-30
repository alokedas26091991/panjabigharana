const get = id => document.getElementById(id);
const nav = get('nav'), drawer = get('drawer'), toggle = get('toggle');
const products = get('products'), trigger = get('trigger'), catalog = get('catalog');
const compact = matchMedia('(max-width:1024px)');
function showProducts(open) {
  catalog.hidden = !open;
  trigger.setAttribute('aria-expanded', String(open));
}
function layout() {
  drawer.close();
  showProducts(false);
  (compact.matches ? drawer : get('row')).append(nav);
}
layout();
compact.addEventListener('change', layout);
toggle.onclick = () => { drawer.showModal(); toggle.setAttribute('aria-expanded', 'true') };
drawer.onclose = () => { showProducts(false); toggle.setAttribute('aria-expanded', 'false') };
document.querySelectorAll('dialog').forEach(box => {
  box.querySelector('.close').onclick = () => box.close();
  box.onclick = e => {
    const r = box.getBoundingClientRect();
    if (e.clientX < r.left || e.clientX > r.right || e.clientY < r.top || e.clientY > r.bottom) box.close();
  };
});
products.onpointerenter = e => { if (!compact.matches && e.pointerType === "mouse") showProducts(true) };
products.onpointerleave = e => { if (!compact.matches && e.pointerType === "mouse" && !catalog.contains(document.activeElement)) showProducts(false) };
trigger.onclick = e => showProducts(catalog.hidden || (!compact.matches && e.pointerType === "mouse"));
document.addEventListener('click', e => { if (!products.contains(e.target)) showProducts(false) });
document.addEventListener('focusin', e => { if (!products.contains(e.target)) showProducts(false) });
document.addEventListener('keydown', e => {
  if (e.key === 'Escape' && !catalog.hidden) { e.preventDefault(); showProducts(false); trigger.focus() }
});
nav.querySelectorAll('[data-box]').forEach(button => button.onclick = () => {
  drawer.close();
  get(button.dataset.box).showModal();
});
const form = get('request');
const category = nav.querySelector('.catalog [aria-current]');
if (category) get('interest').value = category.textContent;
