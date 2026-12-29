const assert = require('node:assert/strict');
const { readFileSync } = require('node:fs');
const { join } = require('node:path');
const { test } = require('node:test');
const { Script } = require('node:vm');

const filename = join(__dirname, '../../resources/js/catalog-load-more.js');
const script = new Script(readFileSync(filename, 'utf8'), { filename });
const firstUrl = '/products/catalog?cursor=first';
const nextUrl = '/products/catalog?cursor=next';

function fakeClock() {
    const timers = new Map();
    let now = 0;
    let nextId = 0;

    return {
        setTimeout(callback, delay) {
            const id = ++nextId;
            timers.set(id, { callback, deadline: now + delay });
            return id;
        },
        clearTimeout(id) {
            timers.delete(id);
        },
        advance(milliseconds) {
            now += milliseconds;
            for (const [id, { callback, deadline }] of timers) {
                if (deadline <= now) {
                    timers.delete(id);
                    callback();
                }
            }
        },
        get pending() {
            return timers.size;
        },
    };
}

function stallUntilAborted(signal) {
    return new Promise((_, reject) => {
        if (signal.aborted) {
            reject(signal.reason);
        } else {
            signal.addEventListener('abort', () => reject(signal.reason), { once: true });
        }
    });
}

function catalogGroup(id, ...children) {
    const grid = { children, append: (...cards) => children.push(...cards) };
    return {
        dataset: { catalogCategory: String(id) },
        querySelector: (selector) => selector === '[data-category-grid]' ? grid : null,
    };
}

function setup(...replies) {
    const clock = fakeClock();
    const requests = [];
    const groups = [catalogGroup(1, 'original card')];
    const fragments = new Map();
    const lastItem = { textContent: '1' };
    let click;
    let reloads = 0;
    const button = {
        dataset: { loadMore: firstUrl },
        disabled: false,
        textContent: 'Load more',
        removed: false,
        hasAttribute: (name) => name === 'data-catalog-load-more',
        addEventListener(type, listener) {
            assert.equal(type, 'click');
            click = listener;
        },
        remove() {
            this.removed = true;
        },
    };
    const target = {
        querySelectorAll: (selector) => selector === '[data-catalog-category]' ? groups : [],
        append: (fragment) => groups.push(...fragment.children),
    };
    const document = {
        readyState: 'complete',
        querySelectorAll: (selector) => selector === '[data-load-more]' ? [button] : [],
        querySelector: (selector) => ({
            '[data-catalog-groups]': target,
            '[data-catalog-last-item]': lastItem,
        })[selector] ?? null,
        createElement(tag) {
            assert.equal(tag, 'template');
            // Only fixture HTML is needed; its parsed group stands in for a template fragment.
            return {
                set innerHTML(html) {
                    const group = fragments.get(html);
                    assert.ok(group, `Unexpected catalog HTML: ${html}`);
                    this.content = { children: [group], querySelector: group.querySelector };
                },
            };
        },
    };

    script.runInNewContext({
        document,
        window: { location: { reload: () => { reloads++; } } },
        AbortController,
        setTimeout: clock.setTimeout,
        clearTimeout: clock.clearTimeout,
        fetch(url, { signal }) {
            const reply = replies[requests.length];
            requests.push({ url, signal });
            assert.ok(reply, `Unexpected request: ${url}`);
            return reply(signal);
        },
    });

    return { button, click, clock, fragments, groups, lastItem, requests, get reloads() { return reloads; } };
}

function batch(data) {
    return Promise.resolve({ status: 200, ok: true, json: async () => data });
}

