/* ═══════════════════════════════════════════════
   SurgeIQ — main.js
   AJAX helpers, UI interactions, no-refresh ops
   ═══════════════════════════════════════════════ */
'use strict';

/* ─────────────────────────────────────────────
   CSRF helper — reads meta tag set in header.php
   ───────────────────────────────────────────── */
function getCsrf() {
  return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

/* ─────────────────────────────────────────────
   AJAX — GET  (returns parsed JSON to callback)
   ───────────────────────────────────────────── */
function ajaxGet(url, callback) {
  fetch(url, {
    headers: {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-Token': getCsrf(),
    }
  })
  .then(r => r.json())
  .then(callback)
  .catch(err => {
    console.error('AJAX GET error:', url, err);
    showToast('Request failed. Please try again.', 'error');
  });
}

/* ─────────────────────────────────────────────
   AJAX — POST (plain object body)
   ───────────────────────────────────────────── */
function ajaxPost(url, data, callback) {
  // Always inject CSRF into body
  const body = new URLSearchParams({ ...data, _csrf_token: getCsrf() });
  fetch(url, {
    method: 'POST',
    headers: {
      'Content-Type': 'application/x-www-form-urlencoded',
      'X-Requested-With': 'XMLHttpRequest',
    },
    body: body.toString()
  })
  .then(r => r.json())
  .then(callback)
  .catch(err => {
    console.error('AJAX POST error:', url, err);
    showToast('Request failed. Please try again.', 'error');
  });
}

/* ─────────────────────────────────────────────
   AJAX — POST with FormData (file/multipart support)
   ───────────────────────────────────────────── */
function ajaxPostForm(url, formData, callback) {
  // Inject CSRF token into FormData
  formData.set('_csrf_token', getCsrf());
  fetch(url, {
    method: 'POST',
    headers: { 'X-Requested-With': 'XMLHttpRequest' },
    body: formData,
  })
  .then(async r => {
    const text = await r.text();
    try { return JSON.parse(text); }
    catch(e) { console.error('Non-JSON response:', text); return { success: false, message: 'Server error.' }; }
  })
  .then(callback)
  .catch(err => {
    console.error('AJAX POST FORM error:', url, err);
    showToast('Request failed. Please try again.', 'error');
  });
}

/* ─────────────────────────────────────────────
   TOAST notifications
   ───────────────────────────────────────────── */
function showToast(message, type = 'info', duration = 3200) {
  const icons = { success: '✅', error: '❌', info: 'ℹ️', warning: '⚠️' };
  const container = document.getElementById('toast-container');
  if (!container) return;

  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `<span>${icons[type] || 'ℹ️'}</span><span>${message}</span>`;
  container.appendChild(toast);

  setTimeout(() => {
    toast.style.transition = 'all .3s ease';
    toast.style.opacity    = '0';
    toast.style.transform  = 'translateX(30px)';
    setTimeout(() => toast.remove(), 300);
  }, duration);
}

/* ─────────────────────────────────────────────
   MODAL helpers
   ───────────────────────────────────────────── */
function openModal(id) {
  const el = document.getElementById(id);
  if (el) el.classList.add('show');
}

function closeModal(id) {
  const el = document.getElementById(id);
  if (el) el.classList.remove('show');
}

// Click-outside to close
document.addEventListener('click', e => {
  if (e.target.classList.contains('modal-backdrop')) {
    e.target.classList.remove('show');
  }
});

/* ─────────────────────────────────────────────
   CONFIRM dialog (reusable)
   ───────────────────────────────────────────── */
let _confirmCallback = null;
function showConfirm(title, message, onConfirm) {
  document.getElementById('confirmTitle').textContent   = title;
  document.getElementById('confirmMessage').textContent = message;
  _confirmCallback = onConfirm;
  openModal('confirmModal');
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('confirmOkBtn')?.addEventListener('click', () => {
    closeModal('confirmModal');
    if (typeof _confirmCallback === 'function') _confirmCallback();
    _confirmCallback = null;
  });
});

/* ─────────────────────────────────────────────
   Form alert helper (inline alert inside modal)
   ───────────────────────────────────────────── */
function showFormAlert(id, message, type = 'error') {
  const el = document.getElementById(id);
  if (!el) return;
  el.className    = `auth-alert ${type === 'success' ? 'success' : ''}`;
  el.textContent  = message;
  el.style.display = 'block';
}

