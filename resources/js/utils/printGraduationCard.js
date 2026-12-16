function esc(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

export function printGraduationCard(data) {
    if (!data) return;

    const toneColors = {
        pass: { bg: '#137333', border: '#137333' },
        fail: { bg: '#B91C1C', border: '#B91C1C' },
        neutral: { bg: '#1D4691', border: '#1D4691' },
    };
    const tone = toneColors[data.status_tone] || toneColors.neutral;
    const fieldsHtml = (data.fields || [])
        .map((item) => `<div class="field"><dt>${esc(item.label)}</dt><dd>${esc(item.value)}</dd></div>`)
        .join('');
    const logoUrl = `${window.location.origin}/images/logo-smansa-sm.webp`;
    const printedAt = new Intl.DateTimeFormat('id-ID', {
        dateStyle: 'long',
        timeStyle: 'short',
    }).format(new Date());

    const html = `<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="utf-8">
<title>Kartu Kelulusan - ${esc(data.name)}</title>
<style>
  @page { size: A4 portrait; margin: 16mm; }
  * { box-sizing: border-box; -webkit-print-color-adjust: exact !important; print-color-adjust: exact !important; }
  body { margin: 0; font-family: "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif; color: #0E1F45; background: #fff; }
  .sheet { max-width: 680px; margin: 0 auto; }
  .kop { display: flex; align-items: center; gap: 14px; padding-bottom: 14px; border-bottom: 3px solid #1D4691; margin-bottom: 22px; }
  .kop img { width: 54px; height: auto; }
  .kop h1 { margin: 0; font-size: 18px; letter-spacing: .04em; color: #0E1F45; }
  .kop p { margin: 3px 0 0; font-size: 12px; color: #475569; }
  .card { border: 1.5px solid #CBD5E1; border-radius: 16px; overflow: hidden; background: #fff; }
  .card-top { display: flex; justify-content: space-between; align-items: center; padding: 14px 22px; background: #F1F5F9; border-bottom: 1px solid #E2E8F0; font-size: 11px; font-weight: 800; letter-spacing: .08em; color: #1D4691; }
  .card-body { display: grid; grid-template-columns: 110px 1fr; gap: 22px; padding: 24px 22px; align-items: start; }
  .avatar { width: 110px; height: 128px; border-radius: 14px; background: linear-gradient(145deg, #0E1F45, #1D4691); color: #fff; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; }
  .avatar span { font-size: 36px; font-weight: 800; line-height: 1; }
  .avatar small { font-size: 10px; font-weight: 700; letter-spacing: .16em; color: #FFD21A; }
  .name { margin: 0; font-size: 22px; font-weight: 800; color: #0E1F45; }
  .nis { margin: 4px 0 16px; font-size: 13px; font-weight: 600; color: #475569; }
  .fields { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px 20px; margin: 0; }
  .field { border-top: 1px dashed #CBD5E1; padding-top: 8px; }
  .field dt { font-size: 10px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; color: #64748B; }
  .field dd { margin: 4px 0 0; font-size: 14px; font-weight: 700; color: #0F172A; }
  .band { display: flex; justify-content: space-between; align-items: center; padding: 16px 22px; background: ${tone.bg}; color: #fff; }
  .band span { font-size: 11px; font-weight: 700; letter-spacing: .1em; }
  .band strong { font-size: 19px; font-weight: 800; letter-spacing: .04em; }
  .foot { margin-top: 16px; font-size: 11px; color: #64748B; display: flex; justify-content: space-between; }
</style>
</head>
<body>
  <div class="sheet">
    <header class="kop">
      <img src="${logoUrl}" alt="Logo SMAN 1 Kota Mojokerto">
      <div>
        <h1>SMA NEGERI 1 KOTA MOJOKERTO</h1>
        <p>Bukti Informasi Kelulusan Siswa · Tahun Ajaran ${esc(data.year)}</p>
      </div>
    </header>
    <article class="card">
      <div class="card-top">
        <span>SMAN 1 KOTA MOJOKERTO</span>
        <span>TAHUN AJARAN ${esc(data.year)}</span>
      </div>
      <div class="card-body">
        <div class="avatar"><span>${esc(data.initials)}</span><small>SISWA</small></div>
        <div>
          <h2 class="name">${esc(data.name)}</h2>
          <p class="nis">NIS ${esc(data.nis)}</p>
          <dl class="fields">${fieldsHtml}</dl>
        </div>
      </div>
      <div class="band">
        <span>STATUS KELULUSAN</span>
        <strong>${esc(data.status)}</strong>
      </div>
    </article>
    <footer class="foot">
      <span>Dicetak dari portal resmi SMAN 1 Kota Mojokerto</span>
      <span>${esc(printedAt)} WIB</span>
    </footer>
  </div>
</body>
</html>`;

    const iframe = document.createElement('iframe');
    iframe.setAttribute('aria-hidden', 'true');
    iframe.style.cssText = 'position:fixed;right:0;bottom:0;width:0;height:0;border:0;visibility:hidden;';
    document.body.appendChild(iframe);

    const win = iframe.contentWindow;
    const doc = iframe.contentDocument || win?.document;
    if (!win || !doc) {
        iframe.remove();
        window.print();
        return;
    }

    doc.open();
    doc.write(html);
    doc.close();

    let printed = false;
    const triggerPrint = () => {
        if (printed) return;
        printed = true;
        try {
            win.focus();
            win.print();
        } finally {
            setTimeout(() => iframe.remove(), 1200);
        }
    };

    const img = doc.querySelector('img');
    if (img && !img.complete) {
        img.addEventListener('load', triggerPrint, { once: true });
        img.addEventListener('error', triggerPrint, { once: true });
        setTimeout(triggerPrint, 900);
    } else {
        setTimeout(triggerPrint, 120);
    }
}
