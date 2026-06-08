@extends('layouts.app')
@section('title', 'Crear CV')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    {{-- Header --}}
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Crear Nuevo CV</h1>
        <p class="text-gray-500 mt-1 text-sm">Elige una plantilla y ponle un nombre para empezar</p>
    </div>

    <form method="POST" action="{{ route('cvs.store') }}">
        @csrf

        <div class="flex gap-6 items-start">

            {{-- ========= LEFT SIDEBAR ========= --}}
            <div class="w-64 flex-shrink-0 sticky top-24">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-5 space-y-4">

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                            Nombre del CV
                        </label>
                        <input type="text" name="title" value="{{ old('title') }}" required
                               placeholder="Ej: Mi CV Profesional"
                               class="w-full px-3 py-2.5 border border-gray-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none transition bg-gray-50 focus:bg-white">
                        @error('title')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="border-t border-gray-100 pt-4">
                        <p class="text-xs text-gray-400 mb-1">Plantilla seleccionada</p>
                        <p id="selected-template-name" class="text-sm font-semibold text-gray-800">
                            {{ $templates->first()?->name ?? '—' }}
                        </p>
                        <p id="selected-template-badge" class="mt-1">
                            @if($templates->first()?->is_premium)
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium bg-amber-100 text-amber-700"><i class="fas fa-crown text-xs mr-0.5"></i> Premium</span>
                            @else
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium bg-emerald-100 text-emerald-700">Gratis</span>
                            @endif
                        </p>
                    </div>

                    @error('template_id')
                        <p class="text-red-500 text-xs">{{ $message }}</p>
                    @enderror

                    <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 active:scale-95 text-white py-2.5 rounded-xl font-semibold text-sm transition-all flex items-center justify-center gap-2 shadow-sm shadow-blue-200">
                        <i class="fas fa-wand-magic-sparkles text-xs"></i>
                        Crear CV
                    </button>

                    <p class="text-xs text-gray-400 text-center leading-tight">
                        Podrás editar todo el contenido después de crear
                    </p>
                </div>

                <div class="mt-4 bg-blue-50 border border-blue-100 rounded-2xl p-4">
                    <p class="text-xs font-semibold text-blue-700 mb-2">
                        <i class="fas fa-lightbulb mr-1"></i> Consejo
                    </p>
                    <p class="text-xs text-blue-600 leading-relaxed">
                        Puedes cambiar la plantilla en cualquier momento desde el editor sin perder tu contenido.
                    </p>
                </div>
            </div>

            {{-- ========= RIGHT: TEMPLATE GRID ========= --}}
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-4">
                    <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider">Plantillas disponibles</h2>
                    <span class="text-xs bg-gray-100 text-gray-500 px-2 py-0.5 rounded-full">{{ $templates->count() }}</span>
                </div>

                <div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($templates as $template)
                    <label class="relative cursor-pointer block group" data-template-name="{{ $template->name }}" data-template-premium="{{ $template->is_premium ? 'true' : 'false' }}">
                        <input type="radio" name="template_id" value="{{ $template->id }}"
                               class="peer sr-only template-radio"
                               {{ $loop->first ? 'checked' : '' }}>

                        <div class="rounded-2xl overflow-hidden border-2 border-transparent shadow-sm transition-all duration-200
                                    peer-checked:border-blue-500 peer-checked:ring-4 peer-checked:ring-blue-100
                                    group-hover:border-gray-300 group-hover:shadow-md bg-white">

                            {{-- ===== MINI CV PREVIEW ===== --}}
                            <div class="overflow-hidden bg-white border-b border-gray-100" style="height: 260px;">
                                <div style="transform-origin: top left; overflow: hidden; pointer-events: none;">

                                    {{-- ---- PROFESIONAL CLÁSICO ---- --}}
                                    @if($template->slug === 'profesional-clasico')
                                    <div style="padding: 28px; font-family: 'Inter', sans-serif;">
                                        <div style="text-align: center; border-bottom: 3px solid #1a56db; padding-bottom: 12px; margin-bottom: 16px;">
                                            <div style="font-size: 20px; font-weight: 800; color: #111827;">Camila Rojas Pérez</div>
                                            <div style="font-size: 12px; font-weight: 500; margin-top: 2px; color: #1a56db;">Diseñadora UX/UI Senior</div>
                                            <div style="font-size: 9px; color: #9ca3af; margin-top: 6px;">✉ camila@email.com &bull; ☎ +56 9 1234 5678 &bull; 📍 Santiago, Chile</div>
                                        </div>
                                        <div style="margin-bottom: 14px;">
                                            <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #1a56db; border-bottom: 1px solid #e5e7eb; padding-bottom: 3px; margin-bottom: 6px;">Resumen Profesional</div>
                                            <div style="font-size: 9px; color: #4b5563; line-height: 1.5;">Diseñadora UX/UI con más de 6 años de experiencia creando interfaces intuitivas y atractivas para empresas líderes del sector tech.</div>
                                        </div>
                                        <div style="margin-bottom: 14px;">
                                            <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #1a56db; border-bottom: 1px solid #e5e7eb; padding-bottom: 3px; margin-bottom: 6px;">Experiencia Laboral</div>
                                            <div style="margin-bottom: 8px;">
                                                <div style="display: flex; justify-content: space-between;"><strong style="font-size: 10px;">Lead UX Designer</strong><span style="font-size: 8px; color: #9ca3af;">2021 - Presente</span></div>
                                                <div style="font-size: 9px; color: #1a56db;">TechCorp Solutions</div>
                                                <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">• Lideré el rediseño de la app móvil (+40% engagement)<br>• Gestión de equipo de 5 diseñadores</div>
                                            </div>
                                            <div>
                                                <div style="display: flex; justify-content: space-between;"><strong style="font-size: 10px;">UX Designer</strong><span style="font-size: 8px; color: #9ca3af;">2018 - 2021</span></div>
                                                <div style="font-size: 9px; color: #1a56db;">StartupDigital</div>
                                                <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">• Diseñé el sistema de diseño desde cero</div>
                                            </div>
                                        </div>
                                        <div style="margin-bottom: 14px;">
                                            <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #1a56db; border-bottom: 1px solid #e5e7eb; padding-bottom: 3px; margin-bottom: 6px;">Educación</div>
                                            <div style="display: flex; justify-content: space-between;"><strong style="font-size: 10px;">Grado en Diseño Digital</strong><span style="font-size: 8px; color: #9ca3af;">2014 - 2018</span></div>
                                            <div style="font-size: 9px; color: #1a56db;">Universidad de Chile</div>
                                        </div>
                                        <div>
                                            <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #1a56db; border-bottom: 1px solid #e5e7eb; padding-bottom: 3px; margin-bottom: 6px;">Habilidades</div>
                                            <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                                <span style="font-size: 8px; padding: 2px 8px; border-radius: 9999px; background: #eff6ff; color: #2563eb;">Figma</span>
                                                <span style="font-size: 8px; padding: 2px 8px; border-radius: 9999px; background: #eff6ff; color: #2563eb;">UX Research</span>
                                                <span style="font-size: 8px; padding: 2px 8px; border-radius: 9999px; background: #eff6ff; color: #2563eb;">Wireframing</span>
                                                <span style="font-size: 8px; padding: 2px 8px; border-radius: 9999px; background: #eff6ff; color: #2563eb;">Design Systems</span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ---- MODERNO AZUL ---- --}}
                                    @elseif($template->slug === 'moderno-azul')
                                    <div style="display: flex; font-family: 'Inter', sans-serif; min-height: 420px;">
                                        <div style="width: 35%; padding: 24px 16px; color: white; background: #1e40af;">
                                            <div style="width: 56px; height: 56px; background: rgba(255,255,255,0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; font-size: 22px; font-weight: 800;">MG</div>
                                            <div style="text-align: center; margin-bottom: 18px;">
                                                <div style="font-size: 12px; font-weight: 700;">Camila Rojas</div>
                                                <div style="font-size: 8px; opacity: 0.8;">UX Designer</div>
                                            </div>
                                            <div style="font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; opacity: 0.7; margin-bottom: 6px;">Contacto</div>
                                            <div style="font-size: 8px; opacity: 0.9; line-height: 1.8;">✉ camila@email.com<br>☎ +56 9 1234 5678<br>📍 Santiago, Chile<br>🔗 linkedin.com/in/camila</div>
                                            <div style="font-size: 8px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; opacity: 0.7; margin: 14px 0 6px;">Skills</div>
                                            <div style="font-size: 8px; opacity: 0.9; line-height: 1.8;">• Figma<br>• User Research<br>• Wireframing<br>• Prototyping<br>• Design Systems</div>
                                        </div>
                                        <div style="flex: 1; padding: 24px;">
                                            <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; padding-bottom: 3px; border-bottom: 2px solid #1e40af; color: #1e40af;">Resumen</div>
                                            <div style="font-size: 9px; color: #4b5563; line-height: 1.5; margin-bottom: 14px;">Diseñadora con 6+ años de experiencia creando interfaces centradas en el usuario.</div>
                                            <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; padding-bottom: 3px; border-bottom: 2px solid #1e40af; color: #1e40af;">Experiencia</div>
                                            <div style="margin-bottom: 10px;">
                                                <strong style="font-size: 10px; color: #111;">Lead UX Designer</strong>
                                                <div style="font-size: 8px; color: #1e40af;">TechCorp · 2021 - Presente</div>
                                                <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">• Rediseño de app (+40% engagement)</div>
                                            </div>
                                            <div style="margin-bottom: 14px;">
                                                <strong style="font-size: 10px; color: #111;">UX Designer</strong>
                                                <div style="font-size: 8px; color: #1e40af;">StartupDigital · 2018 - 2021</div>
                                                <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">• Creé design system completo</div>
                                            </div>
                                            <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; padding-bottom: 3px; border-bottom: 2px solid #1e40af; color: #1e40af;">Educación</div>
                                            <strong style="font-size: 10px; color: #111;">Grado en Diseño Digital</strong>
                                            <div style="font-size: 8px; color: #1e40af;">U. de Chile · 2014 - 2018</div>
                                        </div>
                                    </div>

                                    {{-- ---- MINIMALISTA ---- --}}
                                    @elseif($template->slug === 'minimalista')
                                    <div style="padding: 30px; font-family: 'Inter', sans-serif;">
                                        <div style="margin-bottom: 20px;">
                                            <div style="font-size: 24px; font-weight: 300; color: #111; letter-spacing: -0.5px;">Camila Rojas Pérez</div>
                                            <div style="font-size: 11px; color: #9ca3af; font-weight: 400; margin-top: 4px;">Diseñadora UX/UI · camila@email.com · +56 9 1234 5678</div>
                                        </div>
                                        <div style="width: 40px; height: 1px; background: #d1d5db; margin-bottom: 18px;"></div>
                                        <div style="font-size: 9px; color: #6b7280; line-height: 1.6; margin-bottom: 18px;">Diseñadora con enfoque minimalista y funcional. 6 años transformando ideas complejas en experiencias simples y elegantes.</div>
                                        <div style="font-size: 8px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; color: #9ca3af; margin-bottom: 8px;">Experiencia</div>
                                        <div style="margin-bottom: 10px; padding-left: 12px; border-left: 2px solid #e5e7eb;">
                                            <strong style="font-size: 10px; color: #111;">Lead UX Designer</strong><span style="font-size: 8px; color: #9ca3af;"> — TechCorp, 2021-Presente</span>
                                            <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">Lideré rediseño de producto principal</div>
                                        </div>
                                        <div style="margin-bottom: 16px; padding-left: 12px; border-left: 2px solid #e5e7eb;">
                                            <strong style="font-size: 10px; color: #111;">UX Designer</strong><span style="font-size: 8px; color: #9ca3af;"> — StartupDigital, 2018-2021</span>
                                            <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">Creé design systems desde cero</div>
                                        </div>
                                        <div style="font-size: 8px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; color: #9ca3af; margin-bottom: 8px;">Educación</div>
                                        <div style="padding-left: 12px; border-left: 2px solid #e5e7eb; margin-bottom: 16px;">
                                            <strong style="font-size: 10px; color: #111;">Diseño Digital</strong><span style="font-size: 8px; color: #9ca3af;"> — U. de Chile, 2014-2018</span>
                                        </div>
                                        <div style="font-size: 8px; font-weight: 600; text-transform: uppercase; letter-spacing: 2px; color: #9ca3af; margin-bottom: 8px;">Skills</div>
                                        <div style="font-size: 8px; color: #6b7280;">Figma · Sketch · User Research · Wireframing · Prototyping</div>
                                    </div>

                                    {{-- ---- EJECUTIVO ---- --}}
                                    @elseif($template->slug === 'ejecutivo')
                                    <div style="font-family: 'Inter', sans-serif;">
                                        <div style="background: #1e3a5f; padding: 22px 28px; color: white;">
                                            <div style="font-size: 20px; font-weight: 800;">Camila Rojas Pérez</div>
                                            <div style="font-size: 11px; opacity: 0.8;">Directora de Producto · camila@email.com</div>
                                        </div>
                                        <div style="display: flex;">
                                            <div style="flex: 1; padding: 20px 24px;">
                                                <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #1e3a5f; margin-bottom: 6px; border-bottom: 2px solid #1e3a5f; padding-bottom: 3px;">Resumen</div>
                                                <div style="font-size: 9px; color: #4b5563; line-height: 1.5; margin-bottom: 14px;">Directora de producto con visión estratégica y 8+ años liderando equipos multidisciplinarios.</div>
                                                <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #1e3a5f; margin-bottom: 6px; border-bottom: 2px solid #1e3a5f; padding-bottom: 3px;">Experiencia</div>
                                                <div style="margin-bottom: 8px;">
                                                    <strong style="font-size: 10px;">VP of Product</strong>
                                                    <div style="font-size: 8px; color: #1e3a5f;">FinTech Global · 2020 - Presente</div>
                                                    <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">• Estrategia de producto para 2M+ usuarios</div>
                                                </div>
                                                <div style="margin-bottom: 14px;">
                                                    <strong style="font-size: 10px;">Product Manager</strong>
                                                    <div style="font-size: 8px; color: #1e3a5f;">TechCorp · 2016 - 2020</div>
                                                    <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">• Roadmap, priorización y analytics</div>
                                                </div>
                                                <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #1e3a5f; margin-bottom: 6px; border-bottom: 2px solid #1e3a5f; padding-bottom: 3px;">Educación</div>
                                                <strong style="font-size: 10px;">MBA</strong><div style="font-size: 8px; color: #1e3a5f;">U. Adolfo Ibáñez · 2014-2016</div>
                                            </div>
                                            <div style="width: 35%; background: #f1f5f9; padding: 20px 16px;">
                                                <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #1e3a5f; margin-bottom: 8px;">Habilidades</div>
                                                <div style="font-size: 8px; color: #475569; line-height: 2;">• Product Strategy<br>• Team Leadership<br>• Agile / Scrum<br>• Analytics<br>• OKRs</div>
                                                <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #1e3a5f; margin: 14px 0 8px;">Idiomas</div>
                                                <div style="font-size: 8px; color: #475569; line-height: 2;">• Español (Nativo)<br>• Inglés (C1)<br>• Francés (B2)</div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ---- CREATIVO ---- --}}
                                    @elseif($template->slug === 'creativo')
                                    <div style="font-family: 'Inter', sans-serif; position: relative; overflow: hidden;">
                                        <div style="height: 8px; background: linear-gradient(90deg, #9333ea, #ec4899, #f59e0b);"></div>
                                        <div style="padding: 24px 28px;">
                                            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 16px;">
                                                <div style="width: 60px; height: 60px; background: linear-gradient(135deg, #9333ea, #ec4899); border-radius: 16px; display: flex; align-items: center; justify-content: center; color: white; font-size: 22px; font-weight: 800;">M</div>
                                                <div>
                                                    <div style="font-size: 20px; font-weight: 800; color: #111;">Camila Rojas</div>
                                                    <div style="font-size: 11px; color: #9333ea; font-weight: 600;">Diseñadora Gráfica & Directora de Arte</div>
                                                </div>
                                            </div>
                                            <div style="display: flex; gap: 5px; flex-wrap: wrap; margin-bottom: 16px;">
                                                <span style="font-size: 8px; padding: 3px 10px; border-radius: 9999px; background: linear-gradient(135deg, #f3e8ff, #fce7f3); color: #9333ea; font-weight: 600;">Photoshop</span>
                                                <span style="font-size: 8px; padding: 3px 10px; border-radius: 9999px; background: linear-gradient(135deg, #f3e8ff, #fce7f3); color: #9333ea; font-weight: 600;">Illustrator</span>
                                                <span style="font-size: 8px; padding: 3px 10px; border-radius: 9999px; background: linear-gradient(135deg, #f3e8ff, #fce7f3); color: #9333ea; font-weight: 600;">Figma</span>
                                                <span style="font-size: 8px; padding: 3px 10px; border-radius: 9999px; background: linear-gradient(135deg, #f3e8ff, #fce7f3); color: #9333ea; font-weight: 600;">After Effects</span>
                                                <span style="font-size: 8px; padding: 3px 10px; border-radius: 9999px; background: linear-gradient(135deg, #f3e8ff, #fce7f3); color: #9333ea; font-weight: 600;">Branding</span>
                                            </div>
                                            <div style="font-size: 9px; color: #6b7280; line-height: 1.5; margin-bottom: 16px; padding-left: 12px; border-left: 3px solid #9333ea;">Creativa visual con 7 años de experiencia en branding, dirección de arte y diseño editorial para marcas internacionales.</div>
                                            <div style="font-size: 9px; font-weight: 800; color: #9333ea; margin-bottom: 8px;">✦ EXPERIENCIA</div>
                                            <div style="margin-bottom: 8px;">
                                                <strong style="font-size: 10px; color: #111;">Directora de Arte</strong><span style="font-size: 8px; color: #9ca3af;"> · AgenciaCreativa, 2020-Presente</span>
                                                <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">Branding para +30 marcas internacionales</div>
                                            </div>
                                            <div style="margin-bottom: 14px;">
                                                <strong style="font-size: 10px; color: #111;">Diseñadora Senior</strong><span style="font-size: 8px; color: #9ca3af;"> · StudioArte, 2017-2020</span>
                                                <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">Editorial, packaging e identidad visual</div>
                                            </div>
                                            <div style="font-size: 9px; font-weight: 800; color: #9333ea; margin-bottom: 6px;">✦ EDUCACIÓN</div>
                                            <strong style="font-size: 10px; color: #111;">Bellas Artes</strong><span style="font-size: 8px; color: #9ca3af;"> · PUC, 2013-2017</span>
                                        </div>
                                    </div>

                                    {{-- ---- TECNOLÓGICO ---- --}}
                                    @elseif($template->slug === 'tecnologico')
                                    <div style="font-family: 'Inter', sans-serif; background: #0f172a; color: #e2e8f0; min-height: 420px;">
                                        <div style="padding: 24px 28px;">
                                            <div style="font-size: 22px; font-weight: 800; color: #fff;">Camila Rojas</div>
                                            <div style="font-size: 11px; color: #22d3ee; font-family: monospace;">Full-Stack Developer</div>
                                            <div style="font-size: 8px; color: #64748b; margin-top: 6px; font-family: monospace;">camila@dev.io · github.com/camiladev · Santiago</div>
                                            <div style="height: 1px; background: #1e293b; margin: 16px 0;"></div>
                                            <div style="font-size: 9px; color: #94a3b8; line-height: 1.5; margin-bottom: 16px;">Desarrolladora full-stack con 5 años creando aplicaciones escalables y APIs de alto rendimiento.</div>
                                            <div style="font-size: 8px; font-weight: 700; color: #22d3ee; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">// Tech Stack</div>
                                            <div style="display: flex; flex-wrap: wrap; gap: 4px; margin-bottom: 16px;">
                                                <span style="font-size: 7px; padding: 2px 8px; border-radius: 4px; background: #1e293b; color: #22d3ee; font-family: monospace;">React</span>
                                                <span style="font-size: 7px; padding: 2px 8px; border-radius: 4px; background: #1e293b; color: #22d3ee; font-family: monospace;">Node.js</span>
                                                <span style="font-size: 7px; padding: 2px 8px; border-radius: 4px; background: #1e293b; color: #22d3ee; font-family: monospace;">TypeScript</span>
                                                <span style="font-size: 7px; padding: 2px 8px; border-radius: 4px; background: #1e293b; color: #22d3ee; font-family: monospace;">PostgreSQL</span>
                                                <span style="font-size: 7px; padding: 2px 8px; border-radius: 4px; background: #1e293b; color: #22d3ee; font-family: monospace;">Docker</span>
                                                <span style="font-size: 7px; padding: 2px 8px; border-radius: 4px; background: #1e293b; color: #22d3ee; font-family: monospace;">AWS</span>
                                            </div>
                                            <div style="font-size: 8px; font-weight: 700; color: #22d3ee; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">// Experience</div>
                                            <div style="margin-bottom: 8px; padding-left: 10px; border-left: 2px solid #22d3ee;">
                                                <strong style="font-size: 10px; color: #fff;">Senior Developer</strong>
                                                <div style="font-size: 8px; color: #22d3ee;">CloudTech · 2021-Present</div>
                                                <div style="font-size: 8px; color: #64748b; margin-top: 2px;">Microservicios, API REST, CI/CD pipelines</div>
                                            </div>
                                            <div style="padding-left: 10px; border-left: 2px solid #334155; margin-bottom: 14px;">
                                                <strong style="font-size: 10px; color: #fff;">Developer</strong>
                                                <div style="font-size: 8px; color: #22d3ee;">WebFactory · 2019-2021</div>
                                                <div style="font-size: 8px; color: #64748b; margin-top: 2px;">Apps React + Node.js</div>
                                            </div>
                                            <div style="font-size: 8px; font-weight: 700; color: #22d3ee; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px;">// Education</div>
                                            <strong style="font-size: 10px; color: #fff;">Ing. Informática</strong><div style="font-size: 8px; color: #22d3ee;">UPM · 2015-2019</div>
                                        </div>
                                    </div>

                                    {{-- ---- ELEGANTE VERDE ---- --}}
                                    @elseif($template->slug === 'elegante-verde')
                                    <div style="padding: 28px; font-family: 'Inter', sans-serif;">
                                        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 18px; padding-bottom: 14px; border-bottom: 2px solid #059669;">
                                            <div style="width: 50px; height: 50px; background: #059669; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-weight: 800; font-size: 18px;">M</div>
                                            <div>
                                                <div style="font-size: 20px; font-weight: 800; color: #111;">María García López</div>
                                                <div style="font-size: 11px; color: #059669; font-weight: 500;">Consultora de Estrategia</div>
                                            </div>
                                        </div>
                                        <div style="font-size: 9px; color: #4b5563; line-height: 1.6; margin-bottom: 16px;">Consultora estratégica con experiencia en transformación digital y optimización de procesos para empresas del IBEX 35.</div>
                                        <div style="font-size: 9px; font-weight: 700; color: #059669; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; padding-bottom: 3px; border-bottom: 1px solid #d1fae5;">Experiencia</div>
                                        <div style="margin-bottom: 8px; padding-left: 12px; border-left: 3px solid #059669;">
                                            <strong style="font-size: 10px; color: #111;">Senior Consultant</strong><span style="font-size: 8px; color: #9ca3af;"> · McKinsey, 2020-Presente</span>
                                            <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">Proyectos de transformación digital</div>
                                        </div>
                                        <div style="margin-bottom: 14px; padding-left: 12px; border-left: 3px solid #a7f3d0;">
                                            <strong style="font-size: 10px; color: #111;">Consultant</strong><span style="font-size: 8px; color: #9ca3af;"> · Deloitte, 2017-2020</span>
                                            <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">Auditoría y consultoría estratégica</div>
                                        </div>
                                        <div style="font-size: 9px; font-weight: 700; color: #059669; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 6px; padding-bottom: 3px; border-bottom: 1px solid #d1fae5;">Educación</div>
                                        <strong style="font-size: 10px; color: #111;">Economía y ADE</strong><span style="font-size: 8px; color: #059669;"> · ESADE, 2013-2017</span>
                                        <div style="font-size: 9px; font-weight: 700; color: #059669; text-transform: uppercase; letter-spacing: 1px; margin: 14px 0 6px; padding-bottom: 3px; border-bottom: 1px solid #d1fae5;">Habilidades</div>
                                        <div style="display: flex; flex-wrap: wrap; gap: 4px;">
                                            <span style="font-size: 8px; padding: 2px 8px; border-radius: 9999px; background: #ecfdf5; color: #059669;">Estrategia</span>
                                            <span style="font-size: 8px; padding: 2px 8px; border-radius: 9999px; background: #ecfdf5; color: #059669;">Data Analysis</span>
                                            <span style="font-size: 8px; padding: 2px 8px; border-radius: 9999px; background: #ecfdf5; color: #059669;">Power BI</span>
                                        </div>
                                    </div>

                                    {{-- ---- HARVARD ---- --}}
                                    @elseif($template->slug === 'harvard')
                                    <div style="padding: 30px; font-family: Georgia, serif;">
                                        <div style="text-align: center; border-bottom: 2px solid #111827; padding-bottom: 14px; margin-bottom: 16px;">
                                            <div style="font-size: 22px; font-weight: 700; color: #111827; letter-spacing: 0.5px;">Camila Rojas Pérez</div>
                                            <div style="font-size: 9px; color: #374151; margin-top: 6px;">camila@email.com &bull; +56 9 1234 5678 &bull; Santiago, Chile</div>
                                        </div>
                                        <div style="margin-bottom: 14px;">
                                            <div style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #111827; border-bottom: 1px solid #111827; padding-bottom: 2px; margin-bottom: 6px;">Experiencia Profesional</div>
                                            <div style="margin-bottom: 8px;">
                                                <div style="display: flex; justify-content: space-between;"><strong style="font-size: 10px; color: #111;">Lead UX Designer, TechCorp Solutions</strong><span style="font-size: 8px; color: #6b7280;">2021 – Presente</span></div>
                                                <div style="font-size: 8px; color: #374151; margin-top: 3px; line-height: 1.5;">• Lideré el rediseño completo de la aplicación móvil principal<br>• Gestioné equipo de 5 diseñadores</div>
                                            </div>
                                            <div>
                                                <div style="display: flex; justify-content: space-between;"><strong style="font-size: 10px; color: #111;">UX Designer, StartupDigital</strong><span style="font-size: 8px; color: #6b7280;">2018 – 2021</span></div>
                                                <div style="font-size: 8px; color: #374151; margin-top: 3px;">• Diseñé el sistema de diseño desde cero</div>
                                            </div>
                                        </div>
                                        <div style="margin-bottom: 14px;">
                                            <div style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #111827; border-bottom: 1px solid #111827; padding-bottom: 2px; margin-bottom: 6px;">Educación</div>
                                            <div style="display: flex; justify-content: space-between;"><strong style="font-size: 10px; color: #111;">Grado en Diseño Digital, Universidad de Chile</strong><span style="font-size: 8px; color: #6b7280;">2014 – 2018</span></div>
                                        </div>
                                        <div>
                                            <div style="font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #111827; border-bottom: 1px solid #111827; padding-bottom: 2px; margin-bottom: 6px;">Habilidades</div>
                                            <div style="font-size: 8px; color: #374151;">Figma &bull; UX Research &bull; Wireframing &bull; Design Systems &bull; Prototyping &bull; User Testing</div>
                                        </div>
                                    </div>

                                    {{-- ---- CORPORATIVO DORADO ---- --}}
                                    @elseif($template->slug === 'corporativo-dorado')
                                    <div style="font-family: 'Inter', sans-serif; background: white;">
                                        <div style="background: #1a1a2e; padding: 24px 28px; color: white;">
                                            <div style="font-size: 22px; font-weight: 800; color: #fff;">Alberto Montero</div>
                                            <div style="font-size: 11px; color: #c9a84c; margin-top: 4px; font-weight: 500;">Director de Marketing</div>
                                            <div style="font-size: 8px; color: rgba(255,255,255,0.5); margin-top: 6px;">amontero@gmail.com · 212 635 1564</div>
                                        </div>
                                        <div style="display: flex;">
                                            <div style="flex: 1; padding: 20px 24px;">
                                                <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #c9a84c; margin-bottom: 6px; border-bottom: 2px solid #c9a84c; padding-bottom: 3px;">Objetivo</div>
                                                <div style="font-size: 9px; color: #4b5563; line-height: 1.5; margin-bottom: 14px;">Especialista en marketing orientado al cliente con más de 4 años de experiencia en tiendas de renombre.</div>
                                                <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #c9a84c; margin-bottom: 6px; border-bottom: 2px solid #c9a84c; padding-bottom: 3px;">Experiencia</div>
                                                <div style="margin-bottom: 8px;">
                                                    <strong style="font-size: 10px; color: #111;">Director de Proyectos</strong>
                                                    <div style="font-size: 8px; color: #c9a84c;">AdVibes Marketing · 2022 - Presente</div>
                                                    <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">• Coordinación de presentaciones con proveedores</div>
                                                </div>
                                                <div style="margin-bottom: 14px;">
                                                    <strong style="font-size: 10px; color: #111;">Director de Proyectos</strong>
                                                    <div style="font-size: 8px; color: #c9a84c;">AdVibes Marketing · 2020 - 2022</div>
                                                    <div style="font-size: 8px; color: #6b7280; margin-top: 2px;">• Contratación de los servicios de catering</div>
                                                </div>
                                                <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #c9a84c; margin-bottom: 6px; border-bottom: 2px solid #c9a84c; padding-bottom: 3px;">Educación</div>
                                                <strong style="font-size: 10px; color: #111;">Marketing Digital</strong>
                                                <div style="font-size: 8px; color: #c9a84c;">UOC · 2020-2022</div>
                                            </div>
                                            <div style="width: 35%; background: #f9f7f0; padding: 20px 16px; border-left: 2px solid #c9a84c;">
                                                <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #c9a84c; margin-bottom: 8px;">Habilidades</div>
                                                <div style="font-size: 8px; color: #475569; line-height: 2;">• Visión estratégica<br>• Gestión de presupuesto<br>• Trabajo en equipo<br>• Mentoría<br>• Investigación y análisis</div>
                                                <div style="font-size: 9px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; color: #c9a84c; margin: 14px 0 8px;">Idiomas</div>
                                                <div style="font-size: 8px; color: #475569; line-height: 2;">• Español (Nativo)<br>• Inglés (Básico)<br>• Italiano (Intermedio)</div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ---- DIAGONAL GRADIENTE ---- --}}
                                    @elseif($template->slug === 'diagonal-gradiente')
                                    <div style="font-family: 'Inter', sans-serif;">
                                        <div style="background: linear-gradient(135deg, #1d4ed8 0%, #0ea5e9 100%); padding: 22px 24px 18px;">
                                            <div style="font-size: 18px; font-weight: 800; color: #fff;">Camila Rojas Pérez</div>
                                            <div style="font-size: 10px; color: rgba(255,255,255,0.8); font-weight: 500; margin-top: 2px;">Diseñadora UX/UI Senior</div>
                                            <div style="font-size: 8px; color: rgba(255,255,255,0.6); margin-top: 6px;">✉ camila@email.com &bull; ☎ +56 9 1234 5678</div>
                                        </div>
                                        <div style="height: 3px; background: linear-gradient(90deg, #f59e0b, #06b6d4, #1d4ed8);"></div>
                                        <div style="display: flex; min-height: 300px;">
                                            <div style="width: 33%; padding: 16px 12px 16px 18px; background: #f0f9ff; border-right: 1px solid #bae6fd;">
                                                <div style="font-size: 8px; font-weight: 800; color: #1d4ed8; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px; padding-bottom: 4px; border-bottom: 2px solid #bfdbfe;">Habilidades</div>
                                                <div style="margin-bottom: 7px;">
                                                    <div style="font-size: 8px; font-weight: 600; color: #1e3a5f; margin-bottom: 3px;">Figma</div>
                                                    <div style="background: #dbeafe; height: 4px; border-radius: 9999px;"><div style="background: linear-gradient(90deg, #1d4ed8, #0ea5e9); height: 4px; border-radius: 9999px; width: 90%;"></div></div>
                                                </div>
                                                <div style="margin-bottom: 7px;">
                                                    <div style="font-size: 8px; font-weight: 600; color: #1e3a5f; margin-bottom: 3px;">UX Research</div>
                                                    <div style="background: #dbeafe; height: 4px; border-radius: 9999px;"><div style="background: linear-gradient(90deg, #1d4ed8, #0ea5e9); height: 4px; border-radius: 9999px; width: 78%;"></div></div>
                                                </div>
                                                <div style="margin-bottom: 7px;">
                                                    <div style="font-size: 8px; font-weight: 600; color: #1e3a5f; margin-bottom: 3px;">Wireframing</div>
                                                    <div style="background: #dbeafe; height: 4px; border-radius: 9999px;"><div style="background: linear-gradient(90deg, #1d4ed8, #0ea5e9); height: 4px; border-radius: 9999px; width: 68%;"></div></div>
                                                </div>
                                                <div>
                                                    <div style="font-size: 8px; font-weight: 600; color: #1e3a5f; margin-bottom: 3px;">Design Systems</div>
                                                    <div style="background: #dbeafe; height: 4px; border-radius: 9999px;"><div style="background: linear-gradient(90deg, #1d4ed8, #0ea5e9); height: 4px; border-radius: 9999px; width: 83%;"></div></div>
                                                </div>
                                            </div>
                                            <div style="flex: 1; padding: 16px 18px;">
                                                <div style="font-size: 8px; font-weight: 800; color: #0ea5e9; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 5px; padding-bottom: 3px; border-bottom: 2px solid #bae6fd;">Resumen</div>
                                                <div style="font-size: 8px; color: #4b5563; line-height: 1.5; margin-bottom: 12px;">Diseñadora UX/UI con 6+ años creando interfaces intuitivas para empresas líderes.</div>
                                                <div style="font-size: 8px; font-weight: 800; color: #0ea5e9; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px; padding-bottom: 3px; border-bottom: 2px solid #bae6fd;">Experiencia</div>
                                                <div style="margin-bottom: 8px; padding-left: 9px; border-left: 3px solid #bae6fd;">
                                                    <div style="display: flex; justify-content: space-between;"><strong style="font-size: 9px;">Lead UX Designer</strong><span style="font-size: 7px; color: #9ca3af;">2021-Presente</span></div>
                                                    <div style="font-size: 8px; color: #1d4ed8; font-weight: 600;">TechCorp Solutions</div>
                                                    <div style="font-size: 7px; color: #6b7280; margin-top: 1px;">Rediseño app +40% engagement</div>
                                                </div>
                                                <div style="padding-left: 9px; border-left: 3px solid #bae6fd;">
                                                    <div style="display: flex; justify-content: space-between;"><strong style="font-size: 9px;">UX Designer</strong><span style="font-size: 7px; color: #9ca3af;">2018-2021</span></div>
                                                    <div style="font-size: 8px; color: #1d4ed8; font-weight: 600;">StartupDigital</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ---- IMPACTO BOLD ---- --}}
                                    @elseif($template->slug === 'impacto-bold')
                                    <div style="font-family: 'Inter', sans-serif;">
                                        <div style="background: #1c1917; padding: 22px 24px 18px;">
                                            <div style="font-size: 20px; font-weight: 900; color: #fff; text-transform: uppercase; letter-spacing: -0.5px;">Camila Rojas Pérez</div>
                                            <div style="font-size: 9px; color: #f59e0b; font-weight: 700; letter-spacing: 2px; text-transform: uppercase; margin-top: 5px;">Diseñadora UX/UI Senior</div>
                                        </div>
                                        <div style="height: 4px; background: #f59e0b;"></div>
                                        <div style="background: #292524; padding: 7px 24px;">
                                            <div style="font-size: 8px; color: #d6d3d1;">✉ camila@email.com &nbsp;|&nbsp; ☎ +56 9 1234 5678 &nbsp;|&nbsp; 📍 Santiago, Chile</div>
                                        </div>
                                        <div style="padding: 16px 22px;">
                                            <div style="font-size: 8px; font-weight: 900; color: #1c1917; text-transform: uppercase; letter-spacing: 1.5px; padding-bottom: 5px; border-bottom: 3px solid #f59e0b; margin-bottom: 8px;">Perfil</div>
                                            <div style="font-size: 8px; color: #374151; line-height: 1.6; margin-bottom: 12px;">Diseñadora con 6 años transformando ideas en interfaces funcionales y atractivas.</div>
                                            <div style="font-size: 8px; font-weight: 900; color: #1c1917; text-transform: uppercase; letter-spacing: 1.5px; padding-bottom: 5px; border-bottom: 3px solid #f59e0b; margin-bottom: 8px;">Experiencia</div>
                                            <div style="margin-bottom: 7px; padding: 8px 12px; border-left: 4px solid #f59e0b; background: #fffbeb;">
                                                <div style="display: flex; justify-content: space-between;"><strong style="font-size: 9px; text-transform: uppercase; color: #1c1917;">Lead UX Designer</strong><span style="font-size: 7px; color: #78716c;">2021-Presente</span></div>
                                                <div style="font-size: 8px; font-weight: 700; color: #b45309; margin-top: 2px;">TechCorp Solutions</div>
                                                <div style="font-size: 7px; color: #57534e; margin-top: 2px;">Rediseño de app móvil · +40% engagement</div>
                                            </div>
                                            <div style="padding: 8px 12px; border-left: 4px solid #f59e0b; background: #fffbeb; margin-bottom: 12px;">
                                                <div style="display: flex; justify-content: space-between;"><strong style="font-size: 9px; text-transform: uppercase; color: #1c1917;">UX Designer</strong><span style="font-size: 7px; color: #78716c;">2018-2021</span></div>
                                                <div style="font-size: 8px; font-weight: 700; color: #b45309; margin-top: 2px;">StartupDigital</div>
                                            </div>
                                            <div style="display: flex; gap: 4px; flex-wrap: wrap;">
                                                <span style="background: #1c1917; color: #f59e0b; font-size: 7px; font-weight: 700; padding: 3px 8px; text-transform: uppercase;">Figma</span>
                                                <span style="background: #1c1917; color: #f59e0b; font-size: 7px; font-weight: 700; padding: 3px 8px; text-transform: uppercase;">UX Research</span>
                                                <span style="background: #1c1917; color: #f59e0b; font-size: 7px; font-weight: 700; padding: 3px 8px; text-transform: uppercase;">Prototyping</span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- ---- VISUAL PRO ---- --}}
                                    @elseif($template->slug === 'visual-pro')
                                    <div style="font-family: 'Inter', sans-serif;">
                                        <div style="padding: 20px 22px 14px;">
                                            <div style="display: flex; justify-content: space-between; align-items: flex-end;">
                                                <div>
                                                    <div style="font-size: 18px; font-weight: 800; color: #111827;">Camila Rojas Pérez</div>
                                                    <div style="font-size: 10px; color: #f97316; font-weight: 700; margin-top: 3px;">Diseñadora UX/UI Senior</div>
                                                </div>
                                                <div style="text-align: right; font-size: 8px; color: #6b7280; line-height: 1.8;">camila@email.com<br>+56 9 1234 5678</div>
                                            </div>
                                            <div style="height: 3px; margin-top: 10px; background: linear-gradient(90deg, #f97316, #fb923c, #fed7aa); border-radius: 9999px;"></div>
                                        </div>
                                        <div style="display: flex; min-height: 290px;">
                                            <div style="width: 33%; padding: 8px 12px 16px 16px; border-right: 1px solid #f3f4f6;">
                                                <div style="font-size: 8px; font-weight: 800; color: #f97316; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 12px;">Habilidades</div>
                                                <div style="margin-bottom: 8px;">
                                                    <div style="display: flex; justify-content: space-between; margin-bottom: 2px;"><span style="font-size: 8px; font-weight: 600; color: #374151;">Figma</span><span style="font-size: 7px; color: #9ca3af;">90%</span></div>
                                                    <div style="background: #f3f4f6; height: 5px; border-radius: 9999px;"><div style="background: linear-gradient(90deg, #f97316, #fb923c); height: 5px; border-radius: 9999px; width: 90%;"></div></div>
                                                </div>
                                                <div style="margin-bottom: 8px;">
                                                    <div style="display: flex; justify-content: space-between; margin-bottom: 2px;"><span style="font-size: 8px; font-weight: 600; color: #374151;">UX Research</span><span style="font-size: 7px; color: #9ca3af;">82%</span></div>
                                                    <div style="background: #f3f4f6; height: 5px; border-radius: 9999px;"><div style="background: linear-gradient(90deg, #f97316, #fb923c); height: 5px; border-radius: 9999px; width: 82%;"></div></div>
                                                </div>
                                                <div style="margin-bottom: 8px;">
                                                    <div style="display: flex; justify-content: space-between; margin-bottom: 2px;"><span style="font-size: 8px; font-weight: 600; color: #374151;">Wireframing</span><span style="font-size: 7px; color: #9ca3af;">74%</span></div>
                                                    <div style="background: #f3f4f6; height: 5px; border-radius: 9999px;"><div style="background: linear-gradient(90deg, #f97316, #fb923c); height: 5px; border-radius: 9999px; width: 74%;"></div></div>
                                                </div>
                                                <div style="margin-bottom: 8px;">
                                                    <div style="display: flex; justify-content: space-between; margin-bottom: 2px;"><span style="font-size: 8px; font-weight: 600; color: #374151;">Prototyping</span><span style="font-size: 7px; color: #9ca3af;">88%</span></div>
                                                    <div style="background: #f3f4f6; height: 5px; border-radius: 9999px;"><div style="background: linear-gradient(90deg, #f97316, #fb923c); height: 5px; border-radius: 9999px; width: 88%;"></div></div>
                                                </div>
                                                <div>
                                                    <div style="display: flex; justify-content: space-between; margin-bottom: 2px;"><span style="font-size: 8px; font-weight: 600; color: #374151;">Design Systems</span><span style="font-size: 7px; color: #9ca3af;">70%</span></div>
                                                    <div style="background: #f3f4f6; height: 5px; border-radius: 9999px;"><div style="background: linear-gradient(90deg, #f97316, #fb923c); height: 5px; border-radius: 9999px; width: 70%;"></div></div>
                                                </div>
                                            </div>
                                            <div style="flex: 1; padding: 8px 16px 16px 14px;">
                                                <div style="padding: 9px 12px; background: #fff7ed; border-left: 4px solid #f97316; margin-bottom: 12px;">
                                                    <div style="font-size: 8px; color: #374151; line-height: 1.6;">Diseñadora UX/UI con 6 años creando experiencias intuitivas para empresas líderes del sector tech.</div>
                                                </div>
                                                <div style="font-size: 8px; font-weight: 800; color: #f97316; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 10px;">Experiencia</div>
                                                <div style="display: flex; margin-bottom: 9px;">
                                                    <div style="width: 8px; height: 8px; background: #f97316; border-radius: 50%; margin: 3px 8px 0 0; flex-shrink: 0;"></div>
                                                    <div>
                                                        <div style="display: flex; justify-content: space-between;"><strong style="font-size: 9px; color: #111827;">Lead UX Designer</strong><span style="font-size: 7px; color: #9ca3af;">2021-Presente</span></div>
                                                        <div style="font-size: 8px; font-weight: 700; color: #f97316;">TechCorp Solutions</div>
                                                        <div style="font-size: 7px; color: #4b5563;">Rediseño app +40% engagement</div>
                                                    </div>
                                                </div>
                                                <div style="display: flex;">
                                                    <div style="width: 8px; height: 8px; background: #fed7aa; border: 2px solid #f97316; border-radius: 50%; margin: 3px 8px 0 0; flex-shrink: 0;"></div>
                                                    <div>
                                                        <div style="display: flex; justify-content: space-between;"><strong style="font-size: 9px; color: #111827;">UX Designer</strong><span style="font-size: 7px; color: #9ca3af;">2018-2021</span></div>
                                                        <div style="font-size: 8px; font-weight: 700; color: #f97316;">StartupDigital</div>
                                                        <div style="font-size: 7px; color: #4b5563;">Design system desde cero</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    @endif
                                </div>
                            </div>
                            {{-- ===== END MINI CV PREVIEW ===== --}}

                            {{-- Card Footer --}}
                            <div class="px-4 py-3 bg-white flex items-center justify-between gap-2">
                                <h3 class="font-semibold text-gray-900 text-sm truncate">{{ $template->name }}</h3>
                                @if($template->is_premium)
                                    <span class="text-xs px-2.5 py-0.5 rounded-full font-medium bg-amber-100 text-amber-700 flex-shrink-0 whitespace-nowrap">
                                        <i class="fas fa-crown text-xs mr-0.5"></i> Premium
                                    </span>
                                @else
                                    <span class="text-xs px-2.5 py-0.5 rounded-full font-medium bg-emerald-100 text-emerald-700 flex-shrink-0">
                                        Gratis
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Check badge --}}
                        <div class="absolute top-3 right-3 w-7 h-7 bg-blue-600 rounded-full items-center justify-center text-white shadow-lg text-xs hidden peer-checked:flex z-10">
                            <i class="fas fa-check"></i>
                        </div>
                    </label>
                    @endforeach
                </div>
            </div>

        </div>
    </form>
</div>

<script>
    const nameEl = document.getElementById('selected-template-name');
    const badgeEl = document.getElementById('selected-template-badge');

    document.querySelectorAll('[name="template_id"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            const label = this.closest('label');
            nameEl.textContent = label.dataset.templateName;
            const isPremium = label.dataset.templatePremium === 'true';
            badgeEl.innerHTML = isPremium
                ? '<span class="text-xs px-2 py-0.5 rounded-full font-medium bg-amber-100 text-amber-700"><i class="fas fa-crown text-xs mr-0.5"></i> Premium</span>'
                : '<span class="text-xs px-2 py-0.5 rounded-full font-medium bg-emerald-100 text-emerald-700">Gratis</span>';
        });
    });
</script>
@endsection
