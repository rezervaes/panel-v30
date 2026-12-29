const selector = 'input[role="switch"][data-activate]';

function syncSwitch(toggle) {
  const name = toggle.dataset.activate;
  if (!name || !toggle.form) return;

  for (const field of toggle.form.elements) {
    if (field !== toggle && field.name === name) {
      field.disabled = !toggle.checked;
    }
  }
}

function syncSwitches(scope) {
  scope.querySelectorAll(selector).forEach(syncSwitch);
}

document.addEventListener('change', ({ target }) => {
  if (target.matches(selector)) syncSwitch(target);
});

document.addEventListener('reset', ({ target }) => {
  queueMicrotask(() => syncSwitches(target));
});

syncSwitches(document);
window.addEventListener('pageshow', () => syncSwitches(document));
