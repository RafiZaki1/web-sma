<template>
  <div class="spmb-app">
    <!-- 1. Jalur & kuota -->
    <section class="surface-card spmb-tracks" aria-labelledby="jalur-title">
      <h2 id="jalur-title" class="spmb-block-title">Jalur &amp; kuota</h2>
      <div class="filter-bar chip-scroll" role="tablist" aria-label="Pilih jalur SPMB">
        <button
          v-for="track in tracks"
          :key="track.code"
          type="button"
          role="tab"
          class="pill-btn"
          :id="'tab-' + track.code"
          :aria-selected="selectedTrack?.code === track.code"
          :aria-controls="'panel-jalur'"
          :class="{ active: selectedTrack?.code === track.code }"
          @click="selectedTrack = track"
        >
          {{ shortName(track.name) }} <small>{{ track.quota_percent }}%</small>
        </button>
      </div>

      <div v-if="selectedTrack" id="panel-jalur" role="tabpanel" class="grid-2 spmb-track-panel" :aria-labelledby="'tab-' + selectedTrack.code">
        <div>
          <span class="pill-leaf">Kuota {{ selectedTrack.quota_percent }}% · {{ selectedTrack.quota_seats }} kursi*</span>
          <h3>{{ selectedTrack.name }}</h3>
          <p class="muted">{{ selectedTrack.description }}</p>
          <dl class="spmb-facts">
            <div><dt>Dasar seleksi</dt><dd>{{ selectedTrack.min_score_info }}</dd></div>
          </dl>
          <p class="sim-disclaimer">*Kuota mengacu juknis 2026 dan dapat berubah.</p>
        </div>
        <div class="spmb-req-box">
          <h4>Persyaratan jalur ini</h4>
          <ul class="check-list">
            <li v-for="(req, idx) in selectedTrack.requirements" :key="idx">{{ req }}</li>
          </ul>
        </div>
      </div>
    </section>

    <!-- 2. Simulasi jalur -->
    <section id="simulasi" class="surface-card spmb-sim" aria-labelledby="sim-title">
      <div class="spmb-sim-head">
        <div>
          <span class="src">Simulasi jalur</span>
          <h2 id="sim-title" class="spmb-block-title">Jalur mana yang paling sesuai?</h2>
          <p class="muted">Isi data berikut. Sistem mencocokkan dengan syarat tiap jalur lalu menyusun rekomendasi dan daftar dokumen yang perlu disiapkan.</p>
        </div>
      </div>

      <form class="spmb-sim-grid" novalidate @submit.prevent="runSimulation">
        <fieldset class="sim-group">
          <legend>1. Domisili</legend>
          <div class="form-group">
            <label for="sim-wilayah">Alamat di Kartu Keluarga</label>
            <select id="sim-wilayah" v-model="sim.wilayah" class="form-input">
              <option value="kota">Kota Mojokerto</option>
              <option value="kabupaten">Kabupaten Mojokerto</option>
              <option value="luar">Di luar Mojokerto</option>
            </select>
          </div>
          <div class="form-group">
            <label for="sim-jarak">Perkiraan jarak rumah ke sekolah (km)</label>
            <input id="sim-jarak" v-model="sim.jarak" type="number" inputmode="decimal" min="0" max="100" step="0.1" class="form-input" :aria-invalid="!!errors.jarak" aria-describedby="sim-jarak-hint sim-jarak-err" />
            <small id="sim-jarak-hint" class="field-hint">Contoh: 1,8. Cek di Google Maps dari rumah ke Jl. Irian Jaya No. 1.</small>
            <small v-if="errors.jarak" id="sim-jarak-err" class="field-error">{{ errors.jarak }}</small>
          </div>
          <div class="form-group form-check">
            <input id="sim-kk" v-model="sim.kkSetahun" type="checkbox" />
            <label for="sim-kk">KK diterbitkan minimal 1 tahun sebelum pendaftaran</label>
          </div>
        </fieldset>

        <fieldset class="sim-group">
          <legend>2. Bantuan sosial &amp; kondisi khusus</legend>
          <div class="form-group form-check" v-for="opt in afirmasiOptions" :key="opt.value">
            <input :id="'sim-af-' + opt.value" v-model="sim.afirmasi" type="checkbox" :value="opt.value" />
            <label :for="'sim-af-' + opt.value">{{ opt.label }}</label>
          </div>
          <div class="form-group">
            <label for="sim-mutasi">Pekerjaan orang tua</label>
            <select id="sim-mutasi" v-model="sim.mutasi" class="form-input">
              <option value="">Tidak ada kondisi khusus</option>
              <option value="pindah">Pindah tugas ke Mojokerto (maks. 1 tahun terakhir)</option>
              <option value="guru">Guru/tenaga kependidikan SMAN 1 Kota Mojokerto</option>
            </select>
          </div>
        </fieldset>

        <fieldset class="sim-group">
          <legend>3. Akademik &amp; prestasi</legend>
          <div class="form-group">
            <label for="sim-rapor">Rata-rata nilai rapor semester 1–5</label>
            <input id="sim-rapor" v-model="sim.rapor" type="number" inputmode="decimal" min="0" max="100" step="0.01" class="form-input" :aria-invalid="!!errors.rapor" aria-describedby="sim-rapor-err" />
            <small v-if="errors.rapor" id="sim-rapor-err" class="field-error">{{ errors.rapor }}</small>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="sim-lomba">Prestasi lomba tertinggi</label>
              <select id="sim-lomba" v-model="sim.lomba" class="form-input">
                <option value="">Tidak ada</option>
                <option value="kota">Kota/Kabupaten</option>
                <option value="provinsi">Provinsi</option>
                <option value="nasional">Nasional</option>
                <option value="internasional">Internasional</option>
              </select>
            </div>
            <div class="form-group">
              <label for="sim-juara">Peringkat</label>
              <select id="sim-juara" v-model="sim.juara" class="form-input" :disabled="!sim.lomba">
                <option value="1">Juara 1</option>
                <option value="2">Juara 2</option>
                <option value="3">Juara 3</option>
                <option value="lain">Harapan/peserta</option>
              </select>
            </div>
          </div>
          <div class="form-group form-check" v-if="sim.lomba">
            <input id="sim-baru" v-model="sim.lombaBaru" type="checkbox" />
            <label for="sim-baru">Piagam terbit dalam 3 tahun terakhir</label>
          </div>
        </fieldset>

        <div class="sim-submit">
          <button type="submit" class="btn btn-sun">Lihat rekomendasi jalur</button>
          <button type="button" class="btn btn-outline" @click="resetSimulation">Atur ulang</button>
        </div>
      </form>

      <div ref="resultBox" class="sim-result" tabindex="-1" aria-live="polite">
        <p v-if="!result" class="sim-result-empty">Hasil rekomendasi tampil di sini setelah Anda menekan <b>Lihat rekomendasi jalur</b>.</p>
        <template v-else>
          <h3>Rekomendasi untuk Anda</h3>
          <ol class="sim-ranking">
            <li v-for="item in result.ranking" :key="item.code" :class="'is-' + item.level">
              <div class="sim-rank-head">
                <b>{{ item.name }}</b>
                <span class="sim-badge">{{ levelLabel[item.level] }}</span>
              </div>
              <p>{{ item.reason }}</p>
              <small v-if="item.quota">Kuota acuan {{ item.quota }}%</small>
            </li>
          </ol>

          <div class="sim-docs">
            <div class="sim-docs-head">
              <h4>Dokumen yang perlu disiapkan</h4>
              <button type="button" class="pill-btn" @click="printChecklist">Cetak checklist</button>
            </div>
            <p class="muted">Untuk jalur: {{ result.docTracks.join(', ') }}.</p>
            <ul class="sim-doc-list">
              <li v-for="(doc, i) in result.documents" :key="doc">
                <input :id="'doc-' + i" type="checkbox" v-model="docChecked[doc]" />
                <label :for="'doc-' + i">{{ doc }}</label>
              </li>
            </ul>
            <p class="sim-progress">{{ checkedCount }} dari {{ result.documents.length }} dokumen siap</p>
          </div>
          <p class="sim-disclaimer">Simulasi ini memberi arah berdasarkan syarat umum juknis 2026, bukan jaminan diterima. Keputusan akhir mengikuti hasil seleksi resmi di spmbjatim.net.</p>
        </template>
      </div>
    </section>

    <!-- 3. Helpdesk -->
    <section id="helpdesk" class="surface-card spmb-help" aria-labelledby="help-title">
      <div>
        <span class="src">Helpdesk panitia</span>
        <h2 id="help-title" class="spmb-block-title">Tanya panitia SPMB</h2>
        <p class="muted">Pertanyaan tercatat dan dijawab panitia lewat WhatsApp pada jam layanan. Perlu jawaban cepat? Chat langsung.</p>
        <a :href="waDirectUrl" target="_blank" rel="noopener" class="btn btn-wa">Chat WhatsApp panitia<span class="sr-only"> (membuka WhatsApp)</span></a>
      </div>

      <div v-if="submitSuccess" class="form-success" role="status" tabindex="-1" ref="successBox">
        <span class="success-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12 5 5L20 7" /></svg></span>
        <h3>Pertanyaan terkirim</h3>
        <p>{{ submitSuccess }}</p>
        <p class="reference-box">Nomor referensi<br /><b>{{ reference }}</b></p>
        <p v-if="demoMode" class="demo-note">Mode demo: pertanyaan tidak dikirim atau disimpan.</p>
        <button type="button" class="btn btn-outline" @click="newQuestion">Kirim pertanyaan lain</button>
      </div>

      <form v-else novalidate @submit.prevent="submitInquiry">
        <p v-if="demoMode" class="demo-note">Mode demo: isian divalidasi seperti aslinya, tetapi tidak dikirim atau disimpan.</p>
        <div v-if="submitError" class="form-alert is-error" role="alert">{{ submitError }}</div>
        <div class="form-group">
          <label for="inq-name">Nama calon siswa / orang tua *</label>
          <input id="inq-name" v-model="form.name" type="text" class="form-input" maxlength="120" autocomplete="name" :aria-invalid="!!errors.name" aria-describedby="inq-name-err" />
          <small v-if="errors.name" id="inq-name-err" class="field-error">{{ errors.name }}</small>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label for="inq-school">Asal SMP/MTs *</label>
            <input id="inq-school" v-model="form.school_origin" type="text" class="form-input" maxlength="120" autocomplete="organization" :aria-invalid="!!errors.school_origin" aria-describedby="inq-school-err" />
            <small v-if="errors.school_origin" id="inq-school-err" class="field-error">{{ errors.school_origin }}</small>
          </div>
          <div class="form-group">
            <label for="inq-wa">Nomor WhatsApp *</label>
            <input id="inq-wa" v-model="form.whatsapp" type="tel" inputmode="tel" class="form-input" maxlength="30" autocomplete="tel" placeholder="0812xxxxxxxx" :aria-invalid="!!errors.whatsapp" aria-describedby="inq-wa-err" />
            <small v-if="errors.whatsapp" id="inq-wa-err" class="field-error">{{ errors.whatsapp }}</small>
          </div>
        </div>
        <div class="form-group">
          <label for="inq-track">Jalur yang diminati</label>
          <select id="inq-track" v-model="form.track_interest" class="form-input">
            <option v-for="t in tracks" :key="t.code" :value="t.name">{{ t.name }}</option>
          </select>
        </div>
        <div class="form-group">
          <label for="inq-question">Pertanyaan *</label>
          <textarea id="inq-question" v-model="form.question" rows="3" class="form-input" maxlength="1000" :aria-invalid="!!errors.question" aria-describedby="inq-question-err"></textarea>
          <small v-if="errors.question" id="inq-question-err" class="field-error">{{ errors.question }}</small>
        </div>
        <div class="hp-field" aria-hidden="true">
          <label for="inq-website">Jangan diisi</label>
          <input id="inq-website" v-model="form.website" type="text" tabindex="-1" autocomplete="off" />
        </div>
        <button type="submit" class="btn btn-ink" :disabled="submitting" :aria-busy="submitting">
          <span v-if="submitting" class="spinner" aria-hidden="true"></span>{{ submitting ? 'Mengirim…' : 'Kirim ke panitia' }}
        </button>
      </form>
    </section>
  </div>
