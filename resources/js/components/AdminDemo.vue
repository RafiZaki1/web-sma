<template>
  <div class="adm">
    <aside class="adm-side">
      <div class="adm-brand">
        <img src="/images/logo-smansa-sm.webp" alt="" width="36" height="32" />
        <div><b>Panel Admin</b><small>SMAN 1 Kota Mojokerto</small></div>
      </div>
      <nav class="adm-nav" aria-label="Menu panel admin demo">
        <button v-for="t in tabs" :key="t.key" type="button" :class="{ 'is-active': tab === t.key }" :aria-current="tab === t.key ? 'page' : null" @click="go(t.key)">
          <span aria-hidden="true">{{ t.icon }}</span>{{ t.label }}
          <small v-if="t.count !== undefined">{{ t.count }}</small>
        </button>
      </nav>
      <div class="adm-user">
        <span class="adm-avatar" aria-hidden="true">SH</span>
        <div><b>Staf Humas</b><small>Akun demo</small></div>
      </div>
      <button type="button" class="adm-reset" @click="resetAll">Kembalikan data awal</button>
    </aside>

    <div class="adm-main">
      <p class="adm-notice" role="note">
        <b>Mode demo.</b> Coba tambah, ubah, atau hapus. Perubahan hanya tersimpan di halaman ini dan hilang saat dimuat ulang; tidak ada data yang dikirim.
      </p>

      <!-- RINGKASAN -->
      <section v-if="tab === 'ringkasan'" aria-labelledby="adm-h-ringkasan">
        <h2 id="adm-h-ringkasan" class="adm-title">Selamat datang, Staf Humas</h2>
        <p class="adm-sub">Semua konten website dikelola dari sini, tanpa perlu keahlian teknis.</p>
        <ul class="adm-stats">
          <li><b>{{ publishedNews }}</b><span>Berita terbit</span></li>
          <li><b>{{ upcomingAgendas }}</b><span>Agenda mendatang</span></li>
          <li><b>{{ documents.length }}</b><span>Dokumen unduhan</span></li>
          <li><b>{{ drafts }}</b><span>Draf menunggu</span></li>
        </ul>
        <div class="adm-quick">
          <button type="button" class="btn btn-ink" @click="go('berita'); newNews()">+ Tulis berita</button>
          <button type="button" class="btn btn-outline" @click="go('agenda'); newAgenda()">+ Tambah agenda</button>
          <button type="button" class="btn btn-outline" @click="go('dokumen')">+ Unggah dokumen</button>
        </div>
        <div class="adm-card">
          <h3>Aktivitas terbaru</h3>
          <ul v-if="log.length" class="adm-log">
            <li v-for="(l, i) in log" :key="i"><time>{{ l.time }}</time>{{ l.text }}</li>
          </ul>
          <p v-else class="adm-empty">Belum ada aktivitas. Coba tulis berita atau unggah dokumen.</p>
        </div>
      </section>

      <!-- BERITA -->
      <section v-if="tab === 'berita'" aria-labelledby="adm-h-berita">
        <div class="adm-head">
          <h2 id="adm-h-berita" class="adm-title">Berita</h2>
          <button type="button" class="btn btn-ink" @click="newNews">+ Tulis berita</button>
        </div>

        <div v-if="newsForm" class="adm-editor">
          <form class="adm-card" novalidate @submit.prevent="saveNews">
            <h3>{{ newsForm.id ? 'Ubah berita' : 'Berita baru' }}</h3>
            <div class="form-group">
              <label for="nf-title">Judul *</label>
              <input id="nf-title" ref="newsTitle" v-model="newsForm.title" class="form-input" maxlength="160" :aria-invalid="!!errs.title" aria-describedby="nf-title-err" />
              <small v-if="errs.title" id="nf-title-err" class="field-error">{{ errs.title }}</small>
            </div>
            <div class="form-row">
              <div class="form-group">
                <label for="nf-cat">Kategori</label>
                <select id="nf-cat" v-model="newsForm.category" class="form-input">
                  <option v-for="c in newsCategories" :key="c">{{ c }}</option>
                </select>
              </div>
              <div class="form-group">
                <label for="nf-date">Tanggal terbit</label>
                <input id="nf-date" v-model="newsForm.date" type="date" class="form-input" />
              </div>
            </div>
            <div class="form-group">
              <label for="nf-sum">Ringkasan *</label>
              <textarea id="nf-sum" v-model="newsForm.summary" rows="3" maxlength="300" class="form-input" :aria-invalid="!!errs.summary" aria-describedby="nf-sum-hint nf-sum-err"></textarea>
              <small id="nf-sum-hint" class="field-hint">{{ newsForm.summary.length }}/300 karakter. Tampil di kartu berita dan halaman detail.</small>
              <small v-if="errs.summary" id="nf-sum-err" class="field-error">{{ errs.summary }}</small>
            </div>
            <div class="form-group">
              <label for="nf-src">Tautan sumber (opsional)</label>
              <input id="nf-src" v-model="newsForm.sourceUrl" type="url" class="form-input" placeholder="https://…" :aria-invalid="!!errs.sourceUrl" aria-describedby="nf-src-err" />
              <small v-if="errs.sourceUrl" id="nf-src-err" class="field-error">{{ errs.sourceUrl }}</small>
            </div>
            <div class="form-group">
              <label for="nf-img">Foto sampul</label>
              <input id="nf-img" type="file" accept="image/*" class="form-input" aria-describedby="nf-img-hint" @change="pickImage" />
              <small id="nf-img-hint" class="field-hint">Foto otomatis dikompres dan diubah ke WebP saat implementasi.</small>
            </div>
            <fieldset class="adm-status">
              <legend>Status</legend>
              <label><input v-model="newsForm.status" type="radio" value="Terbit" /> Terbitkan sekarang</label>
              <label><input v-model="newsForm.status" type="radio" value="Draf" /> Simpan sebagai draf</label>
            </fieldset>
            <div class="adm-actions">
              <button type="submit" class="btn btn-ink" :disabled="saving">
                <span v-if="saving" class="spinner" aria-hidden="true"></span>{{ saving ? 'Menyimpan…' : 'Simpan' }}
              </button>
              <button type="button" class="btn btn-outline" @click="newsForm = null">Batal</button>
            </div>
          </form>

          <div class="adm-preview" aria-label="Pratinjau di website">
            <small class="adm-preview-label">Pratinjau di website</small>
            <article class="card">
              <div class="ph"><img :src="newsForm.image || '/images/logo-smansa-sm.webp'" alt="" width="640" height="400" /></div>
              <span class="level">{{ newsForm.category }}</span>
              <h3>{{ newsForm.title || 'Judul berita tampil di sini' }}</h3>
              <p class="muted">{{ newsForm.summary || 'Ringkasan singkat berita.' }}</p>
              <time class="date">{{ fmtDate(newsForm.date) }}</time>
            </article>
          </div>
        </div>

        <div class="adm-toolbar">
          <label for="adm-news-q" class="sr-only">Cari berita</label>
          <input id="adm-news-q" v-model="newsQuery" type="search" class="form-input" placeholder="Cari judul berita…" />
        </div>
        <div class="adm-table-wrap">
          <table v-if="filteredNews.length" class="adm-table">
            <caption class="sr-only">Daftar berita</caption>
            <thead><tr><th scope="col">Judul</th><th scope="col">Kategori</th><th scope="col">Tanggal</th><th scope="col">Status</th><th scope="col"><span class="sr-only">Aksi</span></th></tr></thead>
            <tbody>
              <tr v-for="n in filteredNews" :key="n.id">
                <td class="adm-cell-title">{{ n.title }}</td>
                <td>{{ n.category }}</td>
                <td>{{ fmtDate(n.date) }}</td>
                <td><span class="adm-pill" :class="n.status === 'Draf' ? 'is-draft' : 'is-live'">{{ n.status }}</span></td>
                <td class="adm-row-actions">
                  <template v-if="confirmId === 'n' + n.id">
                    <button type="button" class="adm-link is-danger" @click="removeNews(n)">Ya, hapus</button>
                    <button type="button" class="adm-link" @click="confirmId = null">Batal</button>
                  </template>
                  <template v-else>
                    <button type="button" class="adm-link" @click="editNews(n)">Ubah<span class="sr-only"> {{ n.title }}</span></button>
                    <button type="button" class="adm-link is-danger" @click="confirmId = 'n' + n.id">Hapus<span class="sr-only"> {{ n.title }}</span></button>
                  </template>
                </td>
              </tr>
            </tbody>
          </table>
          <p v-else class="adm-empty">{{ newsQuery ? 'Tidak ada berita yang cocok.' : 'Belum ada berita. Klik “Tulis berita” untuk mulai.' }}</p>
        </div>
      </section>

      <!-- AGENDA -->
      <section v-if="tab === 'agenda'" aria-labelledby="adm-h-agenda">
        <div class="adm-head">
          <h2 id="adm-h-agenda" class="adm-title">Agenda</h2>
          <button type="button" class="btn btn-ink" @click="newAgenda">+ Tambah agenda</button>
        </div>

        <form v-if="agendaForm" class="adm-card adm-agenda-form" novalidate @submit.prevent="saveAgenda">
          <h3>{{ agendaForm.id ? 'Ubah agenda' : 'Agenda baru' }}</h3>
          <div class="form-group">
            <label for="af-title">Nama kegiatan *</label>
            <input id="af-title" ref="agendaTitle" v-model="agendaForm.title" class="form-input" maxlength="160" :aria-invalid="!!errs.atitle" aria-describedby="af-title-err" />
            <small v-if="errs.atitle" id="af-title-err" class="field-error">{{ errs.atitle }}</small>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="af-date">Tanggal *</label>
              <input id="af-date" v-model="agendaForm.date" type="date" class="form-input" :aria-invalid="!!errs.adate" aria-describedby="af-date-err" />
              <small v-if="errs.adate" id="af-date-err" class="field-error">{{ errs.adate }}</small>
            </div>
            <div class="form-group">
              <label for="af-time">Waktu</label>
              <input id="af-time" v-model="agendaForm.time" class="form-input" placeholder="07.00 – 12.00 WIB" />
            </div>
          </div>
          <div class="form-row">
            <div class="form-group">
              <label for="af-loc">Lokasi</label>
              <input id="af-loc" v-model="agendaForm.location" class="form-input" />
            </div>
            <div class="form-group">
              <label for="af-cat">Kategori</label>
              <select id="af-cat" v-model="agendaForm.category" class="form-input">
                <option v-for="c in agendaCategories" :key="c">{{ c }}</option>
              </select>
            </div>
          </div>
          <div class="adm-actions">
            <button type="submit" class="btn btn-ink">Simpan agenda</button>
            <button type="button" class="btn btn-outline" @click="agendaForm = null">Batal</button>
          </div>
        </form>

        <ul v-if="sortedAgendas.length" class="adm-agenda">
          <li v-for="a in sortedAgendas" :key="a.id">
            <time class="adm-date"><b>{{ day(a.date) }}</b><small>{{ monthYear(a.date) }}</small></time>
            <div>
              <b>{{ a.title }}</b>
              <small>{{ [a.time, a.location].filter(Boolean).join(' · ') }}</small>
              <span class="level">{{ a.category }}</span>
            </div>
            <div class="adm-row-actions">
              <template v-if="confirmId === 'a' + a.id">
                <button type="button" class="adm-link is-danger" @click="removeAgenda(a)">Ya, hapus</button>
                <button type="button" class="adm-link" @click="confirmId = null">Batal</button>
              </template>
              <template v-else>
                <button type="button" class="adm-link" @click="editAgenda(a)">Ubah<span class="sr-only"> {{ a.title }}</span></button>
                <button type="button" class="adm-link is-danger" @click="confirmId = 'a' + a.id">Hapus<span class="sr-only"> {{ a.title }}</span></button>
              </template>
            </div>
          </li>
        </ul>
        <p v-else class="adm-empty">Belum ada agenda. Klik “Tambah agenda”.</p>
      </section>

      <!-- DOKUMEN -->
      <section v-if="tab === 'dokumen'" aria-labelledby="adm-h-dokumen">
        <div class="adm-head">
          <h2 id="adm-h-dokumen" class="adm-title">Dokumen unduhan</h2>
        </div>

        <form class="adm-card adm-upload" novalidate @submit.prevent="uploadDoc">
          <h3>Unggah dokumen</h3>
          <label
            for="df-file"
            class="adm-drop"
            :class="{ 'is-over': dragOver, 'has-file': docForm.file }"
            @dragover.prevent="dragOver = true"
            @dragleave="dragOver = false"
            @drop.prevent="dropFile"
          >
            <span aria-hidden="true">⤒</span>
            <b v-if="docForm.file">{{ docForm.file.name }} · {{ fmtSize(docForm.file.size) }}</b>
            <b v-else>Seret file ke sini atau klik untuk memilih</b>
            <small>PDF, DOCX, XLSX, atau gambar · maks. 10 MB</small>
          </label>
          <input id="df-file" ref="fileInput" type="file" class="sr-only" accept=".pdf,.doc,.docx,.xls,.xlsx,image/*" @change="pickDoc" />
          <small v-if="errs.file" class="field-error" role="alert">{{ errs.file }}</small>
          <div class="form-row">
            <div class="form-group">
              <label for="df-title">Judul dokumen *</label>
              <input id="df-title" v-model="docForm.title" class="form-input" maxlength="160" :aria-invalid="!!errs.dtitle" aria-describedby="df-title-err" />
              <small v-if="errs.dtitle" id="df-title-err" class="field-error">{{ errs.dtitle }}</small>
            </div>
            <div class="form-group">
              <label for="df-cat">Unit penerbit</label>
              <select id="df-cat" v-model="docForm.category" class="form-input">
                <option v-for="c in docCategories" :key="c">{{ c }}</option>
              </select>
            </div>
          </div>
          <div v-if="progress !== null" class="adm-progress" role="progressbar" :aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100" aria-label="Progres unggah">
            <span :style="{ width: progress + '%' }"></span>
          </div>
          <div class="adm-actions">
            <button type="submit" class="btn btn-ink" :disabled="progress !== null">{{ progress !== null ? `Mengunggah ${progress}%` : 'Unggah' }}</button>
          </div>
        </form>

        <ul v-if="documents.length" class="dl-list">
          <li v-for="d in documents" :key="d.id" class="dl-item">
            <span class="dl-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8l-5-5Z" /><path d="M14 3v5h5" /></svg><b>{{ d.type }}</b></span>
            <div class="dl-text"><h3>{{ d.title }}</h3><span>{{ [d.size, d.category, d.date ? 'Diterbitkan ' + fmtDate(d.date) : ''].filter(Boolean).join(' • ') }}</span></div>
            <div class="adm-row-actions">
              <template v-if="confirmId === 'd' + d.id">
                <button type="button" class="adm-link is-danger" @click="removeDoc(d)">Ya, hapus</button>
                <button type="button" class="adm-link" @click="confirmId = null">Batal</button>
              </template>
              <button v-else type="button" class="adm-link is-danger" @click="confirmId = 'd' + d.id">Hapus<span class="sr-only"> {{ d.title }}</span></button>
            </div>
          </li>
        </ul>
        <p v-else class="adm-empty">Belum ada dokumen. Unggah dokumen pertama di atas.</p>
      </section>
    </div>

    <div class="adm-toast-region" aria-live="polite" aria-atomic="true">
      <p v-if="toast" class="adm-toast">{{ toast }}</p>
    </div>
  </div>
