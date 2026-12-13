<script>
(() => {
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    const opener = document.querySelector('[data-sidebar-open]');
    const setOpen = (open) => {
        sidebar.classList.toggle('is-open', open);
        overlay.classList.toggle('is-open', open);
        opener?.setAttribute('aria-expanded', String(open));
        document.body.style.overflow = open ? 'hidden' : '';
    };
    opener?.addEventListener('click', () => setOpen(true));
    document.querySelectorAll('[data-sidebar-close]').forEach((el) => el.addEventListener('click', () => setOpen(false)));
    document.addEventListener('keydown', (e) => e.key === 'Escape' && setOpen(false));
})();
(() => {
    const replace = (img) => {
        if (img.dataset.fallback) return;
        img.dataset.fallback = '1';
        img.src = '/images/logo-smansa.webp';
        img.style.objectFit = 'contain';
        img.title = 'File foto tidak ditemukan. Buka Ubah lalu pilih fotonya lagi.';
    };
    document.addEventListener('error', (e) => e.target.tagName === 'IMG' && replace(e.target), true);
    [...document.images].filter((i) => i.getAttribute('src') && i.complete && !i.naturalWidth).forEach(replace);
})();
</script>
@if(\App\Support\Uploads::disk() === 'database')
<script>
(() => {
    const limit = {{ \App\Support\Uploads::maxDatabaseBytes() }};

    const shrink = async (file) => {
        const image = await createImageBitmap(file, { imageOrientation: 'from-image' });
        const scale = Math.min(1, 1600 / Math.max(image.width, image.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.round(image.width * scale);
        canvas.height = Math.round(image.height * scale);
        canvas.getContext('2d').drawImage(image, 0, 0, canvas.width, canvas.height);
        const encode = (type) => new Promise((done) => canvas.toBlob(done, type, 0.82));
        let blob = await encode('image/webp');
        if (blob.type !== 'image/webp' && file.type === 'image/jpeg') blob = await encode('image/jpeg');
        if (blob.size >= file.size) return file;
        return new File([blob], file.name.replace(/\.[^.]+$/, '') + '.' + blob.type.split('/')[1], { type: blob.type });
    };

    document.addEventListener('change', async (event) => {
        const input = event.target;
        if (input.type !== 'file' || !input.files[0]) return;
        const buttons = [...(input.form?.querySelectorAll('[type=submit]') ?? [])];
        buttons.forEach((b) => (b.disabled = true));
        try {
            if (/^image\/(jpeg|png|webp)$/.test(input.files[0].type)) {
                const list = new DataTransfer();
                list.items.add(await shrink(input.files[0]));
                input.files = list.files;
            }
        } catch {}
        if (input.files[0] && input.files[0].size > limit) {
            alert('Berkas terlalu besar. Maksimal ' + (limit / 1048576).toFixed(1).replace('.', ',') + ' MB di server online.');
            input.value = '';
        }
        buttons.forEach((b) => (b.disabled = false));
    });
})();
</script>
@endif
