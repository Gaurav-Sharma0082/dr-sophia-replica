document.addEventListener('DOMContentLoaded', function () {
  // Close the mobile drawer after a navigation link is selected.
  document.querySelectorAll('#mobileMenu a[href^="#"]').forEach(function (link) {
    link.addEventListener('click', function () {
      const drawer = document.getElementById('mobileMenu');
      const instance = bootstrap.Offcanvas.getInstance(drawer);
      if (instance) instance.hide();
    });
  });
  // Keep the services carousel on a calm, manual slide interval like the reference.
  const carousel = document.getElementById('servicesCarousel');
  if (carousel) {
    carousel.addEventListener('slid.bs.carousel', function () {
      const active = carousel.querySelector('.carousel-item.active');
      if (active) active.setAttribute('aria-live', 'polite');
    });
  }
});
