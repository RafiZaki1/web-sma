<template>
  <div style="display:grid;grid-template-columns:minmax(0,1fr);gap:32px">
    <!-- Tab Selector Jalur SPMB -->
    <div class="surface-card" style="background:var(--paper);padding:28px">
      <div class="filter-bar">
        <button
          v-for="track in tracks"
          :key="track.code"
          type="button"
          class="pill-btn"
          :class="{ active: selectedTrack.code === track.code }"
          @click="selectedTrack = track"
        >
          {{ track.name }} ({{ track.quota_percent }}%)
        </button>
      </div>

      <div v-if="selectedTrack" class="grid-2" style="align-items:start;margin-top:16px">
        <div>
          <span class="pill-leaf">Kuota: {{ selectedTrack.quota_percent }}% ({{ selectedTrack.quota_seats }} Kursi)</span>
          <h3 style="font-size:26px;margin-top:12px">{{ selectedTrack.name }}</h3>
          <p style="color:var(--muted);margin-top:8px">{{ selectedTrack.description }}</p>

          <div style="margin-top:18px;padding:14px 16px;border-radius:14px;background:var(--sky);display:grid;gap:6px;font-size:14px">
            <div><strong style="color:var(--ink)">Jadwal Pendaftaran:</strong> {{ selectedTrack.schedule }}</div>
            <div><strong style="color:var(--ink)">Dasar Seleksi:</strong> {{ selectedTrack.min_score_info }}</div>
          </div>
        </div>

        <div style="background:var(--surface);padding:20px;border-radius:16px;border:1px solid var(--line)">
          <h4 style="font-size:16px;margin-bottom:12px">Checklist Dokumen Persyaratan</h4>
          <p style="font-size:13px;color:var(--muted);margin-bottom:12px">Centang berkas yang sudah Anda siapkan:</p>
          <ul style="list-style:none;display:grid;gap:10px">
            <li
              v-for="(req, idx) in selectedTrack.requirements"
              :key="idx"
              style="display:flex;gap:10px;align-items:flex-start;font-size:14px"
            >
              <input
                type="checkbox"
                :id="'req-' + idx"
                v-model="checkedReqs[selectedTrack.code + '-' + idx]"
                style="margin-top:4px;width:17px;height:17px;accent-color:var(--ink)"
              />
              <label :for="'req-' + idx" style="cursor:pointer">{{ req }}</label>
            </li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Kalkulator Simulasi Peluang & Rekomendasi Jalur + Form Tanya Panitia -->
    <div class="grid-2">
      <!-- Simulasi Rekomendasi Jalur -->
      <div class="surface-card">
        <span class="src">Simulasi Interaktif</span>
        <h3 style="font-size:22px;margin-top:10px">Simulasi Rekomendasi Jalur SPMB</h3>
        <p style="font-size:14px;color:var(--muted);margin-top:4px;margin-bottom:18px">
          Masukkan estimasi nilai rata-rata rapor SMP dan jarak domisili untuk melihat rekomendasi jalur pendaftaran paling optimal.
        </p>

        <div class="form-group">
          <label>Rata-rata Nilai Rapor SMP (Semester 1–5): <b>{{ sim.rapor }}</b></label>
          <input type="range" min="70" max="98" step="0.5" v-model.number="sim.rapor" />
        </div>

        <div class="form-group">
          <label>Jarak Rumah ke SMAN 1 Kota Mojokerto: <b>{{ sim.distance }} meter</b></label>
          <input type="range" min="100" max="6000" step="100" v-model.number="sim.distance" />
        </div>

        <div class="form-group">
          <label>Kepemilikan Prestasi Lomba / KIP-DTKS</label>
          <select v-model="sim.special" class="form-input">
            <option value="none">Tidak ada (Reguler)</option>
            <option value="lomba">Punya Piagam Juara Lomba (Kota/Provinsi/Nasional)</option>
            <option value="afirmasi">Terdaftar KIP / PKH / DTKS</option>
            <option value="mutasi">Mengikuti Pindah Tugas Orang Tua</option>
          </select>
        </div>

        <div style="margin-top:16px;padding:16px;border-radius:14px;background:var(--sun-soft);border:1.5px solid var(--sun)">
          <small style="font-weight:700;text-transform:uppercase;color:var(--gold-ink)">Rekomendasi Utama Anda:</small>
          <h4 style="font-size:19px;margin-top:4px;color:var(--heading)">{{ recommendation.title }}</h4>
          <p style="font-size:14px;color:var(--text);margin-top:4px">{{ recommendation.desc }}</p>
        </div>
      </div>

      <!-- Form Konsultasi Panitia SPMB -->
      <div class="surface-card">
        <span class="src">Helpdesk Panitia</span>
        <h3 style="font-size:22px;margin-top:10px">Kirim Pertanyaan ke Panitia SPMB</h3>
        <p style="font-size:14px;color:var(--muted);margin-top:4px;margin-bottom:18px">
          Pertanyaan Anda tersimpan di sistem sekolah dan dapat langsung diteruskan ke WhatsApp resmi panitia.
        </p>

        <form @submit.prevent="submitInquiry">
          <div class="form-group">
            <label>Nama Lengkap Calon Siswa / Orang Tua</label>
            <input v-model="form.name" type="text" class="form-input" required placeholder="Contoh: Budi Santoso" />
          </div>
          <div style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:12px">
            <div class="form-group">
              <label>Asal SMP/MTs</label>
              <input v-model="form.school_origin" type="text" class="form-input" required placeholder="SMPN 1 Mojokerto" />
            </div>
            <div class="form-group">
              <label>Nomor WhatsApp</label>
              <input v-model="form.whatsapp" type="tel" class="form-input" required placeholder="0812xxxxxxxx" />
            </div>
          </div>
          <div class="form-group">
            <label>Jalur yang Diminati</label>
            <select v-model="form.track_interest" class="form-input" required>
              <option v-for="t in tracks" :key="t.code" :value="t.name">{{ t.name }}</option>
            </select>
          </div>
          <div class="form-group">
            <label>Pertanyaan / Kendala</label>
            <textarea v-model="form.question" rows="3" class="form-input" required placeholder="Tulis pertanyaan seputar berkas, rayon, atau jadwal..."></textarea>
          </div>

          <div v-if="submitSuccess" style="padding:12px 14px;border-radius:12px;background:var(--leaf-soft);color:var(--leaf);font-size:14px;font-weight:600;margin-bottom:14px">
            {{ submitSuccess }}
          </div>
          <div v-if="submitError" role="alert" style="padding:12px 14px;border-radius:12px;background:var(--sun-soft);color:#5c4400;font-size:14px;font-weight:600;margin-bottom:14px">
            {{ submitError }}
          </div>

          <div style="display:flex;gap:10px;flex-wrap:wrap">
            <button type="submit" class="btn btn-ink" :disabled="submitting">
              {{ submitting ? 'Menyimpan...' : 'Kirim ke Sistem Panitia' }}
            </button>
            <a :href="waDirectUrl" target="_blank" rel="noopener" class="btn btn-sun">
              Chat Langsung via WhatsApp
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed } from 'vue';

