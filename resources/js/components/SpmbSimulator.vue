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
          <span class="pill-leaf">Kuota: {{ selectedTrack.quota_percent }}% ({{ selectedTrack.quota_seats }} kursi)*</span>
          <h3 style="font-size:26px;margin-top:12px">{{ selectedTrack.name }}</h3>
          <p style="color:var(--muted);margin-top:8px">{{ selectedTrack.description }}</p>

          <div style="margin-top:18px;padding:14px 16px;border-radius:14px;background:var(--sky);display:grid;gap:6px;font-size:14px">
            <div><strong style="color:var(--ink)">Jadwal Pendaftaran:</strong> {{ selectedTrack.schedule }}</div>
            <div><strong style="color:var(--ink)">Dasar Seleksi:</strong> {{ selectedTrack.min_score_info }}</div>
          </div>
          <p class="sim-disclaimer">*Kuota mengacu juknis tahun sebelumnya dan dapat berubah.</p>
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
        <h3 style="font-size:22px;margin-top:10px">Simulasi Pilihan Jalur SPMB</h3>
        <p style="font-size:14px;color:var(--muted);margin-top:4px;margin-bottom:18px">
          Masukkan perkiraan nilai rapor SMP dan jarak rumah untuk melihat jalur yang bisa dipertimbangkan.
        </p>

        <div class="form-group">
          <label for="sim-rapor">Rata-rata nilai rapor SMP (semester 1–5): <b>{{ sim.rapor }}</b></label>
          <input id="sim-rapor" type="range" min="70" max="98" step="0.5" v-model.number="sim.rapor" />
        </div>

        <div class="form-group">
          <label for="sim-distance">Jarak rumah ke SMAN 1 Kota Mojokerto: <b>{{ sim.distance }} meter</b></label>
          <input id="sim-distance" type="range" min="100" max="6000" step="100" v-model.number="sim.distance" />
        </div>

        <div class="form-group">
          <label for="sim-special">Prestasi lomba / KIP-DTKS / mutasi</label>
          <select id="sim-special" v-model="sim.special" class="form-input">
            <option value="none">Tidak ada (Reguler)</option>
            <option value="lomba">Punya Piagam Juara Lomba (Kota/Provinsi/Nasional)</option>
            <option value="afirmasi">Terdaftar KIP / PKH / DTKS</option>
            <option value="mutasi">Mengikuti Pindah Tugas Orang Tua</option>
          </select>
        </div>

        <div style="margin-top:16px;padding:16px;border-radius:14px;background:var(--sun-soft);border:1.5px solid var(--sun)" aria-live="polite">
          <small style="font-weight:700;text-transform:uppercase;color:var(--gold-ink)">Jalur yang bisa dipertimbangkan:</small>
          <h4 style="font-size:19px;margin-top:4px;color:var(--heading)">{{ recommendation.title }}</h4>
          <p style="font-size:14px;color:var(--text);margin-top:4px">{{ recommendation.desc }}</p>
        </div>
        <p class="sim-disclaimer">
          Hasil simulasi hanya perkiraan dan bukan jaminan diterima. Keputusan akhir mengikuti hasil seleksi resmi di spmbjatim.net.
        </p>
      </div>

      <!-- Form Konsultasi Panitia SPMB -->
      <div class="surface-card" id="helpdesk">
        <span class="src">Helpdesk Panitia</span>
        <h3 style="font-size:22px;margin-top:10px">Kirim Pertanyaan ke Panitia SPMB</h3>
        <p style="font-size:14px;color:var(--muted);margin-top:4px;margin-bottom:18px">
          <template v-if="isPrototype">
            Formulir helpdesk &amp; tombol WhatsApp nonaktif pada mode prototipe. Untuk informasi resmi, kunjungi situs sekolah.
          </template>
          <template v-else-if="readOnly">
            Formulir online sedang tidak aktif. Kirim pertanyaan lewat WhatsApp panitia.
          </template>
          <template v-else>
            Pertanyaan Anda tersimpan di sistem sekolah dan akan dijawab panitia lewat WhatsApp.
          </template>
        </p>

        <form @submit.prevent="submitInquiry" novalidate>
          <fieldset class="proto-fieldset" :disabled="readOnly || isPrototype">
          <div class="form-group">
            <label for="inq-name">Nama lengkap calon siswa / orang tua</label>
            <input id="inq-name" v-model="form.name" type="text" class="form-input" required maxlength="120" autocomplete="name" placeholder="Contoh: Budi Santoso" :aria-invalid="!!errors.name" aria-describedby="inq-name-err" />
            <small v-if="errors.name" id="inq-name-err" class="field-error">{{ errors.name }}</small>
          </div>
          <div style="display:grid;grid-template-columns:minmax(0,1fr) minmax(0,1fr);gap:12px">
            <div class="form-group">
              <label for="inq-school">Asal SMP/MTs</label>
              <input id="inq-school" v-model="form.school_origin" type="text" class="form-input" required maxlength="120" autocomplete="organization" placeholder="SMPN 1 Mojokerto" :aria-invalid="!!errors.school_origin" aria-describedby="inq-school-err" />
              <small v-if="errors.school_origin" id="inq-school-err" class="field-error">{{ errors.school_origin }}</small>
            </div>
            <div class="form-group">
              <label for="inq-wa">Nomor WhatsApp</label>
              <input id="inq-wa" v-model="form.whatsapp" type="tel" inputmode="tel" class="form-input" required maxlength="30" autocomplete="tel" placeholder="0812xxxxxxxx" :aria-invalid="!!errors.whatsapp" aria-describedby="inq-wa-err" />
              <small v-if="errors.whatsapp" id="inq-wa-err" class="field-error">{{ errors.whatsapp }}</small>
            </div>
          </div>
          <div class="form-group">
            <label for="inq-track">Jalur yang diminati</label>
            <select id="inq-track" v-model="form.track_interest" class="form-input" required>
              <option v-for="t in tracks" :key="t.code" :value="t.name">{{ t.name }}</option>
            </select>
          </div>
          <div class="form-group">
            <label for="inq-question">Pertanyaan / kendala</label>
            <textarea id="inq-question" v-model="form.question" rows="3" class="form-input" required maxlength="1000" placeholder="Tulis pertanyaan seputar berkas, wilayah domisili, atau jadwal..." :aria-invalid="!!errors.question" aria-describedby="inq-question-err"></textarea>
            <small v-if="errors.question" id="inq-question-err" class="field-error">{{ errors.question }}</small>
          </div>
          <div class="hp-field" aria-hidden="true">
            <label for="inq-website">Jangan diisi</label>
            <input id="inq-website" v-model="form.website" type="text" tabindex="-1" autocomplete="off" />
          </div>

          <div v-if="submitSuccess" role="status" style="padding:12px 14px;border-radius:12px;background:var(--leaf-soft);color:var(--leaf);font-size:14px;font-weight:600;margin-bottom:14px">
            {{ submitSuccess }}
          </div>
          <div v-if="submitError" role="alert" style="padding:12px 14px;border-radius:12px;background:var(--sun-soft);color:#5c4400;font-size:14px;font-weight:600;margin-bottom:14px">
            {{ submitError }}
          </div>

          <div style="display:flex;gap:10px;flex-wrap:wrap">
            <button v-if="!readOnly && !isPrototype" type="submit" class="btn btn-ink" :disabled="submitting">
              {{ submitting ? 'Menyimpan…' : 'Kirim ke panitia' }}
            </button>
            <a v-if="isPrototype" :href="officialUrl" target="_blank" rel="noopener" class="btn btn-outline">
              Kunjungi situs resmi sekolah &nearr;
            </a>
            <a v-else :href="waDirectUrl" target="_blank" rel="noopener" class="btn btn-sun">
              Chat Langsung via WhatsApp
            </a>
          </div>
          </fieldset>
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
    default: '',
  },
  readOnly: {
    type: Boolean,
    default: false,
  },
  isPrototype: {
    type: Boolean,
    default: false,
  },
  officialUrl: {
    type: String,
    default: 'https://sman1mojokerto.sch.id/',
  },
});

