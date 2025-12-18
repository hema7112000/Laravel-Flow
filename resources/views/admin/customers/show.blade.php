@extends('layouts.app')

@section('title', 'Customer Details')
@section('page-title', 'Customer: ' . $customer->user->name)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl shadow-sm p-6">
        <div class="text-center">
            <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span class="text-blue-600 font-bold text-2xl">{{ substr($customer->user->name, 0, 1) }}</span>
            </div>
            <h2 class="text-xl font-semibold">{{ $customer->user->name }}</h2>
            <p class="text-gray-500">{{ $customer->user->email }}</p>
        </div>
        <dl class="mt-6 space-y-3">
            <div class="flex justify-between">
                <dt class="text-gray-500">Phone</dt>
                <dd class="font-medium">{{ $customer->user->phone ?? 'N/A' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">City</dt>
                <dd class="font-medium">{{ $customer->city ?? 'N/A' }}</dd>
            </div>
            <div class="flex justify-between">
                <dt class="text-gray-500">Joined</dt>
                <dd class="font-medium">{{ $customer->created_at->format('M d, Y') }}</dd>
            </div>
        </dl>
    </div>
    
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Bookings</h3>
            <div class="space-y-3">
                @forelse($customer->bookings->take(10) as $booking)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div>
                        <p class="font-medium">Booking #{{ $booking->id }}</p>
                        <p class="text-sm text-gray-500">{{ $booking->serviceCategory->name }}</p>
                    </div>
                    <div class="text-right">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            {{ $booking->status === 'completed' ? 'bg-green-100 text-green-700' : 'bg-blue-100 text-blue-700' }}">
                            {{ ucfirst($booking->status) }}
                        </span>
                        <p class="text-sm text-gray-500 mt-1">{{ $booking->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No bookings yet</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
