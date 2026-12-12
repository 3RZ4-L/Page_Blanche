@extends('layouts.mainLayout')

@section('title', 'Create Entry')

@section('content')
    <h1>New entry</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <div id="editorError" class="alert alert-danger" hidden>Write something before saving.</div>

    <form method="POST" action="{{ route('user_addentry') }}" enctype="multipart/form-data" id="entryForm">
        @csrf

        <div class="mail-box">
            <input type="text" name="title" id="title" class="mail-subject"
                   placeholder="Title" value="{{ old('title') }}" required>

            <div class="editor-toolbar">
                <select id="styleSelect" title="Paragraph style">
                    @foreach (\App\Models\Entry::STYLES as $key => $label)
                        <option value="{{ $key }}" {{ $key === 'body' ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>

                <label for="image" class="btn btn-secondary attach-btn">&#128206; Attach an image</label>
                <input type="file" name="image" id="image" accept="image/*" hidden>
            </div>

            <div class="attachment" id="attachment" hidden>
                <img id="imagePreview" alt="">
                <button type="button" id="removeImage" class="btn-danger" title="Remove the image">&times;</button>
            </div>

            <div id="editor" class="editor-area" contenteditable="true" spellcheck="true"></div>

            <div id="blocksFields"></div>
        </div>

        <p><button type="submit">Save</button></p>
    </form>

    <p class="back-link">
        Go back to <a href="{{ route('view_account') }}">Home</a>
    </p>

    <script>
        var TAG_BY_STYLE = { titre1: 'h1', titre2: 'h2', titre3: 'h3', citation: 'blockquote', body: 'p' };
        var STYLE_BY_TAG = { H1: 'titre1', H2: 'titre2', H3: 'titre3', BLOCKQUOTE: 'citation' };

        var editor = document.getElementById('editor');
        var select = document.getElementById('styleSelect');
        var savedRange = null;

        /* ---------- Contenu initial (ou ancien contenu après une erreur) ---------- */
        var initial = @json(old('blocks', [['style' => 'body', 'text' => now()->format('d/m/Y H:i')]]));

        for (var k in initial) {
            var el = document.createElement(TAG_BY_STYLE[initial[k].style] || 'p');
            el.textContent = initial[k].text || '';
            if (!el.textContent) { el.innerHTML = '<br>'; }
            editor.appendChild(el);
        }
        if (!editor.firstChild) { editor.innerHTML = '<p><br></p>'; }
        document.execCommand('defaultParagraphSeparator', false, 'p');

        /* ---------- Sélection : mémoriser la position et refléter le style courant ---------- */
        function currentBlock() {
            var sel = window.getSelection();
            if (!sel.rangeCount) return null;
            var node = sel.anchorNode;
            while (node && node.parentNode !== editor) {
                if (node === editor) return null;
                node = node.parentNode;
            }
            return node;
        }

        document.addEventListener('selectionchange', function () {
            var sel = window.getSelection();
            if (!sel.rangeCount || !editor.contains(sel.anchorNode)) return;
            savedRange = sel.getRangeAt(0).cloneRange();

            var block = currentBlock();
            select.value = (block && STYLE_BY_TAG[block.nodeName]) || 'body';
        });

        /* ---------- Appliquer un style au paragraphe courant ---------- */
        select.onchange = function () {
            editor.focus();
            if (savedRange) {
                var sel = window.getSelection();
                sel.removeAllRanges();
                sel.addRange(savedRange);
            }
            document.execCommand('formatBlock', false, TAG_BY_STYLE[select.value]);
        };

        /* ---------- Coller en texte brut (évite le HTML parasite) ---------- */
        editor.addEventListener('paste', function (e) {
            e.preventDefault();
            var text = (e.clipboardData || window.clipboardData).getData('text/plain');
            document.execCommand('insertText', false, text);
        });

        /* ---------- Image jointe ---------- */
        var fileInput = document.getElementById('image');
        var attachment = document.getElementById('attachment');
        var preview = document.getElementById('imagePreview');

        fileInput.onchange = function () {
            if (fileInput.files && fileInput.files[0]) {
                preview.src = URL.createObjectURL(fileInput.files[0]);
                attachment.hidden = false;
            } else {
                attachment.hidden = true;
            }
        };
        document.getElementById('removeImage').onclick = function () {
            fileInput.value = '';
            attachment.hidden = true;
        };

        /* ---------- À l'envoi : convertir l'éditeur en blocs ---------- */
        document.getElementById('entryForm').onsubmit = function (e) {
            var fields = document.getElementById('blocksFields');
            fields.innerHTML = '';
            var n = 0;

            for (var i = 0; i < editor.childNodes.length; i++) {
                var node = editor.childNodes[i];
                var text, style;

                if (node.nodeType === 3) {                 // texte tapé hors paragraphe
                    text = node.textContent; style = 'body';
                } else if (node.nodeType === 1) {
                    text = node.innerText; style = STYLE_BY_TAG[node.nodeName] || 'body';
                } else { continue; }

                text = (text || '').trim();
                if (text === '') continue;

                var s = document.createElement('input');
                s.type = 'hidden'; s.name = 'blocks[' + n + '][style]'; s.value = style;
                var t = document.createElement('input');
                t.type = 'hidden'; t.name = 'blocks[' + n + '][text]'; t.value = text;
                fields.appendChild(s); fields.appendChild(t);
                n++;
            }

            if (n === 0) {
                e.preventDefault();
                document.getElementById('editorError').hidden = false;
            }
        };
    </script>
@endsection