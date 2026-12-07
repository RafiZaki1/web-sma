// Kelas Tailwind dan label yang dipakai bersama halaman publik dan admin.
export const btnPrimary = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-lg bg-accent px-4 py-2 text-sm font-semibold text-white hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-45';
export const btn = 'inline-flex min-h-11 items-center justify-center gap-2 rounded-lg border border-solid border-line bg-surface px-4 py-2 text-sm font-semibold text-fg hover:bg-subtle disabled:cursor-not-allowed disabled:opacity-45';
export const btnDanger = 'inline-flex min-h-11 items-center justify-center rounded-lg border border-solid border-rose-200 bg-rose-50 px-4 py-2 text-sm font-semibold text-rose-800 hover:bg-rose-100 disabled:cursor-not-allowed disabled:opacity-45';
const control = 'rounded-lg border border-solid border-line bg-surface px-3 py-2 text-fg';
export const input = `w-full min-h-11 text-sm ${control}`;
export const inputAuto = `w-auto min-h-11 pr-10 text-sm ${control}`;
// Teks 16px: Safari di iPhone memperbesar halaman saat isian di bawah ukuran itu difokuskan.
export const inputLarge = `w-full min-h-12 text-base ${control}`;
export const label = 'mb-1.5 block text-sm font-semibold text-fg';
export const th = 'px-4 py-3 text-left text-xs font-semibold text-fg-muted';
export const td = 'border-0 border-t border-solid border-line px-4 py-3 align-top text-sm';

const emerald = 'border-emerald-200 bg-emerald-50 text-emerald-800';
const rose = 'border-rose-200 bg-rose-50 text-rose-800';
const amber = 'border-amber-200 bg-amber-50 text-amber-800';
const orange = 'border-orange-200 bg-orange-50 text-orange-800';
const zinc = 'border-zinc-200 bg-zinc-100 text-zinc-700';

export const statuses = {
    VERIFIED: { label: 'Benar', tone: emerald },
    FALSE: { label: 'Hoaks', tone: rose },
    UNCONFIRMED: { label: 'Belum terkonfirmasi', tone: amber },
};

export const risks = {
    CLEAN: { label: 'Aman', tone: emerald },
    UNVERIFIED: { label: 'Belum diperiksa', tone: zinc },
    SUSPICIOUS: { label: 'Mencurigakan', tone: orange },
};

export const tones = { emerald, rose, amber, orange, zinc };

const dateFormat = new Intl.DateTimeFormat('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
const timeFormat = new Intl.DateTimeFormat('id-ID', { dateStyle: 'medium', timeStyle: 'short' });
export const formatDate = (value) => (value ? dateFormat.format(new Date(value)) : '');
export const formatTime = (value) => (value ? timeFormat.format(new Date(value)) : '');

/** navigator.clipboard hanya ada di HTTPS/localhost; domain .test Laragon memakai jalur cadangan. */
export const copyText = async (text, host) => {
    if (navigator.clipboard && window.isSecureContext) {
        await navigator.clipboard.writeText(text);
        return true;
    }
    const area = document.createElement('textarea');
    area.value = text;
    area.setAttribute('readonly', '');
    area.style.position = 'fixed';
    area.style.opacity = '0';
    // Di dalam <dialog> modal, elemen di luar dialog tidak bisa difokuskan.
    (host || document.body).appendChild(area);
    area.select();
    const ok = document.execCommand('copy');
    area.remove();
    return ok;
};
