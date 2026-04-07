<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.vendors.index') }}" class="p-2 hover:bg-gray-200 rounded-lg transition">
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Vendor Details</h1>
                            <p class="text-sm text-gray-600">Complete vendor information and documents</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <!-- Status Badge -->
                        <span class="px-4 py-2 text-sm font-semibold rounded-full 
                            @if($vendor->status_verifikasi == 'approved') bg-green-100 text-green-800
                            @elseif($vendor->status_verifikasi == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($vendor->status_verifikasi == 'rejected') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ strtoupper($vendor->status_verifikasi ?? 'DRAFT') }}
                        </span>
                        
                        {{-- RENEW BUTTON --}}
                        @if($vendor->vendor_status === 'expired' || ($vendor->expired_at && $vendor->expired_at->isPast()))
                            <button type="button" 
                                    onclick="openRenewModal()"
                                    class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-semibold rounded-lg hover:bg-green-700 transition transform hover:scale-105">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                Renew Registration
                            </button>
                        @endif
                        
                        <!-- Edit Button -->
                        <a href="{{ route('admin.vendors.edit', $vendor) }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 transition">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Vendor
                        </a>
                        
                        <!-- Delete Button -->
                        <form action="{{ route('admin.vendors.destroy', $vendor) }}" 
                              method="POST" 
                              onsubmit="return confirm('Are you sure you want to delete this vendor? All documents will be permanently deleted.')"
                              class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg hover:bg-red-700 transition">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Delete Vendor
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- EXPIRED ALERT CARD --}}
            @if($vendor->vendor_status === 'expired' || ($vendor->expired_at && $vendor->expired_at->isPast()))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 rounded-lg shadow-md p-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-red-500 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <p class="font-semibold text-red-800">⚠️ Vendor Registration Expired</p>
                                <p class="text-sm text-red-700">
                                    Expired on: <strong>{{ \Carbon\Carbon::parse($vendor->expired_at)->format('d F Y') }}</strong>
                                </p>
                                <p class="text-xs text-red-600 mt-1">
                                    Vendor cannot access their account until renewed.
                                </p>
                            </div>
                        </div>
                        <button type="button" 
                                onclick="openRenewModal()"
                                class="inline-flex items-center px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                            </svg>
                            Renew Now
                        </button>
                    </div>
                </div>
            @endif
            
            <!-- Main Content -->
            <div class="space-y-6">
                
                <!-- Company Information Card -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-white">Company Information</h2>
                            <span class="text-xs text-gray-400">Vendor ID: #{{ $vendor->id }}</span>
                        </div>
                    </div>
                    
                    <div class="p-6">
                        <!-- Company Logo/Initial -->
                        <div class="flex items-center mb-6">
                            <div class="w-20 h-20 bg-gradient-to-br from-red-600 to-black rounded-xl flex items-center justify-center shadow-lg">
                                <span class="text-white font-bold text-2xl">{{ substr($vendor->nama_perusahaan, 0, 2) }}</span>
                            </div>
                            <div class="ml-4">
                                <h3 class="text-2xl font-bold text-gray-900">{{ $vendor->nama_perusahaan }}</h3>
                                <p class="text-sm text-gray-500">Registered: {{ $vendor->created_at->format('d F Y') }}</p>
                                @if($vendor->expired_at)
                                    <p class="text-xs mt-1 {{ $vendor->expired_at->isPast() ? 'text-red-600' : 'text-green-600' }}">
                                        Expires: {{ \Carbon\Carbon::parse($vendor->expired_at)->format('d F Y') }}
                                    </p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Details Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="space-y-1">
                                <p class="text-xs font-medium text-gray-500 uppercase">Company Type</p>
                                <p class="font-semibold text-gray-900">{{ $vendor->company_type ?? 'N/A' }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium text-gray-500 uppercase">Vendor Rating</p>
                                <p class="font-semibold text-gray-900">{{ $vendor->vendor_rating}}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium text-gray-500 uppercase">Ownership Type</p>
                                <p class="font-semibold text-gray-900">{{ str_replace('_', ' ', ucwords($vendor->ownership_type ?? 'N/A')) }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium text-gray-500 uppercase">NPWP</p>
                                <p class="font-semibold text-gray-900">{{ $vendor->npwp ?? 'N/A' }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium text-gray-500 uppercase">Classification</p>
                                <p class="font-semibold text-gray-900">{{ $vendor->klasifikasi_vendor ?? 'N/A' }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium text-gray-500 uppercase">City</p>
                                <p class="font-semibold text-gray-900">{{ $vendor->kota ?? 'N/A' }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium text-gray-500 uppercase">Country</p>
                                <p class="font-semibold text-gray-900">{{ $vendor->country ?? 'N/A' }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium text-gray-500 uppercase">Postal Code</p>
                                <p class="font-semibold text-gray-900">{{ $vendor->postal_code ?? 'N/A' }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium text-gray-500 uppercase">Fax</p>
                                <p class="font-semibold text-gray-900">{{ $vendor->fax ?? 'N/A' }}</p>
                            </div>
                            <div class="space-y-1">
                                <p class="text-xs font-medium text-gray-500 uppercase">Website</p>
                                @if($vendor->website)
                                    <a href="{{ $vendor->website }}" target="_blank" class="font-semibold text-blue-600 hover:underline">
                                        {{ $vendor->website }}
                                    </a>
                                @else
                                    <p class="font-semibold text-gray-900">N/A</p>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Address -->
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-xs font-medium text-gray-500 uppercase mb-1">Address</p>
                            <p class="text-gray-700">{{ $vendor->alamat ?? 'N/A' }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- User Account Information -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <h2 class="text-lg font-semibold text-white">User Account</h2>
                    </div>
                    
                    <div class="p-6">
                        <div class="flex items-center space-x-4">
                            <div class="w-16 h-16 bg-gradient-to-br from-purple-600 to-purple-800 rounded-full flex items-center justify-center">
                                <span class="text-white font-bold text-xl">{{ substr($vendor->user->name ?? 'U', 0, 1) }}</span>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-gray-900">{{ $vendor->user->name ?? 'N/A' }}</h3>
                                <p class="text-gray-600">{{ $vendor->user->email ?? 'N/A' }}</p>
                                <p class="text-xs text-gray-500 mt-1">User ID: #{{ $vendor->user->id ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Contact Persons -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <h2 class="text-lg font-semibold text-white">Contact Persons</h2>
                    </div>
                    
                    <div class="p-6">
                        @if($vendor->contacts && $vendor->contacts->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Position</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($vendor->contacts as $contact)
                                            <tr>
                                                <td class="px-4 py-3">{{ $contact->nama_kontak }}</td>
                                                <td class="px-4 py-3">{{ $contact->email }}</td>
                                                <td class="px-4 py-3">{{ $contact->nomor_hp }}</td>
                                                <td class="px-4 py-3">{{ $contact->jabatan ?? '-' }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 text-center py-4">No contact persons found.</p>
                        @endif
                    </div>
                </div>
                
                <!-- Legal Documents -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <h2 class="text-lg font-semibold text-white">Legal Documents</h2>
                    </div>
                    
                    <div class="p-6">
                        @if($vendor->legalDocuments && $vendor->legalDocuments->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Number</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($vendor->legalDocuments as $doc)
                                            <tr>
                                                <td class="px-4 py-3 font-medium">{{ strtoupper(str_replace('_', ' ', $doc->type)) }}</td>
                                                <td class="px-4 py-3">{{ $doc->document_number ?? '-' }}</td>
                                                <td class="px-4 py-3">
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                                        @if($doc->status === 'approved') bg-green-100 text-green-800
                                                        @elseif($doc->status === 'rejected') bg-red-100 text-red-800
                                                        @else bg-yellow-100 text-yellow-800 @endif">
                                                        {{ ucfirst($doc->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center space-x-2">
                                                        <!-- Download -->
                                                        <a href="{{ route('admin.legal.download', $doc) }}" 
                                                           class="p-1 text-blue-600 hover:text-blue-800" title="Download">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                            </svg>
                                                        </a>
                                                        
                                                        <!-- Approve -->
                                                        @if($doc->status !== 'approved')
                                                        <form action="{{ route('admin.legal.approve', $doc) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" class="p-1 text-green-600 hover:text-green-800" title="Approve">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                        @endif
                                                        
                                                        <!-- Reject -->
                                                        @if($doc->status !== 'rejected')
                                                        <form action="{{ route('admin.legal.reject', $doc) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" class="p-1 text-red-600 hover:text-red-800" title="Reject">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                        @endif
                                                        
                                                        <!-- Delete (always available) -->
                                                        <form action="{{ route('admin.legal.destroy', $doc) }}" 
                                                              method="POST" 
                                                              onsubmit="return confirm('Are you sure you want to delete this document?')"
                                                              class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="p-1 text-red-600 hover:text-red-800" title="Delete">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 text-center py-4">No legal documents uploaded.</p>
                        @endif
                    </div>
                </div>
                
                <!-- Support Documents -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <h2 class="text-lg font-semibold text-white">Support Documents</h2>
                    </div>
                    
                    <div class="p-6">
                        @if($vendor->supportDocuments && $vendor->supportDocuments->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($vendor->supportDocuments as $doc)
                                            <tr>
                                                <td class="px-4 py-3 font-medium">{{ ucfirst(str_replace('_', ' ', $doc->type)) }}</td>
                                                <td class="px-4 py-3">
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                                        @if($doc->status === 'approved') bg-green-100 text-green-800
                                                        @elseif($doc->status === 'rejected') bg-red-100 text-red-800
                                                        @else bg-yellow-100 text-yellow-800 @endif">
                                                        {{ ucfirst($doc->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3">
                                                    <div class="flex items-center space-x-2">
                                                        <!-- Download -->
                                                        <a href="{{ route('admin.support.download', $doc) }}" 
                                                           class="p-1 text-blue-600 hover:text-blue-800" title="Download">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                                            </svg>
                                                        </a>
                                                        
                                                        <!-- Approve -->
                                                        @if($doc->status !== 'approved')
                                                        <form action="{{ route('admin.support.approve', $doc) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" class="p-1 text-green-600 hover:text-green-800" title="Approve">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                        @endif
                                                        
                                                        <!-- Reject -->
                                                        @if($doc->status !== 'rejected')
                                                        <form action="{{ route('admin.support.reject', $doc) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" class="p-1 text-red-600 hover:text-red-800" title="Reject">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                        @endif
                                                        
                                                        <!-- Delete (always available) -->
                                                        <form action="{{ route('admin.support.destroy', $doc) }}" 
                                                              method="POST" 
                                                              onsubmit="return confirm('Are you sure you want to delete this document?')"
                                                              class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="p-1 text-red-600 hover:text-red-800" title="Delete">
                                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                                </svg>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 text-center py-4">No support documents uploaded.</p>
                        @endif
                    </div>
                </div>
                
                <!-- Cooperation Requests -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <h2 class="text-lg font-semibold text-white">Cooperation Requests</h2>
                    </div>
                    
                    <div class="p-6">
                        @if($vendor->cooperationRequests && $vendor->cooperationRequests->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Title</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Submitted</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($vendor->cooperationRequests as $req)
                                            <tr>
                                                <td class="px-4 py-3 font-medium">{{ $req->judul_kerjasama }}</td>
                                                <td class="px-4 py-3">
                                                    <span class="px-2 py-1 rounded-full text-xs font-medium
                                                        @if($req->status === 'approved') bg-green-100 text-green-800
                                                        @elseif($req->status === 'rejected') bg-red-100 text-red-800
                                                        @else bg-yellow-100 text-yellow-800 @endif">
                                                        {{ ucfirst($req->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-3">{{ $req->created_at->format('d M Y') }}</td>
                                                <td class="px-4 py-3">
                                                    <a href="{{ route('admin.partnerships.show', $req) }}" 
                                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                                        View Details
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 text-center py-4">No cooperation requests found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- RENEW MODAL --}}
    <div id="renewModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-lg bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-green-100">
                    <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-900 mt-4">Renew Vendor Registration</h3>
                <p class="text-sm text-gray-500 mt-2">
                    Renew registration for <strong>{{ $vendor->nama_perusahaan }}</strong>
                </p>
                
                <form action="{{ route('admin.vendors.renew', $vendor) }}" method="POST" class="mt-4 text-left">
                    @csrf
                    @method('POST')
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">New Expiration Date</label>
                        <input type="date" 
                               name="expired_at" 
                               value="{{ now()->addYear()->format('Y-m-d') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                               required>
                        <p class="text-xs text-gray-500 mt-1">Recommended: +1 year from today</p>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">New Registration Date</label>
                        <input type="date" 
                               name="registration_date" 
                               value="{{ now()->format('Y-m-d') }}" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500">
                        <p class="text-xs text-gray-500 mt-1">Leave empty to use current date</p>
                    </div>
                    
                    <div class="flex items-center justify-end space-x-3 mt-6">
                        <button type="button" 
                                onclick="closeRenewModal()"
                                class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">
                            Cancel
                        </button>
                        <button type="submit" 
                                class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                            Confirm Renewal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
    function openRenewModal() {
        document.getElementById('renewModal').classList.remove('hidden');
    }

    function closeRenewModal() {
        document.getElementById('renewModal').classList.add('hidden');
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('renewModal');
        if (event.target == modal) {
            modal.classList.add('hidden');
        }
    }
    </script>
</x-app-layout>