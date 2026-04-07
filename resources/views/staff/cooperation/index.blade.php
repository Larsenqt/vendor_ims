<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100">
        <div class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="mb-8 px-4 sm:px-0">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 flex items-center gap-2">
                            <div class="p-2 bg-gradient-to-r from-red-600 to-black rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            Partnership Request Review
                        </h1>
                        <p class="mt-2 text-gray-600">
                            Manage and review partnership requests from vendors
                        </p>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="relative">
                            <form method="GET" action="{{ route('staff.cooperation.index') }}" class="flex items-center space-x-3">
                                <input type="search"
                                    name="search"
                                    value="{{ request('search') }}"
                                    placeholder="Search requests..."
                                    class="pl-4 pr-4 py-2.5 w-64 border border-gray-300 rounded-lg">
                                <select name="status"
                                        class="border border-gray-300 rounded-lg px-4 py-2.5">
                                    <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>All Status</option>
                                    <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                                    <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Approved</option>
                                    <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Rejected</option>
                                </select>
                                <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                    Filter
                                </button>
                                @if(request('status') || request('search'))
                                    <a href="{{ route('staff.cooperation.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium text-sm">
                                        Clear
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="mt-8 grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition-shadow duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Total Requests</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $totalCount }}</p>
                            </div>
                            <div class="p-3 bg-gradient-to-r from-gray-900 to-black rounded-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 h-1 bg-gradient-to-r from-gray-900 to-black rounded-full"></div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition-shadow duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Pending</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $pendingCount }}</p>
                            </div>
                            <div class="p-3 bg-yellow-50 rounded-lg">
                                <svg class="w-6 h-6 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 h-1 bg-gradient-to-r from-yellow-400 to-yellow-600 rounded-full"></div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition-shadow duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Approved</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $approvedCount }}</p>
                            </div>
                            <div class="p-3 bg-green-50 rounded-lg">
                                <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 h-1 bg-gradient-to-r from-green-400 to-green-600 rounded-full"></div>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 hover:shadow-md transition-shadow duration-300">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm font-medium text-gray-600">Rejected</p>
                                <p class="text-2xl font-bold text-gray-900 mt-1">{{ $rejectedCount }}</p>
                            </div>
                            <div class="p-3 bg-red-50 rounded-lg">
                                <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-4 h-1 bg-gradient-to-r from-red-400 to-red-600 rounded-full"></div>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 mx-4 sm:mx-0">
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-lg shadow-sm p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

                <!-- Main Content -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden mx-4 sm:mx-0">
                    <!-- Table Header -->
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between">
                            <div>
                                <h2 class="text-lg font-semibold text-white">Partnership Applications</h2>
                                <p class="text-sm text-gray-300 mt-1">Review and manage partnership requests</p>
                            </div>
                            <div class="mt-3 sm:mt-0">
                                <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white/10 text-white">
                                    {{ $requests->total() }} total · Showing {{ $requests->count() }} on this page
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Table -->
                    {{-- PENTING: overflow-x-auto saja (bukan overflow-hidden) agar dropdown tidak terpotong --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Company & Title</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Documents</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Timeline</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Status</th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($requests as $req)
                                    @php
                                        $vendorDocs   = ($req->request_file ? 1 : 0) + ($req->documents ? $req->documents->where('nama_dokumen', '!=', 'Dokumen Persetujuan')->count() : 0);
                                        $approvalDocs = $req->documents ? $req->documents->where('nama_dokumen', 'Dokumen Persetujuan')->count() : 0;
                                        $totalDocs    = $vendorDocs + $approvalDocs;
                                        $dropId       = 'dd-' . $req->id;
                                    @endphp
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <!-- Company & Title -->
                                        <td class="px-6 py-4">
                                            <div class="flex items-start space-x-3">
                                                <div class="flex-shrink-0 h-10 w-10 bg-gradient-to-br from-red-600 to-black rounded-lg flex items-center justify-center">
                                                    <span class="text-white font-bold text-sm">
                                                        {{ substr(optional($req->vendor)->nama_perusahaan ?? 'NA', 0, 2) }}
                                                    </span>
                                                </div>
                                                <div>
                                                    <div class="font-semibold text-gray-900">
                                                        {{ optional($req->vendor)->nama_perusahaan ?? '-' }}
                                                    </div>
                                                    <div class="text-sm text-gray-600 mt-1">
                                                        <svg class="w-4 h-4 inline mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                                        </svg>
                                                        {{ $req->judul_kerjasama }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Documents -->
                                        <td class="px-6 py-4">
                                            @if($totalDocs > 0)
                                            <div class="inline-block">
                                                <!-- Trigger Button -->
                                                <button
                                                    type="button"
                                                    class="doc-trigger inline-flex items-center px-3 py-1.5 bg-gray-100 text-gray-700 text-xs rounded-lg hover:bg-gray-200 transition border border-gray-300 focus:outline-none focus:ring-2 focus:ring-red-500"
                                                    data-dropdown="{{ $dropId }}"
                                                    onclick="toggleDocDropdown('{{ $dropId }}', this)">
                                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                    <span class="font-medium">{{ $totalDocs }}</span>
                                                    <span class="mx-1 text-gray-400">·</span>
                                                    <span class="text-blue-600">{{ $vendorDocs }}</span>&nbsp;Vendor
                                                    @if($approvalDocs > 0)
                                                    <span class="mx-1 text-gray-400">·</span>
                                                    <span class="text-green-600">{{ $approvalDocs }}</span>&nbsp;Staff
                                                    @endif
                                                    <svg class="doc-chevron w-4 h-4 ml-1 transition-transform duration-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                    </svg>
                                                </button>

                                                {{-- Dropdown — di-render di sini tapi dipindah ke body saat dibuka --}}
                                                <div
                                                    id="{{ $dropId }}"
                                                    class="doc-dropdown-panel hidden"
                                                    style="position:fixed;z-index:9999;width:320px;background:#fff;border:1px solid #e5e7eb;border-radius:10px;box-shadow:0 10px 40px rgba(0,0,0,.15);overflow:hidden;">

                                                    <div style="max-height:380px;overflow-y:auto;padding:12px;">

                                                        {{-- Vendor Documents --}}
                                                        @if($vendorDocs > 0)
                                                        <div class="flex items-center mb-2">
                                                            <div style="width:3px;height:14px;background:#3b82f6;border-radius:2px;margin-right:8px;flex-shrink:0"></div>
                                                            <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#6b7280">Vendor Documents</span>
                                                            <span style="margin-left:auto;font-size:10px;background:#eff6ff;color:#1d4ed8;padding:1px 8px;border-radius:999px">{{ $vendorDocs }}</span>
                                                        </div>

                                                        @if($req->request_file)
                                                        <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;background:#eff6ff20;border:1px solid #bfdbfe;border-radius:8px;margin-bottom:6px">
                                                            <div style="display:flex;align-items:center;gap:7px;min-width:0">
                                                                <svg style="width:15px;height:15px;color:#3b82f6;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                                                <span style="font-size:12px;font-weight:500;color:#1f2937;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:170px">Request Document</span>
                                                            </div>
                                                            <div style="display:flex;gap:4px;flex-shrink:0">
                                                                <a href="{{ route('staff.request.view', $req->id) }}" target="_blank" style="width:26px;height:26px;border-radius:6px;background:#eff6ff;color:#3b82f6;display:inline-flex;align-items:center;justify-content:center;text-decoration:none" title="View">
                                                                    <svg style="width:13px;height:13px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                                </a>
                                                                <a href="{{ route('staff.request.download', $req->id) }}" style="width:26px;height:26px;border-radius:6px;background:#f0f9f5;color:#1a7a4a;display:inline-flex;align-items:center;justify-content:center;text-decoration:none" title="Download">
                                                                    <svg style="width:13px;height:13px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        @endif

                                                        @foreach($req->documents as $doc)
                                                            @if($doc->nama_dokumen != 'Dokumen Persetujuan')
                                                            <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;background:#eff6ff20;border:1px solid #bfdbfe;border-radius:8px;margin-bottom:6px">
                                                                <div style="display:flex;align-items:center;gap:7px;min-width:0">
                                                                    <svg style="width:15px;height:15px;color:#3b82f6;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                                                    <span style="font-size:12px;font-weight:500;color:#1f2937;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;max-width:170px" title="{{ $doc->nama_dokumen }}">{{ Str::limit($doc->nama_dokumen, 26) }}</span>
                                                                </div>
                                                                <div style="display:flex;gap:4px;flex-shrink:0">
                                                                    <a href="{{ route('staff.document.view', $doc->id) }}" target="_blank" style="width:26px;height:26px;border-radius:6px;background:#eff6ff;color:#3b82f6;display:inline-flex;align-items:center;justify-content:center;text-decoration:none" title="View">
                                                                        <svg style="width:13px;height:13px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                                    </a>
                                                                    <a href="{{ route('staff.document.download', $doc->id) }}" style="width:26px;height:26px;border-radius:6px;background:#f0f9f5;color:#1a7a4a;display:inline-flex;align-items:center;justify-content:center;text-decoration:none" title="Download">
                                                                        <svg style="width:13px;height:13px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            @endif
                                                        @endforeach
                                                        @endif

                                                        {{-- Staff/Approval Documents --}}
                                                        @if($approvalDocs > 0)
                                                        @php $approvalDoc = $req->documents->where('nama_dokumen', 'Dokumen Persetujuan')->first(); @endphp
                                                        <div style="border-top:1px solid #e5e7eb;margin:10px 0 8px;padding-top:10px">
                                                            <div class="flex items-center mb-2">
                                                                <div style="width:3px;height:14px;background:#22c55e;border-radius:2px;margin-right:8px;flex-shrink:0"></div>
                                                                <span style="font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:.07em;color:#6b7280">Staff Documents</span>
                                                                <span style="margin-left:auto;font-size:10px;background:#f0f9f5;color:#1a7a4a;padding:1px 8px;border-radius:999px">{{ $approvalDocs }}</span>
                                                            </div>
                                                            @if($approvalDoc)
                                                            <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;background:#f0f9f520;border:1px solid #bbf7d0;border-radius:8px">
                                                                <div style="display:flex;align-items:center;gap:7px;min-width:0">
                                                                    <svg style="width:15px;height:15px;color:#22c55e;flex-shrink:0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                                                    <span style="font-size:12px;font-weight:500;color:#1f2937">Approval Document</span>
                                                                </div>
                                                                <div style="display:flex;gap:4px;flex-shrink:0">
                                                                    <a href="{{ route('staff.document.view', $approvalDoc->id) }}" target="_blank" style="width:26px;height:26px;border-radius:6px;background:#eff6ff;color:#3b82f6;display:inline-flex;align-items:center;justify-content:center;text-decoration:none" title="View">
                                                                        <svg style="width:13px;height:13px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                                                    </a>
                                                                    <a href="{{ route('staff.document.download', $approvalDoc->id) }}" style="width:26px;height:26px;border-radius:6px;background:#f0f9f5;color:#1a7a4a;display:inline-flex;align-items:center;justify-content:center;text-decoration:none" title="Download">
                                                                        <svg style="width:13px;height:13px" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                                                    </a>
                                                                </div>
                                                            </div>
                                                            @endif
                                                        </div>
                                                        @endif

                                                        {{-- Footer --}}
                                                        <div style="border-top:1px solid #e5e7eb;margin-top:10px;padding-top:8px;display:flex;align-items:center;justify-content:space-between;font-size:11px;color:#9ca3af">
                                                            <span>Total: {{ $totalDocs }} file(s)</span>
                                                            <span style="display:flex;gap:10px;align-items:center">
                                                                <span style="display:flex;align-items:center;gap:4px"><span style="width:7px;height:7px;border-radius:50%;background:#3b82f6;display:inline-block"></span>Vendor</span>
                                                                <span style="display:flex;align-items:center;gap:4px"><span style="width:7px;height:7px;border-radius:50%;background:#22c55e;display:inline-block"></span>Staff</span>
                                                            </span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            @else
                                                <span class="text-sm text-gray-400 italic">No documents</span>
                                            @endif
                                        </td>

                                        <!-- Timeline -->
                                        <td class="px-6 py-4">
                                            <div class="space-y-1">
                                                <div class="text-sm">
                                                    <div class="flex items-center text-gray-500">
                                                        <svg class="w-4 h-4 mr-2 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                        Submitted: {{ $req->submitted_at ? \Carbon\Carbon::parse($req->submitted_at)->format('d M Y') : '-' }}
                                                    </div>
                                                </div>
                                                <div class="text-sm">
                                                    <div class="flex items-center text-gray-500">
                                                        <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        Approved: {{ $req->approved_at ? \Carbon\Carbon::parse($req->approved_at)->format('d M Y') : '-' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Status -->
                                        <td class="px-6 py-4">
                                            @php
                                                $statusColors = [
                                                    'pending'  => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'dot' => '#d97706'],
                                                    'approved' => ['bg' => 'bg-green-100',  'text' => 'text-green-800',  'dot' => '#16a34a'],
                                                    'rejected' => ['bg' => 'bg-red-100',    'text' => 'text-red-800',    'dot' => '#dc2626'],
                                                ];
                                                $sc = $statusColors[strtolower($req->status)] ?? ['bg'=>'bg-gray-100','text'=>'text-gray-800','dot'=>'#6b7280'];
                                            @endphp
                                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium {{ $sc['bg'] }} {{ $sc['text'] }}">
                                                <span style="width:7px;height:7px;border-radius:50%;background:{{ $sc['dot'] }};display:inline-block;margin-right:7px;flex-shrink:0"></span>
                                                {{ strtoupper($req->status) }}
                                            </span>
                                            @if($req->rejection_reason)
                                                <div class="mt-2 text-xs text-gray-600 max-w-xs">
                                                    <span class="font-medium">Reason:</span> {{ Str::limit($req->rejection_reason, 60) }}
                                                </div>
                                            @endif
                                        </td>

                                        <!-- Actions -->
                                        <td class="px-6 py-4">
                                            @if($req->status === 'pending')
                                                <div class="space-y-3">
                                                    <a href="{{ route('staff.cooperation.show', $req->id) }}"
                                                    class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 mb-2">
                                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        View Details
                                                    </a>
                                                    <form action="{{ route('staff.cooperation.approve', $req->id) }}"
                                                        method="POST"
                                                        enctype="multipart/form-data"
                                                        class="bg-gradient-to-r from-green-50 to-emerald-50 p-3 rounded-lg border border-green-100">
                                                        @csrf
                                                        <div class="mb-2">
                                                            <label class="block text-xs font-medium text-gray-700 mb-1">Upload Document</label>
                                                            <input type="file" name="dokumen"
                                                                class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-gradient-to-r file:from-green-500 file:to-green-600 file:text-white hover:file:from-green-600 hover:file:to-green-700">
                                                        </div>
                                                        <button type="submit"
                                                                class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 transition-all duration-200">
                                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                            </svg>
                                                            Approve Request
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('staff.cooperation.reject', $req->id) }}"
                                                        method="POST"
                                                        class="bg-gradient-to-r from-red-50 to-pink-50 p-3 rounded-lg border border-red-100">
                                                        @csrf
                                                        <div class="mb-2">
                                                            <label class="block text-xs font-medium text-gray-700 mb-1">Rejection Reason</label>
                                                            <textarea name="rejection_reason" rows="2"
                                                                    placeholder="Provide reason for rejection..."
                                                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-red-500 focus:border-red-500 text-sm"></textarea>
                                                        </div>
                                                        <button type="submit"
                                                                class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 transition-all duration-200">
                                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                            </svg>
                                                            Reject Request
                                                        </button>
                                                    </form>
                                                </div>
                                            @else
                                                <div class="text-center py-2">
                                                    <span class="text-gray-400 italic text-sm">Request {{ $req->status }}</span>
                                                    <div class="mt-2">
                                                        <a href="{{ route('staff.cooperation.show', $req->id) }}"
                                                        class="inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                            </svg>
                                                            View Details
                                                        </a>
                                                    </div>
                                                </div>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-6 py-12 text-center">
                                            <svg class="mx-auto h-16 w-16 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                            <h3 class="mt-4 text-lg font-medium text-gray-900">No partnership requests</h3>
                                            <p class="mt-2 text-sm text-gray-500">No partnership requests have been submitted yet.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Pagination -->
                @if($requests->hasPages())
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                            <div class="text-sm text-gray-700 mb-4 sm:mb-0">
                                Showing <span class="font-medium">{{ $requests->firstItem() }}</span> to 
                                <span class="font-medium">{{ $requests->lastItem() }}</span> of 
                                <span class="font-medium">{{ $requests->total() }}</span> results
                            </div>
                            <div class="flex items-center space-x-2">
                                @if($requests->onFirstPage())
                                    <span class="relative inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-300 bg-white cursor-not-allowed">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        Previous
                                    </span>
                                @else
                                    <a href="{{ $requests->withQueryString()->previousPageUrl() }}" 
                                       class="relative inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                        </svg>
                                        Previous
                                    </a>
                                @endif

                                @if($requests->hasMorePages())
                                    <a href="{{ $requests->withQueryString()->nextPageUrl() }}" 
                                       class="relative inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                        Next
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </a>
                                @else
                                    <span class="relative inline-flex items-center px-3 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-300 bg-white cursor-not-allowed">
                                        Next
                                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Footer Note -->
            <div class="mt-6 text-center text-sm text-gray-500 px-4">
                <p>All partnership requests are reviewed within 24-48 business hours. Please ensure proper documentation is provided.</p>
            </div>
        </div>
    </div>

    <!-- Request Details Modal -->
    <div id="requestModal" class="fixed inset-0 bg-black bg-opacity-50 overflow-y-auto h-full w-full z-50 hidden" onclick="if(event.target===this) closeRequestModal()">
        <div class="relative top-10 mx-auto p-0 w-full max-w-2xl mb-10" onclick="event.stopPropagation()">
            <div class="bg-white rounded-xl shadow-2xl overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black">
                    <h3 class="text-lg font-semibold text-white">Partnership Request Details</h3>
                    <p class="text-sm text-gray-300 mt-0.5">All information from database</p>
                </div>
                <div id="requestModalBody" class="p-6 max-h-[70vh] overflow-y-auto space-y-4">
                    <div class="flex justify-center py-8">
                        <svg class="animate-spin h-8 w-8 text-red-600" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </div>
                </div>
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <button type="button" onclick="closeRequestModal()"
                            class="w-full px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-800 font-medium">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>
    <style>
    /* Custom Scrollbar */
    .overflow-x-auto::-webkit-scrollbar {
        height: 8px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 4px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: linear-gradient(to right, #dc2626, #000);
        border-radius: 4px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(to right, #b91c1c, #1f2937);
    }
    
    /* Gradient Borders */
    .border-gradient {
        border: 1px solid transparent;
        background: linear-gradient(white, white) padding-box,
                    linear-gradient(to right, #dc2626, #000) border-box;
    }
    
    /* Hover Effects */
    tr:hover {
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transform: translateY(-2px);
        transition: all 0.2s ease-in-out;
    }
    
    /* Smooth Animations */
    button, a, input, select, textarea {
        transition: all 0.2s ease-in-out;
    }
    
    /* Status Badge Animation */
    @keyframes pulse {
        0%, 100% {
            opacity: 1;
        }
        50% {
            opacity: 0.7;
        }
    }
    
    .bg-yellow-100 {
        animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
    }
    
    /* File Upload Custom */
    input[type="file"]::file-selector-button {
        background: linear-gradient(to right, #059669, #10b981);
        color: white;
        border: none;
        padding: 0.5rem 1rem;
        border-radius: 9999px;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    input[type="file"]::file-selector-button:hover {
        background: linear-gradient(to right, #047857, #0d966d);
        transform: scale(1.05);
    }
    </style>

        <script>
        (function () {
            let activePanel = null;
            let activeTrigger = null;

            function positionPanel(panel, trigger) {
                // Pindah ke body supaya lepas dari semua stacking context
                if (panel.parentNode !== document.body) {
                    document.body.appendChild(panel);
                }

                const rect   = trigger.getBoundingClientRect();
                const pw     = 320;
                const margin = 8;
                const spaceBelow = window.innerHeight - rect.bottom - margin;
                const spaceAbove = rect.top - margin;

                // Horizontal: jangan melampaui tepi kanan layar
                let left = rect.left;
                if (left + pw > window.innerWidth - 8) {
                    left = window.innerWidth - pw - 8;
                }

                panel.style.left  = left + 'px';
                panel.style.width = pw + 'px';

                if (spaceBelow >= 180 || spaceBelow >= spaceAbove) {
                    panel.style.top    = (rect.bottom + margin) + 'px';
                    panel.style.bottom = 'auto';
                } else {
                    panel.style.bottom = (window.innerHeight - rect.top + margin) + 'px';
                    panel.style.top    = 'auto';
                }
            }

            window.toggleDocDropdown = function (id, trigger) {
                const panel = document.getElementById(id);
                if (!panel) return;

                // Tutup yang sedang aktif
                if (activePanel && activePanel !== panel) {
                    activePanel.classList.add('hidden');
                    if (activeTrigger) {
                        activeTrigger.querySelector('.doc-chevron').style.transform = '';
                    }
                }

                if (!panel.classList.contains('hidden')) {
                    // Tutup yang diklik
                    panel.classList.add('hidden');
                    trigger.querySelector('.doc-chevron').style.transform = '';
                    activePanel   = null;
                    activeTrigger = null;
                } else {
                    // Buka
                    panel.classList.remove('hidden');
                    positionPanel(panel, trigger);
                    trigger.querySelector('.doc-chevron').style.transform = 'rotate(180deg)';
                    activePanel   = panel;
                    activeTrigger = trigger;
                }
            };

            // Tutup saat klik di luar
            document.addEventListener('click', function (e) {
                if (!activePanel) return;
                if (!activePanel.contains(e.target) && !e.target.closest('.doc-trigger')) {
                    activePanel.classList.add('hidden');
                    if (activeTrigger) {
                        activeTrigger.querySelector('.doc-chevron').style.transform = '';
                    }
                    activePanel   = null;
                    activeTrigger = null;
                }
            });

            // Tutup saat Escape
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && activePanel) {
                    activePanel.classList.add('hidden');
                    if (activeTrigger) {
                        activeTrigger.querySelector('.doc-chevron').style.transform = '';
                    }
                    activePanel   = null;
                    activeTrigger = null;
                }
            });

            // Reposition saat scroll / resize
            function reposition() {
                if (activePanel && activeTrigger) {
                    positionPanel(activePanel, activeTrigger);
                }
            }
            window.addEventListener('scroll', reposition, true);
            window.addEventListener('resize', reposition);
        })();
        </script>
</x-app-layout>