const props = defineProps({
  tracks: {
    type: Array,
    default: () => [],
  },
  whatsappNumber: {
    type: String,
    default: '6281330243882',
  },
});

const selectedTrack = ref(props.tracks[0] || null);
const checkedReqs = reactive({});

const sim = reactive({
  rapor: 87.5,
  distance: 1400,
  special: 'none',
});

const recommendation = computed(() => {
  if (sim.special === 'afirmasi') {
    return {
      title: 'Tahap 1 — Jalur Afirmasi (Kuota 30%)',
      desc: 'Manfaatkan pendaftaran Tahap 1 dengan melampirkan bukti KIP/PKH/DTKS aktif. Apabila belum lolos di Tahap 1, Anda masih bisa mendaftar di Tahap 2 & 3.',
    };
  }
  if (sim.special === 'lomba') {
    return {
      title: 'Tahap 1 — Jalur Prestasi Lomba (Kuota 5%)',
      desc: 'Sertifikat juara Anda memiliki bobot poin tinggi di Tahap 1. Siapkan legalisir piagam dan foto dokumentasi kejuaraan.',
    };
  }
  if (sim.special === 'mutasi') {
    return {
      title: 'Tahap 1 — Jalur Mutasi Tugas Orang Tua (Kuota 5%)',
      desc: 'Gunakan SK Pindah Tugas orang tua dan Surat Keterangan Domisili terbaru pada pendaftaran Tahap 1.',
    };
  }
  if (sim.distance <= 1800) {
    return {
      title: 'Tahap 3 — Jalur Domisili / Zonasi (Kuota 35%)',
      desc: `Jarak rumah Anda (${sim.distance} m) sangat kompetitif untuk radius domisili SMAN 1 Kota Mojokerto. Anda juga disarankan mencoba Jalur Prestasi Nilai Akademik di Tahap 2 terlebih dahulu.`,
    };
  }
  if (sim.rapor >= 86) {
    return {
      title: 'Tahap 2 — Jalur Prestasi Nilai Akademik (Kuota 25%)',
      desc: `Rata-rata rapor Anda (${sim.rapor}) berada di rentang kompetitif untuk bersaing pada pemeringkatan nilai gabungan rapor SMP.`,
    };
  }
  return {
    title: 'Kombinasi Tahap 2 (Nilai Akademik) & Tahap 3 (Domisili)',
    desc: 'Ikuti seleksi Tahap 2 terlebih dahulu untuk memaksimalkan peluang nilai rapor, lalu pantau sebaran jarak pada Tahap 3.',
  };
});

const form = reactive({
  name: '',
  school_origin: '',
  whatsapp: '',
  track_interest: props.tracks[0]?.name || 'Jalur Domisili (Wilayah)',
  question: '',
});

const submitting = ref(false);
const submitSuccess = ref('');
const submitError = ref('');

const submitInquiry = async () => {
  submitting.value = true;
  submitSuccess.value = '';
  submitError.value = '';
  try {
    const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    const res = await fetch('/api/portal/spmb-inquiry', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': token || '',
      },
      body: JSON.stringify(form),
    });
    const data = await res.json().catch(() => ({}));
    if (res.ok) {
      submitSuccess.value = data.message;
      form.question = '';
    } else {
      submitError.value = data.message || 'Pertanyaan belum terkirim. Silakan coba lagi atau hubungi lewat WhatsApp.';
    }
  } catch (e) {
    submitError.value = 'Koneksi bermasalah. Silakan hubungi Panitia SPMB lewat WhatsApp.';
  } finally {
    submitting.value = false;
  }
};

const waDirectUrl = computed(() => {
  const text = `Halo Panitia SPMB SMAN 1 Kota Mojokerto, saya ${form.name || 'Calon Siswa'} dari ${form.school_origin || 'SMP'} ingin bertanya mengenai ${form.track_interest}: ${form.question}`;
  return `https://wa.me/${props.whatsappNumber}?text=${encodeURIComponent(text)}`;
});
</script>