const selectedTrack = ref(props.tracks[0] || null);
const checkedReqs = reactive({});

const sim = reactive({
  rapor: 87.5,
  distance: 1400,
  special: 'none',
});

const trackName = (code, fallback) => props.tracks.find((t) => t.code === code)?.name || fallback;
const trackQuota = (code) => {
  const t = props.tracks.find((x) => x.code === code);
  return t ? ` (kuota acuan ${t.quota_percent}%)` : '';
};

// Bahasa netral: simulasi hanya memberi arah, bukan kepastian diterima.
const recommendation = computed(() => {
  if (sim.special === 'afirmasi') {
    return {
      title: trackName('afirmasi', 'Jalur Afirmasi') + trackQuota('afirmasi'),
      desc: 'Anda berpeluang mendaftar lewat jalur afirmasi dengan bukti KIP/PKH/DTKS yang masih aktif. Pertimbangkan juga jalur domisili atau nilai akademik sebagai pilihan lain sesuai juknis.',
    };
  }
  if (sim.special === 'lomba') {
    return {
      title: trackName('prestasi_lomba', 'Jalur Prestasi Lomba') + trackQuota('prestasi_lomba'),
      desc: 'Piagam kejuaraan resmi bisa dipertimbangkan untuk jalur prestasi lomba. Siapkan piagam asli dan surat keterangan penyelenggara, lalu cek ketentuan bobot piagam di juknis.',
    };
  }
  if (sim.special === 'mutasi') {
    return {
      title: trackName('mutasi', 'Jalur Mutasi') + trackQuota('mutasi'),
      desc: 'Bila orang tua pindah tugas, jalur mutasi bisa dipertimbangkan dengan SK pindah tugas dan surat keterangan domisili terbaru.',
    };
  }
  if (sim.distance <= 1800) {
    return {
      title: trackName('domisili', 'Jalur Domisili') + trackQuota('domisili'),
      desc: `Dengan jarak sekitar ${sim.distance} m, jalur domisili bisa dipertimbangkan bila alamat KK berada di wilayah yang ditetapkan juknis. Pertimbangkan juga jalur nilai akademik.`,
    };
  }
  if (sim.rapor >= 86) {
    return {
      title: trackName('prestasi_akademik', 'Jalur Prestasi Nilai Akademik') + trackQuota('prestasi_akademik'),
      desc: `Dengan rata-rata rapor ${sim.rapor}, jalur nilai akademik bisa dipertimbangkan. Peringkat akhir bergantung pada nilai seluruh pendaftar.`,
    };
  }
  return {
    title: 'Jalur nilai akademik dan domisili',
    desc: 'Pertimbangkan mendaftar di jalur nilai akademik, lalu pantau jalur domisili sesuai urutan tahapan di juknis. Konsultasikan pilihan Anda dengan panitia.',
  };
});

