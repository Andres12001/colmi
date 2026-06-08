@extends('layouts.app')
@section('title', 'Mis Tickets')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-900">Mis Tickets</h1>
            <p class="text-gray-500 mt-1">Seguimiento de tus dudas y reportes</p>
        </div>
        <a href="{{ route('tickets.create') }}"
           class="flex items-center gap-2 bg-gradient-to-r from-blue-600 to-indigo-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:opacity-90 transition shadow-lg shadow-blue-200/50">
            <i class="fas fa-plus"></i> Nuevo ticket
        </a>
    </div>

    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl flex items-center gap-3">
        <i class="fas fa-check-circle text-green-500"></i>
        <span class="text-sm font-medium">{{ session('success') }}</span>
    </div>
    @endif

    @forelse($tickets as $ticket)
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 mb-4 hover:shadow-md transition">
        <div class="flex items-start justify-between gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2 mb-1">
                    @if($ticket->status === 'open')
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 inline-block"></span> Abierto
                        </span>
                    @elseif($ticket->status === 'answered')
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span> Respondido
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400 inline-block"></span> Cerrado
                        </span>
                    @endif
                    <span class="text-xs text-gray-400">#{{ $ticket->id }}</span>
                </div>
                <a href="{{ route('tickets.show', $ticket) }}"
                   class="text-base font-semibold text-gray-900 hover:text-blue-600 transition truncate block">
                    {{ $ticket->subject }}
                </a>
                <p class="text-xs text-gray-400 mt-0.5">
                    Creado {{ $ticket->created_at->diffForHumans() }}
                    @if($ticket->last_reply_at)
                        · Última respuesta {{ $ticket->last_reply_at->diffForHumans() }}
                    @endif
                </p>
            </div>
            <a href="{{ route('tickets.show', $ticket) }}"
               class="flex-shrink-0 text-gray-400 hover:text-blue-600 transition mt-1">
                <i class="fas fa-chevron-right"></i>
            </a>
        </div>
    </div>
    @empty
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-12 text-center">
        <div class="w-16 h-16 bg-blue-50 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <i class="fas fa-ticket text-blue-400 text-2xl"></i>
        </div>
        <h3 class="text-lg font-bold text-gray-900 mb-1">Sin tickets</h3>
        <p class="text-sm text-gray-500 mb-5">¿Tienes alguna duda o problema? Abre un ticket y te ayudaremos.</p>
        <a href="{{ route('tickets.create') }}"
           class="inline-flex items-center gap-2 bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition">
            <i class="fas fa-plus"></i> Abrir primer ticket
        </a>
    </div>
    @endforelse

    @if($tickets->hasPages())
        <div class="mt-4">{{ $tickets->links() }}</div>
    @endif

</div>
@endsection
