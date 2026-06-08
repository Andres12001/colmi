@extends('layouts.app')
@section('title', 'Editar CV - ' . $cv->title)

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.1/dist/cropper.min.js"></script>
<style>
    .cv-preview-frame { transform-origin: top left; }
    .ai-loading { animation: pulse 1.5s infinite; }
    @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: .5; } }
    .cropper-view-box,
    .cropper-face { border-radius: 50%; }
    .cropper-view-box { outline-color: rgba(255,255,255,0.75); }
</style>
@endpush

@section('content')
<div x-data="cvEditor()" class="flex h-[calc(100vh-4rem)]">
    <!-- Left Panel: Editor -->
    <div class="w-1/2 overflow-y-auto border-r bg-white">
        <form @submit.prevent="saveCV()" class="p-6 space-y-6">
            @csrf
            <!-- Header -->
            <div class="flex items-center justify-between sticky top-0 bg-white py-3 z-10 border-b -mx-6 px-6 -mt-6">
                <div>
                    <h1 class="text-xl font-bold text-gray-900">{{ $cv->title }}</h1>
                    <p class="text-sm text-gray-500">Editando CV</p>
                </div>
                <div class="flex items-center gap-2">
                    <span x-show="autoSaveStatus === 'saving'" class="text-xs text-gray-400 flex items-center gap-1">
                        <i class="fas fa-circle-notch fa-spin"></i> Guardando...
                    </span>
                    <span x-show="autoSaveStatus === 'saved'" class="text-xs text-green-600 flex items-center gap-1">
                        <i class="fas fa-check-circle"></i> Guardado
                    </span>
                    <a href="{{ route('cvs.download', $cv) }}" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition">
                        <i class="fas fa-download mr-1"></i> PDF
                    </a>
                    <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-700 transition" :disabled="saving">
                        <i class="fas fa-save mr-1"></i>
                        <span x-text="saving ? 'Guardando...' : 'Guardar'"></span>
                    </button>
                </div>
            </div>

            <!-- AI Chat Panel -->
            <div class="rounded-xl overflow-hidden border border-purple-200">
                <button type="button" @click="aiCvOpen = !aiCvOpen" class="w-full flex items-center justify-between px-5 py-3 bg-gradient-to-r from-purple-600 to-indigo-600 text-white">
                    <span class="flex items-center gap-2 font-semibold text-sm">
                        <i class="fas fa-robot"></i> Completar CV con IA
                        <span class="text-purple-200 text-xs font-normal hidden sm:inline">Describe tu perfil y la IA llenará los campos</span>
                    </span>
                    <i class="fas fa-chevron-down text-purple-200 transition-transform duration-200" :class="aiCvOpen ? 'rotate-180' : ''"></i>
                </button>
                <div x-show="aiCvOpen" x-transition class="bg-purple-50 p-4">
                    <p class="text-xs text-purple-700 mb-3">
                        <i class="fas fa-lightbulb mr-1"></i>
                        Cuéntale a la IA sobre tu experiencia, estudios y habilidades. Mientras más detallado seas, mejor quedará tu CV.
                    </p>
                    <textarea
                        x-model="aiMessage"
                        rows="4"
                        class="w-full px-3 py-2 border border-purple-200 rounded-lg text-sm focus:ring-2 focus:ring-purple-500 outline-none resize-none bg-white"
                        placeholder="Ej: Soy desarrollador web con 5 años de experiencia en React y Laravel. Trabajé en Empresa X como Frontend Lead desde 2020 hasta 2024. Estudié Ingeniería Informática en la Universidad Y. Domino JavaScript, PHP y MySQL..."
                        :disabled="aiCvLoading"
                    ></textarea>
                    <div class="flex items-center justify-between mt-3 flex-wrap gap-2">
                        <div class="text-xs min-h-[1rem]">
                            <span x-show="aiCvStatus === 'success'" class="text-green-600 flex items-center gap-1">
                                <i class="fas fa-check-circle"></i> <span x-text="aiCvStatusMsg"></span>
                            </span>
                            <span x-show="aiCvStatus === 'error'" class="text-red-500 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> <span x-text="aiCvStatusMsg"></span>
                            </span>
                        </div>
                        <button
                            type="button"
                            @click="fillCvWithAI()"
                            :disabled="aiCvLoading || !aiMessage.trim()"
                            class="bg-purple-600 text-white px-5 py-2 rounded-lg text-sm font-medium hover:bg-purple-700 transition flex items-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            <i class="fas fa-robot" :class="aiCvLoading ? 'ai-loading' : ''"></i>
                            <span x-text="aiCvLoading ? 'Procesando...' : 'Completar CV'"></span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- CV Title & Template -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Título del CV</label>
                    <input type="text" x-model="form.title" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Plantilla</label>
                    <select x-model="form.template_id" @change="updatePreview()" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                        @foreach($templates as $template)
                            <option value="{{ $template->id }}">{{ $template->name }} {{ $template->is_premium ? '(Premium)' : '' }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Personal Information -->
            <div class="bg-gray-50 rounded-xl p-5">
                <h2 class="text-lg font-bold text-gray-900 mb-4"><i class="fas fa-user text-primary-600 mr-2"></i>Información Personal</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Nombre completo</label>
                        <input type="text" x-model="form.personal_info.full_name" @input="updatePreview()" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Título profesional</label>
                        <input type="text" x-model="form.personal_info.title" @input="updatePreview()" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none" placeholder="Ej: Desarrollador Full Stack">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Email</label>
                        <input type="email" x-model="form.personal_info.email" @input="updatePreview()" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Teléfono</label>
                        <input type="text" x-model="form.personal_info.phone" @input="updatePreview()" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">Dirección</label>
                        <input type="text" x-model="form.personal_info.address" @input="updatePreview()" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1">LinkedIn</label>
                        <input type="text" x-model="form.personal_info.linkedin" @input="updatePreview()" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none" placeholder="linkedin.com/in/usuario">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-xs font-medium text-gray-600 mb-1">Sitio web</label>
                        <input type="text" x-model="form.personal_info.website" @input="updatePreview()" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none" placeholder="https://miportafolio.com">
                    </div>

                    <!-- Foto de perfil (solo plantillas con avatar) -->
                    <div x-show="templateSupportsPhoto" x-transition class="col-span-2 border-t border-gray-200 pt-4">
                        <label class="block text-xs font-medium text-gray-600 mb-3">
                            <i class="fas fa-camera text-primary-500 mr-1"></i>
                            Foto de perfil
                            <span class="text-gray-400 font-normal ml-1">(disponible en esta plantilla)</span>
                        </label>
                        <div class="flex items-start gap-4">
                            <!-- Previsualización -->
                            <div class="flex-shrink-0">
                                <div class="w-20 h-20 rounded-xl overflow-hidden bg-gray-100 border-2 border-dashed border-gray-300 flex items-center justify-center">
                                    <template x-if="photoUrl">
                                        <img :src="photoUrl" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!photoUrl">
                                        <i class="fas fa-user text-gray-300 text-3xl"></i>
                                    </template>
                                </div>
                            </div>
                            <!-- Controles -->
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap gap-2 mb-2">
                                    <label class="cursor-pointer" :class="photoLoading ? 'pointer-events-none opacity-60' : ''">
                                        <input type="file" accept="image/jpeg,image/png,image/webp" class="hidden" @change="openCropModal($event)" :disabled="photoLoading">
                                        <span class="inline-flex items-center gap-1.5 bg-primary-600 text-white px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-primary-700 transition cursor-pointer">
                                            <i class="fas" :class="photoLoading ? 'fa-circle-notch fa-spin' : 'fa-upload'"></i>
                                            <span x-text="photoLoading ? 'Subiendo...' : (photoUrl ? 'Cambiar foto' : 'Subir foto')"></span>
                                        </span>
                                    </label>
                                    <button type="button" x-show="photoUrl" @click="removePhoto()" class="inline-flex items-center gap-1.5 bg-red-50 text-red-600 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-red-100 transition">
                                        <i class="fas fa-trash"></i> Eliminar
                                    </button>
                                </div>
                                <div class="text-xs text-gray-400 space-y-1">
                                    <p><i class="fas fa-info-circle text-blue-400 mr-1"></i>JPG, PNG o WEBP &middot; Máximo 3 MB</p>
                                    <p><i class="fas fa-lightbulb text-yellow-400 mr-1"></i>Usa una foto de rostro con fondo neutro para mejores resultados</p>
                                </div>
                                <p x-show="photoError" x-text="photoError" class="text-xs text-red-500 mt-1.5 font-medium"></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="bg-gray-50 rounded-xl p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-900"><i class="fas fa-align-left text-primary-600 mr-2"></i>Resumen Profesional</h2>
                    <button type="button" @click="generateSummary()" :disabled="aiLoading" class="bg-purple-100 text-purple-700 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-purple-200 transition flex items-center gap-1">
                        <i class="fas fa-robot" :class="aiLoading && 'ai-loading'"></i>
                        <span x-text="aiLoading ? 'Generando...' : 'Generar con IA'"></span>
                    </button>
                </div>
                <textarea x-model="form.summary" @input="updatePreview()" rows="4" class="w-full px-3 py-2 border rounded-lg text-sm focus:ring-2 focus:ring-primary-500 outline-none resize-none" placeholder="Escribe un resumen profesional o usa la IA para generarlo..."></textarea>
            </div>

            <!-- Experiences -->
            <div class="bg-gray-50 rounded-xl p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-900"><i class="fas fa-briefcase text-primary-600 mr-2"></i>Experiencia Laboral</h2>
                    <button type="button" @click="addExperience()" class="bg-primary-100 text-primary-700 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-primary-200 transition">
                        <i class="fas fa-plus mr-1"></i> Agregar
                    </button>
                </div>
                <template x-for="(exp, index) in form.experiences" :key="index">
                    <div class="bg-white rounded-lg p-4 mb-3 border">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm font-medium text-gray-700">Experiencia #<span x-text="index + 1"></span></span>
                            <div class="flex gap-1">
                                <button type="button" @click="generateExpDescription(index)" :disabled="aiLoading" class="text-purple-600 hover:text-purple-700 text-xs px-2 py-1 rounded bg-purple-50 hover:bg-purple-100 transition">
                                    <i class="fas fa-robot"></i> IA
                                </button>
                                <button type="button" @click="removeExperience(index)" class="text-red-500 hover:text-red-600 text-xs px-2 py-1 rounded bg-red-50 hover:bg-red-100">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Empresa</label>
                                <input type="text" x-model="exp.company" @input="updatePreview()" class="w-full px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Cargo</label>
                                <input type="text" x-model="exp.position" @input="updatePreview()" class="w-full px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Fecha inicio</label>
                                <input type="date" x-model="exp.start_date" @input="updatePreview()" class="w-full px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Fecha fin</label>
                                <input type="date" x-model="exp.end_date" :disabled="exp.is_current" @input="updatePreview()" class="w-full px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500 disabled:bg-gray-100">
                            </div>
                            <div class="col-span-2">
                                <label class="flex items-center gap-2 text-xs text-gray-500">
                                    <input type="checkbox" x-model="exp.is_current" @change="updatePreview()" class="rounded">
                                    Trabajo actual
                                </label>
                            </div>
                            <div class="col-span-2">
                                <label class="block text-xs text-gray-500 mb-1">Descripción</label>
                                <textarea x-model="exp.description" @input="updatePreview()" rows="3" class="w-full px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500 resize-none" placeholder="Describe tus responsabilidades y logros..."></textarea>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Education -->
            <div class="bg-gray-50 rounded-xl p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-900"><i class="fas fa-graduation-cap text-primary-600 mr-2"></i>Educación</h2>
                    <button type="button" @click="addEducation()" class="bg-primary-100 text-primary-700 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-primary-200 transition">
                        <i class="fas fa-plus mr-1"></i> Agregar
                    </button>
                </div>
                <template x-for="(edu, index) in form.educations" :key="index">
                    <div class="bg-white rounded-lg p-4 mb-3 border">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-sm font-medium text-gray-700">Educación #<span x-text="index + 1"></span></span>
                            <button type="button" @click="removeEducation(index)" class="text-red-500 hover:text-red-600 text-xs px-2 py-1 rounded bg-red-50 hover:bg-red-100">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Institución</label>
                                <input type="text" x-model="edu.institution" @input="updatePreview()" class="w-full px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Título</label>
                                <input type="text" x-model="edu.degree" @input="updatePreview()" class="w-full px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Campo/Área</label>
                                <input type="text" x-model="edu.field" @input="updatePreview()" class="w-full px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Fecha inicio</label>
                                <input type="date" x-model="edu.start_date" @input="updatePreview()" class="w-full px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500">
                            </div>
                            <div>
                                <label class="block text-xs text-gray-500 mb-1">Fecha fin</label>
                                <input type="date" x-model="edu.end_date" :disabled="edu.is_current" @input="updatePreview()" class="w-full px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500 disabled:bg-gray-100">
                            </div>
                            <div>
                                <label class="flex items-center gap-2 text-xs text-gray-500 mt-5">
                                    <input type="checkbox" x-model="edu.is_current" @change="updatePreview()" class="rounded">
                                    Cursando actualmente
                                </label>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Skills -->
            <div class="bg-gray-50 rounded-xl p-5">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-900"><i class="fas fa-cogs text-primary-600 mr-2"></i>Habilidades</h2>
                    <div class="flex gap-2">
                        <button type="button" @click="suggestSkills()" :disabled="aiLoading" class="bg-purple-100 text-purple-700 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-purple-200 transition flex items-center gap-1">
                            <i class="fas fa-robot" :class="aiLoading && 'ai-loading'"></i> Sugerir con IA
                        </button>
                        <button type="button" @click="addSkill()" class="bg-primary-100 text-primary-700 px-3 py-1.5 rounded-lg text-xs font-medium hover:bg-primary-200 transition">
                            <i class="fas fa-plus mr-1"></i> Agregar
                        </button>
                    </div>
                </div>
                <div class="space-y-2">
                    <template x-for="(skill, index) in form.skills" :key="index">
                        <div class="flex items-center gap-3 bg-white rounded-lg p-3 border">
                            <input type="text" x-model="skill.name" @input="updatePreview()" class="flex-1 px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500" placeholder="Nombre de la habilidad">
                            <select x-model="skill.level" @change="updatePreview()" class="px-3 py-1.5 border rounded text-sm outline-none focus:ring-1 focus:ring-primary-500">
                                <option value="beginner">Principiante</option>
                                <option value="intermediate">Intermedio</option>
                                <option value="advanced">Avanzado</option>
                                <option value="expert">Experto</option>
                            </select>
                            <button type="button" @click="removeSkill(index)" class="text-red-500 hover:text-red-600 p-1">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </template>
                </div>
                <!-- AI Suggestions Popup -->
                <div x-show="suggestedSkills.length > 0" class="mt-3 bg-purple-50 rounded-lg p-3 border border-purple-200">
                    <p class="text-xs font-medium text-purple-700 mb-2"><i class="fas fa-lightbulb mr-1"></i> Sugerencias de IA (clic para agregar):</p>
                    <div class="flex flex-wrap gap-2">
                        <template x-for="(s, i) in suggestedSkills" :key="i">
                            <button type="button" @click="addSuggestedSkill(s, i)" class="bg-white text-purple-700 px-3 py-1 rounded-full text-xs border border-purple-200 hover:bg-purple-100 transition" x-text="s"></button>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Save Button -->
            <div class="flex gap-3">
                <button type="submit" class="bg-primary-600 text-white px-8 py-3 rounded-lg font-medium hover:bg-primary-700 transition" :disabled="saving">
                    <i class="fas fa-save mr-2"></i>
                    <span x-text="saving ? 'Guardando...' : 'Guardar CV'"></span>
                </button>
                <a href="{{ route('cvs.index') }}" class="bg-gray-100 text-gray-600 px-6 py-3 rounded-lg font-medium hover:bg-gray-200 transition">
                    Volver
                </a>
            </div>
        </form>
    </div>

    <!-- Modal recorte de foto -->
    <div x-show="cropModalOpen" style="display:none;" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/80" @keydown.escape.window="cancelCrop()">
        <div class="bg-white rounded-2xl w-full shadow-2xl overflow-hidden" style="max-width:520px;">
            <!-- Header -->
            <div class="flex items-center justify-between px-6 py-4 border-b">
                <h3 class="font-bold text-gray-900 flex items-center gap-2">
                    <i class="fas fa-crop-alt text-primary-600"></i>
                    Ajusta tu foto de perfil
                </h3>
                <button @click="cancelCrop()" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
            </div>
            <!-- Área de recorte -->
            <div style="height:380px;background:#111;overflow:hidden;position:relative;">
                <img id="crop-image" :src="cropImageSrc" style="display:block;max-width:100%;">
            </div>
            <!-- Controles de zoom -->
            <div class="flex items-center justify-center gap-3 bg-gray-800 py-2 px-4">
                <button type="button" @click="cropZoom(-0.1)" class="text-white text-sm bg-gray-700 hover:bg-gray-600 px-3 py-1 rounded-lg transition" title="Alejar">
                    <i class="fas fa-search-minus"></i>
                </button>
                <span class="text-gray-400 text-xs">Zoom</span>
                <button type="button" @click="cropZoom(0.1)" class="text-white text-sm bg-gray-700 hover:bg-gray-600 px-3 py-1 rounded-lg transition" title="Acercar">
                    <i class="fas fa-search-plus"></i>
                </button>
            </div>
            <!-- Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t">
                <p class="text-xs text-gray-500 mb-3">
                    <i class="fas fa-hand-pointer text-blue-400 mr-1"></i>Arrastra la imagen para encuadrar tu rostro dentro del círculo.
                    Usa los botones o la rueda del ratón para hacer zoom.
                </p>
                <div class="flex gap-3 justify-end">
                    <button type="button" @click="cancelCrop()" class="px-4 py-2 rounded-lg text-sm text-gray-600 bg-gray-200 hover:bg-gray-300 transition">
                        Cancelar
                    </button>
                    <button type="button" @click="confirmCrop()" :disabled="photoLoading" class="px-5 py-2 rounded-lg text-sm font-semibold text-white bg-primary-600 hover:bg-primary-700 transition flex items-center gap-2 disabled:opacity-50">
                        <i class="fas fa-check"></i> Guardar foto
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel: Live Preview -->
    <div class="w-1/2 bg-gray-100 overflow-y-auto p-6 relative">
        <div x-show="previewLoading" class="absolute inset-0 bg-gray-100/60 flex items-start justify-center pt-24 z-20" style="display:none;">
            <div class="bg-white rounded-lg px-4 py-2 text-sm text-gray-500 shadow flex items-center gap-2">
                <i class="fas fa-circle-notch fa-spin"></i> Actualizando vista previa...
            </div>
        </div>
        <div class="sticky top-0 bg-gray-100 pb-3 mb-3 z-10">
            <div class="flex items-center justify-between">
                <h2 class="text-sm font-semibold text-gray-700"><i class="fas fa-eye mr-1"></i> Vista Previa</h2>
                <a href="{{ route('cvs.preview', $cv) }}" target="_blank" class="text-xs text-primary-600 hover:text-primary-700">
                    Abrir en nueva pestaña <i class="fas fa-external-link-alt ml-1"></i>
                </a>
            </div>
        </div>
        <div class="bg-white shadow-lg rounded-lg overflow-hidden mx-auto" style="max-width: 595px;">
            <div id="cv-preview" x-html="previewHtml">
            </div>
        </div>
    </div>
</div>

@php
    $personalInfo = array_merge(
        ['full_name' => '', 'email' => '', 'phone' => '', 'address' => '', 'title' => '', 'website' => '', 'linkedin' => '', 'photo' => ''],
        $cv->personal_info ?? []
    );
    $initialPhotoUrl = !empty($personalInfo['photo']) ? route('cvs.photo', ['filename' => $personalInfo['photo']]) : null;
    $experiencesData = $cv->experiences->map(fn($e) => [
        'company' => $e->company, 'position' => $e->position,
        'start_date' => $e->start_date?->format('Y-m-d'), 'end_date' => $e->end_date?->format('Y-m-d'),
        'is_current' => $e->is_current, 'description' => $e->description,
    ])->toArray();
    $educationsData = $cv->educations->map(fn($e) => [
        'institution' => $e->institution, 'degree' => $e->degree, 'field' => $e->field,
        'start_date' => $e->start_date?->format('Y-m-d'), 'end_date' => $e->end_date?->format('Y-m-d'),
        'is_current' => $e->is_current, 'description' => $e->description,
    ])->toArray();
    $skillsData = $cv->skills->map(fn($s) => ['name' => $s->name, 'level' => $s->level])->toArray();
@endphp
@push('scripts')
<script>
function cvEditor() {
    return {
        saving: false,
        autoSaveStatus: '',
        aiLoading: false,
        suggestedSkills: [],
        aiCvOpen: true,
        aiMessage: '',
        aiCvLoading: false,
        aiCvStatus: '',
        aiCvStatusMsg: '',
        previewHtml: '<div style="padding:60px;text-align:center;color:#9ca3af;font-family:sans-serif;font-size:13px;"><i class="fas fa-circle-notch fa-spin" style="font-size:24px;margin-bottom:12px;display:block;"></i>Cargando vista previa...</div>',
        previewLoading: false,
        templateMap: @json($templates->pluck('slug', 'id')),
        photoUrl: @json($initialPhotoUrl),
        photoLoading: false,
        photoError: '',
        cropModalOpen: false,
        cropImageSrc: null,
        _cropper: null,
        form: {
            title: @json($cv->title),
            template_id: @json($cv->template_id),
            personal_info: @json($personalInfo),
            summary: @json($cv->summary ?? ''),
            experiences: @json($experiencesData),
            educations: @json($educationsData),
            skills: @json($skillsData),
        },

        get templateSupportsPhoto() {
            const photoTemplates = ['creativo', 'elegante-verde', 'moderno-azul', 'corporativo-dorado'];
            return photoTemplates.includes(this.templateMap[this.form.template_id]);
        },

        init() {
            this.renderPreview();
        },

        updatePreview() {
            clearTimeout(this._previewTimeout);
            clearTimeout(this._saveTimeout);
            this._previewTimeout = setTimeout(() => this.renderPreview(), 500);
            this._saveTimeout   = setTimeout(() => this.autoSave(), 2500);
        },

        async renderPreview() {
            this.previewLoading = true;
            try {
                const res = await fetch('{{ route("cvs.live-preview", $cv) }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(this.form),
                });
                const data = await res.json();
                if (data.html) this.previewHtml = data.html;
            } catch (e) {}
            this.previewLoading = false;
        },

        async autoSave() {
            if (this.saving) return;
            this.autoSaveStatus = 'saving';
            try {
                const response = await fetch('{{ route("cvs.update", $cv) }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(this.form),
                });
                if (response.ok) {
                    this.autoSaveStatus = 'saved';
                    setTimeout(() => { if (this.autoSaveStatus === 'saved') this.autoSaveStatus = ''; }, 2000);
                } else {
                    this.autoSaveStatus = '';
                }
            } catch (e) {
                this.autoSaveStatus = '';
            }
        },

        addExperience() {
            this.form.experiences.push({ company: '', position: '', start_date: '', end_date: '', is_current: false, description: '' });
        },

        removeExperience(index) {
            this.form.experiences.splice(index, 1);
            this.updatePreview();
        },

        addEducation() {
            this.form.educations.push({ institution: '', degree: '', field: '', start_date: '', end_date: '', is_current: false, description: '' });
        },

        removeEducation(index) {
            this.form.educations.splice(index, 1);
            this.updatePreview();
        },

        addSkill() {
            this.form.skills.push({ name: '', level: 'intermediate' });
        },

        removeSkill(index) {
            this.form.skills.splice(index, 1);
            this.updatePreview();
        },

        addSuggestedSkill(name, index) {
            this.form.skills.push({ name: name, level: 'intermediate' });
            this.suggestedSkills.splice(index, 1);
            this.updatePreview();
        },

        async saveCV() {
            this.saving = true;
            clearTimeout(this._saveTimeout);
            this.autoSaveStatus = '';
            try {
                const response = await fetch('{{ route("cvs.update", $cv) }}', {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(this.form),
                });
                const data = await response.json();
                if (response.ok) {
                    this.showNotification('CV guardado exitosamente', 'success');
                } else {
                    this.showNotification(data.message || 'Error al guardar', 'error');
                }
            } catch (e) {
                this.showNotification('Error de conexión', 'error');
            }
            this.saving = false;
        },

        async generateSummary() {
            this.aiLoading = true;
            try {
                const response = await fetch('{{ route("ai.summary") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        personal_info: this.form.personal_info,
                        experiences: this.form.experiences,
                    }),
                });
                const data = await response.json();
                if (data.content) {
                    this.form.summary = data.content;
                    this.updatePreview();
                    this.showNotification('Resumen generado con IA', 'success');
                } else {
                    this.showNotification(data.error || 'Error al generar', 'error');
                }
            } catch (e) {
                this.showNotification('Error de conexión con la IA', 'error');
            }
            this.aiLoading = false;
        },

        async generateExpDescription(index) {
            const exp = this.form.experiences[index];
            if (!exp.position || !exp.company) {
                this.showNotification('Completa el cargo y la empresa primero', 'error');
                return;
            }
            this.aiLoading = true;
            try {
                const response = await fetch('{{ route("ai.experience") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ position: exp.position, company: exp.company }),
                });
                const data = await response.json();
                if (data.content) {
                    this.form.experiences[index].description = data.content;
                    this.updatePreview();
                    this.showNotification('Descripción generada con IA', 'success');
                }
            } catch (e) {
                this.showNotification('Error de conexión con la IA', 'error');
            }
            this.aiLoading = false;
        },

        async suggestSkills() {
            const title = this.form.personal_info.title || (this.form.experiences[0]?.position || '');
            if (!title) {
                this.showNotification('Agrega un título profesional o experiencia primero', 'error');
                return;
            }
            this.aiLoading = true;
            try {
                const response = await fetch('{{ route("ai.skills") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        position: title,
                        current_skills: this.form.skills.map(s => s.name).filter(n => n),
                    }),
                });
                const data = await response.json();
                if (data.skills) {
                    this.suggestedSkills = data.skills;
                    this.showNotification('Sugerencias de IA generadas', 'success');
                }
            } catch (e) {
                this.showNotification('Error de conexión con la IA', 'error');
            }
            this.aiLoading = false;
        },

        async fillCvWithAI() {
            if (!this.aiMessage.trim() || this.aiCvLoading) return;
            this.aiCvLoading = true;
            this.aiCvStatus = '';
            this.aiCvStatusMsg = '';
            try {
                const response = await fetch('{{ route("ai.fill-cv") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ message: this.aiMessage }),
                });
                const data = await response.json();
                if (response.ok && data.data) {
                    const cv = data.data;
                    if (cv.personal_info) {
                        this.form.personal_info = Object.assign({}, this.form.personal_info, cv.personal_info);
                    }
                    if (cv.summary) this.form.summary = cv.summary;
                    if (cv.experiences && cv.experiences.length) this.form.experiences = cv.experiences;
                    if (cv.educations && cv.educations.length) this.form.educations = cv.educations;
                    if (cv.skills && cv.skills.length) this.form.skills = cv.skills;
                    this.updatePreview();
                    this.aiCvStatus = 'success';
                    this.aiCvStatusMsg = '¡CV completado! Revisa y ajusta los campos.';
                    this.showNotification('CV completado con IA exitosamente', 'success');
                } else {
                    this.aiCvStatus = 'error';
                    this.aiCvStatusMsg = data.error || 'No se pudo procesar. Intenta de nuevo.';
                }
            } catch (e) {
                this.aiCvStatus = 'error';
                this.aiCvStatusMsg = 'Error de conexión con la IA.';
            }
            this.aiCvLoading = false;
        },

        openCropModal(event) {
            const file = event.target.files[0];
            if (!file) return;

            this.photoError = '';
            event.target.value = '';

            if (file.size > 3 * 1024 * 1024) {
                this.photoError = 'La foto no puede superar los 3 MB.';
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                this.cropImageSrc = e.target.result;
                this.cropModalOpen = true;

                // setTimeout en lugar de $nextTick: espera que el modal sea visible
                // antes de que Cropper.js calcule dimensiones
                setTimeout(() => {
                    const img = document.getElementById('crop-image');
                    if (!img) return;
                    if (this._cropper) {
                        this._cropper.destroy();
                        this._cropper = null;
                    }
                    this._cropper = new Cropper(img, {
                        aspectRatio: 1,
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 0.8,
                        cropBoxResizable: true,
                        cropBoxMovable: true,
                        background: true,
                        guides: false,
                        center: true,
                        highlight: true,
                        responsive: true,
                        toggleDragModeOnDblclick: false,
                    });
                }, 150);
            };
            reader.readAsDataURL(file);
        },

        cropZoom(ratio) {
            if (this._cropper) this._cropper.zoom(ratio);
        },

        async confirmCrop() {
            if (!this._cropper) return;

            this.photoLoading = true;
            this.cropModalOpen = false;

            const canvas = this._cropper.getCroppedCanvas({ width: 300, height: 300, imageSmoothingQuality: 'high' });
            this._cropper.destroy();
            this._cropper = null;

            canvas.toBlob(async (blob) => {
                const formData = new FormData();
                formData.append('photo', blob, 'photo.jpg');
                formData.append('_token', document.querySelector('meta[name="csrf-token"]').content);

                try {
                    const response = await fetch('{{ route("cvs.upload-photo", $cv) }}', {
                        method: 'POST',
                        body: formData,
                    });
                    const data = await response.json();
                    if (response.ok && data.success) {
                        this.photoUrl = data.url;
                        this.form.personal_info.photo = data.path;
                        this.updatePreview();
                        this.showNotification('Foto guardada correctamente', 'success');
                    } else {
                        this.photoError = data.message || 'Error al guardar la foto.';
                    }
                } catch (e) {
                    this.photoError = 'Error de conexión al guardar la foto.';
                }

                this.photoLoading = false;
            }, 'image/jpeg', 0.88);
        },

        cancelCrop() {
            if (this._cropper) {
                this._cropper.destroy();
                this._cropper = null;
            }
            this.cropModalOpen = false;
            this.cropImageSrc = null;
        },

        async removePhoto() {
            if (!confirm('¿Eliminar la foto de perfil?')) return;

            try {
                const response = await fetch('{{ route("cvs.delete-photo", $cv) }}', {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    },
                });
                if (response.ok) {
                    this.photoUrl = null;
                    this.form.personal_info.photo = '';
                    this.updatePreview();
                    this.showNotification('Foto eliminada', 'success');
                }
            } catch (e) {
                this.showNotification('Error al eliminar la foto', 'error');
            }
        },

        showNotification(message, type) {
            const div = document.createElement('div');
            div.className = `fixed top-20 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white flex items-center gap-2 ${type === 'success' ? 'bg-green-500' : 'bg-red-500'}`;
            div.innerHTML = `<i class="fas ${type === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'}"></i> ${message}`;
            document.body.appendChild(div);
            setTimeout(() => div.remove(), 3000);
        }
    }
}
</script>
@endpush
@endsection
