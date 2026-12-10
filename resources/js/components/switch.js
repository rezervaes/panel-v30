const boundSwitches = new WeakSet();
const boundForms = new WeakSet();
const selector = 'input[role="switch"][data-switch-enable-fields]';

export function syncSwitchFields(scope) {
  const controls = scope.elements
    ? [...scope.elements]
    : [...scope.querySelectorAll('input, select, textarea, button')].filter((field) => !field.form);
  const states = new Map();

  for (const toggle of controls.filter((field) => field.matches(selector))) {
    const names = JSON.parse(toggle.dataset.switchEnableFields);
    for (const field of controls) {
      if (field === toggle || !names.includes(field.name)) continue;
      // If several switches control a field, all must be on.
      states.set(field, (states.get(field) ?? true) && toggle.checked);
    }
  }

  for (const [field, enabled] of states) {
    // Setting disabled also updates Preline selects through their observer.
    if (field.disabled !== !enabled) field.disabled = !enabled;
  }
}

export default function initSwitches(scope = document) {
  const toggles = [...scope.querySelectorAll(selector)];
  if (scope.matches?.(selector)) toggles.unshift(scope);
  const scopes = new Set();

  for (const toggle of toggles) {
    const owner = toggle.form ?? toggle.ownerDocument;
    scopes.add(owner);
    if (!boundSwitches.has(toggle)) {
      toggle.addEventListener('change', () => syncSwitchFields(toggle.form ?? toggle.ownerDocument));
      boundSwitches.add(toggle);
    }
    if (toggle.form && !boundForms.has(toggle.form)) {
      toggle.form.addEventListener('reset', () => {
        // Reset fires before checked is restored to its default value.
        queueMicrotask(() => syncSwitchFields(owner));
      });
      boundForms.add(toggle.form);
    }
  }

  scopes.forEach(syncSwitchFields);
}
