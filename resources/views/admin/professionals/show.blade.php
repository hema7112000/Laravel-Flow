@extends('layouts.app')

@section('title', 'Professional Details')
@section('page-title', 'Professional: ' . $professional->user->name)

@section('content')
<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="text-center">
                <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-green-600 font-bold text-2xl">{{ substr($professional->user->name, 0, 1) }}</span>
                </div>
                <h2 class="text-xl font-semibold">{{ $professional->user->name }}</h2>
                <p class="text-gray-500">{{ $professional->user->email }}</p>
                <p class="text-sm text-gray-400 mt-1">{{ $professional->specialization ?? 'No specialization' }}</p>
            </div>
            
            <div class="mt-6 flex justify-center space-x-2">
                <span class="px-3 py-1 text-sm font-medium rounded-full
                    {{ $professional->kyc_status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $professional->kyc_status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                    {{ in_array($professional->kyc_status, ['pending', 'in_review']) ? 'bg-yellow-100 text-yellow-700' : '' }}">
                    KYC: {{ ucfirst($professional->kyc_status) }}
                </span>
                <span class="px-3 py-1 text-sm font-medium rounded-full
                    {{ $professional->bgv_status === 'cleared' ? 'bg-green-100 text-green-700' : '' }}
                    {{ $professional->bgv_status === 'flagged' ? 'bg-red-100 text-red-700' : '' }}
                    {{ in_array($professional->bgv_status, ['pending', 'in_progress']) ? 'bg-yellow-100 text-yellow-700' : '' }}">
                    BGV: {{ ucfirst($professional->bgv_status) }}
                </span>
            </div>
        </div>
        
        <div class="lg:col-span-2 bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">KYC Details</h3>
            <dl class="grid grid-cols-2 gap-4">
                <div>
                    <dt class="text-sm text-gray-500">Aadhaar Number</dt>
                    <dd class="mt-1 font-medium">{{ $professional->aadhaar_number ? '****' . substr($professional->aadhaar_number, -4) : 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Aadhaar Confidence</dt>
                    <dd class="mt-1 font-medium">{{ $professional->aadhaar_confidence ? $professional->aadhaar_confidence . '%' : 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Face Match Score</dt>
                    <dd class="mt-1 font-medium">{{ $professional->face_match_score ? $professional->face_match_score . '%' : 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Criminal Record</dt>
                    <dd class="mt-1">
                        <span class="px-2 py-1 text-xs font-medium rounded-full
                            {{ $professional->criminal_record_status === 'clear' ? 'bg-green-100 text-green-700' : '' }}
                            {{ $professional->criminal_record_status === 'flagged' ? 'bg-red-100 text-red-700' : '' }}
                            {{ $professional->criminal_record_status === 'not_checked' ? 'bg-gray-100 text-gray-700' : '' }}">
                            {{ ucfirst(str_replace('_', ' ', $professional->criminal_record_status)) }}
                        </span>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Approved At</dt>
                    <dd class="mt-1 font-medium">{{ $professional->kyc_approved_at?->format('M d, Y H:i') ?? 'N/A' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Approved By</dt>
                    <dd class="mt-1 font-medium">{{ $professional->approvedBy?->name ?? 'N/A' }}</dd>
                </div>
            </dl>
            
            @if($professional->kyc_status === 'pending' || $professional->kyc_status === 'in_review')
            <div class="mt-6 flex space-x-3">
                <form action="{{ route('admin.professionals.approve-kyc', $professional) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                        <i class="fas fa-check mr-2"></i> Approve KYC
                    </button>
                </form>
                <form action="{{ route('admin.professionals.reject-kyc', $professional) }}" method="POST" x-data>
                    @csrf
                    <input type="hidden" name="reason" value="KYC verification failed">
                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        <i class="fas fa-times mr-2"></i> Reject KYC
                    </button>
                </form>
            </div>
            @endif
        </div>
    </div>
    
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Recent Bookings</h3>
        <div class="space-y-3">
            @forelse($professional->bookings->take(10) as $booking)
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div>
                    <a href="{{ route('admin.bookings.show', $booking) }}" class="font-medium text-blue-600 hover:text-blue-800">
                        Booking #{{ $booking->id }}
                    </a>
                    <p class="text-sm text-gray-500">{{ $booking->serviceCategory->name }} - {{ $booking->customer?->user?->name ?? 'N/A' }}</p>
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
@endsection
