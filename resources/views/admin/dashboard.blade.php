<x-app-layout>
    <div class="min-h-screen">
        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

            <!-- Header dengan Tema Merah-Hitam yang Lebih Berani -->
            <div class="mb-10 flex items-center justify-between">
                <div>
                    <div class="flex items-center gap-3">
                        <div class="p-2 bg-gradient-to-r from-red-600 to-black rounded-lg shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold">
                                <span class="text-gray-900">Admin</span>
                                <span class="text-red-600">Dashboard</span>
                            </h1>
                        </div>
                    </div>
                    <p class="text-sm text-gray-600 mt-1 ml-12">Welcome back, <span class="text-red-600 font-semibold">{{ Auth::user()->name }}</span></p>
                </div>
                <div class="flex items-center space-x-3 text-sm bg-white/90 backdrop-blur-sm px-4 py-2 rounded-xl border border-red-200 shadow-sm">
                    <span class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                    <span class="text-gray-700">System Online</span>
                    <span class="w-px h-4 bg-gray-300 mx-2"></span>
                    <span class="text-gray-500">{{ now()->format('d M Y') }}</span>
                </div>
            </div>

            <!-- Stats Cards dengan Aksen Merah yang Kuat -->
            <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
                <!-- Total Users -->
                <div class="p-5 rounded-2xl bg-white border-l-4 border-red-500 shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Users</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2 group-hover:text-red-600 transition-colors">{{ $totalUsers }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center group-hover:bg-red-200 transition-colors">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 h-0.5 w-12 bg-gradient-to-r from-red-500 to-red-600 rounded-full group-hover:w-full transition-all duration-500"></div>
                </div>

                <!-- Total Vendors -->
                <div class="p-5 rounded-2xl bg-white border-l-4 border-red-500 shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Vendors</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2 group-hover:text-red-600 transition-colors">{{ $totalVendors }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center group-hover:bg-red-200 transition-colors">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 h-0.5 w-12 bg-gradient-to-r from-red-500 to-red-600 rounded-full group-hover:w-full transition-all duration-500"></div>
                </div>

                <!-- Pending Vendors -->
                <div class="p-5 rounded-2xl bg-white border-l-4 border-yellow-500 shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Pending Vendors</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2 group-hover:text-yellow-600 transition-colors">{{ $pendingVendors }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-yellow-100 flex items-center justify-center group-hover:bg-yellow-200 transition-colors">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 h-0.5 w-12 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-full group-hover:w-full transition-all duration-500"></div>
                </div>

                <!-- Total Partnerships -->
                <div class="p-5 rounded-2xl bg-white border-l-4 border-green-500 shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Partnerships</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2 group-hover:text-green-600 transition-colors">{{ $totalPartnerships }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-green-100 flex items-center justify-center group-hover:bg-green-200 transition-colors">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 h-0.5 w-12 bg-gradient-to-r from-green-500 to-green-600 rounded-full group-hover:w-full transition-all duration-500"></div>
                </div>

                <!-- Total Invitations -->
                <div class="p-5 rounded-2xl bg-white border-l-4 border-purple-500 shadow-md hover:shadow-xl transition-all duration-300 group">
                    <div class="flex items-start justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Invitations</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2 group-hover:text-purple-600 transition-colors">{{ $totalInvitations ?? 0 }}</p>
                        </div>
                        <div class="w-10 h-10 rounded-lg bg-purple-100 flex items-center justify-center group-hover:bg-purple-200 transition-colors">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-4 h-0.5 w-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full group-hover:w-full transition-all duration-500"></div>
                </div>
            </div>

            <!-- Quick Actions dengan Warna Lebih Berani -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 mb-8">
                <!-- Users -->
                <a href="{{ route('admin.users.index') }}"
                   class="group flex items-center space-x-3 p-4 rounded-xl bg-white border border-red-200 shadow-md hover:shadow-lg hover:border-red-400 transition-all duration-300">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center shadow-md group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-800 group-hover:text-red-600 transition-colors">Users</p>
                        <p class="text-xs text-gray-500">Manage accounts</p>
                    </div>
                </a>

                <!-- Vendors -->
                <a href="{{ route('admin.vendors.index') }}"
                   class="group flex items-center space-x-3 p-4 rounded-xl bg-white border border-yellow-200 shadow-md hover:shadow-lg hover:border-yellow-400 transition-all duration-300">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-yellow-500 to-yellow-600 flex items-center justify-center shadow-md group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-800 group-hover:text-yellow-600 transition-colors">Vendors</p>
                        <p class="text-xs text-gray-500">Manage vendors</p>
                    </div>
                </a>

                <!-- Partnerships -->
                <a href="{{ route('admin.partnerships.index') }}"
                   class="group flex items-center space-x-3 p-4 rounded-xl bg-white border border-green-200 shadow-md hover:shadow-lg hover:border-green-400 transition-all duration-300">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-green-500 to-green-600 flex items-center justify-center shadow-md group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-800 group-hover:text-green-600 transition-colors">Partnerships</p>
                        <p class="text-xs text-gray-500">View requests</p>
                    </div>
                </a>

                <!-- Invitations -->
                <a href="{{ route('admin.invitations.index') }}"
                   class="group flex items-center space-x-3 p-4 rounded-xl bg-white border border-purple-200 shadow-md hover:shadow-lg hover:border-purple-400 transition-all duration-300">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center shadow-md group-hover:scale-110 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-gray-800 group-hover:text-purple-600 transition-colors">Invitations</p>
                        <p class="text-xs text-gray-500">Vendor invites</p>
                    </div>
                </a>
            </div>

            <!-- Recent Data + Status Summary dengan Warna Lebih Hidup -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Recent Partnerships -->
                <div class="lg:col-span-1 bg-white rounded-2xl border border-gray-200 shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="px-5 py-4 bg-gradient-to-r from-red-50 to-white border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 bg-red-500 rounded-full animate-pulse"></div>
                            <h2 class="text-sm font-semibold text-gray-800">Recent Partnerships</h2>
                        </div>
                        <a href="{{ route('admin.partnerships.index') }}"
                           class="text-xs text-gray-400 hover:text-red-600 transition-colors flex items-center space-x-1">
                            <span>View all</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($recentPartnerships as $partnership)
                        <div class="px-5 py-3.5 flex items-center justify-between hover:bg-red-50/30 transition-colors">
                            <div class="flex items-center space-x-3 min-w-0">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-red-500 to-red-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 shadow-sm">
                                    {{ substr($partnership->vendor->nama_perusahaan ?? 'V', 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-gray-800 truncate">{{ $partnership->vendor->nama_perusahaan ?? 'Unknown' }}</p>
                                    <p class="text-xs text-gray-500">{{ $partnership->created_at->diffForHumans() }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2 flex-shrink-0 ml-2">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                    @if($partnership->status == 'pending') bg-yellow-100 text-yellow-700 border border-yellow-200
                                    @elseif($partnership->status == 'approved') bg-green-100 text-green-700 border border-green-200
                                    @else bg-red-100 text-red-700 border border-red-200 @endif">
                                    {{ ucfirst($partnership->status) }}
                                </span>
                                <a href="{{ route('admin.partnerships.show', $partnership->id) }}" class="text-gray-400 hover:text-red-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="px-5 py-10 text-center">
                            <svg class="w-10 h-10 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-xs text-gray-400 mt-2">No requests yet</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Invitations -->
                <div class="lg:col-span-1 bg-white rounded-2xl border border-gray-200 shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <div class="px-5 py-4 bg-gradient-to-r from-purple-50 to-white border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 bg-purple-500 rounded-full animate-pulse"></div>
                            <h2 class="text-sm font-semibold text-gray-800">Recent Invitations</h2>
                        </div>
                        <a href="{{ route('admin.invitations.index') }}"
                           class="text-xs text-gray-400 hover:text-purple-600 transition-colors flex items-center space-x-1">
                            <span>View all</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @forelse($recentInvitations as $invitation)
                        <div class="px-5 py-3.5 flex items-center justify-between hover:bg-purple-50/30 transition-colors">
                            <div class="flex items-center space-x-3 min-w-0">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold flex-shrink-0 shadow-sm">
                                    {{ substr($invitation->vendor->nama_perusahaan ?? 'I', 0, 1) }}
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-gray-800 truncate">{{ $invitation->vendor->nama_perusahaan ?? 'Unknown' }}</p>
                                    <p class="text-xs text-gray-500 truncate">{{ $invitation->title }}</p>
                                </div>
                            </div>
                            <div class="flex items-center space-x-2 flex-shrink-0 ml-2">
                                <span class="text-xs font-medium px-2 py-0.5 rounded-full
                                    @if($invitation->status == 'pending') bg-yellow-100 text-yellow-700 border border-yellow-200
                                    @elseif($invitation->status == 'accepted') bg-green-100 text-green-700 border border-green-200
                                    @else bg-red-100 text-red-700 border border-red-200 @endif">
                                    {{ ucfirst($invitation->status) }}
                                </span>
                                <a href="{{ route('admin.invitations.show', $invitation) }}" class="text-gray-400 hover:text-purple-600 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="px-5 py-10 text-center">
                            <svg class="w-10 h-10 mx-auto text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <p class="text-xs text-gray-400 mt-2">No invitations yet</p>
                        </div>
                        @endforelse
                    </div>
                </div>

                <!-- Status Summary dengan Progress Bars yang Lebih Hidup -->
                <div class="lg:col-span-1 flex flex-col gap-4">

                    <!-- Partnership Status -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-lg p-5 flex-1 hover:shadow-xl transition-shadow">
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="w-2 h-2 bg-blue-500 rounded-full animate-pulse"></div>
                            <h3 class="text-sm font-semibold text-gray-800">Partnership Status</h3>
                            <span class="ml-auto text-xs bg-blue-100 text-blue-600 px-2 py-0.5 rounded-full">{{ $totalP ?? 0 }} total</span>
                        </div>
                        <div class="space-y-4">
                            <!-- Pending -->
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500">Pending</span>
                                    <span class="font-semibold text-yellow-600">{{ $pendingPartnerships ?? 0 }}</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-yellow-400 to-yellow-500 rounded-full transition-all duration-700"
                                         style="width: {{ ($totalP ?? 0) > 0 ? (($pendingPartnerships ?? 0) / ($totalP ?? 1) * 100) : 0 }}%"></div>
                                </div>
                            </div>
                            <!-- Approved -->
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500">Approved</span>
                                    <span class="font-semibold text-green-600">{{ $approvedPartnerships ?? 0 }}</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-green-400 to-green-500 rounded-full transition-all duration-700"
                                         style="width: {{ ($totalP ?? 0) > 0 ? (($approvedPartnerships ?? 0) / ($totalP ?? 1) * 100) : 0 }}%"></div>
                                </div>
                            </div>
                            <!-- Rejected -->
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500">Rejected</span>
                                    <span class="font-semibold text-red-600">{{ $rejectedPartnerships ?? 0 }}</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-red-400 to-red-500 rounded-full transition-all duration-700"
                                         style="width: {{ ($totalP ?? 0) > 0 ? (($rejectedPartnerships ?? 0) / ($totalP ?? 1) * 100) : 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Invitation Status -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-lg p-5 flex-1 hover:shadow-xl transition-shadow">
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="w-2 h-2 bg-purple-500 rounded-full animate-pulse"></div>
                            <h3 class="text-sm font-semibold text-gray-800">Invitation Status</h3>
                            <span class="ml-auto text-xs bg-purple-100 text-purple-600 px-2 py-0.5 rounded-full">{{ $totalI ?? 0 }} total</span>
                        </div>
                        <div class="space-y-4">
                            <!-- Pending -->
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500">Pending</span>
                                    <span class="font-semibold text-yellow-600">{{ $pendingInvitations ?? 0 }}</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-yellow-400 to-yellow-500 rounded-full transition-all duration-700"
                                         style="width: {{ ($totalI ?? 0) > 0 ? (($pendingInvitations ?? 0) / ($totalI ?? 1) * 100) : 0 }}%"></div>
                                </div>
                            </div>
                            <!-- Accepted -->
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500">Accepted</span>
                                    <span class="font-semibold text-green-600">{{ $acceptedInvitations ?? 0 }}</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-green-400 to-green-500 rounded-full transition-all duration-700"
                                         style="width: {{ ($totalI ?? 0) > 0 ? (($acceptedInvitations ?? 0) / ($totalI ?? 1) * 100) : 0 }}%"></div>
                                </div>
                            </div>
                            <!-- Rejected -->
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500">Rejected</span>
                                    <span class="font-semibold text-red-600">{{ $rejectedInvitations ?? 0 }}</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-red-400 to-red-500 rounded-full transition-all duration-700"
                                         style="width: {{ ($totalI ?? 0) > 0 ? (($rejectedInvitations ?? 0) / ($totalI ?? 1) * 100) : 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Vendor Status -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-lg p-5 flex-1 hover:shadow-xl transition-shadow">
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></div>
                            <h3 class="text-sm font-semibold text-gray-800">Vendor Status</h3>
                            <span class="ml-auto text-xs bg-yellow-100 text-yellow-600 px-2 py-0.5 rounded-full">{{ $totalVendors }} total</span>
                        </div>
                        <div class="space-y-4">
                            <!-- Pending -->
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500">Pending</span>
                                    <span class="font-semibold text-yellow-600">{{ $pendingVendors }}</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-yellow-400 to-yellow-500 rounded-full transition-all duration-700"
                                         style="width: {{ ($totalVendors) > 0 ? ($pendingVendors / $totalVendors * 100) : 0 }}%"></div>
                                </div>
                            </div>
                            <!-- Verified -->
                            <div>
                                <div class="flex justify-between text-xs mb-1.5">
                                    <span class="text-gray-500">Verified</span>
                                    <span class="font-semibold text-green-600">{{ $totalVendors - $pendingVendors }}</span>
                                </div>
                                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                                    <div class="h-full bg-gradient-to-r from-green-400 to-green-500 rounded-full transition-all duration-700"
                                         style="width: {{ ($totalVendors) > 0 ? (($totalVendors - $pendingVendors) / $totalVendors * 100) : 0 }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Note dengan Aksen Merah -->
            <div class="mt-8 text-center">
                <div class="inline-flex items-center space-x-2 px-4 py-2 bg-red-50 rounded-full border border-red-200">
                    <span class="w-1.5 h-1.5 bg-red-500 rounded-full animate-pulse"></span>
                    <p class="text-xs text-red-600">Admin Dashboard • INKA MULTI SOLUSI • {{ now()->format('Y') }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Custom Styles -->
    <style>
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #dc2626, #000);
            border-radius: 3px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #b91c1c, #1f2937);
        }

        /* Animations */
        @keyframes pulse {
            0%, 100% { opacity: 1; transform: scale(1); }
            50% { opacity: 0.7; transform: scale(1.1); }
        }
        .animate-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* Card Hover Effects */
        .group:hover .w-12 {
            width: 100%;
        }
        
        /* Smooth transitions */
        * {
            transition-property: background-color, border-color, color, fill, stroke, opacity, box-shadow, transform, width;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 200ms;
        }

        /* Gradient text */
        .gradient-text {
            background: linear-gradient(135deg, #dc2626, #000);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* Border glow on hover */
        .hover\:border-red-400:hover {
            box-shadow: 0 0 0 2px rgba(220, 38, 38, 0.1);
        }
    </style>
</x-app-layout>