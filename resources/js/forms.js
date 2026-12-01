/*
 * Formulir publik.
 * - [data-demo-form]: validasi lengkap di browser lalu notifikasi sukses + nomor referensi.
 *   Data TIDAK dikirim ke mana pun (mode demo / prototipe).
 * - [data-wa-form="62…"]: setelah valid, isi formulir diteruskan ke WhatsApp sekolah (wa.me).
 * - [data-demo-lookup]: cek status tiket yang dibuat pada sesi demo ini.
 * Aturan validasi dibaca dari atribut HTML (required, minlength, maxlength, pattern, type, min, max)
 * ditambah data-require-one (form), data-required-if dan data-max-mb (kolom).
 */

const LABEL_FALLBACK = 'Kolom ini';
const DEMO_TICKETS_KEY = 'smansa_demo_tickets';

const fieldLabel = (field) => {
    const label = field.id ? document.querySelector(`label[for="${field.id}"]`) : null;
    return (label?.textContent || LABEL_FALLBACK).replace(/\*|\(opsional\)/g, '').trim();
};

const isVisible = (el) => !el.closest('[hidden]') && el.type !== 'hidden';

const checkField = (field, form) => {
    if (!isVisible(field) || field.disabled || field.closest('.hp-field')) return '';
    const value = field.type === 'file' ? '' : String(field.value || '').trim();
    const label = fieldLabel(field);

    let required = field.required;
    if (field.dataset.requiredIf) {
        const toggle = form.querySelector(`[name="${field.dataset.requiredIf}"]`);
        required = required || !!toggle?.checked;
    }

    if (field.type === 'file') {
        const file = field.files?.[0];
        const maxMb = Number(field.dataset.maxMb || 0);
        if (file && maxMb && file.size > maxMb * 1024 * 1024) return `${label} maksimal ${maxMb} MB.`;
        if (file && field.accept && !field.accept.split(',').some((t) => file.type === t.trim())) return `${label} harus berformat JPG, PNG, atau WebP.`;
        return '';
    }
    if (required && !value) return field.tagName === 'SELECT' ? `Pilih ${label.toLowerCase()}.` : `${label} wajib diisi.`;
    if (!value) return '';

    const min = Number(field.getAttribute('minlength') || 0);
    const max = Number(field.getAttribute('maxlength') || 0);
    if (min && value.length < min) return `${label} minimal ${min} karakter (sekarang ${value.length}).`;
    if (max && value.length > max) return `${label} maksimal ${max} karakter.`;

    if (field.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value)) return 'Format email belum benar, mis. nama@email.com.';
    if (field.type === 'number') {
        const n = Number(value);
        if (Number.isNaN(n)) return `${label} harus berupa angka.`;
        if (field.min !== '' && n < Number(field.min)) return `${label} minimal ${field.min}.`;
        if (field.max !== '' && n > Number(field.max)) return `${label} maksimal ${field.max}.`;
    }
    const pattern = field.getAttribute('pattern');
    if (pattern && !new RegExp(`^(?:${pattern})$`).test(value)) return field.dataset.patternMsg || `Format ${label.toLowerCase()} belum sesuai.`;
    return '';
};

const setError = (field, message) => {
    const errId = `${field.id}-err`;
    let small = document.getElementById(errId);
    const describedBy = (field.getAttribute('aria-describedby') || '').split(/\s+/).filter((x) => x && x !== errId);
    if (message) {
        if (!small) {
            small = document.createElement('small');
            small.id = errId;
            small.className = 'field-error';
            (field.closest('.form-group') || field.parentElement).appendChild(small);
        }
        small.textContent = message;
        field.setAttribute('aria-invalid', 'true');
        describedBy.push(errId);
    } else {
        small?.remove();
        field.removeAttribute('aria-invalid');
    }
    if (describedBy.length) field.setAttribute('aria-describedby', describedBy.join(' '));
    else field.removeAttribute('aria-describedby');
};

const validateForm = (form) => {
    const fields = [...form.querySelectorAll('input, select, textarea')].filter((f) => f.id && f.type !== 'checkbox' && f.type !== 'radio' && f.type !== 'submit');
    const invalid = [];
    fields.forEach((field) => {
        const message = checkField(field, form);
        setError(field, message);
        if (message) invalid.push(field);
    });

    // Minimal salah satu kolom harus diisi, mis. email atau WhatsApp.
    if (form.dataset.requireOne) {
        const group = form.dataset.requireOne.split(',').map((n) => form.querySelector(`[name="${n.trim()}"]`)).filter(Boolean);
        if (group.length && group.every((f) => !String(f.value).trim())) {
            group.forEach((f) => {
                setError(f, `Isi salah satu: ${group.map(fieldLabel).join(' atau ')}.`);
                invalid.push(f);
            });
        }
    }
    return invalid;
};

const summary = (form, count) => {
    let box = form.querySelector('[data-form-summary]');
    if (!count) {
        box?.remove();
        return null;
    }
    if (!box) {
        box = document.createElement('div');
        box.className = 'form-alert is-error';
        box.setAttribute('role', 'alert');
        box.tabIndex = -1;
        box.dataset.formSummary = '';
        const anchor = form.querySelector('.demo-note') || form.querySelector('h2');
        anchor ? anchor.after(box) : form.prepend(box);
    }
    box.innerHTML = `<b>Formulir belum terkirim.</b> Periksa ${count} isian yang ditandai.`;
    return box;
};

