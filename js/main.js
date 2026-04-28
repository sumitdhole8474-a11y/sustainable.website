// =======================================
// SUSTAINABLE EARTH - Main JavaScript
// =======================================

document.addEventListener('DOMContentLoaded', () => {
  initCursor();
  initNavbar();
  initParticles();
  initScrollProgress();
  initReveal();
  initBackToTop();
  initStats();
  initGallery();
  initFormValidation();
  initHamburger();
  initTiltCards();
});

// ─── CUSTOM CURSOR ───────────────────────────────
function initCursor() {
  const cursor = document.querySelector('.cursor');
  const ring = document.querySelector('.cursor-ring');
  if (!cursor || !ring) return;
  let mouseX = 0, mouseY = 0, ringX = 0, ringY = 0;
  document.addEventListener('mousemove', e => {
    mouseX = e.clientX; mouseY = e.clientY;
    cursor.style.left = mouseX - 6 + 'px';
    cursor.style.top = mouseY - 6 + 'px';
  });
  function animateRing() {
    ringX += (mouseX - ringX - 20) * 0.15;
    ringY += (mouseY - ringY - 20) * 0.15;
    ring.style.left = ringX + 'px';
    ring.style.top = ringY + 'px';
    requestAnimationFrame(animateRing);
  }
  animateRing();
  document.querySelectorAll('a, button, .gallery-item, .issue-card, .solution-card').forEach(el => {
    el.addEventListener('mouseenter', () => {
      cursor.style.transform = 'scale(2)';
      ring.style.transform = 'scale(1.5)';
      ring.style.borderColor = 'var(--gold)';
    });
    el.addEventListener('mouseleave', () => {
      cursor.style.transform = 'scale(1)';
      ring.style.transform = 'scale(1)';
      ring.style.borderColor = 'var(--lime)';
    });
  });
}

// ─── NAVBAR ──────────────────────────────────────
function initNavbar() {
  const nav = document.querySelector('nav');
  if (!nav) return;
  window.addEventListener('scroll', () => {
    nav.classList.toggle('scrolled', window.scrollY > 50);
  });
}

// ─── HAMBURGER MENU ──────────────────────────────
function initHamburger() {
  const hamburger = document.querySelector('.hamburger');
  const navLinks = document.querySelector('.nav-links');
  if (!hamburger || !navLinks) return;
  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('open');
    hamburger.querySelectorAll('span').forEach((s, i) => {
      if (navLinks.classList.contains('open')) {
        if (i === 0) s.style.transform = 'rotate(45deg) translate(5px, 5px)';
        if (i === 1) s.style.opacity = '0';
        if (i === 2) s.style.transform = 'rotate(-45deg) translate(5px, -5px)';
      } else {
        s.style.transform = '';
        s.style.opacity = '';
      }
    });
  });
  navLinks.querySelectorAll('a').forEach(a => {
    a.addEventListener('click', () => {
      navLinks.classList.remove('open');
      hamburger.querySelectorAll('span').forEach(s => { s.style.transform = ''; s.style.opacity = ''; });
    });
  });
}

// ─── PARTICLES CANVAS ────────────────────────────
function initParticles() {
  const canvas = document.getElementById('particles-canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');
  let particles = [];
  function resize() {
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
  }
  resize();
  window.addEventListener('resize', resize);
  class Particle {
    constructor() { this.reset(); }
    reset() {
      this.x = Math.random() * canvas.width;
      this.y = Math.random() * canvas.height;
      this.size = Math.random() * 2 + 0.5;
      this.speedX = (Math.random() - 0.5) * 0.5;
      this.speedY = -Math.random() * 0.5 - 0.2;
      this.opacity = Math.random() * 0.6 + 0.2;
      this.color = Math.random() > 0.5 ? '#4ade80' : '#a3e635';
    }
    update() {
      this.x += this.speedX;
      this.y += this.speedY;
      if (this.y < -5) this.reset();
    }
    draw() {
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.size, 0, Math.PI * 2);
      ctx.fillStyle = this.color;
      ctx.globalAlpha = this.opacity;
      ctx.fill();
    }
  }
  for (let i = 0; i < 120; i++) particles.push(new Particle());
  function drawConnections() {
    for (let i = 0; i < particles.length; i++) {
      for (let j = i + 1; j < particles.length; j++) {
        const dx = particles[i].x - particles[j].x;
        const dy = particles[i].y - particles[j].y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < 100) {
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          ctx.strokeStyle = '#4ade80';
          ctx.globalAlpha = (1 - dist / 100) * 0.15;
          ctx.lineWidth = 0.5;
          ctx.stroke();
        }
      }
    }
  }
  function animate() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach(p => { p.update(); p.draw(); });
    drawConnections();
    ctx.globalAlpha = 1;
    requestAnimationFrame(animate);
  }
  animate();
}

// ─── SCROLL PROGRESS ─────────────────────────────
function initScrollProgress() {
  const bar = document.querySelector('.progress-bar');
  if (!bar) return;
  window.addEventListener('scroll', () => {
    const scrolled = window.scrollY;
    const maxScroll = document.documentElement.scrollHeight - window.innerHeight;
    bar.style.width = (scrolled / maxScroll * 100) + '%';
  });
}

// ─── REVEAL ON SCROLL ────────────────────────────
function initReveal() {
  const items = document.querySelectorAll('.reveal');
  if (!items.length) return;
  const observer = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
      if (entry.isIntersecting) {
        setTimeout(() => entry.target.classList.add('visible'), entry.target.dataset.delay || 0);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });
  items.forEach(item => observer.observe(item));
}

