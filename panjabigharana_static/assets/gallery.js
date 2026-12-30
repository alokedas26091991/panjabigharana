const gallery = document.getElementById('gallery');
document.querySelectorAll('.views button').forEach(button => {
  button.onclick = () => {
    const image = gallery.querySelector('img');
    image.src = button.firstElementChild.src;
    image.alt = button.firstElementChild.alt;
    gallery.showModal();
  };
});
