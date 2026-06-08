@extends('layouts.app')
@section('title', 'Vista Previa - ' . $cv->title)

@section('content')
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ $cv->title }}</h1>
            <p class="text-gray-500 text-sm">Vista previa del CV</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('cvs.edit', $cv) }}" class="bg-gray-100 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-200 transition">
                <i class="fas fa-edit mr-1"></i> Editar
            </a>
            <a href="{{ route('cvs.download', $cv) }}" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-700 transition">
                <i class="fas fa-download mr-1"></i> Descargar PDF
            </a>
        </div>
    </div>

    <div class="bg-white shadow-lg rounded-lg mx-auto" style="max-width: 794px;">
        @include('cvs.templates.' . $cv->template->slug, ['cv' => $cv])
    </div>
</div>
@endsection
