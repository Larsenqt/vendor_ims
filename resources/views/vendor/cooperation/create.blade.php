<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header Section -->
            <div class="mb-8">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gradient-to-r from-red-600 to-black rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 4v16m8-8H4m2-8h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6a2 2 0 012-2z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Submit Partnership Request</h1>
                        <p class="text-sm text-gray-600 mt-1">Fill in the details to propose a collaboration with us</p>
                    </div>
                </div>

                <!-- Progress Steps -->
                <div class="mt-6 flex items-center justify-between">
                    <div class="flex items-center w-full">
                        <div class="flex items-center relative">
                            <div class="w-8 h-8 bg-gradient-to-r from-red-600 to-red-700 rounded-full flex items-center justify-center shadow-lg">
                                <span class="text-white font-bold text-sm">1</span>
                            </div>
                            <div class="ml-2">
                                <p class="text-xs font-medium text-gray-500">Step 1</p>
                                <p class="text-sm font-semibold text-gray-900">Request Details</p>
                            </div>
                        </div>
                        <div class="flex-1 mx-4 h-0.5 bg-gradient-to-r from-red-600 to-gray-300"></div>
                        <div class="flex items-center relative">
                            <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                                <span class="text-gray-500 font-bold text-sm">2</span>
                            </div>
                            <div class="ml-2">
                                <p class="text-xs font-medium text-gray-500">Step 2</p>
                                <p class="text-sm font-semibold text-gray-400">Review</p>
                            </div>
                        </div>
                        <div class="flex-1 mx-4 h-0.5 bg-gray-200"></div>
                        <div class="flex items-center relative">
                            <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center">
                                <span class="text-gray-500 font-bold text-sm">3</span>
                            </div>
                            <div class="ml-2">
                                <p class="text-xs font-medium text-gray-500">Step 3</p>
                                <p class="text-sm font-semibold text-gray-400">Submission</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            @if(!$isVerified)
            <div class="mb-6 bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg">
                <div class="flex items-center">
                    <svg class="w-5 h-5 mr-2 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>

                    <div>
                        <strong>Profil belum terverifikasi.</strong><br>
                        Silakan lengkapi dan tunggu verifikasi profil vendor terlebih dahulu sebelum mengajukan kerja sama.
                    </div>
                </div>
            </div>
            @endif

            <!-- Main Form Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <!-- Form Header -->
                <div class="px-6 py-5 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <div class="flex items-center space-x-3">
                        <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                        </svg>
                        <h2 class="text-lg font-semibold text-white">Partnership Application Form</h2>
                    </div>
                    <p class="text-xs text-gray-400 mt-1 ml-8">Please fill all required fields marked with <span class="text-red-500">*</span></p>
                </div>

                <!-- Form Body -->
                <div class="p-6 sm:p-8">
                    <form method="POST" action="{{ route('vendor.cooperation.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Project Title Field -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">
                                Project Title <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z">
                                        </path>
                                    </svg>
                                </div>
                                <input type="text" 
                                       name="judul_kerjasama" 
                                       id="judul_kerjasama"
                                       value="{{ old('judul_kerjasama') }}"
                                       class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('judul_kerjasama') border-red-500 @enderror"
                                       placeholder="e.g., Digital Transformation Partnership"
                                       required>
                            </div>
                            @error('judul_kerjasama')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                            <p class="text-xs text-gray-500">Choose a clear and descriptive title for your partnership proposal</p>
                        </div>

                        <!-- Description Field -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">
                                Project Description <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <div class="absolute top-3 left-3 pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M4 6h16M4 12h16M4 18h7">
                                        </path>
                                    </svg>
                                </div>
                                <textarea name="deskripsi" 
                                          id="deskripsi"
                                          rows="5"
                                          class="w-full pl-10 pr-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('deskripsi') border-red-500 @enderror"
                                          placeholder="Describe your partnership proposal in detail..."
                                          required>{{ old('deskripsi') }}</textarea>
                            </div>
                            @error('deskripsi')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                            
                            <!-- Character Counter -->
                            <div class="flex justify-between items-center">
                                <p class="text-xs text-gray-500">Minimum 50 characters recommended</p>
                                <span class="text-xs text-gray-400" id="charCount">0 characters</span>
                            </div>
                        </div>

                        <!-- Document Upload Field -->
                        <div class="space-y-2">
                            <label class="block text-sm font-semibold text-gray-700">
                                Supporting Documents <span class="text-red-500">*</span>
                            </label>
                            
                            <!-- Custom File Upload -->
                            <div class="relative border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-red-500 transition-colors group"
                                 id="dropzone">
                                <input type="file" 
                                       name="dokumen" 
                                       id="dokumen"
                                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                       required>
                                
                                <div class="text-center">
                                    <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-r from-red-100 to-gray-100 rounded-full mb-4 group-hover:scale-110 transition-transform">
                                        <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                  d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12">
                                            </path>
                                        </svg>
                                    </div>
                                    <div class="space-y-1">
                                        <p class="text-sm font-medium text-gray-700">
                                            <span class="text-red-600">Click to upload</span> or drag and drop
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            PDF, DOC, DOCX, JPG, JPEG, PNG (Max. 10MB)
                                        </p>
                                    </div>
                                    <div id="fileInfo" class="mt-3 hidden">
                                        <div class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-50 to-gray-50 rounded-lg border border-red-200">
                                            <svg class="w-4 h-4 text-red-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                </path>
                                            </svg>
                                            <span id="fileName" class="text-sm font-medium text-gray-700"></span>
                                            <span id="fileSize" class="text-xs text-gray-500 ml-2"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            @error('dokumen')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                            
                            <!-- Upload Requirements -->
                            <div class="mt-4 grid grid-cols-2 gap-2">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-xs text-gray-600">Company Profile</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-xs text-gray-600">Proposal Document</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-xs text-gray-600">Legal Documents</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                    <span class="text-xs text-gray-600">Supporting Files</span>
                                </div>
                            </div>
                        </div>

                        <!-- Terms and Conditions -->
                        <div class="bg-gradient-to-r from-red-50 to-gray-50 rounded-lg p-4 border border-red-200">
                            <div class="flex items-start space-x-3">
                                <div class="flex-shrink-0">
                                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-900">Important Information</p>
                                    <p class="text-xs text-gray-600 mt-1">
                                        By submitting this form, you confirm that all information provided is accurate and complete. 
                                        The partnership request will be reviewed within 3-5 business days.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-between pt-4 border-t border-gray-200">
                            <a href="{{ route('vendor.dashboard') }}" 
                               class="inline-flex items-center px-6 py-3 border border-gray-300 text-sm font-medium rounded-lg text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Cancel
                            </a> 
                            @if($isVerified)
                            <button type="submit"
                                class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold rounded-lg shadow-lg hover:from-red-700 hover:to-red-800">
                                Submit Partnership Request
                            </button>
                            @else
                            <button type="button"
                                class="inline-flex items-center px-8 py-3 bg-gray-400 text-white font-semibold rounded-lg cursor-not-allowed"
                                disabled>
                                Verifikasi profil vendor terlebih dahulu
                            </button>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <!-- Help Section -->
            <div class="mt-6 bg-gradient-to-r from-gray-900 to-black rounded-xl shadow-lg p-5">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-red-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z">
                                </path>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-white">Need Help?</h4>
                        <p class="text-xs text-gray-300 mt-1">
                            If you have any questions about the partnership application process, please contact our partnership team at 
                            <a href="mailto:partnership@inkamultisolusi.co.id" class="text-red-400 hover:text-red-300">partnership@inkamultisolusi.co.id</a> 
                            or call +62 21 1234 5678.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript for File Upload & Character Counter -->
    <script>
        // Character Counter
        const descriptionInput = document.getElementById('deskripsi');
        const charCount = document.getElementById('charCount');
        
        descriptionInput.addEventListener('input', function() {
            const count = this.value.length;
            charCount.textContent = count + ' characters';
            
            if (count < 50) {
                charCount.classList.add('text-red-500');
                charCount.classList.remove('text-gray-400');
            } else {
                charCount.classList.remove('text-red-500');
                charCount.classList.add('text-green-600');
            }
        });

        // File Upload Handling
        const fileInput = document.getElementById('dokumen');
        const dropzone = document.getElementById('dropzone');
        const fileInfo = document.getElementById('fileInfo');
        const fileName = document.getElementById('fileName');
        const fileSize = document.getElementById('fileSize');

        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                fileName.textContent = file.name;
                
                // Format file size
                const size = file.size;
                if (size < 1024) {
                    fileSize.textContent = size + ' B';
                } else if (size < 1024 * 1024) {
                    fileSize.textContent = (size / 1024).toFixed(1) + ' KB';
                } else {
                    fileSize.textContent = (size / (1024 * 1024)).toFixed(1) + ' MB';
                }
                
                fileInfo.classList.remove('hidden');
                dropzone.classList.remove('border-gray-300');
                dropzone.classList.add('border-green-500', 'bg-green-50');
            }
        });

        // Drag & Drop Handling
        dropzone.addEventListener('dragover', function(e) {
            e.preventDefault();
            this.classList.add('border-red-500', 'bg-red-50');
        });

        dropzone.addEventListener('dragleave', function(e) {
            e.preventDefault();
            this.classList.remove('border-red-500', 'bg-red-50');
            this.classList.add('border-gray-300');
        });

        dropzone.addEventListener('drop', function(e) {
            e.preventDefault();
            this.classList.remove('border-red-500', 'bg-red-50');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                fileInput.files = files;
                
                // Trigger change event
                const event = new Event('change', { bubbles: true });
                fileInput.dispatchEvent(event);
            }
        });
    </script>

    <style>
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
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #b91c1c, #1f2937);
        }

        /* Focus Styles */
        input:focus, textarea:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        /* Smooth Transitions */
        button, input, textarea, .border-dashed {
            transition: all 0.2s ease-in-out;
        }

        /* Custom File Input */
        input[type="file"] {
            font-size: 100px;
            right: 0;
            top: 0;
            opacity: 0;
            position: absolute;
        }

        /* Loading Animation */
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        .loading {
            animation: spin 1s linear infinite;
        }
    </style>
</x-app-layout>