</template>

<script setup>
import { ref, reactive, computed, nextTick } from 'vue';

const props = defineProps({
  tracks: { type: Array, default: () => [] },
  whatsappUrl: { type: String, default: '' },
  demoMode: { type: Boolean, default: false },
});

const shortName = (name) => name.replace(/^Jalur\s+/i, '').replace(/\s*\(.*\)$/, '');
const selectedTrack = ref(props.tracks[0] || null);
const trackBy = (code) => props.tracks.find((t) => t.code === code);

/* ---------- Simulasi ---------- */
const afirmasiOptions = [
  { value: 'kip', label: 'Memiliki Kartu Indonesia Pintar (KIP)' },
  { value: 'pkh', label: 'Keluarga penerima PKH' },
  { value: 'dtks', label: 'Terdaftar di DTKS' },
  { value: 'disabilitas', label: 'Penyandang disabilitas' },
];
const initialSim = () => ({ wilayah: 'kota', jarak: '', kkSetahun: true, afirmasi: [], mutasi: '', rapor: '', lomba: '', juara: '1', lombaBaru: true });
const sim = reactive(initialSim());
const errors = reactive({});
const result = ref(null);
const resultBox = ref(null);
const docChecked = reactive({});
const levelLabel = { kuat: 'Sangat disarankan', bisa: 'Dapat dipertimbangkan', lemah: 'Peluang kecil', tidak: 'Belum memenuhi syarat' };
const levelScore = { kuat: 3, bisa: 2, lemah: 1, tidak: 0 };

