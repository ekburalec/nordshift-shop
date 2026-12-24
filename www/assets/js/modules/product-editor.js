export function initProductEditor() {
    const category = document.querySelector('[data-product-category]');
    if (!category) return;

    const groups = document.querySelectorAll('[data-product-fields]');
    const update = () => {
        const slug = category.selectedOptions[0]?.dataset.slug;
        groups.forEach(group => {
            const active = group.dataset.productFields === slug;
            group.hidden = !active;
            group.querySelectorAll('input').forEach(input => { input.disabled = !active; });
        });
    };
    category.addEventListener('change', update);
    update();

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
