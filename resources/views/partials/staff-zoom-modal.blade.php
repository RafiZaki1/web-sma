<div class="staff-zoom-backdrop" id="staff-zoom-modal" role="dialog" aria-modal="true" aria-labelledby="staff-zoom-name" hidden>
    <div class="staff-zoom-dialog">
        <div class="staff-zoom-head">
            <span class="staff-zoom-school">SMAN 1 KOTA MOJOKERTO</span>
            <button type="button" class="staff-zoom-close" data-zoom-close aria-label="Tutup tampilan perbesar">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
        </div>
        <div class="staff-zoom-body">
            <div class="staff-zoom-photo" data-zoom-photo></div>
            <div class="staff-zoom-info">
                <h2 class="staff-zoom-big" id="staff-zoom-name" data-zoom-name></h2>
                <dl class="staff-zoom-dl">
                    <div>
                        <dt data-zoom-role-label>Mata Pelajaran</dt>
                        <dd data-zoom-role></dd>
                    </div>
                    <div>
                        <dt data-zoom-id-label>Status</dt>
                        <dd data-zoom-id></dd>
                    </div>
                </dl>
            </div>
        </div>
        <div class="staff-zoom-band">
            <span data-zoom-band></span>
            <img src="{{ $logo ?? '/images/logo-smansa-sm.webp' }}" alt="" width="28" height="24">
        </div>
    </div>
</div>

<script>
(() => {
    const modal = document.getElementById('staff-zoom-modal');
    if (!modal) return;
    const photoEl = modal.querySelector('[data-zoom-photo]');
    const nameEl = modal.querySelector('[data-zoom-name]');
    const roleLabelEl = modal.querySelector('[data-zoom-role-label]');
    const roleEl = modal.querySelector('[data-zoom-role]');
    const idLabelEl = modal.querySelector('[data-zoom-id-label]');
    const idEl = modal.querySelector('[data-zoom-id]');
    const bandEl = modal.querySelector('[data-zoom-band]');
    const closeBtn = modal.querySelector('[data-zoom-close]');
    let lastTrigger = null;

    const open = (btn) => {
        lastTrigger = btn;
        const photo = btn.dataset.photo || '';
        photoEl.innerHTML = '';
        if (photo) {
            const img = document.createElement('img');
            img.src = photo;
            img.alt = 'Foto ' + (btn.dataset.name || '');
            photoEl.appendChild(img);
        } else {
            const span = document.createElement('span');
            span.className = 'staff-zoom-initials';
            span.textContent = btn.dataset.initials || '';
            photoEl.appendChild(span);
        }
        nameEl.textContent = btn.dataset.name || '';
        roleLabelEl.textContent = btn.dataset.roleLabel || 'Mata Pelajaran';
        roleEl.textContent = btn.dataset.role || '';
        idLabelEl.textContent = btn.dataset.idLabel || 'Status';
        idEl.textContent = btn.dataset.idValue || '';
        bandEl.textContent = btn.dataset.band || '';

        modal.hidden = false;
        requestAnimationFrame(() => modal.classList.add('is-open'));
        document.body.style.overflow = 'hidden';
        closeBtn?.focus();
    };

    const close = () => {
        if (modal.hidden) return;
        modal.classList.remove('is-open');
        document.body.style.overflow = '';
        setTimeout(() => { modal.hidden = true; }, 190);
        lastTrigger?.focus();
    };

    document.addEventListener('click', (e) => {
        const trigger = e.target.closest('[data-staff-zoom]');
        if (trigger) {
            e.preventDefault();
            open(trigger);
            return;
        }
        if (e.target === modal || e.target.closest('[data-zoom-close]')) {
            close();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.hidden) close();
    });
})();
</script>
