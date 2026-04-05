// Mobile menu toggle
const menuBtn = document.getElementById('menuBtn');
const menu = document.getElementById('menu');
menuBtn.addEventListener('click', () => menu.classList.toggle('open'));

// Close menu when link clicked (mobile UX)
menu.querySelectorAll('a').forEach(a => a.addEventListener('click', () => {
  menu.classList.remove('open');
}));

// Render projects from PROJECTS (projects.js)
const grid = document.getElementById('projectsGrid');
if (grid && Array.isArray(window.PROJECTS ?? PROJECTS)) {
  (window.PROJECTS ?? PROJECTS).forEach(p => {
    const card = document.createElement('article');
    card.className = 'card reveal';
    card.innerHTML = `
      <div class="card__thumb"></div>
      <div class="card__body">
        <h3>${p.title}</h3>
        <p class="muted">${p.desc}</p>
        <div class="badges">${p.tech.map(t => `<span>${t}</span>`).join('')}</div>
        <p style="margin-top:10px"><a class="link" href="${p.link}" target="_blank" rel="noopener">Lihat</a></p>
      </div>`;
    grid.appendChild(card);
  });
}

// Simple scroll-reveal (IntersectionObserver)
const io = new IntersectionObserver((entries) => {
  entries.forEach(e => {
    if (e.isIntersecting) {
      e.target.classList.add('visible');
      io.unobserve(e.target);
    }
  });
}, { threshold: 0.15 });

document.querySelectorAll('.reveal').forEach(el => io.observe(el));

// Fake submit contact form
const form = document.getElementById('contactForm');
const msg = document.getElementById('formMsg');
if (form) {
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    msg.textContent = "Terima kasih! Pesan kamu sudah terkirim (simulasi).";
    form.reset();
  });
}
