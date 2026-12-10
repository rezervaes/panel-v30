class TimeSlots {
    constructor(root) {
        this.root = root;
        this.summary = root.querySelector('[data-time-slots-summary]');
        this.inputs = [...root.querySelectorAll('[data-time-slot-input]')];
        this.viewport = root.querySelector('[data-time-slots-viewport]');
        this.track = root.querySelector('[data-time-slots-track]');
        this.previous = root.querySelector('[data-time-slots-previous]');
        this.next = root.querySelector('[data-time-slots-next]');
        this.labels = [...root.querySelectorAll('[data-time-slot-label]')];

        this.inputs.forEach((input) => input.addEventListener('change', () => this.select(input)));
        this.previous?.addEventListener('click', () => this.move(-1));
        this.next?.addEventListener('click', () => this.move(1));
        this.track?.addEventListener('scroll', () => this.updateNavigation(), { passive: true });

        if (this.viewport && this.track) {
            this.resizeObserver = new ResizeObserver(() => this.layout());
            this.resizeObserver.observe(this.viewport);
            requestAnimationFrame(() => this.layout());
        }
    }

    select(input) {
        if (!input.checked || input.disabled) return;

        if (this.summary) {
            this.summary.replaceChildren(
                document.createTextNode('Hora seleccionada: '),
                Object.assign(document.createElement('strong'), {
                    className: 'font-semibold text-base-content',
                    textContent: input.value,
                }),
            );
        }

        this.centerSlot(input.closest('[data-time-slot-label]'));

        this.root.dispatchEvent(new CustomEvent('time-slots:change', {
            bubbles: true,
            detail: { value: input.value, name: input.name },
        }));
    }

    move(direction) {
        if (!this.track) return;

        this.track.scrollBy({
            left: direction * this.track.clientWidth,
            behavior: 'smooth',
        });
    }

    centerSlot(label, behavior = 'smooth') {
        if (!this.track || !label) return;

        const viewportWidth = this.viewport?.clientWidth ?? this.track.clientWidth;
        const trackRect = this.track.getBoundingClientRect();
        const labelRect = label.getBoundingClientRect();
        const labelCenterInTrack = (labelRect.left - trackRect.left)
            + this.track.scrollLeft
            + (labelRect.width / 2);
        const centeredPosition = labelCenterInTrack - (viewportWidth / 2);
        const maxScroll = Math.max(0, this.track.scrollWidth - this.track.clientWidth);

        this.track.scrollTo({
            left: Math.min(Math.max(0, centeredPosition), maxScroll),
            behavior,
        });
    }

    layout() {
        const viewportWidth = this.viewport?.clientWidth ?? 0;
        if (!this.track || !this.labels.length || !viewportWidth) return;

        this.centerSlot(this.inputs.find((input) => input.checked)?.closest('[data-time-slot-label]'), 'auto');
        this.updateNavigation();
    }

    updateNavigation() {
        if (!this.track) return;

        const maxScroll = this.track.scrollWidth - this.track.clientWidth;
        if (this.previous) this.previous.disabled = this.track.scrollLeft <= 1;
        if (this.next) this.next.disabled = this.track.scrollLeft >= maxScroll - 1;
    }
}

export const initTimeSlots = (scope = document) => {
    scope.querySelectorAll('[data-time-slots]:not([data-time-slots-initialized])').forEach((root) => {
        root.dataset.timeSlotsInitialized = 'true';
        new TimeSlots(root);
    });
};