for (const phase of ['fetch', 'response body']) {
    test(`a stalled ${phase} times out after 15 seconds and retries the same URL`, async () => {
        let resolveHeaders;
        let readingBody = false;
        const app = setup(
            (signal) => phase === 'fetch' ? stallUntilAborted(signal) : new Promise((resolve) => {
                resolveHeaders = () => resolve({
                    status: 200,
                    ok: true,
                    json() {
                        readingBody = true;
                        return stallUntilAborted(signal);
                    },
                });
            }),
            () => batch({ groups: [], count: 0, nextUrl }),
        );
        const firstClick = app.click();
        const [{ signal }] = app.requests;
        assert.equal(app.button.disabled, true);
        assert.equal(app.button.textContent, 'Loading...');
        assert.equal(app.clock.pending, 1);

        if (phase === 'response body') {
            app.clock.advance(10_000);
            resolveHeaders();
            // Let the VM enter response.json() before advancing the shared deadline.
            await new Promise(setImmediate);
            assert.equal(readingBody, true);
            app.clock.advance(4_999);
        } else {
            app.clock.advance(14_999);
        }
        assert.equal(signal.aborted, false);
        assert.equal(app.button.textContent, 'Loading...');

        app.clock.advance(1);
        assert.equal(signal.aborted, true);
        await firstClick;
        assert.equal(app.button.disabled, false);
        assert.equal(app.button.textContent, 'Try again');
        assert.equal(app.button.dataset.loadMore, firstUrl);
        assert.equal(app.button.removed, false);
        assert.equal(app.clock.pending, 0);

        await app.click();
        assert.deepEqual(app.requests.map(({ url }) => url), [firstUrl, firstUrl]);
        assert.equal(app.requests[1].signal.aborted, false);
        assert.equal(app.button.dataset.loadMore, nextUrl);
        assert.equal(app.button.disabled, false);
        assert.equal(app.button.textContent, 'Load more');
        assert.equal(app.clock.pending, 0);
    });
}

test('clears the timeout when a request fails before the deadline', async () => {
    const app = setup(() => Promise.reject(new Error('Network error')));

    await app.click();
    assert.equal(app.button.disabled, false);
    assert.equal(app.button.textContent, 'Try again');
    assert.equal(app.button.dataset.loadMore, firstUrl);
    assert.equal(app.clock.pending, 0);
    app.clock.advance(15_000);
    assert.equal(app.requests[0].signal.aborted, false);
});

test('appends catalog batches, follows the next URL, and removes the button after the last batch', async () => {
    const existingHtml = '<section>next card</section>';
    const newHtml = '<section>new category card</section>';
    const lastHtml = '<section>last card</section>';
    const app = setup(
        () => batch({
            groups: [{ categoryId: 1, html: existingHtml }, { categoryId: 2, html: newHtml }],
            count: 2,
            nextUrl,
        }),
        () => batch({ groups: [{ categoryId: 2, html: lastHtml }], count: 1, nextUrl: null }),
    );
    const newGroup = catalogGroup(2, 'new category card');
    app.fragments.set(existingHtml, catalogGroup(1, 'next card'));
    app.fragments.set(newHtml, newGroup);
    app.fragments.set(lastHtml, catalogGroup(2, 'last card'));

    await app.click();
    assert.equal(app.groups.length, 2);
    assert.deepEqual(app.groups[0].querySelector('[data-category-grid]').children, ['original card', 'next card']);
    assert.equal(app.groups[1], newGroup);
    assert.equal(app.lastItem.textContent, '3');
    assert.equal(app.button.dataset.loadMore, nextUrl);
    assert.equal(app.button.textContent, 'Load more');
    assert.equal(app.button.disabled, false);
    assert.equal(app.button.removed, false);
    assert.equal(app.clock.pending, 0);

    await app.click();
    assert.deepEqual(app.requests.map(({ url }) => url), [firstUrl, nextUrl]);
    assert.equal(app.groups.length, 2);
    assert.deepEqual(newGroup.querySelector('[data-category-grid]').children, ['new category card', 'last card']);
    assert.equal(app.lastItem.textContent, '4');
    assert.equal(app.button.removed, true);
    assert.equal(app.clock.pending, 0);
    app.clock.advance(15_000);
    assert.ok(app.requests.every(({ signal }) => !signal.aborted));
});

test('HTTP 410 offers Refresh catalog and the next click reloads without fetching', async () => {
    let bodyReads = 0;
    const app = setup(() => Promise.resolve({
        status: 410,
        ok: false,
        json: async () => { bodyReads++; },
    }));

    await app.click();
    assert.equal(app.button.textContent, 'Refresh catalog');
    assert.equal(app.button.disabled, false);
    assert.equal(app.button.removed, false);
    assert.equal(app.button.dataset.loadMore, firstUrl);
    assert.equal(bodyReads, 0);
    assert.equal(app.reloads, 0);
    assert.equal(app.clock.pending, 0);

    await app.click();
    assert.equal(app.reloads, 1);
    assert.deepEqual(app.requests.map(({ url }) => url), [firstUrl]);
    assert.equal(app.clock.pending, 0);
});
