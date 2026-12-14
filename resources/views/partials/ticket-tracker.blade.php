@php
    $isPpid = ($jenis ?? 'ppid') === 'ppid';
    $item = $lookup['item'] ?? null;
    $ticketVal = $lookup['ticket'] ?? '';
    $stepMap = $isPpid
        ? ['Baru' => 1, 'Diverifikasi' => 2, 'Diproses' => 3, 'Selesai' => 4, 'Ditolak' => 4]
        : ['Diterima' => 1, 'Ditelaah' => 2, 'Ditindaklanjuti' => 3, 'Selesai' => 4];
    $currentStep = $item ? ($stepMap[$item->status] ?? 1) : 0;
    $isRejected = $item && $item->status === 'Ditolak';
    $isDone = $item && in_array($item->status, ['Selesai', 'Ditolak'], true);
    $stepLabels = $isPpid
        ? ['Diajukan', 'Diverifikasi', 'Diproses', $isRejected ? 'Ditolak' : 'Selesai']
        : \App\Models\Complaint::STATUSES;
    $statusTone = match ($item?->status) {
        'Selesai' => 'is-done',
        'Ditolak' => 'is-rejected',
        'Diproses', 'Ditindaklanjuti', 'Diverifikasi', 'Ditelaah' => 'is-progress',
        default => 'is-new',
    };
@endphp

<div
    class="surface-card ticket-tracker"
    id="status"
    data-ticket-tracker
    data-jenis="{{ $jenis }}"
    data-endpoint="{{ route('api.layanan.status') }}"
    data-ticket="{{ $item?->ticket ?? '' }}"
    data-done="{{ $isDone ? '1' : '0' }}"
    @if(!empty($stepperSelector)) data-stepper-target="{{ $stepperSelector }}" @endif