const form = reactive({
  name: '',
  school_origin: '',
  whatsapp: '',
  track_interest: props.tracks[0]?.name || 'Jalur Domisili (Wilayah)',
  question: '',
  website: '',
});
const errors = reactive({});

const submitting = ref(false);
const submitSuccess = ref('');
const submitError = ref('');

const submitInquiry = async () => {
  submitSuccess.value = '';
  submitError.value = '';
  Object.keys(errors).forEach((k) => delete errors[k]);
  const required = { name: 'Nama wajib diisi.', school_origin: 'Asal sekolah wajib diisi.', whatsapp: 'Nomor WhatsApp wajib diisi.', question: 'Pertanyaan wajib diisi.' };
  Object.entries(required).forEach(([k, msg]) => { if (!String(form[k]).trim()) errors[k] = msg; });
  if (form.whatsapp && !/^[0-9+\-\s]{8,30}$/.test(form.whatsapp)) errors.whatsapp = 'Gunakan angka saja, mis. 081234567890.';
  if (Object.keys(errors).length) {
    submitError.value = 'Periksa kembali isian yang ditandai.';
    return;
  }
  submitting.value = true;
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
      submitSuccess.value = data.reference ? `${data.message} Nomor referensi: ${data.reference}.` : data.message;
      form.question = '';
    } else if (res.status === 422 && data.errors) {
      Object.entries(data.errors).forEach(([k, v]) => { errors[k] = v[0]; });
      submitError.value = data.message || 'Periksa kembali isian yang ditandai.';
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
