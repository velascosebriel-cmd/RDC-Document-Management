<header class="bg-blue-900 text-white p-4 shadow-md flex justify-between items-center">
    <div class="flex items-center space-x-2">
        {{-- Toggle Button --}}
        <button 
            class="lg:hidden p-2 rounded hover:bg-blue-700 focus:outline-none" 
            @click="sidebarOpen = !sidebarOpen">
            ☰
        </button>
        <div class="flex flex-col leading-tight">
            <h1 class="text-xl font-bold">Document Management</h1>
            <h2 class="text-sm font-medium text-blue-200"> DEPDev Cordillera</h2>
        </div>
        
    </div>

    <nav class="hidden lg:flex space-x-4">

        <x-nav-link :href="route('about')" :active="request()->routeIs('about')">
            About
        </x-nav-link>
    </nav>
    
</header>