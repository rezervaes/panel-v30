import ApiRequest from './api-request.js';

export default function initDeleteActions() {
  document.addEventListener('click', (event) => {
    const button = event.target.closest('[data-delete-url]');
    if (!button || button.disabled) return;
    event.preventDefault();
    if (!window.confirm(button.dataset.deleteMessage)) return;
    ApiRequest.delete(button.dataset.deleteUrl, null, {
      trigger: button,
      loadingText: 'Eliminando...',
      errorBanner: true,
      success() {
        if (button.dataset.deleteRedirect) window.location.assign(button.dataset.deleteRedirect);
        else window.location.reload();
      },
    });
  });
}
