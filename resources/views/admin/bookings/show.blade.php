@extends('layouts.app')

@section('title', 'Booking Details')
@section('page-title', 'Booking #' . $booking->id)

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Booking Details</h3>
                <dl class="grid grid-cols-2 gap-4">
                    <div>
                        <dt class="text-sm text-gray-500">Status</dt>
                        <dd class="mt-1">
                            <span class="px-3 py-1 text-sm font-medium rounded-full
                                {{ $booking->status === 'completed' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $booking->status === 'cancelled' ? 'bg-red-100 text-red-700' : '' }}
                                {{ !in_array($booking->status, ['completed', 'cancelled']) ? 'bg-blue-100 text-blue-700' : '' }}">
                                {{ ucfirst(str_replace('_', ' ', $booking->status)) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Service</dt>
                        <dd class="mt-1 font-medium">{{ $booking->serviceCategory->name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Amount</dt>
                        <dd class="mt-1 font-medium text-lg">₹{{ number_format($booking->amount ?? 0, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm text-gray-500">Scheduled At</dt>
                        <dd class="mt-1">{{ $booking->scheduled_at?->format('M d, Y H:i') ?? 'N/A' }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-sm text-gray-500">Address</dt>
                        <dd class="mt-1">{{ $booking->address ?? 'N/A' }}</dd>
                    </div>
                    <div class="col-span-2">
                        <dt class="text-sm text-gray-500">Notes</dt>
                        <dd class="mt-1">{{ $booking->notes ?? 'N/A' }}</dd>
                    </div>
                </dl>
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Booking Timeline</h3>
                <div class="relative">
                    @forelse($booking->timeline as $entry)
                    <div class="flex items-start mb-6 last:mb-0">
                        <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-circle text-blue-600 text-xs"></i>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium text-gray-800">{{ ucfirst(str_replace('_', ' ', $entry->status)) }}</p>
                            <p class="text-sm text-gray-500">{{ $entry->created_at->format('M d, Y H:i:s') }}</p>
                            @if($entry->notes)
                            <p class="text-sm text-gray-600 mt-1">{{ $entry->notes }}</p>
                            @endif
                            @if($entry->latitude && $entry->longitude)
                            <a href="https://maps.google.com/?q={{ $entry->latitude }},{{ $entry->longitude }}" target="_blank" class="text-sm text-blue-600 hover:text-blue-800 mt-1 inline-block">
                                <i class="fas fa-map-marker-alt mr-1"></i> View GPS Location
                            </a>
                            @endif
                        </div>
                    </div>
                    @empty
                    <p class="text-gray-500 text-center py-4">No timeline entries</p>
                    @endforelse
                </div>
            </div>
        </div>
        
        <div class="space-y-6">
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Customer</h3>
                @if($booking->customer?->user)
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-blue-600"></i>
                    </div>
                    <div>
                        <p class="font-medium">{{ $booking->customer->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $booking->customer->user->email }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.customers.show', $booking->customer) }}" class="text-blue-600 hover:text-blue-800 text-sm">View Profile</a>
                @else
                <p class="text-gray-500">No customer assigned</p>
                @endif
            </div>
            
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Professional</h3>
                @if($booking->professional?->user)
                <div class="flex items-center space-x-3 mb-4">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                        <i class="fas fa-user-tie text-green-600"></i>
                    </div>
                    <div>
                        <p class="font-medium">{{ $booking->professional->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $booking->professional->specialization ?? 'N/A' }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.professionals.show', $booking->professional) }}" class="text-blue-600 hover:text-blue-800 text-sm">View Profile</a>
                @else
                <p class="text-gray-500">No professional assigned</p>
                @endif
            </div>
            
            @if($booking->payment)
            <div class="bg-white rounded-xl shadow-sm p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Payment</h3>
                <dl class="space-y-2">
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Amount</dt>
                        <dd class="font-medium">₹{{ number_format($booking->payment->amount, 2) }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-gray-500">Status</dt>
                        <dd>
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                {{ $booking->payment->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700' }}">
                                {{ ucfirst($booking->payment->status) }}
                            </span>
                        </dd>
                    </div>
                </dl>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
