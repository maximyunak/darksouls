document.addEventListener('DOMContentLoaded', () => {
  initBurgerMenu();
  initSlider();
  initAccordion();
  // initStages();
});

function initBurgerMenu() {
  const burger = document.querySelector('.burger');
  const nav = document.querySelector('.nav');
  const overlay = document.querySelector('.mobile-overlay');
  const navLinks = document.querySelectorAll('.nav-link');

  if (!burger || !nav) return;

  function toggleMenu(forceClose) {
    const isOpen = forceClose === true ? true : !nav.classList.contains('open');
    if (forceClose === true) {
      nav.classList.remove('open');
      burger.classList.remove('active');
      overlay?.classList.remove('active');
      document.body.style.overflow = '';
      return;
    }

    nav.classList.toggle('open');
    burger.classList.toggle('active');
    overlay?.classList.toggle('active');
    document.body.style.overflow = nav.classList.contains('open') ? 'hidden' : '';
  }

  burger.addEventListener('click', () => toggleMenu());

  overlay?.addEventListener('click', () => toggleMenu(true));

  navLinks.forEach((link) => {
    link.addEventListener('click', () => toggleMenu(true));
  });

  window.addEventListener('resize', () => {
    if (window.innerWidth > 768) toggleMenu(true);
  });
}

function initSlider() {
  const slider = document.querySelector('.slider');
  if (!slider) return;

  const slides = slider.querySelectorAll('.slide');
  const dots = slider.querySelectorAll('.slider-dot');
  const prevBtn = slider.querySelector('.slider-prev');
  const nextBtn = slider.querySelector('.slider-next');

  let current = 0;
  let autoplayTimer;
  const INTERVAL = 6000;

  function goTo(index) {
    slides[current].classList.remove('active');
    dots[current]?.classList.remove('active');

    current = (index + slides.length) % slides.length;

    slides[current].classList.add('active');
    dots[current]?.classList.add('active');
  }

  function next() {
    goTo(current + 1);
  }
  function prev() {
    goTo(current - 1);
  }

  function startAutoplay() {
    stopAutoplay();
    autoplayTimer = setInterval(next, INTERVAL);
  }

  function stopAutoplay() {
    clearInterval(autoplayTimer);
  }

  prevBtn?.addEventListener('click', () => {
    prev();
    startAutoplay();
  });
  nextBtn?.addEventListener('click', () => {
    next();
    startAutoplay();
  });

  dots.forEach((dot, i) => {
    dot.addEventListener('click', () => {
      goTo(i);
      startAutoplay();
    });
  });

  slider.addEventListener('mouseenter', stopAutoplay);
  slider.addEventListener('mouseleave', startAutoplay);

  let touchStartX = 0;
  slider.addEventListener(
    'touchstart',
    (e) => {
      touchStartX = e.changedTouches[0].screenX;
      stopAutoplay();
    },
    { passive: true },
  );

  slider.addEventListener(
    'touchend',
    (e) => {
      const diff = touchStartX - e.changedTouches[0].screenX;
      if (Math.abs(diff) > 50) diff > 0 ? next() : prev();
      startAutoplay();
    },
    { passive: true },
  );

  startAutoplay();
}

function initAccordion() {
  const items = document.querySelectorAll('.faq-item');
  if (!items.length) return;

  items.forEach((item) => {
    const question = item.querySelector('.faq-question');
    question?.addEventListener('click', () => {
      const isActive = item.classList.contains('active');

      items.forEach((i) => i.classList.remove('active'));

      if (!isActive) item.classList.add('active');
    });
  });
}

function showAuthSuccess(message) {
  const toast = document.createElement('div');
  toast.textContent = message;
  Object.assign(toast.style, {
    position: 'fixed',
    bottom: '32px',
    left: '50%',
    transform: 'translateX(-50%)',
    background: '#1a1510',
    color: '#e2d4b0',
    border: '1px solid #c9a84c',
    padding: '16px 32px',
    fontFamily: 'Cinzel, serif',
    fontSize: '0.85rem',
    letterSpacing: '0.06em',
    zIndex: '9999',
    animation: 'fadeInUp 0.4s ease',
  });
  document.body.appendChild(toast);
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity 0.4s';
    setTimeout(() => toast.remove(), 400);
  }, 3000);
}
