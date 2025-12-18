@extends('layouts.app')

@section('title', 'Payments')
@section('page-title', 'Payment History')

@section('content')
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Booking</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Customer</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Method</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($payments as $payment)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $payment->id }}</td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('admin.bookings.show', $payment->booking) }}" class="text-blue-600 hover:text-blue-800">#{{ $payment->booking_id }}</a>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $payment->customer?->user?->name ?? 'N/A' }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">₹{{ number_format($payment->amount, 2) }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $payment->payment_method ?? 'N/A' }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            {{ $payment->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $payment->status === 'failed' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $payment->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}">
                            {{ ucfirst($payment->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $payment->created_at->format('M d, Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">No payments found</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($payments->hasPages())
    <div class="px-6 py-4 border-t">{{ $payments->links() }}</div>
    @endif
</div>
@endsection
