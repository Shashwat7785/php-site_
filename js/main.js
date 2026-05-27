/* ============================================================
   Sukrida – main.js
   ============================================================ */

/* --- Navbar scroll effect --- */
const navbar = document.querySelector('.navbar-custom');
if (navbar) {
  window.addEventListener('scroll', () => {
    navbar.classList.toggle('scrolled', window.scrollY > 40);
  });
}

/* --- Active nav link --- */
(function () {
  const links = document.querySelectorAll('.nav-link-custom');
  const current = window.location.pathname.split('/').pop() || 'index.php';
  links.forEach(link => {
    const href = link.getAttribute('href');
    if (href === current) link.classList.add('active');
  });
})();

/* --- Back to top --- */
const btt = document.getElementById('backToTop');
if (btt) {
  window.addEventListener('scroll', () => {
    btt.classList.toggle('visible', window.scrollY > 300);
  });
  btt.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
}

/* --- Counter animation --- */
function animateCounter(el) {
  const target = parseInt(el.dataset.target, 10);
  const duration = 1800;
  const step = target / (duration / 16);
  let current = 0;
  const timer = setInterval(() => {
    current += step;
    if (current >= target) { current = target; clearInterval(timer); }
    el.textContent = Math.floor(current).toLocaleString();
  }, 16);
}

const counters = document.querySelectorAll('.count-num');
if (counters.length) {
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        animateCounter(entry.target);
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.5 });
  counters.forEach(c => observer.observe(c));
}

/* --- FAQ accordion --- */
document.querySelectorAll('.faq-question').forEach(btn => {
  btn.addEventListener('click', () => {
    const answer = btn.nextElementSibling;
    const isOpen = btn.classList.contains('open');
    // close all
    document.querySelectorAll('.faq-question.open').forEach(q => {
      q.classList.remove('open');
      q.nextElementSibling.classList.remove('open');
    });
    if (!isOpen) {
      btn.classList.add('open');
      answer.classList.add('open');
    }
  });
});

/* --- Toast helper --- */
function showToast(message) {
  let toast = document.getElementById('toastMsg');
  if (!toast) {
    toast = document.createElement('div');
    toast.id = 'toastMsg';
    toast.className = 'toast-custom';
    toast.innerHTML = `
      <svg class="toast-icon" viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
      <span id="toastText"></span>`;
    document.body.appendChild(toast);
  }
  document.getElementById('toastText').textContent = message;
  toast.classList.add('show');
  setTimeout(() => toast.classList.remove('show'), 3500);
}

/* --- Contact form --- */
const contactForm = document.getElementById('contactForm');
if (contactForm) {
  const serverHandled = contactForm.dataset.serverHandled === 'true';
  if (!serverHandled) {
    contactForm.addEventListener('submit', e => {
      e.preventDefault();
      showToast('Thank you! Your message has been sent.');
      contactForm.reset();
    });
  }
}

/* --- Booking form steps --- */
const bookingSteps = document.querySelectorAll('.booking-step');
const stepDots = document.querySelectorAll('.step-dot');
const stepLines = document.querySelectorAll('.step-line');
let currentStep = 0;

function showStep(index) {
  bookingSteps.forEach((s, i) => s.style.display = i === index ? 'block' : 'none');
  stepDots.forEach((d, i) => {
    d.classList.remove('active', 'done');
    if (i < index) d.classList.add('done');
    else if (i === index) d.classList.add('active');
  });
  stepLines.forEach((l, i) => l.classList.toggle('done', i < index));
  currentStep = index;
}

document.querySelectorAll('.btn-next-step').forEach(btn => {
  btn.addEventListener('click', () => { if (currentStep < bookingSteps.length - 1) showStep(currentStep + 1); });
});
document.querySelectorAll('.btn-prev-step').forEach(btn => {
  btn.addEventListener('click', () => { if (currentStep > 0) showStep(currentStep - 1); });
});

if (bookingSteps.length) showStep(0);

/* --- Time slot picker --- */
document.querySelectorAll('.time-slot:not(.unavailable)').forEach(slot => {
  slot.addEventListener('click', () => {
    const parent = slot.closest('.time-slot-grid');
    parent.querySelectorAll('.time-slot').forEach(s => s.classList.remove('selected'));
    slot.classList.add('selected');
    const preferredTimeSlotInput = document.getElementById('preferredTimeSlot');
    if (preferredTimeSlotInput) preferredTimeSlotInput.value = slot.textContent.trim();
    const summaryTime = document.getElementById('summaryTime');
    if (summaryTime) summaryTime.textContent = slot.textContent.trim();
  });
});

/* --- Booking form submission --- */
const bookingForm = document.getElementById('bookingForm');
if (bookingForm) {
  const serverHandled = bookingForm.dataset.serverHandled === 'true';
  if (!serverHandled) {
    bookingForm.addEventListener('submit', e => {
      e.preventDefault();
      showToast('Booking confirmed! We will contact you shortly.');
      setTimeout(() => { window.location.href = 'index.php'; }, 2500);
    });
  }
}

/* --- Service select → summary update --- */
const serviceSelect = document.getElementById('serviceSelect');
const summaryService = document.getElementById('summaryService');
if (serviceSelect && summaryService) {
  serviceSelect.addEventListener('change', () => {
    summaryService.textContent = serviceSelect.options[serviceSelect.selectedIndex].text;
  });
}

/* --- Scroll reveal (simple IntersectionObserver fade-in) --- */
const reveals = document.querySelectorAll('.reveal');
if (reveals.length) {
  const revealObs = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('revealed');
        revealObs.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12 });
  reveals.forEach(el => revealObs.observe(el));
}
