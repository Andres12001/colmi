@extends('layouts.ia')
@section('title', 'ColmiAI - Chat Inteligente')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.9.0/build/styles/github-dark.min.css">
<style>
    /* Message content markdown styles */
    .msg-body p { margin-bottom: 0.6rem; }
    .msg-body p:last-child { margin-bottom: 0; }
    .msg-body ul, .msg-body ol { margin: 0.5rem 0 0.6rem 1.4rem; }
    .msg-body li { margin-bottom: 0.25rem; }
    .msg-body h1 { font-size: 1.3em; font-weight: 700; margin: 0.8rem 0 0.4rem; }
    .msg-body h2 { font-size: 1.15em; font-weight: 700; margin: 0.8rem 0 0.4rem; }
    .msg-body h3 { font-size: 1.05em; font-weight: 600; margin: 0.6rem 0 0.3rem; }
    .msg-body strong { font-weight: 600; }
    .msg-body em { font-style: italic; }
    .msg-body code:not(pre code) {
        background: #f1f5f9;
        color: #dc2626;
        padding: 0.1rem 0.35rem;
        border-radius: 4px;
        font-size: 0.85em;
        font-family: 'Fira Code', 'Cascadia Code', monospace;
    }
    .msg-body pre {
        margin: 0.75rem 0;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #e2e8f0;
    }
    .msg-body pre code { font-size: 0.82em; }
    .msg-body blockquote {
        border-left: 3px solid #cbd5e1;
        padding-left: 1rem;
        color: #64748b;
        margin: 0.6rem 0;
        font-style: italic;
    }
    .msg-body table { border-collapse: collapse; width: 100%; margin: 0.75rem 0; font-size: 0.9em; }
    .msg-body th, .msg-body td { border: 1px solid #e2e8f0; padding: 0.45rem 0.75rem; }
    .msg-body th { background: #f8fafc; font-weight: 600; }
    .msg-body a { color: #2563eb; text-decoration: underline; }
    /* code block header */
    .code-header {
        display: flex; align-items: center; justify-content: space-between;
        background: #1e293b; color: #94a3b8;
        padding: 0.4rem 0.85rem; font-size: 0.75rem; font-family: monospace;
    }
    .code-header button { cursor: pointer; background: none; border: none; color: inherit; }
    .code-header button:hover { color: #f1f5f9; }
    /* Typing animation */
    .dot { width: 7px; height: 7px; border-radius: 50%; background: #94a3b8; animation: bounce 1.3s infinite ease-in-out; }
    .dot:nth-child(2) { animation-delay: .18s; }
    .dot:nth-child(3) { animation-delay: .36s; }
    @keyframes bounce { 0%,100%{transform:translateY(0);opacity:.5} 50%{transform:translateY(-6px);opacity:1} }
    /* Message entrance */
    .msg-in { animation: msgIn .25s ease-out; }
    @keyframes msgIn { from{opacity:0;transform:translateY(6px)} to{opacity:1;transform:translateY(0)} }
    /* Scrollbar */
    .chat-scroll::-webkit-scrollbar { width: 5px; }
    .chat-scroll::-webkit-scrollbar-track { background: transparent; }
    .chat-scroll::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
</style>
@endpush

@section('content')
<div x-data="iaChat()" x-cloak class="flex h-screen overflow-hidden bg-gray-50">

    {{-- ── Mobile overlay ── --}}
    <div x-show="sidebarOpen" @click="sidebarOpen=false"
         class="fixed inset-0 bg-black/40 z-20 lg:hidden"
         x-transition:enter="transition duration-200" x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100" x-transition:leave="transition duration-200"
         x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"></div>

    {{-- ── Sidebar ── --}}
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed lg:relative z-30 flex flex-col w-72 h-full bg-white border-r border-gray-200 transition-transform duration-300 ease-in-out">

        {{-- Header --}}
        <div class="p-4 border-b border-gray-100 flex-shrink-0">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-600 to-violet-600 flex items-center justify-center shadow-sm">
                    <i class="fas fa-robot text-white"></i>
                </div>
                <div class="flex-1 min-w-0">
                    <h1 class="font-bold text-gray-900">ColmiAI</h1>
                    <p class="text-xs text-gray-400">Asistente Inteligente</p>
                </div>
                <button @click="sidebarOpen=false" class="lg:hidden text-gray-400 hover:text-gray-600 p-1">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <button @click="clearChat()"
                    class="w-full flex items-center gap-2 px-3 py-2.5 rounded-xl border border-dashed border-gray-300 text-sm text-gray-500 hover:border-blue-400 hover:text-blue-600 hover:bg-blue-50 transition-all duration-200">
                <i class="fas fa-plus text-xs"></i>
                Nueva conversación
            </button>
        </div>

        {{-- Modes --}}
        <nav class="flex-1 overflow-y-auto p-3 space-y-1 chat-scroll">
            <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider px-2 mb-2 mt-1">Modos</p>
            <template x-for="m in modes" :key="m.id">
                <button @click="changeMode(m.id)"
                        :class="mode===m.id
                            ? 'bg-blue-50 border border-blue-200 text-blue-700'
                            : 'border border-transparent text-gray-600 hover:bg-gray-50'"
                        class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-left transition-all duration-150">
                    <div :class="mode===m.id ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-500'"
                         class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0 transition-all duration-150">
                        <i :class="'fas '+m.icon+' text-sm'"></i>
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-medium leading-tight" x-text="m.name"></p>
                        <p class="text-xs text-gray-400 truncate" x-text="m.desc"></p>
                    </div>
                    <i x-show="mode===m.id" class="fas fa-check text-blue-500 text-xs flex-shrink-0"></i>
                </button>
            </template>
        </nav>

        {{-- User footer --}}
        <div class="p-4 border-t border-gray-100 flex-shrink-0">
            <div class="flex items-center gap-3">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-violet-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-medium text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>
    </aside>

    {{-- ── Main chat area ── --}}
    <div class="flex-1 flex flex-col min-w-0 h-full">

        {{-- Chat header --}}
        <header class="flex items-center gap-3 px-4 py-3 bg-white border-b border-gray-200 flex-shrink-0">
            <button @click="sidebarOpen=true"
                    class="lg:hidden w-8 h-8 flex items-center justify-center text-gray-500 hover:text-gray-700 rounded-lg hover:bg-gray-100 transition">
                <i class="fas fa-bars text-sm"></i>
            </button>

            <template x-for="m in modes" :key="'h'+m.id">
                <div x-show="mode===m.id" class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-blue-100 flex items-center justify-center">
                        <i :class="'fas '+m.icon+' text-blue-600 text-sm'"></i>
                    </div>
                    <div>
                        <h2 class="font-semibold text-gray-900 text-sm leading-tight" x-text="m.name"></h2>
                        <p class="text-xs text-gray-400 leading-tight" x-text="m.desc"></p>
                    </div>
                </div>
            </template>

            <div class="ml-auto flex items-center gap-3">
                <span x-show="messages.length>0"
                      class="text-xs text-gray-400 hidden sm:block"
                      x-text="messages.filter(m=>m.role==='user').length + ' ' + (messages.filter(m=>m.role==='user').length===1 ? 'mensaje' : 'mensajes')">
                </span>
                <button x-show="messages.length>0" @click="clearChat()"
                        class="flex items-center gap-1.5 text-xs text-gray-400 hover:text-red-500 transition-colors px-2 py-1 rounded-lg hover:bg-red-50">
                    <i class="fas fa-trash-alt"></i>
                    <span class="hidden sm:inline">Limpiar</span>
                </button>
            </div>
        </header>

        {{-- Messages --}}
        <div x-ref="chatArea" class="flex-1 overflow-y-auto chat-scroll p-4 sm:p-6 space-y-5">

            {{-- Welcome screen --}}
            <div x-show="messages.length===0"
                 class="flex flex-col items-center justify-center min-h-full text-center py-10 px-4">
                <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-blue-500 to-violet-600 flex items-center justify-center mb-5 shadow-lg shadow-blue-200">
                    <i class="fas fa-robot text-white text-2xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-900 mb-2">Hola, soy ColmiAI</h2>
                <p class="text-gray-500 max-w-sm mb-8 leading-relaxed" x-text="currentMode().welcome"></p>

                <div class="flex flex-wrap gap-2 justify-center max-w-lg">
                    <template x-for="s in currentMode().suggestions" :key="s">
                        <button @click="input=s; $nextTick(()=>sendMessage())"
                                class="px-4 py-2 rounded-full border border-gray-200 text-sm text-gray-600 hover:border-blue-300 hover:text-blue-700 hover:bg-blue-50 transition-all duration-150 text-left">
                            <span x-text="s"></span>
                        </button>
                    </template>
                </div>
            </div>

            {{-- Message list --}}
            <template x-for="(msg, idx) in messages" :key="idx">
                <div class="msg-in">
                    {{-- User message --}}
                    <div x-show="msg.role==='user'" class="flex justify-end gap-3 items-end">
                        <div class="max-w-[82%] lg:max-w-[65%]">
                            <div class="bg-blue-600 text-white rounded-2xl rounded-br-sm px-4 py-3 text-sm leading-relaxed whitespace-pre-wrap break-words shadow-sm" x-text="msg.content"></div>
                        </div>
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-violet-500 flex items-center justify-center text-white text-xs font-bold flex-shrink-0">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>

                    {{-- AI message --}}
                    <div x-show="msg.role==='assistant'" class="flex gap-3 items-end">
                        <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-600 to-violet-600 flex items-center justify-center flex-shrink-0 shadow-sm">
                            <i class="fas fa-robot text-white text-xs"></i>
                        </div>
                        <div class="max-w-[85%] lg:max-w-[72%]">
                            <div :class="msg.error ? 'bg-red-50 border-red-200 text-red-800' : 'bg-white border-gray-200 text-gray-800'"
                                 class="rounded-2xl rounded-bl-sm px-4 py-3 text-sm leading-relaxed border shadow-sm">
                                <div class="msg-body" x-html="renderMd(msg.content)"></div>
                            </div>
                            <div class="flex items-center gap-3 mt-1.5 px-1">
                                <button @click="copyMsg(idx, msg.content)"
                                        class="text-xs text-gray-400 hover:text-gray-600 flex items-center gap-1 transition-colors">
                                    <i :class="copiedIdx===idx ? 'fas fa-check text-green-500' : 'fas fa-copy'"></i>
                                    <span :class="copiedIdx===idx ? 'text-green-500' : ''"
                                          x-text="copiedIdx===idx ? '¡Copiado!' : 'Copiar'"></span>
                                </button>
                                <button x-show="mode==='code' && hasHtmlBlock(msg.content)"
                                        @click="openPreview(msg.content)"
                                        class="text-xs text-violet-500 hover:text-violet-700 flex items-center gap-1 transition-colors">
                                    <i class="fas fa-eye text-xs"></i>
                                    <span>Vista previa</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </template>

            {{-- Typing indicator --}}
            <div x-show="loading" class="flex gap-3 items-end msg-in">
                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-600 to-violet-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-robot text-white text-xs"></i>
                </div>
                <div class="bg-white border border-gray-200 rounded-2xl rounded-bl-sm px-4 py-3.5 shadow-sm">
                    <div class="flex items-center gap-1.5">
                        <div class="dot"></div><div class="dot"></div><div class="dot"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Input area --}}
        <div class="bg-white border-t border-gray-200 px-4 py-4 flex-shrink-0">
            <div class="max-w-3xl mx-auto">
                <div class="flex items-end gap-3 bg-gray-50 border border-gray-200 rounded-2xl px-4 py-3
                            focus-within:border-blue-400 focus-within:bg-white focus-within:ring-4 focus-within:ring-blue-50
                            transition-all duration-200">
                    <textarea x-ref="input" x-model="input"
                              @keydown="handleKey($event)"
                              @input="autoResize($event)"
                              :placeholder="currentMode().placeholder"
                              :disabled="loading"
                              rows="1"
                              class="flex-1 bg-transparent resize-none outline-none text-sm text-gray-800 placeholder-gray-400 max-h-36 leading-relaxed disabled:opacity-50"></textarea>
                    <button @click="sendMessage()"
                            :disabled="loading || !input.trim()"
                            :class="input.trim() && !loading
                                ? 'bg-blue-600 hover:bg-blue-700 shadow-md shadow-blue-200/60'
                                : 'bg-gray-200 cursor-not-allowed'"
                            class="w-9 h-9 rounded-xl flex items-center justify-center text-white transition-all duration-200 flex-shrink-0">
                        <i x-show="!loading" class="fas fa-paper-plane text-sm"></i>
                        <i x-show="loading" class="fas fa-spinner fa-spin text-sm"></i>
                    </button>
                </div>
                <p class="text-xs text-gray-400 text-center mt-2">
                    <span class="hidden sm:inline">Enter para enviar &middot; Shift+Enter para nueva línea &middot; </span>
                    Modo: <span class="font-medium text-gray-500" x-text="currentMode().name"></span>
                </p>
            </div>
        </div>
    </div>

    {{-- ── HTML Preview Modal ── --}}
    <div x-show="showPreview" x-cloak
         class="fixed inset-0 z-50 flex flex-col bg-gray-950"
         x-transition:enter="transition duration-200 ease-out"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition duration-150 ease-in"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95">

        {{-- Preview topbar --}}
        <div class="flex items-center gap-3 px-4 py-2.5 bg-gray-900 border-b border-gray-700 flex-shrink-0">
            <div class="flex items-center gap-2 text-gray-300 flex-1 min-w-0">
                <div class="w-6 h-6 rounded bg-violet-600 flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-eye text-white text-xs"></i>
                </div>
                <span class="text-sm font-medium truncate">Vista previa — HTML / CSS / JS</span>
            </div>
            <div class="flex items-center gap-2">
                <button @click="refreshPreview()"
                        class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs text-gray-400 hover:text-white hover:bg-gray-700 transition-all">
                    <i class="fas fa-rotate-right text-xs"></i>
                    Recargar
                </button>
                <button @click="showPreview=false"
                        class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs text-gray-400 hover:text-white hover:bg-gray-700 transition-all">
                    <i class="fas fa-times text-xs"></i>
                    Cerrar
                </button>
            </div>
        </div>

        {{-- iframe --}}
        <iframe x-ref="previewFrame"
                sandbox="allow-scripts allow-modals allow-forms"
                class="flex-1 w-full border-0 bg-white"></iframe>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
<script src="https://cdn.jsdelivr.net/gh/highlightjs/cdn-release@11.9.0/build/highlight.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/dompurify@3.1.5/dist/purify.min.js"></script>
<script>
// Configure marked with highlight.js and code-copy buttons
marked.use({
    breaks: true,
    gfm: true,
    renderer: {
        code({ text, lang }) {
            const validLang = lang && hljs.getLanguage(lang) ? lang : null;
            const highlighted = validLang
                ? hljs.highlight(text, { language: validLang }).value
                : hljs.highlightAuto(text).value;
            const label = lang || 'code';
            return `<div class="relative group">
                <div class="code-header">
                    <span>${label}</span>
                    <button onclick="copyCodeEl(this)" title="Copiar código">
                        <i class="fas fa-copy mr-1"></i><span>Copiar</span>
                    </button>
                </div>
                <pre class="!rounded-t-none !mt-0 !border-t-0"><code class="hljs ${validLang ? 'language-'+validLang : ''}">${highlighted}</code></pre>
            </div>`;
        }
    }
});

function copyCodeEl(btn) {
    const code = btn.closest('.relative').querySelector('code');
    navigator.clipboard.writeText(code.innerText).then(() => {
        const span = btn.querySelector('span');
        span.textContent = '¡Copiado!';
        btn.querySelector('i').className = 'fas fa-check mr-1';
        setTimeout(() => {
            span.textContent = 'Copiar';
            btn.querySelector('i').className = 'fas fa-copy mr-1';
        }, 2000);
    });
}

function iaChat() {
    return {
        mode: 'general',
        messages: [],
        input: '',
        loading: false,
        sidebarOpen: false,
        copiedIdx: null,
        copiedTimer: null,
        showPreview: false,
        previewHtml: '',

        modes: [
            {
                id: 'general',
                name: 'Chat Libre',
                icon: 'fa-comments',
                desc: 'Pregunta lo que quieras',
                placeholder: 'Escribe cualquier pregunta...',
                welcome: 'Soy tu asistente IA sin restricciones. Puedo ayudarte con preguntas, análisis, ideas, consejos y mucho más.',
                suggestions: [
                    '¿Qué es la inteligencia artificial?',
                    'Explícame cómo funciona blockchain',
                    'Dame 5 ideas de negocio innovadoras',
                    'Ayúdame a planificar mi semana productiva'
                ]
            },
            {
                id: 'analyst',
                name: 'Analista',
                icon: 'fa-chart-bar',
                desc: 'Datos, finanzas y negocios',
                placeholder: 'Ej: Analiza este mercado o explícame...',
                welcome: 'Soy tu analista IA. Puedo ayudarte con análisis de datos, finanzas, estrategia de negocios, métricas y toma de decisiones.',
                suggestions: [
                    'Explica cómo calcular el ROI de una inversión',
                    'Qué indicadores clave debo medir en mi negocio',
                    'Cómo hacer un análisis FODA de mi empresa',
                    'Explícame la diferencia entre ingresos y ganancias'
                ]
            },
            {
                id: 'writer',
                name: 'Redactor',
                icon: 'fa-pen',
                desc: 'Textos profesionales',
                placeholder: 'Ej: Redacta un email de presentación para...',
                welcome: 'Soy tu redactor profesional. Puedo escribir emails, cartas, artículos, posts y cualquier tipo de texto.',
                suggestions: [
                    'Redacta un email formal solicitando una reunión',
                    'Crea una carta de presentación para un cargo de...',
                    'Escribe un post para LinkedIn sobre liderazgo',
                    'Redacta un resumen ejecutivo para mi proyecto'
                ]
            },
            {
                id: 'code',
                name: 'Programación',
                icon: 'fa-code',
                desc: 'Código y tecnología',
                placeholder: 'Ej: Crea una función en Python que...',
                welcome: 'Soy tu asistente de programación. Puedo escribir código, explicar conceptos, debuggear errores y más.',
                suggestions: [
                    'Crea una función en Python para ordenar una lista',
                    'Explica qué es y cómo usar una API REST',
                    'Escribe una consulta SQL para obtener los 10 más recientes',
                    'Cómo crear un componente en React con hooks'
                ]
            },
            {
                id: 'translator',
                name: 'Traductor',
                icon: 'fa-language',
                desc: 'Traduce cualquier texto',
                placeholder: 'Escribe el texto que quieres traducir...',
                welcome: 'Soy tu traductor profesional. Puedo traducir entre múltiples idiomas manteniendo el tono y estilo original.',
                suggestions: [
                    'Traduce al inglés: "Estimado señor, me dirijo a usted..."',
                    'Translate to Spanish: "Dear sir, I am writing to..."',
                    'Traduce este texto al portugués: [tu texto]',
                    '¿Cómo se dice "muchas gracias" en japonés?'
                ]
            },
            {
                id: 'summarizer',
                name: 'Resumidor',
                icon: 'fa-align-left',
                desc: 'Resume textos largos',
                placeholder: 'Pega aquí el texto que quieres resumir...',
                welcome: 'Soy tu experto en síntesis. Pega cualquier texto largo y extraeré los puntos más importantes.',
                suggestions: [
                    'Resume este artículo: [pega tu texto aquí]',
                    'Dame los puntos clave de este documento',
                    'Crea un resumen ejecutivo de 5 puntos',
                    'Extrae las ideas principales y conclusiones'
                ]
            }
        ],

        currentMode() {
            return this.modes.find(m => m.id === this.mode) || this.modes[0];
        },

        async sendMessage() {
            const msg = this.input.trim();
            if (!msg || this.loading) return;

            this.input = '';
            this.$nextTick(() => {
                if (this.$refs.input) {
                    this.$refs.input.style.height = 'auto';
                    this.$refs.input.focus();
                }
            });

            this.messages.push({ role: 'user', content: msg });
            this.loading = true;
            await this.$nextTick();
            this.scrollDown();

            try {
                const history = this.messages.slice(0, -1).slice(-20).map(m => ({
                    role: m.role,
                    content: m.content
                }));

                const res = await axios.post('/ia/send', {
                    message: msg,
                    mode: this.mode,
                    history: history
                });

                this.messages.push({ role: 'assistant', content: res.data.reply, error: false });
            } catch (err) {
                const text = err.response?.data?.error
                    || 'Ocurrió un error al procesar tu mensaje. Por favor intenta de nuevo.';
                this.messages.push({ role: 'assistant', content: text, error: true });
            } finally {
                this.loading = false;
                await this.$nextTick();
                this.scrollDown();
            }
        },

        changeMode(newMode) {
            this.mode = newMode;
            this.messages = [];
            this.sidebarOpen = false;
            this.$nextTick(() => this.$refs.input?.focus());
        },

        clearChat() {
            this.messages = [];
            this.$nextTick(() => this.$refs.input?.focus());
        },

        scrollDown() {
            const el = this.$refs.chatArea;
            if (el) el.scrollTo({ top: el.scrollHeight, behavior: 'smooth' });
        },

        renderMd(text) {
            try {
                const html = marked.parse(text || '');
                return DOMPurify.sanitize(html, { ADD_ATTR: ['class', 'onclick', 'title'] });
            } catch (e) {
                return text;
            }
        },

        async copyMsg(idx, content) {
            try {
                await navigator.clipboard.writeText(content);
                this.copiedIdx = idx;
                clearTimeout(this.copiedTimer);
                this.copiedTimer = setTimeout(() => { this.copiedIdx = null; }, 2000);
            } catch (e) {}
        },

        handleKey(e) {
            if (e.key === 'Enter' && !e.shiftKey) {
                e.preventDefault();
                this.sendMessage();
            }
        },

        autoResize(e) {
            const el = e.target;
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 144) + 'px';
        },

        hasHtmlBlock(content) {
            return /```html[\s\S]*?```/i.test(content);
        },

        extractHtmlBlock(content) {
            const match = content.match(/```html\s*([\s\S]*?)```/i);
            return match ? match[1].trim() : null;
        },

        openPreview(content) {
            const html = this.extractHtmlBlock(content);
            if (!html) return;
            this.previewHtml = html;
            this.showPreview = true;
            this.$nextTick(() => {
                if (this.$refs.previewFrame) {
                    this.$refs.previewFrame.srcdoc = html;
                }
            });
        },

        refreshPreview() {
            if (this.$refs.previewFrame && this.previewHtml) {
                this.$refs.previewFrame.srcdoc = '';
                this.$nextTick(() => {
                    this.$refs.previewFrame.srcdoc = this.previewHtml;
                });
            }
        }
    };
}
</script>
@endpush
