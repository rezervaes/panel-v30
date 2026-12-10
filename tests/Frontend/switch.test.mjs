import { test } from 'node:test';
import assert from 'node:assert/strict';
import initSwitches, { syncSwitchFields } from '../../resources/js/components/switch.js';

function field(name, names = null, checked = false) {
  return {
    name, checked, disabled: false, value: 'conservar',
    dataset: names ? { switchEnableFields: JSON.stringify(names) } : {},
    listeners: {},
    matches() { return names !== null; },
    addEventListener(event, callback) { (this.listeners[event] ??= []).push(callback); },
  };
}

function form(...elements) {
  const owner = {
    elements, listeners: {},
    querySelectorAll() { return elements.filter((item) => item.matches()); },
    addEventListener(event, callback) { (this.listeners[event] ??= []).push(callback); },
  };
  elements.forEach((item) => { item.form = owner; });
  return owner;
}

test('initial state, changes and reset control fields without losing values or duplicating listeners', async () => {
  const toggle = field('enviar', ['cliente[email]', 'cliente[telefono]']);
  const email = field('cliente[email]');
  const phone = field('cliente[telefono]');
  const unrelated = field('nombre');
  const owner = form(toggle, email, phone, unrelated);
  initSwitches(owner);
  initSwitches(owner);
  assert.equal(toggle.listeners.change.length, 1);
  assert.equal(email.disabled, true);
  assert.equal(phone.disabled, true);
  assert.equal(unrelated.disabled, false);
  toggle.checked = true;
  toggle.listeners.change[0]();
  assert.equal(email.disabled, false);
  assert.equal(phone.disabled, false);
  owner.listeners.reset[0]();
  toggle.checked = false;
  await Promise.resolve();
  assert.equal(email.disabled, true);
  assert.equal(email.value, 'conservar');
});

test('exact names, repeated controls and form isolation', () => {
  const toggle = field('activar', ['opciones[]', 'cliente[email]'], true);
  const first = field('opciones[]');
  const second = field('opciones[]');
  const otherFormField = field('cliente[email]');
  otherFormField.disabled = true;
  form(otherFormField);
  const owner = form(toggle, first, second);
  toggle.checked = false;
  syncSwitchFields(owner);
  assert.equal(first.disabled, true);
  assert.equal(second.disabled, true);
  toggle.checked = true;
  syncSwitchFields(owner);
  assert.equal(first.disabled, false);
  assert.equal(second.disabled, false);
  assert.equal(otherFormField.disabled, true);
});

test('all switches targeting a field must be checked', () => {
  const first = field('first', ['email'], true);
  const second = field('second', ['email'], false);
  const email = field('email');
  const owner = form(first, second, email);
  syncSwitchFields(owner);
  assert.equal(email.disabled, true);
  second.checked = true;
  syncSwitchFields(owner);
  assert.equal(email.disabled, false);
});
