<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\TicketRepliedMail;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = Ticket::with(['user', 'latestReply'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('subject', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($q2) => $q2->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%"));
            });
        }

        $tickets = $query->paginate(20);

        $stats = [
            'total'    => Ticket::count(),
            'open'     => Ticket::where('status', 'open')->count(),
            'answered' => Ticket::where('status', 'answered')->count(),
            'closed'   => Ticket::where('status', 'closed')->count(),
        ];

        return view('admin.tickets.index', compact('tickets', 'stats'));
    }

    public function show(Ticket $ticket)
    {
        $ticket->load('replies.user', 'user');
        return view('admin.tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'message.required' => 'La respuesta es obligatoria.',
        ]);

        $reply = $ticket->replies()->create([
            'user_id'  => auth()->id(),
            'message'  => $request->message,
            'is_admin' => true,
        ]);

        $newStatus = $request->input('status', 'answered');
        $ticket->update(['status' => $newStatus, 'last_reply_at' => now()]);

        try {
            Mail::to($ticket->user->email)->send(new TicketRepliedMail($ticket->load('user'), $reply));
        } catch (\Throwable $e) {
            // No bloquear si el correo falla
        }

        return back()->with('success', 'Respuesta enviada correctamente.');
    }

    public function updateStatus(Request $request, Ticket $ticket)
    {
        $request->validate([
            'status' => ['required', 'in:open,answered,closed'],
        ]);

        $ticket->update(['status' => $request->status]);

        return back()->with('success', 'Estado del ticket actualizado.');
    }
}