</template>

<script setup>
import { ref, reactive, computed, nextTick } from 'vue';

const props = defineProps({
  initialNews: { type: Array, default: () => [] },
  initialAgendas: { type: Array, default: () => [] },
  initialDocuments: { type: Array, default: () => [] },
});

const clone = (v) => JSON.parse(JSON.stringify(v));
const news = ref(clone(props.initialNews));
const agendas = ref(clone(props.initialAgendas));
const documents = ref(clone(props.initialDocuments));
const log = ref([]);
const tab = ref('ringkasan');
const toast = ref('');
const confirmId = ref(null);
const errs = reactive({});
let nextId = 100000;
let toastTimer = null;

const newsCategories = ['Kegiatan', 'Prestasi', 'Akademik', 'Pengumuman', 'Adiwiyata', 'SPMB'];
const agendaCategories = ['Akademik', 'Kesiswaan', 'Ekstrakurikuler', 'Upacara', 'Libur', 'SPMB'];
const docCategories = ['Kurikulum', 'Kesiswaan', 'Tata Usaha', 'Panitia SPMB', 'Humas'];

const today = () => new Date().toISOString().slice(0, 10);
const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const fmtDate = (s) => {
  if (!s) return '-';
  const [y, m, d] = s.split('-');
  return `${Number(d)} ${months[Number(m) - 1]} ${y}`;
};
const day = (s) => s.split('-')[2];
const monthYear = (s) => `${months[Number(s.split('-')[1]) - 1]} ${s.split('-')[0]}`;
const fmtSize = (b) => (b >= 1048576 ? (b / 1048576).toFixed(1).replace('.', ',') + ' MB' : Math.max(1, Math.round(b / 1024)) + ' KB');

