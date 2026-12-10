const instances = new WeakMap();

const setPreview = (elements, source) => {
  const hasPreview = Boolean(source);

  elements.preview.src = source || '';
  elements.preview.classList.toggle('hidden', !hasPreview);
  elements.placeholder.classList.toggle('hidden', hasPreview);
  elements.remove.classList.toggle('hidden', !hasPreview);
  elements.label.textContent = hasPreview
    ? elements.input.dataset.changeLabel
    : elements.input.dataset.buttonLabel;
};

const showClientError = (elements, message = '') => {
  elements.error.textContent = message;
  elements.error.classList.toggle('hidden', !message);
};

const initializeAvatarInput = (element) => {
  if (instances.has(element)) return instances.get(element);

  const elements = {
    input: element.querySelector('[data-avatar-file]'),
    preview: element.querySelector('[data-avatar-preview]'),
    placeholder: element.querySelector('[data-avatar-placeholder]'),
    remove: element.querySelector('[data-avatar-remove]'),
    label: element.querySelector('[data-avatar-button-label]'),
    error: element.querySelector('[data-avatar-client-error]'),
  };

  if (Object.values(elements).some((item) => !item)) return null;

  let objectUrl = null;
  const initialPreview = element.dataset.avatarInitialPreview || '';
  const maxSizeMb = Number(element.dataset.avatarMaxSize || 0);

  const releaseObjectUrl = () => {
    if (objectUrl) URL.revokeObjectURL(objectUrl);
    objectUrl = null;
  };

  const reset = () => {
    releaseObjectUrl();
    elements.input.value = '';
    showClientError(elements);
    setPreview(elements, initialPreview);
    elements.input.dispatchEvent(new Event('change', { bubbles: true }));
  };

  elements.input.addEventListener('change', () => {
    const file = elements.input.files?.[0];
    showClientError(elements);

    if (!file) {
      releaseObjectUrl();
      setPreview(elements, initialPreview);
      return;
    }

    if (!file.type.startsWith('image/')) {
      elements.input.value = '';
      setPreview(elements, initialPreview);
      showClientError(elements, 'El archivo seleccionado debe ser una imagen.');
      return;
    }

    if (maxSizeMb > 0 && file.size > maxSizeMb * 1024 * 1024) {
      elements.input.value = '';
      setPreview(elements, initialPreview);
      showClientError(elements, `La imagen no puede superar ${maxSizeMb} MB.`);
      return;
    }

    releaseObjectUrl();
    objectUrl = URL.createObjectURL(file);
    setPreview(elements, objectUrl);
  });

  elements.remove.addEventListener('click', reset);

  const instance = { reset, destroy: releaseObjectUrl };
  instances.set(element, instance);
  return instance;
};

export const initAvatarInputs = (scope = document) => {
  scope.querySelectorAll('[data-avatar-input]').forEach(initializeAvatarInput);
};

export default initAvatarInputs;
