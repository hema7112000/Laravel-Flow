<header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-20">
    <div class="flex items-center justify-between px-6 py-3">
        <div class="flex items-center space-x-4">
            <h1 class="text-xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h1>
        </div>
        
        <div class="flex items-center space-x-4">
            <form action="{{ route('admin.toggle-context') }}" method="POST" class="flex items-center">
                @csrf
                <div class="flex items-center bg-gray-100 rounded-lg p-1">
                    <button type="submit" 
                            class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors {{ auth()->user()->context_mode === 'seeker' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:text-gray-800' }}">
                        <i class="fas fa-user mr-1"></i> Care Seeker
                    </button>
                    <button type="submit" 
                            class="px-3 py-1.5 rounded-md text-sm font-medium transition-colors {{ auth()->user()->context_mode === 'provider' ? 'bg-blue-600 text-white' : 'text-gray-600 hover:text-gray-800' }}">
                        <i class="fas fa-user-md mr-1"></i> Care Provider
                    </button>
                </div>
            </form>
            
            <button class="relative p-2 text-gray-600 hover:text-gray-800">
                <i class="fas fa-bell text-xl"></i>
                <span class="absolute top-0 right-0 bg-red-500 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center">3</span>
            </button>
            
            <div x-data="{ open: false }" class="relative">
                <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-gray-900">
                    <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-semibold">
                        {{ substr(auth()->user()->name, 0, 1) }}
                    </div>
                    <span class="font-medium">{{ auth()->user()->name }}</span>
                    <i class="fas fa-chevron-down text-sm"></i>
                </button>
                
                <div x-show="open" @click.away="open = false" x-cloak
                     class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 py-2">
                    <div class="px-4 py-2 border-b border-gray-100">
                        <p class="text-sm font-medium text-gray-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-500">{{ auth()->user()->email }}</p>
                        <p class="text-xs text-blue-600 mt-1">{{ auth()->user()->roles->first()?->name ?? 'User' }}</p>
                    </div>
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-user mr-2"></i> Profile
                    </a>
                    <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                        <i class="fas fa-cog mr-2"></i> Settings
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="border-t border-gray-100 mt-2">
                        @csrf
                        <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</header>