const publishedNews = computed(() => news.value.filter((n) => n.status === 'Terbit').length);
const drafts = computed(() => news.value.filter((n) => n.status === 'Draf').length);
const upcomingAgendas = computed(() => agendas.value.filter((a) => a.date >= today()).length);
const sortedAgendas = computed(() => [...agendas.value].sort((a, b) => a.date.localeCompare(b.date)));
const newsQuery = ref('');
const filteredNews = computed(() => {
  const q = newsQuery.value.trim().toLowerCase();
  return [...news.value].sort((a, b) => b.date.localeCompare(a.date)).filter((n) => !q || n.title.toLowerCase().includes(q));
});

const tabs = computed(() => [
  { key: 'ringkasan', label: 'Ringkasan', icon: '▦' },
  { key: 'berita', label: 'Berita', icon: '✎', count: news.value.length },
  { key: 'agenda', label: 'Agenda', icon: '◷', count: agendas.value.length },
  { key: 'dokumen', label: 'Dokumen', icon: '⤓', count: documents.value.length },
]);

const go = (key) => {
  tab.value = key;
  confirmId.value = null;
  Object.keys(errs).forEach((k) => delete errs[k]);
};

const notify = (text) => {
  toast.value = text;
  const d = new Date();
  log.value.unshift({ time: `${String(d.getHours()).padStart(2, '0')}.${String(d.getMinutes()).padStart(2, '0')}`, text });
  log.value = log.value.slice(0, 8);
  clearTimeout(toastTimer);
  toastTimer = setTimeout(() => (toast.value = ''), 3200);
};

