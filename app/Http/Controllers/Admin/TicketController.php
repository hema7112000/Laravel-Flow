<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\SupportTicket;
use App\Models\TicketResponse;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $query = SupportTicket::with(['user', 'assignedTo']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        $tickets = $query->latest()->paginate(20);
        return view('admin.tickets.index', compact('tickets'));
    }

    public function show(SupportTicket $ticket)
    {
        $ticket->load(['user', 'booking', 'assignedTo', 'responses.user']);
        $supportUsers = User::whereHas('roles', fn($q) => $q->whereIn('name', ['support-exec', 'team-lead', 'admin', 'super-admin']))->get();
        return view('admin.tickets.show', compact('ticket', 'supportUsers'));
    }

    public function assign(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'assigned_to' => 'required|exists:users,id',
        ]);

        $ticket->update([
            'assigned_to' => $validated['assigned_to'],
            'status' => 'in_progress',
        ]);

        $assignee = User::find($validated['assigned_to']);
        AuditLog::log('ticket_assigned', "Assigned ticket #{$ticket->id} to {$assignee->name}", $ticket);

        return back()->with('success', 'Ticket assigned successfully.');
    }

    public function respond(Request $request, SupportTicket $ticket)
    {
        $validated = $request->validate([
            'message' => 'required|string',
            'is_internal' => 'boolean',
            'status' => 'nullable|in:open,in_progress,waiting_response,resolved,closed',
        ]);

        TicketResponse::create([
            'support_ticket_id' => $ticket->id,
            'user_id' => auth()->id(),
            'message' => $validated['message'],
            'is_internal' => $request->boolean('is_internal'),
        ]);

        if ($request->filled('status')) {
            $ticket->update(['status' => $validated['status']]);
        }

        return back()->with('success', 'Response added successfully.');
    }
}
