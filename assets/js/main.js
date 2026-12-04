const toggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.main-nav');
if (toggle && nav) {
  const closeNav = () => {
    nav.classList.remove('is-open');
    toggle.setAttribute('aria-expanded', 'false');
  };

  toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(open));
  });

  nav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      if (window.matchMedia('(max-width: 700px)').matches) closeNav();
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') closeNav();
  });

  window.addEventListener('resize', () => {
    if (!window.matchMedia('(max-width: 700px)').matches) closeNav();
  });
}
const checkIn = document.querySelector('input[name="check_in"]');
const checkOut = document.querySelector('input[name="check_out"]');
if (checkIn && checkOut) {
  const today = new Date().toISOString().slice(0,10);
  checkIn.min = today; checkOut.min = today;
  checkIn.addEventListener('change', () => {
    checkOut.min = checkIn.value;
    if (checkOut.value && checkOut.value <= checkIn.value) checkOut.value = '';
  });
}
const start = document.querySelector('input[name="start_date"]');
const end = document.querySelector('input[name="end_date"]');
if (start && end) start.addEventListener('change', () => {
  end.min = start.value;
  if (end.value && end.value <= start.value) end.value = '';
});

const roomGallery = document.querySelector('[data-room-gallery]');
if (roomGallery) {
  const mainImage = roomGallery.querySelector('#room-main-image');
  const thumbs = Array.from(roomGallery.querySelectorAll('[data-room-thumb]'));
  const activateThumb = (button) => {
    if (!mainImage) return;
    const full = button.getAttribute('data-full');
    const fallback = button.getAttribute('data-fallback') || '';
    const alt = button.getAttribute('data-alt');
    if (!full) return;
    mainImage.src = full;
    if (fallback) {
      mainImage.onerror = () => {
        mainImage.onerror = null;
        mainImage.src = fallback;
      };
    } else {
      mainImage.onerror = null;
    }
    if (alt) mainImage.alt = alt;
    thumbs.forEach((thumb) => thumb.setAttribute('aria-current', thumb === button ? 'true' : 'false'));
  };

  thumbs.forEach((button) => {
    button.addEventListener('click', () => activateThumb(button));
    button.addEventListener('keydown', (event) => {
      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        activateThumb(button);
      }
    });
  });
}