>
    <h2 style="font-size:22px">{{ $heading ?? 'Cek status tiket' }}</h2>
    @if(!empty($subtitle))
        <p class="muted-note" style="margin:4px 0 12px">{{ $subtitle }}</p>
    @endif

    <form method="get" action="{{ $actionUrl }}#status" class="inline-form" role="search" @if($readOnly) data-demo-lookup @endif>
        <label for="f-tiket-{{ $jenis }}" class="sr-only">Nomor tiket</label>
        <input id="f-tiket-{{ $jenis }}" type="text" name="tiket" class="form-input" placeholder="{{ $placeholder ?? 'Contoh: PPID-2612-ABC23' }}" value="{{ $ticketVal }}" autocomplete="off" maxlength="32" required>
        <button type="submit" class="btn btn-outline">Cek</button>
    </form>

    <div class="lookup-result" role="status" aria-live="polite" @unless($lookup) hidden @endunless data-lookup-result>
        @if($lookup)
            @if($item)
                <div class="tt-head">
                    <div>
                        <b data-tt-ticket>{{ $item->ticket }}</b>
                        @if(!$isPpid && method_exists($item, 'categoryLabel'))
                            <span class="tt-cat">&middot; {{ $item->categoryLabel() }}</span>
                        @endif
                    </div>
                    <span class="status-pill tt-pill {{ $statusTone }}" data-tt-status>{{ $item->status }}</span>
                </div>

                <ol class="tt-steps" data-tt-steps aria-label="Tahapan proses">
                    @foreach($stepLabels as $idx => $label)
                        @php
                            $num = $idx + 1;
                            $cls = $num < $currentStep ? 'is-done' : ($num === $currentStep ? ($isRejected ? 'is-rejected' : ($isDone ? 'is-done' : 'is-active')) : '');
                        @endphp
                        <li class="{{ $cls }}" data-tt-step="{{ $num }}">
                            <span class="tt-dot" aria-hidden="true">{{ $num < $currentStep || ($num === $currentStep && $isDone && !$isRejected) ? '✓' : $num }}</span>
                            <span class="tt-label">{{ $label }}</span>
                        </li>
                    @endforeach
                </ol>

                <p class="muted-note tt-time" data-tt-time>
                    Dikirim {{ $item->created_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB &middot;
                    Diperbarui {{ $item->updated_at->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i') }} WIB.
                </p>
                <p class="tt-live" data-tt-live @if($isDone) hidden @endif>
                    <span class="tt-pulse" aria-hidden="true"></span>Pembaruan status otomatis aktif
                </p>
            @else
                <p>Nomor tiket <b>{{ $ticketVal }}</b> tidak ditemukan. Periksa kembali penulisannya.</p>
            @endif
        @endif
    </div>
</div>

@once
<script>
(() => {
    const toneOf = (status) => {
        if (status === 'Selesai') return 'is-done';
        if (status === 'Ditolak') return 'is-rejected';
        if (['Diproses', 'Ditindaklanjuti', 'Diverifikasi', 'Ditelaah'].includes(status)) return 'is-progress';
        return 'is-new';
    };

    const syncStepper = (selector, step, rejected, done) => {
        if (!selector || !step) return;
        const list = document.querySelector(selector);
        if (!list) return;
        [...list.querySelectorAll(':scope > li')].forEach((li, idx) => {
            const n = idx + 1;
            li.classList.toggle('is-step-done', n < step || (n === step && done && !rejected));
            li.classList.toggle('is-step-active', n === step && !done);
            li.classList.toggle('is-step-rejected', n === step && rejected);
        });
    };

    document.querySelectorAll('[data-ticket-tracker]').forEach((root) => {
        const ticket = (root.dataset.ticket || '').trim();
        const jenis = root.dataset.jenis || '';
        const endpoint = root.dataset.endpoint || '';
        const stepperSel = root.dataset.stepperTarget || '';
        if (!ticket || !endpoint) return;

        const statusEl = root.querySelector('[data-tt-status]');
        const timeEl = root.querySelector('[data-tt-time]');
        const liveEl = root.querySelector('[data-tt-live]');
        const stepsWrap = root.querySelector('[data-tt-steps]');

        const applyData = (data) => {
            if (!data || !data.found) return;
            if (statusEl) {
                statusEl.textContent = data.status;
                statusEl.className = 'status-pill tt-pill ' + toneOf(data.status);
            }
            if (timeEl && data.created_at && data.updated_at) {
                timeEl.textContent = `Dikirim ${data.created_at} · Diperbarui ${data.updated_at}.`;
            }
            if (stepsWrap && Array.isArray(data.steps)) {
                stepsWrap.querySelectorAll('[data-tt-step]').forEach((li, idx) => {
                    const n = idx + 1;
                    const labelEl = li.querySelector('.tt-label');
                    const dotEl = li.querySelector('.tt-dot');
                    if (labelEl && data.steps[idx]) labelEl.textContent = data.steps[idx];
                    const cls = n < data.step ? 'is-done' : (n === data.step ? (data.rejected ? 'is-rejected' : (data.done ? 'is-done' : 'is-active')) : '');
                    li.className = cls;
                    if (dotEl) dotEl.textContent = (n < data.step || (n === data.step && data.done && !data.rejected)) ? '✓' : String(n);
                });
            }
            syncStepper(stepperSel, data.step, Boolean(data.rejected), Boolean(data.done));
            if (data.done && liveEl) liveEl.hidden = true;
            root.dataset.done = data.done ? '1' : '0';
        };

        const poll = async () => {
            if (document.hidden || root.dataset.done === '1') return;
            try {
                const url = `${endpoint}?jenis=${encodeURIComponent(jenis)}&tiket=${encodeURIComponent(ticket)}`;
                const res = await fetch(url, { headers: { Accept: 'application/json' }, cache: 'no-store' });
                if (res.ok) applyData(await res.json());
            } catch {}
        };

        // Sinkronkan stepper besar saat pertama kali dimuat bila ada tiket aktif.
        const initStep = [...(stepsWrap?.querySelectorAll('[data-tt-step]') || [])].findIndex((el) => el.classList.contains('is-active') || el.classList.contains('is-rejected')) + 1;
        if (initStep > 0) syncStepper(stepperSel, initStep, statusEl?.classList.contains('is-rejected'), root.dataset.done === '1');
        else if (root.dataset.done === '1') syncStepper(stepperSel, 4, statusEl?.classList.contains('is-rejected'), true);

        const timer = setInterval(() => {
            if (root.dataset.done === '1') { clearInterval(timer); return; }
            poll();
        }, 5000);
        document.addEventListener('visibilitychange', () => { if (!document.hidden) poll(); });
    });
})();
</script>
@endonce
