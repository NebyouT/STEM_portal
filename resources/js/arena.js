/*
 * Code Arena — browser side of the C++ learning games.
 * Alpine components: arenaLevel (every game mode) and arenaPlayground.
 * Everything is graded on the server (answers never reach the browser).
 */
import Alpine from 'alpinejs';
import Sortable from 'sortablejs';
import { EditorView, basicSetup } from 'codemirror';
import { keymap } from '@codemirror/view';
import { indentWithTab } from '@codemirror/commands';
import { cpp } from '@codemirror/lang-cpp';
import { oneDark } from '@codemirror/theme-one-dark';
import { setDiagnostics } from '@codemirror/lint';

const csrf = () => document.querySelector('meta[name="csrf-token"]')?.content;

async function api(url, data = {}) {
    let res;
    try {
        res = await fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': csrf() },
            body: JSON.stringify(data),
            credentials: 'same-origin',
        });
    } catch (e) {
        return { pass: false, ok: false, error_key: 'system', message: '📡 No connection to the Arena server. Check the internet and try again.' };
    }
    if (res.status === 401) {
        window.location.href = '/arena/login';
        return {};
    }
    if (res.status === 419) {
        return { pass: false, ok: false, error_key: 'system', message: 'The page is too old. Reload it (your code is saved).' };
    }
    try {
        return await res.json();
    } catch (e) {
        return { pass: false, ok: false, error_key: 'system', message: 'The server had a problem (' + res.status + '). Please tell your teacher.' };
    }
}

function escapeHtml(s) {
    return String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
}

/* ------------------------------------------------------------------ */
/*  Code editor                                                        */
/* ------------------------------------------------------------------ */

function makeEditor(parent, doc, { onChange, onRun, onCheck, readOnly = false } = {}) {
    const extensions = [
        basicSetup,
        cpp(),
        oneDark,
        keymap.of([
            indentWithTab,
            { key: 'Ctrl-Enter', run: () => { onRun && onRun(); return true; } },
            { key: 'Mod-s', run: () => { onCheck && onCheck(); return true; } },
        ]),
        EditorView.theme({
            '&': { fontSize: '14px', height: '100%' },
            '.cm-scroller': { fontFamily: '"JetBrains Mono", ui-monospace, Consolas, monospace' },
        }),
    ];
    if (readOnly) extensions.push(EditorView.editable.of(false));
    if (onChange) extensions.push(EditorView.updateListener.of((u) => u.docChanged && onChange(u.state.doc.toString())));
    return new EditorView({ doc, parent, extensions });
}

function showDiagnostics(view, diagnostics) {
    if (!view) return;
    const doc = view.state.doc;
    const list = (diagnostics || [])
        .filter((d) => d.line > 0 && d.line <= doc.lines)
        .map((d) => {
            const line = doc.line(d.line);
            const from = Math.min(line.from + Math.max(0, d.col - 1), line.to);
            return {
                from,
                to: Math.max(from, line.to),
                severity: d.type === 'warning' ? 'warning' : 'error',
                message: d.help ? `${d.message}\n💡 ${d.help}` : d.message,
            };
        });
    view.dispatch(setDiagnostics(view.state, list));
}

/* ------------------------------------------------------------------ */
/*  Level component                                                    */
/* ------------------------------------------------------------------ */

