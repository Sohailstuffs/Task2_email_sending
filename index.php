<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>HR Candidate Response Tool</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet"/>
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --ink: #1a1a2e;
      --paper: #f5f0e8;
      --cream: #ede8dc;
      --gold: #c8963e;
      --gold-light: #f0c97a;
      --green: #2d6a4f;
      --green-light: #52b788;
      --red: #9b2226;
      --red-light: #e63946;
      --shadow: rgba(26,26,46,0.12);
    }

    body {
      font-family: 'DM Sans', sans-serif;
      background: var(--paper);
      color: var(--ink);
      min-height: 100vh;
      background-image:
        radial-gradient(circle at 20% 20%, rgba(200,150,62,0.08) 0%, transparent 50%),
        radial-gradient(circle at 80% 80%, rgba(45,106,79,0.08) 0%, transparent 50%);
    }

    /* Header */
    header {
      background: var(--ink);
      color: var(--paper);
      padding: 2rem 2rem 1.5rem;
      position: relative;
      overflow: hidden;
    }
    header::before {
      content: '';
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: linear-gradient(135deg, rgba(200,150,62,0.15) 0%, transparent 60%);
      pointer-events: none;
    }
    header::after {
      content: '';
      position: absolute;
      bottom: 0; left: 0; right: 0;
      height: 3px;
      background: linear-gradient(90deg, var(--gold), var(--gold-light), var(--gold));
    }
    .header-inner {
      max-width: 720px;
      margin: 0 auto;
      position: relative;
    }
    .header-badge {
      display: inline-block;
      font-size: 0.68rem;
      font-weight: 500;
      letter-spacing: 0.18em;
      text-transform: uppercase;
      color: var(--gold);
      border: 1px solid rgba(200,150,62,0.4);
      padding: 0.25rem 0.75rem;
      border-radius: 2px;
      margin-bottom: 0.75rem;
    }
    header h1 {
      font-family: 'Playfair Display', serif;
      font-size: clamp(1.6rem, 4vw, 2.2rem);
      font-weight: 700;
      line-height: 1.2;
      margin-bottom: 0.4rem;
    }
    header p {
      font-size: 0.9rem;
      color: rgba(245,240,232,0.6);
      font-weight: 300;
    }

    /* Main layout */
    main {
      max-width: 720px;
      margin: 0 auto;
      padding: 2.5rem 1.5rem;
    }

    /* Flash messages */
    .flash {
      padding: 1rem 1.25rem;
      border-radius: 4px;
      margin-bottom: 1.5rem;
      font-size: 0.9rem;
      font-weight: 500;
      border-left: 4px solid;
      animation: slideIn 0.3s ease;
    }
    .flash.success { background: #d8f3dc; border-color: var(--green); color: var(--green); }
    .flash.error   { background: #fde8e8; border-color: var(--red-light); color: var(--red); }
    @keyframes slideIn { from { opacity:0; transform:translateY(-8px); } to { opacity:1; transform:translateY(0); } }

    /* Card */
    .card {
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 24px var(--shadow), 0 1px 4px rgba(26,26,46,0.06);
      overflow: hidden;
    }
    .card-header {
      background: var(--cream);
      padding: 1.25rem 1.75rem;
      border-bottom: 1px solid rgba(26,26,46,0.08);
      display: flex;
      align-items: center;
      gap: 0.6rem;
    }
    .card-header-icon {
      width: 32px; height: 32px;
      background: var(--ink);
      border-radius: 6px;
      display: flex; align-items: center; justify-content: center;
      color: var(--gold);
      font-size: 1rem;
    }
    .card-header h2 {
      font-family: 'Playfair Display', serif;
      font-size: 1.1rem;
      font-weight: 600;
    }
    .card-body { padding: 1.75rem; }

    /* Status selector */
    .status-row {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin-bottom: 1.75rem;
    }
    .status-label {
      display: block;
      cursor: pointer;
      position: relative;
    }
    .status-label input[type="radio"] { position: absolute; opacity: 0; }
    .status-box {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 0.5rem;
      padding: 1.1rem 1rem;
      border-radius: 6px;
      border: 2px solid rgba(26,26,46,0.12);
      background: #fafafa;
      transition: all 0.2s ease;
    }
    .status-label input:checked + .status-box {
      border-color: currentColor;
    }
    .status-label.selected-opt .status-box { color: var(--green); }
    .status-label.rejected-opt .status-box { color: var(--red); }
    .status-label.selected-opt input:checked + .status-box {
      background: #edfaf0;
      border-color: var(--green);
      box-shadow: 0 0 0 4px rgba(45,106,79,0.08);
    }
    .status-label.rejected-opt input:checked + .status-box {
      background: #fff0f0;
      border-color: var(--red-light);
      box-shadow: 0 0 0 4px rgba(155,34,38,0.08);
    }
    .status-box svg { width: 28px; height: 28px; }
    .status-box .status-title {
      font-weight: 600;
      font-size: 0.95rem;
      color: var(--ink);
    }
    .status-box .status-desc {
      font-size: 0.75rem;
      color: #888;
      text-align: center;
    }

    /* Form fields */
    .field-group {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin-bottom: 1rem;
    }
    .field { margin-bottom: 1rem; }
    .field label {
      display: block;
      font-size: 0.78rem;
      font-weight: 500;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: #666;
      margin-bottom: 0.4rem;
    }
    .field label span { color: var(--red-light); margin-left: 2px; }
    .field input {
      width: 100%;
      padding: 0.7rem 0.9rem;
      border: 1.5px solid rgba(26,26,46,0.15);
      border-radius: 5px;
      font-family: 'DM Sans', sans-serif;
      font-size: 0.93rem;
      color: var(--ink);
      background: #fff;
      transition: border-color 0.18s, box-shadow 0.18s;
      outline: none;
    }
    .field input:focus {
      border-color: var(--gold);
      box-shadow: 0 0 0 3px rgba(200,150,62,0.12);
    }
    .field input.error-field { border-color: var(--red-light); }

    /* Actions */
    .actions {
      display: flex;
      gap: 0.75rem;
      margin-top: 1.5rem;
      flex-wrap: wrap;
    }
    .btn {
      font-family: 'DM Sans', sans-serif;
      font-size: 0.88rem;
      font-weight: 500;
      padding: 0.7rem 1.4rem;
      border-radius: 5px;
      border: none;
      cursor: pointer;
      transition: all 0.18s ease;
      letter-spacing: 0.02em;
      display: inline-flex;
      align-items: center;
      gap: 0.45rem;
    }
    .btn-primary {
      background: var(--ink);
      color: var(--gold);
      flex: 1;
      justify-content: center;
    }
    .btn-primary:hover { background: #2d2d4a; transform: translateY(-1px); box-shadow: 0 4px 12px var(--shadow); }
    .btn-ghost {
      background: transparent;
      color: #666;
      border: 1.5px solid rgba(26,26,46,0.15);
    }
    .btn-ghost:hover { border-color: var(--ink); color: var(--ink); }

    /* Preview modal */
    .modal-backdrop {
      display: none;
      position: fixed;
      inset: 0;
      background: rgba(26,26,46,0.55);
      backdrop-filter: blur(4px);
      z-index: 100;
      align-items: center;
      justify-content: center;
      padding: 1rem;
    }
    .modal-backdrop.active { display: flex; }
    .modal {
      background: #fff;
      border-radius: 10px;
      width: 100%;
      max-width: 560px;
      max-height: 90vh;
      overflow-y: auto;
      box-shadow: 0 20px 60px rgba(26,26,46,0.3);
      animation: modalIn 0.22s ease;
    }
    @keyframes modalIn { from { opacity:0; transform:scale(0.96) translateY(10px); } to { opacity:1; transform:scale(1) translateY(0); } }
    .modal-head {
      padding: 1.25rem 1.5rem;
      border-bottom: 1px solid rgba(26,26,46,0.08);
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .modal-head h3 { font-family: 'Playfair Display', serif; font-size: 1.05rem; }
    .modal-close {
      width: 30px; height: 30px;
      display: flex; align-items: center; justify-content: center;
      border-radius: 50%;
      border: none;
      background: var(--cream);
      color: #666;
      cursor: pointer;
      font-size: 1.1rem;
      transition: background 0.15s;
    }
    .modal-close:hover { background: #e0e0e0; }
    .modal-body { padding: 1.5rem; }
    .preview-meta {
      background: var(--cream);
      border-radius: 5px;
      padding: 0.9rem 1.1rem;
      margin-bottom: 1.1rem;
      font-size: 0.83rem;
    }
    .preview-meta div { margin-bottom: 0.3rem; }
    .preview-meta div:last-child { margin-bottom: 0; }
    .preview-meta strong { color: var(--ink); font-weight: 600; }
    .preview-badge {
      display: inline-block;
      padding: 0.2rem 0.6rem;
      border-radius: 3px;
      font-size: 0.75rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.05em;
    }
    .badge-selected { background: #edfaf0; color: var(--green); }
    .badge-rejected { background: #fff0f0; color: var(--red); }
    .preview-email {
      background: var(--paper);
      border-radius: 5px;
      padding: 1.1rem 1.25rem;
      font-size: 0.88rem;
      line-height: 1.7;
      white-space: pre-wrap;
      font-family: 'DM Sans', sans-serif;
      border-left: 3px solid var(--gold);
    }
    .modal-foot {
      padding: 1.1rem 1.5rem;
      border-top: 1px solid rgba(26,26,46,0.08);
      display: flex;
      gap: 0.75rem;
      justify-content: flex-end;
    }

    /* Divider */
    .divider {
      border: none;
      border-top: 1px solid rgba(26,26,46,0.08);
      margin: 0 0 1.5rem;
    }

    /* Footer */
    footer {
      text-align: center;
      padding: 2rem 1.5rem;
      font-size: 0.78rem;
      color: #aaa;
    }

    /* Mobile */
    @media (max-width: 520px) {
      .field-group { grid-template-columns: 1fr; }
      .status-row { grid-template-columns: 1fr; }
      .actions { flex-direction: column; }
      .btn-primary { flex: none; }
    }
  </style>
</head>
<body>

<header>
  <div class="header-inner">
    <div class="header-badge">HR Portal</div>
    <h1>Candidate Response Tool</h1>
    <p>Compose & send professional candidate status emails in seconds</p>
  </div>
</header>

<main>



  <div class="card">
    <div class="card-header">
      <div class="card-header-icon">✉</div>
      <h2>New Candidate Email</h2>
    </div>
    <div class="card-body">
      <form id="hrForm" method="POST" action="send_email.php" novalidate>

        <!-- Status -->
        <div class="status-row">
          <label class="status-label selected-opt">
            <input type="radio" name="status" value="selected" checked />
            <div class="status-box">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
              </svg>
              <span class="status-title">Selected</span>
              <span class="status-desc">Offer acceptance email</span>
            </div>
          </label>
          <label class="status-label rejected-opt">
            <input type="radio" name="status" value="rejected" />
            <div class="status-box">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
              </svg>
              <span class="status-title">Rejected</span>
              <span class="status-desc">Polite decline email</span>
            </div>
          </label>
        </div>

        <hr class="divider"/>

        <!-- Fields -->
        <div class="field-group">
          <div class="field">
            <label>Candidate Name <span>*</span></label>
            <input type="text" name="candidate_name" id="candidate_name" placeholder="e.g. Priya Sharma" autocomplete="off"/>
          </div>
          <div class="field">
            <label>Position Applied <span>*</span></label>
            <input type="text" name="position" id="position" placeholder="e.g. Product Designer" autocomplete="off"/>
          </div>
        </div>
        <div class="field">
          <label>Candidate Email <span>*</span></label>
          <input type="email" name="candidate_email" id="candidate_email" placeholder="e.g. priya@example.com" autocomplete="off"/>
        </div>

        <!-- Actions -->
        <div class="actions">
          <button type="button" class="btn btn-ghost" onclick="resetForm()">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 .49-5"/></svg>
            Reset
          </button>
          <button type="button" class="btn btn-primary" onclick="previewEmail()">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
            Preview & Send
          </button>
        </div>

      </form>
    </div>
  </div>
</main>

<!-- Preview Modal -->
<div class="modal-backdrop" id="modalBackdrop">
  <div class="modal" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-head">
      <h3 id="modalTitle">Email Preview</h3>
      <button class="modal-close" onclick="closeModal()" aria-label="Close">✕</button>
    </div>
    <div class="modal-body">
      <div class="preview-meta" id="previewMeta"></div>
      <div class="preview-email" id="previewBody"></div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-ghost" onclick="closeModal()">Edit</button>
      <button class="btn btn-primary" onclick="submitForm()">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        Send Email
      </button>
    </div>
  </div>
</div>

<footer>HR Candidate Response Tool &mdash; Internal Use Only</footer>

<script>
  const templates = {
    selected: `Dear {name},

We are pleased to inform you that you have been selected for the position of {position}.

Our team was truly impressed by your qualifications and we believe you will be a great addition to our organization.

Please reply to this email to confirm your acceptance, and our team will follow up with onboarding details.

We look forward to welcoming you aboard!

Best regards,
HR Team`,
    rejected: `Dear {name},

Thank you sincerely for taking the time to apply for the position of {position} and for your interest in joining our team.

After careful consideration, we regret to inform you that we have decided to move forward with other candidates whose experience more closely aligns with our current needs.

We encourage you to apply for future openings that match your skills and experience. We will keep your application on file for consideration.

We wish you the very best in your job search.

Best regards,
HR Team`
  };

  function getFormData() {
    return {
      name: document.getElementById('candidate_name').value.trim(),
      email: document.getElementById('candidate_email').value.trim(),
      position: document.getElementById('position').value.trim(),
      status: document.querySelector('input[name="status"]:checked').value
    };
  }

  function validate(data) {
    let valid = true;
    ['candidate_name','position','candidate_email'].forEach(id => {
      document.getElementById(id).classList.remove('error-field');
    });
    if (!data.name) { document.getElementById('candidate_name').classList.add('error-field'); valid = false; }
    if (!data.position) { document.getElementById('position').classList.add('error-field'); valid = false; }
    if (!data.email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.email)) {
      document.getElementById('candidate_email').classList.add('error-field'); valid = false;
    }
    return valid;
  }

  function previewEmail() {
    const d = getFormData();
    if (!validate(d)) {
      alert('Please fill in all required fields correctly.');
      return;
    }
    const body = templates[d.status]
      .replace(/{name}/g, d.name)
      .replace(/{position}/g, d.position);

    const badgeClass = d.status === 'selected' ? 'badge-selected' : 'badge-rejected';
    const badgeText = d.status === 'selected' ? '✓ Selected' : '✗ Rejected';

    document.getElementById('previewMeta').innerHTML = `
      <div><strong>To:</strong> ${escHtml(d.name)} &lt;${escHtml(d.email)}&gt;</div>
      <div><strong>Position:</strong> ${escHtml(d.position)}</div>
      <div><strong>Status:</strong> <span class="preview-badge ${badgeClass}">${badgeText}</span></div>
      <div><strong>Subject:</strong> ${d.status === 'selected' ? 'Congratulations! Job Offer — ' : 'Application Update — '}${escHtml(d.position)}</div>
    `;
    document.getElementById('previewBody').textContent = body;
    document.getElementById('modalBackdrop').classList.add('active');
  }

  function closeModal() {
    document.getElementById('modalBackdrop').classList.remove('active');
  }

  function submitForm() {
    document.getElementById('hrForm').submit();
  }

  function resetForm() {
    document.getElementById('candidate_name').value = '';
    document.getElementById('position').value = '';
    document.getElementById('candidate_email').value = '';
    document.querySelector('input[name="status"][value="selected"]').checked = true;
    ['candidate_name','position','candidate_email'].forEach(id =>
      document.getElementById(id).classList.remove('error-field'));
  }

  function escHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;');
  }

  // Close modal on backdrop click
  document.getElementById('modalBackdrop').addEventListener('click', function(e) {
    if (e.target === this) closeModal();
  });

  // Escape key closes modal
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
</body>
</html>