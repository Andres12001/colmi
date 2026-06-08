<?php

namespace App\Http\Controllers;

use App\Mail\NewTicketMail;
use App\Models\Ticket;
use App\Models\TicketReply;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class TicketController extends Controller
{
    public function index()
    {
        $tickets = auth()->user()->tickets()->with('latestReply')->latest()->paginate(10);
        return view('tickets.index', compact('tickets'));
    }

    public function create()
    {
        return view('tickets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'subject.required' => 'El asunto es obligatorio.',
            'subject.max'      => 'El asunto no puede superar 150 caracteres.',
            'message.required' => 'El mensaje es obligatorio.',
            'message.max'      => 'El mensaje no puede superar 5000 caracteres.',
        ]);

        $ticket = auth()->user()->tickets()->create([
            'subject' => $request->subject,
            'message' => $request->message,
            'status'  => 'open',
        ]);

        try {
            Mail::to('contacto@colmi.cl')->send(new NewTicketMail($ticket->load('user')));
        } catch (\Throwable $e) {
            // No bloquear al usuario si el correo falla
        }

        return redirect()->route('tickets.show', $ticket)->with('success', 'Ticket creado correctamente. Te responderemos pronto.');
    }

    public function show(Ticket $ticket)
    {
        abort_unless((int) $ticket->user_id === (int) auth()->id(), 403);

        $ticket->load('replies.user');

        return view('tickets.show', compact('ticket'));
    }

    public function reply(Request $request, Ticket $ticket)
    {
        abort_unless((int) $ticket->user_id === (int) auth()->id(), 403);
        abort_if($ticket->isClosed(), 403, 'Este ticket está cerrado.');

        $request->validate([
            'message' => ['required', 'string', 'max:5000'],
        ], [
            'message.required' => 'El mensaje es obligatorio.',
        ]);

        $ticket->replies()->create([
            'user_id'  => auth()->id(),
            'message'  => $request->message,
            'is_admin' => false,
        ]);

        $ticket->update(['status' => 'open', 'last_reply_at' => now()]);

        return back()->with('success', 'Respuesta enviada.');
    }
}
