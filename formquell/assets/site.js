/* FORMQUELL — header state, mobile navigation, reveal on scroll, enquiry form. No dependencies. */
(() => {
  const doc = document.documentElement;
  doc.classList.remove('no-js');

  /* header border after scrolling */
  const header = document.querySelector('[data-header]');
  const onScroll = () => header && header.classList.toggle('is-scrolled', window.scrollY > 8);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  /* mobile navigation */
  const nav = document.querySelector('[data-nav]');
  const openBtn = document.querySelector('[data-nav-open]');
  const closeBtn = document.querySelector('[data-nav-close]');
  const setNav = (open) => {
    if (!nav) return;
    nav.classList.toggle('is-open', open);
    document.body.classList.toggle('nav-open', open);
    openBtn && openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
    if (open) { nav.setAttribute('role', 'dialog'); nav.setAttribute('aria-modal', 'true'); (closeBtn || nav).focus(); }
    else { nav.removeAttribute('role'); nav.removeAttribute('aria-modal'); openBtn && openBtn.focus({ preventScroll: true }); }
  };
  openBtn && openBtn.addEventListener('click', () => setNav(true));
  closeBtn && closeBtn.addEventListener('click', () => setNav(false));
  document.addEventListener('keydown', (e) => {
    if (!nav || !nav.classList.contains('is-open')) return;
    if (e.key === 'Escape') setNav(false);
    if (e.key === 'Tab') { // keep focus inside the open menu
      const f = nav.querySelectorAll('a, button');
      const first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
  });
  window.matchMedia('(min-width: 961px)').addEventListener('change', (m) => { if (m.matches) setNav(false); });

  /* reveal */
  const items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => entries.forEach((en) => {
      if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); }
    }), { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
    items.forEach((el) => io.observe(el));
  } else items.forEach((el) => el.classList.add('is-in'));

  /* enquiry form */
  const form = document.querySelector('[data-form]');
  if (!form) return;
  const done = document.querySelector('[data-done]');
  const box = form.querySelector('.form-error');
  const btn = form.querySelector('[data-submit]');
  const label = btn.innerHTML;
  const KEY = 'fq-form';
  const d = form.dataset;

  // keep what the visitor typed when switching language or reloading
  try {
    const saved = JSON.parse(sessionStorage.getItem(KEY) || 'null');
    if (saved) Object.entries(saved).forEach(([k, v]) => {
      const el = form.elements[k];
      if (!el) return;
      if (el instanceof RadioNodeList) { [...el].forEach((r) => { r.checked = r.value === v; }); }
      else if (el.type !== 'checkbox' && el.name !== 'website') el.value = v;
    });
  } catch (e) { /* storage blocked */ }
  form.addEventListener('input', () => {
    const o = {};
    ['kind', 'company', 'name', 'email', 'country', 'message'].forEach((k) => { if (form.elements[k]) o[k] = form.elements[k].value; });
    try { sessionStorage.setItem(KEY, JSON.stringify(o)); } catch (e) { /* storage blocked */ }
  });

  const setErr = (name, msg) => {
    const f = form.querySelector(`[data-field="${name}"]`);
    if (!f) return;
    f.classList.toggle('has-error', !!msg);
    const p = f.querySelector('.field-err'); if (p) p.textContent = msg || '';
    const input = f.querySelector('input, textarea'); if (input) input.setAttribute('aria-invalid', msg ? 'true' : 'false');
  };
  const validate = () => {
    let ok = true;
    ['company', 'name', 'message'].forEach((k) => { const bad = !form.elements[k].value.trim(); setErr(k, bad ? d.msgRequired : ''); if (bad) ok = false; });
    const em = form.elements.email.value.trim();
    const badEmail = !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em);
    setErr('email', badEmail ? (em ? d.msgEmail : d.msgRequired) : ''); if (badEmail) ok = false;
    const c = !form.elements.consent.checked; setErr('consent', c ? d.msgRequired : ''); if (c) ok = false;
    return ok;
  };

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    box.hidden = true;
    if (!validate()) { const first = form.querySelector('.has-error input, .has-error textarea'); first && first.focus(); return; }
    btn.disabled = true; btn.textContent = d.msgSending;
    const body = {
      lang: d.lang, kind: form.elements.kind.value, company: form.elements.company.value, name: form.elements.name.value,
      email: form.elements.email.value, country: form.elements.country.value, message: form.elements.message.value,
      consent: form.elements.consent.checked ? 1 : 0, website: form.elements.website.value,
    };
    try {
      const r = await fetch(d.endpoint, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': d.nonce }, body: JSON.stringify(body), credentials: 'same-origin' });
      const j = await r.json().catch(() => ({}));
      if (r.ok && j.ok) {
        try { sessionStorage.removeItem(KEY); } catch (er) { /* */ }
        form.hidden = true; done.hidden = false; done.focus();
        window.scrollTo({ top: done.getBoundingClientRect().top + window.scrollY - 120, behavior: 'smooth' });
        return;
      }
      if (j.errors) Object.entries(j.errors).forEach(([k, v]) => setErr(k, v === 'email' ? d.msgEmail : d.msgRequired));
      box.hidden = false;
    } catch (er) {
      box.hidden = false; box.querySelector('p').textContent = d.msgNet;
    }
    btn.disabled = false; btn.innerHTML = label;
  });
})();
