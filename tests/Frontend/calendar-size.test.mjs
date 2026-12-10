import { test } from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

class Element {
    constructor() { this.dataset = {}; this.children = []; this.attributes = {}; this.value = '2026-10-15'; }
    addEventListener() {}
    setAttribute(key, value) { this.attributes[key] = value; }
    getAttribute(key) { return this.attributes[key]; }
    append(...children) { this.children.push(...children); }
    appendChild(child) { this.append(child); }
    replaceChildren() { this.children = []; }
    set innerHTML(value) { this.children = []; this.html = value; }
}

for (const [size, weekClasses, monthClasses] of [
    ['sm', 'h-10 text-[10px] sm:text-xs', 'size-7 text-[10px]'],
    ['md', 'h-12 text-[10px] sm:text-sm', 'size-8.5 text-[11px]'],
    ['lg', 'h-16 text-xs sm:text-base', 'size-10 text-sm'],
]) {
    test(`week calendar preserves ${size} when navigating`, () => {
        const nodes = new Map();
        const root = new Element();
        root.dataset = { dayClasses: weekClasses, locale: 'es-ES' };
        root.querySelector = (selector) => {
            if (!nodes.has(selector)) nodes.set(selector, new Element());
            return nodes.get(selector);
        };
        const context = vm.createContext({
            document: { createElement: () => new Element() },
            ResizeObserver: class { observe() {} }, requestAnimationFrame: () => {},
        });
        const source = readFileSync('resources/js/week-calendar.js', 'utf8').replace('export const initWeekCalendars', 'const initWeekCalendars');
        vm.runInContext(source + '\nglobalThis.Calendar = WeekCalendar;', context);
        const calendar = new context.Calendar(root);
        calendar.changeWeek(1);
        const buttons = nodes.get('[data-week-calendar-days]').children;
        assert.equal(buttons.length, 7);
        for (const button of buttons) assert.ok(button.className.includes(weekClasses));
    });

    test(`month calendar preserves ${size} after date update`, () => {
        const grid = new Element();
        const root = new Element();
        root.dataset = { dayClasses: monthClasses, activo: '2026-10-15', eventos: '[]' };
        root.querySelector = (selector) => selector === '[data-grid]' ? grid : new Element();
        const context = vm.createContext({ document: {
            readyState: 'complete', querySelectorAll: () => [root],
            createElement: () => new Element(), addEventListener() {},
        } });
        const blade = readFileSync('resources/views/components/calendario/mes.blade.php', 'utf8');
        vm.runInContext(blade.match(/<script>([\s\S]*?)<\/script>/)[1], context);
        root._mesUpdate('2026-11-15');
        const buttons = grid.children.filter((child) => child.type === 'button');
        assert.equal(buttons.length, 30);
        for (const button of buttons) assert.ok(button.className.includes(monthClasses));
    });
}
