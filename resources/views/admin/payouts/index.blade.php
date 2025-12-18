@extends('layouts.app')

@section('title', 'Payouts')
@section('page-title', 'Payout History')

@section('content')
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Professional</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($payouts as $payout)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $payout->id }}</td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('admin.bookings.show', $payout->booking) }}" class="text-blue-600 hover:text-blue-800">#{{ $payout->booking_id }}</a>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $payout->professional?->user?->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">₹{{ number_format($payout->amount, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            {{ $payout->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $payout->status === 'failed' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $payout->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                            {{ ucfirst($payout->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $payout->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="px-6 py-12 text-center text-gray-500">No payouts found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($payouts->hasPages())
    <div class="px-6 py-4 border-t">{{ $payouts->links() }}</div>
    @endif
</div>
@endsection
