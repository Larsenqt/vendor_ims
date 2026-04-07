{{-- resources/views/vendor/profile/edit.blade.php --}}

@php
    // Profile company bisa diedit hanya jika status DRAFT atau REJECTED
    $canEditProfile = in_array($vendor->status_verifikasi, ['draft', 'rejected']);
    
    // Dokumen BISA diupload dalam keadaan APAPUN (termasuk approved)
    $canUploadDocuments = true; // SELALU TRUE
    
    // Dokumen bisa dihapus jika status bukan approved
    $canDeleteDocuments = $vendor->status_verifikasi !== 'approved';
    
    $companyTypeOptions = ['PT', 'CV', 'UD', 'Co., Ltd'];
    $companyTypeValue = old('company_type');
    if ($companyTypeValue === null && isset($vendor->company_type)) {
        $companyTypeValue = in_array($vendor->company_type, $companyTypeOptions) ? $vendor->company_type : 'Lainnya';
    }
    $companyTypeValue = $companyTypeValue ?? '';
@endphp

<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8" x-data="{ 
        step: {{ (int) request('step', 1) }},
        companyTypeOther: false,
        companyTypeValue: {!! Js::from($companyTypeValue) !!}
    }" x-init="companyTypeOther = (companyTypeValue === 'Lainnya')">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-gradient-to-r from-red-600 to-black rounded-xl shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                </path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Vendor Registration</h1>
                            <p class="text-sm text-gray-600 mt-1">Complete your profile in 4 steps</p>
                        </div>
                    </div>
                    
                    <!-- Status Badge -->
                    @php
                        $statusConfig = [
                            'approved' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'label' => 'Verified', 'icon' => 'check-circle'],
                            'rejected' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'label' => 'Rejected', 'icon' => 'x-circle'],
                            'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'label' => 'Pending Review', 'icon' => 'clock'],
                            'draft' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'label' => 'Draft', 'icon' => 'edit'],
                        ];
                        $status = $statusConfig[$vendor->status_verifikasi] ?? $statusConfig['draft'];
                    @endphp
                    
                    <span class="inline-flex items-center px-4 py-2 rounded-full text-sm font-semibold {{ $status['bg'] }} {{ $status['text'] }} shadow-sm">
                        <span class="w-2 h-2 bg-{{ explode('-', $status['text'])[1] }}-500 rounded-full mr-2 animate-pulse"></span>
                        {{ $status['label'] }}
                    </span>
                </div>

                {{-- INFO STATUS EDIT --}}
                @if(!$canEditProfile && $vendor->status_verifikasi !== 'approved')
                    <div class="mt-4 rounded-lg bg-blue-50 border border-blue-200 px-4 py-2 text-sm text-blue-800">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span><strong>Status {{ strtoupper($vendor->status_verifikasi) }}.</strong> Company profile cannot be edited while under review. You can still add or update documents.</span>
                        </div>
                    </div>
                @endif

                @if($vendor->status_verifikasi === 'rejected')
                    <div class="mt-4 rounded-lg bg-orange-50 border border-orange-200 px-4 py-2 text-sm text-orange-800">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span><strong>Profile Rejected.</strong> Please update your information and upload required documents, then submit again for verification.</span>
                        </div>
                    </div>
                @endif

                @if($vendor->status_verifikasi === 'approved')
                    <div class="mt-4 rounded-lg bg-green-50 border border-green-200 px-4 py-2 text-sm text-green-800">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <span><strong>Profile Verified.</strong> Company information cannot be edited. You can still upload additional documents and Contact Number.</span>
                        </div>
                    </div>
                @endif

                <!-- Progress Steps (4 steps) -->
                <div class="mt-8">
                    <div class="flex items-center justify-between">
                        <!-- Step 1: Company -->
                        <div class="flex items-center flex-1 min-w-0">
                            <div class="flex items-center relative flex-shrink-0">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center shadow-lg transition-all duration-300"
                                     :class="step >= 1 ? 'bg-gradient-to-r from-red-600 to-red-700 text-white' : 'bg-gray-200 text-gray-600'">
                                    <span class="font-bold text-sm" x-show="step > 1"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></span>
                                    <span class="font-bold text-sm" x-show="step === 1">1</span>
                                </div>
                                <div class="ml-2">
                                    <p class="text-xs font-medium text-gray-500">Step 1</p>
                                    <p class="text-xs font-semibold truncate" :class="step >= 1 ? 'text-red-600' : 'text-gray-400'">Company</p>
                                </div>
                            </div>
                            <div class="flex-1 mx-2 h-1 bg-gray-200 rounded-full min-w-[20px]"><div class="h-1 bg-gradient-to-r from-red-600 to-red-700 rounded-full transition-all duration-500" :style="`width: ${step > 1 ? '100%' : '0%'}`"></div></div>
                        </div>
                        <!-- Step 2: Contact -->
                        <div class="flex items-center flex-1 min-w-0">
                            <div class="flex items-center relative flex-shrink-0">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center shadow-lg transition-all duration-300"
                                     :class="step >= 2 ? 'bg-gradient-to-r from-red-600 to-red-700 text-white' : 'bg-gray-200 text-gray-600'">
                                    <span class="font-bold text-sm" x-show="step > 2"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></span>
                                    <span class="font-bold text-sm" x-show="step === 2">2</span>
                                    <span class="font-bold text-sm" x-show="step < 2">2</span>
                                </div>
                                <div class="ml-2">
                                    <p class="text-xs font-medium text-gray-500">Step 2</p>
                                    <p class="text-xs font-semibold truncate" :class="step >= 2 ? 'text-red-600' : 'text-gray-400'">Contact</p>
                                </div>
                            </div>
                            <div class="flex-1 mx-2 h-1 bg-gray-200 rounded-full min-w-[20px]"><div class="h-1 bg-gradient-to-r from-red-600 to-red-700 rounded-full transition-all duration-500" :style="`width: ${step > 2 ? '100%' : '0%'}`"></div></div>
                        </div>
                        <!-- Step 3: Legal -->
                        <div class="flex items-center flex-1 min-w-0">
                            <div class="flex items-center relative flex-shrink-0">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center shadow-lg transition-all duration-300"
                                     :class="step >= 3 ? 'bg-gradient-to-r from-red-600 to-red-700 text-white' : 'bg-gray-200 text-gray-600'">
                                    <span class="font-bold text-sm" x-show="step > 3"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></span>
                                    <span class="font-bold text-sm" x-show="step === 3">3</span>
                                    <span class="font-bold text-sm" x-show="step < 3">3</span>
                                </div>
                                <div class="ml-2">
                                    <p class="text-xs font-medium text-gray-500">Step 3</p>
                                    <p class="text-xs font-semibold truncate" :class="step >= 3 ? 'text-red-600' : 'text-gray-400'">Legal</p>
                                </div>
                            </div>
                            <div class="flex-1 mx-2 h-1 bg-gray-200 rounded-full min-w-[20px]"><div class="h-1 bg-gradient-to-r from-red-600 to-red-700 rounded-full transition-all duration-500" :style="`width: ${step > 3 ? '100%' : '0%'}`"></div></div>
                        </div>
                        <!-- Step 4: Support -->
                        <div class="flex items-center flex-shrink-0">
                            <div class="flex items-center relative">
                                <div class="w-10 h-10 rounded-full flex items-center justify-center shadow-lg transition-all duration-300"
                                     :class="step >= 4 ? 'bg-gradient-to-r from-red-600 to-red-700 text-white' : 'bg-gray-200 text-gray-600'">
                                    <span class="font-bold text-sm" x-show="step > 4"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg></span>
                                    <span class="font-bold text-sm" x-show="step === 4">4</span>
                                    <span class="font-bold text-sm" x-show="step < 4">4</span>
                                </div>
                                <div class="ml-2">
                                    <p class="text-xs font-medium text-gray-500">Step 4</p>
                                    <p class="text-xs font-semibold" :class="step >= 4 ? 'text-red-600' : 'text-gray-400'">Support & Submit</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 1: Company only -->
            <div x-show="step === 1" x-cloak>
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <h2 class="text-lg font-semibold text-white">Company Information</h2>
                        <p class="text-sm text-gray-300 mt-1">
                            Fill in your company details, then click Save & Next
                            @if(!$canEditProfile && $vendor->status_verifikasi !== 'approved')
                                <span class="text-yellow-400 ml-2">(Read-only - under review)</span>
                            @elseif($vendor->status_verifikasi === 'approved')
                                <span class="text-green-400 ml-2">(Verified - cannot edit)</span>
                            @endif
                        </p>
                    </div>
                    
                    <div class="p-6">
                        <form method="POST" action="{{ route('vendor.profile.update') }}" class="space-y-6">
                            @csrf
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Company Name -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        Company Name <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           name="nama_perusahaan"
                                           value="{{ old('nama_perusahaan', $vendor->nama_perusahaan) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                           placeholder="PT. Contoh Abadi"
                                           {{ !$canEditProfile ? 'readonly disabled' : '' }}>
                                </div>

                                <!-- Company Type -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        Company Type <span class="text-red-500">*</span>
                                    </label>
                                    <select name="company_type" 
                                            x-model="companyTypeValue"
                                            @change="companyTypeOther = companyTypeValue === 'Lainnya'"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                            {{ !$canEditProfile ? 'disabled' : '' }}>
                                        <option value="">Select Company Type</option>
                                        <option value="PT" {{ old('company_type', $vendor->company_type) == 'PT' ? 'selected' : '' }}>PT (Perseroan Terbatas)</option>
                                        <option value="CV" {{ old('company_type', $vendor->company_type) == 'CV' ? 'selected' : '' }}>CV (Commanditaire Vennootschap)</option>
                                        <option value="UD" {{ old('company_type', $vendor->company_type) == 'UD' ? 'selected' : '' }}>UD (Usaha Dagang)</option>
                                        <option value="Co., Ltd" {{ old('company_type', $vendor->company_type) == 'Co., Ltd' ? 'selected' : '' }}>Co., Ltd (Limited Company)</option>
                                        <option value="Lainnya" {{ (old('company_type', $vendor->company_type) == 'Lainnya' || (isset($vendor->company_type) && !in_array($vendor->company_type, ['PT','CV','UD','Co., Ltd']))) ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                    
                                    <div x-show="companyTypeOther" x-cloak class="mt-2">
                                        <input type="text"
                                               name="company_type_other"
                                               value="{{ old('company_type_other', isset($vendor->company_type) && !in_array($vendor->company_type, ['PT','CV','UD','Co., Ltd','Lainnya']) ? $vendor->company_type : '') }}"
                                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                               placeholder="Specify company type (e.g. Start Up)"
                                               {{ !$canEditProfile ? 'readonly disabled' : '' }}>
                                    </div>
                                </div>

                                <!-- Ownership Type -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        Ownership Type <span class="text-red-500">*</span>
                                    </label>
                                    <select name="ownership_type" 
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                            {{ !$canEditProfile ? 'disabled' : '' }}>
                                        <option value="">Select Ownership Type</option>
                                        <option value="swasta_nasional" {{ old('ownership_type', $vendor->ownership_type) == 'swasta_nasional' ? 'selected' : '' }}>Swasta Nasional</option>
                                        <option value="swasta_asing" {{ old('ownership_type', $vendor->ownership_type) == 'swasta_asing' ? 'selected' : '' }}>Swasta Asing</option>
                                        <option value="join_venture" {{ old('ownership_type', $vendor->ownership_type) == 'join_venture' ? 'selected' : '' }}>Join Venture</option>
                                        <option value="bumn" {{ old('ownership_type', $vendor->ownership_type) == 'bumn' ? 'selected' : '' }}>BUMN</option>
                                        <option value="bumd" {{ old('ownership_type', $vendor->ownership_type) == 'bumd' ? 'selected' : '' }}>BUMD</option>
                                        <option value="yayasan" {{ old('ownership_type', $vendor->ownership_type) == 'yayasan' ? 'selected' : '' }}>Yayasan</option>
                                        <option value="perorangan" {{ old('ownership_type', $vendor->ownership_type) == 'perorangan' ? 'selected' : '' }}>Perorangan</option>
                                    </select>
                                </div>

                                <!-- NPWP -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        NPWP <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           name="npwp"
                                           value="{{ old('npwp', $vendor->npwp) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                           placeholder="00.000.000.0-000.000"
                                           {{ !$canEditProfile ? 'readonly disabled' : '' }}>
                                </div>

                                <!-- Classification -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        Vendor Classification <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           name="klasifikasi_vendor"
                                           value="{{ old('klasifikasi_vendor', $vendor->klasifikasi_vendor) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                           placeholder="e.g., Railway, Construction, IT"
                                           {{ !$canEditProfile ? 'readonly disabled' : '' }}>
                                </div>

                                <!-- Address -->
                                <div class="col-span-2 space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        Address <span class="text-red-500">*</span>
                                    </label>
                                    <textarea name="alamat"
                                              rows="3"
                                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                              placeholder="Complete address"
                                              {{ !$canEditProfile ? 'readonly disabled' : '' }}>{{ old('alamat', $vendor->alamat) }}</textarea>
                                </div>

                                <!-- City -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        City <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           name="kota"
                                           value="{{ old('kota', $vendor->kota) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                           placeholder="Jakarta"
                                           {{ !$canEditProfile ? 'readonly disabled' : '' }}>
                                </div>

                                <!-- Postal Code -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        Postal Code <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           name="postal_code"
                                           value="{{ old('postal_code', $vendor->postal_code) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                           placeholder="12345"
                                           {{ !$canEditProfile ? 'readonly disabled' : '' }}>
                                </div>

                                <!-- Country -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">
                                        Country <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           name="country"
                                           value="{{ old('country', $vendor->country) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                           placeholder="Indonesia"
                                           {{ !$canEditProfile ? 'readonly disabled' : '' }}>
                                </div>

                                <!-- Fax -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Fax</label>
                                    <input type="text"
                                           name="fax"
                                           value="{{ old('fax', $vendor->fax) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                           placeholder="(021) 1234567"
                                           {{ !$canEditProfile ? 'readonly disabled' : '' }}>
                                </div>

                                <!-- Website -->
                                <div class="space-y-2">
                                    <label class="block text-sm font-semibold text-gray-700">Website</label>
                                    <input type="url"
                                           name="website"
                                           value="{{ old('website', $vendor->website) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 {{ !$canEditProfile ? 'bg-gray-100 cursor-not-allowed' : '' }}"
                                           placeholder="https://www.example.com"
                                           {{ !$canEditProfile ? 'readonly disabled' : '' }}>
                                </div>
                            </div>

                            <div class="flex justify-end pt-6 border-t border-gray-200">
                                @if($canEditProfile)
                                    <button type="submit" 
                                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold rounded-lg shadow-lg hover:from-red-700 hover:to-red-800 transition-all">
                                        Save & Next: Contact Person
                                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                @else
                                    <button type="button" @click="step = 2; window.scrollTo(0,0)" 
                                            class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-900 to-black text-white font-semibold rounded-lg shadow-lg hover:from-gray-800 hover:to-black transition-all">
                                        Next: Contact Person
                                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </button>
                                @endif
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- STEP 2: Contact Person only -->
            <div x-show="step === 2" x-cloak>
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <h2 class="text-lg font-semibold text-white">Contact Person</h2>
                        <p class="text-sm text-gray-300 mt-1">Add at least one contact person</p>
                    </div>
                    
                    <div class="p-6">
                        <!-- Form tambah contact person - TETAP BISA DI TAMBAH untuk status selain approved -->
                        <form method="POST" action="{{ route('vendor.contacts.store') }}" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                            @csrf
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Contact Name <span class="text-red-500">*</span></label>
                                <input type="text" name="nama_kontak" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Email <span class="text-red-500">*</span></label>
                                <input type="email" name="email" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Phone Number <span class="text-red-500">*</span></label>
                                <input type="text" name="nomor_hp" required
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            </div>
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-1">Position</label>
                                <input type="text" name="jabatan"
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                            </div>
                            <div class="md:col-span-2 flex justify-end">
                                <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-semibold rounded-lg shadow hover:from-red-700 hover:to-red-800">
                                    + Add Contact Person
                                </button>
                            </div>
                        </form>

                        @if($vendor->contacts && $vendor->contacts->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm border border-gray-200 rounded-lg">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Name</th>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Email</th>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Phone</th>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Position</th>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Action</th>
                                        </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($vendor->contacts as $contact)
                                              <tr>
                                                <td class="px-4 py-2">{{ $contact->nama_kontak }}</td>
                                                <td class="px-4 py-2">{{ $contact->email }}</td>
                                                <td class="px-4 py-2">{{ $contact->nomor_hp }}</td>
                                                <td class="px-4 py-2">{{ $contact->jabatan ?? '-' }}</td>
                                                <td class="px-4 py-2">
                                                    @if($vendor->status_verifikasi !== 'approved')
                                                        <form action="{{ route('vendor.contacts.destroy', $contact) }}" method="POST"
                                                              onsubmit="return confirm('Delete this contact person?')" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-xs text-red-600 hover:text-red-800">
                                                                Delete
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-xs text-gray-400">Cannot delete</span>
                                                    @endif
                                                </td>
                                              </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 text-center py-4">No contact person added yet.</p>
                        @endif

                        <div class="flex justify-between mt-6 pt-6 border-t border-gray-200">
                            <button @click="step = 1; window.scrollTo(0,0)" 
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                Previous
                            </button>
                            <button @click="step = 3; window.scrollTo(0,0)" 
                                    class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-gray-900 to-black text-white font-semibold rounded-lg shadow-lg hover:from-gray-800 hover:to-black transition-all">
                                Next: Legal Documents
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 3: Legal Documents -->
            <div x-show="step === 3" x-cloak>
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <h2 class="text-lg font-semibold text-white">Legal Documents</h2>
                        <p class="text-sm text-gray-300 mt-1">Upload required legal documents (NPWP, NIB, SIUP)</p>
                        @if($vendor->status_verifikasi === 'approved')
                            <p class="text-xs text-amber-400 mt-1">You can still upload additional documents even after verification.</p>
                        @endif
                    </div>
                    
                    <div class="p-6">
                        <!-- Form upload dokumen - SELALU BISA UPLOAD -->
                        <form method="POST" action="{{ route('vendor.documents.legal.upload') }}" enctype="multipart/form-data" class="mb-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Document Type</label>
                                    <select name="type" required
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                        <option value="">Select type</option>
                                        <option value="npwp">NPWP</option>
                                        <option value="nib">NIB</option>
                                        <option value="siup">SIUP</option>
                                        <option value="tdp">TDP</option>
                                        <option value="sppkp">SPPKP</option>
                                        <option value="akta_pendirian">Akta Pendirian</option>
                                        <option value="akta_perubahan">Akta Perubahan</option>
                                        <option value="pakta_integritas">Pakta Integritas</option>
                                        <option value="form_aplikasi">Form Aplikasi</option>
                                        <option value="form_komitmen">Form Komitmen</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Document Number (Optional)</label>
                                    <input type="text" name="document_number"
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">File</label>
                                    <input type="file" name="file" required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                </div>
                            </div>
                            <div class="flex justify-end mt-4">
                                <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-semibold rounded-lg shadow hover:from-red-700 hover:to-red-800">
                                    Upload Document
                                </button>
                            </div>
                        </form>

                        <!-- Document List -->
                        @if($vendor->legalDocuments->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm border border-gray-200 rounded-lg">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Type</th>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Number</th>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Status</th>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Action</th>
                                        </thead>
                                    <tbody class="divide-y divide-gray-200">
                                        @foreach($vendor->legalDocuments as $doc)
                                            @if(!$doc->archived_at && $doc->is_active)
                                                <tr>
                                                    <td class="px-4 py-2">{{ strtoupper(str_replace('_', ' ', $doc->type)) }}</td>
                                                    <td class="px-4 py-2">{{ $doc->document_number ?? '-' }}</td>
                                                    <td class="px-4 py-2">
                                                        <span class="px-2 py-1 rounded-full text-xs
                                                            @if($doc->status === 'approved') bg-green-100 text-green-700
                                                            @elseif($doc->status === 'rejected') bg-red-100 text-red-700
                                                            @else bg-yellow-100 text-yellow-700 @endif">
                                                            {{ ucfirst($doc->status) }}
                                                        </span>
                                                    </td>
                                                    <td class="px-4 py-2">
                                                        @if($doc->status === 'approved')
                                                            <span class="text-xs text-gray-400">Verified</span>
                                                        @elseif($doc->status === 'pending' || $canDeleteDocuments)
                                                            <form action="{{ route('vendor.documents.legal.delete', $doc) }}" method="POST"
                                                                onsubmit="return confirm('Delete this document?')" class="inline">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="text-xs text-red-600 hover:text-red-800">
                                                                    Delete
                                                                </button>
                                                            </form>
                                                        @else
                                                            <span class="text-xs text-gray-400">Cannot delete</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 text-center py-4">No legal documents uploaded yet.</p>
                        @endif

                        <div class="flex justify-between mt-6 pt-6 border-t border-gray-200">
                            <button @click="step = 2; window.scrollTo(0,0)" 
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                Previous
                            </button>
                            <button @click="step = 4; window.scrollTo(0,0)" 
                                    class="inline-flex items-center px-6 py-2 bg-gradient-to-r from-gray-900 to-black text-white font-semibold rounded-lg shadow-lg hover:from-gray-800 hover:to-black transition-all">
                                Next: Support Documents
                                <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STEP 4: Support Documents -->
            <div x-show="step === 4" x-cloak>
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <h2 class="text-lg font-semibold text-white">Support Documents</h2>
                        <p class="text-sm text-gray-300 mt-1">Upload additional supporting documents</p>
                        @if($vendor->status_verifikasi === 'approved')
                            <p class="text-xs text-amber-400 mt-1">You can still upload additional documents even after verification.</p>
                        @endif
                    </div>
                    
                    <div class="p-6">
                        <!-- Form upload dokumen - SELALU BISA UPLOAD -->
                        <form method="POST" action="{{ route('vendor.documents.support.upload') }}" enctype="multipart/form-data" class="mb-6">
                            @csrf
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">Document Type</label>
                                    <select name="type" required
                                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                        <option value="">Select type</option>
                                        <option value="company_profile">Company Profile</option>
                                        <option value="laporan_keuangan">Laporan Keuangan</option>
                                        <option value="struktur_organisasi">Struktur Organisasi</option>
                                        <option value="sertifikat_iso">Sertifikat ISO</option>
                                        <option value="portofolio">Portofolio</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-semibold text-gray-700 mb-1">File</label>
                                    <input type="file" name="file" required
                                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500">
                                </div>
                            </div>
                            <div class="flex justify-end mt-4">
                                <button type="submit"
                                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-semibold rounded-lg shadow hover:from-red-700 hover:to-red-800">
                                    Upload Document
                                </button>
                            </div>
                        </form>

                        <!-- Document List -->
                        @if($vendor->supportDocuments && $vendor->supportDocuments->isNotEmpty())
                            <div class="overflow-x-auto">
                                <table class="min-w-full text-sm border border-gray-200 rounded-lg">
                                    <thead class="bg-gray-50">
                                         <tr>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Type</th>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Status</th>
                                            <th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Action</th>
                                        </tr>
                                    </thead>
                                   <tbody class="divide-y divide-gray-200">
                                        @foreach($vendor->supportDocuments as $doc)
                                            <tr>
                                                <td class="px-4 py-2">{{ ucfirst(str_replace('_', ' ', $doc->type)) }}</td>
                                                <td class="px-4 py-2">
                                                    <span class="px-2 py-1 rounded-full text-xs
                                                        @if($doc->status === 'approved') bg-green-100 text-green-700
                                                        @elseif($doc->status === 'rejected') bg-red-100 text-red-700
                                                        @else bg-yellow-100 text-yellow-700 @endif">
                                                        {{ ucfirst($doc->status) }}
                                                    </span>
                                                </td>
                                                <td class="px-4 py-2">
                                                    @if($doc->status === 'approved')
                                                        <span class="text-xs text-gray-400">Verified</span>
                                                    @elseif($doc->status === 'pending' || $canDeleteDocuments)
                                                        <form action="{{ route('vendor.documents.support.delete', $doc) }}" method="POST"
                                                            onsubmit="return confirm('Delete this document?')" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-xs text-red-600 hover:text-red-800">
                                                                Delete
                                                            </button>
                                                        </form>
                                                    @else
                                                        <span class="text-xs text-gray-400">Cannot delete</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-sm text-gray-500 text-center py-4">No support documents uploaded yet.</p>
                        @endif

                        <div class="flex justify-between mt-6 pt-6 border-t border-gray-200">
                            <button @click="step = 3; window.scrollTo(0,0)" 
                                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-all">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                                Previous
                            </button>
                            
                            @if($vendor->status_verifikasi !== 'approved')
                                <form method="POST" action="{{ route('vendor.submit-verification') }}" 
                                      onsubmit="return confirm('Are you sure you want to submit for verification? You cannot edit after submission.')">
                                    @csrf
                                    <button type="submit" 
                                            class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white font-semibold rounded-lg shadow-lg hover:from-green-700 hover:to-green-800 transition-all transform hover:scale-105">
                                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                        Submit for Verification
                                    </button>
                                </form>
                            @else
                                <div class="px-4 py-2 bg-green-50 text-green-800 rounded-lg flex items-center">
                                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Verified Vendor - You can still upload additional documents
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Help Card -->
            <div class="mt-6 bg-gradient-to-r from-gray-900 to-black rounded-xl shadow-lg p-5">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-red-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </svg>
                            </div>
                        </div>
                        <div>
                            <h4 class="text-sm font-semibold text-white">Registration Guide</h4>
                            <p class="text-xs text-gray-300 mt-1">
                                • <span class="text-red-400 font-semibold">Step 1:</span> Fill company information → Save & Next<br>
                                • <span class="text-red-400 font-semibold">Step 2:</span> Add at least one contact person → Next<br>
                                • <span class="text-red-400 font-semibold">Step 3:</span> Upload legal documents (NPWP, NIB, SIUP) → Next<br>
                                • <span class="text-red-400 font-semibold">Step 4:</span> Upload support documents → Submit for Verification<br>
                                • <span class="text-green-400 font-semibold">Draft/Rejected:</span> All fields can be edited<br>
                                • <span class="text-yellow-400 font-semibold">Pending:</span> Company info cannot be edited, documents can be added<br>
                                • <span class="text-green-400 font-semibold">Verified:</span> Company info locked, can still upload documents
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        [x-cloak] { display: none !important; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #dc2626, #000000);
            border-radius: 3px;
        }
        
        /* Smooth Transitions */
        .transition-all {
            transition-property: all;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 300ms;
        }
        
        /* Focus Styles */
        input:focus, select:focus, textarea:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
            border-color: #dc2626;
        }
    </style>
</x-app-layout>