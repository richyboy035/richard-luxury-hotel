const toggle = document.querySelector('.menu-toggle');
const nav = document.querySelector('.main-nav');
if (toggle && nav) {
  toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(open));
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
