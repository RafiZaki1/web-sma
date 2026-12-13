<script>
(() => {
    const dialog = document.getElementById('ach-detail-dialog');
    if (!dialog) return;

    const badgesEl = dialog.querySelector('[data-ach-badges]');
    const imgEl = dialog.querySelector('[data-ach-img]');
    const medalEl = dialog.querySelector('[data-ach-medal]');
    const titleEl = dialog.querySelector('[data-ach-title]');
    const metaEl = dialog.querySelector('[data-ach-meta]');
    const summaryWrap = dialog.querySelector('[data-ach-summary-wrap]');
    const summaryEl = dialog.querySelector('[data-ach-summary]');
    const detailsWrap = dialog.querySelector('[data-ach-details-wrap]');
    const detailsEl = dialog.querySelector('[data-ach-details]');
    const sourceLink = dialog.querySelector('[data-ach-source]');

    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

    const openDetail = (data) => {
        const badges = [];
        if (data.category) badges.push(`<span class="ach-dlg-badge">${esc(data.category)}</span>`);
        if (data.level) badges.push(`<span class="ach-dlg-badge is-accent">Tingkat ${esc(data.level)}</span>`);
        badgesEl.innerHTML = badges.join('');

        imgEl.src = data.image_url || '/images/logo-smansa.webp';
        imgEl.alt = data.has_photo ? 'Dokumentasi ' + (data.title || '') : '';
        imgEl.classList.toggle('is-placeholder', !data.has_photo);

        medalEl.textContent = data.medal_label || '';
        titleEl.textContent = data.title || '';

        const metaRows = [
            ['Peraih', data.student_name],
            ['Kelas / Tim', data.student_class],
            ['Penyelenggara', data.organizer],
            ['Waktu', data.when],
        ].filter(([, val]) => Boolean(val && String(val).trim()));

        metaEl.innerHTML = metaRows
            .map(([label, val]) => `<div><dt>${esc(label)}</dt><dd>${esc(val)}</dd></div>`)
            .join('');

        summaryWrap.hidden = !Boolean(data.summary && String(data.summary).trim());
        if (!summaryWrap.hidden) summaryEl.textContent = data.summary;

        detailsWrap.hidden = !Boolean(data.details && String(data.details).trim());
        if (!detailsWrap.hidden) detailsEl.innerHTML = esc(data.details).replace(/\r?\n/g, '<br>');

        sourceLink.hidden = !Boolean(data.source_url && String(data.source_url).trim());
        if (!sourceLink.hidden) sourceLink.href = data.source_url;

        dialog.showModal();
    };

    document.addEventListener('click', (e) => {
        if (e.target.closest('a[href]')) return;
        const trigger = e.target.closest('[data-ach-detail]');
        if (!trigger) return;
        try { openDetail(JSON.parse(trigger.dataset.achDetail)); } catch {}
    });

    dialog.querySelectorAll('[data-ach-close]').forEach((btn) => btn.addEventListener('click', () => dialog.close()));
    dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); });
})();
</script>