const focusFirstError = async () => {
  await nextTick();
  document.querySelector('.adm [aria-invalid="true"]')?.focus();
};

/* Berita */
const newsForm = ref(null);
const newsTitle = ref(null);
const saving = ref(false);
const newNews = async () => {
  newsForm.value = { id: null, title: '', category: 'Kegiatan', date: today(), summary: '', sourceUrl: '', image: '', status: 'Terbit' };
  await nextTick();
  newsTitle.value?.focus();
};
const editNews = async (n) => {
  newsForm.value = { sourceUrl: '', summary: '', ...clone(n) };
  await nextTick();
  newsTitle.value?.focus();
};
const pickImage = (e) => {
  const file = e.target.files?.[0];
  if (file) newsForm.value.image = URL.createObjectURL(file);
};
const saveNews = async () => {
  Object.keys(errs).forEach((k) => delete errs[k]);
  const f = newsForm.value;
  if (!f.title.trim()) errs.title = 'Judul wajib diisi.';
  else if (f.title.trim().length < 10) errs.title = 'Judul minimal 10 karakter.';
  if (!f.summary.trim()) errs.summary = 'Ringkasan wajib diisi.';
  if (f.sourceUrl && !/^https?:\/\/\S+\.\S+/.test(f.sourceUrl)) errs.sourceUrl = 'Tautan harus diawali http:// atau https://';
  if (Object.keys(errs).length) return focusFirstError();

  saving.value = true;
  await new Promise((r) => setTimeout(r, 600));
  saving.value = false;
  if (f.id) {
    const i = news.value.findIndex((n) => n.id === f.id);
    news.value[i] = { ...news.value[i], ...f };
    notify(`Berita “${f.title}” diperbarui.`);
  } else {
    news.value.unshift({ ...f, id: nextId++ });
    notify(f.status === 'Terbit' ? `Berita “${f.title}” diterbitkan.` : `Draf “${f.title}” disimpan.`);
  }
  newsForm.value = null;
};
const removeNews = (n) => {
  news.value = news.value.filter((x) => x.id !== n.id);
  confirmId.value = null;
  notify(`Berita “${n.title}” dihapus.`);
};

