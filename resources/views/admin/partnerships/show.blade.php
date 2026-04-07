<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.partnerships.index') }}" class="p-2 hover:bg-gray-200 rounded-lg transition">
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Partnership Details</h1>
                            <p class="text-sm text-gray-600">View partnership request information</p>
                        </div>
                    </div>
                    
                    <span class="px-4 py-2 text-sm font-semibold rounded-full 
                        @if($partnership->status == 'pending') bg-yellow-100 text-yellow-800
                        @elseif($partnership->status == 'approved') bg-green-100 text-green-800
                        @else bg-red-100 text-red-800 @endif">
                        {{ ucfirst($partnership->status) }}
                    </span>
                    <a href="{{ route('admin.partnerships.edit', $partnership) }}" 
                       class="px-4 py-2 bg-amber-500 text-white rounded-lg hover:bg-amber-600 transition text-sm font-medium">
                        Edit
                    </a>
                </div>
            </div>
            
            <!-- Main Content -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <h2 class="text-lg font-semibold text-white">Request Information</h2>
                </div>
                
                <div class="p-6 space-y-6">
                    <!-- Vendor Info -->
                    <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                        <div class="w-12 h-12 bg-gradient-to-br from-red-600 to-black rounded-full flex items-center justify-center">
                            <span class="text-white font-bold text-lg">{{ substr($partnership->vendor->nama_perusahaan ?? 'NA', 0, 1) }}</span>
                        </div>
                        <div class="ml-4">
                            <h3 class="font-bold text-gray-900">{{ $partnership->vendor->nama_perusahaan ?? 'N/A' }}</h3>
                            <p class="text-sm text-gray-600">Vendor ID: #{{ $partnership->vendor->id ?? 'N/A' }}</p>
                        </div>
                    </div>
                    
                    <!-- Details Grid -->
                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <p class="text-sm text-gray-500">Partnership Title</p>
                            <p class="font-semibold text-gray-900">{{ $partnership->judul_kerjasama }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Submitted Date</p>
                            <p class="font-semibold text-gray-900">{{ $partnership->created_at->format('d F Y H:i') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Approved Date</p>
                            <p class="font-semibold text-gray-900">{{ $partnership->approved_at ? $partnership->approved_at->format('d F Y') : '-' }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Rejection Reason</p>
                            <p class="font-semibold text-gray-900">{{ $partnership->rejection_reason ?? '-' }}</p>
                        </div>
                    </div>
                    
                    <!-- Description -->
                    <div>
                        <p class="text-sm text-gray-500 mb-2">Description</p>
                        <div class="p-4 bg-gray-50 rounded-lg">
                            <p class="text-gray-700">{{ $partnership->deskripsi ?? 'No description provided' }}</p>
                        </div>
                    </div>
                    
                    <!-- Documents -->
                    <div>
                        <p class="text-sm text-gray-500 mb-2">Documents</p>
                        <div class="space-y-2">
                            @if($partnership->request_file)
                            <a href="{{ route('admin.partnership.download-request', $partnership->id) }}" 
                               class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <svg class="w-5 h-5 text-red-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span class="text-gray-700">Vendor Request Document</span>
                            </a>
                            @endif
                            
                            @foreach($partnership->documents as $doc)
                            <a href="{{ route('admin.documents.download', $doc->id) }}" 
                               class="flex items-center p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                                <svg class="w-5 h-5 text-green-600 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                <span class="text-gray-700">{{ $doc->nama_dokumen }}</span>
                            </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>