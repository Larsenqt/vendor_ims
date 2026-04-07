<nav x-data="{ open: false }" class="bg-gradient-to-r from-white to-gray-50 border-b border-gray-200 shadow-sm sticky top-0 z-50">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <!-- Left Section: Logo & Navigation -->
            <div class="flex items-center space-x-8">
                <!-- Logo Clean Image Only -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <img src="{{ asset('images/iconims.png') }}" 
                            alt="IMS Logo"
                            class="h-10 w-auto object-contain">
                    </a>
                </div>

                <!-- Navigation Links - Desktop -->
                <div class="hidden sm:flex sm:items-center sm:space-x-1">
                    <!-- Dashboard Link -->
                    <a href="{{ route('dashboard') }}" 
                       class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 relative group
                              {{ request()->routeIs('dashboard') 
                                  ? 'text-red-600 bg-red-50' 
                                  : 'text-gray-600 hover:text-red-600 hover:bg-red-50/50' }}">
                        <span class="relative z-10">Dashboard</span>
                        @if(request()->routeIs('dashboard'))
                            <span class="absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r from-red-600 to-black rounded-full"></span>
                        @endif
                    </a>

                    {{-- VENDOR SPECIFIC NAVIGATION --}}
                    @if(auth()->user()->role === 'vendor')
                        <!-- Profile Vendor Link -->
                        <a href="{{ route('vendor.profile.edit') }}" 
                           class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 relative group
                                  {{ request()->routeIs('vendor.profile.*') 
                                      ? 'text-red-600 bg-red-50' 
                                      : 'text-gray-600 hover:text-red-600 hover:bg-red-50/50' }}">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                            <span class="relative z-10">Company Profile</span>
                            @if(request()->routeIs('vendor.profile.*'))
                                <span class="absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r from-red-600 to-black rounded-full"></span>
                            @endif
                        </a>

                        <!-- Partnerships Link with Badge -->
                        <a href="{{ route('vendor.cooperation.index') }}" 
                           class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 relative group
                                  {{ request()->routeIs('vendor.cooperation.*') 
                                      ? 'text-red-600 bg-red-50' 
                                      : 'text-gray-600 hover:text-red-600 hover:bg-red-50/50' }}">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <span class="relative z-10">Partnerships</span>
                            
                            @if(request()->routeIs('vendor.cooperation.*'))
                                <span class="absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r from-red-600 to-black rounded-full"></span>
                            @endif
                        </a>

                        <!-- Invitations Link dengan Badge (DIPERBAIKI) -->
                        <a href="{{ route('vendor.invitations.index') }}" 
                           class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 relative group
                                  {{ request()->routeIs('vendor.invitations.*') 
                                      ? 'text-red-600 bg-red-50' 
                                      : 'text-gray-600 hover:text-red-600 hover:bg-red-50/50' }}">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <span class="relative z-10">Invitations</span>
                            
                            @php
                                $pendingInvitations = \App\Models\VendorInvitation::where('vendor_id', auth()->user()->vendor->id ?? 0)
                                    ->where('status', 'pending')->count();
                            @endphp
                            @if($pendingInvitations > 0)
                                <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] bg-red-600 text-white text-[10px] font-bold flex items-center justify-center rounded-full px-1.5 animate-pulse">
                                    {{ $pendingInvitations > 9 ? '9+' : $pendingInvitations }}
                                </span>
                            @endif
                            
                            @if(request()->routeIs('vendor.invitations.*'))
                                <span class="absolute bottom-0 left-0 w-full h-0.5 bg-gradient-to-r from-red-600 to-black rounded-full"></span>
                            @endif
                        </a>
                    @endif

                    {{-- STAFF NAVIGATION --}}
                    @if(auth()->user()->role === 'staff')
                        <a href="{{ route('staff.vendors.index') }}" 
                           class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 relative group
                                  {{ request()->routeIs('staff.vendors.*') 
                                      ? 'text-red-600 bg-red-50' 
                                      : 'text-gray-600 hover:text-red-600 hover:bg-red-50/50' }}">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            Vendor Verification
                        </a>
                        <a href="{{ route('staff.cooperation.index') }}" 
                           class="px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200 relative group
                                  {{ request()->routeIs('staff.cooperation.*') 
                                      ? 'text-red-600 bg-red-50' 
                                      : 'text-gray-600 hover:text-red-600 hover:bg-red-50/50' }}">
                            <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            Partnerships
                        </a>
                    @endif
                </div>
            </div>

            <!-- Right Section: User Menu -->
            <div class="flex items-center space-x-4">
                <!-- Desktop User Dropdown -->
                <div class="hidden sm:flex sm:items-center sm:space-x-4">
                    <!-- User Profile Badge -->
                    <div class="flex items-center space-x-3">
                        <!-- User Avatar -->
                        <div class="relative group">
                            <div class="absolute inset-0 bg-gradient-to-r from-red-600 to-black rounded-full blur-sm opacity-0 group-hover:opacity-30 transition-opacity"></div>
                            <div class="relative w-10 h-10 bg-gradient-to-br from-gray-700 to-gray-900 rounded-full flex items-center justify-center border-2 border-red-500/30 group-hover:border-red-500 transition-colors">
                                <span class="text-white font-bold text-sm">
                                    {{ substr(Auth::user()->name, 0, 1) }}
                                </span>
                            </div>
                            <!-- Online Status -->
                            <span class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></span>
                        </div>
                        
                        <!-- User Info & Dropdown -->
                        <x-dropdown align="right" width="56">
                            <x-slot name="trigger">
                                <button class="flex items-center space-x-2 px-3 py-2 rounded-lg hover:bg-gray-100 transition-colors group">
                                    <div class="text-left">
                                        <div class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                                        <div class="text-xs text-gray-500 flex items-center">
                                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full mr-1"></span>
                                            {{ ucfirst(Auth::user()->role) }}
                                        </div>
                                    </div>
                                    <svg class="w-4 h-4 text-gray-500 group-hover:text-red-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>
                            </x-slot>

                            <x-slot name="content">
                                <div class="px-4 py-3 border-b border-gray-100">
                                    <p class="text-xs text-gray-500">Signed in as</p>
                                    <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->email }}</p>
                                </div>
                                
                                <x-dropdown-link :href="route('profile.edit')" class="flex items-center space-x-2 hover:bg-red-50 hover:text-red-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                    <span>{{ __('Profile') }}</span>
                                </x-dropdown-link>

                                <!-- Authentication -->
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <x-dropdown-link :href="route('logout')"
                                            onclick="event.preventDefault(); this.closest('form').submit();"
                                            class="flex items-center space-x-2 hover:bg-red-50 hover:text-red-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        <span>{{ __('Log Out') }}</span>
                                    </x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                </div>

                <!-- Hamburger Menu (Mobile) -->
                <div class="sm:hidden">
                    <button @click="open = !open" 
                            class="p-2 rounded-lg text-gray-600 hover:text-red-600 hover:bg-red-50 focus:outline-none transition-all duration-200">
                        <svg class="w-6 h-6" :class="{'hidden': open, 'block': !open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                        <svg class="w-6 h-6" :class="{'block': open, 'hidden': !open}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Navigation Menu -->
    <div x-show="open" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="sm:hidden border-t border-gray-200 bg-white shadow-lg">
        
        <!-- Mobile Navigation Links -->
        <div class="px-4 py-3 space-y-1">
            <!-- Dashboard -->
            <a href="{{ route('dashboard') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200
                      {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-red-50 to-red-100 text-red-600' : 'text-gray-700 hover:bg-red-50 hover:text-red-600' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                <span class="font-medium">Dashboard</span>
            </a>

            @if(auth()->user()->role === 'vendor')
                <!-- Company Profile Mobile -->
                <a href="{{ route('vendor.profile.edit') }}" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200
                          {{ request()->routeIs('vendor.profile.*') ? 'bg-gradient-to-r from-red-50 to-red-100 text-red-600' : 'text-gray-700 hover:bg-red-50 hover:text-red-600' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    <span class="font-medium">Company Profile</span>
                </a>

                <!-- Partnerships Mobile -->
                <a href="{{ route('vendor.cooperation.index') }}" 
                   class="flex items-center space-x-3 px-4 py-3 rounded-lg transition-all duration-200
                          {{ request()->routeIs('vendor.cooperation.*') ? 'bg-gradient-to-r from-red-50 to-red-100 text-red-600' : 'text-gray-700 hover:bg-red-50 hover:text-red-600' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <span class="font-medium">Partnerships</span>
                </a>

                <!-- Invitations Mobile (DIPERBAIKI) -->
                <a href="{{ route('vendor.invitations.index') }}" 
                   class="flex items-center justify-between px-4 py-3 rounded-lg transition-all duration-200
                          {{ request()->routeIs('vendor.invitations.*') ? 'bg-gradient-to-r from-red-50 to-red-100 text-red-600' : 'text-gray-700 hover:bg-red-50 hover:text-red-600' }}">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        <span class="font-medium">Invitations</span>
                    </div>
                    @php
                        $pendingInvitations = \App\Models\VendorInvitation::where('vendor_id', auth()->user()->vendor->id ?? 0)
                            ->where('status', 'pending')->count();
                    @endphp
                    @if($pendingInvitations > 0)
                        <span class="bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-full">
                            {{ $pendingInvitations }}
                        </span>
                    @endif
                </a>
            @endif

            <!-- Divider -->
            <div class="my-2 border-t border-gray-200"></div>

            <!-- Profile Mobile -->
            <a href="{{ route('profile.edit') }}" 
               class="flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-red-50 hover:text-red-600 transition-all duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span class="font-medium">Profile</span>
            </a>

            <!-- Logout Mobile -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" 
                        class="w-full flex items-center space-x-3 px-4 py-3 rounded-lg text-gray-700 hover:bg-red-50 hover:text-red-600 transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span class="font-medium">Log Out</span>
                </button>
            </form>
        </div>
        
        <!-- Mobile User Info -->
        <div class="px-4 py-3 bg-gradient-to-r from-gray-50 to-gray-100 border-t border-gray-200">
            <div class="flex items-center space-x-3">
                <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-red-700 rounded-full flex items-center justify-center">
                    <span class="text-white font-bold">{{ substr(Auth::user()->name, 0, 1) }}</span>
                </div>
                <div>
                    <div class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-500">{{ Auth::user()->email }}</div>
                </div>
            </div>
        </div>
    </div>
</nav>