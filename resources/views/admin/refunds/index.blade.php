@extends('layouts.app')

@section('title', 'Refunds')
@section('page-title', 'Refund Approvals')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm p-4">
        <form action="" method="GET" class="flex items-center gap-4">
            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All Status</option>
                <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="approved" {{ request('status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                <option value="processed" {{ request('status') === 'processed' ? 'selected' : '' }}>Processed</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Filter</button>
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800">Refund Queue</h3>
            <p class="text-sm text-gray-500 mt-1">Team Leads can approve up to ₹5,000. Admins can approve any amount.</p>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Reason</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Requested</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($refunds as $refund)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $refund->id }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">
                            <a href="{{ route('admin.bookings.show', $refund->booking) }}" class="text-blue-600 hover:text-blue-800">
                                Booking #{{ $refund->booking_id }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-sm font-bold text-gray-900">₹{{ number_format($refund->amount, 2) }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ Str::limit($refund->reason, 40) }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                {{ $refund->status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $refund->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                                {{ $refund->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                {{ $refund->status === 'processed' ? 'bg-blue-100 text-blue-700' : '' }}">
                                {{ ucfirst($refund->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $refund->created_at->diffForHumans() }}</td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            @if($refund->status === 'pending' && $refund->canBeApprovedBy(auth()->user()))
                            <form action="{{ route('admin.refunds.approve', $refund) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-800">Approve</button>
                            </form>
                            <form action="{{ route('admin.refunds.reject', $refund) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-red-600 hover:text-red-800">Reject</button>
                            </form>
                            @elseif($refund->status === 'pending')
                            <span class="text-gray-400 text-xs">Requires higher approval</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">No refunds found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($refunds->hasPages())
        <div class="px-6 py-4 border-t">{{ $refunds->links() }}</div>
        @endif
    </div>
</div>
@endsection
