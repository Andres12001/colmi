@extends('layouts.app')
@section('title', 'Nuevo Ticket')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('tickets.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1.5 mb-4">
            <i class="fas fa-arrow-left text-xs"></i> Volver a mis tickets
        </a>
        <h1 class="text-3xl font-extrabold text-gray-900">Nuevo Ticket</h1>
        <p class="text-gray-500 mt-1">Descríbenos tu duda o problema y te responderemos pronto</p>
    </div>

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 sm:p-8">

        @if($errors->any())
        <div class="mb-5 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
            <ul class="text-sm text-red-600 space-y-1">
                @foreach($errors->all() as $error)
                <li class="flex items-start gap-2"><i class="fas fa-circle-exclamation mt-0.5 flex-shrink-0"></i>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form method="POST" action="{{ route('tickets.store') }}">
            @csrf

            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Asunto</label>
                <input type="text" name="subject" value="{{ old('subject') }}"
                       class="w-full px-4 py-3 rounded-xl border {{ $errors->has('subject') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }} text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition"
                       placeholder="Ej: Problema al descargar mi CV">
                @error('subject')
                <p class="text-xs text-red-600 mt-1.5 flex items-center gap-1"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-7">
                <label class="block text-sm font-semibold text-gray-700 mb-1.5">Mensaje</label>
                <textarea name="message" rows="6"
                          class="w-full px-4 py-3 rounded-xl border {{ $errors->has('message') ? 'border-red-400 bg-red-50' : 'border-gray-200 bg-gray-50' }} text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition resize-none"
                          placeholder="Describe detalladamente tu duda o problema...">{{ old('message') }}</textarea>
                @error('message')
                <p class="text-xs text-red-600 mt-1.5 flex items-center gap-1"><i class="fas fa-circle-exclamation"></i>{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3">
                <a href="{{ route('tickets.index') }}"
                   class="flex-1 sm:flex-none flex items-center justify-center border border-gray-200 text-gray-600 px-6 py-3 rounded-xl text-sm font-semibold hover:bg-gray-50 transition">
                    Cancelar
                </a>
                <button type="submit"
                        class="flex-1 sm:flex-none flex items-center justify-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-8 py-3 rounded-xl font-semibold hover:opacity-90 transition shadow-lg shadow-blue-200/50 text-sm">
                    <i class="fas fa-paper-plane"></i> Enviar ticket
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