const num = (v) => Number(String(v).replace(',', '.'));

const BASE_DOCS = [
  'Akun dan PIN pendaftaran dari spmbjatim.net',
  'Kartu Keluarga (KK) asli, terbit minimal 1 tahun sebelum pendaftaran',
  'Akta kelahiran',
  'Rapor semester 1–5 yang sudah diverifikasi SMP asal',
  'Ijazah atau Surat Keterangan Lulus (SKL) SMP/MTs',
  'Pas foto terbaru',
];

const evaluate = () => {
  const jarak = num(sim.jarak);
  const rapor = num(sim.rapor);
  const out = [];

  // Domisili
  {
    let level = 'tidak';
    let reason = '';
    if (sim.wilayah === 'luar') {
      reason = 'Alamat KK di luar Mojokerto sehingga tidak masuk wilayah penetapan jalur domisili.';
    } else if (!sim.kkSetahun) {
      reason = 'KK harus terbit minimal 1 tahun sebelum pendaftaran. Bila KK baru diperbarui, pertimbangkan jalur lain.';
    } else {
      const area = sim.wilayah === 'kabupaten' ? ' bila kelurahan Anda termasuk wilayah penetapan juknis' : '';
      if (jarak <= 2) { level = sim.wilayah === 'kota' ? 'kuat' : 'bisa'; reason = `Jarak sekitar ${jarak} km tergolong dekat${area}. Peringkat jalur ini ditentukan jarak rumah.`; }
      else if (jarak <= 4) { level = 'bisa'; reason = `Jarak ${jarak} km masih kompetitif${area}, namun peringkat bergantung jarak pendaftar lain.`; }
      else { level = 'lemah'; reason = `Jarak ${jarak} km relatif jauh; pendaftar yang lebih dekat akan diprioritaskan.`; }
    }
    out.push({ code: 'domisili', level, reason });
  }

  // Afirmasi
  {
    const hasBansos = sim.afirmasi.some((a) => ['kip', 'pkh', 'dtks'].includes(a));
    const dis = sim.afirmasi.includes('disabilitas');
    let level = 'tidak';
    let reason = 'Jalur ini untuk pemegang KIP/PKH, keluarga terdaftar DTKS, atau penyandang disabilitas.';
    if (hasBansos || dis) {
      level = 'kuat';
      const bukti = [hasBansos && 'kartu KIP/PKH atau bukti DTKS yang masih aktif', dis && 'hasil asesmen psikolog/dokter'].filter(Boolean).join(' dan ');
      reason = `Anda memenuhi kriteria afirmasi. Siapkan ${bukti}.`;
    }
    out.push({ code: 'afirmasi', level, reason });
  }

  // Prestasi nilai rapor
  {
    let level = 'lemah';
    let reason = `Jalur nilai akademik sangat kompetitif; dengan rata-rata ${rapor}, jadikan jalur lain yang memenuhi syarat sebagai pilihan utama.`;
    if (rapor >= 90) { level = 'kuat'; reason = `Rata-rata ${rapor} tergolong tinggi untuk jalur nilai akademik.`; }
    else if (rapor >= 85) { level = 'bisa'; reason = `Rata-rata ${rapor} cukup bersaing; peringkat akhir juga dipengaruhi indeks sekolah asal.`; }
    out.push({ code: 'prestasi_akademik', level, reason });
  }

  // Prestasi lomba
  {
    let level = 'tidak';
    let reason = 'Jalur ini membutuhkan piagam juara 1–3 lomba resmi dalam 3 tahun terakhir.';
    if (sim.lomba && sim.juara !== 'lain' && sim.lombaBaru) {
      level = ['nasional', 'internasional'].includes(sim.lomba) ? 'kuat' : sim.lomba === 'provinsi' ? 'bisa' : 'lemah';
      const tingkat = { kota: 'kota/kabupaten', provinsi: 'provinsi', nasional: 'nasional', internasional: 'internasional' }[sim.lomba];
      reason = `Juara ${sim.juara} tingkat ${tingkat} bisa diajukan. Bobot piagam lebih tinggi untuk tingkat yang lebih tinggi.`;
    } else if (sim.lomba && !sim.lombaBaru) {
      reason = 'Piagam lebih dari 3 tahun biasanya tidak diperhitungkan.';
    } else if (sim.lomba) {
      reason = 'Hanya juara 1, 2, atau 3 yang diperhitungkan di jalur prestasi lomba.';
    }
    out.push({ code: 'prestasi_lomba', level, reason });
  }

  // Mutasi
  {
    let level = 'tidak';
    let reason = 'Jalur ini untuk anak yang mengikuti pindah tugas orang tua atau anak guru/tendik sekolah tujuan.';
    if (sim.mutasi === 'pindah') { level = 'kuat'; reason = 'Siapkan SK pindah tugas orang tua yang terbit maksimal 1 tahun terakhir.'; }
    if (sim.mutasi === 'guru') { level = 'kuat'; reason = 'Siapkan SK penugasan orang tua sebagai guru/tendik SMAN 1 Kota Mojokerto.'; }
    out.push({ code: 'mutasi', level, reason });
  }

  return out
    .map((r) => {
      const t = trackBy(r.code);
      return { ...r, name: t?.name || r.code, quota: t?.quota_percent, requirements: t?.requirements || [] };
    })
    .sort((a, b) => levelScore[b.level] - levelScore[a.level] || (b.quota || 0) - (a.quota || 0));
};

