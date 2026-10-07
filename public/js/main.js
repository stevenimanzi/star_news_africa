const SITE_URL =
    document.currentScript?.dataset?.siteUrl || window.location.origin;

/* ============================================================
   AJAX Helper
   ============================================================ */
async function ajaxPost(url, data) {
    const formData = new FormData();
    for (const [k, v] of Object.entries(data)) formData.append(k, v);
    const res = await fetch(url, { method: "POST", body: formData });
    return res.json();
}

/* ============================================================
   LIKE / UNLIKE ARTICLE
   ============================================================ */
document.addEventListener("click", async function (e) {
    const btn = e.target.closest(".like-btn");
    if (!btn) return;
    e.preventDefault();

    const articleId = btn.dataset.articleId;
    const csrfToken = btn.dataset.csrf;
    if (!articleId) return;

    btn.disabled = true;
    try {
        const res = await ajaxPost(SITE_URL + "/ajax/like", {
            article_id: articleId,
            csrf_token: csrfToken,
        });
        if (res.success) {
            btn.querySelector(".like-count").textContent = res.count;
            if (res.action === "liked") {
                btn.classList.add("liked");
                btn.title = "Gukuraho Gukunda";
            } else {
                btn.classList.remove("liked");
                btn.title = "Nkunda";
            }
        } else {
            showToast(res.message || "Ikibazo cyabaye.", "error");
        }
    } catch {
        showToast("Ikibazo cy'uyunge.", "error");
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
        resultEl.innerHTML =
            '<div class="alert-error-custom mt-2">Injiza imeli yawe.</div>';
        return;
    }
    resultEl.innerHTML =
        '<div class="mt-2 text-white"><i class="fa fa-spinner fa-spin me-1"></i>Tegereza...</div>';

    try {
        const res = await ajaxPost(SITE_URL + "/ajax/subscribe", {
            email: email,
            full_name: nameInput?.value?.trim() || "",
        });
        if (res.success) {
            resultEl.innerHTML =
                '<div class="alert-success-custom mt-2"><i class="fa fa-check me-1"></i>' +
                res.message +
                "</div>";
            if (emailInput) emailInput.value = "";
            if (nameInput) nameInput.value = "";
        } else {
            resultEl.innerHTML =
                '<div class="alert-error-custom mt-2">' +
                (res.message || "Ikibazo cyabaye.") +
                "</div>";
        }
    } catch {
        resultEl.innerHTML =
            '<div class="alert-error-custom mt-2">Ikibazo cy\'uyunge.</div>';
    }
}

const footerForm = document.getElementById("footerSubscribeForm");
if (footerForm) {
    footerForm.addEventListener("submit", function (e) {
        e.preventDefault();
        handleSubscribe(
            this.querySelector("#footer-sub-email"),
            null,
            document.getElementById("footer-sub-result"),
        );
    });
}

const modalForm = document.getElementById("newsletterModalForm");
if (modalForm) {
    modalForm.addEventListener("submit", function (e) {
        e.preventDefault();
        handleSubscribe(
            this.querySelector("#modal-sub-email"),
            this.querySelector("#modal-sub-name"),
            document.getElementById("modal-sub-result"),
        );
    });
}

/* ============================================================
   AD CLICK TRACKING
   ============================================================ */
function trackAdClick(adId) {
    navigator.sendBeacon(
        SITE_URL + "/ajax/ad_click",
        JSON.stringify({ ad_id: adId }),
    );
}

/* ============================================================
   SCROLL TO TOP
   ============================================================ */
const scrollTopBtn = document.getElementById("scrollTop");
if (scrollTopBtn) {
    scrollTopBtn.addEventListener("click", function (e) {
        e.preventDefault();
        window.scrollTo({ top: 0, behavior: "smooth" });
    });
}

/* ============================================================
   TOAST NOTIFICATION
   ============================================================ */
function showToast(msg, type = "info") {
    const container =
        document.getElementById("toast-container") ||
        (() => {
            const el = document.createElement("div");
            el.id = "toast-container";
            el.style.cssText =
                "position:fixed;top:80px;right:20px;z-index:9999;min-width:260px;";
            document.body.appendChild(el);
            return el;
        })();

    const colors = { success: "#10b981", error: "#ef4444", info: "#1a56db" };
    const toast = document.createElement("div");
    toast.style.cssText = `background:${colors[type] || colors.info};color:#fff;padding:12px 18px;border-radius:8px;font-size:13.5px;font-weight:600;box-shadow:0 4px 16px rgba(0,0,0,.18);margin-bottom:8px;opacity:0;transform:translateX(40px);transition:.3s ease;`;
    toast.textContent = msg;
    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.style.opacity = "1";
        toast.style.transform = "translateX(0)";
    });
    setTimeout(() => {
        toast.style.opacity = "0";
        toast.style.transform = "translateX(40px)";
        setTimeout(() => toast.remove(), 300);
    }, 4000);
}

