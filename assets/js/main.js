const menuButton = document.querySelector('.menu-toggle');
const mainNav = document.querySelector('.main-nav');

const scrollProgress = document.createElement('div');
scrollProgress.className = 'scroll-progress';
scrollProgress.setAttribute('aria-hidden', 'true');
document.body.prepend(scrollProgress);

let scrollUpdatePending = false;
const updateScrollProgress = () => {
  const scrollableHeight = document.documentElement.scrollHeight - window.innerHeight;
  const progress = scrollableHeight > 0 ? (window.scrollY / scrollableHeight) * 100 : 0;
  scrollProgress.style.width = `${Math.min(progress, 100)}%`;
  scrollUpdatePending = false;
};

window.addEventListener('scroll', () => {
  if (!scrollUpdatePending) {
    window.requestAnimationFrame(updateScrollProgress);
    scrollUpdatePending = true;
  }
}, { passive: true });
updateScrollProgress();

const motionOkay = !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const revealItems = document.querySelectorAll(
  '.intro-content, .intro-side, .section-heading, .program-card, .pathfinder-copy, .pathfinder-panel, .promise-art, .promise-copy, .news-card, .news-empty, .admission-copy, .inquiry-form'
);

if (motionOkay && 'IntersectionObserver' in window) {
  document.documentElement.classList.add('js-motion');
  const revealObserver = new IntersectionObserver((entries, observer) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.14 });

  revealItems.forEach((item, index) => {
    item.classList.add('reveal-item');
    if (item.classList.contains('program-card')) {
      item.style.setProperty('--reveal-delay', `${(index % 3) * 90}ms`);
    }
    revealObserver.observe(item);
  });
}

if (menuButton && mainNav) {
  menuButton.addEventListener('click', () => {
    const expanded = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!expanded));
    mainNav.classList.toggle('open', !expanded);
  });
  mainNav.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      menuButton.setAttribute('aria-expanded', 'false');
      mainNav.classList.remove('open');
    });
  });
}

const majorSelect = document.querySelector('select[name="major"]');
const pathfinderChoices = document.querySelectorAll('[data-major-choice]');
const pathfinderResult = document.querySelector('#pathfinder-result');
const pathfinderCta = document.querySelector('.pathfinder-cta');
const majorGuidance = {
  TKJ: 'Mulai kenali komputer, perangkat, jaringan, dan teknologi informasi.',
  Akuntansi: 'Mulai kenali ketelitian dan pengelolaan informasi keuangan.',
  TKR: 'Mulai kenali sistem kendaraan, perawatan, dan teknologi otomotif.'
};

const chooseMajor = (major) => {
  if (!majorSelect || !Array.from(majorSelect.options).some((option) => option.value === major)) {
    if (pathfinderResult) {
      pathfinderResult.querySelector('strong').textContent = 'Pilihan jurusan belum tersedia.';
      pathfinderResult.querySelector('small').textContent = 'Silakan pilih jurusan langsung melalui formulir.';
    }
    return false;
  }
  majorSelect.value = major;
  return true;
};

pathfinderChoices.forEach((choice) => {
  choice.addEventListener('click', () => {
    const major = choice.dataset.majorChoice;
    const guidance = majorGuidance[major];
    if (!guidance) {
      if (pathfinderResult) {
        pathfinderResult.querySelector('strong').textContent = 'Petunjuk jurusan belum tersedia.';
        pathfinderResult.querySelector('small').textContent = 'Silakan pilih salah satu jurusan di atas.';
      }
      return;
    }
    if (!pathfinderResult || !pathfinderCta || !chooseMajor(major)) {
      return;
    }

    pathfinderChoices.forEach((item) => {
      item.setAttribute('aria-pressed', String(item === choice));
    });
    pathfinderResult.querySelector('.result-icon').textContent = '✓';
    pathfinderResult.querySelector('strong').textContent = `Petunjuk awal: ${major}`;
    pathfinderResult.querySelector('small').textContent = guidance;
    pathfinderCta.hidden = false;
    pathfinderResult.classList.remove('is-updated');
    window.requestAnimationFrame(() => pathfinderResult.classList.add('is-updated'));
  });
});

document.querySelectorAll('[data-major-link]').forEach((link) => {
  link.addEventListener('click', () => {
    chooseMajor(link.dataset.majorLink);
  });
});

const heroVisual = document.querySelector('.hero-visual');
if (motionOkay && heroVisual && window.matchMedia('(pointer: fine)').matches) {
  let pointerFrame = 0;
  const resetParallax = () => {
    if (pointerFrame) {
      window.cancelAnimationFrame(pointerFrame);
      pointerFrame = 0;
    }
    ['--card-shift-x', '--card-shift-y', '--orbit-shift-x', '--orbit-shift-y', '--orbit-back-x', '--orbit-back-y', '--tag-shift-x', '--tag-shift-y']
      .forEach((property) => heroVisual.style.setProperty(property, '0px'));
  };

  heroVisual.addEventListener('pointermove', (event) => {
    if (pointerFrame) {
      window.cancelAnimationFrame(pointerFrame);
    }
    pointerFrame = window.requestAnimationFrame(() => {
      const bounds = heroVisual.getBoundingClientRect();
      const x = (event.clientX - bounds.left) / bounds.width - 0.5;
      const y = (event.clientY - bounds.top) / bounds.height - 0.5;
      heroVisual.style.setProperty('--card-shift-x', `${Math.round(x * 12)}px`);
      heroVisual.style.setProperty('--card-shift-y', `${Math.round(y * 10)}px`);
      heroVisual.style.setProperty('--orbit-shift-x', `${Math.round(x * -12)}px`);
      heroVisual.style.setProperty('--orbit-shift-y', `${Math.round(y * -12)}px`);
      heroVisual.style.setProperty('--orbit-back-x', `${Math.round(x * 18)}px`);
      heroVisual.style.setProperty('--orbit-back-y', `${Math.round(y * 16)}px`);
      heroVisual.style.setProperty('--tag-shift-x', `${Math.round(x * 8)}px`);
      heroVisual.style.setProperty('--tag-shift-y', `${Math.round(y * 6)}px`);
      pointerFrame = 0;
    });
  });
  heroVisual.addEventListener('pointerleave', resetParallax);
}
