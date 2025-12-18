@extends('layouts.app')

@section('title', 'Professionals')
@section('page-title', 'Professional Management')

@section('content')
<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-sm p-4">
        <form action="" method="GET" class="flex items-center gap-4">
            <select name="kyc_status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                <option value="">All KYC Status</option>
                <option value="pending" {{ request('kyc_status') === 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_review" {{ request('kyc_status') === 'in_review' ? 'selected' : '' }}>In Review</option>
                <option value="approved" {{ request('kyc_status') === 'approved' ? 'selected' : '' }}>Approved</option>
                <option value="rejected" {{ request('kyc_status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
            </select>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Filter</button>
            @if(request()->hasAny(['kyc_status']))
            <a href="{{ route('admin.professionals.index') }}" class="text-gray-500 hover:text-gray-700">Clear</a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-200 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-gray-800">All Professionals</h3>
            <div class="text-sm text-gray-500">Total: {{ $professionals->total() }}</div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Specialization</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">KYC Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">BGV Status</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Available</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($professionals as $professional)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-sm font-medium text-gray-900">#{{ $professional->id }}</td>
                        <td class="px-6 py-4 text-sm text-gray-900">{{ $professional->user->name }}</td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $professional->specialization ?? 'N/A' }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                {{ $professional->kyc_status === 'approved' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $professional->kyc_status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}
                                {{ in_array($professional->kyc_status, ['pending', 'in_review']) ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                {{ ucfirst(str_replace('_', ' ', $professional->kyc_status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 text-xs font-medium rounded-full
                                {{ $professional->bgv_status === 'cleared' ? 'bg-green-100 text-green-700' : '' }}
                                {{ $professional->bgv_status === 'flagged' ? 'bg-red-100 text-red-700' : '' }}
                                {{ in_array($professional->bgv_status, ['pending', 'in_progress']) ? 'bg-yellow-100 text-yellow-700' : '' }}">
                                {{ ucfirst(str_replace('_', ' ', $professional->bgv_status)) }}
                            </span>
                        </td>
                        <td class="px-6 py-4">
                            @if($professional->is_available)
                            <span class="text-green-600"><i class="fas fa-check-circle"></i></span>
                            @else
                            <span class="text-red-600"><i class="fas fa-times-circle"></i></span>
                            @endif
                        </td>
                        <td class="px-6 py-4 text-sm space-x-2">
                            <a href="{{ route('admin.professionals.show', $professional) }}" class="text-blue-600 hover:text-blue-800">View</a>
                            @if($professional->kyc_status === 'pending' || $professional->kyc_status === 'in_review')
                            <form action="{{ route('admin.professionals.approve-kyc', $professional) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-green-600 hover:text-green-800">Approve</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="px-6 py-12 text-center text-gray-500">No professionals found</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($professionals->hasPages())
        <div class="px-6 py-4 border-t">{{ $professionals->links() }}</div>
        @endif
    </div>
</div>
@endsection
