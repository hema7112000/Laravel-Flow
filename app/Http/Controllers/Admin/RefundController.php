<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Refund;
use Illuminate\Http\Request;

class RefundController extends Controller
{
    public function index(Request $request)
    {
        $query = Refund::with(['booking', 'payment', 'approver']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $refunds = $query->latest()->paginate(20);
        return view('admin.refunds.index', compact('refunds'));
    }

    public function show(Refund $refund)
    {
        $refund->load(['booking.customer.user', 'payment', 'approver']);
        return view('admin.refunds.show', compact('refund'));
    }

    public function approve(Refund $refund)
    {
        $user = auth()->user();

        if (!$refund->canBeApprovedBy($user)) {
            return back()->with('error', 'You do not have permission to approve this refund amount.');
        }

        $refund->update([
            'status' => 'approved',
            'approved_by' => $user->id,
            'approved_at' => now(),
        ]);

        AuditLog::log('refund_approved', "Approved refund of ₹{$refund->amount} for booking #{$refund->booking_id}", $refund);

        return back()->with('success', 'Refund approved successfully.');
    }

    public function reject(Request $request, Refund $refund)
    {
        $refund->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        AuditLog::log('refund_rejected', "Rejected refund for booking #{$refund->booking_id}: {$request->reason}", $refund);

        return back()->with('success', 'Refund rejected.');
    }
}
