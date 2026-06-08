@extends('layouts.app')
@section('title', 'Analizar CV')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-8">
        <div class="flex items-center gap-3 mb-1">
            <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-200/40">
                <i class="fas fa-brain text-white"></i>
            </div>
            <h1 class="text-3xl font-extrabold text-gray-900">Analizar CV con IA</h1>
        </div>
        <p class="text-gray-500 mt-1">Sube un PDF de tu CV y obtén un análisis profesional en segundos</p>
        <div class="mt-3 inline-flex items-center gap-2 {{ $remaining > 0 ? 'bg-blue-50 text-blue-700 ring-1 ring-blue-200' : 'bg-red-50 text-red-700 ring-1 ring-red-200' }} px-4 py-1.5 rounded-full text-sm font-medium">
            <i class="fas {{ $remaining > 0 ? 'fa-chart-pie' : 'fa-exclamation-circle' }}"></i>
            {{ $remaining }} de {{ $maxPerDay }} análisis restantes hoy
            @if($remaining === 0)
                — <a href="{{ route('plans.index') }}" class="underline font-semibold">Mejora tu plan</a>
            @endif
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8" x-data="cvAnalyzer()">
        <div class="text-center">
            <div class="border-2 border-dashed border-gray-300 rounded-xl p-12 hover:border-primary-400 transition cursor-pointer relative"
                 @click="$refs.fileInput.click()"
                 @dragover.prevent="$el.classList.add('border-primary-500', 'bg-primary-50')"
                 @dragleave.prevent="$el.classList.remove('border-primary-500', 'bg-primary-50')"
                 @drop.prevent="file = $event.dataTransfer.files[0]; $refs.fileInput.files = $event.dataTransfer.files; $el.classList.remove('border-primary-500', 'bg-primary-50')">

                <input type="file" accept=".pdf" x-ref="fileInput" class="hidden"
                       @change="file = $event.target.files[0]; errorMsg = ''">

                <template x-if="!file">
                    <div>
                        <div class="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-cloud-upload-alt text-primary-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1">Arrastra tu CV aquí</h3>
                        <p class="text-sm text-gray-500 mb-3">o haz clic para seleccionar</p>
                        <p class="text-xs text-gray-400">Solo archivos PDF, máximo 10MB</p>
                    </div>
                </template>

                <template x-if="file">
                    <div>
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-file-pdf text-green-600 text-2xl"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-1" x-text="file.name"></h3>
                        <p class="text-sm text-gray-500" x-text="(file.size / 1024 / 1024).toFixed(2) + ' MB'"></p>
                    </div>
                </template>
            </div>

            <p x-show="errorMsg" x-text="errorMsg" class="text-red-500 text-sm mt-2"></p>
        </div>

        <div class="mt-6 bg-gradient-to-r from-blue-50 to-primary-50 rounded-xl p-5 border border-blue-100/50">
            <h4 class="text-sm font-bold text-blue-900 mb-3 flex items-center gap-2"><div class="w-6 h-6 bg-blue-100 rounded-lg flex items-center justify-center"><i class="fas fa-sparkles text-blue-600 text-xs"></i></div> ¿Qué incluye el análisis?</h4>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="flex items-center gap-2 text-sm text-blue-700"><i class="fas fa-chart-line text-blue-500"></i> Puntaje 0-100</div>
                <div class="flex items-center gap-2 text-sm text-blue-700"><i class="fas fa-comments text-blue-500"></i> Feedback detallado</div>
                <div class="flex items-center gap-2 text-sm text-blue-700"><i class="fas fa-lightbulb text-blue-500"></i> Sugerencias de mejora</div>
            </div>
        </div>

        <!-- Progress bar -->
        <div x-show="uploading" class="mt-6">
            <div class="flex items-center gap-3 mb-2">
                <i class="fas fa-spinner fa-spin text-primary-600"></i>
                <span class="text-sm font-medium text-gray-700" x-text="statusMsg"></span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-primary-600 h-2 rounded-full transition-all duration-1000" :style="'width:' + progress + '%'"></div>
            </div>
        </div>

        <button type="button" @click="analyze()" :disabled="!file || uploading"
                class="w-full mt-6 bg-primary-600 text-white py-3 rounded-lg font-medium hover:bg-primary-700 transition disabled:opacity-50 disabled:cursor-not-allowed">
            <template x-if="!uploading">
                <span><i class="fas fa-robot mr-2"></i> Analizar con IA</span>
            </template>
            <template x-if="uploading">
                <span><i class="fas fa-spinner fa-spin mr-2"></i> <span x-text="statusMsg"></span></span>
            </template>
        </button>
    </div>
</div>

@push('scripts')
<script>
function cvAnalyzer() {
    return {
        file: null,
        uploading: false,
        progress: 0,
        statusMsg: 'Subiendo archivo...',
        errorMsg: '',

        async analyze() {
            if (!this.file) return;
            this.uploading = true;
            this.errorMsg = '';
            this.progress = 10;
            this.statusMsg = 'Subiendo archivo...';

            const formData = new FormData();
            formData.append('cv_file', this.file);
            formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

            // Simulate progress while waiting
            const progressInterval = setInterval(() => {
                if (this.progress < 90) {
                    this.progress += Math.random() * 8;
                    if (this.progress > 30 && this.progress < 60) {
                        this.statusMsg = 'Extrayendo texto del PDF...';
                    } else if (this.progress >= 60) {
                        this.statusMsg = 'La IA está analizando tu CV...';
                    }
                }
            }, 1500);

            try {
                const response = await fetch('{{ route("analysis.store") }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' },
                });

                clearInterval(progressInterval);

                if (response.redirected) {
                    this.progress = 100;
                    this.statusMsg = '¡Análisis completado! Redirigiendo...';
                    window.location.href = response.url;
                    return;
                }

                const data = await response.json();

                if (data.redirect) {
                    this.progress = 100;
                    this.statusMsg = '¡Análisis completado! Redirigiendo...';
                    window.location.href = data.redirect;
                } else if (data.errors) {
                    this.errorMsg = Object.values(data.errors).flat().join(', ');
                    this.uploading = false;
                    this.progress = 0;
                } else if (data.error) {
                    this.errorMsg = data.error;
                    this.uploading = false;
                    this.progress = 0;
                }
            } catch (e) {
                clearInterval(progressInterval);
                this.errorMsg = 'Error de conexión. Intenta de nuevo.';
                this.uploading = false;
                this.progress = 0;
            }
        }
    }
}
</script>
@endpush
@endsection
