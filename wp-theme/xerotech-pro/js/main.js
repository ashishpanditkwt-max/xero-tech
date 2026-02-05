(function () {
  const sections = document.querySelectorAll('[data-parallax-speed]');
  const revealCards = document.querySelectorAll('[data-reveal]');
  const clickTriggers = document.querySelectorAll('[data-click-animate]');
  const popup = document.getElementById('offer-popup');
  const featherBurst = document.getElementById('feather-burst');

  function updateParallax() {
    const scrollY = window.scrollY;
    sections.forEach((section) => {
      const speed = parseFloat(section.dataset.parallaxSpeed || '0');
      section.style.transform = `translateY(${scrollY * speed * -0.12}px)`;
    });
  }

  const revealObserver = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('revealed');
        }
      });
    },
    { threshold: 0.2 }
  );

  revealCards.forEach((card, index) => {
    card.style.transitionDelay = `${index * 0.08}s`;
    revealObserver.observe(card);
  });

  function triggerFeather(button) {
    if (!featherBurst) {
      return;
    }

    const rect = button.getBoundingClientRect();
    featherBurst.style.left = `${rect.left + rect.width / 2}px`;
    featherBurst.style.top = `${rect.top + rect.height / 2 + window.scrollY}px`;
    featherBurst.classList.remove('active');

    window.requestAnimationFrame(() => {
      featherBurst.classList.add('active');
    });
  }

  clickTriggers.forEach((button) => {
    button.addEventListener('click', () => {
      const type = button.dataset.clickAnimate;
      if (type === 'popup' && popup) {
        popup.classList.add('show');
        setTimeout(() => popup.classList.remove('show'), 2800);
      }

      if (type === 'feather') {
        triggerFeather(button);
        button.animate(
          [
            { transform: 'scale(1)' },
            { transform: 'scale(1.06)' },
            { transform: 'scale(1)' }
          ],
          { duration: 360, easing: 'ease-out' }
        );
      }
    });
  });

  window.addEventListener('scroll', updateParallax, { passive: true });
  updateParallax();
})();