Alpine.data('arenaLevel', (payload) => ({
    level: payload.level,
    progress: payload.progress,
    urls: payload.urls,
    manual: payload.manual || {},
    hints: payload.hints || [],
    explain: payload.explain,
    busy: false,
    result: null,
    showWin: false,
    maxStars: null,

    // telemetry
    startedAt: Date.now(),
    firstEditAt: null,
    moves: 0,
    runs: 0,
    edits: 0,

    // modes
    answers: [],
    slots: [],
    answer: '',
    option: null,
    order: [],
    editor: null,
    code: '',
    stdin: '',
    term: [],
    cmd: '',
    dirty: false,
    tab: 'output',

    init() {
        const L = this.level;
        if (L.mode === 'quiz') this.answers = L.questions.map(() => null);
        if (L.mode === 'fill') this.slots = L.slots.map(() => '');
        if (L.mode === 'blocks') this.$nextTick(() => this.initBlocks());
        if (L.mode === 'code' || L.mode === 'debug') {
            const saved = localStorage.getItem(this.storageKey());
            this.code = this.progress.lastCode || saved || L.starter;
            this.stdin = L.sampleInput || '';
            this.$nextTick(() => {
                this.editor = makeEditor(this.$refs.editor, this.code, {
                    onChange: (c) => { this.code = c; this.touched(); this.dirty = true; localStorage.setItem(this.storageKey(), c); },
                    onRun: () => this.run(),
                    onCheck: () => this.check(),
                });
            });
            this.termPrint('sys', `CODE ARENA TERMINAL — level ${L.id}: ${L.title}`);
            this.termPrint('sys', 'Type  help  for commands. Ctrl+Enter = run, Ctrl+S = submit.');
            if (L.mode === 'debug') this.termPrint('warn', '⚠ This file is corrupted. Press Run to see what the compiler says.');
            setInterval(() => this.autosave(), 15000);
        }
        if (this.progress.done && this.explain) {
            this.result = { pass: true, message: 'You already cleared this level. Play again to practise!' };
        }
    },

    storageKey() { return 'arena-code-' + this.level.id; },

    touched() {
        this.edits++;
        if (!this.firstEditAt) this.firstEditAt = Date.now();
    },

    meta() {
        return {
            elapsed_ms: Date.now() - this.startedAt,
            first_edit_ms: this.firstEditAt ? this.firstEditAt - this.startedAt : null,
            moves: this.moves,
            runs: this.runs,
            edits: this.edits,
        };
    },

    /* ---------------- blocks ---------------- */

    initBlocks() {
        const pool = this.$refs.pool;
        const prog = this.$refs.program;
        const render = (el, b) => {
            const div = document.createElement('div');
            div.className = 'arena-block';
            div.dataset.id = b.id;
            div.innerHTML = `<span class="grip">⋮⋮</span><code>${escapeHtml(b.text)}</code>`;
            div.addEventListener('click', () => {
                // Tap to move (works on phones without dragging)
                (div.parentElement === pool ? prog : pool).appendChild(div);
                this.blocksChanged();
            });
            el.appendChild(div);
        };
        this.level.blocks.forEach((b) => render(pool, b));
        const opts = {
            group: 'arena-blocks',
            animation: 150,
            ghostClass: 'arena-ghost',
            onEnd: () => this.blocksChanged(),
        };
        Sortable.create(pool, opts);
        Sortable.create(prog, opts);
        this.blocksChanged(false);
    },

    blocksChanged(count = true) {
        if (count) { this.moves++; this.touched(); }
        const items = [...this.$refs.program.querySelectorAll('.arena-block')];
        this.order = items.map((el) => el.dataset.id);
        // auto-indent C++ blocks by brace depth
        let depth = 0;
        const isCpp = this.level.lang === 'cpp';
        items.forEach((el, i) => {
            el.classList.remove('wrong');
            const text = el.textContent.replace('⋮⋮', '').trim();
            if (isCpp && /^}/.test(text)) depth = Math.max(0, depth - 1);
            el.style.marginLeft = (isCpp ? depth * 22 : 0) + 'px';
            el.querySelector('.grip').textContent = String(i + 1).padStart(2, ' ');
            if (isCpp && /{\s*$/.test(text)) depth++;
        });
        this.$refs.pool.querySelectorAll('.arena-block').forEach((el) => {
            el.style.marginLeft = '0px';
            el.querySelector('.grip').textContent = '⋮⋮';
        });
        this.result = null;
    },

    resetBlocks() {
        [...this.$refs.program.querySelectorAll('.arena-block')].forEach((el) => this.$refs.pool.appendChild(el));
        this.blocksChanged();
    },

    /* ---------------- checking ---------------- */

    async check() {
        if (this.busy) return;
        const L = this.level;
        let data = {};
        if (L.mode === 'blocks') data = { order: this.order };
        if (L.mode === 'quiz') {
            if (this.answers.some((a) => a === null)) { this.result = { pass: false, message: 'Answer every question first.' }; return; }
            data = { answers: this.answers };
        }
        if (L.mode === 'fill') data = { slots: this.slots };
        if (L.mode === 'predict') {
            if (L.options && this.option === null) { this.result = { pass: false, message: 'Choose an option first.' }; return; }
            data = { answer: L.options ? this.option : this.answer };
        }
        if (L.mode === 'code' || L.mode === 'debug') {
            data = { code: this.code };
            this.termPrint('cmd', '$ g++ main.cpp -o main && ./judge  (' + (L.tests.length + L.hiddenTests) + ' tests)');
            this.tab = 'tests';
        }

        this.busy = true;
        const r = await api(this.urls.check, { ...data, meta: this.meta() });
        this.busy = false;
        this.result = r;
        this.runs++;

        if (L.mode === 'code' || L.mode === 'debug') this.reportToTerminal(r);
        if (L.mode === 'blocks' && r.first_wrong !== undefined && r.first_wrong !== null && !r.pass) {
            const el = this.$refs.program.querySelectorAll('.arena-block')[r.first_wrong];
            if (el && this.hints.length >= 2) el.classList.add('wrong');
        }
        if (r.pass) {
            this.progress.done = true;
            if (r.reward) this.progress.stars = Math.max(this.progress.stars, r.reward.stars);
            this.explain = r.explain;
            this.showWin = true;
            this.$dispatch('arena-xp', r.reward);
            this.$nextTick(() => this.playVisual());
            localStorage.removeItem(this.storageKey());
        }
    },

    async run() {
        if (this.busy) return;
        this.busy = true;
        this.tab = 'output';
        this.termPrint('cmd', '$ g++ main.cpp -o main && ./main' + (this.stdin.trim() ? ' < input' : ''));
        const r = await api(this.urls.run, { code: this.code, stdin: this.stdin, meta: this.meta() });
        this.busy = false;
        this.runs++;
        (r.notes || []).forEach((n) => this.termPrint('note', 'ℹ ' + n));
        if (r.compile && !r.compile.ok) {
            this.printCompile(r.compile);
            return;
        }
        if (r.compile) showDiagnostics(this.editor, r.compile.diagnostics);
        if (r.compile && r.compile.diagnostics?.length) this.printCompile(r.compile, true);
        if (r.stdout !== undefined) {
            this.termPrint('out', r.stdout === '' ? '(no output)' : r.stdout);
            if (r.stderr) this.termPrint('err', r.stderr);
        }
        this.termPrint(r.ok ? 'ok' : 'err', (r.ok ? '✔ ' : '') + (r.message || '') + (r.ms !== undefined ? `  [${r.ms} ms]` : ''));
        this.lastStdout = r.stdout;
        this.drawGrid(r.stdout);
    },

    printCompile(compile, warningsOnly = false) {
        showDiagnostics(this.editor, compile.diagnostics);
        const diags = compile.diagnostics || [];
        if (!warningsOnly) this.termPrint('err', '✖ Compilation failed');
        diags.slice(0, 6).forEach((d) => {
            if (warningsOnly && d.type !== 'warning') return;
            this.termPrint(d.type === 'warning' ? 'warn' : 'err', `line ${d.line}: ${d.type}: ${d.message}`);
            if (d.help) this.termPrint('help', '   💡 ' + d.help);
        });
        if (!diags.length && compile.log) this.termPrint('err', compile.log);
    },

    reportToTerminal(r) {
        (r.notes || []).forEach((n) => this.termPrint('note', 'ℹ ' + n));
        if (r.compile && !r.compile.ok) {
            this.printCompile(r.compile);
            this.tab = 'output';
        } else if (r.compile) {
            showDiagnostics(this.editor, r.compile.diagnostics);
            (r.tests || []).forEach((t) => this.termPrint(t.pass ? 'ok' : 'err', `${t.pass ? '✔' : '✖'} ${t.name}${t.message ? ' — ' + t.message : ''}`));
        }
        this.termPrint(r.pass ? 'ok' : 'warn', r.message || '');
    },

    async hint() {
        if (this.busy) return;
        const r = await api(this.urls.hint, { meta: this.meta() });
        if (r.hints) this.hints = r.hints;
        if (r.maxStars) this.maxStars = r.maxStars;
        if (this.level.mode === 'code' || this.level.mode === 'debug') {
            this.termPrint('help', `hint --level ${this.hints.length}: ${this.hints[this.hints.length - 1]}`);
        }
    },

    async autosave() {
        if (!this.dirty) return;
        this.dirty = false;
        await api(this.urls.save, { code: this.code });
    },

    resetCode() {
        if (!confirm('Restore the starting code? Your changes will be lost.')) return;
        this.code = this.level.starter;
        this.editor.dispatch({ changes: { from: 0, to: this.editor.state.doc.length, insert: this.code } });
        showDiagnostics(this.editor, []);
    },

    /* ---------------- hacker terminal ---------------- */

    termPrint(kind, text) {
        this.term.push({ kind, text: String(text) });
        if (this.term.length > 300) this.term.splice(0, this.term.length - 300);
        this.$nextTick(() => { const el = this.$refs.term; if (el) el.scrollTop = el.scrollHeight; });
    },

    runCommand() {
        const raw = this.cmd.trim();
        this.cmd = '';
        if (!raw) return;
        this.termPrint('cmd', '$ ' + raw);
        const [name, ...rest] = raw.split(/\s+/);
        const arg = rest.join(' ');
        switch (name.toLowerCase()) {
            case 'help':
                this.termPrint('sys', 'run            compile and run with the input box');
                this.termPrint('sys', 'submit         check your program against all tests');
                this.termPrint('sys', 'hint           show the next hint (Nudge → Diagnostic → Scaffold)');
                this.termPrint('sys', 'man <topic>    C++ manual. Topics: ' + Object.keys(this.manual).join(', '));
                this.termPrint('sys', 'tests          show the example tests');
                this.termPrint('sys', 'reset          restore the starting code');
                this.termPrint('sys', 'clear          clear the screen');
                break;
            case 'run': this.run(); break;
            case 'submit': case 'check': this.check(); break;
            case 'hint': this.hint(); break;
            case 'clear': this.term = []; break;
            case 'reset': this.resetCode(); break;
            case 'tests':
                this.level.tests.forEach((t) => {
                    this.termPrint('sys', `${t.name}: input=${JSON.stringify(t.in || '')}  expected=${JSON.stringify(t.out)}`);
                });
                if (this.level.hiddenTests) this.termPrint('sys', `+ ${this.level.hiddenTests} hidden test(s)`);
                break;
            case 'man': {
                const key = Object.keys(this.manual).find((k) => k === arg.toLowerCase() || arg.toLowerCase().includes(k));
                if (key) this.termPrint('man', this.manual[key]);
                else this.termPrint('warn', 'No manual entry for "' + arg + '". Try: ' + Object.keys(this.manual).join(', '));
                break;
            }
            case 'whoami': this.termPrint('sys', document.body.dataset.player || 'coder'); break;
            case 'ls': this.termPrint('sys', 'main.cpp' + (this.level.tests[0]?.files ? '  ' + Object.keys(this.level.tests[0].files).join('  ') : '')); break;
            case 'sudo': this.termPrint('err', 'Nice try, hacker. 😎 Permission denied.'); break;
            default: this.termPrint('warn', `command not found: ${name}. Type help.`);
        }
    },

    useTestInput(t) {
        this.stdin = t.in || '';
        this.tab = 'output';
    },

    /* ---------------- fill ---------------- */

    fillParts() {
        const parts = [];
        const re = /\[\[(\d+)\]\]/g;
        let last = 0, m;
        const t = this.level.template;
        while ((m = re.exec(t))) {
            parts.push({ text: t.slice(last, m.index) });
            parts.push({ slot: Number(m[1]) });
            last = re.lastIndex;
        }
        parts.push({ text: t.slice(last) });
        return parts;
    },

    slotWrong(i) {
        return this.result && !this.result.pass && (this.result.wrong || []).includes(i);
    },

    /* ---------------- visuals ---------------- */

    stackShown: [],
    stackReturns: [],
    async playVisual() {
        const v = this.level.visual;
        if (!v || v.type !== 'stack') return;
        this.stackShown = [];
        this.stackReturns = [];
        for (const f of v.frames) { this.stackShown.push(f); await new Promise((r) => setTimeout(r, 450)); }
        for (const ret of v.returns) { this.stackReturns.push(ret); this.stackShown.pop(); await new Promise((r) => setTimeout(r, 450)); }
    },

    gridRows: [],
    drawGrid(out) {
        if (!this.level.visual || this.level.visual.type !== 'grid') return;
        this.gridRows = String(out || '').replace(/\r/g, '').split('\n').filter((l) => l.length).slice(0, 30).map((l) => [...l].slice(0, 40));
    },

    mazeRows(input) {
        const lines = String(input || '').trim().split('\n').slice(1);
        return lines.map((l) => [...l.trim()]);
    },

    cellClass(ch) {
        return { '#': 'wall', S: 'start', E: 'exit', '.': 'open', '*': 'path' }[ch] || 'open';
    },

    starsLine(n) {
        return '★★★'.slice(0, n) + '☆☆☆'.slice(0, 3 - n);
    },
}));

