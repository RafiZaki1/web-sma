<?php

namespace App\Http\Controllers;

use App\Http\Requests\ComplaintForm;
use App\Http\Requests\InformationRequestForm;
use App\Http\Requests\TracerForm;
use App\Models\Complaint;
use App\Models\Document;
use App\Models\InformationRequest;
use App\Models\Setting;
use App\Models\TracerResponse;
use App\Support\Sekolah;
use App\Support\Uploads;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** Halaman layanan publik: PPID, pengaduan, layanan alumni + tracer study, sarana prasarana. */
class PublicServiceController extends Controller
{
    private function common(): array
    {
        return [
            'stats' => Setting::values(),
            'readOnly' => Sekolah::formsDisabled(),
            'isPrototype' => Sekolah::isPrototype(),
        ];
    }

    /** Di mode prototipe atau baca saja (Vercel tanpa DB online) formulir tidak menyimpan apa pun. */
    private function guardReadOnly(): ?RedirectResponse
    {
        if (Sekolah::formsDisabled()) {
            // Normalnya formulir demo ditangani JavaScript di browser; ini cadangan bila JS tidak aktif.
            return back()->withInput()->withErrors(['form' => 'Mode demo: data formulir tidak dikirim ke mana pun. Untuk layanan langsung, hubungi sekolah lewat WhatsApp atau datang ke kantor TU.']);
        }

        return null;
    }

    private function done(string $kind, string $reference, string $message): RedirectResponse
    {
        return redirect()->route('layanan.terkirim')->with('submission', compact('kind', 'reference', 'message'));
    }

    /** Notifikasi opsional ke admin (config sekolah.notifikasi.email_admin). Gagal kirim tidak menggagalkan formulir. */
    private function notifyAdmin(string $subject, string $body): void
    {
        $to = config('sekolah.notifikasi.email_admin');
        if (! $to) {
            return;
        }

        try {
            Mail::raw($body."\n\nBuka panel admin: ".url('/admin'), fn ($m) => $m->to($to)->subject($subject));
        } catch (\Throwable $e) {
            Log::warning('Notifikasi formulir gagal dikirim: '.$e->getMessage());
        }
    }

    public function ppid(Request $request): View
    {
        abort_unless(Setting::ppidEnabled(), 404);

        $documents = Document::active()
            ->whereIn('section', ['ppid_berkala', 'ppid_serta_merta', 'ppid_setiap_saat'])
            ->orderBy('sort_order')->orderBy('title')->get()->groupBy('section');

        $lookup = null;
        if ($ticket = strtoupper(trim((string) $request->query('tiket', '')))) {
            $lookup = [
                'ticket' => $ticket,
                'item' => InformationRequest::where('ticket', $ticket)->first(['ticket', 'status', 'created_at', 'updated_at']),
            ];
        }

        return view('pages.ppid', $this->common() + ['documents' => $documents, 'lookup' => $lookup]);
    }

    /** Endpoint JSON ringan (tanpa data pribadi) untuk pembaruan status tiket PPID & Pengaduan otomatis. */
    public function ticketStatus(Request $request): JsonResponse
    {
        $jenis = strtolower(trim((string) $request->query('jenis', '')));
        $ticket = strtoupper(trim((string) $request->query('tiket', '')));

        if (! in_array($jenis, ['ppid', 'pengaduan'], true) || $ticket === '' || strlen($ticket) > 32) {
            return response()->json(['found' => false], 404);
        }

        if ($jenis === 'ppid') {
            if (! Setting::ppidEnabled()) {
                return response()->json(['found' => false], 404);
            }
            $item = InformationRequest::where('ticket', $ticket)->first(['ticket', 'status', 'created_at', 'updated_at']);
            if (! $item) {
                return response()->json(['found' => false, 'ticket' => $ticket]);
            }
            $stepMap = ['Baru' => 1, 'Diverifikasi' => 2, 'Diproses' => 3, 'Selesai' => 4, 'Ditolak' => 4];

            return response()->json([
                'found' => true,
                'ticket' => $item->ticket,
                'status' => $item->status,
                'step' => $stepMap[$item->status] ?? 1,
                'rejected' => $item->status === 'Ditolak',
                'done' => in_array($item->status, ['Selesai', 'Ditolak'], true),
                'steps' => ['Diajukan', 'Diverifikasi', 'Diproses', $item->status === 'Ditolak' ? 'Ditolak' : 'Selesai'],
                'category' => null,
                'created_at' => $item->created_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i').' WIB',
                'updated_at' => $item->updated_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i').' WIB',
            ], 200, ['Cache-Control' => 'no-store, no-cache, must-revalidate']);
        }

        $item = Complaint::where('ticket', $ticket)->first(['ticket', 'category', 'status', 'created_at', 'updated_at']);
        if (! $item) {
            return response()->json(['found' => false, 'ticket' => $ticket]);
        }
        $stepMap = ['Diterima' => 1, 'Ditelaah' => 2, 'Ditindaklanjuti' => 3, 'Selesai' => 4];

        return response()->json([
            'found' => true,
            'ticket' => $item->ticket,
            'status' => $item->status,
            'step' => $stepMap[$item->status] ?? 1,
            'rejected' => false,
            'done' => $item->status === 'Selesai',
            'steps' => Complaint::STATUSES,
            'category' => $item->categoryLabel(),
            'created_at' => $item->created_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i').' WIB',
            'updated_at' => $item->updated_at?->timezone('Asia/Jakarta')->translatedFormat('d F Y, H:i').' WIB',
        ], 200, ['Cache-Control' => 'no-store, no-cache, must-revalidate']);
    }

