export function initVehicleFilter() {
    const group = document.querySelector('[data-compatible-vehicles]');
    if (!group) return;

    const vehicles = JSON.parse(group.dataset.compatibleVehicles);
    const fields = [...group.querySelectorAll('[data-vehicle-filter]')];
    const normalize = value => value.toLocaleLowerCase('ru');

    function update(preserveSelection) {
        let available = vehicles;
        for (const field of fields) {
            const selected = field.value;
            const values = new Map(available.map(vehicle => [
                normalize(vehicle[field.name]), vehicle[field.name]
            ]));
            const selectedKey = normalize(selected);
            if (selected && preserveSelection && !values.has(selectedKey)) {
                values.set(selectedKey, selected);
            }
            const options = [...values.values()].sort((a, b) => a.localeCompare(b, 'ru', { numeric: true }));
            field.replaceChildren(field.options[0], ...options.map(value => new Option(value, value)));
            field.value = values.get(selectedKey) ?? '';
            field.disabled = options.length === 0;
            if (field.value) {
                available = available.filter(vehicle => normalize(vehicle[field.name]) === normalize(field.value));
            }
        }
    }

    for (const field of fields) {
        field.addEventListener('change', () => update(false));
    }
    update(true);
}
