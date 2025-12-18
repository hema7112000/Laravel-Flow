<aside class="fixed left-0 top-0 h-full bg-gray-900 text-white transition-all duration-300 z-30"
       :class="sidebarOpen ? 'w-64' : 'w-16'">
    <div class="flex items-center justify-between p-4 border-b border-gray-700">
        <span class="text-xl font-bold" x-show="sidebarOpen">CareOff</span>
        <button @click="sidebarOpen = !sidebarOpen" class="text-gray-400 hover:text-white">
            <i class="fas" :class="sidebarOpen ? 'fa-chevron-left' : 'fa-chevron-right'"></i>
        </button>
    </div>
    
    <nav class="mt-4 px-2">
        @php $user = auth()->user(); @endphp
        
        <div class="mb-4">
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase" x-show="sidebarOpen">Dashboard</p>
            <a href="{{ route('admin.dashboard') }}" 
               class="flex items-center px-3 py-2 mt-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.system-overview') || request()->routeIs('admin.ops-dashboard') || request()->routeIs('admin.team-management') || request()->routeIs('admin.ticket-queue') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-home w-6"></i>
                <span class="ml-3" x-show="sidebarOpen">Dashboard</span>
            </a>
        </div>
        
        @if($user->hasAnyPermission(['view users', 'view customers', 'view professionals']))
        <div class="mb-4">
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase" x-show="sidebarOpen">User Management</p>
            @can('view customers')
            <a href="{{ route('admin.customers.index') }}" 
               class="flex items-center px-3 py-2 mt-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.customers.*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-users w-6"></i>
                <span class="ml-3" x-show="sidebarOpen">Customers</span>
            </a>
            @endcan
            @can('view professionals')
            <a href="{{ route('admin.professionals.index') }}" 
               class="flex items-center px-3 py-2 mt-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.professionals.*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-user-tie w-6"></i>
                <span class="ml-3" x-show="sidebarOpen">Professionals</span>
                @php $kycPending = \App\Models\Professional::whereIn('kyc_status', ['pending', 'in_review'])->count(); @endphp
                @if($kycPending > 0)
                <span class="ml-auto bg-yellow-500 text-xs px-2 py-0.5 rounded-full" x-show="sidebarOpen">{{ $kycPending }}</span>
                @endif
            </a>
            @endcan
        </div>
        @endif
        
        @if($user->hasAnyPermission(['view bookings']))
        <div class="mb-4">
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase" x-show="sidebarOpen">Operations</p>
            <a href="{{ route('admin.bookings.index') }}" 
               class="flex items-center px-3 py-2 mt-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.bookings.*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-calendar-check w-6"></i>
                <span class="ml-3" x-show="sidebarOpen">Bookings</span>
            </a>
            <a href="{{ route('admin.service-categories.index') }}" 
               class="flex items-center px-3 py-2 mt-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.service-categories.*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-tags w-6"></i>
                <span class="ml-3" x-show="sidebarOpen">Service Categories</span>
            </a>
        </div>
        @endif
        
        @if($user->hasAnyPermission(['view payments', 'view payouts', 'process refunds']))
        <div class="mb-4">
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase" x-show="sidebarOpen">Financials</p>
            @can('view payments')
            <a href="{{ route('admin.payments.index') }}" 
               class="flex items-center px-3 py-2 mt-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.payments.*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-credit-card w-6"></i>
                <span class="ml-3" x-show="sidebarOpen">Payments</span>
            </a>
            @endcan
            @can('view payouts')
            <a href="{{ route('admin.payouts.index') }}" 
               class="flex items-center px-3 py-2 mt-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.payouts.*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-money-bill-wave w-6"></i>
                <span class="ml-3" x-show="sidebarOpen">Payouts</span>
            </a>
            @endcan
            @can('process refunds')
            <a href="{{ route('admin.refunds.index') }}" 
               class="flex items-center px-3 py-2 mt-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.refunds.*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-undo w-6"></i>
                <span class="ml-3" x-show="sidebarOpen">Refunds</span>
                @php $pendingRefunds = \App\Models\Refund::where('status', 'pending')->count(); @endphp
                @if($pendingRefunds > 0)
                <span class="ml-auto bg-red-500 text-xs px-2 py-0.5 rounded-full" x-show="sidebarOpen">{{ $pendingRefunds }}</span>
                @endif
            </a>
            @endcan
        </div>
        @endif
        
        @if($user->hasAnyPermission(['view tickets', 'view audit logs']))
        <div class="mb-4">
            <p class="px-3 text-xs font-semibold text-gray-400 uppercase" x-show="sidebarOpen">Governance</p>
            @can('view tickets')
            <a href="{{ route('admin.tickets.index') }}" 
               class="flex items-center px-3 py-2 mt-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.tickets.*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-ticket-alt w-6"></i>
                <span class="ml-3" x-show="sidebarOpen">Support Tickets</span>
            </a>
            @endcan
            @can('view audit logs')
            <a href="{{ route('admin.audit-logs.index') }}" 
               class="flex items-center px-3 py-2 mt-2 rounded-lg text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.audit-logs.*') ? 'bg-gray-700 text-white' : '' }}">
                <i class="fas fa-history w-6"></i>
                <span class="ml-3" x-show="sidebarOpen">Audit Logs</span>
            </a>
            @endcan
        </div>
        @endif
    </nav>
</aside>
