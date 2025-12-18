<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Professional;
use Illuminate\Http\Request;

class ProfessionalController extends Controller
{
    public function index(Request $request)
    {
        $query = Professional::with('user');

        if ($request->filled('kyc_status')) {
            $query->where('kyc_status', $request->kyc_status);
        }

        $professionals = $query->latest()->paginate(20);
        return view('admin.professionals.index', compact('professionals'));
    }

    public function show(Professional $professional)
    {
        $professional->load(['user', 'bookings.customer.user', 'bookings.serviceCategory', 'approvedBy']);
        return view('admin.professionals.show', compact('professional'));
    }

    public function approveKyc(Professional $professional)
    {
        $professional->update([
            'kyc_status' => 'approved',
            'kyc_approved_at' => now(),
            'kyc_approved_by' => auth()->id(),
        ]);

        AuditLog::log('kyc_approved', "Approved KYC for {$professional->user->name}", $professional);

        return back()->with('success', 'KYC approved successfully.');
    }

    public function rejectKyc(Request $request, Professional $professional)
    {
        $professional->update([
            'kyc_status' => 'rejected',
        ]);

        AuditLog::log('kyc_rejected', "Rejected KYC for {$professional->user->name}: {$request->reason}", $professional);

        return back()->with('success', 'KYC rejected.');
    }
}
