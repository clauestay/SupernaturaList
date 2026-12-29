function slugify(value) {
    return value
        .toString()
        .normalize('NFD')
        .replace(/[\u0300-\u036f]/g, '')
        .toLowerCase()
        .trim()
        .replace(/[^a-z0-9\s-]/g, '')
        .replace(/[\s_-]+/g, '-')
        .replace(/^-+|-+$/g, '');
}

document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile navigation toggle
    const menuToggle = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    if (menuToggle && mobileMenu) {
        menuToggle.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // 2. Native slug generator (respects manual edits)
    const slugSource = document.querySelector('[data-slug-source]');
    const slugTarget = document.querySelector('[data-slug-target]');
    if (slugSource && slugTarget) {
        let manuallyEdited = slugTarget.value.trim().length > 0 && slugTarget.value !== slugify(slugSource.value);

        slugTarget.addEventListener('input', () => {
            manuallyEdited = slugTarget.value.trim().length > 0;
        });

        slugSource.addEventListener('input', () => {
            if (!manuallyEdited) {
                slugTarget.value = slugify(slugSource.value);
            }
        });
    }

    // 3. Dedicated image upload preview
    const imageInput = document.querySelector('[data-image-input]');
    const imagePreview = document.getElementById('image-preview');
    const imagePreviewWrapper = document.getElementById('image-preview-wrapper');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', () => {
            const [file] = imageInput.files || [];
            if (!file) {
                return;
            }
            const reader = new FileReader();
            reader.addEventListener('load', () => {
                imagePreview.src = reader.result;
                if (imagePreviewWrapper) {
                    imagePreviewWrapper.classList.remove('hidden');
                }
            });
            reader.readAsDataURL(file);
        });
    }

    // 4. Delete confirmation prompt
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || '¿Confirmas que deseas eliminar este registro?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // 5. Markdown editor toolbar & live server-sanitized preview
    document.querySelectorAll('[data-markdown-editor]').forEach((editor) => {
        const textarea = editor.querySelector('textarea');
        const previewPane = editor.querySelector('[data-md-preview]');
        const tabWrite = editor.querySelector('[data-md-tab="write"]');
        const tabPreview = editor.querySelector('[data-md-tab="preview"]');
        const previewUrl = editor.getAttribute('data-preview-url');
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        editor.querySelectorAll('[data-md-action]').forEach((button) => {
            button.addEventListener('click', () => {
                if (!textarea) return;
                const action = button.getAttribute('data-md-action');
                const start = textarea.selectionStart;
                const end = textarea.selectionEnd;
                const selected = textarea.value.substring(start, end) || 'texto';
                let replacement = selected;

                if (action === 'bold') replacement = `**${selected}**`;
                if (action === 'italic') replacement = `*${selected}*`;
                if (action === 'heading') replacement = `\n## ${selected}\n`;
                if (action === 'list') replacement = `\n- ${selected}\n`;

                textarea.setRangeText(replacement, start, end, 'end');
                textarea.focus();
            });
        });

        if (tabWrite && tabPreview && textarea && previewPane) {
            tabWrite.addEventListener('click', () => {
                textarea.classList.remove('hidden');
                previewPane.classList.add('hidden');
                tabWrite.classList.add('bg-amber-500/20', 'text-amber-300');
                tabPreview.classList.remove('bg-amber-500/20', 'text-amber-300');
            });

            tabPreview.addEventListener('click', async () => {
                textarea.classList.add('hidden');
                previewPane.classList.remove('hidden');
                tabPreview.classList.add('bg-amber-500/20', 'text-amber-300');
                tabWrite.classList.remove('bg-amber-500/20', 'text-amber-300');

                if (!previewUrl) return;
                previewPane.innerHTML = '<p class="text-sm text-zinc-400">Generando vista previa...</p>';

                try {
                    const response = await fetch(previewUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken || '',
                            Accept: 'application/json',
                        },
                        body: JSON.stringify({ markdown: textarea.value }),
                    });
                    const data = await response.json();
                    previewPane.innerHTML = data.html || '<p class="text-sm text-zinc-500">Sin contenido para previsualizar.</p>';
                } catch {
                    previewPane.innerHTML = '<p class="text-sm text-rose-400">No se pudo cargar la vista previa.</p>';
                }
            });
        }
    });
});
