@extends('layouts.app')

@section('title', 'Ticket Details')
@section('page-title', 'Ticket #' . $ticket->id)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-start justify-between mb-4">
                <div>
                    <h2 class="text-xl font-semibold text-gray-800">{{ $ticket->subject }}</h2>
                    <p class="text-sm text-gray-500 mt-1">Created {{ $ticket->created_at->format('M d, Y H:i') }}</p>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="px-3 py-1 text-sm font-medium rounded-full
                        {{ $ticket->priority === 'urgent' ? 'bg-red-100 text-red-700' : '' }}
                        {{ $ticket->priority === 'high' ? 'bg-orange-100 text-orange-700' : '' }}
                        {{ $ticket->priority === 'medium' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $ticket->priority === 'low' ? 'bg-gray-100 text-gray-700' : '' }}">
                        {{ ucfirst($ticket->priority) }}
                    </span>
                    <span class="px-3 py-1 text-sm font-medium rounded-full
                        {{ $ticket->status === 'open' ? 'bg-blue-100 text-blue-700' : '' }}
                        {{ $ticket->status === 'in_progress' ? 'bg-yellow-100 text-yellow-700' : '' }}
                        {{ $ticket->status === 'resolved' ? 'bg-green-100 text-green-700' : '' }}">
                        {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                    </span>
                </div>
            </div>
            <div class="prose max-w-none">
                <p class="text-gray-700">{{ $ticket->description }}</p>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Responses</h3>
            <div class="space-y-4">
                @forelse($ticket->responses as $response)
                <div class="p-4 rounded-lg {{ $response->is_internal ? 'bg-yellow-50 border border-yellow-200' : 'bg-gray-50' }}">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center space-x-2">
                            <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                <span class="text-blue-600 font-medium text-sm">{{ substr($response->user->name, 0, 1) }}</span>
                            </div>
                            <span class="font-medium text-gray-800">{{ $response->user->name }}</span>
                            @if($response->is_internal)
                            <span class="px-2 py-0.5 text-xs bg-yellow-200 text-yellow-800 rounded">Internal</span>
                            @endif
                        </div>
                        <span class="text-sm text-gray-500">{{ $response->created_at->format('M d, Y H:i') }}</span>
                    </div>
                    <p class="text-gray-700">{{ $response->message }}</p>
                </div>
                @empty
                <p class="text-gray-500 text-center py-4">No responses yet</p>
                @endforelse
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Add Response</h3>
            <form action="{{ route('admin.tickets.respond', $ticket) }}" method="POST">
                @csrf
                <div class="space-y-4">
                    <textarea name="message" rows="4" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500" placeholder="Type your response..."></textarea>
                    <div class="flex items-center justify-between">
                        <label class="flex items-center">
                            <input type="checkbox" name="is_internal" value="1" class="w-4 h-4 text-yellow-600 border-gray-300 rounded">
                            <span class="ml-2 text-sm text-gray-600">Internal note (not visible to user)</span>
                        </label>
                        <div class="flex items-center space-x-4">
                            <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                <option value="">Keep Status</option>
                                <option value="in_progress">In Progress</option>
                                <option value="waiting_response">Waiting Response</option>
                                <option value="resolved">Resolved</option>
                                <option value="closed">Closed</option>
                            </select>
                            <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Send</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <div class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">User</h3>
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                    <span class="text-blue-600 font-bold">{{ substr($ticket->user->name, 0, 1) }}</span>
                </div>
                <div>
                    <p class="font-medium">{{ $ticket->user->name }}</p>
                    <p class="text-sm text-gray-500">{{ $ticket->user->email }}</p>
                </div>
            </div>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Assign Ticket</h3>
            <form action="{{ route('admin.tickets.assign', $ticket) }}" method="POST">
                @csrf
                <select name="assigned_to" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 mb-4">
                    <option value="">Select assignee</option>
                    @foreach($supportUsers as $user)
                    <option value="{{ $user->id }}" {{ $ticket->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Assign</button>
            </form>
        </div>
        
        @if($ticket->booking)
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Related Booking</h3>
            <a href="{{ route('admin.bookings.show', $ticket->booking) }}" class="text-blue-600 hover:text-blue-800">
                Booking #{{ $ticket->booking_id }}
            </a>
        </div>
        @endif
    </div>
</div>
@endsection
