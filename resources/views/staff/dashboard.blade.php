<x-app-layout>
    <!-- Custom Styles -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        * {
            font-family: 'Inter', sans-serif;
        }

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #dc2626, #000000);
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #b91c1c, #1f2937);
        }

        /* Gradient Animations */
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .animated-gradient {
            background-size: 200% 200%;
            animation: gradientShift 15s ease infinite;
        }

        /* Hover Effects */
        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Pulse Animation */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .pulse-animation {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* Notification Badge */
        .notification-badge {
            animation: pulse 2s infinite;
        }

        /* Mini Chart Container */
        .mini-chart {
            height: 80px;
            width: 100%;
        }
    </style>

    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-6">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                    <div class="flex items-center space-x-4">
                        <!-- Logo/Icon -->
                        <div class="p-3 bg-gradient-to-r from-red-600 to-black rounded-xl shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Staff Dashboard</h1>
                           <p class="text-sm text-gray-600 mt-1">Welcome, Staff <span class="font-semibold text-red-600">{{ $staffInfo['name'] }}</span></p>
                        </div>
                    </div>
                    
                    <!-- Staff Info Badge -->
                    <div class="mt-4 md:mt-0 flex items-center space-x-3">
                        <div class="bg-white rounded-lg shadow-md px-4 py-2 border border-gray-200">
                            <div class="flex items-center space-x-2">
                                <div class="w-2 h-2 bg-green-500 rounded-full pulse-animation"></div>
                                <span class="text-sm text-gray-600">Online</span>
                            </div>
                        </div>
                        <div class="bg-gradient-to-r from-red-600 to-red-700 text-white px-4 py-2 rounded-lg shadow-md">
                            <span class="text-sm font-semibold">Staff Account ID: IMS-{{ str_pad(auth()->id(), 4, '0', STR_PAD_LEFT) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Summary Cards - 6 Cards in 2 Rows -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4 mb-6">
                <!-- Total Vendors -->
                <div class="stat-card bg-white rounded-xl shadow-md p-4 border-l-4 border-red-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500">Vendors</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ $vendorStats['total'] }}</p>
                        </div>
                        <div class="p-2 bg-red-50 rounded-lg">
                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Pending Vendors -->
                <div class="stat-card bg-white rounded-xl shadow-md p-4 border-l-4 border-yellow-500 relative">
                    @if($vendorStats['pending'] > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full notification-badge">
                            {{ $vendorStats['pending'] }}
                        </span>
                    @endif
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500">Pending Vendors</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ $vendorStats['pending'] }}</p>
                        </div>
                        <div class="p-2 bg-yellow-50 rounded-lg">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Documents -->
                <div class="stat-card bg-white rounded-xl shadow-md p-4 border-l-4 border-blue-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500">Total Docs</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ $documentStats['total_documents'] }}</p>
                        </div>
                        <div class="p-2 bg-blue-50 rounded-lg">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Pending Docs -->
                <div class="stat-card bg-white rounded-xl shadow-md p-4 border-l-4 border-yellow-500 relative">
                    @if($documentStats['total_pending'] > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full notification-badge">
                            {{ $documentStats['total_pending'] }}
                        </span>
                    @endif
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500">Pending Docs</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ $documentStats['total_pending'] }}</p>
                        </div>
                        <div class="p-2 bg-yellow-50 rounded-lg">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Total Partnerships -->
                <div class="stat-card bg-white rounded-xl shadow-md p-4 border-l-4 border-purple-600">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500">Partnerships</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ $cooperationStats['total'] }}</p>
                        </div>
                        <div class="p-2 bg-purple-50 rounded-lg">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- Pending Partnerships -->
                <div class="stat-card bg-white rounded-xl shadow-md p-4 border-l-4 border-yellow-500 relative">
                    @if($cooperationStats['pending'] > 0)
                        <span class="absolute -top-2 -right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded-full notification-badge">
                            {{ $cooperationStats['pending'] }}
                        </span>
                    @endif
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-gray-500">Pending Partners</p>
                            <p class="text-xl font-bold text-gray-900 mt-1">{{ $cooperationStats['pending'] }}</p>
                        </div>
                        <div class="p-2 bg-yellow-50 rounded-lg">
                            <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Document Stats Mini Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <!-- Legal Documents Mini Stats -->
                <div class="bg-white rounded-xl shadow-md p-4 border border-gray-200">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 bg-yellow-500 rounded-full"></div>
                            <h3 class="text-sm font-semibold text-gray-700">Legal Documents</h3>
                        </div>
                        <span class="text-xs text-gray-500">Total: {{ $documentStats['legal']['total'] }}</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-center text-xs">
                        <div class="bg-yellow-50 rounded p-2">
                            <p class="font-bold text-yellow-600">{{ $documentStats['legal']['pending'] }}</p>
                            <p class="text-gray-500">Pending</p>
                        </div>
                        <div class="bg-green-50 rounded p-2">
                            <p class="font-bold text-green-600">{{ $documentStats['legal']['approved'] }}</p>
                            <p class="text-gray-500">Approved</p>
                        </div>
                        <div class="bg-red-50 rounded p-2">
                            <p class="font-bold text-red-600">{{ $documentStats['legal']['rejected'] }}</p>
                            <p class="text-gray-500">Rejected</p>
                        </div>
                    </div>
                    <div class="flex justify-between mt-2 text-xs text-gray-400">
                        <span>New today: {{ $documentStats['legal']['new_today'] }}</span>
                        <span>This week: {{ $documentStats['legal']['new_week'] }}</span>
                    </div>
                </div>

                <!-- Support Documents Mini Stats -->
                <div class="bg-white rounded-xl shadow-md p-4 border border-gray-200">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-2">
                            <div class="w-2 h-2 bg-indigo-500 rounded-full"></div>
                            <h3 class="text-sm font-semibold text-gray-700">Support Documents</h3>
                        </div>
                        <span class="text-xs text-gray-500">Total: {{ $documentStats['support']['total'] }}</span>
                    </div>
                    <div class="grid grid-cols-3 gap-2 text-center text-xs">
                        <div class="bg-yellow-50 rounded p-2">
                            <p class="font-bold text-yellow-600">{{ $documentStats['support']['pending'] }}</p>
                            <p class="text-gray-500">Pending</p>
                        </div>
                        <div class="bg-green-50 rounded p-2">
                            <p class="font-bold text-green-600">{{ $documentStats['support']['approved'] }}</p>
                            <p class="text-gray-500">Approved</p>
                        </div>
                        <div class="bg-red-50 rounded p-2">
                            <p class="font-bold text-red-600">{{ $documentStats['support']['rejected'] }}</p>
                            <p class="text-gray-500">Rejected</p>
                        </div>
                    </div>
                    <div class="flex justify-between mt-2 text-xs text-gray-400">
                        <span>New today: {{ $documentStats['support']['new_today'] }}</span>
                        <span>This week: {{ $documentStats['support']['new_week'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Charts Section - Gabungan -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
                <!-- Main Chart - Gabungan Monthly Trends -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                                <h3 class="text-lg font-semibold text-white">Monthly Activity</h3>
                            </div>
                            <span class="text-xs text-gray-400">Last 6 months</span>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="h-80">
                            <canvas id="combinedChart"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Status Distribution - 3 Doughnut Charts -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                            </svg>
                            <h3 class="text-lg font-semibold text-white">Status Distribution</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- Vendor Status -->
                            <div class="text-center">
                                <h4 class="text-sm font-semibold text-gray-700 mb-2">Vendors</h4>
                                <div class="h-32 relative">
                                    <canvas id="vendorChart"></canvas>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">
                                    <span class="inline-block w-2 h-2 bg-gray-400 rounded-full mr-1"></span> Draft: {{ $vendorStats['draft'] }}
                                    <span class="inline-block w-2 h-2 bg-yellow-400 rounded-full ml-2 mr-1"></span> Pending: {{ $vendorStats['pending'] }}
                                </div>
                            </div>

                            <!-- Document Status -->
                            <div class="text-center">
                                <h4 class="text-sm font-semibold text-gray-700 mb-2">Documents</h4>
                                <div class="h-32 relative">
                                    <canvas id="documentStatusChart"></canvas>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">
                                    <span class="inline-block w-2 h-2 bg-yellow-400 rounded-full mr-1"></span> Pending: {{ $documentStats['total_pending'] }}
                                    <span class="inline-block w-2 h-2 bg-green-400 rounded-full ml-2 mr-1"></span> Approved: {{ $documentStats['legal']['approved'] + $documentStats['support']['approved'] }}
                                </div>
                            </div>

                            <!-- Partnership Status -->
                            <div class="text-center">
                                <h4 class="text-sm font-semibold text-gray-700 mb-2">Partnerships</h4>
                                <div class="h-32 relative">
                                    <canvas id="cooperationChart"></canvas>
                                </div>
                                <div class="mt-2 text-xs text-gray-500">
                                    <span class="inline-block w-2 h-2 bg-yellow-400 rounded-full mr-1"></span> Pending: {{ $cooperationStats['pending'] }}
                                    <span class="inline-block w-2 h-2 bg-green-400 rounded-full ml-2 mr-1"></span> Approved: {{ $cooperationStats['approved'] }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activities Section - 3 Kolom -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                <!-- Recent Vendors -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                </svg>
                                <h3 class="text-sm font-semibold text-white">Recent Vendors</h3>
                            </div>
                            <a href="{{ route('staff.vendors.index') }}" class="text-xs text-red-400 hover:text-red-300">
                                View All →
                            </a>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-200 max-h-80 overflow-y-auto">
                        @forelse($recentVendors as $vendor)
                            <div class="px-6 py-3 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900 text-sm">{{ $vendor->nama_perusahaan }}</p>
                                        <p class="text-xs text-gray-500">{{ $vendor->kota ?? 'No location' }}</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        @if($vendor->status_verifikasi == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($vendor->status_verifikasi == 'approved') bg-green-100 text-green-800
                                        @elseif($vendor->status_verifikasi == 'rejected') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ ucfirst($vendor->status_verifikasi) }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">{{ $vendor->created_at->diffForHumans() }}</p>
                            </div>
                        @empty
                            <div class="px-6 py-4 text-center text-gray-500 text-sm">No recent vendors</div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Documents -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                                <h3 class="text-sm font-semibold text-white">Recent Documents</h3>
                            </div>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-200 max-h-80 overflow-y-auto">
                        @forelse($recentDocuments as $doc)
                            <div class="px-6 py-3 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center space-x-2">
                                        <span class="px-2 py-0.5 text-xs font-medium rounded-full
                                            @if($doc['type'] == 'legal') bg-yellow-100 text-yellow-800
                                            @else bg-indigo-100 text-indigo-800 @endif">
                                            {{ ucfirst($doc['type']) }}
                                        </span>
                                        <div>
                                            <p class="font-medium text-gray-900 text-sm">{{ ucfirst(str_replace('_', ' ', $doc['doc_type'])) }}</p>
                                            <p class="text-xs text-gray-500">{{ $doc['vendor_name'] }}</p>
                                        </div>
                                    </div>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        @if($doc['status'] == 'approved') bg-green-100 text-green-800
                                        @elseif($doc['status'] == 'rejected') bg-red-100 text-red-800
                                        @else bg-yellow-100 text-yellow-800 @endif">
                                        {{ ucfirst($doc['status']) }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">{{ $doc['created_at']->diffForHumans() }}</p>
                            </div>
                        @empty
                            <div class="px-6 py-4 text-center text-gray-500 text-sm">No recent documents</div>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Partnerships -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                                <h3 class="text-sm font-semibold text-white">Recent Partnerships</h3>
                            </div>
                            <a href="{{ route('staff.cooperation.index') }}" class="text-xs text-purple-400 hover:text-purple-300">
                                View All →
                            </a>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-200 max-h-80 overflow-y-auto">
                        @forelse($recentCooperations as $coop)
                            <div class="px-6 py-3 hover:bg-gray-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="font-medium text-gray-900 text-sm">{{ $coop->judul_kerjasama }}</p>
                                        <p class="text-xs text-gray-500">{{ $coop->vendor->nama_perusahaan ?? 'Unknown' }}</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs font-medium rounded-full
                                        @if($coop->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($coop->status == 'approved') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($coop->status) }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-400 mt-1">{{ $coop->created_at->diffForHumans() }}</p>
                            </div>
                        @empty
                            <div class="px-6 py-4 text-center text-gray-500 text-sm">No recent partnerships</div>
                        @endforelse
                    </div>
                </div>
            </div>

    <!-- Quick Actions Footer -->
    <div class="bg-gradient-to-r from-gray-900 to-black rounded-xl shadow-lg p-4">
        <div class="flex flex-col md:flex-row items-center justify-between">
            <div class="flex items-center space-x-3 mb-3 md:mb-0">
                <div class="p-2 bg-red-500/20 rounded-lg">
                    <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <span class="text-white text-sm">Quick Actions</span>
            </div>
            <div class="flex flex-wrap gap-2">
                {{-- Tombol Preview Expiring Vendors --}}
                <a href="{{ route('staff.expiring-vendors.preview', ['days' => 30]) }}" 
                class="px-3 py-1.5 bg-orange-600 hover:bg-orange-700 text-white text-xs font-semibold rounded-lg transition-colors relative">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    Check Expiring Vendors
                </a>
                
                <form action="{{ route('staff.expiring-vendors.send') }}" method="POST" class="inline">
                    @csrf
                    <input type="hidden" name="days" value="30">
                    <button type="submit" 
                            class="px-3 py-1.5 bg-yellow-600 hover:bg-yellow-700 text-white text-xs font-semibold rounded-lg transition-colors relative"
                            onclick="return confirm('Kirim notifikasi ke semua vendor yang akan expired dalam 30 hari?')">
                        <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                        Send All Notifications
                    </button>
                </form>
                
                <a href="{{ route('staff.vendors.index') }}" 
                class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-semibold rounded-lg transition-colors relative">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Review Vendors
                    @if($vendorStats['pending'] > 0)
                        <span class="absolute -top-1 -right-1 bg-yellow-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full notification-badge">
                            {{ $vendorStats['pending'] }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('staff.cooperation.index') }}" 
                class="px-3 py-1.5 bg-gray-800 hover:bg-gray-700 text-white text-xs font-semibold rounded-lg transition-colors relative">
                    <svg class="w-3 h-3 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    Review Partnerships
                    @if($cooperationStats['pending'] > 0)
                        <span class="absolute -top-1 -right-1 bg-yellow-500 text-white text-xs font-bold px-1.5 py-0.5 rounded-full notification-badge">
                            {{ $cooperationStats['pending'] }}
                        </span>
                    @endif
                </a>
            </div>
        </div>
    </div>

<!-- Chart.js Scripts -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Pastikan DOM sudah dimuat
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded - mencoba inisialisasi chart...');
        
        // Cek apakah Chart.js tersedia
        if (typeof Chart === 'undefined') {
            console.error('Chart.js tidak ditemukan!');
            return;
        }
        console.log('Chart.js version:', Chart.version);
        
        // Data dari controller
        const chartData = {
            chartMonths: {!! json_encode($chartMonths ?? []) !!},
            chartData: {!! json_encode($chartData ?? []) !!},
            docChartLegal: {!! json_encode($docChartLegal ?? []) !!},
            docChartSupport: {!! json_encode($docChartSupport ?? []) !!},
            vendorStatusData: {!! json_encode($vendorStatusData ?? []) !!},
            documentStatusData: {!! json_encode($documentStatusData ?? []) !!},
            cooperationStatusData: {!! json_encode($cooperationStatusData ?? []) !!}
        };
        
        console.log('Data from controller:', chartData);
        
        // Cek elemen canvas
        const elements = {
            combined: document.getElementById('combinedChart'),
            vendor: document.getElementById('vendorChart'),
            document: document.getElementById('documentStatusChart'),
            cooperation: document.getElementById('cooperationChart')
        };
        
        console.log('Canvas elements:', {
            combined: elements.combined ? 'found' : 'NOT FOUND',
            vendor: elements.vendor ? 'found' : 'NOT FOUND',
            document: elements.document ? 'found' : 'NOT FOUND',
            cooperation: elements.cooperation ? 'found' : 'NOT FOUND'
        });
        
        // Combined Chart
        if (elements.combined) {
            try {
                new Chart(elements.combined, {
                    type: 'line',
                    data: {
                        labels: chartData.chartMonths,
                        datasets: [
                            {
                                label: 'Partnership Requests',
                                data: chartData.chartData,
                                borderColor: '#dc2626',
                                backgroundColor: 'rgba(220, 38, 38, 0.1)',
                                borderWidth: 3,
                                pointBackgroundColor: '#000000',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 4,
                                pointHoverRadius: 6,
                                tension: 0.4,
                                fill: true,
                            },
                            {
                                label: 'Legal Documents',
                                data: chartData.docChartLegal,
                                borderColor: '#f59e0b',
                                backgroundColor: 'rgba(245, 158, 11, 0.1)',
                                borderWidth: 2,
                                borderDash: [5, 5],
                                pointBackgroundColor: '#f59e0b',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 3,
                                pointHoverRadius: 5,
                                tension: 0.4,
                                fill: false,
                            },
                            {
                                label: 'Support Documents',
                                data: chartData.docChartSupport,
                                borderColor: '#6366f1',
                                backgroundColor: 'rgba(99, 102, 241, 0.1)',
                                borderWidth: 2,
                                borderDash: [5, 5],
                                pointBackgroundColor: '#6366f1',
                                pointBorderColor: '#ffffff',
                                pointBorderWidth: 2,
                                pointRadius: 3,
                                pointHoverRadius: 5,
                                tension: 0.4,
                                fill: false,
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 6, font: { size: 10 } } }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: 'rgba(0, 0, 0, 0.05)' }, ticks: { stepSize: 1, callback: v => v.toLocaleString() } },
                            x: { grid: { display: false }, ticks: { maxRotation: 45, minRotation: 45, font: { size: 9 } } }
                        }
                    }
                });
                console.log('Combined chart berhasil dibuat');
            } catch (error) {
                console.error('Error membuat combined chart:', error);
            }
        } else {
            console.error('Element #combinedChart tidak ditemukan');
        }
        
        // Vendor Chart
        if (elements.vendor) {
            try {
                new Chart(elements.vendor, {
                    type: 'doughnut',
                    data: {
                        labels: ['Draft', 'Pending', 'Approved', 'Rejected'],
                        datasets: [{
                            data: chartData.vendorStatusData,
                            backgroundColor: ['#9ca3af', '#facc15', '#16a34a', '#dc2626'],
                            borderWidth: 0,
                            hoverOffset: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        cutout: '60%',
                        tooltip: { callbacks: { label: ctx => ctx.label + ': ' + ctx.raw.toLocaleString() } }
                    }
                });
                console.log('Vendor chart berhasil dibuat');
            } catch (error) {
                console.error('Error membuat vendor chart:', error);
            }
        }
        
        // Document Status Chart
        if (elements.document) {
            try {
                new Chart(elements.document, {
                    type: 'doughnut',
                    data: {
                        labels: ['Pending', 'Approved', 'Rejected'],
                        datasets: [{
                            data: chartData.documentStatusData,
                            backgroundColor: ['#facc15', '#16a34a', '#dc2626'],
                            borderWidth: 0,
                            hoverOffset: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        cutout: '60%',
                        tooltip: { callbacks: { label: ctx => ctx.label + ': ' + ctx.raw.toLocaleString() } }
                    }
                });
                console.log('Document chart berhasil dibuat');
            } catch (error) {
                console.error('Error membuat document chart:', error);
            }
        }
        
        // Cooperation Chart
        if (elements.cooperation) {
            try {
                new Chart(elements.cooperation, {
                    type: 'doughnut',
                    data: {
                        labels: ['Pending', 'Approved', 'Rejected'],
                        datasets: [{
                            data: chartData.cooperationStatusData,
                            backgroundColor: ['#facc15', '#16a34a', '#dc2626'],
                            borderWidth: 0,
                            hoverOffset: 5
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        cutout: '60%',
                        tooltip: { callbacks: { label: ctx => ctx.label + ': ' + ctx.raw.toLocaleString() } }
                    }
                });
                console.log('Cooperation chart berhasil dibuat');
            } catch (error) {
                console.error('Error membuat cooperation chart:', error);
            }
        }
    });
</script>

    <!-- Override Laravel Default Styles -->
    <style>
        .text-indigo-600, .focus\:ring-indigo-500:focus {
            color: #dc2626 !important;
        }
        .focus\:ring-indigo-500:focus {
            --tw-ring-color: #dc2626 !important;
        }
        .border-indigo-600 {
            border-color: #dc2626 !important;
        }
        .bg-indigo-50 {
            background-color: #fee2e2 !important;
        }
        .bg-indigo-600 {
            background: #dc2626 !important;
        }
        .hover\:bg-indigo-700:hover {
            background: #b91c1c !important;
        }
        .text-indigo-600 {
            color: #dc2626 !important;
        }
        .hover\:text-indigo-900:hover {
            color: #7f1d1d !important;
        }
    </style>
</x-app-layout>