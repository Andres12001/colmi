@extends('layouts.app')
@section('title', 'Ticket #' . $ticket->id)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="mb-6">
        <a href="{{ route('tickets.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1.5 mb-4">
            <i class="fas fa-arrow-left text-xs"></i> Volver a mis tickets
        </a>
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-gray-900">{{ $ticket->subject }}</h1>
                <p class="text-xs text-gray-400 mt-1">Ticket #{{ $ticket->id }} · Creado {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
            </div>
            @if($ticket->status === 'open')
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-semibold bg-yellow-100 text-yellow-700 flex-shrink-0">
                    <span class="w-2 h-2 rounded-full bg-yellow-500 inline-block"></span> Abierto
                </span>
            @elseif($ticket->status === 'answered')
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-semibold bg-green-100 text-green-700 flex-shrink-0">
                    <span class="w-2 h-2 rounded-full bg-green-500 inline-block"></span> Respondido
                </span>
            @else
                <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-sm font-semibold bg-gray-100 text-gray-600 flex-shrink-0">
                    <span class="w-2 h-2 rounded-full bg-gray-400 inline-block"></span> Cerrado
                </span>
            @endif
        </div>
    </div>

    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="mb-5 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3 text-sm font-medium">
        <i class="fas fa-check-circle text-green-500"></i>{{ session('success') }}
    </div>
    @endif

    <!-- Messages thread -->
    <div class="space-y-4 mb-6">

        <!-- Original message -->
        <div class="flex gap-3">
            <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                {{ strtoupper(substr($ticket->user->name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <div class="bg-white rounded-2xl rounded-tl-sm border border-gray-100 shadow-sm p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-semibold text-gray-900">{{ $ticket->user->name }}</span>
                        <span class="text-xs text-gray-400">{{ $ticket->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $ticket->message }}</p>
                </div>
            </div>
        </div>

        <!-- Replies -->
        @foreach($ticket->replies as $reply)
        @if($reply->is_admin)
        <div class="flex gap-3 flex-row-reverse">
            <div class="w-9 h-9 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                <i class="fas fa-bolt text-xs"></i>
            </div>
            <div class="flex-1">
                <div class="bg-blue-50 rounded-2xl rounded-tr-sm border border-blue-100 p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-semibold text-blue-900 flex items-center gap-1.5">
                            <i class="fas fa-shield-halved text-xs text-blue-600"></i> Soporte Colmi CV
                        </span>
                        <span class="text-xs text-blue-400">{{ $reply->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="text-sm text-blue-800 whitespace-pre-wrap">{{ $reply->message }}</p>
                </div>
            </div>
        </div>
        @else
        <div class="flex gap-3">
            <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                {{ strtoupper(substr($reply->user->name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <div class="bg-white rounded-2xl rounded-tl-sm border border-gray-100 shadow-sm p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-semibold text-gray-900">{{ $reply->user->name }}</span>
                        <span class="text-xs text-gray-400">{{ $reply->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $reply->message }}</p>
                </div>
            </div>
        </div>
        @endif
        @endforeach

    </div>

    <!-- Reply form -->
    @if(!$ticket->isClosed())
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-sm font-semibold text-gray-700 mb-3">Añadir respuesta</h3>

        @if($errors->any())
        <div class="mb-4 bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-sm text-red-600">
            {{ $errors->first() }}
        </div>
        @endif

        <form method="POST" action="{{ route('tickets.reply', $ticket) }}">
            @csrf
            <textarea name="message" rows="4"
                      class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-blue-400 focus:border-transparent transition resize-none mb-3"
                      placeholder="Escribe tu respuesta...">{{ old('message') }}</textarea>
            <button type="submit"
                    class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-6 py-2.5 rounded-xl font-semibold hover:opacity-90 transition shadow-lg shadow-blue-200/50 text-sm">
                <i class="fas fa-paper-plane"></i> Enviar respuesta
            </button>
        </form>
    </div>
    @else
    <div class="bg-gray-50 rounded-2xl border border-gray-200 p-4 text-center text-sm text-gray-500">
        <i class="fas fa-lock mr-2"></i>Este ticket está cerrado. Si necesitas más ayuda, abre un nuevo ticket.
    </div>
    @endif

</div>
@endsection