    public function storePpid(InformationRequestForm $request): RedirectResponse
    {
        abort_unless(Setting::ppidEnabled(), 404);

        if ($blocked = $this->guardReadOnly()) {
            return $blocked;
        }

        $item = InformationRequest::create($request->safe()->except('website'));
        $this->notifyAdmin("Permohonan informasi baru {$item->ticket}", "Dari: {$item->name}\n\n{$item->details}");

        return $this->done('ppid', $item->ticket, 'Permohonan informasi Anda sudah kami terima. Jawaban paling lambat 10 hari kerja melalui email atau WhatsApp yang Anda cantumkan.');
    }

    public function pengaduan(Request $request): View
    {
        $lookup = null;
        if ($ticket = strtoupper(trim((string) $request->query('tiket', '')))) {
            $lookup = ['ticket' => $ticket, 'item' => Complaint::where('ticket', $ticket)->first(['ticket', 'category', 'status', 'created_at', 'updated_at'])];
        }

        return view('pages.pengaduan', $this->common() + ['lookup' => $lookup, 'uploadsEnabled' => self::attachmentsEnabled()]);
    }

    public function storePengaduan(ComplaintForm $request): RedirectResponse
    {
        if ($blocked = $this->guardReadOnly()) {
            return $blocked;
        }

        $data = $request->safe()->except(['website', 'attachment']);
        $data['is_anonymous'] = $request->boolean('is_anonymous');
        if ($data['is_anonymous']) {
            $data['name'] = null;
            $data['contact'] = null;
        }

        if ($request->hasFile('attachment') && self::attachmentsEnabled()) {
            // Lampiran disimpan privat; hanya admin yang bisa membukanya.
            $data['attachment_path'] = $request->file('attachment')->store('pengaduan', self::privateDisk());
        }

        $item = Complaint::create($data);
        $this->notifyAdmin("Pengaduan baru {$item->ticket} ({$item->categoryLabel()})", $item->body);

        return $this->done('pengaduan', $item->ticket, 'Aduan Anda sudah tercatat. Simpan nomor tiket ini untuk memantau status di halaman Pengaduan.');
    }

    public static function privateDisk(): string
    {
        return in_array(Uploads::disk(), ['public', 'database'], true) ? 'local' : Uploads::disk();
    }

    /** Penyimpanan database hanya untuk berkas publik; lampiran privat butuh disk sungguhan. */
    private static function attachmentsEnabled(): bool
    {
        return Uploads::disk() !== 'database' && Uploads::enabled();
    }

    public function alumni(): View
    {
        return view('pages.layanan-alumni', $this->common() + [
            'summary' => TracerResponse::summary((int) config('sekolah.alumni.tracer_min_respons', 10)),
        ]);
    }

    public function storeTracer(TracerForm $request): RedirectResponse
    {
        if ($blocked = $this->guardReadOnly()) {
            return $blocked;
        }

        $data = $request->safe()->except('website');
        $data['contactable'] = $request->boolean('contactable');
        if (! $data['contactable']) {
            $data['contact'] = null;
        }
        $item = TracerResponse::create($data);

        return $this->done('tracer', 'TS-'.str_pad((string) $item->id, 5, '0', STR_PAD_LEFT), 'Terima kasih sudah mengisi tracer study. Data Anda membantu sekolah memetakan perjalanan lulusan.');
    }

    public function sarpras(): View
    {
        return view('pages.sarana-prasarana', $this->common());
    }

    public function terkirim(Request $request): View|RedirectResponse
    {
        $submission = $request->session()->get('submission');
        if (! $submission) {
            return redirect()->route('home');
        }

        return view('pages.terkirim', $this->common() + ['submission' => $submission]);
    }

    /** Admin: buka lampiran pengaduan (privat). */
    public function attachment(int $id)
    {
        $item = Complaint::findOrFail($id);
        abort_unless($item->attachment_path, 404);

        return Storage::disk(self::privateDisk())->response($item->attachment_path);
    }
}
