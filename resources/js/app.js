import $ from 'jquery';
import _ from 'lodash';

window.$ = $;
window.jQuery = $;
window._ = _;

import axios from 'axios';
import ApiRequest from './components/api-request';
import initDeleteActions from './components/delete-action';
import DetalleRequest from './components/detalle-request';
import FormRequest from './components/form';
import initInvoiceForms from './components/invoice-form';
import initOrderForms from './components/order-form';
import initAvatarInputs from './components/avatar-input';
import initSwitches from './components/switch';
import initRepeaters from './components/repeater';
import initCopyMarkup from './components/copy-markup';
import initTextEditors from './components/text-editor';
import Sortable from 'sortablejs';
import { initProductFormEditors, initProductAnswers } from './components/product-form-editor';
import HSCollapse from 'preline/plugins/collapse-non-auto';
import "@tailwindplus/elements";


import { initWeekCalendars } from './week-calendar';
import { initTimeSlots } from './time-slots';

window.axios = axios;
window.ApiRequest = ApiRequest;
window.DetalleRequest = DetalleRequest;
window.FormRequest = FormRequest;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

import ApexCharts from 'apexcharts';
window.ApexCharts = ApexCharts;


import HSInputNumber from '@preline/input-number/non-auto.mjs';
import HSPinInput from '@preline/pin-input/non-auto.mjs';
import HSRangeSlider from '@preline/range-slider/non-auto.mjs';
import HSSelect from '@preline/select/non-auto.mjs';
import HSStrongPassword from '@preline/strong-password/non-auto.mjs';
import HSCombobox from '@preline/combobox/non-auto.mjs';
import HSCopyMarkup from '@preline/copy-markup/non-auto.mjs';
import HSDatepicker from '@preline/datepicker/non-auto.mjs';
import HSFileUpload from '@preline/file-upload/non-auto.mjs';
import HSTextareaAutoHeight from '@preline/textarea-auto-height/non-auto.mjs';
import HSToggleCount from '@preline/toggle-count/non-auto.mjs';
import HSTogglePassword from '@preline/toggle-password/non-auto.mjs';
import HSScrollspy from '@preline/scrollspy/non-auto.mjs';
import HSScrollNav from '@preline/scroll-nav/non-auto.mjs';
import HSDropdown from '@preline/dropdown/non-auto.mjs';
import HSOverlay from '@preline/overlay/non-auto.mjs';
import HSTooltip from '@preline/tooltip/non-auto.mjs';
import ClipboardJS from 'clipboard';

const initSortables = () => {
  document.querySelectorAll('[data-sortable]').forEach((element) => {
    if (Sortable.get(element)) return;

    new Sortable(element, {
      animation: 150,
    });
  });
};

const initClipboards = () => {
  document.querySelectorAll('.js-clipboard, .js-clipboard-example').forEach((button) => {
    const clipboard = new ClipboardJS(button, {
      container: button.closest('dialog') ?? document.body,
    });
    const defaultIcon = button.querySelector('.js-clipboard-default');
    const successIcon = button.querySelector('.js-clipboard-success');
    const label = button.querySelector('.js-clipboard-success-text');
    const originalText = label?.textContent;
    let resetTimeout;

    clipboard.on('success', (event) => {
      event.clearSelection();
      clearTimeout(resetTimeout);
      defaultIcon?.classList.add('hidden');
      successIcon?.classList.remove('hidden');
      if (label) label.textContent = button.dataset.clipboardSuccessText || 'Copiado';

      resetTimeout = setTimeout(() => {
        defaultIcon?.classList.remove('hidden');
        successIcon?.classList.add('hidden');
        if (label) label.textContent = originalText;
      }, 800);
    });
  });
};

const initPreline = () => {
  // Workaround for @preline/scroll-nav 5.0.0: its autoInit filters this
  // collection before ensuring that it exists.
  window.$hsRemoveElementCollection ??= [];
  initAvatarInputs();
  initInvoiceForms();
  initOrderForms();
  initSwitches();

  HSStrongPassword.autoInit();
  HSCollapse.autoInit();
  HSInputNumber.autoInit();
  HSPinInput.autoInit();
  HSRangeSlider.autoInit();
  HSSelect.autoInit();
  HSScrollspy.autoInit();
  HSScrollNav.autoInit();
  HSDropdown.autoInit();
  HSOverlay.autoInit();
  HSTooltip.autoInit();
  HSCombobox.autoInit();
  HSCopyMarkup.autoInit();
  initCopyMarkup();
  HSDatepicker.autoInit();
  HSFileUpload.autoInit();
  HSTextareaAutoHeight.autoInit();
  HSToggleCount.autoInit();
  HSTogglePassword.autoInit();
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initPreline);
} else {
  initPreline();
}

const initReservation = (scope = document) => {
  try {
    initWeekCalendars(scope);
  } catch (error) {
    console.error('No se pudo inicializar el calendario semanal.', error);
  }

  try {
    initTimeSlots(scope);
  } catch (error) {
    console.error('No se pudo inicializar el selector horario.', error);
  }
};

window.RezervaUI = {
  initSwitches,
  initRepeaters,
  initTextareas() {
    HSTextareaAutoHeight.autoInit();
  },
  destroySelect(select) {
    HSSelect.getInstance(select)?.destroy();
  },
  initReservation,
  initTextEditors,
  initSelects() {
    HSSelect.autoInit();
  },
  initDropdowns() {
    HSDropdown.autoInit();
  },
  initPinInputs(scope = document) {
    HSPinInput.autoInit();

    scope.querySelectorAll('[data-hs-pin-input]').forEach((pinInput) => {
      const output = pinInput.parentElement?.querySelector('[data-pairing-code]');
      if (!output) return;

      const syncValue = () => {
        output.value = [...pinInput.querySelectorAll('[data-hs-pin-input-item]')]
          .map((input) => input.value)
          .join('')
          .toUpperCase();
      };

      pinInput.addEventListener('input', syncValue);
      syncValue();
    });
  },
};

window.addEventListener('rezerva:reservation:init', (event) => {
  initReservation(event.detail?.scope ?? document);
});

initDeleteActions();

const initApplication = () => {
  initSortables();
  initPreline();
  initClipboards();
  initTextEditors();
  initReservation();
  initProductFormEditors();
  initProductAnswers();
  initRepeaters();
};

if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initApplication, { once: true });
} else {
  initApplication();
}
