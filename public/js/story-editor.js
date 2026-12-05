'use strict';

// Markdown subset rendered using DOM nodes, never user-provided HTML.
class StoryMarkdown {
    static inline(parent, text) {
        const pattern = /\*\*([^*\n]+)\*\*|\*([^*\n]+)\*|\[([^\]\n]+)\]\((https?:\/\/[^\s)]+)\)|`([^`\n]+)`/g;
        let offset = 0;
        for (const match of text.matchAll(pattern)) {
            parent.append(document.createTextNode(text.slice(offset, match.index)));
            const node = document.createElement(match[1] ? 'strong' : match[2] ? 'em' : match[3] ? 'a' : 'code');
            node.textContent = match[1] || match[2] || match[3] || match[5];
            if (match[3]) {
                node.href = match[4];
                node.rel = 'noopener noreferrer';
            }
            parent.append(node);
            offset = match.index + match[0].length;
        }
        parent.append(document.createTextNode(text.slice(offset)));
    }

    static render(target, source) {
        target.replaceChildren();
        let list = null;
        let paragraph = null;
        for (const line of source.replace(/\r\n?/g, '\n').split('\n')) {
            const heading = /^(#{1,6})\s+(.+)$/.exec(line);
            const item = /^\s*([-*]|\d+\.)\s+(.+)$/.exec(line);
            const quote = /^>\s?(.*)$/.exec(line);
            if (item) {
                paragraph = null;
                const tag = /\d/.test(item[1]) ? 'ol' : 'ul';
                if (!list || list.localName !== tag) {
                    list = document.createElement(tag);
                    target.append(list);
                }
                const li = document.createElement('li');
                this.inline(li, item[2]);
                list.append(li);
                continue;
            }
            list = null;
            if (!line.trim()) {
                paragraph = null;
                continue;
            }
            if (heading || quote) {
                paragraph = null;
                const node = document.createElement(heading ? `h${Math.min(6, heading[1].length + 1)}` : 'blockquote');
                this.inline(node, heading ? heading[2] : quote[1]);
                target.append(node);
                continue;
            }
            if (!paragraph) {
                paragraph = document.createElement('p');
                target.append(paragraph);
            } else {
                paragraph.append(document.createElement('br'));
            }
            this.inline(paragraph, line);
        }
    }
}

class StoryEditor {
    constructor(form) {
        this.form = form;
        this.content = form.querySelector('#story-content');
        this.preview = form.querySelector('[data-preview]');
        this.panes = form.querySelector('[data-editor-panes]');
        this.stats = form.querySelector('[data-stats]');
        this.status = form.querySelector('[data-draft-status]');
        this.restore = form.querySelector('[data-restore]');
        this.discard = form.querySelector('[data-discard]');
        this.fields = ['title', 'content'].map(name => form.elements.namedItem(name));
        const userId = document.body.dataset.userId;
        const storyId = form.elements.namedItem('id').value;
        this.key = `creepystories:story-draft:${location.pathname}:${userId}:${storyId}`;
        this.initial = JSON.stringify(this.snapshot());
        this.saved = this.readDraft();
        this.bind();
        form.querySelectorAll('[data-editor-controls]').forEach(node => node.hidden = false);
        this.setMode('edit');
        this.update();
        this.showDraft();
    }

    snapshot() {
        return Object.fromEntries(this.fields.map(field => [field.name, field.value]));
    }

    readDraft() {
        try {
            const draft = JSON.parse(localStorage.getItem(this.key));
            return draft && this.fields.every(field => typeof draft[field.name] === 'string') ? draft : null;
        } catch {
            return null;
        }
    }

    showDraft() {
        const different = this.saved && JSON.stringify(this.saved) !== JSON.stringify(this.snapshot());
        this.restore.hidden = !different;
        this.discard.hidden = !this.saved;
        this.status.textContent = different ? 'Dostupný lokálny koncept' : this.saved ? 'Koncept uložený v prehliadači' : '';
    }

    saveDraft() {
        try {
            const draft = this.snapshot();
            if (JSON.stringify(draft) === this.initial) {
                this.clearDraft();
                return;
            }
            localStorage.setItem(this.key, JSON.stringify(draft));
            this.saved = draft;
            this.showDraft();
        } catch {
            this.status.textContent = 'Lokálne uloženie nie je dostupné.';
        }
    }

    clearDraft() {
        try {
            localStorage.removeItem(this.key);
            this.saved = null;
            this.showDraft();
        } catch {
            this.status.textContent = 'Lokálny koncept sa nepodarilo odstrániť.';
        }
    }

    bind() {
        this.fields.forEach(field => field.addEventListener('input', () => {
            this.update();
            this.saveDraft();
        }));
        this.form.querySelectorAll('[data-mode]').forEach(button => button.addEventListener('click', () => this.setMode(button.dataset.mode)));
        this.form.querySelectorAll('[data-format]').forEach(button => button.addEventListener('click', () => this.format(button.dataset.format)));
        this.restore.addEventListener('click', () => {
            if (!this.saved) return;
            this.fields.forEach(field => field.value = this.saved[field.name]);
            this.update();
            this.showDraft();
        });
        this.discard.addEventListener('click', () => this.clearDraft());
        this.content.addEventListener('keydown', event => {
            if (!(event.ctrlKey || event.metaKey) || event.altKey) return;
            const key = event.key.toLowerCase();
            if (key !== 'b' && key !== 'i') return;
            event.preventDefault();
            this.format(key === 'b' ? 'bold' : 'italic');
        });
        this.content.addEventListener('invalid', () => this.setMode('edit'));
    }

    setMode(mode) {
        this.content.hidden = mode === 'preview';
        this.preview.hidden = mode === 'edit';
        this.panes.classList.toggle('editor-split', mode === 'both');
        this.form.querySelectorAll('[data-mode]').forEach(button => button.setAttribute('aria-pressed', String(button.dataset.mode === mode)));
        this.form.querySelectorAll('[data-format]').forEach(button => button.disabled = mode === 'preview');
        this.update();
    }

    format(type) {
        const field = this.content;
        const start = field.selectionStart;
        const end = field.selectionEnd;
        const selected = field.value.slice(start, end);
        const wrappers = {bold: ['**', '**'], italic: ['*', '*'], link: ['[', '](https://example.com)']};
        if (wrappers[type]) {
            const [before, after] = wrappers[type];
            const value = selected || (type === 'link' ? 'odkaz' : 'text');
            field.setRangeText(before + value + after, start, end, 'end');
            field.focus();
            field.setSelectionRange(start + before.length, start + before.length + value.length);
        } else {
            const lineStart = start === 0 ? 0 : field.value.lastIndexOf('\n', start - 1) + 1;
            const nextBreak = field.value.indexOf('\n', end);
            const lineEnd = nextBreak === -1 ? field.value.length : nextBreak;
            const lines = field.value.slice(lineStart, lineEnd).split('\n');
            const prefixes = {heading: '## ', quote: '> ', list: '- '};
            const value = lines.map((line, i) => (type === 'numbered' ? `${i + 1}. ` : prefixes[type]) + line).join('\n');
            field.setRangeText(value, lineStart, lineEnd, 'end');
            field.focus();
        }
        this.update();
        this.saveDraft();
    }

    update() {
        StoryMarkdown.render(this.preview, this.content.value);
        // Count text from separate blocks with spaces so adjacent paragraphs do not merge.
        const count = Array.from(this.preview.querySelectorAll('p,h2,h3,h4,h5,h6,li,blockquote')).reduce((sum, node) => {
            const copy = node.cloneNode(true);
            copy.querySelectorAll('br').forEach(br => br.replaceWith(' '));
            return sum + (copy.textContent.match(/[\p{L}\p{N}]+(?:[-’'][\p{L}\p{N}]+)*/gu) || []).length;
        }, 0);
        const chars = Array.from(this.content.value).length;
        this.stats.textContent = `Slová: ${count} · Znaky: ${chars} · Čítanie: ${Math.ceil(count / 200)} min`;
    }
}

document.querySelectorAll('[data-story-editor]').forEach(form => new StoryEditor(form));
document.querySelectorAll('[data-markdown]').forEach(node => StoryMarkdown.render(node, node.textContent));

// Only clear a draft after the server confirms a successful save via redirect.
const params = new URLSearchParams(location.search);
const savedId = params.get('savedDraft');
if (params.get('c') === 'story' && /^\d+$/.test(savedId || '')) {
    try {
        const userId = document.body.dataset.userId;

        if (userId) {
            localStorage.removeItem(
                `creepystories:story-draft:${location.pathname}:${userId}:${savedId}`
            );
        }
        params.delete('savedDraft');
        const query = params.toString();
        history.replaceState(null, '', location.pathname + (query ? `?${query}` : '') + location.hash);
    } catch {
        // Storage may be unavailable in private browsing.
    }
}
