@extends('layouts.admin')
@section('title', 'Tickets de Soporte')
@section('page-title', 'Tickets de Soporte')
@section('page-description', 'Gestiona las dudas y reportes de los usuarios')

@section('content')

<!-- Stats -->
<div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-ticket text-blue-600"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $stats['total'] }}</p>
            <p class="text-xs text-gray-500">Total</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-circle-dot text-yellow-600"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $stats['open'] }}</p>
            <p class="text-xs text-gray-500">Abiertos</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-check-circle text-green-600"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $stats['answered'] }}</p>
            <p class="text-xs text-gray-500">Respondidos</p>
        </div>
    </div>
    <div class="bg-white rounded-xl border border-gray-200 p-4 flex items-center gap-3">
        <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
            <i class="fas fa-lock text-gray-500"></i>
        </div>
        <div>
            <p class="text-lg font-bold text-gray-900">{{ $stats['closed'] }}</p>
            <p class="text-xs text-gray-500">Cerrados</p>
        </div>
    </div>
</div>

<!-- Filters + Table -->
<div class="bg-white rounded-xl border border-gray-200">
    <div class="px-5 py-4 border-b border-gray-100">
        <form method="GET" action="{{ route('admin.tickets.index') }}" class="flex gap-3 flex-wrap">
            <div class="flex-1 min-w-48 relative">
                <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400 text-sm"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Buscar por asunto o usuario..."
                       class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg text-sm focus:ring-primary-500 focus:border-primary-500">
            </div>
            <select name="status" class="border border-gray-300 rounded-lg text-sm px-3 py-2 focus:ring-primary-500 focus:border-primary-500">
                <option value="">Todos los estados</option>
                <option value="open" {{ request('status') === 'open' ? 'selected' : '' }}>Abiertos</option>
                <option value="answered" {{ request('status') === 'answered' ? 'selected' : '' }}>Respondidos</option>
                <option value="closed" {{ request('status') === 'closed' ? 'selected' : '' }}>Cerrados</option>
            </select>
            <button type="submit" class="bg-primary-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-primary-700 transition">
                Filtrar
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.tickets.index') }}" class="border border-gray-300 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-50 transition">
                    Limpiar
                </a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-50 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-5 py-3 font-semibold">#</th>
                    <th class="px-5 py-3 font-semibold">Usuario</th>
                    <th class="px-5 py-3 font-semibold">Asunto</th>
                    <th class="px-5 py-3 font-semibold">Estado</th>
                    <th class="px-5 py-3 font-semibold">Creado</th>
                    <th class="px-5 py-3 font-semibold">Acción</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($tickets as $ticket)
                <tr class="hover:bg-gray-50 transition {{ $ticket->status === 'open' ? 'bg-yellow-50/30' : '' }}">
                    <td class="px-5 py-3 text-gray-500 font-mono text-xs">{{ $ticket->id }}</td>
                    <td class="px-5 py-3">
                        <div>
                            <p class="font-semibold text-gray-900">{{ $ticket->user->name }}</p>
                            <p class="text-xs text-gray-400">{{ $ticket->user->email }}</p>
                        </div>
                    </td>
                    <td class="px-5 py-3">
                        <p class="font-medium text-gray-900">{{ Str::limit($ticket->subject, 50) }}</p>
                        @if($ticket->last_reply_at)
                        <p class="text-xs text-gray-400">Última respuesta {{ $ticket->last_reply_at->diffForHumans() }}</p>
                        @endif
                    </td>
                    <td class="px-5 py-3">
                        @if($ticket->status === 'open')
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 inline-block"></span> Abierto
                            </span>
                        @elseif($ticket->status === 'answered')
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 inline-block"></span> Respondido
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-600">
                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400 inline-block"></span> Cerrado
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-xs text-gray-500">{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-5 py-3">
                        <a href="{{ route('admin.tickets.show', $ticket) }}"
                           class="text-xs text-primary-600 hover:text-primary-800 font-medium">
                            Ver / Responder
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center text-gray-400">
                        <i class="fas fa-ticket text-3xl mb-2"></i>
                        <p>No hay tickets.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($tickets->hasPages())
        <div class="border-t border-gray-100 px-5 py-4">
            {{ $tickets->withQueryString()->links() }}
        </div>
    @endif
</div>

@endsection
