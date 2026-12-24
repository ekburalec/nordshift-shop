/** Search choices and synchronize the two range handles with numeric fields. */
export function initFilterPanel() {
	document.querySelectorAll('[data-indeterminate]').forEach(input => {
		input.indeterminate = true;
	});
	document.querySelectorAll('[data-filter-group]').forEach(group => {
		const search = group.querySelector('[data-filter-search]');
		const update = () => {
			const query = search.value.trim().toLocaleLowerCase('ru');
			const options = [...group.querySelectorAll('.filter-group__option')];
			options.forEach(option => {
				option.hidden = !option.querySelector('span').textContent.toLocaleLowerCase('ru').includes(query);
			});
			group.querySelector('[data-filter-empty]').hidden = options.some(option => !option.hidden);
		};
		search.addEventListener('input', update);
		search.form?.addEventListener('reset', () => queueMicrotask(update));
	});
	document.querySelectorAll('[data-filter-range]').forEach(group => {
		const min = group.querySelector('[data-range-min]');
		const max = group.querySelector('[data-range-max]');
		const from = group.querySelector('[data-range-value-min]');
		const to = group.querySelector('[data-range-value-max]');
		const track = group.querySelector('.filter-range__track');
		const paint = () => {
			const length = Math.max(1, Number(max.max) - Number(min.min));
			track.style.setProperty('--range-start', ((Number(min.value) - Number(min.min)) / length * 100) + '%');
			track.style.setProperty('--range-end', ((Number(max.value) - Number(min.min)) / length * 100) + '%');
		};
		const sync = () => {
			min.value = from.value || min.min;
			max.value = to.value || max.max;
			paint();
		};
		min.addEventListener('input', () => {
			min.value = Math.min(Number(min.value), Number(max.value));
			from.value = min.value;
			paint();
			from.dispatchEvent(new Event('change', { bubbles: true }));
		});
		max.addEventListener('input', () => {
			max.value = Math.max(Number(max.value), Number(min.value));
			to.value = max.value;
			paint();
			to.dispatchEvent(new Event('change', { bubbles: true }));
		});
		from.addEventListener('input', sync);
		to.addEventListener('input', sync);
		from.form?.addEventListener('reset', () => queueMicrotask(sync));
		sync();
	});
}