const makeRef = (prefix) => {
    const d = new Date();
    const ym = String(d.getFullYear()).slice(2) + String(d.getMonth() + 1).padStart(2, '0');
    const rand = Math.random().toString(36).slice(2, 7).toUpperCase();
    return `${prefix || 'REF'}-${ym}-${rand}`;
};

const rememberTicket = (ref, form) => {
    try {
        const list = JSON.parse(sessionStorage.getItem(DEMO_TICKETS_KEY) || '{}');
        const category = form.querySelector('[name="category"]');
        list[ref] = { at: new Date().toISOString(), category: category?.selectedOptions?.[0]?.textContent || '' };
        sessionStorage.setItem(DEMO_TICKETS_KEY, JSON.stringify(list));
    } catch { /* sessionStorage tidak tersedia: abaikan */ }
};

const showSuccess = (form) => {
    const ref = makeRef(form.dataset.refPrefix);
    if (form.dataset.refPrefix === 'ADU') rememberTicket(ref, form);

    const panel = document.createElement('div');
    panel.className = 'form-success surface-card';
    panel.setAttribute('role', 'status');
    panel.tabIndex = -1;
    panel.innerHTML = `
        <span class="success-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7"/></svg></span>
        <h2></h2>
        <p class="form-success-msg"></p>
        <p class="reference-box">Nomor referensi<br><b></b></p>
        <p class="demo-note">Mode demo: data tidak dikirim atau disimpan ke mana pun.</p>
        <button type="button" class="btn btn-outline">Isi formulir lagi</button>`;
    panel.querySelector('h2').textContent = form.dataset.successTitle || 'Formulir terkirim';
    panel.querySelector('.form-success-msg').textContent = form.dataset.successMsg || 'Terima kasih, isian Anda sudah kami terima.';
    panel.querySelector('.reference-box b').textContent = ref;
    panel.querySelector('button').addEventListener('click', () => {
        form.reset();
        form.querySelectorAll('[data-toggle-target]').forEach((b) => b.dispatchEvent(new Event('change')));
        panel.remove();
        form.hidden = false;
        form.querySelector('input:not([type=hidden]):not([tabindex="-1"]), select, textarea')?.focus();
    });

    form.hidden = true;
    form.after(panel);
    panel.focus();
    panel.scrollIntoView({ behavior: 'smooth', block: 'center' });
};

const setBusy = (button, busy) => {
    if (!button) return;
    if (busy) {
        button.dataset.label = button.innerHTML;
        button.innerHTML = '<span class="spinner" aria-hidden="true"></span>Mengirim…';
        button.disabled = true;
        button.setAttribute('aria-busy', 'true');
    } else {
        button.innerHTML = button.dataset.label || button.innerHTML;
        button.disabled = false;
        button.removeAttribute('aria-busy');
    }
};

const composeWhatsApp = (form) => {
    const get = (n) => String(form.querySelector(`[name="${n}"]`)?.value || '').trim();
    const text = `Halo Admin SMAN 1 Kota Mojokerto,\n\nTopik: ${get('topic')}\n${get('message')}\n\nNama: ${get('name')}\nKontak: ${get('contact')}`;
    return `https://wa.me/${form.dataset.waForm}?text=${encodeURIComponent(text)}`;
};

export const initForms = () => {
    document.querySelectorAll('form[data-demo-form], form[data-wa-form]').forEach((form) => {
        form.noValidate = true;

        // Validasi ulang per kolom setelah pengguna memperbaiki isian.
        form.addEventListener('input', (e) => {
            const field = e.target;
            if (field.getAttribute('aria-invalid') === 'true') {
                setError(field, checkField(field, form));
            }
        });
        form.addEventListener('change', (e) => {
            if (e.target.type === 'file') setError(e.target, checkField(e.target, form));
        });

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const invalid = validateForm(form);
            const box = summary(form, invalid.length);
            if (invalid.length) {
                invalid[0].focus();
                box?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            if (form.dataset.waForm) {
                window.open(composeWhatsApp(form), '_blank', 'noopener');
                return;
            }

            const button = form.querySelector('[type="submit"]');
            setBusy(button, true);
            await new Promise((r) => setTimeout(r, 750));
            setBusy(button, false);
            showSuccess(form);
        });
    });

    document.querySelectorAll('form[data-demo-lookup]').forEach((form) => {
        const result = form.parentElement.querySelector('[data-lookup-result]');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const input = form.querySelector('input[name="tiket"]');
            const ticket = input.value.trim().toUpperCase();
            if (!result) return;
            result.hidden = false;
            if (!ticket) {
                result.innerHTML = '<p>Masukkan nomor tiket, mis. ADU-2612-ABC23.</p>';
                input.focus();
                return;
            }
            let found = null;
            try { found = JSON.parse(sessionStorage.getItem(DEMO_TICKETS_KEY) || '{}')[ticket]; } catch { found = null; }
            result.replaceChildren();
            const p = (html) => { const el = document.createElement('p'); el.innerHTML = html; result.appendChild(el); return el; };
            if (found) {
                p('<b></b> &middot; <span></span>').querySelectorAll('b, span').forEach((el, i) => { el.textContent = i ? found.category : ticket; });
                p('Status: <span class="status-pill">Diterima</span>');
                p('Aduan menunggu ditelaah petugas. (Data demo, hanya tersimpan di tab ini.)').className = 'muted-note';
            } else {
                p('Nomor tiket <b></b> tidak ditemukan. Periksa kembali penulisannya.').querySelector('b').textContent = ticket;
            }
        });
    });
};
