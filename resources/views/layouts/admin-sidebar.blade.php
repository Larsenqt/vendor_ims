<!-- Admin & Staff Sidebar Navigation -->
<div id="adminSidebarWrapper" x-data="{ mobileOpen: false }">

    <!-- Sidebar Overlay (Mobile) -->
    <div x-show="mobileOpen" 
         @click="mobileOpen = false"
         class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm lg:hidden z-40"
         x-transition:enter="transition-opacity ease-linear duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-300"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         x-cloak>
    </div>

    <!-- Tab Arrow Trigger (MENEMPEL di sisi kanan sidebar) -->
    <div class="lg:hidden fixed z-[60] transition-all duration-300"
         :class="mobileOpen ? 'left-64' : 'left-0'"
         style="top: 50%; transform: translateY(-50%);">
        <button @click="mobileOpen = !mobileOpen"
                class="flex items-center justify-center w-6 h-16 bg-gradient-to-b from-red-600 to-red-700 text-white shadow-lg rounded-r-xl">
            <svg class="w-4 h-4 transition-transform duration-300"
                 :class="{'rotate-180': mobileOpen}"
                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>
    </div>

    <nav class="fixed inset-y-0 left-0 z-50 w-64 bg-gradient-to-b from-gray-900 via-black to-gray-900 shadow-2xl transform transition-transform duration-300 ease-in-out lg:translate-x-0"
        :class="{
            '-translate-x-full': !mobileOpen,
            'translate-x-0': mobileOpen
        }">
        
        <!-- Sidebar Content -->
        <div class="relative flex flex-col h-full overflow-y-auto scrollbar-none">
            
            <!-- Logo & Brand -->
            <div class="px-6 py-8 border-b border-red-800/30">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                    <div class="flex-shrink-0 w-10 h-10 rounded-lg overflow-hidden shadow-lg bg-white">
                        <img src="{{ asset('images/iconims.png') }}" 
                            alt="Logo INKA Multi Solusi" 
                            class="w-full h-full object-contain p-1">
                    </div>
                    <div class="flex flex-col">
                        <span class="text-white font-bold text-xl tracking-tight">
                            INKA<span class="text-red-500">MULTI SOLUSI</span>
                        </span>
                        <span class="text-xs text-gray-400 -mt-1">{{ ucfirst(auth()->user()->role) }} Panel</span>
                    </div>
                </a>
            </div>

            <!-- User Profile Summary -->
            <div class="px-6 py-5 border-b border-red-800/30 bg-gradient-to-r from-red-900/20 to-transparent">
                <div class="flex items-center space-x-3">
                    <div class="flex-shrink-0 w-12 h-12 bg-gradient-to-br from-red-500 to-red-700 rounded-full flex items-center justify-center ring-2 ring-red-400/50">
                        <span class="text-white font-bold text-lg">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-white truncate">
                            {{ Auth::user()->name }}
                        </p>
                        <p class="text-xs text-gray-400 truncate mt-0.5">
                            {{ ucfirst(Auth::user()->role) }}
                        </p>
                        <span class="inline-flex items-center px-2 py-0.5 mt-1 rounded-full text-xs font-medium bg-red-500/20 text-red-400 border border-red-500/30">
                            <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1.5 animate-pulse"></span>
                            Online
                        </span>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <div class="flex-1 px-4 py-6 space-y-1">
                <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Main Menu
                </p>

                <x-sidebar-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="dashboard">
                    Dashboard
                </x-sidebar-link>

                @if(auth()->user()->role === 'staff')
                    <div class="mt-6">
                        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Staff Management
                        </p>
                    </div>

                    <x-sidebar-link :href="route('staff.vendors.index')" 
                                   :active="request()->routeIs('staff.vendors.*')" 
                                   icon="vendor">
                        Vendor Verification
                        @php $pendingVendors = \App\Models\Vendor::where('status_verifikasi', 'pending')->count(); @endphp
                        @if($pendingVendors > 0)
                            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $pendingVendors }}</span>
                        @endif
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('staff.invitations.index')" 
                                :active="request()->routeIs('staff.invitations.*')" 
                                icon="invitation">
                        Invitations
                        @php $pendingInvitations = \App\Models\VendorInvitation::where('status', 'pending')->count(); @endphp
                        @if($pendingInvitations > 0)
                            <span class="ml-auto bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $pendingInvitations }}</span>
                        @endif
                    </x-sidebar-link>

                    <x-sidebar-link :href="route('staff.cooperation.index')" 
                                   :active="request()->routeIs('staff.cooperation.*')" 
                                   icon="cooperation">
                        Partnership Requests
                        @php $pendingRequests = \App\Models\CooperationRequest::where('status', 'pending')->count(); @endphp
                        @if($pendingRequests > 0)
                            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full">{{ $pendingRequests }}</span>
                        @endif
                    </x-sidebar-link>
                @endif

                @if(auth()->user()->role === 'admin')
                    <div class="mt-6">
                        <p class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Admin Controls
                        </p>
                    </div>

                    <div x-data="{ userMenuOpen: {{ request()->routeIs('admin.users.*') || request()->routeIs('admin.roles.*') ? 'true' : 'false' }} }" class="space-y-1">
                        <button @click="userMenuOpen = !userMenuOpen" 
                                class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200"
                                :class="userMenuOpen ? 'bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-800 hover:text-white'">
                            <svg class="w-5 h-5 mr-3" :class="userMenuOpen ? 'text-white' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span class="flex-1 text-left font-medium">User Management</span>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': userMenuOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="userMenuOpen" x-collapse class="pl-4 space-y-1" x-cloak>
                            <a href="{{ route('admin.users.index') }}" 
                               class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 ml-2 border-l-2 {{ request()->routeIs('admin.users.*') && !request()->routeIs('admin.roles.*') ? 'border-red-500 bg-gradient-to-r from-red-600/20 to-transparent text-white' : 'border-gray-700 text-gray-300 hover:border-red-500 hover:bg-gray-800 hover:text-white' }}">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-3 flex-shrink-0"></span>
                                <span class="flex-1 text-left">All Users</span>
                                @php $totalUsers = \App\Models\User::count(); @endphp
                                <span class="text-xs bg-gray-700 text-gray-200 px-2 py-1 rounded-full ml-2">{{ $totalUsers }}</span>
                            </a>
                            <a href="{{ route('admin.roles.index') }}" 
                               class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 ml-2 border-l-2 {{ request()->routeIs('admin.roles.*') ? 'border-red-500 bg-gradient-to-r from-red-600/20 to-transparent text-white' : 'border-gray-700 text-gray-300 hover:border-red-500 hover:bg-gray-800 hover:text-white' }}">
                                <span class="w-1.5 h-1.5 bg-purple-500 rounded-full mr-3 flex-shrink-0"></span>
                                <span class="flex-1 text-left">Roles & Permissions</span>
                                @php $totalRoles = \App\Models\User::select('role')->distinct()->count(); @endphp
                                <span class="text-xs bg-gray-700 text-gray-200 px-2 py-1 rounded-full ml-2">{{ $totalRoles }}</span>
                            </a>
                        </div>
                    </div>

                    <x-sidebar-link :href="route('admin.vendors.index')" 
                                   :active="request()->routeIs('admin.vendors.*')" 
                                   icon="vendor">
                        Vendor Management
                        @php
                            $totalVendors = \App\Models\Vendor::count();
                            $pendingVendors = \App\Models\Vendor::where('status_verifikasi', 'pending')->count();
                        @endphp
                        @if($pendingVendors > 0)
                            <span class="ml-auto bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-full animate-pulse">{{ $pendingVendors }}</span>
                        @else
                            <span class="ml-auto text-xs bg-gray-700 text-gray-200 px-2 py-1 rounded-full">{{ $totalVendors }}</span>
                        @endif
                    </x-sidebar-link>

                    <div x-data="{ partnershipMenuOpen: {{ request()->routeIs('admin.partnerships.*') ? 'true' : 'false' }} }" class="space-y-1">
                        <button @click="partnershipMenuOpen = !partnershipMenuOpen" 
                                class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200"
                                :class="partnershipMenuOpen ? 'bg-gradient-to-r from-red-600 to-red-700 text-white shadow-lg' : 'text-gray-300 hover:bg-gray-800 hover:text-white'">
                            <svg class="w-5 h-5 mr-3" :class="partnershipMenuOpen ? 'text-white' : 'text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span class="flex-1 text-left font-medium">Partnerships</span>
                            <svg class="w-4 h-4 transition-transform duration-200" :class="{'rotate-180': partnershipMenuOpen}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </button>
                        <div x-show="partnershipMenuOpen" x-collapse class="pl-4 space-y-1" x-cloak>
                            <a href="{{ route('admin.partnerships.index') }}" 
                               class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 ml-2 border-l-2 {{ (request()->routeIs('admin.partnerships.index') && !request()->get('status')) ? 'border-red-500 bg-gradient-to-r from-red-600/20 to-transparent text-white' : 'border-gray-700 text-gray-300 hover:border-red-500 hover:bg-gray-800 hover:text-white' }}">
                                <span class="w-1.5 h-1.5 bg-blue-500 rounded-full mr-3 flex-shrink-0"></span>
                                <span class="flex-1 text-left">All Requests</span>
                                @php $totalPartnerships = \App\Models\CooperationRequest::count(); @endphp
                                <span class="text-xs bg-gray-700 text-gray-200 px-2 py-1 rounded-full ml-2">{{ $totalPartnerships }}</span>
                            </a>
                            <a href="{{ route('admin.partnerships.index', ['status' => 'pending']) }}" 
                               class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 ml-2 border-l-2 {{ request()->get('status') == 'pending' ? 'border-red-500 bg-gradient-to-r from-red-600/20 to-transparent text-white' : 'border-gray-700 text-gray-300 hover:border-red-500 hover:bg-gray-800 hover:text-white' }}">
                                <span class="w-1.5 h-1.5 bg-yellow-500 rounded-full mr-3 flex-shrink-0"></span>
                                <span class="flex-1 text-left">Pending</span>
                                @php $pendingPartnerships = \App\Models\CooperationRequest::where('status', 'pending')->count(); @endphp
                                @if($pendingPartnerships > 0)
                                    <span class="bg-yellow-500 text-white text-xs font-bold px-2 py-1 rounded-full ml-2 animate-pulse">{{ $pendingPartnerships }}</span>
                                @else
                                    <span class="text-xs bg-gray-700 text-gray-200 px-2 py-1 rounded-full ml-2">0</span>
                                @endif
                            </a>
                            <a href="{{ route('admin.partnerships.index', ['status' => 'approved']) }}" 
                               class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 ml-2 border-l-2 {{ request()->get('status') == 'approved' ? 'border-red-500 bg-gradient-to-r from-red-600/20 to-transparent text-white' : 'border-gray-700 text-gray-300 hover:border-red-500 hover:bg-gray-800 hover:text-white' }}">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-3 flex-shrink-0"></span>
                                <span class="flex-1 text-left">Approved</span>
                                @php $approvedPartnerships = \App\Models\CooperationRequest::where('status', 'approved')->count(); @endphp
                                <span class="text-xs bg-gray-700 text-gray-200 px-2 py-1 rounded-full ml-2">{{ $approvedPartnerships }}</span>
                            </a>
                            <a href="{{ route('admin.partnerships.index', ['status' => 'rejected']) }}" 
                               class="flex items-center px-4 py-2.5 text-sm rounded-lg transition-all duration-200 ml-2 border-l-2 {{ request()->get('status') == 'rejected' ? 'border-red-500 bg-gradient-to-r from-red-600/20 to-transparent text-white' : 'border-gray-700 text-gray-300 hover:border-red-500 hover:bg-gray-800 hover:text-white' }}">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-3 flex-shrink-0"></span>
                                <span class="flex-1 text-left">Rejected</span>
                                @php $rejectedPartnerships = \App\Models\CooperationRequest::where('status', 'rejected')->count(); @endphp
                                <span class="text-xs bg-gray-700 text-gray-200 px-2 py-1 rounded-full ml-2">{{ $rejectedPartnerships }}</span>
                            </a>
                        </div>
                    </div>

                    <x-sidebar-link :href="route('admin.invitations.index')" 
                        :active="request()->routeIs('admin.invitations.*')" 
                        icon="invitation">
                        Invitations
                        @php $pendingInvitations = \App\Models\VendorInvitation::where('status', 'pending')->count(); @endphp
                        @if($pendingInvitations > 0)
                            <span class="ml-auto bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full animate-pulse">{{ $pendingInvitations }}</span>
                        @endif
                    </x-sidebar-link>
                @endif
            </div>

            <!-- Footer Menu -->
            <div class="px-4 py-6 border-t border-red-800/30">
                <div class="space-y-1">
                    <x-sidebar-link :href="route('profile.edit')" 
                                   :active="request()->routeIs('profile.edit')" 
                                   icon="profile">
                        My Profile
                    </x-sidebar-link>

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" 
                                class="w-full flex items-center px-4 py-3 text-sm font-medium rounded-lg transition-all duration-200 text-gray-300 hover:bg-gradient-to-r hover:from-red-600 hover:to-red-700 hover:text-white group">
                            <svg class="w-5 h-5 mr-3 group-hover:rotate-180 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                            </svg>
                            Logout
                        </button>
                    </form>
                </div>

                <div class="mt-6 px-4">
                    <p class="text-xs text-gray-600">Version 2.0.0</p>
                </div>
            </div>
        </div>
    </nav>
</div>

<style>
    .scrollbar-none {
        -ms-overflow-style: none;  
        scrollbar-width: none;     
    }
    .scrollbar-none::-webkit-scrollbar {
        display: none;             
    }
</style>
