@extends('layouts.app')

@section('title', 'System Overview')
@section('page-title', 'System Overview')

@section('content')
<div class="space-y-6">
    @include('admin.dashboards.partials.date-filter')
    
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
        
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">SLA Breaches</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">{{ number_format($stats['sla_breaches']) }}</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm font-medium">Revenue Today</p>
                    <p class="text-3xl font-bold text-gray-800 mt-1">₹{{ number_format($stats['revenue_today'], 2) }}</p>
                    <p class="text-xs text-gray-400 mt-1">
                        Yesterday: ₹{{ number_format($stats['revenue_yesterday'], 2) }}
                    </p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                    <i class="fas fa-rupee-sign text-green-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Revenue Trend</h3>
            <canvas id="revenueChart" height="200"></canvas>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Booking Status</h3>
            <canvas id="bookingStatusChart" height="200"></canvas>
        </div>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-2">
                <p class="text-gray-500 text-sm">Total Customers</p>
                <i class="fas fa-users text-gray-400"></i>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_customers']) }}</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-2">
                <p class="text-gray-500 text-sm">Total Professionals</p>
                <i class="fas fa-user-tie text-gray-400"></i>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_professionals']) }}</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-2">
                <p class="text-gray-500 text-sm">Total Bookings ({{ $dateRange['label'] }})</p>
                <i class="fas fa-calendar text-gray-400"></i>
            </div>
            <p class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_bookings']) }}</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-2">
                <p class="text-gray-500 text-sm">Revenue ({{ $dateRange['label'] }})</p>
                <i class="fas fa-chart-line text-gray-400"></i>
            </div>
            <p class="text-2xl font-bold text-gray-800">₹{{ number_format($stats['revenue_range'], 2) }}</p>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    new Chart(document.getElementById('revenueChart'), {
        type: 'line',
        data: {
            labels: @json($chartData['revenue']['labels']),
            datasets: [{
                label: 'Revenue',
                data: @json($chartData['revenue']['data']),
                borderColor: 'rgb(59, 130, 246)',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true } }
        }
    });
    
    new Chart(document.getElementById('bookingStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Completed', 'Cancelled', 'Active'],
            datasets: [{
                data: [
                    {{ $chartData['bookings_by_status']['completed'] }},
                    {{ $chartData['bookings_by_status']['cancelled'] }},
                    {{ $chartData['bookings_by_status']['active'] }}
                ],
                backgroundColor: ['#22c55e', '#ef4444', '#3b82f6']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'bottom' } }
        }
    });
});
</script>
@endsection
