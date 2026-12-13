@extends('layouts.app')

@section('title', 'Tanya Jawab (FAQ) — SMAN 1 Kota Mojokerto')
@section('meta_description', 'Pertanyaan yang sering diajukan seputar pendaftaran SPMB, Kurikulum Merdeka, ekstrakurikuler, fasilitas, dan layanan SMAN 1 Kota Mojokerto.')

@section('content')
@php
    $faqCategories = $faqs->pluck('category')->filter()->unique()->values();
@endphp

<section class="faq-page-section" id="faq" aria-labelledby="faq-title" data-faq-root>
    <div class="wrap">
        <div class="faq-head" data-reveal>
            <span class="faq-kicker">Tanya Jawab</span>
            <h1 id="faq-title">Pertanyaan yang <span class="faq-accent">Sering Diajukan</span></h1>
            <span class="faq-rule" aria-hidden="true"></span>
            <p class="faq-sub">Jawaban cepat seputar pendaftaran SPMB, Kurikulum Merdeka, ekstrakurikuler, fasilitas, dan layanan Tata Usaha SMAN 1 Kota Mojokerto.</p>
        </div>

        @if($faqCategories->count() > 1)
        <div class="faq-filters" role="tablist" aria-label="Filter kategori pertanyaan">
            <button type="button" class="faq-filter-btn is-active" data-faq-filter="all" role="tab" aria-selected="true">Semua</button>
            @foreach($faqCategories as $cat)
                <button type="button" class="faq-filter-btn" data-faq-filter="{{ $cat }}" role="tab" aria-selected="false">{{ $cat }}</button>
            @endforeach
        </div>
        @endif

        @if($faqs->isEmpty())
            <div class="faq-empty">
                <p>Belum ada daftar pertanyaan yang ditampilkan. Anda dapat mengajukan pertanyaan langsung melalui Kotak Pertanyaan di bawah ini.</p>
            </div>
        @else
            <div class="faq-list">
                @foreach($faqs as $idx => $faq)
                @php $isOpen = $idx === 0; @endphp
                <article class="faq-item{{ $isOpen ? ' is-open' : '' }}" data-faq-item data-faq-cat="{{ $faq->category }}">
                    <h2 class="faq-q-wrap">
                        <button
                            type="button"
                            class="faq-trigger"
                            data-faq-trigger
                            aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                            aria-controls="faq-panel-{{ $faq->id }}"
                        >
                            <span class="faq-num" data-faq-num>{{ $idx + 1 }}.</span>
                            <span class="faq-q-body">
                                <span class="faq-cat">{{ $faq->category }}</span>
                                <span class="faq-q">{{ $faq->question }}</span>
                            </span>
                            <span class="faq-toggle-icon" aria-hidden="true">
                                <svg class="faq-ico-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
                                <svg class="faq-ico-minus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M5 12h14"/></svg>
                            </span>
                        </button>
                    </h2>
                    <div class="faq-panel" id="faq-panel-{{ $faq->id }}" data-faq-panel @if(!$isOpen) hidden @endif>
                        <div class="faq-answer">{!! nl2br(e($faq->answer)) !!}</div>
                    </div>
                </article>
                @endforeach
            </div>
        @endif

        <!-- Kotak CTA: Jangan Ragu untuk Bertanya -->
        <div class="ask-cta-card" data-reveal>
            <div class="ask-cta-inner">
                <h2>Jangan Ragu untuk Bertanya</h2>
                <p>Jika Anda masih memiliki pertanyaan seputar pendaftaran SPMB, kurikulum, atau layanan sekolah, hubungi Service Desk SMAN 1 Kota Mojokerto.</p>
                <div class="ask-cta-actions">
                    <a href="{{ route('kotak-pertanyaan') }}" class="btn-ask-primary">
                        <span>Kotak Pertanyaan</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                    </a>
                    <a href="{{ route('spmb') }}" class="btn-ask-outline">
                        <span>Informasi SPMB</span>
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>
                    </a>
                </div>
            </div>
            <span class="ask-cta-dot" aria-hidden="true"></span>
        </div>
    </div>
</section>

<script>
(() => {
    const root = document.querySelector('[data-faq-root]');
    if (!root) return;
    const items = [...root.querySelectorAll('[data-faq-item]')];
    const filters = [...root.querySelectorAll('[data-faq-filter]')];

    const setOpen = (item, open) => {
        item.classList.toggle('is-open', open);
        const btn = item.querySelector('[data-faq-trigger]');
        const panel = item.querySelector('[data-faq-panel]');
        if (btn) btn.setAttribute('aria-expanded', String(open));
        if (panel) panel.hidden = !open;
    };

    items.forEach((item) => {
        const btn = item.querySelector('[data-faq-trigger]');
        btn?.addEventListener('click', () => {
            const willOpen = !item.classList.contains('is-open');
            items.forEach((other) => {
                if (other !== item) setOpen(other, false);
            });
            setOpen(item, willOpen);
        });
    });

    filters.forEach((btn) => {
        btn.addEventListener('click', () => {
            const cat = btn.dataset.faqFilter || 'all';
            filters.forEach((f) => {
                const active = f === btn;
                f.classList.toggle('is-active', active);
                f.setAttribute('aria-selected', String(active));
            });
            let visibleIndex = 0;
            items.forEach((item) => {
                const show = cat === 'all' || item.dataset.faqCat === cat;
                item.hidden = !show;
                if (show) {
                    visibleIndex += 1;
                    const num = item.querySelector('[data-faq-num]');
                    if (num) num.textContent = `${visibleIndex}.`;
                    setOpen(item, visibleIndex === 1);
                } else {
                    setOpen(item, false);
                }
            });
        });
    });
})();
</script>
@endsection
