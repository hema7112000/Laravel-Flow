@extends('layouts.app')

@section('title', 'Team Management')
@section('page-title', 'Team Management')

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Active Bookings</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($stats['active_bookings']) }}</p>
                </div>
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-calendar-check text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-yellow-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">KYC Pending</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($stats['kyc_pending']) }}</p>
                </div>
                <div class="w-12 h-12 bg-yellow-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-id-card text-yellow-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Professionals</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($stats['total_professionals']) }}</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-user-tie text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-purple-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Total Customers</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($stats['total_customers']) }}</p>
                </div>
                <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-users text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Pending KYC Approvals</h3>
                <a href="{{ route('admin.professionals.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">View All</a>
            </div>
            <div class="space-y-3">
                @forelse($pendingKyc as $professional)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-yellow-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-user text-yellow-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">{{ $professional->user->name }}</p>
                            <p class="text-sm text-gray-500">{{ $professional->specialization ?? 'Not specified' }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="px-2 py-1 text-xs font-medium rounded-full bg-yellow-100 text-yellow-700">
                            {{ ucfirst(str_replace('_', ' ', $professional->kyc_status)) }}
                        </span>
                        <p class="text-sm text-gray-500 mt-1">{{ $professional->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No pending KYC approvals</p>
                @endforelse
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">Pending Refunds</h3>
                <a href="{{ route('admin.refunds.index') }}" class="text-blue-600 hover:text-blue-800 text-sm">View All</a>
            </div>
            <div class="space-y-3">
                @forelse($pendingRefunds as $refund)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-red-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-undo text-red-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-800">Booking #{{ $refund->booking_id }}</p>
                            <p class="text-sm text-gray-500">{{ Str::limit($refund->reason, 30) }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="font-bold text-gray-800">₹{{ number_format($refund->amount, 2) }}</p>
                        <p class="text-sm text-gray-500 mt-1">{{ $refund->created_at->diffForHumans() }}</p>
                    </div>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No pending refunds</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
