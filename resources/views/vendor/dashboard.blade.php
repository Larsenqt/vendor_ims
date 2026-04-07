<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-gradient-to-r from-red-600 to-black rounded-xl shadow-lg">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Partnership Requests</h1>
                            <p class="text-sm text-gray-600 mt-1">Manage and track your cooperation proposals</p>
                        </div>
                    </div>
                    
                    @if(!isset($isExpired) || !$isExpired)
                        <a href="{{ route('vendor.cooperation.create') }}" 
                           class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold rounded-lg shadow-lg hover:from-red-700 hover:to-red-800 transition-all duration-200 transform hover:scale-105 focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            Submit New Request
                        </a>
                    @endif
                </div>

                {{-- ========== UNIFIED ALERT SECTION ========== --}}
                <div class="space-y-3 mt-4">
                    @if(isset($isExpired) && $isExpired)
                        {{-- ALERT EXPIRED --}}
                        <div class="bg-red-50 border-l-4 border-red-500 rounded-lg shadow-md p-4 animate-pulse">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <h3 class="text-lg font-semibold text-red-800">⚠️ Vendor Registration Expired</h3>
                                    <p class="text-sm text-red-700 mt-1">
                                        Your vendor registration expired on <strong>{{ \Carbon\Carbon::parse($vendor->expired_at)->format('d F Y') }}</strong>.
                                    </p>
                                    <p class="text-xs text-red-600 mt-2">
                                        <span class="font-medium">What you can't do:</span> Edit profile, submit new partnership requests, upload new documents.
                                    </p>
                                    <p class="text-xs text-red-600 mt-1">
                                        <span class="font-medium">Action required:</span> Please contact administrator to renew your registration.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- ALERT RENEWAL - PERLU UPLOAD DOKUMEN BARU --}}
                    @if(isset($vendor) && $vendor->status_verifikasi === 'draft' && $vendor->is_archived == false && $vendor->expired_at && $vendor->expired_at->isFuture())
                        <div class="bg-blue-50 border-l-4 border-blue-500 rounded-lg shadow-md p-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="ml-3 flex-1">
                                    <h3 class="text-sm font-semibold text-blue-800">Registration Renewed - Action Required</h3>
                                    <p class="text-sm text-blue-700 mt-1">
                                        Your registration has been renewed until <strong>{{ \Carbon\Carbon::parse($vendor->expired_at)->format('d F Y') }}</strong>.
                                        Please upload your latest legal and support documents for re-verification.
                                    </p>
                                    <div class="mt-3 flex flex-wrap gap-3">
                                        <a href="{{ route('vendor.profile.edit', ['step' => 3]) }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                            </svg>
                                            Upload Legal Documents
                                        </a>
                                        <a href="{{ route('vendor.profile.edit', ['step' => 4]) }}" 
                                           class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                            </svg>
                                            Upload Support Documents
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- ALERT PENDING VERIFICATION --}}
                    @if($vendor->status_verifikasi === 'pending' && (!isset($isExpired) || !$isExpired))
                        <div class="bg-yellow-50 border-l-4 border-yellow-500 rounded-lg shadow-md p-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-yellow-700">
                                        <span class="font-semibold">⏳ Profile Under Review</span><br>
                                        Your vendor profile is currently being reviewed by our team. You will receive email notification once verified.
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- ALERT REJECTED --}}
                    @if($vendor->status_verifikasi === 'rejected')
                        <div class="bg-orange-50 border-l-4 border-orange-500 rounded-lg shadow-md p-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-orange-700">
                                        <span class="font-semibold">❌ Profile Rejected</span><br>
                                        Your vendor profile was rejected.
                                    </p>
                                    @if($vendor->rejection_reason)
                                        <div class="mt-3 bg-white rounded-lg p-3 border border-orange-200">
                                            <p class="text-xs font-semibold text-orange-800 mb-1">Reason for rejection:</p>
                                            <p class="text-sm text-orange-700">{{ $vendor->rejection_reason }}</p>
                                        </div>
                                    @endif
                                    <a href="{{ route('vendor.profile.edit') }}" 
                                       class="inline-flex items-center mt-3 text-sm text-orange-600 hover:text-orange-800">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                        </svg>
                                        Edit Profile & Resubmit →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- ALERT SUCCESS --}}
                    @if(session('success'))
                        <div class="bg-green-50 border-l-4 border-green-500 rounded-lg shadow-md p-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-green-700">{{ session('success') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    {{-- ALERT ERROR --}}
                    @if(session('error'))
                        <div class="bg-red-50 border-l-4 border-red-500 rounded-lg shadow-md p-4">
                            <div class="flex items-start">
                                <div class="flex-shrink-0">
                                    <svg class="h-6 w-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-red-700">{{ session('error') }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
                    <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-red-600 hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Requests</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $requests->count() }}</p>
                            </div>
                            <div class="p-3 bg-red-50 rounded-lg">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-yellow-500 hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Pending Review</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $requests->where('status', 'pending')->count() }}</p>
                            </div>
                            <div class="p-3 bg-yellow-50 rounded-lg">
                                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-green-600 hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Approved</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $requests->where('status', 'approved')->count() }}</p>
                            </div>
                            <div class="p-3 bg-green-50 rounded-lg">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-xl shadow-md p-5 border-l-4 border-red-600 hover:shadow-lg transition-shadow">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Rejected</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $requests->where('status', 'rejected')->count() }}</p>
                            </div>
                            <div class="p-3 bg-red-50 rounded-lg">
                                <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Table Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <!-- Table Header -->
                <div class="px-6 py-5 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <h2 class="text-lg font-semibold text-white">Your Partnership Applications</h2>
                        </div>
                        <div class="mt-2 sm:mt-0">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-400 border border-red-500/30">
                                <span class="w-1.5 h-1.5 bg-red-500 rounded-full mr-1.5 animate-pulse"></span>
                                Last updated: {{ now()->format('d M Y') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Table -->
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <span>Project Title</span>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-5m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span>Status</span>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <span>Submitted Date</span>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                        </svg>
                                        <span>Feedback</span>
                                    </div>
                                </th>
                                <th scope="col" class="px-6 py-4 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">
                                    <div class="flex items-center space-x-1">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <span>Agreement</span>
                                    </div>
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($requests as $req)
                                <tr class="hover:bg-gray-50 transition-colors duration-150 group">
                                    <td class="px-6 py-4">
                                        <div class="flex items-start space-x-3">
                                            <div class="flex-shrink-0 w-10 h-10 bg-gradient-to-br from-red-600 to-black rounded-lg flex items-center justify-center shadow-md group-hover:shadow-lg transition-all">
                                                <span class="text-white font-bold text-sm">
                                                    {{ substr($req->judul_kerjasama, 0, 2) }}
                                                </span>
                                            </div>
                                            <div>
                                                <div class="font-semibold text-gray-900 group-hover:text-red-600 transition-colors">
                                                    {{ $req->judul_kerjasama }}
                                                </div>
                                                <div class="text-xs text-gray-500 mt-1">
                                                    ID: <span class="font-mono">#REQ-{{ str_pad($req->id, 5, '0', STR_PAD_LEFT) }}</span>
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        @php
                                            $statusConfig = [
                                                'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'icon' => 'yellow', 'label' => 'Pending Review'],
                                                'approved' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'icon' => 'green', 'label' => 'Approved'],
                                                'rejected' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'icon' => 'red', 'label' => 'Rejected'],
                                            ];
                                            $status = $statusConfig[$req->status] ?? $statusConfig['pending'];
                                        @endphp
                                        <span class="inline-flex items-center px-3 py-1.5 rounded-full text-xs font-medium {{ $status['bg'] }} {{ $status['text'] }} shadow-sm">
                                            <span class="w-2 h-2 bg-{{ $status['icon'] }}-500 rounded-full mr-2 animate-pulse"></span>
                                            {{ $status['label'] }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex flex-col">
                                            <span class="text-sm font-medium text-gray-900">
                                                {{ optional($req->submitted_at)->format('d M Y') }}
                                            </span>
                                            <span class="text-xs text-gray-500">
                                                {{ optional($req->submitted_at)->diffForHumans() }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        @if($req->status == 'rejected' && $req->rejection_reason)
                                            <div class="relative group">
                                                <span class="text-sm text-red-600 line-clamp-2">
                                                    {{ $req->rejection_reason }}
                                                </span>
                                                <div class="hidden group-hover:block absolute z-10 w-64 p-3 bg-gray-900 text-white text-xs rounded-lg shadow-xl -mt-2">
                                                    {{ $req->rejection_reason }}
                                                </div>
                                            </div>
                                        @elseif($req->status == 'approved')
                                            <span class="inline-flex items-center text-sm text-green-600">
                                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                                Approved
                                            </span>
                                        @else
                                            <span class="text-sm text-gray-400 italic">No feedback yet</span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        @php
                                            $approvalDoc = $req->documents
                                                ->where('nama_dokumen', 'Dokumen Persetujuan')
                                                ->first();
                                        @endphp

                                        @if($approvalDoc)
                                            <a href="{{ route('vendor.agreement.download', $approvalDoc->id) }}" 
                                               class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white text-xs font-medium rounded-lg hover:from-red-700 hover:to-red-800 transition-all duration-200 shadow-md hover:shadow-lg transform hover:scale-105">
                                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                                </svg>
                                                Download Agreement
                                            </a>
                                        @else
                                            <div class="flex items-center">
                                                <span class="text-sm text-gray-400 bg-gray-100 px-3 py-2 rounded-lg">
                                                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path>
                                                    </svg>
                                                    Not available
                                                </span>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <div class="flex flex-col items-center justify-center">
                                            <div class="p-4 bg-gradient-to-r from-red-100 to-gray-100 rounded-full mb-4">
                                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                </svg>
                                            </div>
                                            <h3 class="text-lg font-semibold text-gray-900 mb-1">No partnership requests yet</h3>
                                            <p class="text-sm text-gray-500 mb-4">Start your first cooperation proposal today</p>
                                            @if(!isset($isExpired) || !$isExpired)
                                                <a href="{{ route('vendor.cooperation.create') }}" 
                                                   class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-600 to-black text-white font-medium rounded-lg shadow-lg hover:from-red-700 hover:to-gray-900 transition-all duration-200 transform hover:scale-105">
                                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                                    </svg>
                                                    Submit Your First Request
                                                </a>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Table Footer with Pagination -->
                @if($requests->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                            <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                                Showing <span class="font-medium">{{ $requests->firstItem() }}</span> to 
                                <span class="font-medium">{{ $requests->lastItem() }}</span> of 
                                <span class="font-medium">{{ $requests->total() }}</span> results
                            </div>
                            <div class="flex items-center space-x-2">
                                {{ $requests->links() }}
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Additional Information Card -->
            <div class="mt-6 bg-gradient-to-r from-gray-900 to-black rounded-xl shadow-lg p-5">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-red-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-white">About Partnership Requests</h4>
                        <p class="text-xs text-gray-300 mt-1">
                            • Pending requests are reviewed within 2-3 business days.<br>
                            • Approved requests will include a downloadable agreement document.<br>
                            • Rejected requests include feedback for improvement.<br>
                            • All documents are digitally signed and legally binding.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar */
        .overflow-x-auto::-webkit-scrollbar {
            height: 6px;
        }
        
        .overflow-x-auto::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        .overflow-x-auto::-webkit-scrollbar-thumb {
            background: linear-gradient(to right, #dc2626, #000000);
            border-radius: 3px;
        }
        
        .overflow-x-auto::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to right, #b91c1c, #1f2937);
        }
        
        /* Line clamp utility */
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        
        /* Hover Effects */
        tr {
            transition: all 0.2s ease-in-out;
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #dc2626, #000000);
        }
        
        .btn-gradient:hover {
            background: linear-gradient(135deg, #b91c1c, #1f2937);
        }
    </style>
</x-app-layout>