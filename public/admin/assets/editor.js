// Bigs Car Rental admin: the rich text editor (Word-like: bold, italics, underline, lists, links, subheadings).
// No library: a contenteditable box driven by the browser's own editing commands.
//
// Each [data-rich-editor] holds a <textarea> (the form field). The editor hides it, shows a toolbar and an
// editable box, and keeps the textarea filled with the box's HTML. Pasted text from Word or web pages is cleaned
// to the same short list of tags the server keeps (app/data/rich_text.php cleans it again on save, so this only
// keeps the box tidy). Without JavaScript the textarea shows the HTML and still saves.
//
// admin.js calls window.richEditors.init(root) on load and after every background page swap.

(() => {
    'use strict';

    const BLOCKS = { p: 'p', div: 'p', blockquote: 'p', h1: 'h3', h2: 'h3', h3: 'h3', h4: 'h4', h5: 'h4', h6: 'h4', ul: 'ul', ol: 'ol', li: 'li' };
    const INLINE = { strong: 'strong', b: 'strong', em: 'em', i: 'em', u: 'u', br: 'br' };
    const DROP = new Set(['script', 'style', 'iframe', 'object', 'embed', 'noscript', 'template', 'head', 'title', 'meta', 'link',
        'svg', 'math', 'form', 'input', 'button', 'select', 'textarea', 'img', 'video', 'audio', 'canvas', 'picture', 'xml']);

    const escapeHtml = (text) => text.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');

    /** A link address the site accepts (as rich_text_href() on the server), or null. */
    function safeHref(href) {
        href = (href || '').trim();
        if (/^(https?:\/\/[^\s<>"]+|mailto:[^\s<>"]+|tel:[0-9+().\s-]+)$/i.test(href)) return href;
        if (/^\/(?!\/)[^\s<>"]*$/.test(href) || /^#[A-Za-z0-9_-]+$/.test(href)) return href;
        return null;
    }

    /** What someone typed in the link box, made into an address: "sailingweek.com" → https://…, an email → mailto:. */
    function normaliseHref(text) {
        text = text.trim();
        if (/^[^\s@/]+@[^\s@/]+\.[^\s@/]+$/.test(text)) return 'mailto:' + text;
        if (/^\+?[0-9][0-9\s().-]{5,}$/.test(text)) return 'tel:' + text.replace(/[^0-9+]/g, '');
        if (!/^[a-z][a-z0-9+.-]*:/i.test(text) && !text.startsWith('/') && !text.startsWith('#')) return 'https://' + text;
        return text;
    }

    /** HTML cleaned to the tags the site keeps. */
    function clean(html) {
        const doc = new DOMParser().parseFromString('<body>' + html + '</body>', 'text/html');
        const walk = (node) => {
            let out = '';
            node.childNodes.forEach((child) => {
                if (child.nodeType === Node.TEXT_NODE) {
                    out += escapeHtml(child.textContent);
                    return;
                }
                if (child.nodeType !== Node.ELEMENT_NODE) return;   // comments (Word leaves many)
                const tag = child.tagName.toLowerCase();
                if (DROP.has(tag) || tag.includes(':')) {
                    if (tag.includes(':')) out += walk(child);       // Word's <o:p> and friends: keep the text
                    return;
                }
                const to = BLOCKS[tag] || INLINE[tag];
                if (to === 'br') {
                    out += '<br>';
                } else if (to) {
                    const inner = walk(child);
                    out += inner.trim() === '' && to !== 'p' ? inner : `<${to}>${inner}</${to}>`;
                } else if (tag === 'a') {
                    const href = safeHref(child.getAttribute('href'));
                    const inner = walk(child);
                    out += href ? `<a href="${escapeHtml(href)}">${inner}</a>` : inner;
                } else {
                    out += walk(child);   // span, font, section…: keep only the text inside
                }
            });
            return out;
        };
        return walk(doc.body).replace(/<p>(\s|&nbsp;|<br>)*<\/p>/g, '').trim();
    }

    /** Plain pasted text as paragraphs (blank lines) and line breaks (single newlines). */
    function textToHtml(text) {
        return text.replace(/\r\n?/g, '\n').split(/\n{2,}/).map((part) => part.trim()).filter(Boolean)
            .map((part) => '<p>' + escapeHtml(part).replace(/\n/g, '<br>') + '</p>').join('');
    }

    const exec = (command, value = null) => document.execCommand(command, false, value);

    function build(wrap) {
        const textarea = wrap.querySelector('textarea');
        if (!textarea || wrap.classList.contains('is-ready')) return;

        const buttons = [
            ['bold', 'B', 'Bold (Ctrl+B)'],
            ['italic', 'I', 'Italic (Ctrl+I)'],
            ['underline', 'U', 'Underline (Ctrl+U)'],
            '|',
            ['p', '¶', 'Normal text'],
            ...(wrap.hasAttribute('data-headings') ? [['h3', 'H', 'Heading'], ['h4', 'h', 'Small heading']] : []),
            ['insertUnorderedList', '• List', 'Bulleted list'],
            ['insertOrderedList', '1. List', 'Numbered list'],
            '|',
            ['link', 'Link', 'Make the selected text a link'],
            ['unlink', 'Unlink', 'Remove the link'],
            ['removeFormat', 'Clear', 'Remove bold, italics and underline from the selection'],
            '|',
            ['undo', '↶', 'Undo (Ctrl+Z)'],
            ['redo', '↷', 'Redo'],
        ];
        const toolbar = document.createElement('div');
        toolbar.className = 'rich-toolbar';
        toolbar.setAttribute('role', 'toolbar');
        toolbar.setAttribute('aria-label', 'Formatting');
        buttons.forEach((b) => {
            if (b === '|') {
                const sep = document.createElement('span');
                sep.className = 'sep';
                toolbar.append(sep);
                return;
            }
            const button = document.createElement('button');
            button.type = 'button';
            button.dataset.cmd = b[0];
            button.textContent = b[1];
            button.title = b[2];
            button.setAttribute('aria-label', b[2]);
            toolbar.append(button);
        });

        const linkBox = document.createElement('div');
        linkBox.className = 'rich-link-box';
        linkBox.hidden = true;
        linkBox.innerHTML = '<input type="text" placeholder="Web address, email or phone, e.g. https://sailingweek.com" aria-label="Link address">'
            + '<button type="button" class="small" data-link="apply">Add link</button>'
            + '<button type="button" class="small secondary" data-link="cancel">Cancel</button>';
        const linkInput = linkBox.querySelector('input');

        const area = document.createElement('div');
        area.className = 'rich-area';
        area.contentEditable = 'true';
        area.setAttribute('role', 'textbox');
        area.setAttribute('aria-multiline', 'true');
        area.setAttribute('aria-labelledby', textarea.id ? textarea.id + '-label' : '');
        const label = textarea.id ? document.querySelector(`label[for="${CSS.escape(textarea.id)}"]`) : null;
        if (label) {
            label.id = textarea.id + '-label';
            label.addEventListener('click', (event) => { event.preventDefault(); area.focus(); });
        }
        area.dataset.placeholder = 'Type here…';
        area.innerHTML = clean(textarea.value);

        wrap.prepend(toolbar, linkBox, area);
        wrap.classList.add('is-ready');

        const sync = () => { textarea.value = clean(area.innerHTML); };
        area.addEventListener('input', sync);
        area.addEventListener('blur', sync);
        const form = textarea.form;
        if (form) {
            // The background submit in admin.js builds FormData from the form: hand it the cleaned HTML.
            form.addEventListener('formdata', (event) => event.formData.set(textarea.name, clean(area.innerHTML)));
            form.addEventListener('submit', sync);
        }

        area.addEventListener('focus', () => {
            exec('defaultParagraphSeparator', 'p');   // Enter starts a <p>, not a <div>
            exec('styleWithCSS', false);              // <strong>, not style="font-weight…" (the site's CSP refuses inline styles)
        });

        area.addEventListener('paste', (event) => {
            const data = event.clipboardData;
            if (!data) return;
            event.preventDefault();
            const html = data.getData('text/html');
            const piece = html ? clean(html) : textToHtml(data.getData('text/plain'));
            if (piece) exec('insertHTML', piece);
        });
        area.addEventListener('drop', (event) => event.preventDefault());   // dragged-in files or pages

        // Typing a link: keep the selection while the link box has focus.
        let savedRange = null;
        const saveSelection = () => {
            const selection = window.getSelection();
            savedRange = selection.rangeCount && area.contains(selection.anchorNode) ? selection.getRangeAt(0).cloneRange() : null;
        };
        const restoreSelection = () => {
            area.focus();
            if (!savedRange) return;
            const selection = window.getSelection();
            selection.removeAllRanges();
            selection.addRange(savedRange);
        };
        const closeLinkBox = () => {
            linkBox.hidden = true;
            linkInput.value = '';
        };
        const applyLink = () => {
            const href = safeHref(normaliseHref(linkInput.value));
            if (!href) {
                linkInput.focus();
                return;
            }
            restoreSelection();
            const selection = window.getSelection();
            if (!selection.rangeCount || selection.getRangeAt(0).collapsed) {
                exec('insertHTML', `<a href="${escapeHtml(href)}">${escapeHtml(linkInput.value.trim())}</a>`);
            } else {
                exec('createLink', href);
            }
            closeLinkBox();
            sync();
        };
        linkBox.addEventListener('click', (event) => {
            const action = event.target.closest('[data-link]')?.dataset.link;
            if (action === 'apply') applyLink();
            if (action === 'cancel') { closeLinkBox(); restoreSelection(); }
        });
        linkInput.addEventListener('keydown', (event) => {
            if (event.key === 'Enter') { event.preventDefault(); applyLink(); }
            if (event.key === 'Escape') { event.preventDefault(); closeLinkBox(); restoreSelection(); }
        });

        toolbar.addEventListener('mousedown', (event) => {
            if (event.target.closest('button')) event.preventDefault();   // keep the selection in the box
        });
        toolbar.addEventListener('click', (event) => {
            const button = event.target.closest('button[data-cmd]');
            if (!button) return;
            const cmd = button.dataset.cmd;
            if (cmd === 'link') {
                saveSelection();
                const current = window.getSelection().anchorNode?.parentElement?.closest('a');
                linkInput.value = current && area.contains(current) ? current.getAttribute('href') : '';
                linkBox.hidden = false;
                linkInput.focus();
                return;
            }
            area.focus();
            if (cmd === 'p' || cmd === 'h3' || cmd === 'h4') {
                exec('formatBlock', `<${cmd}>`);
            } else {
                exec(cmd);
            }
            sync();
            updateState();
        });

        const updateState = () => {
            if (!area.contains(window.getSelection().anchorNode)) return;
            const block = (document.queryCommandValue('formatBlock') || '').toLowerCase().replace(/[<>]/g, '');
            toolbar.querySelectorAll('button[data-cmd]').forEach((button) => {
                const cmd = button.dataset.cmd;
                let on = false;
                if (['bold', 'italic', 'underline', 'insertUnorderedList', 'insertOrderedList'].includes(cmd)) {
                    try { on = document.queryCommandState(cmd); } catch (e) { on = false; }
                } else if (cmd === 'h3' || cmd === 'h4') {
                    on = block === cmd;
                }
                button.classList.toggle('is-on', on);
                if (['bold', 'italic', 'underline', 'insertUnorderedList', 'insertOrderedList', 'h3', 'h4'].includes(cmd)) {
                    button.setAttribute('aria-pressed', on ? 'true' : 'false');
                }
            });
        };
        document.addEventListener('selectionchange', updateState);
    }

    window.richEditors = {
        init(root) {
            (root || document).querySelectorAll('[data-rich-editor]').forEach(build);
        },
        clean,
    };
})();
