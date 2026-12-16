<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\Sekolah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteContentController extends Controller
{
    public const DEFAULT_VISI = 'Meningkatnya kecerdasan, penguasaan IPTEK, keterampilan, budi pekerti luhur, wawasan lingkungan dan global dengan berlandaskan iman dan takwa.';

    public const DEFAULT_MISI = [
        'Menciptakan suasana kondusif untuk pembelajaran yang menghasilkan peserta didik cerdas, terampil, sehat jasmani dan rohani, kreatif, inovatif, produktif, dan berdaya saing.',
        'Menumbuhkan kesadaran warga sekolah akan manfaat positif teknologi dalam aktivitas di sekolah maupun di masyarakat.',
        'Meningkatkan kompetensi peserta didik dalam ilmu pengetahuan yang berwawasan regional, nasional, dan global.',
        'Mengembangkan kompetensi peserta didik dalam ilmu pengetahuan dan teknologi yang peduli serta berbudaya lingkungan.',
        'Mengembangkan bakat, potensi, dan kemampuan peserta didik melalui kegiatan intrakurikuler, ekstrakurikuler, dan pengembangan diri sebagai bekal hidup mandiri.',
        'Mencetak generasi yang terbuka pada pembaruan namun tetap memegang teguh nilai luhur jati diri bangsa.',
        'Mencetak generasi yang melestarikan nilai luhur, kultur, dan budaya daerah setempat.',
        'Meningkatkan kesadaran dan kepedulian warga sekolah dalam melestarikan lingkungan yang sehat, di sekolah maupun di masyarakat.',
        'Mengembangkan pembelajaran berbasis iman dan takwa serta menjunjung nilai luhur budaya masyarakat setempat.',
        'Mengamalkan nilai keagamaan dalam kehidupan sehari-hari di sekolah, keluarga, dan masyarakat.',
    ];

    public function editHome(): View
    {
        $vals = Setting::values();
        $stats = Sekolah::homeStats();

        $cleanStats = [];
        foreach ($stats as $key => $row) {
            $cleanStats[$key] = [
                'nilai' => Sekolah::filled($row['nilai'] ?? '') ? (string) $row['nilai'] : '',
                'label' => (string) ($row['label'] ?? $key),
                'sumber' => (string) ($row['sumber'] ?? ''),
                'tahun' => (string) ($row['tahun'] ?? ''),
            ];
        }

        return view('admin.beranda', [
            'values' => $vals,
            'statsRows' => $cleanStats,
            'stampLinks' => Sekolah::heroStampLinks(),
            'elearningUrl' => Sekolah::value('layanan_digital.elearning_url', ''),
            'cbtUrl' => Sekolah::value('layanan_digital.cbt_url', ''),
            'ppidUrl' => Sekolah::value('layanan_digital.ppid_dindik_url', ''),
        ]);
    }

    public function updateHome(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hero_title' => ['required', 'string', 'max:120'],
            'hero_subtitle' => ['required', 'string', 'max:500'],
            'hero_stamp_show' => ['nullable', 'boolean'],
            'hero_stamp_top' => ['nullable', 'string', 'max:40'],
            'hero_stamp_main' => ['nullable', 'string', 'max:40'],
            'hero_stamp_bottom' => ['nullable', 'string', 'max:40'],
            'stamp_links' => ['nullable', 'array'],
            'stamp_links.*.label' => ['nullable', 'string', 'max:100'],
            'stamp_links.*.url' => ['nullable', 'string', 'max:500', 'regex:/^(\/|https?:\/\/)/i'],
            'stamp_links.*.active' => ['nullable', 'boolean'],
            'home_video_enabled' => ['nullable', 'boolean'],
            'home_video_badge' => ['nullable', 'string', 'max:60'],
            'home_video_title' => ['nullable', 'string', 'max:160'],
            'home_video_description' => ['nullable', 'string', 'max:600'],
            'home_video_url' => ['nullable', 'url', 'max:500'],
            'home_video_channel' => ['nullable', 'string', 'max:120'],
            'home_video_caption' => ['nullable', 'string', 'max:120'],
            'elearning_url' => ['nullable', 'url', 'max:500'],
            'cbt_url' => ['nullable', 'url', 'max:500'],
            'ppid_dindik_url' => ['nullable', 'url', 'max:500'],
            'stats' => ['nullable', 'array'],
            'stats.*.nilai' => ['nullable', 'string', 'max:40'],
            'stats.*.label' => ['nullable', 'string', 'max:100'],
            'stats.*.sumber' => ['nullable', 'string', 'max:120'],
            'stats.*.tahun' => ['nullable', 'string', 'max:40'],
        ]);

        $statsPayload = [];
        foreach (config('sekolah.statistik', []) as $key => $base) {
            $row = $data['stats'][$key] ?? [];
            $statsPayload[$key] = [
                'nilai' => trim((string) ($row['nilai'] ?? '')),
                'label' => trim((string) ($row['label'] ?? $base['label'])),
                'sumber' => trim((string) ($row['sumber'] ?? $base['sumber'])),
                'tahun' => trim((string) ($row['tahun'] ?? ($base['tahun'] ?? ''))),
            ];
        }

        $stampLinksPayload = [];
        foreach ($request->input('stamp_links', []) as $row) {
            if (! is_array($row)) {
                continue;
            }
            $url = trim((string) ($row['url'] ?? ''));
            if ($url === '' || ! preg_match('#^(/|https?://)#i', $url)) {
                continue;
            }
            $stampLinksPayload[] = [
                'label' => trim((string) ($row['label'] ?? '')) ?: $url,
                'url' => $url,
                'active' => ! empty($row['active']) && (string) $row['active'] !== '0',
            ];
        }

        Setting::saveMany([
            'hero_title' => trim($data['hero_title']),
            'hero_subtitle' => trim($data['hero_subtitle']),
            'hero_stamp_show' => $request->boolean('hero_stamp_show') ? '1' : '0',
            'hero_stamp_top' => trim((string) ($data['hero_stamp_top'] ?? '')),
            'hero_stamp_main' => trim((string) ($data['hero_stamp_main'] ?? '')),
            'hero_stamp_bottom' => trim((string) ($data['hero_stamp_bottom'] ?? '')),
            'hero_stamp_links_json' => json_encode($stampLinksPayload, JSON_UNESCAPED_UNICODE),
            'home_video_enabled' => $request->boolean('home_video_enabled') ? '1' : '0',
            'home_video_badge' => trim((string) ($data['home_video_badge'] ?? '')),
            'home_video_title' => trim((string) ($data['home_video_title'] ?? '')),
            'home_video_description' => trim((string) ($data['home_video_description'] ?? '')),
            'home_video_url' => trim((string) ($data['home_video_url'] ?? '')),
            'home_video_channel' => trim((string) ($data['home_video_channel'] ?? '')),
            'home_video_caption' => trim((string) ($data['home_video_caption'] ?? '')),
            'elearning_url' => trim((string) ($data['elearning_url'] ?? '')),
            'cbt_url' => trim((string) ($data['cbt_url'] ?? '')),
            'ppid_dindik_url' => trim((string) ($data['ppid_dindik_url'] ?? '')),
            'home_stats_json' => json_encode($statsPayload, JSON_UNESCAPED_UNICODE),
        ]);

        return back()->with('status', 'Konten Beranda, URL Layanan Digital, dan Statistik Sekolah berhasil disimpan.');
    }

    public function editProfile(): View
    {
        $vals = Setting::values();
        $visi = trim((string) ($vals['profil_visi'] ?? '')) ?: self::DEFAULT_VISI;
        $misi = trim((string) ($vals['profil_misi'] ?? '')) ?: implode("\n", self::DEFAULT_MISI);
        $alumniHighlight = trim((string) ($vals['alumni_highlight'] ?? '')) ?: (string) config('sekolah.alumni.highlight', '');

        return view('admin.profil-sekolah', [
            'visi' => $visi,
            'misi' => $misi,
            'principalVerified' => Sekolah::sambutanTerverifikasi(),
            'alumniHighlight' => $alumniHighlight,
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'profil_visi' => ['required', 'string', 'max:1000'],
            'profil_misi' => ['required', 'string', 'max:5000'],
            'principal_verified' => ['nullable', 'boolean'],
            'alumni_highlight' => ['nullable', 'string', 'max:500'],
        ]);

        Setting::saveMany([
            'profil_visi' => trim($data['profil_visi']),
            'profil_misi' => trim($data['profil_misi']),
            'principal_verified' => $request->boolean('principal_verified') ? '1' : '0',
            'alumni_highlight' => trim((string) ($data['alumni_highlight'] ?? '')),
        ]);

        return back()->with('status', 'Visi, Misi, dan Profil Sekolah berhasil disimpan.');
    }
}