/* ─────────────────────────────────────────────
   SIDEBAR — mobile toggle
   ───────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  const hamburger = document.getElementById('hamburgerBtn');
  const sidebar   = document.getElementById('sidebar');
  const overlay   = document.getElementById('sidebarOverlay');

  hamburger?.addEventListener('click', () => {
    sidebar?.classList.toggle('open');
    overlay?.classList.toggle('show');
  });
  overlay?.addEventListener('click', () => {
    sidebar?.classList.remove('open');
    overlay?.classList.remove('show');
  });
});

/* ─────────────────────────────────────────────
   NOTIFICATION PANEL
   ───────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  const btn   = document.getElementById('notifBtn');
  const panel = document.getElementById('notifPanel');
  const closeBtn = document.getElementById('closeNotifPanel');

  btn?.addEventListener('click', () => {
    panel?.classList.toggle('show');
    if (panel?.classList.contains('show')) loadNotifPanel();
  });
  closeBtn?.addEventListener('click', () => panel?.classList.remove('show'));

  // Mark all read from panel
  document.getElementById('markAllReadPanelBtn')?.addEventListener('click', () => {
    ajaxPost(URLROOT + '/notifications/markAllRead', {}, d => {
      if (d.success) {
        loadNotifPanel();
        document.getElementById('notifDot')?.remove();
        showToast('All notifications marked as read', 'success');
      }
    });
  });
});

function loadNotifPanel() {
  ajaxGet(URLROOT + '/notifications/panel', d => {
    if (!d.success) return;
    const body  = document.getElementById('notifPanelBody');
    const count = document.getElementById('notifPanelCount');
    if (count) count.textContent = d.unread + ' unread';
    if (!body)  return;

    if (!d.data || d.data.length === 0) {
      body.innerHTML = '<div class="notif-item"><div class="activity-icon blue">✓</div><div>All caught up!</div></div>';
      return;
    }

    const colorMap = { purple:'purple', green:'green', pink:'pink', blue:'blue', yellow:'yellow' };
    body.innerHTML = d.data.map(n => `
      <div class="notif-item ${!n.is_read ? 'unread' : ''}">
        <div class="activity-icon ${colorMap[n.icon_color] || 'blue'}">${n.icon}</div>
        <div style="flex:1;min-width:0">
          <div style="font-weight:600;font-size:13px;margin-bottom:2px">${escHtml(n.title)}</div>
          <div style="font-size:11.5px;color:var(--muted)">${timeAgo(n.created_at)}</div>
        </div>
        ${!n.is_read ? '<div class="notif-unread-dot"></div>' : ''}
      </div>`).join('');
  });
}

/* ─────────────────────────────────────────────
   SEARCH MODAL
   ───────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  const modal  = document.getElementById('searchModal');
  const input  = document.getElementById('searchModalInput');
  const openBtn= document.getElementById('searchBoxBtn');
  const closeBtn=document.getElementById('closeSearchModal');

  function openSearch() {
    modal?.classList.add('show');
    setTimeout(() => input?.focus(), 60);
  }
  function closeSearch() { modal?.classList.remove('show'); if (input) input.value = ''; }

  openBtn?.addEventListener('click',  openSearch);
  closeBtn?.addEventListener('click', closeSearch);
  modal?.addEventListener('click', e => { if (e.target === modal) closeSearch(); });

  // Keyboard shortcut Ctrl+K / Cmd+K
  document.addEventListener('keydown', e => {
    if ((e.ctrlKey || e.metaKey) && e.key === 'k') { e.preventDefault(); openSearch(); }
    if (e.key === 'Escape') closeSearch();
  });

  // Live filter search results
  input?.addEventListener('input', () => {
    const q = input.value.toLowerCase();
    document.querySelectorAll('.search-result-item').forEach(item => {
      item.style.display = item.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
  });
});

/* ─────────────────────────────────────────────
   USER POPUP (sidebar)
   ───────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  const btn     = document.getElementById('userCardBtn');
  const popup   = document.getElementById('userPopup');
  const chevron = document.getElementById('userChevron');

  btn?.addEventListener('click', e => {
    e.stopPropagation();
    const isOpen = popup?.classList.toggle('open');
    if (chevron) chevron.style.transform = isOpen ? 'rotate(180deg)' : 'rotate(0deg)';
  });

  document.addEventListener('click', e => {
    if (!btn?.contains(e.target) && !popup?.contains(e.target)) {
      popup?.classList.remove('open');
      if (chevron) chevron.style.transform = 'rotate(0deg)';
    }
  });
});

/* ─────────────────────────────────────────────
   CHIP GROUP — auto toggle active
   ───────────────────────────────────────────── */
document.addEventListener('click', e => {
  const chip = e.target.closest('.chip-group .chip');
  if (!chip) return;
  chip.closest('.chip-group').querySelectorAll('.chip').forEach(c => c.classList.remove('active'));
  chip.classList.add('active');
});

