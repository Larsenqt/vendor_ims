<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gradient-to-r from-red-600 to-black rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Vendor Management</h1>
                        <p class="text-sm text-gray-600">Manage all registered vendors</p>
                    </div>
                </div>
                
                <!-- Search and Filter -->
                <div class="flex items-center space-x-3">
                    <form method="GET" class="flex items-center space-x-3">
                        <input type="search" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Search vendors..." 
                               class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                        
                        <select name="status" 
                                class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            <option value="all">All Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                        
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            Filter
                        </button>
                    </form>
                </div>
            </div>
            
            <!-- Vendors Table -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <h2 class="text-lg font-semibold text-white">All Vendors</h2>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Company</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Vendor Rating</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">NPWP</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Documents</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($vendors as $vendor)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-br from-red-600 to-black rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold">{{ substr($vendor->nama_perusahaan, 0, 1) }}</span>
                                        </div>
                                        <div class="ml-3">
                                            <p class="font-semibold text-gray-900">{{ $vendor->nama_perusahaan }}</p>
                                            <p class="text-xs text-gray-500">{{ $vendor->user->name ?? 'No user' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600" style='text-align: center;'>{{ $vendor->vendor_rating}}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $vendor->kota ?? 'N/A' }}, {{ $vendor->country ?? 'N/A' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $vendor->npwp ?? 'N/A' }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                        @if($vendor->status_verifikasi == 'approved') bg-green-100 text-green-800
                                        @elseif($vendor->status_verifikasi == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($vendor->status_verifikasi == 'rejected') bg-red-100 text-red-800
                                        @else bg-gray-100 text-gray-800 @endif">
                                        {{ strtoupper($vendor->status_verifikasi ?? 'DRAFT') }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <div class="flex space-x-2">
                                        <span class="px-2 py-1 bg-blue-50 text-blue-600 rounded text-xs font-medium">
                                            Legal: {{ $vendor->legalDocuments->count() }}
                                        </span>
                                        <span class="px-2 py-1 bg-purple-50 text-purple-600 rounded text-xs font-medium">
                                            Support: {{ $vendor->supportDocuments->count() }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.vendors.show', $vendor) }}" 
                                           class="p-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.vendors.edit', $vendor) }}" 
                                           class="p-2 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $vendors->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>