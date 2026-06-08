@extends('layouts.admin')
@section('title', 'Ticket #' . $ticket->id)
@section('page-title', 'Ticket #' . $ticket->id)
@section('page-description', $ticket->subject)

@section('content')

<div class="mb-4">
    <a href="{{ route('admin.tickets.index') }}" class="text-sm text-gray-500 hover:text-gray-700 flex items-center gap-1.5">
        <i class="fas fa-arrow-left text-xs"></i> Volver a tickets
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Conversation thread -->
    <div class="lg:col-span-2 space-y-4">

        <!-- Original message -->
        <div class="flex gap-3">
            <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                {{ strtoupper(substr($ticket->user->name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <div class="bg-white rounded-2xl rounded-tl-sm border border-gray-200 p-4">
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
            <div class="w-9 h-9 bg-gradient-to-br from-red-500 to-rose-600 rounded-xl flex items-center justify-center text-white flex-shrink-0">
                <i class="fas fa-bolt text-xs"></i>
            </div>
            <div class="flex-1">
                <div class="bg-primary-50 rounded-2xl rounded-tr-sm border border-primary-100 p-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-semibold text-primary-900 flex items-center gap-1.5">
                            <i class="fas fa-shield-halved text-xs text-primary-600"></i> Admin · {{ $reply->user->name }}
                        </span>
                        <span class="text-xs text-primary-400">{{ $reply->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <p class="text-sm text-primary-800 whitespace-pre-wrap">{{ $reply->message }}</p>
                </div>
            </div>
        </div>
        @else
        <div class="flex gap-3">
            <div class="w-9 h-9 bg-gradient-to-br from-primary-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                {{ strtoupper(substr($reply->user->name, 0, 1)) }}
            </div>
            <div class="flex-1">
                <div class="bg-white rounded-2xl rounded-tl-sm border border-gray-200 p-4">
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

        <!-- Reply form -->
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="text-sm font-semibold text-gray-700 mb-3">Responder al usuario</h3>

            @if($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 rounded-xl px-4 py-3 text-sm text-red-600">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('admin.tickets.reply', $ticket) }}">
                @csrf
                <textarea name="message" rows="5"
                          class="w-full px-4 py-3 rounded-xl border border-gray-200 bg-gray-50 text-sm focus:outline-none focus:ring-2 focus:ring-primary-400 focus:border-transparent transition resize-none mb-3"
                          placeholder="Escribe la respuesta para el usuario...">{{ old('message') }}</textarea>
                <div class="flex items-center gap-3 flex-wrap">
                    <button type="submit" name="status" value="answered"
                            class="flex items-center gap-2 bg-gradient-to-r from-primary-600 to-primary-700 text-white px-5 py-2.5 rounded-xl font-semibold hover:opacity-90 transition text-sm shadow-sm">
                        <i class="fas fa-reply"></i> Responder
                    </button>
                    <button type="submit" name="status" value="closed"
                            class="flex items-center gap-2 bg-gray-700 text-white px-5 py-2.5 rounded-xl font-semibold hover:bg-gray-800 transition text-sm shadow-sm">
                        <i class="fas fa-lock"></i> Responder y cerrar
                    </button>
                </div>
            </form>
        </div>

    </div>

    <!-- Sidebar: ticket info -->
    <div class="space-y-4">
        <!-- Ticket details -->
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Detalles del ticket</h3>
            <dl class="space-y-3 text-sm">
                <div>
                    <dt class="text-xs text-gray-500 font-medium">Estado</dt>
                    <dd class="mt-0.5">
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
                    </dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500 font-medium">Creado</dt>
                    <dd class="text-gray-700">{{ $ticket->created_at->format('d/m/Y H:i') }}</dd>
                </div>
                @if($ticket->last_reply_at)
                <div>
                    <dt class="text-xs text-gray-500 font-medium">Última respuesta</dt>
                    <dd class="text-gray-700">{{ $ticket->last_reply_at->format('d/m/Y H:i') }}</dd>
                </div>
                @endif
                <div>
                    <dt class="text-xs text-gray-500 font-medium">Mensajes</dt>
                    <dd class="text-gray-700">{{ $ticket->replies->count() + 1 }}</dd>
                </div>
            </dl>

            <!-- Change status alone -->
            <div class="mt-5 pt-4 border-t border-gray-100">
                <p class="text-xs font-medium text-gray-500 mb-2">Cambiar estado</p>
                <form method="POST" action="{{ route('admin.tickets.status', $ticket) }}" class="flex gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status" class="flex-1 border border-gray-300 rounded-lg text-xs px-2 py-1.5 focus:ring-primary-500 focus:border-primary-500">
                        <option value="open" {{ $ticket->status === 'open' ? 'selected' : '' }}>Abierto</option>
                        <option value="answered" {{ $ticket->status === 'answered' ? 'selected' : '' }}>Respondido</option>
                        <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>Cerrado</option>
                    </select>
                    <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                        OK
                    </button>
                </form>
            </div>
        </div>

        <!-- User info -->
        <div class="bg-white rounded-xl border border-gray-200 p-5">
            <h3 class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-4">Usuario</h3>
            <div class="flex items-center gap-3 mb-3">
                <div class="w-10 h-10 bg-gradient-to-br from-primary-500 to-blue-600 rounded-xl flex items-center justify-center text-white font-bold">
                    {{ strtoupper(substr($ticket->user->name, 0, 1)) }}
                </div>
                <div>
                    <p class="font-semibold text-gray-900 text-sm">{{ $ticket->user->name }}</p>
                    <p class="text-xs text-gray-400">{{ $ticket->user->email }}</p>
                </div>
            </div>
            <dl class="space-y-2 text-sm">
                <div>
                    <dt class="text-xs text-gray-500 font-medium">País</dt>
                    <dd class="text-gray-700">{{ $ticket->user->country ?? '—' }}</dd>
                </div>
                <div>
                    <dt class="text-xs text-gray-500 font-medium">Miembro desde</dt>
                    <dd class="text-gray-700">{{ $ticket->user->created_at->format('d/m/Y') }}</dd>
                </div>
            </dl>
        </div>
    </div>

</div>

@endsection
