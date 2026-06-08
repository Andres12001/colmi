<!-- Floating Chatbot Widget -->
<div x-data="chatbot()" x-cloak class="fixed bottom-6 right-6 z-50">

    <!-- Chat Window -->
    <div x-show="open"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-90 translate-y-4"
         x-transition:enter-end="opacity-100 scale-100 translate-y-0"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-90 translate-y-4"
         class="mb-4 w-[385px] max-w-[calc(100vw-3rem)] bg-gray-50 rounded-2xl shadow-2xl shadow-blue-900/15 border border-gray-200/60 overflow-hidden flex flex-col"
         style="height: 550px;">

        <!-- Header -->
        <div class="flex-shrink-0 bg-gradient-to-br from-blue-600 to-indigo-700 px-5 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-11 h-11 bg-white/20 rounded-2xl flex items-center justify-center ring-1 ring-white/30 backdrop-blur-sm">
                            <i class="fas fa-robot text-white text-lg"></i>
                        </div>
                        <span class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-400 rounded-full border-2 border-indigo-700 flex items-center justify-center">
                            <span class="w-1.5 h-1.5 bg-green-300 rounded-full animate-pulse"></span>
                        </span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-0.5">
                            <h3 class="font-bold text-white text-sm tracking-tight">ColmiBot</h3>
                            <span class="text-[10px] bg-white/20 text-white font-semibold px-2 py-0.5 rounded-full border border-white/20">IA</span>
                        </div>
                        <p class="text-blue-200 text-xs">Tu asistente de CVs · En línea</p>
                    </div>
                </div>
                <div class="flex items-center gap-1">
                    <button @click="clearChat()"
                            x-show="messages.length > 0"
                            title="Nueva conversación"
                            class="text-white/60 hover:text-white hover:bg-white/10 transition rounded-xl p-2">
                        <i class="fas fa-rotate-left text-xs"></i>
                    </button>
                    <button @click="open = false"
                            title="Minimizar"
                            class="text-white/60 hover:text-white hover:bg-white/10 transition rounded-xl p-2">
                        <i class="fas fa-chevron-down text-sm"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Messages Area -->
        <div class="flex-1 overflow-y-auto px-4 py-4 space-y-4" x-ref="chatMessages">

            <!-- Welcome Screen -->
            <template x-if="messages.length === 0">
                <div>
                    <!-- Intro card -->
                    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-4">
                        <div class="flex items-center gap-3 mb-3">
                            <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center shadow-md shadow-blue-200/50">
                                <i class="fas fa-robot text-white text-xl"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 text-sm">¡Hola! Soy ColmiBot 👋</h4>
                                <p class="text-xs text-gray-400 mt-0.5">Asistente virtual · Colmi CV</p>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 leading-relaxed">Estoy aquí para ayudarte a crear un <strong class="text-gray-800">CV increíble</strong> y conseguir el trabajo que buscas. ¿En qué te puedo ayudar? 🎯</p>
                    </div>

                    <!-- Quick actions -->
                    <p class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider mb-2.5 px-1">Preguntas frecuentes</p>
                    <div class="space-y-2">
                        <button @click="sendQuick('¿Cómo puedo mejorar mi CV?')"
                                class="flex items-center gap-3 w-full text-left bg-white border border-gray-200 hover:border-blue-300 hover:bg-blue-50/60 rounded-xl px-4 py-3 transition-all group shadow-sm">
                            <span class="text-lg leading-none">💡</span>
                            <span class="text-xs text-gray-700 group-hover:text-blue-700 font-medium flex-1">¿Cómo puedo mejorar mi CV?</span>
                            <i class="fas fa-chevron-right text-[10px] text-gray-300 group-hover:text-blue-400 transition-transform group-hover:translate-x-0.5"></i>
                        </button>
                        <button @click="sendQuick('¿Qué secciones debe tener un buen CV?')"
                                class="flex items-center gap-3 w-full text-left bg-white border border-gray-200 hover:border-blue-300 hover:bg-blue-50/60 rounded-xl px-4 py-3 transition-all group shadow-sm">
                            <span class="text-lg leading-none">📝</span>
                            <span class="text-xs text-gray-700 group-hover:text-blue-700 font-medium flex-1">¿Qué secciones debe tener un buen CV?</span>
                            <i class="fas fa-chevron-right text-[10px] text-gray-300 group-hover:text-blue-400 transition-transform group-hover:translate-x-0.5"></i>
                        </button>
                        <button @click="sendQuick('¿Cómo funciona el análisis de CV con IA?')"
                                class="flex items-center gap-3 w-full text-left bg-white border border-gray-200 hover:border-blue-300 hover:bg-blue-50/60 rounded-xl px-4 py-3 transition-all group shadow-sm">
                            <span class="text-lg leading-none">🔍</span>
                            <span class="text-xs text-gray-700 group-hover:text-blue-700 font-medium flex-1">¿Cómo funciona el análisis de CV con IA?</span>
                            <i class="fas fa-chevron-right text-[10px] text-gray-300 group-hover:text-blue-400 transition-transform group-hover:translate-x-0.5"></i>
                        </button>
                        <button @click="sendQuick('¿Cuáles son los planes disponibles?')"
                                class="flex items-center gap-3 w-full text-left bg-white border border-gray-200 hover:border-blue-300 hover:bg-blue-50/60 rounded-xl px-4 py-3 transition-all group shadow-sm">
                            <span class="text-lg leading-none">💰</span>
                            <span class="text-xs text-gray-700 group-hover:text-blue-700 font-medium flex-1">¿Cuáles son los planes disponibles?</span>
                            <i class="fas fa-chevron-right text-[10px] text-gray-300 group-hover:text-blue-400 transition-transform group-hover:translate-x-0.5"></i>
                        </button>
                    </div>
                </div>
            </template>

            <!-- Chat Messages -->
            <template x-for="(msg, i) in messages" :key="i">
                <div>
                    <!-- User message -->
                    <template x-if="msg.role === 'user'">
                        <div class="flex justify-end">
                            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-2xl rounded-br-sm max-w-[82%] px-4 py-3 shadow-sm shadow-blue-200/50">
                                <p class="text-sm leading-relaxed" x-html="formatMessage(msg.content)"></p>
                            </div>
                        </div>
                    </template>

                    <!-- Bot message -->
                    <template x-if="msg.role === 'assistant'">
                        <div class="flex justify-start gap-2.5">
                            <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center flex-shrink-0 mt-auto shadow-sm">
                                <i class="fas fa-robot text-white text-xs"></i>
                            </div>
                            <div class="bg-white border border-gray-200/80 rounded-2xl rounded-bl-sm max-w-[82%] px-4 py-3 shadow-sm">
                                <p class="text-sm leading-relaxed text-gray-800" x-html="formatMessage(msg.content)"></p>
                            </div>
                        </div>
                    </template>

                    <!-- Error message -->
                    <template x-if="msg.role === 'error'">
                        <div class="flex justify-start gap-2.5">
                            <div class="flex items-center gap-2 bg-red-50 border border-red-100 rounded-2xl px-4 py-3 max-w-[82%]">
                                <i class="fas fa-exclamation-circle text-red-400 text-xs flex-shrink-0"></i>
                                <p class="text-xs text-red-600" x-text="msg.content"></p>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            <!-- Typing Indicator -->
            <div x-show="loading" class="flex justify-start gap-2.5">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-sm">
                    <i class="fas fa-robot text-white text-xs"></i>
                </div>
                <div class="bg-white border border-gray-200/80 rounded-2xl rounded-bl-sm px-5 py-3.5 shadow-sm">
                    <div class="flex items-center gap-1.5">
                        <div class="w-2 h-2 bg-blue-400 rounded-full animate-bounce" style="animation-delay:0ms"></div>
                        <div class="w-2 h-2 bg-blue-500 rounded-full animate-bounce" style="animation-delay:150ms"></div>
                        <div class="w-2 h-2 bg-indigo-500 rounded-full animate-bounce" style="animation-delay:300ms"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Input Area -->
        <div class="flex-shrink-0 border-t border-gray-200 px-3 py-3 bg-white">
            <form @submit.prevent="send()" class="flex items-center gap-2">
                <div class="relative flex-1">
                    <input type="text" x-model="input" :disabled="loading"
                           placeholder="Escribe tu pregunta..."
                           class="w-full bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition disabled:opacity-50"
                           maxlength="500">
                    <span x-show="input.length > 400"
                          :class="input.length >= 490 ? 'text-red-400' : 'text-gray-400'"
                          class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-medium pointer-events-none"
                          x-text="500 - input.length"></span>
                </div>
                <button type="submit" :disabled="!input.trim() || loading"
                        class="w-10 h-10 bg-gradient-to-br from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white rounded-xl flex items-center justify-center transition-all disabled:opacity-40 disabled:cursor-not-allowed flex-shrink-0 shadow-sm">
                    <i class="fas fa-paper-plane text-sm"></i>
                </button>
            </form>
            <p class="text-[10px] text-gray-300 mt-2 text-center">ColmiBot · Potenciado por IA</p>
        </div>
    </div>

    <!-- Floating Button -->
    <button x-show="!open"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 scale-75"
            x-transition:enter-end="opacity-100 scale-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 scale-100"
            x-transition:leave-end="opacity-0 scale-75"
            @click="open = true"
            class="w-14 h-14 bg-gradient-to-br from-blue-600 to-indigo-600 text-white rounded-full shadow-lg shadow-blue-400/40 hover:shadow-xl hover:shadow-blue-400/50 flex items-center justify-center transition-all hover:scale-105 relative">
        <i class="fas fa-comment-dots text-xl"></i>
        <span x-show="!hasBeenOpened"
              class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full flex items-center justify-center">
            <span class="absolute w-full h-full bg-red-500 rounded-full animate-ping opacity-75"></span>
            <span class="text-[8px] font-bold relative">1</span>
        </span>
    </button>
