const parseDate = (value) => {
    if (!value) return null;

    const [year, month, day] = value.split('-').map(Number);
    const date = new Date(year, month - 1, day, 12);

    return Number.isNaN(date.getTime()) ? null : date;
};

const formatInputDate = (date) => [
    date.getFullYear(),
    String(date.getMonth() + 1).padStart(2, '0'),
    String(date.getDate()).padStart(2, '0'),
].join('-');

const addDays = (date, amount) => {
    const result = new Date(date);
    result.setDate(result.getDate() + amount);
    return result;
};

class WeekCalendar {
    constructor(root) {
        this.root = root;
        this.input = root.querySelector('[data-week-calendar-input]');
        this.title = root.querySelector('[data-week-calendar-title]');
        this.days = root.querySelector('[data-week-calendar-days]');
        this.viewport = root.querySelector('[data-week-calendar-viewport]');
        this.previous = root.querySelector('[data-week-calendar-previous]');
        this.next = root.querySelector('[data-week-calendar-next]');
        this.locale = root.dataset.locale || 'es-ES';
        this.min = parseDate(root.dataset.min);
        this.max = parseDate(root.dataset.max);
        this.disabledDates = new Set(JSON.parse(root.dataset.disabledDates || '[]'));
        this.selectedDate = parseDate(this.input.value) || new Date();
        this.visibleWeek = addDays(this.selectedDate, -3);
        this.buttons = [];

        this.previous.addEventListener('click', () => this.changeWeek(-1));
        this.next.addEventListener('click', () => this.changeWeek(1));
        this.days.addEventListener('scroll', () => this.updateNavigation(), { passive: true });
        if (this.viewport) {
            this.resizeObserver = new ResizeObserver(() => this.layout());
            this.resizeObserver.observe(this.viewport);
        }
        this.render();
    }

    isDisabled(date) {
        const value = formatInputDate(date);
        return (this.min && date < this.min)
            || (this.max && date > this.max)
            || this.disabledDates.has(value);
    }

    changeWeek(direction) {
        this.visibleWeek = addDays(this.visibleWeek, direction * 7);
        this.render();
    }

    select(date) {
        if (this.isDisabled(date)) return;

        this.selectedDate = date;
        this.visibleWeek = addDays(date, -3);
        this.input.value = formatInputDate(date);
        this.input.dispatchEvent(new Event('input', { bubbles: true }));
        this.input.dispatchEvent(new Event('change', { bubbles: true }));
        this.root.dispatchEvent(new CustomEvent('week-calendar:change', {
            bubbles: true,
            detail: { date: this.input.value },
        }));
        this.render();
    }

    centerButton(button, behavior = 'smooth') {
        if (!this.days || !button) return;

        const viewportWidth = this.viewport?.clientWidth ?? this.days.clientWidth;
        const trackRect = this.days.getBoundingClientRect();
        const buttonRect = button.getBoundingClientRect();
        const buttonCenterInTrack = (buttonRect.left - trackRect.left)
            + this.days.scrollLeft
            + (buttonRect.width / 2);
        const centeredPosition = buttonCenterInTrack - (viewportWidth / 2);
        const maxScroll = Math.max(0, this.days.scrollWidth - this.days.clientWidth);

        this.days.scrollTo({
            left: Math.min(Math.max(0, centeredPosition), maxScroll),
            behavior,
        });
    }

    layout() {
        const viewportWidth = this.viewport?.clientWidth ?? 0;
        if (!this.days || !this.buttons.length || !viewportWidth) return;

        this.centerButton(this.buttons.find((button) => button.getAttribute('aria-pressed') === 'true'), 'auto');
        this.updateNavigation();
    }

    updateNavigation() {
        const previousWeekEnd = addDays(this.visibleWeek, -1);
        const nextWeekStart = addDays(this.visibleWeek, 7);
        this.previous.disabled = Boolean(this.min && previousWeekEnd < addDays(this.min, -3));
        this.next.disabled = Boolean(this.max && nextWeekStart > this.max);
    }

    render() {
        const titleFormatter = new Intl.DateTimeFormat(this.locale, {
            weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
        });
        const weekdayFormatter = new Intl.DateTimeFormat(this.locale, { weekday: 'short' });
        this.title.textContent = titleFormatter.format(this.selectedDate);
        this.days.replaceChildren();
        this.buttons = [];

        for (let index = 0; index < 7; index += 1) {
            const date = addDays(this.visibleWeek, index);
            const value = formatInputDate(date);
            const selected = value === formatInputDate(this.selectedDate);
            const disabled = this.isDisabled(date);
            const button = document.createElement('button');

            button.type = 'button';
            button.disabled = disabled;
            button.dataset.date = value;
            button.setAttribute('aria-label', titleFormatter.format(date));
            button.setAttribute('aria-pressed', String(selected));
            button.className = [
                'min-w-0 w-full rounded-lg focus:outline-hidden disabled:opacity-50 disabled:pointer-events-none',
                this.root.dataset.dayClasses || 'h-12 text-[10px] sm:text-sm',
                selected
                    ? 'text-primary-content bg-primary focus:bg-primary'
                    : 'text-base-content/60 hover:bg-base-200 focus:bg-base-200',
            ].join(' ');

            const weekday = document.createElement('span');
            weekday.className = 'block capitalize';
            weekday.textContent = weekdayFormatter.format(date).replace('.', '');

            const day = document.createElement('span');
            day.className = `block${selected ? ' font-semibold' : ''}`;
            day.textContent = String(date.getDate());

            button.append(weekday, day);
            button.addEventListener('click', () => this.select(date));
            this.buttons.push(button);
            this.days.append(button);
        }

        this.updateNavigation();
        requestAnimationFrame(() => this.layout());
    }
}

export const initWeekCalendars = (scope = document) => {
    scope.querySelectorAll('[data-week-calendar]:not([data-week-calendar-initialized])').forEach((root) => {
        root.dataset.weekCalendarInitialized = 'true';
        new WeekCalendar(root);
    });
};
