{{-- Mobile Overlay --}}
<div 
    class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden" 
    x-show="sidebarOpen" 
    x-transition.opacity
    @click="sidebarOpen = false">
</div>

{{-- Sidebar --}}
<aside 
    class="fixed inset-y-0 left-0 w-64 bg-gray-800 text-white p-2 transform z-50 
           transition-transform duration-200 ease-in-out 
           lg:translate-x-0 lg:static lg:inset-0">

    <h2 class="text-base font-semibold mb-2">Menu</h2>
    <ul>
        <li class="mb-1" hidden>
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-nav-link>
        </li>

         <x-nav-link :href="route('meetings')" :active="request()->routeIs('meetings')">
            Meetings
        </x-nav-link>

        <li class="mb-1">
        <x-nav-link :href="route('participants')" :active="request()->routeIs('participants')">
        CAR RDC Members
        </x-nav-link>
        </li>

 
        <li class="mb-1" hidden>
            <x-nav-link href="#" :active="false">
                Administration
            </x-nav-link>
        </li>
    </ul>
</aside>