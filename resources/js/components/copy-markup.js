import HSCopyMarkup from '@preline/copy-markup/non-auto.mjs';

export function initCopyMarkupVisibility(group, scope = document) {
  if (group.dataset.showWhen === undefined) return;

  const form = group.closest('form');
  const select = [...(form ?? scope).querySelectorAll('select')]
    .find((control) => control.name === group.dataset.showWhen);
  const syncVisibility = () => {
    const visible = select?.value === group.dataset.showWhenValue;
    group.hidden = !visible;
    group.disabled = !visible;
  };

  select?.addEventListener('change', syncVisibility);
  form?.addEventListener('reset', () => setTimeout(syncVisibility, 0));
  syncVisibility();
}

export default function initCopyMarkup(scope = document) {
  scope.querySelectorAll('[data-copy-markup]').forEach((group) => {
    if (group.dataset.copyMarkupInitialized) return;
    group.dataset.copyMarkupInitialized = 'true';

    const addButton = group.querySelector('[data-hs-copy-markup]');
    const destroyButton = group.querySelector('[data-copy-markup-destroy]');
    const reinitializeButton = group.querySelector('[data-copy-markup-reinitialize]');
    const options = JSON.parse(addButton.getAttribute('data-hs-copy-markup'));
    const template = group.querySelector(options.targetSelector).cloneNode(true);
    const wrapper = group.querySelector(options.wrapperSelector);
    let instance = new HSCopyMarkup(addButton, { targetSelector: template });

    const syncDeleteButtons = () => {
      const buttons = wrapper.querySelectorAll('[data-hs-copy-markup-delete-item]');
      buttons.forEach((button) => {
        button.disabled = buttons.length <= 1;
      });
    };

    const bindMinimumItems = () => {
      instance.on('copy', syncDeleteButtons);
      instance.on('delete', syncDeleteButtons);
      syncDeleteButtons();
    };

    bindMinimumItems();

    initCopyMarkupVisibility(group, scope);

    destroyButton.addEventListener('click', () => {
      instance.destroy();
      // Preline 5 retains some delete listeners when multiple items exist.
      wrapper.querySelectorAll('[data-hs-copy-markup-delete-item]').forEach((button) => {
        const replacement = button.cloneNode(true);
        replacement.disabled = true;
        button.replaceWith(replacement);
      });
      addButton.disabled = true;
      destroyButton.disabled = true;
      reinitializeButton.disabled = false;
    });

    reinitializeButton.addEventListener('click', () => {
      wrapper.querySelectorAll('[data-hs-copy-markup-delete-item]').forEach((button) => {
        button.disabled = false;
      });
      addButton.disabled = false;
      instance = new HSCopyMarkup(addButton, { targetSelector: template });
      bindMinimumItems();
      destroyButton.disabled = false;
      reinitializeButton.disabled = true;
    });
  });
}
