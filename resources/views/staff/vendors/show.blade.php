<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Header dengan Tema Merah-Hitam -->
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-4">
                <!-- Back Button -->
                <a href="{{ route('staff.vendors.index') }}"
                class="w-10 h-10 flex items-center justify-center rounded-xl bg-white border border-gray-200 hover:border-red-500 hover:text-red-600 transition-all shadow-sm group">
                    <svg class="w-5 h-5 text-gray-500 group-hover:text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>

                <!-- Vendor Info -->
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">{{ $vendor->nama_perusahaan }}</h1>
                    <div class="flex flex-wrap items-center gap-2 mt-1.5">
                        <!-- VEN ID -->
                        <span class="inline-flex items-center px-2.5 py-1 text-xs font-mono bg-gray-100 text-gray-700 rounded-md border border-gray-200">
                            VEN-{{ str_pad($vendor->id, 5, '0', STR_PAD_LEFT) }}
                        </span>

                        <!-- Registration Date -->
                        @if($vendor->registration_date)
                        <span class="inline-flex items-center px-2.5 py-1 text-xs bg-blue-50 text-blue-700 rounded-md border border-blue-200">
                            <svg class="w-3.5 h-3.5 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span class="font-medium">Reg:</span> {{ $vendor->registration_date->format('d M Y') }}
                        </span>
                        @endif

                        <!-- Expired Date -->
                        @if($vendor->expired_at)
                        <span class="inline-flex items-center px-2.5 py-1 text-xs {{ $vendor->expired_at->isPast() ? 'bg-red-50 text-red-700 border-red-200' : 'bg-green-50 text-green-700 border-green-200' }} rounded-md border">
                            <svg class="w-3.5 h-3.5 mr-1 {{ $vendor->expired_at->isPast() ? 'text-red-500' : 'text-green-500' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span class="font-medium">Exp:</span> {{ $vendor->expired_at->format('d M Y') }}
                            @if($vendor->expired_at->isPast())
                                <span class="ml-1 font-medium">(Expired)</span>
                            @endif
                        </span>
                        @endif
                    </div>
                </div>
            </div>
            
            <!-- Status Badge -->
            <span class="px-4 py-2 text-sm font-semibold rounded-full inline-flex items-center gap-2 shadow-sm
                @if($vendor->status_verifikasi === 'approved') bg-green-50 text-green-700 border border-green-200
                @elseif($vendor->status_verifikasi === 'rejected') bg-red-50 text-red-700 border border-red-200
                @else bg-yellow-50 text-yellow-700 border border-yellow-200 @endif">
                <span class="w-2 h-2 rounded-full
                    @if($vendor->status_verifikasi === 'approved') bg-green-500
                    @elseif($vendor->status_verifikasi === 'rejected') bg-red-500
                    @else bg-yellow-500 @endif">
                </span>
                {{ ucfirst($vendor->status_verifikasi ?? 'draft') }}
            </span>
        </div>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="mb-6 flex items-center space-x-3 p-4 bg-green-50 border border-green-200 rounded-xl text-sm text-green-700">
                    <svg class="w-5 h-5 text-green-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="mb-6 flex items-center space-x-3 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                    </svg>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            <!-- MAIN CONTENT - 2 KOLOM -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- KOLOM KIRI - 2/3 Lebar (Company, User, Contact dalam 1 Container) -->
                <div class="lg:col-span-2 space-y-6">

                    <!-- SINGLE CONTAINER untuk Company, User, Contact -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-md overflow-hidden">

                        <!-- Company Information Section -->
                        <div class="border-b border-gray-100">
                            <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black">
                                <div class="flex items-center space-x-3">
                                    <div class="p-1.5 bg-red-500/20 rounded-lg">
                                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                        </svg>
                                    </div>
                                    <h2 class="text-lg font-semibold text-white">Company Information</h2>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-4">
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Company Type</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->company_type ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor Rating</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->vendor_rating ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Ownership Type</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">{{ str_replace('_', ' ', ucwords($vendor->ownership_type ?? '-')) }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">NPWP</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->npwp ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Classification</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->klasifikasi_vendor ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">City</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->kota ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Country</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->country ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Postal Code</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->postal_code ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Fax</p>
                                        <p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->fax ?? '-' }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Website</p>
                                        @if($vendor->website)
                                            <a href="{{ $vendor->website }}" target="_blank" class="text-sm font-semibold text-blue-600 hover:underline mt-1 inline-block">{{ $vendor->website }}</a>
                                        @else
                                            <p class="text-sm font-semibold text-gray-900 mt-1">-</p>
                                        @endif
                                    </div>
                                </div>
                                <div class="mt-6 pt-6 border-t border-gray-200">
                                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">Address</p>
                                    <p class="text-sm text-gray-700">{{ $vendor->alamat ?? '-' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- User Account Section -->
                        @if($vendor->user)
                        <div class="border-b border-gray-100">
                            <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black">
                                <div class="flex items-center space-x-3">
                                    <div class="p-1.5 bg-red-500/20 rounded-lg">
                                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <h2 class="text-lg font-semibold text-white">User Account</h2>
                                </div>
                            </div>
                            <div class="p-6">
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-x-6 gap-y-4">
                                    <div><p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Name</p><p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->user->name }}</p></div>
                                    <div><p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Email</p><p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->user->email }}</p></div>
                                    <div><p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</p><p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->user->nomor_hp ?? '-' }}</p></div>
                                    <div><p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Tempat Lahir</p><p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->user->tempat_lahir ?? '-' }}</p></div>
                                    <div><p class="text-xs font-medium text-gray-500 uppercase tracking-wider">City</p><p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->user->kota ?? '-' }}</p></div>
                                    <div><p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Country</p><p class="text-sm font-semibold text-gray-900 mt-1">{{ $vendor->user->country ?? '-' }}</p></div>
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- Contact Persons Section -->
                        <div>
                            <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black">
                                <div class="flex items-center space-x-3">
                                    <div class="p-1.5 bg-red-500/20 rounded-lg">
                                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                    </div>
                                    <h2 class="text-lg font-semibold text-white">Contact Persons</h2>
                                </div>
                            </div>
                            <div class="p-6">
                                @if($vendor->contacts && $vendor->contacts->isNotEmpty())
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full">
                                            <thead>
                                                <tr class="border-b border-gray-200">
                                                    <th class="pb-2 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                                                    <th class="pb-2 text-left text-xs font-medium text-gray-500 uppercase">Email</th>
                                                    <th class="pb-2 text-left text-xs font-medium text-gray-500 uppercase">Phone</th>
                                                    <th class="pb-2 text-left text-xs font-medium text-gray-500 uppercase">Position</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-100">
                                                @foreach($vendor->contacts as $contact)
                                                    <tr class="hover:bg-gray-50 transition-colors">
                                                        <td class="py-2.5 text-sm font-medium text-gray-800">{{ $contact->nama_kontak }}</td>
                                                        <td class="py-2.5 text-sm text-gray-600">{{ $contact->email }}</td>
                                                        <td class="py-2.5 text-sm text-gray-600">{{ $contact->nomor_hp }}</td>
                                                        <td class="py-2.5 text-sm text-gray-600">{{ $contact->jabatan ?? '-' }}</td>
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
                    </div>
                </div>

                <!-- KOLOM KANAN - 1/3 Lebar (Sidebar) -->
                <div class="space-y-6">

                    <!-- Status Cards -->
                    @if($vendor->status_verifikasi == 'rejected' && $vendor->rejection_reason)
                    <div class="bg-gradient-to-br from-red-50 to-red-100/50 rounded-2xl border border-red-200 shadow-md p-5">
                        <div class="flex items-center space-x-2 mb-3">
                            <div class="w-1.5 h-6 bg-red-500 rounded-full"></div>
                            <h3 class="text-sm font-semibold text-red-800 uppercase tracking-wider">Rejection Reason</h3>
                        </div>
                        <p class="text-sm text-red-700 bg-white/80 p-3 rounded-xl border border-red-200">{{ $vendor->rejection_reason }}</p>
                    </div>
                    @endif

                    @if($vendor->status_verifikasi == 'approved' && $vendor->approved_document)
                    <div class="bg-gradient-to-br from-green-50 to-green-100/50 rounded-2xl border border-green-200 shadow-md p-5">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-2">
                                <div class="w-1.5 h-6 bg-green-500 rounded-full"></div>
                                <h3 class="text-sm font-semibold text-green-800 uppercase tracking-wider">Approval Document</h3>
                            </div>
                            <span class="text-xs bg-white px-2 py-1 rounded-full border border-green-200 text-green-700">Signed</span>
                        </div>
                        <div class="bg-white rounded-xl p-3 border border-green-200 mb-3">
                            <p class="text-xs font-medium text-gray-800 truncate">{{ basename($vendor->approved_document) }}</p>
                            <p class="text-xs text-gray-500 mt-1">Uploaded {{ $vendor->updated_at?->format('d M Y H:i') }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('staff.vendors.view-approval', $vendor) }}" target="_blank"
                               class="flex-1 text-center text-sm font-medium py-2 bg-white border border-green-300 text-green-700 rounded-xl hover:bg-green-50 transition">View</a>
                            <a href="{{ route('staff.vendors.download-approval', $vendor) }}"
                               class="flex-1 text-center text-sm font-medium py-2 bg-white border border-green-300 text-green-700 rounded-xl hover:bg-green-50 transition">Download</a>
                        </div>
                    </div>
                    @endif

                    <!-- Verification Actions (untuk pending) -->
                    @if($vendor->status_verifikasi == 'pending')
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-md overflow-hidden">
                        <div class="px-5 py-4 bg-gradient-to-r from-gray-900 to-black">
                            <h3 class="text-sm font-semibold text-white uppercase tracking-wider">Verification Actions</h3>
                        </div>
                        <div class="p-5 space-y-5">
                            <!-- Approve -->
                            <div>
                                <div class="flex items-center space-x-2 mb-3">
                                    <div class="w-1 h-5 bg-green-500 rounded-full"></div>
                                    <h4 class="text-xs font-semibold text-gray-700 uppercase">Approve Vendor</h4>
                                </div>
                                <form action="{{ route('staff.vendors.approve', $vendor) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                    @csrf
                                    <div class="bg-green-50/50 rounded-xl p-4 border border-green-100">
                                        <label class="text-xs font-medium text-gray-700 mb-2 block">
                                            Approval Document <span class="text-red-500">*</span>
                                        </label>
                                        <input type="file" name="approved_document" required accept=".pdf,.doc,.docx"
                                               class="block w-full text-xs text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-green-600 file:text-white hover:file:bg-green-700 transition">
                                        <p class="text-xs text-gray-400 mt-2">PDF, DOC, DOCX · Max 5MB</p>
                                        @error('approved_document')
                                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button type="submit"
                                            class="w-full py-3 text-sm font-semibold text-white bg-gradient-to-r from-green-600 to-green-700 rounded-xl hover:from-green-700 hover:to-green-800 transition-all shadow-md">
                                        Approve Vendor
                                    </button>
                                </form>
                            </div>
                            <!-- Divider -->
                            <div class="relative">
                                <div class="absolute inset-0 flex items-center">
                                    <div class="w-full border-t border-gray-200"></div>
                                </div>
                                <div class="relative flex justify-center">
                                    <span class="px-3 text-xs font-medium text-gray-400 bg-white">or</span>
                                </div>
                            </div>
                            <!-- Reject -->
                            <div>
                                <div class="flex items-center space-x-2 mb-3">
                                    <div class="w-1 h-5 bg-red-500 rounded-full"></div>
                                    <h4 class="text-xs font-semibold text-gray-700 uppercase">Reject Vendor</h4>
                                </div>
                                <form action="{{ route('staff.vendors.reject', $vendor) }}" method="POST" class="space-y-3">
                                    @csrf
                                    <div class="bg-red-50/50 rounded-xl p-4 border border-red-100">
                                        <label class="text-xs font-medium text-gray-700 mb-2 block">
                                            Rejection Reason <span class="text-red-500">*</span>
                                        </label>
                                        <textarea name="rejection_reason" rows="4" required
                                                  placeholder="Provide detailed reason for rejection..."
                                                  class="w-full px-3 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-transparent resize-none"></textarea>
                                        @error('rejection_reason')
                                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <button type="submit"
                                            class="w-full py-3 text-sm font-semibold text-white bg-gradient-to-r from-red-600 to-red-700 rounded-xl hover:from-red-700 hover:to-red-800 transition-all shadow-md">
                                        Reject Vendor
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Quick Stats -->
                    <div class="bg-white rounded-2xl border border-gray-200 shadow-md p-5">
                        <div class="flex items-center space-x-2 mb-4">
                            <div class="w-1 h-5 bg-red-500 rounded-full"></div>
                            <h3 class="text-sm font-semibold text-gray-800">Document Summary</h3>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                                <span class="text-sm font-medium text-gray-700">Legal Documents</span>
                                <span class="text-sm font-bold text-gray-900">{{ $vendor->legalDocuments->count() }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                                <span class="text-sm font-medium text-gray-700">Support Documents</span>
                                <span class="text-sm font-bold text-gray-900">{{ $vendor->supportDocuments->count() }}</span>
                            </div>
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                                <span class="text-sm font-medium text-gray-700">Contact Persons</span>
                                <span class="text-sm font-bold text-gray-900">{{ $vendor->contacts->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dokumen Section (Lebar Penuh) - LEGAL & SUPPORT dalam 1 CONTAINER -->
            <div class="mt-8">
                <div class="bg-white rounded-2xl border border-gray-200 shadow-md overflow-hidden">

                    <!-- Legal Documents Section -->
                    <div class="border-b border-gray-100">
                        <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="p-1.5 bg-red-500/20 rounded-lg">
                                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                    </div>
                                    <h2 class="text-lg font-semibold text-white">Legal Documents</h2>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="px-3 py-1 bg-red-500/20 text-red-400 text-xs font-semibold rounded-full border border-red-500/30">
                                        {{ $vendor->legalDocuments->where('is_active', true)->count() }} active
                                    </span>
                                    @if($vendor->legalDocuments->where('is_active', false)->count() > 0)
                                    <span class="px-3 py-1 bg-gray-500/20 text-gray-400 text-xs font-semibold rounded-full border border-gray-500/30">
                                        {{ $vendor->legalDocuments->where('is_active', false)->count() }} archived
                                    </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="p-6">
                            @php
                                $activeLegalDocs = $vendor->legalDocuments->where('is_active', true);
                                $archivedLegalDocs = $vendor->legalDocuments->where('is_active', false);
                            @endphp

                            @if($activeLegalDocs->isNotEmpty())
                                <div class="mb-6">
                                    <h4 class="text-sm font-medium text-gray-700 mb-3">Active Documents</h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                        @foreach($activeLegalDocs as $doc)
                                            @include('staff.vendors.partials.document-card', ['doc' => $doc, 'type' => 'legal'])
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($archivedLegalDocs->isNotEmpty())
                                <div>
                                    <h4 class="text-sm font-medium text-gray-500 mb-3 flex items-center">
                                        <svg class="w-4 h-4 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8" />
                                        </svg>
                                        Archived Documents
                                    </h4>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 opacity-60">
                                        @foreach($archivedLegalDocs as $doc)
                                            @include('staff.vendors.partials.document-card', ['doc' => $doc, 'type' => 'legal', 'archived' => true])
                                        @endforeach
                                    </div>
                                    <p class="text-xs text-gray-400 mt-2">*Dokumen ini diarsipkan karena vendor telah expired</p>
                                </div>
                            @endif

                            @if($activeLegalDocs->isEmpty() && $archivedLegalDocs->isEmpty())
                                <div class="text-center py-12">
                                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p class="mt-4 text-sm text-gray-500">No legal documents uploaded.</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Support Documents Section -->
                    <div>
                        <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-3">
                                    <div class="p-1.5 bg-red-500/20 rounded-lg">
                                        <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <h2 class="text-lg font-semibold text-white">Support Documents</h2>
                                </div>
                                <span class="px-3 py-1 bg-red-500/20 text-red-400 text-xs font-semibold rounded-full border border-red-500/30">
                                    {{ $vendor->supportDocuments->count() }} files
                                </span>
                            </div>
                        </div>
                        <div class="p-6">
                            @if($vendor->supportDocuments && $vendor->supportDocuments->isNotEmpty())
                                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                                    @foreach($vendor->supportDocuments as $doc)
                                        <div class="bg-gray-50 rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition-all group">
                                            <div class="px-4 py-3 bg-gradient-to-r from-gray-100 to-gray-50 border-b border-gray-200">
                                                <div class="flex items-center justify-between">
                                                    <span class="text-sm font-semibold text-gray-800 uppercase">{{ str_replace('_', ' ', $doc->type) }}</span>
                                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium
                                                        @if($doc->status === 'approved') bg-green-100 text-green-700 border border-green-200
                                                        @elseif($doc->status === 'rejected') bg-red-100 text-red-700 border border-red-200
                                                        @else bg-yellow-100 text-yellow-700 border border-yellow-200 @endif">
                                                        {{ ucfirst($doc->status) }}
                                                    </span>
                                                </div>
                                            </div>
                                            <div class="p-4">
                                                <p class="text-xs text-gray-500 mb-3">{{ $doc->created_at->format('d M Y') }}</p>
                                                <div class="flex items-center space-x-2">
                                                    <a href="{{ route('staff.vendors.support.view', $doc) }}" target="_blank"
                                                       class="flex-1 text-center text-xs font-medium py-1.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">View</a>
                                                    <a href="{{ route('staff.vendors.support.download', $doc) }}"
                                                       class="flex-1 text-center text-xs font-medium py-1.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">Download</a>
                                                </div>
                                                @if($doc->status === 'pending')
                                                    <div class="mt-3 pt-2 border-t border-gray-200 flex justify-center space-x-4">
                                                        <form action="{{ route('staff.vendors.support.approve', $doc) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" class="text-xs text-green-600 hover:text-green-800 font-medium">Approve</button>
                                                        </form>
                                                        <span class="text-gray-300">|</span>
                                                        <form action="{{ route('staff.vendors.support.reject', $doc) }}" method="POST" class="inline">
                                                            @csrf
                                                            <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Reject</button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-12">
                                    <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p class="mt-4 text-sm text-gray-500">No support documents uploaded.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Note -->
            <div class="mt-8 text-center">
                <p class="text-xs text-gray-400">Vendor verification processed on {{ now()->format('d F Y H:i') }}</p>
            </div>
        </div>
    </div>

    <style>
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; border-radius: 3px; }
        ::-webkit-scrollbar-thumb { background: linear-gradient(to bottom, #dc2626, #000); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: linear-gradient(to bottom, #b91c1c, #1f2937); }

        button, a { transition: all 0.2s ease-in-out; }
        .group:hover .group-hover\:scale-110 { transform: scale(1.1); }
    </style>
</x-app-layout>