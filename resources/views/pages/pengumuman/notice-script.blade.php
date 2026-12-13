<script>
(() => {
    const board = document.querySelector('[data-notice-board]');
    if (!board) return;
    const items = [...board.querySelectorAll('[data-notice-item]')];
    const chips = [...board.querySelectorAll('[data-notice-cat]')];
    const search = board.querySelector('[data-notice-search]');
    const empty = board.querySelector('[data-notice-empty]');
    const moreWrap = board.querySelector('[data-notice-more-wrap]');
    const moreBtn = board.querySelector('[data-notice-more]');
    const step = window.matchMedia('(max-width: 640px)').matches ? 4 : 6;

    let activeCat = '';
    let visibleLimit = step;

    const render = () => {
        const q = (search?.value || '').trim().toLowerCase();
        const matched = items.filter((el) => {
            const okCat = !activeCat || el.dataset.cat === activeCat;
            const okQ = !q || el.dataset.search.includes(q);
            return okCat && okQ;
        });

        items.forEach((el) => { el.hidden = true; });
        matched.slice(0, visibleLimit).forEach((el) => { el.hidden = false; });

        if (empty) empty.hidden = matched.length > 0;
        const remaining = matched.length - visibleLimit;
        if (moreWrap && moreBtn) {
            moreWrap.hidden = remaining <= 0;
            if (remaining > 0) moreBtn.textContent = `Tampilkan pengumuman lainnya (+${remaining})`;
        }
    };

    chips.forEach((chip) => chip.addEventListener('click', () => {
        chips.forEach((c) => {
            c.classList.toggle('is-active', c === chip);
            c.setAttribute('aria-pressed', String(c === chip));
        });
        activeCat = chip.dataset.noticeCat || '';
        visibleLimit = step;
        render();
    }));

    search?.addEventListener('input', () => { visibleLimit = step; render(); });
    moreBtn?.addEventListener('click', () => { visibleLimit += step; render(); });

    board.querySelectorAll('[data-notice-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const body = btn.closest('[data-notice-item]')?.querySelector('[data-notice-body]');
            if (!body) return;
            const expanded = btn.getAttribute('aria-expanded') === 'true';
            body.classList.toggle('is-clamped', expanded);
            btn.setAttribute('aria-expanded', String(!expanded));
            btn.textContent = expanded ? 'Baca selengkapnya' : 'Ringkas';
        });
    });

    render();
})();
</script>
