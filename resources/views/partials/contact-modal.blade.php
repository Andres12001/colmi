<!-- Contact Modal -->
<div x-data="{ open: false }" x-cloak>
    <!-- Trigger button - used via Alpine event -->
    <template x-teleport="body">
        <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[60] bg-black/50 backdrop-blur-sm flex items-center justify-center p-4"
             @click.self="open = false" @keydown.escape.window="open = false">

            <div x-show="open" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                 class="bg-white rounded-2xl shadow-2xl w-full max-w-lg overflow-hidden">

                <!-- Header -->
                <div class="bg-gradient-to-r from-primary-600 to-primary-700 px-6 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                            <i class="fas fa-envelope text-white"></i>
                        </div>
                        <div>
                            <h3 class="text-white font-bold text-lg">Contáctanos</h3>
                            <p class="text-blue-100 text-xs">Te responderemos lo antes posible</p>
                        </div>
                    </div>
                    <button @click="open = false" class="text-white/70 hover:text-white transition">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>

                <!-- Form -->
                <form method="POST" action="{{ route('contact.send') }}" class="p-6 space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">Tu correo</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-user text-gray-400 text-sm"></i>
                            </div>
                            <input type="text" disabled value="{{ auth()->user()->email ?? '' }}"
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl bg-gray-100 text-sm text-gray-500">
                        </div>
                        <p class="text-xs text-gray-400 mt-1">Se enviará desde tu cuenta registrada</p>
                    </div>

                    <div>
                        <label for="contact_subject" class="block text-sm font-semibold text-gray-700 mb-1.5">Asunto</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none">
                                <i class="fas fa-tag text-gray-400 text-sm"></i>
                            </div>
                            <input type="text" id="contact_subject" name="subject" required maxlength="255" placeholder="¿En qué podemos ayudarte?"
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-gray-50 hover:bg-white text-sm">
                        </div>
                    </div>

                    <div>
                        <label for="contact_message" class="block text-sm font-semibold text-gray-700 mb-1.5">Mensaje</label>
                        <textarea id="contact_message" name="message" required maxlength="2000" rows="4" placeholder="Escribe tu mensaje aquí..."
                                  class="w-full px-4 py-2.5 border border-gray-200 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition bg-gray-50 hover:bg-white text-sm resize-none"></textarea>
                        <p class="text-xs text-gray-400 mt-1">Máximo 2000 caracteres</p>
                    </div>

                    <button type="submit" class="w-full bg-primary-600 text-white py-3 px-4 rounded-xl font-bold hover:bg-primary-700 focus:ring-4 focus:ring-primary-200 transition text-sm shadow-lg shadow-primary-200/50">
                        <i class="fas fa-paper-plane mr-2"></i> Enviar mensaje
                    </button>
                </form>
            </div>
        </div>
    </template>

    <!-- This element listens for the custom event to open the modal -->
    <div @open-contact.window="open = true"></div>
</div>