/* Agenda */
const agendaForm = ref(null);
const agendaTitle = ref(null);
const newAgenda = async () => {
  agendaForm.value = { id: null, title: '', date: today(), time: '', location: '', category: 'Akademik' };
  await nextTick();
  agendaTitle.value?.focus();
};
const editAgenda = async (a) => {
  agendaForm.value = clone(a);
  await nextTick();
  agendaTitle.value?.focus();
};
const saveAgenda = () => {
  Object.keys(errs).forEach((k) => delete errs[k]);
  const f = agendaForm.value;
  if (!f.title.trim()) errs.atitle = 'Nama kegiatan wajib diisi.';
  if (!f.date) errs.adate = 'Tanggal wajib diisi.';
  if (Object.keys(errs).length) return focusFirstError();
  if (f.id) {
    const i = agendas.value.findIndex((a) => a.id === f.id);
    agendas.value[i] = { ...f };
    notify(`Agenda “${f.title}” diperbarui.`);
  } else {
    agendas.value.push({ ...f, id: nextId++ });
    notify(`Agenda “${f.title}” ditambahkan ke kalender.`);
  }
  agendaForm.value = null;
};
const removeAgenda = (a) => {
  agendas.value = agendas.value.filter((x) => x.id !== a.id);
  confirmId.value = null;
  notify(`Agenda “${a.title}” dihapus.`);
};

