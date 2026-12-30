(() => {
  const foot = document.querySelector('.foot');
  foot.querySelector('button').onclick = () => document.querySelector('#enquiry').showModal();
  const popup = document.querySelector('#welcome');
  const loader = document.querySelector('.intro');
  const key = 'pg-welcome-shown';
  let seen = false, active = false;
  try { seen = sessionStorage.getItem(key) === '1'; } catch { }
  for (const event of ['keydown', 'pointerdown', 'wheel']) {
    window.addEventListener(event, () => { active = true; loader.remove() }, { once: true });
  }
  function reveal() {
    loader.remove();
    if ('IntersectionObserver' in window) {
      const observer = new IntersectionObserver(entries => {
        if (entries[0].isIntersecting) { foot.classList.add('seen'); observer.disconnect() }
      });
      observer.observe(foot);
    }
  }
  const delay = matchMedia('(prefers-reduced-motion:reduce)').matches ? 0 : 1300;
  setTimeout(reveal, delay);
  if (!popup || seen) return;
  const photo = popup.querySelector('img');
  Promise.all([new Promise(resolve => setTimeout(resolve, delay)), photo.decode()]).then(() => {
    if (active || document.querySelector('dialog[open]') || location.hash) return;
    popup.showModal();
    try { sessionStorage.setItem(key, '1'); } catch { }
  }).catch(() => { });
})();