/* ============================================================
   NAV BRAND ON SCROLL
   Reveals the small logo in the sticky nav once the top-bar
   logo has scrolled out of view.
   ============================================================ */
window.addEventListener(
    "scroll",
    function () {
        const nav = document.getElementById("primary-nav");
        if (nav) {
            nav.classList.toggle("nav-scrolled", window.scrollY > 80);
        }
    },
    { passive: true },
);

/* ============================================================
   GLOBAL NAV SEARCH (live dropdown)
   ============================================================ */
let navSearchTimer = null;
let navSearchAbort = null;

function onNavSearchSubmit(event) {
    const input = document.getElementById("navSearchInput");
    if (!input || !input.value.trim()) {
        event.preventDefault();
        return false;
    }
    return true;
}

function onNavSearchInput() {
    const input = document.getElementById("navSearchInput");
    const results = document.getElementById("navSearchResults");
    if (!input || !results) return;

    const query = input.value.trim();
    clearTimeout(navSearchTimer);

    if (query.length < 2) {
        results.classList.remove("show");
        results.innerHTML = "";
        return;
    }

    navSearchTimer = setTimeout(() => runNavSearch(query), 300);
}

function runNavSearch(query) {
    const results = document.getElementById("navSearchResults");
    if (!results) return;

    if (navSearchAbort) navSearchAbort.abort();
    navSearchAbort = new AbortController();

    results.classList.add("show");
    results.innerHTML =
        '<div class="nav-search-loading"><i class="fa fa-spinner fa-spin me-1"></i> Turashakisha...</div>';

    fetch(`/search/ajax?q=${encodeURIComponent(query)}`, {
        signal: navSearchAbort.signal,
    })
        .then((res) => res.json())
        .then((data) => renderNavSearchResults(data, query))
        .catch((err) => {
            if (err.name !== "AbortError") {
                results.innerHTML =
                    '<div class="nav-search-empty">Habaye ikibazo. Ongera ugerageze.</div>';
            }
        });
}

function renderNavSearchResults(data, query) {
    const results = document.getElementById("navSearchResults");
    if (!results) return;

    const hasArticles = data.articles && data.articles.length > 0;
    const hasCategories = data.categories && data.categories.length > 0;

    if (!hasArticles && !hasCategories) {
        results.innerHTML = `<div class="nav-search-empty">Nta bisubizo bya "${escapeHtml(query)}".</div>`;
        return;
    }

    let html = "";

    if (hasCategories) {
        html += '<div class="nav-search-cats">';
        data.categories.forEach((cat) => {
            html += `<a href="${cat.url}" class="category-badge" style="background:${cat.color}"><i class="fa ${cat.icon}"></i> ${escapeHtml(cat.name)}</a>`;
        });
        html += "</div>";
    }

    if (hasArticles) {
        html += '<div class="nav-search-section-title">Inkuru</div>';
        data.articles.forEach((article) => {
            const img = article.image
                ? `<img src="${article.image}" alt="">`
                : `<div class="d-flex align-items-center justify-content-center" style="width:42px;height:42px;border-radius:6px;background:var(--light);flex-shrink:0;"><i class="fa fa-newspaper text-muted"></i></div>`;
            html += `
        <a href="${article.url}" class="nav-search-result-item">
          ${img}
          <div class="flex-1 min-w-0">
            <div class="nsr-title">${escapeHtml(article.title)}</div>
            ${article.category ? `<div class="nsr-cat">${escapeHtml(article.category)}</div>` : ""}
          </div>
        </a>`;
        });
    }

    if (data.more_url) {
        html += `<a href="${data.more_url}" class="nav-search-more">Reba ibisubizo byose <i class="fa fa-arrow-right ms-1"></i></a>`;
    }

    results.innerHTML = html;
}

function escapeHtml(str) {
    const div = document.createElement("div");
    div.textContent = str;
    return div.innerHTML;
}

document.addEventListener("click", function (e) {
    const wrap = document.getElementById("navSearchWrap");
    const results = document.getElementById("navSearchResults");
    if (wrap && results && !wrap.contains(e.target)) {
        results.classList.remove("show");
    }
});
