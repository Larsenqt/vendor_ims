<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('vendor.cooperation.index') }}" class="p-2 hover:bg-gray-200 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Cooperation Request Details</h1>
                    </div>
                </div>
                
                <span class="px-4 py-2 text-sm font-semibold rounded-full
                    @if($request->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($request->status == 'approved') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800 @endif">
                    {{ ucfirst($request->status) }}
                </span>
            </div>

            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <!-- Header -->
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <h2 class="text-lg font-semibold text-white">{{ $request->judul_kerjasama }}</h2>
                </div>
                
                <!-- Content -->
                <div class="p-6 space-y-6">
                    <!-- Meta Info -->
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-xs text-gray-500">Request ID</p>
                            <p class="font-medium">#REQ-{{ str_pad($request->id, 5, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Submitted Date</p>
                            <p class="font-medium">{{ $request->submitted_at?->format('d F Y H:i') ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Approved Date</p>
                            <p class="font-medium">{{ $request->approved_at?->format('d F Y H:i') ?? '-' }}</p>
                        </div>
                        @if($request->rejection_reason)
                        <div>
                            <p class="text-xs text-gray-500">Rejection Reason</p>
                            <p class="font-medium text-red-600">{{ $request->rejection_reason }}</p>
                        </div>
                        @endif
                    </div>

                    <!-- Description -->
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Description</p>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-700 whitespace-pre-line">{{ $request->deskripsi }}</p>
                        </div>
                    </div>

                    <!-- Documents -->
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Documents</p>
                        <div class="space-y-2">
                            <!-- Vendor Request Document -->
                            @if($request->request_file)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span class="text-sm font-medium">Request Document</span>
                                </div>
                                <a href="#" class="text-blue-600 hover:text-blue-800 text-sm">Download</a>
                            </div>
                            @endif

                            <!-- Approval Documents -->
                            @foreach($request->documents as $doc)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center">
                                    <svg class="w-5 h-5 text-green-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <span class="text-sm font-medium">{{ $doc->nama_dokumen }}</span>
                                </div>
                                <a href="#" class="text-green-600 hover:text-green-800 text-sm">Download</a>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Timeline -->
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-sm font-semibold text-gray-900 mb-4">Timeline</h3>
                        <div class="space-y-3">
                            <div class="flex items-start">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">Request Submitted</p>
                                    <p class="text-xs text-gray-500">{{ $request->submitted_at?->format('d F Y H:i') }}</p>
                                </div>
                            </div>
                            
                            @if($request->approved_at)
                            <div class="flex items-start">
                                <div class="w-6 h-6 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <svg class="w-3 h-3 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-gray-900">Request Approved</p>
                                    <p class="text-xs text-gray-500">{{ $request->approved_at->format('d F Y H:i') }}</p>
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>