<header class="bg-white shadow-md fixed top-0 left-0 right-0 z-40">
    <div class="flex items-center justify-between px-6 py-4">
        <div class="flex items-center">
            <button id="sidebarToggle" class="text-gray-600 lg:hidden">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
            <h2 class="ml-4 text-xl font-semibold text-gray-800">Admin Panel</h2>
        </div>

        <div class="flex items-center space-x-4">
            <span class="text-gray-700">Welcome, {{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Logout</button>
            </form>
        </div>
    </div>
</header>