(() => {
    document.querySelectorAll('[data-cultural-carousel]').forEach((carousel) => {
        const slides = [...carousel.querySelectorAll('[data-carousel-slide]')];
        if (slides.length < 2) return;

        let current = Math.max(0, slides.findIndex((slide) => slide.classList.contains('is-active')));
        let timer;
        const show = (index) => {
            current = (index + slides.length) % slides.length;
            slides.forEach((slide, position) => {
                const active = position === current;
                slide.classList.toggle('is-active', active);
                slide.setAttribute('aria-hidden', String(!active));
            });
        };
        const start = () => {
            window.clearInterval(timer);
            if (!document.hidden) timer = window.setInterval(() => show(current + 1), 6800);
        };
        document.addEventListener('visibilitychange', start);
        start();
    });

    document.querySelectorAll('[data-culture-upload]').forEach((dropzone) => {
        const input = dropzone.querySelector('input[type="file"]');
        const preview = dropzone.querySelector('[data-upload-preview]');
        const previewImage = preview?.querySelector('[data-upload-image]');
        const previewName = preview?.querySelector('[data-upload-name]');
        const previewMeta = preview?.querySelector('[data-upload-meta]');
        let objectUrl;
        if (!input || !preview) return;

        const render = (file) => {
            if (!file) { preview.classList.remove('is-visible'); return; }
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = URL.createObjectURL(file);
            if (previewImage) {
                previewImage.hidden = !file.type.startsWith('image/');
                if (file.type.startsWith('image/')) previewImage.src = objectUrl;
                else previewImage.removeAttribute('src');
            }
            if (previewName) previewName.textContent = file.name;
            if (previewMeta) previewMeta.textContent = `${file.type || 'Fichier'} · ${(file.size / 1024 / 1024).toFixed(2)} Mo`;
            preview.classList.add('is-visible');
        };
        input.addEventListener('change', () => render(input.files?.[0]));
        ['dragenter', 'dragover'].forEach((name) => dropzone.addEventListener(name, (event) => {
            event.preventDefault();
            dropzone.classList.add('is-dragging');
        }));
        ['dragleave', 'drop'].forEach((name) => dropzone.addEventListener(name, (event) => {
            event.preventDefault();
            dropzone.classList.remove('is-dragging');
        }));
        dropzone.addEventListener('drop', (event) => {
            const file = event.dataTransfer?.files?.[0];
            if (!file) return;
            const transfer = new DataTransfer();
            transfer.items.add(file);
            input.files = transfer.files;
            render(file);
        });
        window.addEventListener('pagehide', () => { if (objectUrl) URL.revokeObjectURL(objectUrl); }, { once: true });
    });

    document.querySelectorAll('[data-character-count]').forEach((counter) => {
        const field = document.getElementById(counter.dataset.characterCount);
        if (!field) return;
        const output = counter.querySelector('[data-character-value]');
        const update = () => { if (output) output.textContent = field.value.length.toLocaleString('fr-FR'); };
        field.addEventListener('input', update);
        update();
    });

    document.querySelectorAll('form[data-submit-feedback]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                form.classList.add('was-validated');
                form.reportValidity();
                return;
            }
            const button = form.querySelector('[type="submit"]');
            if (!button) return;
            button.disabled = true;
            button.dataset.submitLabel = button.innerHTML;
            button.innerHTML = '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span><span>Enregistrement…</span>';
        });
    });
})();
