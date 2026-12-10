import ApiRequest from './api-request.js';

const instances = new WeakMap();
const pending = new WeakSet();

class DetalleRequest {
  static create(url, options = {}) {
    const scope = typeof options.scope === 'string'
      ? document.querySelector(options.scope)
      : options.scope ?? document;

    if (!scope?.addEventListener || !scope?.contains) {
      throw new Error('DetalleRequest: no se encontró el contenedor.');
    }
    if (typeof url !== 'string' || !url.trim()) {
      throw new Error('DetalleRequest: debes indicar una URL.');
    }
    new URL(url, window.location.origin);

    const current = instances.get(scope);
    if (current) {
      current.url = url;
      current.options = { ...options };
      return current;
    }

    const instance = new DetalleRequest(url, scope, options);
    instances.set(scope, instance);
    return instance;
  }

  constructor(url, scope, options) {
    this.url = url;
    this.scope = scope;
    this.options = { ...options };
    this.onClick = this.onClick.bind(this);
    this.scope.addEventListener('click', this.onClick);
  }

  onClick(event) {
    if (event.defaultPrevented || event.button > 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

    const target = event.target instanceof Element ? event.target : event.target?.parentElement;
    const element = target?.closest('[data-detalle]');
    if (!element || !this.scope.contains(element)) return;

    event.preventDefault();
    if (element.matches(':disabled') || element.getAttribute('aria-disabled') === 'true' || pending.has(element)) return;
    if (!element.dataset.detalle?.trim()) return;

    // ApiRequest handles HTTP/network failures. Also report setup or callback errors.
    this.load(element).catch((error) => {
      console.error('DetalleRequest: no se pudo consultar el detalle.', error);
    });
  }

  async load(element) {
    const id = element.dataset.detalle;
    const { scope, param = 'id', before, ...options } = this.options;
    const hasPlaceholder = this.url.includes('{id}');
    const path = this.url.replaceAll('{id}', encodeURIComponent(id));
    const url = new URL(ApiRequest.withQuery(path, options.data), window.location.origin);
    if (!hasPlaceholder) url.searchParams.set(param, id);

    pending.add(element);
    try {
      return await ApiRequest.get(url.toString(), {
        errorBanner: true,
        ...options,
        data: null,
        trigger: element,
        before(context) {
          Object.assign(context, { id, element });
          return before?.(context);
        },
      });
    } finally {
      pending.delete(element);
    }
  }

  destroy() {
    this.scope.removeEventListener('click', this.onClick);
    if (instances.get(this.scope) === this) instances.delete(this.scope);
  }
}

export default DetalleRequest;
