const header = document.querySelector('.site-header');
const menuToggle = document.querySelector('.menu-toggle');
const tripForm = document.querySelector('#trip-form');
const formNote = document.querySelector('#form-note');

menuToggle?.addEventListener('click', () => {
  const isOpen = header.classList.toggle('nav-open');
  menuToggle.setAttribute('aria-expanded', String(isOpen));
  menuToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
});

document.querySelectorAll('.main-nav a').forEach((link) => {
  link.addEventListener('click', () => {
    header?.classList.remove('nav-open');
    menuToggle?.setAttribute('aria-expanded', 'false');
    menuToggle?.setAttribute('aria-label', 'Open navigation');
  });
});

tripForm?.addEventListener('submit', (event) => {
  event.preventDefault();
  const data = new FormData(tripForm);
  const region = data.get('region');
  const message = region === 'anywhere'
    ? 'Beautiful. We have a few unexpected trails in mind.'
    : 'Beautiful. We will find a few routes to begin with.';
  if (formNote) formNote.textContent = message;
});
