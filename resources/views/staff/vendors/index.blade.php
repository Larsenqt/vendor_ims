<x-app-layout>
    <div class="min-h-screen bg-gray-50">
        <div class="max-w-full mx-auto py-6 px-4 sm:px-6 lg:px-8">

            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Vendor Verification</h1>
                        <p class="mt-1 text-sm text-gray-600">Review and manage vendor verification requests</p>
                    </div>
                    <form method="GET" action="{{ route('staff.vendors.index') }}" class="flex flex-wrap gap-2">
                        <input type="search" name="search" value="{{ request('search') }}"
                            placeholder="Search vendors..."
                            class="pl-4 pr-4 py-2 border border-gray-300 rounded-lg w-56 text-sm">
                        <select name="status" class="border rounded-lg px-3 py-2 text-sm">
                            <option value="all"      {{ request('status', 'all') === 'all'   ? 'selected' : '' }}>All Status</option>
                            <option value="pending"  {{ request('status') === 'pending'      ? 'selected' : '' }}>Pending</option>
                            <option value="approved" {{ request('status') === 'approved'     ? 'selected' : '' }}>Approved</option>
                            <option value="rejected" {{ request('status') === 'rejected'     ? 'selected' : '' }}>Rejected</option>
                        </select>
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm">Filter</button>
                        @if(request('status') || request('search'))
                            <a href="{{ route('staff.vendors.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition text-sm">Clear</a>
                        @endif
                    </form>
                </div>

                <!-- Stats Cards -->
                <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-3">
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6 flex items-center">
                            <div class="flex-shrink-0 bg-red-100 p-3 rounded-lg">
                                <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Pending Review</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $pendingCount }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6 flex items-center">
                            <div class="flex-shrink-0 bg-green-100 p-3 rounded-lg">
                                <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Approved</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $approvedCount }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="px-4 py-5 sm:p-6 flex items-center">
                            <div class="flex-shrink-0 bg-gray-100 p-3 rounded-lg">
                                <svg class="h-6 w-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Rejected</p>
                                <p class="text-lg font-semibold text-gray-900">{{ $rejectedCount }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-lg flex items-start gap-3">
                    <svg class="h-5 w-5 text-green-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-lg flex items-start gap-3">
                    <svg class="h-5 w-5 text-red-400 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                    </svg>
                    <p class="text-sm font-medium text-red-800">{{ session('error') }}</p>
                </div>
            @endif

            <!-- Main Table -->
            <div class="bg-white shadow-2xl rounded-xl overflow-hidden border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-900 to-black">
                    <h3 class="text-lg font-semibold text-white">Vendor Applications</h3>
                    <p class="text-sm text-gray-300 mt-1">Manage all vendor verification requests</p>
                </div>

                <div class="w-full overflow-x-auto">
                    <table class="w-full divide-y divide-gray-200" style="min-width:900px; table-layout:fixed">
                        <colgroup>
                            <col style="width:200px"> {{-- Company --}}
                            <col style="width:150px"> {{-- Location --}}
                            <col style="width:90px">  {{-- Class --}}
                            <col style="width:155px"> {{-- Status Registrasi --}}
                            <col style="width:155px"> {{-- Status Expired --}}
                            <col style="width:130px"> {{-- Approval Doc --}}
                            <col style="width:90px">  {{-- Action — cukup untuk tombol "View" --}}
                        </colgroup>

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Company</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Vendor</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Class</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status Registrasi</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Tanggal Expired</th>
                                <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Approval Doc</th>
                                <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-100">
                            @forelse($vendors as $vendor)
                                <tr class="hover:bg-gray-50 transition-colors duration-150">

                                    {{-- Company --}}
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-2.5">
                                            <div class="flex-shrink-0 h-9 w-9 bg-gradient-to-br from-red-500 to-red-700 rounded-lg flex items-center justify-center">
                                                <span class="text-white font-bold text-xs uppercase">{{ substr($vendor->nama_perusahaan, 0, 2) }}</span>
                                            </div>
                                                <div class="min-w-0">
                                                    <p class="text-sm font-semibold text-gray-900 truncate" title="{{ $vendor->nama_perusahaan }}">
                                                        {{ $vendor->nama_perusahaan }}
                                                    </p>
                                                    <p class="text-[11px] text-gray-400 mt-0.5">
                                                        VEND-{{ str_pad($vendor->id, 4, '0', STR_PAD_LEFT) }}
                                                    </p>
                                                    <div class="mt-1 flex items-center gap-1">
                                                        <span class="text-[11px] text-gray-500">Rating</span>
                                                        @php
                                                            $rating = $vendor->vendor_rating ?? '-';
                                                            $ratingStyle = match($rating) {
                                                                'A' => 'bg-emerald-100 text-emerald-700 ring-1 ring-emerald-400',
                                                                'B' => 'bg-blue-100 text-blue-700 ring-1 ring-blue-400',
                                                                'C' => 'bg-amber-100 text-amber-700 ring-1 ring-amber-400',
                                                                'D' => 'bg-red-100 text-red-700 ring-1 ring-red-400',
                                                                default => 'bg-gray-100 text-gray-500 ring-1 ring-gray-300',
                                                            };
                                                        @endphp
                                                        <span class="ml-1 px-2 py-0.5 text-xs font-bold rounded {{ $ratingStyle }}">
                                                            {{ $rating }}
                                                        </span>
                                                    </div>
                                                </div>
                                        </div>
                                    </td>
                                    {{-- Location --}}
                                    <td class="px-4 py-3">
                                        <p class="text-sm text-gray-800 leading-snug break-words">{{ $vendor->alamat }}</p>
                                        <p class="text-[11px] text-gray-400 mt-0.5">{{ $vendor->kota }}</p>
                                    </td>
                                    {{-- Classification --}}
                                    <td class="px-4 py-3">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                                            {{ $vendor->klasifikasi_vendor == 'Premium'  ? 'bg-red-100 text-red-800'   :
                                              ($vendor->klasifikasi_vendor == 'Standard' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-700') }}">
                                            {{ $vendor->klasifikasi_vendor ?? '—' }}
                                        </span>
                                    </td>

                                    {{-- Registrasi --}}
                                    <td class="px-4 py-3">
                                        @if($vendor->status_verifikasi == 'pending')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 flex-shrink-0"></span>
                                                Pending
                                            </span>
                                            <p class="text-[11px] text-gray-400 mt-1 pl-1">
                                                {{ \Carbon\Carbon::parse($vendor->created_at)->diffForHumans() }}
                                            </p>

                                            @elseif($vendor->status_verifikasi == 'draft')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200 whitespace-nowrap">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-yellow-500 flex-shrink-0"></span>
                                                Draft
                                            </span>
                                            @if($vendor->verified_at)
                                                <p class="text-[11px] text-gray-400 mt-1 pl-1">
                                                    {{ \Carbon\Carbon::parse($vendor->verified_at)->format('d M Y') }}
                                                </p>
                                            @endif

                                        @elseif($vendor->status_verifikasi == 'approved')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-green-500 flex-shrink-0"></span>
                                                Approved
                                            </span>
                                            @if($vendor->verified_at)
                                                <p class="text-[11px] text-gray-400 mt-1 pl-1">
                                                    {{ \Carbon\Carbon::parse($vendor->verified_at)->format('d M Y') }}
                                                </p>
                                            @endif

                                        @elseif($vendor->status_verifikasi == 'rejected')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 flex-shrink-0"></span>
                                                Rejected
                                            </span>
                                            @if($vendor->rejection_reason)
                                                <p class="text-[11px] text-red-400 mt-1 pl-1 truncate" title="{{ $vendor->rejection_reason }}">
                                                    {{ Str::limit($vendor->rejection_reason, 24) }}
                                                </p>
                                            @endif
                                        @endif
                                    </td>

                                    {{-- Expired --}}
                                    <td class="px-4 py-3">
                                        @php $vendorStatus = $vendor->vendor_status ?? 'pending'; @endphp

                                        @if($vendorStatus == 'active')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800 border border-emerald-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 flex-shrink-0"></span>
                                                {{ $vendor->expired_at ? \Carbon\Carbon::parse($vendor->expired_at)->format('d M Y') : 'Active' }}
                                            </span>
                                            @php
                                                $daysLeft = $vendor->expired_at
                                                    ? \Carbon\Carbon::now()->diffInDays($vendor->expired_at, false)
                                                    : null;
                                            @endphp
                                            @if($daysLeft !== null && $daysLeft > 0 && $daysLeft <= 30)
                                                <p class="text-[11px] text-orange-500 mt-1 pl-1 font-medium">
                                                    {{ floor($daysLeft) }} hari lagi
                                                </p>
                                            @endif

                                        @elseif($vendorStatus == 'expired')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800 border border-red-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-red-500 flex-shrink-0"></span>
                                                {{ $vendor->expired_at ? \Carbon\Carbon::parse($vendor->expired_at)->format('d M Y') : 'Expired' }}
                                            </span>
                                            <p class="text-[11px] text-red-400 mt-1 pl-1">Masa berlaku habis</p>

                                        @elseif($vendorStatus == 'updated')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 border border-blue-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500 flex-shrink-0 animate-pulse"></span>
                                                Updated
                                            </span>
                                            <p class="text-[11px] text-gray-400 mt-1 pl-1">Menunggu verifikasi</p>

                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-600 border border-gray-200 whitespace-nowrap">
                                                <span class="w-1.5 h-1.5 rounded-full bg-gray-400 flex-shrink-0"></span>
                                                Belum Daftar
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Approval --}}
                                    <td class="px-4 py-3">
                                        @if($vendor->status_verifikasi == 'approved' && $vendor->approved_document)
                                            <a href="{{ route('staff.vendors.download-approval', $vendor) }}"
                                               class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-md text-xs font-medium bg-green-50 text-green-700 border border-green-200 hover:bg-green-100 transition-colors whitespace-nowrap">
                                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                                                </svg>
                                                Download Doc
                                            </a>

                                        @elseif($vendor->status_verifikasi == 'approved')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-md text-xs font-medium bg-yellow-50 text-yellow-700 border border-yellow-200 whitespace-nowrap">
                                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                                </svg>
                                                No Document
                                            </span>

                                        @elseif($vendor->status_verifikasi == 'rejected')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-md text-xs font-medium bg-red-50 text-red-600 border border-red-200 whitespace-nowrap">
                                                <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                                Rejected
                                            </span>

                                        @else
                                            <span class="text-gray-300 text-base">—</span>
                                        @endif
                                    </td>

                                    {{-- Action --}}
                                    <td class="px-4 py-3 text-center">
                                        <a href="{{ route('staff.vendors.show', $vendor) }}"
                                           class="inline-flex items-center justify-center gap-1.5 px-3 py-1.5 text-xs font-medium rounded-md border border-gray-300 text-gray-700 bg-white hover:bg-gray-50 hover:border-gray-400 transition-colors whitespace-nowrap">
                                            <svg class="w-3.5 h-3.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            View
                                        </a>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-6 py-14 text-center">
                                        <svg class="mx-auto h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <h3 class="mt-3 text-sm font-medium text-gray-800">No vendors found</h3>
                                        <p class="mt-1 text-sm text-gray-400">No vendor matches the current filter.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if($vendors->hasPages())
                    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50 flex items-center justify-between">
                        <p class="text-sm text-gray-600">
                            Showing <span class="font-medium">{{ $vendors->firstItem() }}</span>–<span class="font-medium">{{ $vendors->lastItem() }}</span>
                            of <span class="font-medium">{{ $vendors->total() }}</span>
                        </p>
                        <div class="flex gap-2">
                            @if($vendors->onFirstPage())
                                <span class="px-4 py-2 border border-gray-200 text-sm rounded-md text-gray-300 bg-white cursor-not-allowed">Previous</span>
                            @else
                                <a href="{{ $vendors->withQueryString()->previousPageUrl() }}" class="px-4 py-2 border border-gray-300 text-sm rounded-md text-gray-700 bg-white hover:bg-gray-50">Previous</a>
                            @endif
                            @if($vendors->hasMorePages())
                                <a href="{{ $vendors->withQueryString()->nextPageUrl() }}" class="px-4 py-2 border border-gray-300 text-sm rounded-md text-gray-700 bg-white hover:bg-gray-50">Next</a>
                            @else
                                <span class="px-4 py-2 border border-gray-200 text-sm rounded-md text-gray-300 bg-white cursor-not-allowed">Next</span>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <p class="mt-6 text-center text-sm text-gray-400">All vendor verifications are processed within 24–48 business hours.</p>
        </div>
    </div>

    <style>
        tr { transition: background-color 0.15s ease; }
        @keyframes pulse { 0%,100%{opacity:1} 50%{opacity:.5} }
        .animate-pulse { animation: pulse 1.5s ease-in-out infinite; }
    </style>
</x-app-layout>