import $ from 'jquery';

const DEFAULTS = {
  autoSubmit: true,
  clearOnInput: true,
  focusFirstError: true,
  scrollToError: true,
  resetOnSuccess: false,
  errorClass: 'border-error',
  focusErrorClasses: ['focus:border-error', 'focus:ring-error'],
  loadingText: null,
  beforeSubmit: null,
  success: null,
  validationError: null,
  error: null,
  complete: null,
};

class FormRequest {
  static create(target, options = {}) {
    const $form = target instanceof $ ? target.first() : $(target).first();

    if (!$form.length) {
      throw new Error(`FormRequest: no se encontró el formulario "${target}".`);
    }

    const current = $form.data('form-request');
    return current ?? new FormRequest($form, options);
  }

  constructor($form, options = {}) {
    this.$form = $form;
    this.options = { ...DEFAULTS, ...options };
    this.request = null;
    this.$submitters = this.$form.find('[type="submit"]');
    this.submitter = null;

    this.$form.data('form-request', this);
    this.bind();
  }

  bind() {
    this.$form.on('click.formRequest', '[type="submit"]', (event) => {
      this.submitter = event.currentTarget;
    });

    if (this.options.autoSubmit) {
      this.$form.on('submit.formRequest', (event) => {
        event.preventDefault();
        this.submit();
      });
    }

    if (this.options.clearOnInput) {
      this.$form.on('input.formRequest change.formRequest', ':input[name]', (event) => {
        this.clearError(event.currentTarget.name);
      });
    }
  }

  submit() {
    if (this.request) return this.request;

    this.clearErrors();

    const beforeResult = this.options.beforeSubmit?.(this);
    if (beforeResult === false) return null;

    const form = this.$form.get(0);
    const formData = new FormData(form);

    if (this.submitter?.name) {
      formData.append(this.submitter.name, this.submitter.value);
    }

    this.setLoading(true);
    this.$form.trigger('form:before', [formData, this]);

    this.request = $.ajax({
      url: this.options.url ?? this.$form.attr('action') ?? window.location.href,
      method: this.options.method ?? this.$form.attr('method') ?? 'POST',
      data: formData,
      processData: false,
      contentType: false,
      dataType: this.options.dataType ?? 'json',
      headers: {
        Accept: 'application/json',
        ...this.csrfHeaders(),
        ...this.options.headers,
      },
    })
      .done((response, textStatus, xhr) => {
        if (this.options.resetOnSuccess) form.reset();
        this.options.success?.(response, this, xhr);
        this.$form.trigger('form:success', [response, this, xhr]);
      })
      .fail((xhr) => {
        const response = xhr.responseJSON ?? {};

        if (xhr.status === 422 && response.errors) {
          if (response.code === 'two_factor_required') {
            this.$form.find('[data-two-factor-challenge]')
              .prop('hidden', false)
              .find('[name="secret[]"]').prop('disabled', false);
          }
          this.setErrors(response.errors);
          this.options.validationError?.(response.errors, response, this, xhr);
          this.$form.trigger('form:validation-error', [response.errors, response, this, xhr]);
          return;
        }

        this.setGeneralError(response.message ?? 'No se ha podido completar la petición.');
        this.options.error?.(response, this, xhr);
        this.$form.trigger('form:error', [response, this, xhr]);
      })
      .always((...args) => {
        this.request = null;
        this.setLoading(false);
        this.options.complete?.(this, ...args);
        this.$form.trigger('form:complete', [this, ...args]);
      });

    return this.request;
  }

  csrfHeaders() {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    return token ? { 'X-CSRF-TOKEN': token } : {};
  }

  setErrors(errors) {
    let $firstField = null;

    Object.entries(errors).forEach(([name, messages]) => {
      const $field = this.setError(name, Array.isArray(messages) ? messages[0] : messages);
      if (!$firstField?.length && $field?.length) $firstField = $field;
    });

    if ($firstField?.length) {
      if (this.options.scrollToError) {
        $firstField.get(0).scrollIntoView({ behavior: 'smooth', block: 'center' });
      }

      if (this.options.focusFirstError) {
        window.setTimeout(() => this.focusField($firstField), 200);
      }
    }

    return this;
  }

