<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('staff.dashboard') }}" class="p-2 hover:bg-gray-200 rounded-lg transition">
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Vendors Expiring Soon</h1>
                            <p class="text-sm text-gray-600 mt-1">Vendors that will expire in the next {{ $days }} days</p>
                        </div>
                    </div>
                    
                    <form action="{{ route('staff.expiring-vendors.send') }}" method="POST" class="inline">
                        @csrf
                        <input type="hidden" name="days" value="{{ $days }}">
                        <button type="submit" 
                                class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition"
                                onclick="return confirm('Kirim notifikasi ke {{ $totalFound }} vendor yang akan expired?')">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            Send All Notifications
                        </button>
                    </form>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-orange-500">
                    <p class="text-sm text-gray-500">Total Expiring Vendors</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $totalFound }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-yellow-500">
                    <p class="text-sm text-gray-500">Next 7 Days</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $expiringVendors->filter(function($v) { return $v->expired_at->diffInDays(now()) <= 7; })->count() }}
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-red-500">
                    <p class="text-sm text-gray-500">Next 14 Days</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $expiringVendors->filter(function($v) { return $v->expired_at->diffInDays(now()) <= 14; })->count() }}
                    </p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-green-500">
                    <p class="text-sm text-gray-500">Average Days Left</p>
                    <p class="text-2xl font-bold text-gray-900">
                        {{ $totalFound > 0 ? round($expiringVendors->avg(function($v) { return $v->expired_at->diffInDays(now()); })) : 0 }} days
                    </p>
                </div>
            </div>

            <!-- Vendors Table -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <h2 class="text-lg font-semibold text-white">Expiring Vendors List</h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Vendor Name</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Expiration Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Days Left</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Last Notification</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($expiringVendors as $vendor)
                                @php
                                    $daysLeft = (int) now()->diffInDays($vendor->expired_at);
                                    $urgencyClass = $daysLeft <= 7 ? 'text-red-600 font-bold' : ($daysLeft <= 14 ? 'text-orange-500' : 'text-yellow-600');
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">{{ $vendor->nama_perusahaan }}</div>
                                        <div class="text-xs text-gray-500">ID: #{{ $vendor->id }}</div>
                                    </td>
                                    <td class="px-6 py-4">
                                        {{ \Carbon\Carbon::parse($vendor->expired_at)->format('d M Y') }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="{{ $urgencyClass }}">
                                            {{ $daysLeft }} days
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($vendor->last_notification_sent)
                                            <span class="text-xs text-gray-500">
                                                {{ \Carbon\Carbon::parse($vendor->last_notification_sent)->format('d M Y') }}
                                                <br>
                                                ({{ $vendor->last_notification_sent->diffForHumans() }})
                                            </span>
                                        @else
                                            <span class="text-xs text-gray-400">Never sent</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="text-sm text-gray-600">{{ $vendor->user->email ?? '-' }}</span>
                                    </td>
                                    <td class="px-6 py-4">
                                        <form action="{{ route('staff.expiring-vendors.send-one', $vendor->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" 
                                                    class="inline-flex items-center px-3 py-1 bg-blue-600 text-white text-xs rounded-lg hover:bg-blue-700 transition"
                                                    onclick="return confirm('Kirim notifikasi ke {{ $vendor->nama_perusahaan }}?')">
                                                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                                </svg>
                                                Send
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center text-gray-500">
                                        <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p>No vendors expiring in the next {{ $days }} days.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Filter Options -->
            <div class="mt-6 flex flex-wrap gap-2">
                <a href="{{ route('staff.expiring-vendors.preview', ['days' => 7]) }}" 
                   class="px-4 py-2 text-sm font-medium rounded-lg {{ $days == 7 ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Next 7 Days
                </a>
                <a href="{{ route('staff.expiring-vendors.preview', ['days' => 14]) }}" 
                   class="px-4 py-2 text-sm font-medium rounded-lg {{ $days == 14 ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Next 14 Days
                </a>
                <a href="{{ route('staff.expiring-vendors.preview', ['days' => 30]) }}" 
                   class="px-4 py-2 text-sm font-medium rounded-lg {{ $days == 30 ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Next 30 Days
                </a>
                <a href="{{ route('staff.expiring-vendors.preview', ['days' => 60]) }}" 
                   class="px-4 py-2 text-sm font-medium rounded-lg {{ $days == 60 ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                    Next 60 Days
                </a>
            </div>

            <!-- Back Button -->
            <div class="mt-6">
                <a href="{{ route('staff.dashboard') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</x-app-layout>