// Refresh the embedded viewport only after a resize or pixel density change.
document.querySelectorAll('.map-frame').forEach(box => {
  const frame = box.querySelector('iframe');
  const size = () => [box.clientWidth, box.clientHeight, window.devicePixelRatio].join('/');
  let previous = size(), timer;
  function resize() {
    clearTimeout(timer);
    timer = setTimeout(() => {
      if (!box.clientWidth || previous === size()) return;
      previous = size();
      frame.src = frame.src;
    }, 300);
  }
  if ('ResizeObserver' in window) new ResizeObserver(resize).observe(box);
  window.addEventListener('resize', resize, {passive:true});
});
