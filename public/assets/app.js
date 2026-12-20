/**
 * QuickPOS client-side interactions:
 * 1. Accessible mobile navigation toggle (click, link close, Escape key)
 * 2. Pricing CTA pre-fill for the contact form message box
 * 3. Active navigation link highlight while scrolling
 */

const menuToggle = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('#primary-nav');

if (menuToggle && navLinks) {
  const closeMenu = () => {
    navLinks.classList.remove('open');
    menuToggle.setAttribute('aria-expanded', 'false');
  };

  menuToggle.addEventListener('click', () => {
    const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
    menuToggle.setAttribute('aria-expanded', String(!isExpanded));
    navLinks.classList.toggle('open');
  });

  navLinks.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', closeMenu);
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      closeMenu();
    }
  });
}

// Pre-fill contact message when a visitor clicks a specific pricing plan CTA.
const planButtons = document.querySelectorAll('.plan-cta[data-plan]');
const messageField = document.querySelector('#message');
const nameField = document.querySelector('#name');

if (planButtons.length > 0 && messageField) {
  planButtons.forEach((button) => {
    button.addEventListener('click', () => {
      const planName = button.getAttribute('data-plan');
      if (planName && messageField.value.trim() === '') {
        messageField.value = `Hi QuickPOS team, I am interested in the ${planName} plan. Please share more details.`;
      }
      if (nameField) {
        window.setTimeout(() => nameField.focus({ preventScroll: true }), 450);
      }
    });
  });
}

// Highlight active section link in the sticky header on scroll (exclude CTA button).
const trackedSections = document.querySelectorAll('main section[id]');
const headerSectionLinks = document.querySelectorAll('#primary-nav a[href^="#"]:not(.button)');

if (trackedSections.length > 0 && headerSectionLinks.length > 0 && 'IntersectionObserver' in window) {
  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (!entry.isIntersecting) return;
        const activeId = `#${entry.target.id}`;
        headerSectionLinks.forEach((link) => {
          link.classList.toggle('active', link.getAttribute('href') === activeId);
        });
      });
    },
    { rootMargin: '-40% 0px -50% 0px', threshold: 0 }
  );

  trackedSections.forEach((section) => observer.observe(section));
}
