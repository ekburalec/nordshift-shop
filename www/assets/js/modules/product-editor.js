export function initProductEditor() {
    const category = document.querySelector('[data-product-category]');
    if (!category) return;

    const form = category.form;
    const groups = form.querySelectorAll('[data-product-fields]');
    const hint = form.querySelector('[data-product-fields-hint]');
    const classification = form.querySelector('[data-product-classification]');
    const condition = form.querySelector('[data-snowmobile-condition]');
    const report = form.querySelector('[data-used-report]');
    const updateReport = () => {
        if (!report || !condition) return;
        const active = category.selectedOptions[0]?.dataset.slug === 'snowmobiles' && condition.value === 'С пробегом';
        report.hidden = !active;
        report.disabled = !active;
    };
    const update = (applyDefault = false) => {
        const option = category.selectedOptions[0];
        const slug = option?.dataset.slug;
        const defaultClassification = option?.dataset.defaultClassification;
        if (applyDefault && defaultClassification && !classification.value) {
            classification.value = defaultClassification;
        }
        hint.hidden = Boolean(slug);
        groups.forEach(group => {
            const active = group.dataset.productFields === slug;
            group.hidden = !active;
            group.querySelectorAll('input, select, textarea').forEach(control => { control.disabled = !active; });
        });
        updateReport();
    };
    category.addEventListener('change', () => update(true));
    condition?.addEventListener('change', updateReport);
    update(!category.selectedOptions[0]?.defaultSelected);

    const photos = document.querySelector('[data-product-photos]');
    const preview = document.querySelector('[data-product-preview]');
    let urls = [];
    if (photos && preview) photos.addEventListener('change', () => {
        urls.forEach(url => URL.revokeObjectURL(url));
        urls = [];
        preview.replaceChildren();
        for (const file of photos.files) {
            if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type)) continue;
            const url = URL.createObjectURL(file);
            urls.push(url);
            const image = document.createElement('img');
            image.className = 'admin-editor__preview';
            image.src = url;
            image.alt = file.name;
            preview.append(image);
        }
    });
}
