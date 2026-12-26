import Alpine from 'alpinejs';
import axios from 'axios';

// Inline handlers such as onsubmit="…" are blocked by the security policy, so these attributes replace them.
document.addEventListener('submit', (event) => {
    const question = event.target.dataset.confirm;

    if (question && !window.confirm(question)) {
        event.preventDefault();
    }
});

document.addEventListener('change', (event) => {
    if (event.target.matches('[data-autosubmit]')) {
        event.target.form.requestSubmit();
    }
});

// Rows with a data-id that can be moved by dragging the handle or with the arrow buttons.
Alpine.data('sortableList', (url) => ({
    dragged: null,
    before: '',
    status: '',

    ids() {
        return [...this.$refs.rows.children].map((row) => Number(row.dataset.id));
    },

    startDrag(event) {
        this.dragged = event.target.closest('[data-id]');
        this.before = this.ids().join();
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', this.dragged.dataset.id);
        event.dataTransfer.setDragImage(this.dragged, 20, 20);
    },

    dragOver(event) {
        const row = event.target.closest('[data-id]');

        if (!this.dragged || !row || row === this.dragged || row.parentElement !== this.$refs.rows) {
            return;
        }

        const box = row.getBoundingClientRect();
        row[event.clientY > box.top + box.height / 2 ? 'after' : 'before'](this.dragged);
    },

    endDrag() {
        this.dragged = null;

        if (this.before !== this.ids().join()) {
            this.save();
        }
    },

    move(event, step) {
        const button = event.currentTarget;
        const row = button.closest('[data-id]');
        const other = step < 0 ? row.previousElementSibling : row.nextElementSibling;

        if (!other) {
            return;
        }

        other[step < 0 ? 'before' : 'after'](row);
        button.focus();
        this.save();
    },

    // One request at a time, so an older order can never overwrite a newer one.
    saving: false,
    again: false,

    async save() {
        if (this.saving) {
            this.again = true;
            return;
        }

        this.saving = true;
        this.status = 'Saving order…';

        try {
            do {
                this.again = false;
                await axios.patch(url, { ids: this.ids() });
            } while (this.again);

            this.status = 'Order saved.';
        } catch {
            this.status = 'The order could not be saved. Reload the page and try again.';
        } finally {
            this.saving = false;
        }
    },
}));

// Repeating form rows. "blank" is an empty row: a string or an object.
Alpine.data('repeater', (rows, blank, max) => ({
    nextKey: 0,
    rows: [],

    init() {
        this.rows = rows.map((value) => this.wrap(value));
    },

    wrap(value) {
        return { key: this.nextKey++, value: typeof blank === 'object' ? { ...blank, ...value } : value };
    },

    add() {
        if (this.rows.length < max) {
            this.rows.push(this.wrap(blank));
            this.$nextTick(() => this.$refs.rows.lastElementChild?.querySelector('input')?.focus());
        }
    },

    remove(index) {
        this.rows.splice(index, 1);
    },
}));

// A list of short words, such as technologies.
Alpine.data('tagInput', (tags, max) => ({
    tags,
    text: '',

    add() {
        for (const tag of this.text.split(',').map((value) => value.trim()).filter(Boolean)) {
            if (this.tags.length < max && !this.tags.some((other) => other.toLowerCase() === tag.toLowerCase())) {
                this.tags.push(tag);
            }
        }

        this.text = '';
    },
}));

// Shows chosen photos before they are uploaded.
Alpine.data('imagePreview', () => ({
    previews: [],

    show(event) {
        this.previews.forEach((url) => URL.revokeObjectURL(url));
        this.previews = [...event.target.files].map((file) => URL.createObjectURL(file));
    },
}));

// Stops a form from being sent twice.
Alpine.data('adminForm', () => ({
    busy: false,
}));

// Google preview next to the search title and description. "title" and "text" are the fields used while those are empty.
Alpine.data('searchPreview', ({ title, text, company }) => ({
    values: {},

    init() {
        const form = this.$root.closest('form');
        const read = () => {
            this.values = Object.fromEntries(
                [title, text, 'slug', 'meta_title', 'meta_description'].map((name) => [name, form.elements[name]?.value.trim() ?? '']),
            );
        };

        form.addEventListener('input', read);
        read();
    },

    get slug() {
        return (this.values.slug || this.values[title] || '')
            .normalize('NFKD').toLowerCase().replace(/[^a-z0-9\s-]/g, '').trim().replace(/[\s-]+/g, '-');
    },

    get fullTitle() {
        return `${this.values.meta_title || this.values[title] || 'Page title'} | ${company}`;
    },

    get description() {
        return this.values.meta_description || this.values[text] || '';
    },

    // Google cuts by width, so these lengths are a guide and not a limit.
    get titleState() {
        return this.rate(this.fullTitle.length, 30, 65, 'with the company name');
    },

    get descriptionState() {
        return this.rate(this.description.length, 70, 160, this.values.meta_description ? '' : 'from the text used instead');
    },

    rate(length, min, max, note) {
        const advice = length > max ? 'the end may be cut off' : length < min ? 'there is room for more detail' : 'good length';

        return { good: length >= min && length <= max, text: `${length} characters${note ? ` ${note}` : ''}: ${advice}.` };
    },
}));
