<!-- resources/views/admin/vendors/edit.blade.php -->

<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.vendors.show', $vendor) }}" class="p-2 hover:bg-gray-200 rounded-lg transition">
                        <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Edit Vendor</h1>
                        <p class="text-sm text-gray-600">Update vendor information</p>
                    </div>
                </div>
            </div>
            
            <!-- Edit Form -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <h2 class="text-lg font-semibold text-white">Edit {{ $vendor->nama_perusahaan }}</h2>
                </div>
                
                <div class="p-6">
                    <form method="POST" action="{{ route('admin.vendors.update', $vendor) }}" class="space-y-6">
                        @csrf
                        @method('PUT')
                        
                        <!-- User Account Section -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">User Account</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Name</label>
                                    <input type="text" name="name" value="{{ old('name', $vendor->user->name ?? '') }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                           required>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
                                    <input type="email" name="email" value="{{ old('email', $vendor->user->email ?? '') }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                           required>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Company Information -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Company Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- ... fields sebelumnya ... -->
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Company Name</label>
                                    <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan', $vendor->nama_perusahaan) }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                           required>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Company Type</label>
                                    <input type="text" name="company_type" value="{{ old('company_type', $vendor->company_type) }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                           required>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Ownership Type</label>
                                    <select name="ownership_type" 
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                            required>
                                        <option value="">Select</option>
                                        <option value="swasta_nasional" {{ old('ownership_type', $vendor->ownership_type) == 'swasta_nasional' ? 'selected' : '' }}>Swasta Nasional</option>
                                        <option value="swasta_asing" {{ old('ownership_type', $vendor->ownership_type) == 'swasta_asing' ? 'selected' : '' }}>Swasta Asing</option>
                                        <option value="join_venture" {{ old('ownership_type', $vendor->ownership_type) == 'join_venture' ? 'selected' : '' }}>Join Venture</option>
                                        <option value="bumn" {{ old('ownership_type', $vendor->ownership_type) == 'bumn' ? 'selected' : '' }}>BUMN</option>
                                        <option value="bumd" {{ old('ownership_type', $vendor->ownership_type) == 'bumd' ? 'selected' : '' }}>BUMD</option>
                                        <option value="yayasan" {{ old('ownership_type', $vendor->ownership_type) == 'yayasan' ? 'selected' : '' }}>Yayasan</option>
                                        <option value="perorangan" {{ old('ownership_type', $vendor->ownership_type) == 'perorangan' ? 'selected' : '' }}>Perorangan</option>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">NPWP</label>
                                    <input type="text" name="npwp" value="{{ old('npwp', $vendor->npwp) }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                           required>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Vendor Rating</label>
                                    <select name="vendor_rating" 
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                        <option value="">Select</option>
                                        <option value="A" {{ old('vendor_rating', $vendor->vendor_rating) == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ old('vendor_rating', $vendor->vendor_rating) == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="C" {{ old('vendor_rating', $vendor->vendor_rating) == 'C' ? 'selected' : '' }}>C</option>
                                        <option value="D" {{ old('vendor_rating', $vendor->vendor_rating) == 'D' ? 'selected' : '' }}>D</option>
                                    </select>
                                </div>

                                {{-- FIELD EXPIRED AT --}}
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Expiration Date <span class="text-red-500">*</span>
                                    </label>
                                    <input type="date" 
                                           name="expired_at" 
                                           value="{{ old('expired_at', $vendor->expired_at ? \Carbon\Carbon::parse($vendor->expired_at)->format('Y-m-d') : '') }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                           required>
                                    <p class="text-xs text-gray-500 mt-1">
                                        Set vendor expiration date. Vendor will be automatically archived after this date.
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                                        Registration Date
                                    </label>
                                    <input type="date" 
                                        name="registration_date" 
                                        value="{{ old('registration_date', $vendor->registration_date ? \Carbon\Carbon::parse($vendor->registration_date)->format('Y-m-d') : '') }}" 
                                        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                    <p class="text-xs text-gray-500 mt-1">
                                        Date when vendor registered (for renewal tracking)
                                    </p>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Vendor Status</label>
                                    <select name="vendor_status" 
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                            required>
                                        <option value="active" {{ old('vendor_status', $vendor->vendor_status) == 'active' ? 'selected' : '' }}>Active</option>
                                        <option value="expired" {{ old('vendor_status', $vendor->vendor_status) == 'expired' ? 'selected' : '' }}>Expired</option>
                                        <option value="updated" {{ old('vendor_status', $vendor->vendor_status) == 'updated' ? 'selected' : '' }}>Updated</option>
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Classification</label>
                                    <input type="text" name="klasifikasi_vendor" value="{{ old('klasifikasi_vendor', $vendor->klasifikasi_vendor) }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                           required>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Website</label>
                                    <input type="url" name="website" value="{{ old('website', $vendor->website) }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Address Information -->
                        <div class="border-b border-gray-200 pb-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Address Information</h3>
                            <!-- ... address fields ... -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="col-span-2">
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Address</label>
                                    <textarea name="alamat" rows="3" 
                                              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                              required>{{ old('alamat', $vendor->alamat) }}</textarea>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">City</label>
                                    <input type="text" name="kota" value="{{ old('kota', $vendor->kota) }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                           required>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Postal Code</label>
                                    <input type="text" name="postal_code" value="{{ old('postal_code', $vendor->postal_code) }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                           required>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Country</label>
                                    <input type="text" name="country" value="{{ old('country', $vendor->country) }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                           required>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-2">Fax</label>
                                    <input type="text" name="fax" value="{{ old('fax', $vendor->fax) }}" 
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Status -->
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Verification Status</h3>
                            <div>
                                <select name="status_verifikasi" 
                                        class="w-full md:w-64 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                                        required>
                                    <option value="draft" {{ old('status_verifikasi', $vendor->status_verifikasi) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="pending" {{ old('status_verifikasi', $vendor->status_verifikasi) == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ old('status_verifikasi', $vendor->status_verifikasi) == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ old('status_verifikasi', $vendor->status_verifikasi) == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                            <a href="{{ route('admin.vendors.show', $vendor) }}" 
                               class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition">
                                Cancel
                            </a>
                            <button type="submit" 
                                    class="px-6 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold rounded-lg shadow-lg hover:from-red-700 hover:to-red-800 transition">
                                Update Vendor
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>