/* Dokumen */
const docForm = reactive({ file: null, title: '', category: 'Kurikulum' });
const dragOver = ref(false);
const progress = ref(null);
const fileInput = ref(null);
const setDocFile = (file) => {
  delete errs.file;
  if (!file) return;
  if (file.size > 10 * 1024 * 1024) {
    errs.file = 'Ukuran file maksimal 10 MB.';
    return;
  }
  docForm.file = file;
  if (!docForm.title) docForm.title = file.name.replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' ');
};
const pickDoc = (e) => setDocFile(e.target.files?.[0]);
const dropFile = (e) => {
  dragOver.value = false;
  setDocFile(e.dataTransfer.files?.[0]);
};
const uploadDoc = () => {
  delete errs.file;
  delete errs.dtitle;
  if (!docForm.file) errs.file = 'Pilih file yang akan diunggah.';
  if (!docForm.title.trim()) errs.dtitle = 'Judul dokumen wajib diisi.';
  if (errs.file || errs.dtitle) return focusFirstError();

  progress.value = 0;
  const timer = setInterval(() => {
    progress.value = Math.min(100, progress.value + 20);
    if (progress.value >= 100) {
      clearInterval(timer);
      const ext = (docForm.file.name.split('.').pop() || 'file').toUpperCase();
      documents.value.unshift({ id: nextId++, title: docForm.title.trim(), category: docForm.category, size: fmtSize(docForm.file.size), type: ext, date: today() });
      notify(`Dokumen “${docForm.title.trim()}” diunggah dan langsung tampil di Pusat Unduhan.`);
      Object.assign(docForm, { file: null, title: '', category: 'Kurikulum' });
      if (fileInput.value) fileInput.value.value = '';
      progress.value = null;
    }
  }, 220);
};
const removeDoc = (d) => {
  documents.value = documents.value.filter((x) => x.id !== d.id);
  confirmId.value = null;
  notify(`Dokumen “${d.title}” dihapus.`);
};

const resetAll = () => {
  news.value = clone(props.initialNews);
  agendas.value = clone(props.initialAgendas);
  documents.value = clone(props.initialDocuments);
  newsForm.value = null;
  agendaForm.value = null;
  log.value = [];
  go('ringkasan');
  notify('Data demo dikembalikan ke kondisi awal.');
};
</script>