const validateSim = () => {
  Object.keys(errors).forEach((k) => delete errors[k]);
  const jarak = num(sim.jarak);
  const rapor = num(sim.rapor);
  if (sim.wilayah !== 'luar' && (sim.jarak === '' || Number.isNaN(jarak) || jarak < 0 || jarak > 100)) errors.jarak = 'Isi jarak dalam km, antara 0 dan 100.';
  if (sim.rapor === '' || Number.isNaN(rapor) || rapor < 0 || rapor > 100) errors.rapor = 'Isi rata-rata rapor antara 0 dan 100.';
  return !Object.keys(errors).length;
};

const runSimulation = async () => {
  if (!validateSim()) {
    await nextTick();
    document.querySelector('.spmb-sim [aria-invalid="true"]')?.focus();
    return;
  }
  const ranking = evaluate();
  const picked = ranking.filter((r) => ['kuat', 'bisa'].includes(r.level));
  const docTracks = (picked.length ? picked : ranking.slice(0, 1));
  // Syarat jalur yang sudah tercakup dokumen umum (KK, akta, rapor, ijazah/SKL, PIN) tidak diulang.
  const covered = /kartu keluarga|\bKK\b|akta|rapor|ijazah|\bSKL\b|\bPIN\b/i;
  const documents = [...new Set([...BASE_DOCS, ...docTracks.flatMap((t) => t.requirements).filter((r) => !covered.test(r))])];
  Object.keys(docChecked).forEach((k) => delete docChecked[k]);
  result.value = { ranking, documents, docTracks: docTracks.map((t) => shortName(t.name)) };
  await nextTick();
  resultBox.value?.focus();
  resultBox.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const resetSimulation = () => {
  Object.assign(sim, initialSim());
  Object.keys(errors).forEach((k) => delete errors[k]);
  result.value = null;
};

const checkedCount = computed(() => Object.values(docChecked).filter(Boolean).length);
const printChecklist = () => {
  const root = document.documentElement;
  root.classList.add('print-sim');
  window.addEventListener('afterprint', () => root.classList.remove('print-sim'), { once: true });
  window.print();
};

/* ---------- Helpdesk ---------- */
const emptyForm = () => ({ name: '', school_origin: '', whatsapp: '', track_interest: props.tracks[0]?.name || '', question: '', website: '' });
const form = reactive(emptyForm());
const submitting = ref(false);
const submitSuccess = ref('');
const submitError = ref('');
const reference = ref('');
const successBox = ref(null);

const makeRef = () => {
  const d = new Date();
  const ym = String(d.getFullYear()).slice(2) + String(d.getMonth() + 1).padStart(2, '0');
  return `SPMB-${ym}-${Math.random().toString(36).slice(2, 7).toUpperCase()}`;
};

const submitInquiry = async () => {
  submitError.value = '';
  ['name', 'school_origin', 'whatsapp', 'question'].forEach((k) => delete errors[k]);
  const required = { name: 'Nama wajib diisi.', school_origin: 'Asal sekolah wajib diisi.', whatsapp: 'Nomor WhatsApp wajib diisi.', question: 'Pertanyaan wajib diisi.' };
  Object.entries(required).forEach(([k, msg]) => { if (!String(form[k]).trim()) errors[k] = msg; });
  if (form.whatsapp && !errors.whatsapp && !/^[0-9+\-\s]{8,30}$/.test(form.whatsapp)) errors.whatsapp = 'Gunakan angka saja, minimal 8 digit, mis. 081234567890.';
  if (form.question.trim() && form.question.trim().length < 10) errors.question = 'Tulis pertanyaan minimal 10 karakter.';
  if (['name', 'school_origin', 'whatsapp', 'question'].some((k) => errors[k])) {
    submitError.value = 'Periksa kembali isian yang ditandai.';
    await nextTick();
    document.querySelector('.spmb-help [aria-invalid="true"]')?.focus();
    return;
  }

  submitting.value = true;
  try {
    if (props.demoMode) {
      await new Promise((r) => setTimeout(r, 700));
      reference.value = makeRef();
      submitSuccess.value = 'Pertanyaan Anda tercatat. Panitia akan membalas lewat WhatsApp pada jam layanan.';
    } else {
      const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
      const res = await fetch('/api/portal/spmb-inquiry', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': token || '' },
        body: JSON.stringify(form),
      });
      const data = await res.json().catch(() => ({}));
      if (res.ok) {
        reference.value = data.reference || makeRef();
        submitSuccess.value = data.message;
      } else if (res.status === 422 && data.errors) {
        Object.entries(data.errors).forEach(([k, v]) => { errors[k] = v[0]; });
        submitError.value = data.message || 'Periksa kembali isian yang ditandai.';
      } else {
        submitError.value = data.message || 'Pertanyaan belum terkirim. Coba lagi atau hubungi panitia lewat WhatsApp.';
      }
    }
  } catch {
    submitError.value = 'Koneksi bermasalah. Coba lagi atau hubungi panitia lewat WhatsApp.';
  } finally {
    submitting.value = false;
  }
  if (submitSuccess.value) {
    await nextTick();
    successBox.value?.focus();
  }
};

const newQuestion = () => {
  Object.assign(form, emptyForm());
  submitSuccess.value = '';
};

const waDirectUrl = computed(() => {
  if (!form.name && !form.question) return props.whatsappUrl;
  const extra = `(${form.track_interest}). Nama: ${form.name || '-'}, asal sekolah: ${form.school_origin || '-'}. ${form.question}`;
  return props.whatsappUrl + encodeURIComponent(extra);
});
</script>