// ─── BACK TO TOP ─────────────────────────────────
function initBackToTop() {
  const btn = document.querySelector('.back-to-top');
  if (!btn) return;
  window.addEventListener('scroll', () => {
    btn.classList.toggle('visible', window.scrollY > 400);
  });
  btn.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

// ─── STATS COUNTER ────────────────────────────────
function initStats() {
  const stats = document.querySelectorAll('.stat-number[data-target]');
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        const target = parseFloat(el.dataset.target);
        const suffix = el.dataset.suffix || '';
        const prefix = el.dataset.prefix || '';
        const duration = 2000;
        const start = Date.now();
        function update() {
          const elapsed = Date.now() - start;
          const progress = Math.min(elapsed / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3);
          const value = target * eased;
          el.textContent = prefix + (Number.isInteger(target) ? Math.floor(value) : value.toFixed(1)) + suffix;
          if (progress < 1) requestAnimationFrame(update);
        }
        update();
        observer.unobserve(el);
      }
    });
  }, { threshold: 0.5 });
  stats.forEach(s => observer.observe(s));
}

// ─── GALLERY FILTER ───────────────────────────────
function initGallery() {
  const filterBtns = document.querySelectorAll('.filter-btn');
  const items = document.querySelectorAll('.gallery-item');
  filterBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      filterBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      const filter = btn.dataset.filter;
      items.forEach(item => {
        const cat = item.dataset.category;
        const show = filter === 'all' || cat === filter;
        item.style.opacity = show ? '1' : '0.2';
        item.style.transform = show ? '' : 'scale(0.9)';
        item.style.transition = 'all 0.4s ease';
      });
    });
  });
}

// ─── FORM VALIDATION ─────────────────────────────
function initFormValidation() {
  const form = document.getElementById('contact-form');
  if (!form) return;

  const rules = {
    name: { required: true, minLen: 2, pattern: /^[A-Za-z\s]+$/, msg: 'Please enter a valid full name (letters only, min 2 chars).' },
    email: { required: true, pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/, msg: 'Please enter a valid email address.' },
    phone: { required: false, pattern: /^[\+]?[\d\s\-\(\)]{7,15}$/, msg: 'Please enter a valid phone number.' },
    topic: { required: true, msg: 'Please select a topic.' },
    message: { required: true, minLen: 20, msg: 'Message must be at least 20 characters.' },
    privacy: { required: true, msg: 'You must agree to the privacy policy.' }
  };

  function validateField(name) {
    const field = form.elements[name];
    if (!field) return true;
    const rule = rules[name];
    if (!rule) return true;
    let valid = true;
    let msg = '';

    if (rule.required && (name === 'privacy' ? !field.checked : !field.value.trim())) {
      valid = false; msg = 'This field is required.';
    } else if (field.value && rule.pattern && !rule.pattern.test(field.value.trim())) {
      valid = false; msg = rule.msg;
    } else if (field.value && rule.minLen && field.value.trim().length < rule.minLen) {
      valid = false; msg = rule.msg;
    }

    const el = name === 'privacy' ? field.parentElement : field;
    const errEl = document.getElementById('err-' + name);
    if (name !== 'privacy') {
      el.classList.toggle('error', !valid);
      el.classList.toggle('success-field', valid && field.value.trim());
    }
    if (errEl) {
      errEl.textContent = msg;
      errEl.classList.toggle('show', !valid && msg);
    }
    return valid;
  }

  // Live validation
  Object.keys(rules).forEach(name => {
    const field = form.elements[name];
    if (!field) return;
    field.addEventListener('input', () => validateField(name));
    field.addEventListener('blur', () => validateField(name));
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    let allValid = true;
    Object.keys(rules).forEach(name => { if (!validateField(name)) allValid = false; });
    if (!allValid) return;

    const btn = form.querySelector('button[type="submit"]');
    const successMsg = document.getElementById('form-success');
    btn.disabled = true;
    btn.innerHTML = '<span class="loading-dots">Sending</span>';

    // Simulate sending to PHP backend
    const formData = new FormData(form);
    try {
      const response = await fetch('php/contact.php', {
        method: 'POST',
        body: formData
      });
      const result = await response.json();
      if (result.success) {
        form.reset();
        if (successMsg) { successMsg.classList.add('show'); setTimeout(() => successMsg.classList.remove('show'), 6000); }
      } else {
        alert(result.message || 'Error sending message.');
      }
    } catch (err) {
      // Fallback for demo (no backend)
      if (successMsg) { successMsg.classList.add('show'); setTimeout(() => successMsg.classList.remove('show'), 6000); }
      form.reset();
    }
    btn.disabled = false;
    btn.innerHTML = '🌿 Send Message';
  });
}

// ─── TILT CARDS ───────────────────────────────────
function initTiltCards() {
  document.querySelectorAll('.issue-card, .solution-card').forEach(card => {
    card.addEventListener('mousemove', (e) => {
      const rect = card.getBoundingClientRect();
      const x = e.clientX - rect.left - rect.width / 2;
      const y = e.clientY - rect.top - rect.height / 2;
      const rotateX = (-y / rect.height * 8).toFixed(2);
      const rotateY = (x / rect.width * 8).toFixed(2);
      card.style.transform = `translateY(-8px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
    });
    card.addEventListener('mouseleave', () => {
      card.style.transform = '';
    });
  });
}

// ─── SMOOTH PAGE TRANSITIONS ─────────────────────
document.querySelectorAll('a[href^="#"]').forEach(a => {
  a.addEventListener('click', e => {
    const target = document.querySelector(a.getAttribute('href'));
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
  });
});
