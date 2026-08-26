const SITE_URL = document.currentScript?.dataset?.siteUrl || window.location.origin;

/* ============================================================
   AJAX Helper
   ============================================================ */
async function ajaxPost(url, data) {
  const formData = new FormData();
  for (const [k, v] of Object.entries(data)) formData.append(k, v);
  const res = await fetch(url, { method: 'POST', body: formData });
  return res.json();
}

/* ============================================================
   LIKE / UNLIKE ARTICLE
   ============================================================ */
document.addEventListener('click', async function (e) {
  const btn = e.target.closest('.like-btn');
  if (!btn) return;
  e.preventDefault();

  const articleId = btn.dataset.articleId;
  const csrfToken = btn.dataset.csrf;
  if (!articleId) return;

  btn.disabled = true;
  try {
    const res = await ajaxPost(SITE_URL + '/ajax/like', {
      article_id: articleId,
      csrf_token: csrfToken
    });
    if (res.success) {
      btn.querySelector('.like-count').textContent = res.count;
      if (res.action === 'liked') {
        btn.classList.add('liked');
        btn.title = 'Gukuraho Gukunda';
      } else {
        btn.classList.remove('liked');
        btn.title = 'Nkunda';
      }
    } else {
      showToast(res.message || 'Ikibazo cyabaye.', 'error');
    }
  } catch {
    showToast('Ikibazo cy\'uyunge.', 'error');
  } finally {
    btn.disabled = false;
  }
});

/* ============================================================
   NEWSLETTER SUBSCRIPTION (both footer & modal)
   ============================================================ */
async function handleSubscribe(emailInput, nameInput, resultEl) {
  const email = emailInput?.value?.trim();
  if (!email) {
    resultEl.innerHTML = '<div class="alert-error-custom mt-2">Injiza imeli yawe.</div>';
    return;
  }
  resultEl.innerHTML = '<div class="mt-2 text-white"><i class="fa fa-spinner fa-spin me-1"></i>Tegereza...</div>';

  try {
    const res = await ajaxPost(SITE_URL + '/ajax/subscribe', {
      email: email,
      full_name: nameInput?.value?.trim() || ''
    });
    if (res.success) {
      resultEl.innerHTML = '<div class="alert-success-custom mt-2"><i class="fa fa-check me-1"></i>' + res.message + '</div>';
      if (emailInput) emailInput.value = '';
      if (nameInput) nameInput.value = '';
    } else {
      resultEl.innerHTML = '<div class="alert-error-custom mt-2">' + (res.message || 'Ikibazo cyabaye.') + '</div>';
    }
  } catch {
    resultEl.innerHTML = '<div class="alert-error-custom mt-2">Ikibazo cy\'uyunge.</div>';
  }
}

const footerForm = document.getElementById('footerSubscribeForm');
if (footerForm) {
  footerForm.addEventListener('submit', function (e) {
    e.preventDefault();
    handleSubscribe(
      this.querySelector('#footer-sub-email'),
      null,
      document.getElementById('footer-sub-result')
    );
  });
}

const modalForm = document.getElementById('newsletterModalForm');
if (modalForm) {
  modalForm.addEventListener('submit', function (e) {
    e.preventDefault();
    handleSubscribe(
      this.querySelector('#modal-sub-email'),
      this.querySelector('#modal-sub-name'),
      document.getElementById('modal-sub-result')
    );
  });
}

/* ============================================================
   AD CLICK TRACKING
   ============================================================ */
function trackAdClick(adId) {
  navigator.sendBeacon(SITE_URL + '/ajax/ad_click', JSON.stringify({ ad_id: adId }));
}

/* ============================================================
   SCROLL TO TOP
   ============================================================ */
const scrollTopBtn = document.getElementById('scrollTop');
if (scrollTopBtn) {
  scrollTopBtn.addEventListener('click', function (e) {
    e.preventDefault();
    window.scrollTo({ top: 0, behavior: 'smooth' });
  });
}

/* ============================================================
   TOAST NOTIFICATION
   ============================================================ */
function showToast(msg, type = 'info') {
  const container = document.getElementById('toast-container') || (() => {
    const el = document.createElement('div');
    el.id = 'toast-container';
    el.style.cssText = 'position:fixed;top:80px;right:20px;z-index:9999;min-width:260px;';
    document.body.appendChild(el);
    return el;
  })();

  const colors = { success: '#10b981', error: '#ef4444', info: '#1a56db' };
  const toast = document.createElement('div');
  toast.style.cssText = `background:${colors[type]||colors.info};color:#fff;padding:12px 18px;border-radius:8px;font-size:13.5px;font-weight:600;box-shadow:0 4px 16px rgba(0,0,0,.18);margin-bottom:8px;opacity:0;transform:translateX(40px);transition:.3s ease;`;
  toast.textContent = msg;
  container.appendChild(toast);

  requestAnimationFrame(() => {
    toast.style.opacity = '1';
    toast.style.transform = 'translateX(0)';
  });
  setTimeout(() => {
    toast.style.opacity = '0';
    toast.style.transform = 'translateX(40px)';
    setTimeout(() => toast.remove(), 300);
  }, 4000);
}

/* ============================================================
   STICKY NAV SHADOW ON SCROLL
   ============================================================ */
window.addEventListener('scroll', function () {
  const masthead = document.getElementById('masthead');
  if (masthead) {
    masthead.style.boxShadow = window.scrollY > 30
      ? '0 4px 20px rgba(15,23,42,.18)'
      : '';
  }
}, { passive: true });
