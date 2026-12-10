import { test } from 'node:test';
import assert from 'node:assert/strict';
import { prepareRepeaterItem } from '../../resources/js/components/repeater.js';

function element(attributes = {}, dataset = {}) {
  return {
    ...attributes, dataset,
    hasAttribute(key) { return key in attributes; },
    getAttribute(key) { return attributes[key]; },
    setAttribute(key, value) { attributes[key] = value; },
  };
}

test('groups scope names, errors, switch dependencies and accessible IDs independently', () => {
  const create = (index) => {
    const input = element({ id: 'label', name: 'label' });
    const select = element({ id: 'tags', name: 'tags[]' });
    const textarea = element({ id: 'descripcion', name: 'descripcion' });
    const field = element({ 'data-form-field': 'label' }, { formField: 'label' });
    const label = element({ for: 'label', 'aria-describedby': 'descripcion' });
    const toggle = element({ name: 'visible', 'data-switch-enable-fields': '' }, { switchEnableFields: '["label", "tags[]"]' });
    const nodes = [input, select, textarea, field, label, toggle];
    const item = { querySelectorAll(selector) {
      if (selector === '[id]') return [input, select, textarea];
      if (selector.startsWith('input[role')) return [];
      return nodes;
    } };
    prepareRepeaterItem(item, 'respuestas', index, 'grupo');
    assert.equal(input.name, `respuestas[${index}][label]`);
    assert.equal(select.name, `respuestas[${index}][tags][]`);
    assert.equal(textarea.name, `respuestas[${index}][descripcion]`);
    assert.equal(toggle.name, `respuestas[${index}][visible]`);
    assert.equal(field.dataset.formField, input.name);
    assert.deepEqual(JSON.parse(toggle.dataset.switchEnableFields), [input.name, select.name]);
    assert.equal(label.getAttribute('for'), input.id);
    assert.equal(label.getAttribute('aria-describedby'), textarea.id);
    return input.id;
  };
  assert.notEqual(create(0), create(1));
});

test('switch fallback shares indexed name and follows disabled state with cleanup', () => {
  let notify;
  let disconnected = false;
  const toggle = element({ name: 'visible', disabled: false });
  toggle.before = (fallback) => { toggle.fallback = fallback; };
  globalThis.document = { createElement: () => ({}) };
  globalThis.MutationObserver = class {
    constructor(callback) { notify = callback; }
    observe() {}
    disconnect() { disconnected = true; }
  };
  try {
    const item = { querySelectorAll(selector) {
      if (selector === '[id]') return [];
      return [toggle];
    } };
    prepareRepeaterItem(item, 'respuestas', 2, 'grupo');
    assert.equal(toggle.fallback.name, 'respuestas[2][visible]');
    assert.equal(toggle.fallback.value, '0');
    assert.equal(toggle.fallback.disabled, false);
    toggle.disabled = true;
    notify();
    assert.equal(toggle.fallback.disabled, true);
    item.repeaterCleanup();
    assert.equal(disconnected, true);
  } finally {
    delete globalThis.document;
    delete globalThis.MutationObserver;
  }
});
