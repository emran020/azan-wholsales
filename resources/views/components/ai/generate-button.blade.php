@props([
    'field',                    // description | short_description | specifications | warning | brief_description
    'target',                   // id of the textarea to fill
    'subject' => 'product',     // product | generic
    'subjectId' => null,
    'nameField' => 'name',      // form field holding the name while unsaved
    'label' => null,            // what the review dialog calls this field
])

@can('ai-text-generate')
<div class="ai-generate" style="display:flex; align-items:center; gap:8px; margin:4px 0 6px;">
    <button type="button" class="btn btn-xs js-ai-generate"
            data-subject="{{ $subject }}"
            data-field="{{ $field }}"
            data-target="{{ $target }}"
            data-subject-id="{{ $subjectId }}"
            data-name-field="{{ $nameField }}"
            data-label="{{ $label ?? ucwords(str_replace('_', ' ', $field)) }}"
            style="background:linear-gradient(135deg,#1f5c4a,#5fbfa0); color:#fff; border:none; border-radius:6px; padding:4px 12px; font-size:12px; font-weight:600;">
        <i class="fa fa-magic"></i> Generate with AI
    </button>
    <span class="js-ai-status" style="font-size:12px; color:#718096;"></span>
</div>
@endcan

@once
@push('scripts')
<div id="ai-review-modal" style="display:none; position:fixed; inset:0; z-index:10050; background:rgba(26,32,44,.55); padding:24px; overflow:auto;">
    <div role="dialog" aria-modal="true" aria-labelledby="ai-review-title"
         style="background:#fff; max-width:760px; margin:40px auto; border-radius:10px; box-shadow:0 20px 50px rgba(0,0,0,.3); overflow:hidden;">
        <div style="display:flex; align-items:center; justify-content:space-between; gap:12px; padding:14px 20px; border-bottom:1px solid #e2e8f0;">
            <div>
                <h4 id="ai-review-title" style="margin:0; font-size:16px; font-weight:700; color:#2d3748;">Review before it goes in</h4>
                <small id="ai-review-sub" style="color:#718096;"></small>
            </div>
            <button type="button" class="js-ai-cancel" aria-label="Close"
                    style="border:none; background:none; font-size:22px; line-height:1; color:#a0aec0; cursor:pointer;">&times;</button>
        </div>

        <div style="padding:16px 20px;">
            <div id="ai-review-notice" style="display:none; background:#faf1de; border:1px solid #d9a63f; color:#8a5d06; border-radius:6px; padding:10px 12px; margin-bottom:12px; font-size:12px;"></div>
            <details id="ai-research" open style="display:none; margin-bottom:12px;">
                <summary>Product research sources</summary>
                <ul id="ai-research-sources"></ul>
                <iframe id="ai-search-suggestions" title="Google Search suggestions" sandbox="allow-popups allow-popups-to-escape-sandbox" referrerpolicy="no-referrer" style="display:none; width:100%; height:160px; border:0;"></iframe>
            </details>
            {{-- Editable on purpose: the point of this dialog is that nothing
                 reaches the field until a person has read it and, where it is
                 wrong, fixed it. Carries .skip so core.js leaves it alone at
                 page load; the script below turns it into the same Redactor
                 editor the fields use, once the dialog is actually visible. --}}
            <div id="ai-review-rich">
                <textarea id="ai-review-text" rows="12" class="skip"
                          style="width:100%; font-size:13px; line-height:1.55; border:1px solid #cbd2dc; border-radius:6px; padding:10px;"></textarea>
            </div>
            {{-- Plain fields (e.g. specifications) are ordinary textareas on
                 the form, so they are reviewed as plain text too: an editor
                 here would hand them markup the field cannot show. --}}
            <textarea id="ai-review-plain" rows="8" class="skip"
                      style="display:none; width:100%; font-size:13px; line-height:1.55; border:1px solid #cbd2dc; border-radius:6px; padding:10px;"></textarea>
            <small style="color:#718096;">Edit anything here first. Accept puts exactly what you see into the field; it is still not saved until you save the form.</small>
        </div>

        <div style="display:flex; align-items:center; justify-content:space-between; gap:10px; padding:12px 20px; border-top:1px solid #e2e8f0; background:#f8fafc;">
            <span id="ai-review-meta" style="font-size:12px; color:#718096;"></span>
            <span style="display:flex; gap:8px;">
                <button type="button" class="btn btn-default btn-sm js-ai-cancel">Cancel</button>
                <button type="button" class="btn btn-default btn-sm js-ai-regenerate">Regenerate</button>
                <button type="button" class="btn btn-primary btn-sm js-ai-accept">Accept</button>
            </span>
        </div>
    </div>