  setError(name, message) {
    const $fields = this.findFields(name);
    if (!$fields.length) return null;

    let $controls = $();
    $fields.each((_, field) => {
      const $field = $(field);
      $field.attr('data-form-invalid', 'true');
      $controls = $controls.add(this.controlsFor($field));
    });

    $controls
      .attr('aria-invalid', 'true')
      .addClass([this.options.errorClass, ...this.options.focusErrorClasses].join(' '))
      .attr('data-form-error-control', 'true');

    const $error = $fields.first().find('[data-form-error]').first();
    $error.text(message).removeClass('hidden').attr('aria-hidden', 'false');

    return $fields.first();
  }

  clearError(name) {
    this.findFields(name).each((_, field) => this.clearField($(field)));
    return this;
  }

  clearErrors() {
    this.$form.find('[data-form-field]').each((_, field) => this.clearField($(field)));
    this.$form.find('[data-form-general-error]').text('').addClass('hidden');
    return this;
  }

  clearField($field) {
    $field.removeAttr('data-form-invalid');
    $field.find('[data-form-error]').first().text('').addClass('hidden').attr('aria-hidden', 'true');
    this.controlsFor($field)
      .removeAttr('aria-invalid data-form-error-control')
      .removeClass([this.options.errorClass, ...this.options.focusErrorClasses].join(' '));
  }

  setGeneralError(message) {
    let $error = this.$form.find('[data-form-general-error]').first();

    if (!$error.length) {
      $error = $('<div>', {
        class: 'col-span-full mb-4 rounded-lg border border-error bg-error/10 p-3 text-sm text-error',
        'data-form-general-error': '',
        role: 'alert',
      }).prependTo(this.$form);
    }

    $error.text(message).removeClass('hidden');
    return this;
  }

  setLoading(loading) {
    this.$form.attr('aria-busy', String(loading));
    this.$submitters.prop('disabled', loading);

    this.$submitters.each((_, button) => {
      const $button = $(button);

      if (loading) {
        $button.data('form-original-html', $button.html());
        if (this.options.loadingText) $button.text(this.options.loadingText);
      } else if ($button.data('form-original-html') !== undefined) {
        $button.html($button.data('form-original-html')).removeData('form-original-html');
      }
    });

    this.$form.trigger(loading ? 'form:loading' : 'form:idle', [this]);
    return this;
  }

  findField(name) {
    return this.findFields(name).first();
  }

  findFields(name) {
    const candidates = this.fieldNameCandidates(name);
    return this.$form.find('[data-form-field]').filter((_, field) => candidates.includes(field.dataset.formField));
  }

  fieldNameCandidates(name) {
    const parts = name.split('.');
    const bracketed = parts.reduce((result, part, index) => index === 0 ? part : `${result}[${part}]`, '');
    const withoutIndexes = parts.filter((part) => !/^\d+$/.test(part));
    const arrayName = withoutIndexes.length > 1
      ? `${withoutIndexes[0]}[${withoutIndexes.slice(1).join('][')}][]`
      : `${withoutIndexes[0]}[]`;

    return [...new Set([name, bracketed, arrayName])];
  }

  controlsFor($field) {
    let $controls = $field.find('[data-form-control]');
    const select = $field.find('select[data-hs-select]').get(0);

    if (select && window.$hsSelectCollection) {
      const instance = window.$hsSelectCollection.find(({ element }) => element.el === select)?.element;
      $controls = $controls.add(instance?.toggle).add(instance?.wrapper);
    }

    return $controls.filter((_, control) => control != null);
  }

  focusField($field) {
    const editor = $field.find('[data-form-control][contenteditable]').get(0);
    if (editor) {
      editor.focus();
      return;
    }

    const select = $field.find('select[data-hs-select]').get(0);

    if (select && window.$hsSelectCollection) {
      const instance = window.$hsSelectCollection.find(({ element }) => element.el === select)?.element;
      instance?.toggle?.focus();
      return;
    }

    $field.find('[data-form-control]:not([type="hidden"])').first().trigger('focus');
  }

  destroy() {
    this.request?.abort();
    this.$form.off('.formRequest').removeData('form-request');
  }
}

export default FormRequest;
