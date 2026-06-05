// Modal toggle
function toggleModal(id) {
  const modal = document.getElementById(id);
  if (!modal) return;
  modal.classList.toggle('open');
  document.body.classList.toggle('modal-active');
}

// Close modal on overlay click
document.addEventListener('click', (e) => {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('open');
    document.body.classList.remove('modal-active');
  }
});

// Mobile navbar toggle
const navToggle = document.getElementById('navToggle');
const navLinks  = document.getElementById('navLinks');
if (navToggle && navLinks) {
  navToggle.addEventListener('click', () => {
    navLinks.classList.toggle('open');
    navToggle.classList.toggle('open');
  });
}

// Auto-hide alerts
document.querySelectorAll('.alert').forEach(el => {
  setTimeout(() => el.style.opacity = '0', 4000);
  setTimeout(() => el.remove(), 4500);
});

// Live search for member grid (client-side fallback)
const inputSearch = document.querySelector('.input-search');
if (inputSearch) {
  inputSearch.addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.member-card').forEach(card => {
      const teks = card.textContent.toLowerCase();
      card.style.display = teks.includes(q) ? '' : 'none';
    });
  });
}
