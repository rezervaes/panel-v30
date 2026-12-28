import { lockFormButtons } from './request-buttons.js';
import FormRequest from './form';
import initArticlePicker, { updateArticleStock } from './article-picker';

export default function initOrderForms(scope = document) {
  scope.querySelectorAll('[data-order-form]').forEach((form) => {
    if (form.dataset.orderReady) return;
    form.dataset.orderReady = 'true';
    const feedback = FormRequest.create(form, { autoSubmit: false });
    const picker = initArticlePicker(form);
    const dialog = form.closest('dialog');
    const fields = form.querySelector('[data-order-fields]');
    const submit = dialog.querySelector('[data-order-submit]');
    const retry = dialog.querySelector('[data-order-retry]');
    const next = dialog.querySelector('[data-order-new]');
    const result = dialog.querySelector('[data-order-result]');
    const record = result.querySelector('[data-order-record]');
    const payment = form.querySelector('#pedido_generar_enlace');
    let busy = false, submittedBody = null;

    const update = () => {
      const { selected, valid } = picker.update();
      form.elements['cliente[email]'].required = payment.checked;
      submit.disabled = busy || selected === 0 || !valid;
      retry.disabled = busy;
      next.disabled = busy;
    };
    const showResult = (message, url, canRetry) => {
      form.hidden = true;
      submit.hidden = true;
      result.hidden = false;
      result.querySelector('[data-order-message]').textContent = message;
      record.hidden = !url;
      if (url) record.href = url;
      retry.hidden = !canRetry;
      next.hidden = canRetry;
      result.focus();
    };
    const send = async (repeat = false) => {
      if (busy) return;
      feedback.clearErrors();
      if (!repeat) {
        const { selected, valid } = picker.update();
        if (selected < 1 || selected > 100) {
          feedback.setGeneralError('Selecciona entre 1 y 100 artículos para el pedido.');
          return;
        }
        if (!valid) {
          picker.showAll();
          feedback.setGeneralError('Revisa las cantidades y el stock disponible antes de crear el pedido.');
          return;
        }
        submittedBody = new FormData(form);
        submittedBody.set('guardar_cliente', form.querySelector('#pedido_guardar_cliente').checked ? '1' : '0');
        submittedBody.set('generar_enlace_pago', payment.checked ? '1' : '0');
      }
      busy = true;
      fields.disabled = true;
      form.setAttribute('aria-busy', 'true');
      submit.textContent = 'Creando pedido...';
      retry.textContent = 'Reintentando...';
      update();
      const unlock = lockFormButtons(form);
      try {
        const response = await fetch(form.action, {
          method: 'POST', credentials: 'same-origin', body: submittedBody,
          headers: { Accept: 'application/json', 'X-CSRF-TOKEN': form.elements._token.value },
        });
        const data = await response.json();
        updateArticleStock(data.stock);
        if (data.output?.uuid && (response.ok || data.retryable)) {
          showResult(data.message, data.registro_url, Boolean(data.retryable));
        } else if (response.status === 422) {
          result.hidden = true;
          retry.hidden = true;
          form.hidden = false;
          submit.hidden = false;
          fields.disabled = false;
          picker.showAll();
          feedback.setErrors(data.errors || {});
          feedback.setGeneralError(data.message || 'Revisa los datos del pedido.');
        } else {
          throw new Error('No se ha podido confirmar el resultado. Reintenta la solicitud para continuar con el mismo pedido.');
        }
      } catch {
        showResult('No se ha podido confirmar el resultado. Reintenta la solicitud para continuar con el mismo pedido.', null, true);
      } finally {
        unlock();
        busy = false;
        form.removeAttribute('aria-busy');
        fields.disabled = form.hidden;
        submit.textContent = 'Crear pedido';
        retry.textContent = 'Reintentar envío';
        update();
      }
    };
    const changed = (event) => {
      if (!event.target.matches('[data-article-search]')) form.elements.solicitud_uuid.value = crypto.randomUUID();
      update();
    };
    form.addEventListener('input', changed);
    form.addEventListener('change', changed);
    form.addEventListener('articles:stock-updated', update);
    form.addEventListener('submit', (event) => { event.preventDefault(); send(); });
    retry.addEventListener('click', () => send(true));
    next.addEventListener('click', () => {
      form.reset();
      form.elements.solicitud_uuid.value = crypto.randomUUID();
      submittedBody = null;
      result.hidden = true;
      retry.hidden = true;
      next.hidden = true;
      form.hidden = false;
      fields.disabled = false;
      submit.hidden = false;
      picker.showAll();
      update();
      form.elements['cliente[nombre]'].focus();
    });
    update();
  });
}