/* ------------------------------------------------------------------ */
/*  Playground                                                         */
/* ------------------------------------------------------------------ */

Alpine.data('arenaPlayground', (cfg) => ({
    examples: cfg.examples,
    manual: cfg.manual,
    url: cfg.url,
    editor: null,
    code: '',
    stdin: '',
    busy: false,
    term: [],
    selected: '',
    manTopic: '',

    init() {
        this.code = localStorage.getItem('arena-playground') || this.examples[0].code;
        this.stdin = localStorage.getItem('arena-playground-stdin') ?? this.examples[0].stdin ?? '';
        this.$nextTick(() => {
            this.editor = makeEditor(this.$refs.editor, this.code, {
                onChange: (c) => { this.code = c; localStorage.setItem('arena-playground', c); },
                onRun: () => this.run(),
                onCheck: () => this.run(),
            });
        });
        this.$watch('stdin', (v) => localStorage.setItem('arena-playground-stdin', v));
    },

    load() {
        const ex = this.examples[Number(this.selected)];
        if (!ex) return;
        this.code = ex.code;
        this.stdin = ex.stdin || '';
        this.editor.dispatch({ changes: { from: 0, to: this.editor.state.doc.length, insert: ex.code } });
        showDiagnostics(this.editor, []);
        this.term = [];
    },

    print(kind, text) {
        this.term.push({ kind, text: String(text) });
        this.$nextTick(() => { const el = this.$refs.term; if (el) el.scrollTop = el.scrollHeight; });
    },

    async run() {
        if (this.busy) return;
        this.busy = true;
        this.print('cmd', '$ g++ main.cpp -o main && ./main');
        const r = await api(this.url, { code: this.code, stdin: this.stdin });
        this.busy = false;
        (r.notes || []).forEach((n) => this.print('note', 'ℹ ' + n));
        if (r.compile) showDiagnostics(this.editor, r.compile.diagnostics);
        if (r.compile && !r.compile.ok) {
            this.print('err', '✖ Compilation failed');
            (r.compile.diagnostics || []).slice(0, 6).forEach((d) => {
                this.print(d.type === 'warning' ? 'warn' : 'err', `line ${d.line}: ${d.type}: ${d.message}`);
                if (d.help) this.print('help', '   💡 ' + d.help);
            });
            if (!(r.compile.diagnostics || []).length && r.compile.log) this.print('err', r.compile.log);
            return;
        }
        (r.compile?.diagnostics || []).filter((d) => d.type === 'warning').slice(0, 3).forEach((d) => {
            this.print('warn', `line ${d.line}: warning: ${d.message}`);
            if (d.help) this.print('help', '   💡 ' + d.help);
        });
        if (r.stdout !== undefined) this.print('out', r.stdout === '' ? '(no output)' : r.stdout);
        if (r.stderr) this.print('err', r.stderr);
        this.print(r.ok ? 'ok' : 'err', (r.ok ? '✔ ' : '') + (r.message || '') + (r.ms !== undefined ? `  [${r.ms} ms]` : ''));
    },
}));

window.Alpine = Alpine;
Alpine.start();
