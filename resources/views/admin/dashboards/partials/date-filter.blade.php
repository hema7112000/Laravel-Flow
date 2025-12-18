<div class="bg-white rounded-xl shadow-sm p-4 flex flex-wrap items-center gap-4">
    <span class="text-gray-600 font-medium">Date Range:</span>
    <div class="flex flex-wrap gap-2">
        <a href="?range=today" 
           class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('range', 'today') === 'today' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Today
        </a>
        <a href="?range=yesterday" 
           class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('range') === 'yesterday' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            Yesterday
        </a>
        <a href="?range=week" 
           class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('range') === 'week' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            This Week
        </a>
        <a href="?range=month" 
           class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('range') === 'month' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            This Month
        </a>
        <a href="?range=year" 
           class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request('range') === 'year' ? 'bg-blue-600 text-white' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
            This Year
        </a>
    </div>
    
    <form action="" method="GET" class="flex items-center gap-2 ml-auto">
        <input type="hidden" name="range" value="custom">
        <input type="date" name="start_date" value="{{ request('start_date', now()->format('Y-m-d')) }}" 
               class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
        <span class="text-gray-400">to</span>
        <input type="date" name="end_date" value="{{ request('end_date', now()->format('Y-m-d')) }}" 
               class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-blue-500">
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
            Apply
        </button>
    </form>
</div>