</div>

<script>
function chatbot() {
    return {
        open: false,
        hasBeenOpened: false,
        input: '',
        loading: false,
        messages: [],

        formatMessage(text) {
            if (!text) return '';
            // Convert "- item" bullet lists to styled bullets
            text = text.replace(/^- (.+)$/gm,
                '<span class="flex items-start gap-1.5 my-1"><span class="text-blue-500 font-bold flex-shrink-0 leading-relaxed">•</span><span>$1</span></span>'
            );
            // Convert newlines to <br>
            text = text.replace(/\n/g, '<br>');
            return text;
        },

        clearChat() {
            this.messages = [];
        },

        sendQuick(text) {
            this.input = text;
            this.send();
        },

        async send() {
            const text = this.input.trim();
            if (!text || this.loading) return;

            this.hasBeenOpened = true;
            this.messages.push({ role: 'user', content: text });
            this.input = '';
            this.loading = true;
            this.$nextTick(() => this.scrollToBottom());

            try {
                const history = this.messages
                    .slice(0, -1)
                    .filter(m => m.role === 'user' || m.role === 'assistant')
                    .map(m => ({ role: m.role, content: m.content }));

                const res = await fetch('{{ route("chat.send") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message: text, history: history.slice(-10) })
                });

                if (!res.ok) throw new Error('server');

                const data = await res.json();

                if (data.reply) {
                    this.messages.push({ role: 'assistant', content: data.reply });
                } else {
                    throw new Error('empty');
                }
            } catch (e) {
                this.messages.push({
                    role: 'error',
                    content: 'No pude procesar tu mensaje. Intenta de nuevo en un momento.'
                });
            }

            this.loading = false;
            this.$nextTick(() => this.scrollToBottom());
        },

        scrollToBottom() {
            const el = this.$refs.chatMessages;
            if (el) el.scrollTop = el.scrollHeight;
        },

        init() {
            this.$watch('open', val => {
                if (val) this.hasBeenOpened = true;
            });
        }
    };
}
</script>
