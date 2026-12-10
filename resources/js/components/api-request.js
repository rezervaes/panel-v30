const activeRequests = new Map();
const debounceTimers = new Map();

const DEFAULTS = {
  data: null,
  headers: {},
  trigger: null,
  loadingText: null,
  errorBanner: false,
  errorMessage: 'No se ha podido completar la petición.',
  bannerDuration: 5000,
  key: null,
  before: null,
  success: null,
  error: null,
  complete: null,
};

class ApiRequest {
  static get(url, options = {}) {
    return this.send('GET', url, options);
  }

  static post(url, data = null, options = {}) {
    return this.send('POST', url, { ...options, data });
  }

  static put(url, data = null, options = {}) {
    return this.send('PUT', url, { ...options, data });
  }

  static patch(url, data = null, options = {}) {
    return this.send('PATCH', url, { ...options, data });
  }

  static delete(url, data = null, options = {}) {
    return this.send('DELETE', url, { ...options, data });
  }

  static async send(method, url, options = {}) {
    const settings = { ...DEFAULTS, ...options };
    const trigger = this.resolveElement(settings.trigger);
    const controller = new AbortController();
    const context = {
      ok: false,
      status: null,
      data: null,
      response: null,
      error: null,
      aborted: false,
      controller,
    };

    if (settings.before?.(context) === false) return context;

    if (settings.key) {
      this.cancel(settings.key);
      activeRequests.set(settings.key, controller);
    }

    this.clearBanner(settings.errorBanner);
    this.setLoading(trigger, true, settings.loadingText);

    try {
      const request = this.buildRequest(method, url, settings.data, settings.headers, controller.signal);
      context.response = await fetch(request.url, request.options);
      context.status = context.response.status;
      context.data = await this.parseResponse(context.response);
      context.ok = context.response.ok;

      if (!context.ok) {
        throw new Error(context.data?.message ?? settings.errorMessage);
      }

      settings.success?.(context.data, context);
    } catch (error) {
      context.error = error;
      context.aborted = error.name === 'AbortError';

      if (!context.aborted) {
        const message = context.data?.message ?? error.message ?? settings.errorMessage;
        this.showBanner(settings.errorBanner, message, settings.bannerDuration);
        settings.error?.(context.data, context);
      }
    } finally {
      if (settings.key && activeRequests.get(settings.key) === controller) {
        activeRequests.delete(settings.key);
      }

      this.setLoading(trigger, false, settings.loadingText);
      settings.complete?.(context);
    }

    return context;
  }

  static cancel(key) {
    activeRequests.get(key)?.abort();
    activeRequests.delete(key);
  }

  static debounce(key, callback, delay = 400) {
    window.clearTimeout(debounceTimers.get(key));

    const timer = window.setTimeout(() => {
      debounceTimers.delete(key);
      callback();
    }, delay);

    debounceTimers.set(key, timer);
  }

  static buildRequest(method, url, data, headers, signal) {
    const upperMethod = method.toUpperCase();
    const requestHeaders = {
      Accept: 'application/json',
      'X-Requested-With': 'XMLHttpRequest',
      ...this.csrfHeaders(),
      ...headers,
    };
    const options = {
      method: upperMethod,
      headers: requestHeaders,
      credentials: 'same-origin',
      signal,
    };

    if (upperMethod === 'GET' || upperMethod === 'HEAD') {
      return {
        url: this.withQuery(url, data),
        options,
      };
    }

    if (data instanceof FormData) {
      options.body = data;
    } else if (data != null) {
      options.headers['Content-Type'] = 'application/json';
      options.body = JSON.stringify(data);
    }

    return { url, options };
  }

  static withQuery(url, data) {
    if (!data) return url;

    const target = new URL(url, window.location.origin);
    const parameters = data instanceof URLSearchParams ? data : new URLSearchParams();

    if (!(data instanceof URLSearchParams)) {
      Object.entries(data).forEach(([key, value]) => {
        if (value == null || value === '') return;

        if (Array.isArray(value)) {
          value.forEach((item) => parameters.append(`${key}[]`, item));
        } else {
          parameters.set(key, value);
        }
      });
    }

    parameters.forEach((value, key) => target.searchParams.append(key, value));

    return target.toString();
  }

  static async parseResponse(response) {
    if (response.status === 204) return null;

    const contentType = response.headers.get('content-type') ?? '';
    return contentType.includes('application/json') ? response.json() : response.text();
  }

  static csrfHeaders() {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    return token ? { 'X-CSRF-TOKEN': token } : {};
  }

  static resolveElement(target) {
    if (!target) return null;
    if (target instanceof Element) return target;
    return document.querySelector(target);
  }

  static setLoading(trigger, loading, loadingText) {
    if (!trigger) return;

    trigger.disabled = loading;
    trigger.setAttribute('aria-busy', String(loading));

    if (loading) {
      trigger.dataset.apiRequestOriginalHtml = trigger.innerHTML;
      if (loadingText) trigger.textContent = loadingText;
    } else if (trigger.dataset.apiRequestOriginalHtml !== undefined) {
      trigger.innerHTML = trigger.dataset.apiRequestOriginalHtml;
      delete trigger.dataset.apiRequestOriginalHtml;
    }
  }

  static clearBanner(target) {
    const container = this.bannerContainer(target);
    container?.querySelector('[data-api-error-banner]')?.remove();
  }

  static showBanner(target, message, duration) {
    const container = this.bannerContainer(target);
    if (!container) return;

    const banner = document.createElement('div');
    banner.dataset.apiErrorBanner = '';
    banner.setAttribute('role', 'alert');
    banner.className = target === true
      ? 'fixed start-1/2 top-4 z-100 w-[calc(100%-2rem)] max-w-xl -translate-x-1/2 rounded-lg border border-destructive bg-layer p-4 text-sm text-destructive shadow-lg'
      : 'mb-4 rounded-lg border border-destructive bg-destructive/10 p-4 text-sm text-destructive';

    const text = document.createElement('span');
    text.textContent = message;
    banner.append(text);
    container.prepend(banner);

    if (duration > 0) {
      window.setTimeout(() => banner.remove(), duration);
    }
  }

  static bannerContainer(target) {
    if (!target) return null;
    if (target === true) return document.body;
    return this.resolveElement(target);
  }
}

export default ApiRequest;