</div>

<script>
(function () {
    var modal   = document.getElementById('ai-review-modal');
    var titleEl = document.getElementById('ai-review-title');
    var subEl   = document.getElementById('ai-review-sub');
    var textEl  = document.getElementById('ai-review-text');
    var metaEl  = document.getElementById('ai-review-meta');
    var noticeEl= document.getElementById('ai-review-notice');
    var richBox = document.getElementById('ai-review-rich');
    var plainEl = document.getElementById('ai-review-plain');

    // These forms are long and the dialog is absolutely positioned; keeping it
    // inside a <form> also risks a stray submit, so it lives on <body>.
    document.body.appendChild(modal);

    var current = null;   // the button that opened the dialog
    var plainMode = false; // true while reviewing for a plain textarea

    /** The Redactor instance attached to a textarea, if core.js made one. */
    function redactorFor(field) {
        if (!window.jQuery || !field) return null;
        var instance = window.jQuery.data(field, 'redactor');
        return instance ? window.jQuery(field) : null;
    }

    function escapeHtml(value) {
        return value.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
    }

    /**
     * The fields hold HTML. A skill may answer in either shape: the long
     * description writes its own headings, lists and table, while the shorter
     * skills answer in plain text. Markup from the server has already been
     * reduced to an allowlist there, so it goes in as it is; plain text gets
     * paragraphs so the line breaks survive.
     */
    function toHtml(text) {
        if (/^\s*<(div|p|h[234]|ul|ol|table)\b/i.test(text)) {
            return text;
        }

        return text.split(/\n{2,}/).map(function (block) {
            return '<p>' + escapeHtml(block).replace(/\n/g, '<br>') + '</p>';
        }).join('');
    }

    /**
     * The reverse, for plain textareas: any markup a skill slips in becomes
     * readable text instead of literal tags on the page. DOMParser builds an
     * inert document, so nothing in the markup runs or loads.
     */
    function toPlainText(text) {
        if (!/<[a-z!\/][\s\S]*>|&[a-z#0-9]+;/i.test(text)) {
            return text;
        }

        var marked = text.replace(/<br\s*\/?>/gi, '\n')
                         .replace(/<\/(p|div|li|h[1-6]|tr)>/gi, '$&\n');
        var doc = new DOMParser().parseFromString(marked, 'text/html');

        return (doc.body.textContent || '')
            .replace(/ /g, ' ')
            .replace(/[ \t]+\n/g, '\n')
            .replace(/\n{3,}/g, '\n\n')
            .trim();
    }

    /**
     * Build the review editor the first time the dialog opens.
     *
     * core.js initialises Redactor at document ready, when this dialog is
     * still display:none — and Redactor sizes itself on init, so an editor
     * built then opens with no usable height. Deferring to first open avoids
     * that, and keeps the same toolbar the product fields have.
     */
    function ensureReviewEditor() {
        if (!window.jQuery || !window.jQuery.fn || !window.jQuery.fn.redactor) {
            return null;
        }

        if (!window.jQuery.data(textEl, 'redactor')) {
            window.jQuery(textEl).redactor({
                buttons: [
                    'formatting', '|',
                    'alignleft', 'aligncenter', 'alignright', 'justify', '|',
                    'bold', 'italic', 'underline', '|',
                    'unorderedlist', 'orderedlist', '|',
                    'link', '|',
                    'html',
                ],
                formattingTags: ['p', 'h3', 'h4'],
                convertDivs: false,
                minHeight: 260,
                // A full description runs past 900px unaided, which pushes
                // Accept below the fold. Cap it and let the editor scroll.
                maxHeight: 420,
            });
        }

        return window.jQuery.data(textEl, 'redactor') ? window.jQuery(textEl) : null;
    }

    function setEditorHtml(editor, html) {
        var instance = window.jQuery.data(editor[0], 'redactor');

        // A previous review may have left the editor in HTML source mode.
        // Every new result should open as the formatted, editable preview.
        if (instance && instance.opts.visual === false) {
            editor.redactor('toggleVisual');
        }

        editor.redactor('set', html);
    }

    function setReviewHtml(html) {
        var editor = ensureReviewEditor();

        if (editor) {
            setEditorHtml(editor, html);
            return;
        }

        textEl.value = html;
    }

    function getReviewHtml() {
        var editor = window.jQuery && window.jQuery.data(textEl, 'redactor')
            ? window.jQuery(textEl)
            : null;

        return (editor ? editor.redactor('get') : textEl.value) || '';
    }

    /** Show the review box that matches the target field. */
    function useReviewMode(plain) {
        plainMode = plain;
        richBox.style.display = plain ? 'none' : '';
        plainEl.style.display = plain ? '' : 'none';
    }

    function setReview(text) {
        if (plainMode) {
            plainEl.value = toPlainText(text);
            return;
        }

        setReviewHtml(toHtml(text));
    }

    function getReview() {
        return plainMode ? plainEl.value : getReviewHtml();
    }

    function readField(field) {
        var editor = redactorFor(field);
        return (editor ? editor.redactor('get') : field.value) || '';
    }

    function writeField(field, text) {
        var editor = redactorFor(field);

        if (editor) {
            setEditorHtml(editor, toHtml(text));
            return;
        }

        field.value = toPlainText(text);
        field.dispatchEvent(new Event('input', { bubbles: true }));
        field.dispatchEvent(new Event('change', { bubbles: true }));
    }

    function statusFor(button) {
        return button.closest('.ai-generate').querySelector('.js-ai-status');
    }

    function say(button, message, colour) {
        var el = statusFor(button);
        el.style.color = colour;
        el.textContent = message;
    }

    function closeModal() {
        modal.style.display = 'none';
        current = null;
    }

    function openModal(button, data) {
        current = button;

        var label = button.dataset.label || 'text';
        titleEl.textContent = 'Review the generated ' + label.toLowerCase();
        subEl.textContent = 'Nothing is written to the form until you press Accept.';
        metaEl.textContent = data.tokens + ' tokens · ' + data.latency + ' ms';
        showResearch(data.research);

        if (!data.text || data.text.trim() === '') {
            metaEl.textContent = 'The provider returned nothing. Press Regenerate, or try another provider.';
        }

        // Two fields carry a duty of care beyond ordinary copy, so the
        // reviewer is told what to check rather than left to remember.
        var warn = {
            description: 'Check ingredients, benefits and instructions against the product label. Missing facts must stay omitted; automated checks cannot verify every claim.',
            short_description: 'Check this summary against the product label before accepting.',
            specifications: 'Check every figure against the pack or the supplier sheet. A specification the model could not find is one it must leave out — not one it should guess.',
            warning: 'Safety text. For a medicine this is a regulatory document: no dosage, no indications, no side effects. If it reads like advice, rewrite it or cancel.'
        }[button.dataset.field];

        var researchWarn = (data.research && data.research.warning) ? data.research.warning : '';
        var notices = [researchWarn, warn].filter(Boolean);
        noticeEl.style.display = notices.length ? 'block' : 'none';
        noticeEl.textContent = (researchWarn ? '⚠ Review required: ' : '') + notices.join(' ');
        noticeEl.style.fontWeight = researchWarn ? '600' : '400';
        noticeEl.setAttribute('role', researchWarn ? 'alert' : 'note');

        // A field core.js did not turn into an editor is a plain textarea,
        // and is reviewed as one.
        useReviewMode(!redactorFor(document.getElementById(button.dataset.target)));

        // Visible before the editor is built, so Redactor has a real box to
        // measure; the same reason the content is set afterwards.
        modal.style.display = 'block';
        setReview(data.text || '');
    }

    // Form field -> the label the prompt uses. The labels match the ones the
    // server builds from a saved record, so a product describes the same way
    // whether or not it has been saved yet. The server keeps its own copy of
    // this list and drops anything not on it.
    var CONTEXT_FIELDS = {
        product: {
            name: 'Name',
            meta_title: 'Meta title',
            meta_description: 'Meta description',
            sku: 'SKU',
            brand_id: 'Brand',
            'category_id[]': 'Category',
            packaging: 'Packaging',
            product_unit_id: 'Unit',
            pack_size: 'Pack size',
            box_size: 'Box size',
            strength: 'Strength',
            weight: 'Weight',
            generic_id: 'Generic',
            product_form_id: 'Dosage form',
            manufacture_country_id: 'Country of manufacture',
            mfr_part_number: 'Manufacturer part number',
            product_color_id: 'Colour',
            product_size_id: 'Size',
            specifications: 'Recorded specifications'
        },
        generic: {
            name: 'Name'
        }
    };

    // A select submits an id; the prompt needs the word a person would read,
    // so take the chosen option's text. Multi-selects join their labels.
    function fieldValue(el) {
        if (!el) return '';

        if (el.tagName === 'SELECT') {
            var picked = Array.prototype.filter.call(el.options, function (o) { return o.selected; });
            return picked.map(function (o) { return (o.text || '').trim(); })
                         .filter(function (t) { return t && t !== '--' && !/^(select|choose)\b/i.test(t); })
                         .join(', ');
        }

        // Editor-backed fields hold HTML; the prompt wants readable text.
        var raw = el.value || '';
        if (/<[a-z][\s\S]*>/i.test(raw)) {
            var tmp = document.createElement('div');
            tmp.innerHTML = raw;
            raw = tmp.textContent || '';
        }
        return raw.replace(/\s+/g, ' ').trim();
    }

    function collectContext(button) {
        var map = CONTEXT_FIELDS[button.dataset.subject] || {};
        var context = {};

        Object.keys(map).forEach(function (fieldName) {
            var el = document.querySelector('[name="' + fieldName + '"]');
            var value = fieldValue(el);

            // Keep ingredient/source detail; ordinary identity fields stay short.
            if (value) context[map[fieldName]] = value.slice(0, fieldName === 'specifications' ? 8000 : 500);
        });

        // The name field is configurable per usage, so it wins over the map.
        var nameInput = document.querySelector('[name="' + button.dataset.nameField + '"]');
        var name = fieldValue(nameInput);
        if (name) context.Name = name.slice(0, 500);

        return context;
    }

    function showResearch(research) {
        var box = document.getElementById('ai-research');
        var list = document.getElementById('ai-research-sources');
        var suggestions = document.getElementById('ai-search-suggestions');
        list.replaceChildren();
        suggestions.srcdoc = '';
        suggestions.style.display = 'none';
        box.style.display = research && research.sources && research.sources.length ? 'block' : 'none';
        (research && research.sources || []).forEach(function (source) {
            if (!/^https?:\/\//i.test(source.url || '')) return;
            var item = document.createElement('li');
            var link = document.createElement('a');
            link.href = source.url;
            link.textContent = source.title || source.url;
            link.target = '_blank';
            link.rel = 'noopener noreferrer';
            item.appendChild(link);
            list.appendChild(item);
        });
        if (research && research.search_suggestions) {
            suggestions.srcdoc = research.search_suggestions;
            suggestions.style.display = 'block';
        }
    }

    function generate(button) {
        var body = {
            subject: button.dataset.subject,
            field: button.dataset.field,
            subject_id: button.dataset.subjectId || null,
            context: collectContext(button)
        };

        button.disabled = true;
        say(button, /^(short_)?description$/.test(button.dataset.field) ? 'Researching this product and writing…' : 'Generating…', '#718096');

        return fetch('{{ route('admin.ai.generate.text') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content
                                || document.querySelector('input[name="_token"]')?.value
            },
            body: JSON.stringify(body)
        })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (res) {
            if (!res.ok || !res.data.ok) {
                say(button, res.data.message || 'Generation failed.', '#b4341f');
                return null;
            }
            say(button, '', '#718096');
            return res.data;
        })
        .catch(function () {
            say(button, 'Could not reach the server.', '#b4341f');
            return null;
        })
        .finally(function () { button.disabled = false; });
    }

    document.addEventListener('click', function (event) {
        var button = event.target.closest('.js-ai-generate');

        if (button) {
            if (!document.getElementById(button.dataset.target)) return;
            generate(button).then(function (data) { if (data) openModal(button, data); });
            return;
        }

        if (event.target.closest('.js-ai-cancel') || event.target === modal) {
            closeModal();
            return;
        }

        if (event.target.closest('.js-ai-regenerate') && current) {
            var regenerating = current;
            metaEl.textContent = 'Generating…';
            generate(regenerating).then(function (data) {
                if (data) {
                    setReview(data.text || '');
                    showResearch(data.research);
                    metaEl.textContent = data.tokens + ' tokens · ' + data.latency + ' ms';
                } else {
                    metaEl.textContent = 'Regeneration failed — the text above is unchanged.';
                }
            });
            return;
        }

        if (event.target.closest('.js-ai-accept') && current) {
            var target = document.getElementById(current.dataset.target);
            var text = getReview().trim();

            // Tags alone are not content: an editor emptied by hand still
            // reports <p><br></p> or similar.
            if (text.replace(/<[^>]*>/g, '').replace(/&nbsp;/g, ' ').trim() === '') {
                metaEl.textContent = 'Nothing to accept — the box is empty.';
                return;
            }

            // Overwriting what someone already wrote stays a deliberate choice.
            var existing = readField(target).replace(/<[^>]*>/g, '').trim();

            if (existing !== '' && !confirm('Replace the text already in this field?')) {
                return;
            }

            writeField(target, text);

            say(current, 'Accepted — review the form, then save.', '#3f7d3a');
            closeModal();
        }
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && modal.style.display === 'block') {
            closeModal();
        }
    });
})();
</script>
@endpush
@endonce
