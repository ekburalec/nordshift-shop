export function initProductVariantEditor() {
    const editor = document.querySelector('[data-variant-editor]');
    if (!editor) return;

    const rows = editor.querySelector('[data-variant-rows]');
    const template = editor.querySelector('[data-variant-template]');
    const add = editor.querySelector('[data-variant-add]');
    const limit = Number(editor.dataset.variantLimit);
    let index = rows.children.length;

    function update() {
        rows.querySelectorAll('[data-variant-remove]').forEach(button => { button.hidden = false; });
        add.disabled = rows.children.length >= limit;
    }

    add.hidden = false;
    update();
    add.addEventListener('click', () => {
        const row = template.content.firstElementChild.cloneNode(true);
        row.querySelectorAll('input').forEach(input => {
            input.name = input.name.replace('__index__', String(index));
        });
        index++;
        rows.append(row);
        row.querySelector('input').focus();
        update();
    });
    rows.addEventListener('click', event => {
        const button = event.target.closest('[data-variant-remove]');
        if (!button) return;
        const row = button.closest('[data-variant-row]');
        const neighbour = row.nextElementSibling ?? row.previousElementSibling;
        row.remove();
        update();
        (neighbour?.querySelector('input') ?? add).focus();
    });
}
