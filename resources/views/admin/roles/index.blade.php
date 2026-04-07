<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header dengan Aksi -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gradient-to-r from-red-600 to-black rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Roles Management</h1>
                        <p class="text-sm text-gray-600">Manage user roles and permissions</p>
                    </div>
                </div>
                <button class="px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 transition-all shadow-md flex items-center">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create New Role
                </button>
            </div>

            <!-- Stats Overview -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-red-600">
                    <p class="text-sm text-gray-600">Total Roles</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $roles->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-blue-600">
                    <p class="text-sm text-gray-600">Total Users</p>
                    <p class="text-2xl font-bold text-gray-900">{{ \App\Models\User::count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-green-600">
                    <p class="text-sm text-gray-600">Active Roles</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $roles->count() }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-purple-600">
                    <p class="text-sm text-gray-600">Last Updated</p>
                    <p class="text-2xl font-bold text-gray-900">{{ now()->format('d M Y') }}</p>
                </div>
            </div>

            <!-- Filter & Search -->
            <div class="bg-white rounded-xl shadow-md p-4 mb-6">
                <div class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <input type="text" placeholder="Search roles..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                    </div>
                    <select class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                        <option>All Permissions</option>
                        <option>Full Access</option>
                        <option>Limited Access</option>
                    </select>
                    <button class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Filter
                    </button>
                </div>
            </div>

            <!-- Roles Grid dengan Detail -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($roles as $role)
                @php
                    $userCount = \App\Models\User::where('role', $role)->count();
                    $permissions = $roleStats[$role]['permissions'] ?? [];
                    $roleColor = match($role) {
                        'admin' => 'red',
                        'staff' => 'yellow',
                        'vendor' => 'green',
                        default => 'blue'
                    };
                @endphp
                <div class="bg-white rounded-xl shadow-md border border-gray-200 hover:shadow-xl transition-all duration-300 overflow-hidden group">
                    <!-- Card Header -->
                    <div class="px-5 py-4 bg-gradient-to-r from-{{ $roleColor }}-50 to-white border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-gradient-to-br from-{{ $roleColor }}-600 to-{{ $roleColor }}-800 rounded-lg group-hover:scale-110 transition-transform">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @if($role == 'admin')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    @elseif($role == 'staff')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    @else
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    @endif
                                </svg>
                            </div>
                            <h3 class="font-bold text-gray-900 capitalize text-lg">{{ $role }}</h3>
                        </div>
                        <span class="px-2.5 py-1 bg-{{ $roleColor }}-100 text-{{ $roleColor }}-700 text-xs font-semibold rounded-full">
                            {{ $userCount }} users
                        </span>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="p-5 space-y-4">
                        <!-- Quick Stats -->
                        <div class="grid grid-cols-2 gap-2 text-center">
                            <div class="bg-gray-50 rounded-lg p-2">
                                <p class="text-xs text-gray-500">Active</p>
                                <p class="text-sm font-semibold text-gray-800">{{ $roleStats[$role]['active_users'] ?? 0 }}</p>
                            </div>
                            <div class="bg-gray-50 rounded-lg p-2">
                                <p class="text-xs text-gray-500">Last Activity</p>
                                <p class="text-sm font-semibold text-gray-800">
                                    @if($roleStats[$role]['last_activity'] ?? null)
                                        {{ \Carbon\Carbon::parse($roleStats[$role]['last_activity'])->diffForHumans() }}
                                    @else
                                        Never
                                    @endif
                                </p>
                            </div>
                        </div>

                        <!-- Permissions List -->
                        <div>
                            <p class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Default Permissions</p>
                            <ul class="space-y-1.5">
                                @foreach($permissions as $permission)
                                <li class="flex items-center text-sm">
                                    <svg class="w-4 h-4 text-green-500 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span class="text-gray-600">{{ $permission }}</span>
                                </li>
                                @endforeach
                            </ul>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex items-center justify-between pt-2 border-t border-gray-100">
                            <button class="text-sm text-blue-600 hover:text-blue-800 flex items-center">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                View Details
                            </button>
                            <div class="flex space-x-2">
                                <button class="p-1.5 text-gray-400 hover:text-blue-600 transition-colors" title="Edit Role">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </button>
                                <button class="p-1.5 text-gray-400 hover:text-red-600 transition-colors" title="Delete Role">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>