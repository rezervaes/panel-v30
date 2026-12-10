const TYPES = {
  input: 'Texto corto', numerico: 'Numérico', textarea: 'Texto largo',
  selector: 'Selector', checks: 'Grupo de casillas',
};

export function initProductFormEditors(scope = document) {
  scope.querySelectorAll('[data-product-form-editor]').forEach((editor) => {
    if (editor.dataset.initialized) return;
    editor.dataset.initialized = 'true';
    const form = editor.closest('form');
    const output = editor.querySelector('[data-form-config]');
    const list = editor.querySelector('[data-field-list]');
    const template = editor.querySelector('[data-field-template]');
    const addButton = editor.querySelector('[data-add-field]');
    const initial = JSON.parse(output.value);

    const sync = () => {
      const cards = [...list.children];
      const campos = cards.map((card, index) => {
        const value = (key) => card.querySelector(`[data-key="${key}"]`);
        const tipo = value('tipo').value;
        const hasOptions = tipo === 'selector' || tipo === 'checks';
        card.querySelector('[data-field-heading]').textContent = `${index + 1}. ${TYPES[tipo]}`;
        card.querySelector('[data-options-container]').hidden = !hasOptions;
        value('opciones').disabled = !hasOptions;
        value('opciones').required = hasOptions;
        card.querySelector('[data-move-up]').disabled = index === 0;
        card.querySelector('[data-move-down]').disabled = index === cards.length - 1;
        card.querySelectorAll('[data-error-key]').forEach((field) => {
          field.dataset.formField = `formulario.campos.${index}.${field.dataset.errorKey}`;
        });
        return {
          id: card.dataset.fieldId,
          tipo,
          etiqueta: value('etiqueta').value,
          descripcion: value('descripcion').value,
          obligatorio: value('obligatorio').checked,
          opciones: hasOptions ? value('opciones').value.split('\n').map((option) => option.trim()).filter(Boolean) : [],
        };
      });
      output.value = JSON.stringify({ campos });
      editor.querySelector('[data-field-empty]').hidden = cards.length > 0;
      addButton.disabled = cards.length >= 30;
    };

    const add = (field) => {
      const card = template.content.firstElementChild.cloneNode(true);
      card.dataset.fieldId = field.id;
      ['tipo', 'etiqueta', 'descripcion'].forEach((key) => {
        card.querySelector(`[data-key="${key}"]`).value = field[key] ?? '';
      });
      card.querySelector('[data-key="obligatorio"]').checked = Boolean(field.obligatorio);
      card.querySelector('[data-key="opciones"]').value = (field.opciones ?? []).join('\n');
      list.append(card);
      return card;
    };

    (initial.campos ?? []).forEach(add);
    sync();
    list.addEventListener('input', sync);
    list.addEventListener('change', sync);
    list.addEventListener('click', (event) => {
      const button = event.target.closest('button');
      const card = button?.closest('[data-field-card]');
      if (!card) return;
      if (button.hasAttribute('data-remove-field')) card.remove();
      if (button.hasAttribute('data-move-up') && card.previousElementSibling) list.insertBefore(card, card.previousElementSibling);
      if (button.hasAttribute('data-move-down') && card.nextElementSibling) list.insertBefore(card.nextElementSibling, card);
      sync();
    });
    addButton.addEventListener('click', () => {
      if (list.children.length >= 30) return;
      const card = add({
        id: `campo_${Array.from(crypto.getRandomValues(new Uint8Array(16)), (byte) => byte.toString(16).padStart(2, '0')).join('')}`,
        tipo: editor.querySelector('[data-new-field-type]').value,
        etiqueta: '', descripcion: '', obligatorio: false, opciones: [],
      });
      sync();
      card.querySelector('[data-key="etiqueta"]').focus();
    });
    window.jQuery(form).on('form:validation-error', (_event, errors) => {
      const messages = Object.entries(errors).filter(([key]) => key.startsWith('formulario')).flatMap(([, values]) => values);
      const error = editor.querySelector('[data-form-error]');
      error.textContent = messages.join(' ');
      error.classList.toggle('hidden', messages.length === 0);
      error.setAttribute('aria-hidden', String(messages.length === 0));
    });
  });
}

export function initProductAnswers(scope = document) {
  scope.querySelectorAll('[data-product-answer-picker]').forEach((picker) => {
    if (picker.dataset.initialized) return;
    picker.dataset.initialized = 'true';
    const select = picker.closest('form').querySelector('[name="producto"]');
    const target = picker.querySelector('[data-product-answer-target]');
    const update = () => {
      const template = [...picker.querySelectorAll('template[data-product-fields]')]
        .find((item) => item.dataset.productFields === select.value);
      target.replaceChildren();
      if (template) target.append(template.content.cloneNode(true));
      initRequiredChecks(target);
    };
    // Preline triggers change through jQuery for its enhanced product selector.
    window.jQuery(select).on('change', update);
    update();
  });
  initRequiredChecks(scope);
}

function initRequiredChecks(scope) {
  scope.querySelectorAll('[data-required-checks]').forEach((group) => {
    if (group.dataset.initialized) return;
    group.dataset.initialized = 'true';
    const checks = [...group.querySelectorAll('input[type="checkbox"]:not(:disabled)')];
    if (!checks.length) return;
    const update = () => checks[0].setCustomValidity(checks.some((input) => input.checked) ? '' : 'Selecciona al menos una opción.');
    checks.forEach((input) => input.addEventListener('change', update));
    update();
  });
}
