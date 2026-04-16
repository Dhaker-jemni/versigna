/* ============================================================
   IDENTIGUARD — Main JavaScript
   Scroll animations, navbar, mobile menu, form validation
   ============================================================ */

document.addEventListener('DOMContentLoaded', () => {

  /* ---------- Navbar scroll effect ---------- */
  const navbar = document.querySelector('.navbar');
  if (navbar) {
    window.addEventListener('scroll', () => {
      navbar.classList.toggle('scrolled', window.scrollY > 40);
    });
  }

  /* ---------- Mobile navigation toggle ---------- */
  const navToggle = document.querySelector('.nav-toggle');
  const navLinks  = document.querySelector('.nav-links');
  if (navToggle && navLinks) {
    navToggle.addEventListener('click', () => {
      navLinks.classList.toggle('open');
      navToggle.classList.toggle('active');
    });
    // Close menu when clicking a link
    navLinks.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        navLinks.classList.remove('open');
        navToggle.classList.remove('active');
      });
    });
  }

  /* ---------- Scroll reveal animations ---------- */
  const revealElements = document.querySelectorAll('.reveal');
  if (revealElements.length) {
    const revealObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add('visible');
          revealObserver.unobserve(entry.target);
        }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });
    revealElements.forEach(el => revealObserver.observe(el));
  }

  /* ---------- Animated counter (for stats) ---------- */
  const counters = document.querySelectorAll('[data-count]');
  if (counters.length) {
    const counterObserver = new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          const el = entry.target;
          const target = parseInt(el.dataset.count);
          const suffix = el.dataset.suffix || '';
          const duration = 2000;
          const start = performance.now();
          const tick = (now) => {
            const elapsed = now - start;
            const progress = Math.min(elapsed / duration, 1);
            // easeOutExpo
            const easedProgress = 1 - Math.pow(2, -10 * progress);
            el.textContent = Math.floor(target * easedProgress).toLocaleString() + suffix;
            if (progress < 1) requestAnimationFrame(tick);
          };
          requestAnimationFrame(tick);
          counterObserver.unobserve(el);
        }
      });
    }, { threshold: 0.3 });
    counters.forEach(el => counterObserver.observe(el));
  }

  /* ---------- Smooth scroll for anchor links ---------- */
  document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', (e) => {
      const target = document.querySelector(anchor.getAttribute('href'));
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  /* ---------- Contact form validation ---------- */
  const contactForm = document.getElementById('contactForm');
  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      const inputs = this.querySelectorAll('[required]');
      let valid = true;

      inputs.forEach(input => {
        removeError(input);
        if (!input.value.trim()) {
          showError(input, 'Ce champ est requis.');
          valid = false;
        } else if (input.type === 'email' && !isValidEmail(input.value)) {
          showError(input, 'Veuillez entrer un email valide.');
          valid = false;
        }
      });

      if (!valid) {
        e.preventDefault();
      }
    });
  }

  function isValidEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  function showError(input, message) {
    input.style.borderColor = 'var(--accent-red)';
    const err = document.createElement('span');
    err.className = 'field-error';
    err.style.cssText = 'color: var(--accent-red); font-size: .78rem; margin-top: 4px; display: block;';
    err.textContent = message;
    input.parentElement.appendChild(err);
  }

  function removeError(input) {
    input.style.borderColor = '';
    const existing = input.parentElement.querySelector('.field-error');
    if (existing) existing.remove();
  }

  /* ---------- Particle effect on hero (lightweight) ---------- */
  const heroSection = document.querySelector('.hero-bg');
  if (heroSection) {
    createParticles(heroSection, 30);
  }

  function createParticles(container, count) {
    for (let i = 0; i < count; i++) {
      const particle = document.createElement('div');
      const size = Math.random() * 3 + 1;
      particle.style.cssText = `
        position: absolute;
        width: ${size}px;
        height: ${size}px;
        background: rgba(59, 130, 246, ${Math.random() * 0.4 + 0.1});
        border-radius: 50%;
        top: ${Math.random() * 100}%;
        left: ${Math.random() * 100}%;
        animation: particleFloat ${Math.random() * 6 + 6}s ease-in-out infinite alternate;
        animation-delay: ${Math.random() * -6}s;
        pointer-events: none;
      `;
      container.appendChild(particle);
    }

    // Inject keyframes once
    if (!document.getElementById('particleKeyframes')) {
      const style = document.createElement('style');
      style.id = 'particleKeyframes';
      style.textContent = `
        @keyframes particleFloat {
          0%   { transform: translate(0, 0) scale(1); opacity: .3; }
          50%  { opacity: .8; }
          100% { transform: translate(${Math.random() > .5 ? '' : '-'}${Math.random() * 50 + 20}px, ${Math.random() > .5 ? '' : '-'}${Math.random() * 50 + 20}px) scale(${Math.random() * .5 + .8}); opacity: .3; }
        }
      `;
      document.head.appendChild(style);
    }
  }

  /* ---------- Active nav link based on current page ---------- */
  const currentPage = new URLSearchParams(window.location.search).get('page') || 'home';
  document.querySelectorAll('.nav-links a').forEach(link => {
    const href = link.getAttribute('href');
    if (href && href.includes('page=' + currentPage)) {
      link.classList.add('active');
    } else if (currentPage === 'home' && (href === 'index.php' || href === '?page=home' || href === './')) {
      link.classList.add('active');
    }
  });

});
