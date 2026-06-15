/* ── Supabase config ── */
const SUPABASE_URL = 'https://zhhouauotzmxhlwthrcn.supabase.co';
const SUPABASE_ANON_KEY = 'eyJhbGciOiJIUzI1NiIsInR5cCI6IkpXVCJ9.eyJpc3MiOiJzdXBhYmFzZSIsInJlZiI6InpoaG91YXVvdHpteGhsd3RocmNuIiwicm9sZSI6ImFub24iLCJpYXQiOjE3ODEzNzkxNzcsImV4cCI6MjA5Njk1NTE3N30.jp4tQNcjqYKGUANAKnM6p0VmZU5kzrLmREbnBnCaLeU';

const { createClient } = window.supabase;
const db = createClient(SUPABASE_URL, SUPABASE_ANON_KEY);

/* ── Bootstrap modal instance ── */
let bsModal;

document.addEventListener('DOMContentLoaded', () => {
  bsModal = new bootstrap.Modal(document.getElementById('participationModal'));

  /* Open modal on every "Participez" button */
  document.querySelectorAll('.btn-open-modal').forEach(btn => {
    btn.addEventListener('click', openModal);
  });

  /* Radio button toggle */
  document.querySelectorAll('.radio-label').forEach(label => {
    label.addEventListener('click', () => {
      document.querySelectorAll('.radio-label').forEach(l => l.classList.remove('selected'));
      label.classList.add('selected');
      label.querySelector('input[type="radio"]').checked = true;
    });
  });

  /* Form submit */
  document.getElementById('participationForm').addEventListener('submit', handleSubmit);

  /* Reset modal when hidden */
  document.getElementById('participationModal').addEventListener('hidden.bs.modal', resetModal);
});

/* ── Open / reset ── */
function openModal() {
  resetModal();
  bsModal.show();
}

function resetModal() {
  const form = document.getElementById('participationForm');
  if (form) form.reset();
  document.querySelectorAll('.radio-label').forEach(l => l.classList.remove('selected'));
  hideError();
  document.getElementById('formView').style.display = 'block';
  document.getElementById('successView').style.display = 'none';
}

/* ── Error helpers ── */
function showError(msg) {
  const el = document.getElementById('errorMsg');
  el.textContent = msg;
  el.style.display = 'block';
}
function hideError() {
  const el = document.getElementById('errorMsg');
  if (el) el.style.display = 'none';
}

/* ── Form submit ── */
async function handleSubmit(e) {

  e.preventDefault();

  hideError();

  const form = e.target;

  const submitBtn = document.getElementById('submitBtn');

  submitBtn.disabled = true;
  submitBtn.textContent = 'Envoi en cours...';

  try {

    const response = await fetch('submit.php', {
      method: 'POST',
      body: new FormData(form)
    });

    const result = await response.json();

    submitBtn.disabled = false;
    submitBtn.textContent = 'Valider ma participation';

    if (!result.success) {
      showError(result.message);
      return;
    }

    document.getElementById('formView').style.display = 'none';
    document.getElementById('successView').style.display = 'flex';

  } catch (error) {

    submitBtn.disabled = false;
    submitBtn.textContent = 'Valider ma participation';

    showError('Erreur de connexion au serveur.');
  }
}