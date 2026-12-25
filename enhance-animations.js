document.addEventListener('DOMContentLoaded', () => {
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });

  document.querySelectorAll('.animate-on-scroll').forEach((el) => observer.observe(el));

  setTimeout(() => {
    document.querySelectorAll('.animate-on-scroll').forEach((el) => {
      if (!el.classList.contains('is-visible')) {
        el.classList.add('is-visible');
      }
    });
  }, 400);

  document.querySelectorAll('img, .dimension-card, .transition-card, .logo-partner-card, .feature-step, .advantage-item, .footer-social-icons .social-icon, .btn, .nav-link, .dropdown-item').forEach((el) => {
    el.addEventListener('mouseenter', () => el.classList.add('hover-lift'));
    el.addEventListener('mouseleave', () => el.classList.remove('hover-lift'));
  });

  document.querySelectorAll('.dimension-card, .transition-card, .logo-partner-card, .product-showcase-card').forEach((card, index) => {
    card.classList.add('animate-scale-in');
    card.style.animationDelay = `${index * 70}ms`;
  });

  document.querySelectorAll('section, .page-hero, .masthead, .cta-banner, footer, .breadcrumb-wrapper').forEach((section, index) => {
    section.classList.add('animate-on-scroll');
    section.style.animationDelay = `${index * 40}ms`;
  });

  if (window.AOS) {
    window.AOS.init({
      once: false,
      mirror: true,
      offset: 100,
      duration: 800,
      easing: 'ease-out-cubic'
    });
    window.AOS.refresh();
  }
});
