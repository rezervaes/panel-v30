import { lockFormButtons } from './request-buttons.js';
import FormRequest from './form';
import initArticlePicker, { updateArticleStock } from './article-picker';

export default function initInvoiceForms(scope = document) {
  scope.querySelectorAll('[data-invoice-form]').forEach((form) => {
    if (form.dataset.invoiceReady) return;
    form.dataset.invoiceReady = 'true';

    const feedback = FormRequest.create(form, { autoSubmit: false });
    const picker = initArticlePicker(form);
    const submit = document.querySelector(`[data-invoice-submit][form="${form.id}"]`);
    const dialog = form.closest('dialog');
    const preview = dialog.querySelector('[data-invoice-preview]');
    const frame = preview.querySelector('[data-invoice-frame]');
    const success = preview.querySelector('[data-invoice-success]');
    const edit = dialog.querySelector('[data-invoice-edit]');
    const download = dialog.querySelector('[data-invoice-download]');
    const close = dialog.querySelector('[data-invoice-close]');
    let busy = false;
    let hasPreview = false;
    let revision = 0;

    const showPreview = (visible) => {
      hasPreview = visible;
      form.classList.toggle('hidden', visible);
      preview.classList.toggle('hidden', !visible);
      submit.hidden = visible;
      close.hidden = visible;
      edit.hidden = !visible;
      download.hidden = !visible;
      if (!visible) frame.removeAttribute('srcdoc');
    };

    const update = () => {
      const { selected, valid } = picker.update();
      submit.disabled = busy || selected === 0 || !valid;
      download.disabled = busy || !hasPreview;
      edit.disabled = busy;
    };

    const changed = (event) => {
      if (!event.target.matches('[data-article-search]')) {
        revision++;
      }
      success.classList.add('hidden');
      update();
    };
    form.addEventListener('input', changed);
    form.addEventListener('change', changed);
    form.addEventListener('articles:stock-updated', () => {
      revision++;
      if (hasPreview) showPreview(false);
      update();
    });
    edit.addEventListener('click', () => {
      showPreview(false);
      form.elements.numero.focus();
      update();
    });
    const generate = async (finalInvoice = false) => {
      if (busy) return;
      feedback.clearErrors();
      success.classList.add('hidden');
      const { selected, valid } = picker.update();
      if (selected === 0 || selected > 100) {
        feedback.setGeneralError('Selecciona entre 1 y 100 artículos para la factura.');
        return;
      }
      if (!valid) {
        showPreview(false);
        picker.showAll();
        feedback.setGeneralError('Revisa las cantidades y el stock disponible antes de generar la factura.');
        return;
      }

      busy = true;
      form.setAttribute('aria-busy', 'true');
      submit.textContent = 'Preparando borrador...';
      download.textContent = 'Generando PDF...';
      const submittedRevision = revision;
      const body = new FormData(form);
      body.set('modo', finalInvoice ? 'factura' : 'borrador');
      update();
      const unlock = lockFormButtons(form);
      try {
        const response = await fetch(form.action, {
          method: 'POST',
          credentials: 'same-origin',
          headers: { Accept: finalInvoice ? 'application/pdf, application/json' : 'application/json', 'X-CSRF-TOKEN': form.querySelector('[name="_token"]').value },
          body,
        });
        if (!response.ok) {
          const data = await response.json().catch(() => ({}));
          updateArticleStock(data.stock);
          showPreview(false);
          if (response.status === 422 && data.errors) {
            picker.showAll();
            feedback.setErrors(data.errors);
          }
          throw new Error(data.message || 'No se ha podido generar la factura. Inténtalo de nuevo.');
        }

        const result = finalInvoice ? await response.blob() : await response.json();
        if (submittedRevision !== revision) {
          throw new Error('Los datos han cambiado. Vuelve a previsualizar el borrador.');
        }

        if (!finalInvoice) {
          if (typeof result.output?.html !== 'string') throw new Error('No se ha podido preparar la vista previa.');
          frame.srcdoc = result.output.html;
          preview.querySelector('[data-invoice-preview-total]').textContent = `${result.output.total} ${result.output.moneda}`;
          showPreview(true);
          preview.focus({ preventScroll: true });
          preview.scrollIntoView({ block: 'start' });
          return;
        }

        if (!response.headers.get('Content-Type')?.includes('application/pdf')) {
          throw new Error('No se ha recibido el PDF. Comprueba tu sesión e inténtalo de nuevo.');
        }

        const url = URL.createObjectURL(result);
        const link = document.createElement('a');
        const filename = response.headers.get('Content-Disposition')?.match(/filename="?([^";]+)"?/i)?.[1];
        link.href = url;
        link.download = filename || 'factura.pdf';
        document.body.append(link);
        link.click();
        link.remove();
        window.setTimeout(() => URL.revokeObjectURL(url), 60000);
        success.classList.remove('hidden');
      } catch (error) {
        showPreview(false);
        feedback.setGeneralError(error.message || 'No se ha podido generar la factura.');
      } finally {
        unlock();
        busy = false;
        form.removeAttribute('aria-busy');
        submit.textContent = 'Previsualizar borrador';
        download.textContent = 'Descargar factura';
        update();
      }
    };

    form.addEventListener('submit', (event) => {
      event.preventDefault();
      generate();
    });
    download.addEventListener('click', () => { if (hasPreview) generate(true); });
    update();
  });
}
