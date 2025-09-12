<nav class="fixed z-50 w-full bg-white border-b border-gray-200">
    <div class="px-3 py-3 lg:px-5 lg:pl-3">
        <div class="flex items-center justify-between">
            <!-- Bagian kiri: Dashboard Admin -->
            <div class="flex items-center">
                <span class="text-xl font-semibold whitespace-nowrap">Dashboard Admin</span>
            </div>

            <!-- Bagian tengah: Search form -->
            <div class="flex-1 max-w-md mx-4">
                <form action="#" method="GET">
                    <label for="topbar-search" class="sr-only">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                            <svg class="w-5 h-5 text-gray-500" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd"></path>
                            </svg>
                        </div>
                        <input type="text" name="search" id="topbar-search" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2.5" placeholder="Search">
                    </div>
                </form>
            </div>

            <!-- Bagian kanan: Logo dan dark mode toggle -->
            <div class="flex items-center space-x-4">
                <a href="{{ url('/') }}" class="flex items-center">
                    <img src="{{ asset('static/images/logo.svg')}}" class="h-8" alt="FlowBite Logo" />
                </a>
                
                <button id="theme-toggle" data-tooltip-target="tooltip-toggle" type="button" class="text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-4 focus:ring-gray-200 rounded-lg text-sm p-2.5">
                    <svg id="theme-toggle-dark-icon" class="hidden w-5 h-5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
