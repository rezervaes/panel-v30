const normalize = (value) => value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
const cents = (price) => {
  const [whole, fraction = ''] = price.split('.');
  return BigInt(whole) * 100n + BigInt(fraction.padEnd(2, '0'));
};
const amount = (value, currency) => `${(value / 100n).toLocaleString('es-ES')},${(value % 100n).toString().padStart(2, '0')} ${currency}`;

export function updateArticleStock(stock, scope = document) {
  if (!stock || typeof stock !== 'object' || Array.isArray(stock)) return;
  const changedForms = new Set();
  scope.querySelectorAll('[data-article-article]').forEach((row) => {
    const uuid = row.querySelector('[data-article-uuid]').value;
    const available = stock[uuid];
    if (typeof available !== 'string' || !/^\d+$/.test(available)) return;
    row.dataset.stock = available;
    changedForms.add(row.closest('form'));
  });
  changedForms.forEach((form) => form.dispatchEvent(new Event('articles:stock-updated')));
}

export default function initArticlePicker(form) {
  const picker = form.querySelector('[data-article-picker]');
  const rows = [...picker.querySelectorAll('[data-article-article]')];
  const search = picker.querySelector('[data-article-search]');
  const currency = picker.dataset.currency;
  const update = () => {
    let total = 0n, selected = 0, valid = true;
    const stockErrors = [];
    rows.forEach((row) => {
      const checked = row.querySelector('[data-article-select]').checked;
      const quantity = row.querySelector('[data-article-quantity]');
      quantity.disabled = !checked;
      row.querySelector('[data-article-uuid]').disabled = !checked;
      const quantityIsValid = quantity.validity.valid && /^\d+$/.test(quantity.value);
      const available = BigInt(row.dataset.stock);
      const stockLabel = row.querySelector('[data-article-stock]');
      stockLabel.textContent = available === 0n ? 'No queda stock.' : `Stock disponible: ${available.toLocaleString('es-ES')}`;
      stockLabel.classList.toggle('text-error', available === 0n);
      stockLabel.classList.toggle('text-base-content/60', available > 0n);
      let subtotal = 0n;
      if (checked) {
        selected++;
        if (quantityIsValid) subtotal = cents(row.dataset.price) * BigInt(quantity.value);
        else valid = false;
        if (available === 0n || (quantityIsValid && BigInt(quantity.value) > available)) {
          valid = false;
          const message = available === 0n ? 'No queda stock.' : `Solo quedan ${available.toLocaleString('es-ES')} ${available === 1n ? 'unidad disponible' : 'unidades disponibles'}.`;
          stockLabel.textContent = message;
          stockLabel.classList.add('text-error');
          stockLabel.classList.remove('text-base-content/60');
          stockErrors.push(`${row.querySelector('[data-article-name]').textContent}: ${message}`);
        }
      }
      row.querySelector('[data-article-subtotal]').textContent = checked && !quantityIsValid ? '—' : amount(subtotal, currency);
      total += subtotal;
    });
    const stockError = picker.querySelector('[data-article-stock-error]');
    stockError.textContent = stockErrors.join('\n');
    stockError.classList.toggle('hidden', stockErrors.length === 0);
    picker.querySelector('[data-article-total]').textContent = valid ? amount(total, currency) : 'Revisa las cantidades';
    picker.querySelector('[data-article-count]').textContent = `${selected} ${selected === 1 ? 'artículo seleccionado' : 'artículos seleccionados'}`;
    return { total, selected, valid };
  };
  search.addEventListener('input', () => {
    const query = normalize(search.value.trim());
    rows.forEach((row) => { row.hidden = !normalize(row.dataset.search).includes(query); });
    picker.querySelector('[data-article-no-results]').classList.toggle('hidden', rows.length === 0 || rows.some((row) => !row.hidden));
  });
  const showAll = () => {
    search.value = '';
    rows.forEach((row) => { row.hidden = false; });
    picker.querySelector('[data-article-no-results]').classList.add('hidden');
  };
  return { update, showAll };
}
