import initSwitches from './switch.js';

// Field names in the slot are relative: label -> respuestas[0][label].
export function prepareRepeaterItem(item, name, index, id) {
  const prefix = `${name}[${index}]`;
  const qualify = (field) => {
    const bracket = field.indexOf('[');
    return bracket < 0 ? `${prefix}[${field}]` : `${prefix}[${field.slice(0, bracket)}]${field.slice(bracket)}`;
  };
  const observers = [];
  item.repeaterCleanup = () => observers.forEach((observer) => observer.disconnect());
  const ids = new Map();
  item.querySelectorAll('[id]').forEach((element, position) => {
    const previous = element.id;
    element.id = `${id}-${index}-${position}`;
    ids.set(previous, element.id);
  });
  item.querySelectorAll('[name], [data-form-field], [data-switch-enable-fields], [for], [aria-describedby], [aria-labelledby]').forEach((element) => {
    if (element.hasAttribute('name')) element.name = qualify(element.name);
    if (element.hasAttribute('data-form-field')) element.dataset.formField = qualify(element.dataset.formField);
    if (element.hasAttribute('data-switch-enable-fields')) {
      element.dataset.switchEnableFields = JSON.stringify(JSON.parse(element.dataset.switchEnableFields).map(qualify));
    }
    ['for', 'aria-describedby', 'aria-labelledby'].forEach((attribute) => {
      if (!element.hasAttribute(attribute)) return;
      element.setAttribute(attribute, element.getAttribute(attribute).split(/\s+/).map((value) => ids.get(value) ?? value).join(' '));
    });
  });
  // Native unchecked checkboxes are omitted from FormData. Send an explicit 0.
  item.querySelectorAll('input[role="switch"][name]').forEach((toggle) => {
    const fallback = document.createElement('input');
    fallback.type = 'hidden';
    fallback.name = toggle.name;
    fallback.value = '0';
    toggle.before(fallback);
    const sync = () => { fallback.disabled = toggle.disabled; };
    const observer = new MutationObserver(sync);
    observer.observe(toggle, { attributes: true, attributeFilter: ['disabled'] });
    observers.push(observer);
    sync();
  });
}

export default function initRepeaters(scope = document) {
  scope.querySelectorAll('[data-repeater]').forEach((group) => {
    if (group.dataset.repeaterInitialized) return;
    group.dataset.repeaterInitialized = 'true';
    const list = group.querySelector('[data-repeater-items]');
    const template = group.querySelector('[data-repeater-template]');
    const addButton = group.querySelector('[data-repeater-add]');
    const minimum = Number(group.dataset.repeaterMin);
    const maximum = Number(group.dataset.repeaterMax);
    const initial = Number(group.dataset.repeaterInitial);
    let nextIndex = 0;
    const sync = () => {
      addButton.disabled = list.children.length >= maximum;
      [...list.children].forEach((item, index) => {
        item.querySelector('[data-repeater-heading]').textContent = `#${index + 1}`;
        item.querySelector('[data-repeater-remove]').disabled = list.children.length <= minimum;
      });
    };
    const add = (focus = false) => {
      if (list.children.length >= maximum) return;
      const item = template.content.firstElementChild.cloneNode(true);
      prepareRepeaterItem(item, group.dataset.repeaterName, nextIndex++, group.id);
      list.append(item);
      initSwitches(item);
      window.RezervaUI?.initSelects();
      window.RezervaUI?.initTextareas?.();
      sync();
      if (focus) item.querySelector('input:not([type="hidden"]):not(:disabled), textarea:not(:disabled), button:not(:disabled)')?.focus();
    };
    addButton.addEventListener('click', () => add(true));
    list.addEventListener('click', (event) => {
      const button = event.target.closest('[data-repeater-remove]');
      if (!button || button.closest('[data-repeater]') !== group || list.children.length <= minimum) return;
      const item = button.closest('[data-repeater-item]');
      item.querySelectorAll('select[data-hs-select]').forEach((select) => window.RezervaUI?.destroySelect?.(select));
      item.repeaterCleanup?.();
      item.remove();
      sync();
      addButton.focus();
    });
    const reset = () => {
      list.querySelectorAll('select[data-hs-select]').forEach((select) => window.RezervaUI?.destroySelect?.(select));
      [...list.children].forEach((item) => item.repeaterCleanup?.());
      list.replaceChildren();
      nextIndex = 0;
      for (let index = 0; index < initial; index++) add();
      sync();
    };
    group.closest('form')?.addEventListener('reset', () => queueMicrotask(reset));
    reset();
  });
}