/* ─────────────────────────────────────────────
   AUTH — Login form AJAX
   ───────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  const form    = document.getElementById('loginForm');
  const btnText = document.getElementById('loginBtnText');
  const btnSpin = document.getElementById('loginBtnSpinner');
  const pwInput = document.getElementById('loginPassword');
  const pwToggle= document.getElementById('pwToggle');
  const alert   = document.getElementById('authAlert');

  // Password show/hide
  pwToggle?.addEventListener('click', () => {
    const isText = pwInput.type === 'text';
    pwInput.type  = isText ? 'password' : 'text';
    pwToggle.textContent = isText ? '👁' : '🙈';
  });

  form?.addEventListener('submit', e => {
    e.preventDefault();

    // Clear previous errors
    document.querySelectorAll('.field-error').forEach(el => el.textContent = '');
    if (alert) alert.style.display = 'none';

    // Show spinner
    if (btnText) btnText.style.display = 'none';
    if (btnSpin) btnSpin.style.display = 'inline';

    const fd = new FormData(form);
    ajaxPostForm(URLROOT + '/auth/loginPost', fd, d => {
      // Hide spinner
      if (btnText) btnText.style.display = 'inline';
      if (btnSpin) btnSpin.style.display = 'none';

      if (d.success) {
        showToast('Login successful! Redirecting…', 'success', 1500);
        setTimeout(() => window.location.href = d.redirect || URLROOT + '/dashboard', 600);
        return;
      }

      // Field-level errors
      if (d.errors) {
        Object.entries(d.errors).forEach(([k, v]) => {
          const el = document.getElementById('err-' + k);
          if (el) el.textContent = v;
        });
      }

      // Global message
      if (d.message && alert) {
        alert.style.display = 'block';
        alert.textContent   = d.message;
      }

      // Shake card on lockout
      if (d.locked) {
        document.querySelector('.auth-card')?.classList.add('shake');
        setTimeout(() => document.querySelector('.auth-card')?.classList.remove('shake'), 500);
      }
    });
  });
});

/* ─────────────────────────────────────────────
   TOPBAR — context-aware "New" button
   ───────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  const btn  = document.getElementById('topbarActionBtn');
  const path = window.location.pathname;

  const actions = {
    '/customers': { label: '+ Add Customer', fn: () => typeof openAddCustomer === 'function' && openAddCustomer() },
    '/products':  { label: '+ Add Product',  fn: () => typeof openAddProduct  === 'function' && openAddProduct()  },
    '/revenue':   { label: '+ Invoice',      fn: () => showToast('Invoice creation coming soon', 'info') },
    '/orders':    { label: '+ Order',        fn: () => showToast('Order creation coming soon', 'info') },
  };

  Object.entries(actions).forEach(([segment, action]) => {
    if (path.includes(segment) && btn) {
      btn.querySelector('.btn-label').textContent = action.label.replace('+ ','');
      btn.addEventListener('click', action.fn);
    }
  });

  // Default: open new report modal
  if (!Object.keys(actions).some(s => path.includes(s))) {
    btn?.addEventListener('click', () => openModal('genericModal') && (() => {
      document.getElementById('genericModalTitle').textContent = 'New Report';
      document.getElementById('genericModalBody').innerHTML    = `
        <div class="form-group"><label class="form-label">Report Name</label>
          <input type="text" class="form-input" placeholder="e.g. Monthly Revenue Q2"></div>
        <div class="form-group"><label class="form-label">Type</label>
          <select class="form-select"><option>Revenue Summary</option><option>Customer Growth</option><option>Churn Analysis</option></select></div>`;
      document.getElementById('genericModalFooter').innerHTML =
        '<button class="btn btn-outline" onclick="closeModal(\'genericModal\')">Cancel</button>' +
        '<button class="btn" onclick="closeModal(\'genericModal\');showToast(\'Report created!\',\'success\')">Create</button>';
    })());
  }
});

/* ─────────────────────────────────────────────
   UTILITIES
   ───────────────────────────────────────────── */
function escHtml(str) {
  return String(str)
    .replace(/&/g,'&amp;')
    .replace(/</g,'&lt;')
    .replace(/>/g,'&gt;')
    .replace(/"/g,'&quot;');
}

function timeAgo(dateStr) {
  const now  = Date.now();
  const then = new Date(dateStr).getTime();
  const diff = Math.floor((now - then) / 1000);
  if (diff < 60)    return diff + 's ago';
  if (diff < 3600)  return Math.floor(diff / 60) + 'm ago';
  if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
  return Math.floor(diff / 86400) + 'd ago';
}

function formatCurrency(val) {
  return '$' + parseFloat(val).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
}

/* ─────────────────────────────────────────────
   AUTO-REFRESH stats every 60s on dashboard
   ───────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', () => {
  if (!window.location.pathname.includes('/dashboard')) return;
  setInterval(() => {
    ajaxGet(URLROOT + '/dashboard/stats', d => {
      if (!d.success) return;
      // silently update stat values if elements exist
    });
  }, 60000);
});
