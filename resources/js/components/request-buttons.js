const locks = new WeakMap();

export function lockButton(button, text) {
  if (!button) return () => {};

  let state = locks.get(button);
  if (!state) {
    state = {
      count: 0,
      disabled: button.disabled,
      busy: button.getAttribute('aria-busy'),
      children: text && button.tagName === 'BUTTON' ? [...button.childNodes] : null,
    };
    locks.set(button, state);
    button.disabled = true;
    button.setAttribute('aria-busy', 'true');
    if (state.children) button.textContent = text;
  }

  state.count++;
  return () => {
    if (--state.count) return;
    locks.delete(button);
    button.disabled = state.disabled;
    if (state.busy === null) button.removeAttribute('aria-busy');
    else button.setAttribute('aria-busy', state.busy);
    if (state.children) button.replaceChildren(...state.children);
  };
}

export function lockFormButtons(form, text) {
  // form.elements includes external footer buttons, except input[type=image].
  const buttons = new Set([...form.elements].filter(el =>
    el.matches('button, input[type=submit], input[type=button], input[type=reset]')
  ));
  for (const image of form.ownerDocument.querySelectorAll('input[type=image]')) {
    if (image.form === form) buttons.add(image);
  }
  const dialog = form.closest('dialog');
  for (const button of dialog?.querySelectorAll('button') ?? []) {
    if (!button.form && button.closest('dialog') === dialog) buttons.add(button);
  }

  const release = [...buttons].map(button =>
    lockButton(button, button.type === 'submit' && !button.disabled ? text : null)
  );
  return () => release.forEach(unlock => unlock());
}

export function initNativeForms() {
  const pending = new Map();
  window.addEventListener('submit', event => {
    const form = event.target;
    if (event.defaultPrevented || form.method === 'dialog') return;
    if (pending.has(form)) {
      event.preventDefault();
      return;
    }
    // Wait until the browser has collected the submitter's name and value.
    const onData = () => pending.set(form, lockFormButtons(form));
    form.addEventListener('formdata', onData, { once: true });
    setTimeout(() => form.removeEventListener('formdata', onData), 0);
  });
  window.addEventListener('pageshow', () => {
    pending.forEach(unlock => unlock());
    pending.clear();
  });
}
