(() => {
  const burger = document.getElementById('bistroBurger');
  const nav = document.getElementById('bistroNav');
  if (burger && nav) {
    burger.addEventListener('click', () => nav.classList.toggle('open'));
  }

  // Menu Category Tabs
  document.querySelectorAll('.menu-tab').forEach((tab) => {
    tab.addEventListener('click', () => {
      document.querySelectorAll('.menu-tab').forEach((t) => t.classList.remove('active'));
      tab.classList.add('active');
      const cat = tab.dataset.cat;
      document.querySelectorAll('.dish-card').forEach((card) => {
        card.classList.toggle('hidden', cat !== 'all' && card.dataset.cat !== cat);
      });
    });
  });

  // Gallery Lightbox
  const lb = document.getElementById('bistroLightbox');
  const lbTitle = document.getElementById('lbTitle');
  const lbDesc = document.getElementById('lbDesc');
  const lbClose = document.getElementById('lbClose');
  document.querySelectorAll('.gal-item').forEach((item) => {
    item.addEventListener('click', () => {
      lbTitle.textContent = item.dataset.title || 'Dish Preview';
      lbDesc.textContent = item.dataset.desc || '';
      lb.classList.add('open');
    });
  });
  if (lbClose && lb) {
    lbClose.addEventListener('click', () => lb.classList.remove('open'));
    lb.addEventListener('click', (e) => {
      if (e.target === lb) lb.classList.remove('open');
    });
  }

  // Table Reservation Form
  const form = document.getElementById('reserveForm');
  const msg = document.getElementById('reserveMsg');
  if (form && msg) {
    form.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('guestName').value.trim();
      const count = document.getElementById('guestCount').value;
      if (!name) {
        msg.textContent = 'Please enter your name to book a table.';
        return;
      }
      msg.textContent = `Preview only: no reservation was sent or stored for ${name} (${count} guests).`;
      form.reset();
    });
  }
})();
