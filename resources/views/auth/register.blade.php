<x-guest-layout>
    <!-- Custom Styles for Red & Black Theme -->
    <style>
        /* Import Font */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
        }
        
        ::-webkit-scrollbar-track {
            background: #f1f1f1;
        }
        
        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #dc2626, #000000);
            border-radius: 3px;
        }
        
        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #b91c1c, #1f2937);
        }

        /* Form Field Focus Effects */
        input:focus, select:focus, textarea:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        /* Custom Checkbox */
        input[type="checkbox"]:checked {
            background-color: #dc2626;
            border-color: #dc2626;
        }

        /* Smooth Transitions */
        button, a, input {
            transition: all 0.2s ease-in-out;
        }

        /* Animation for Logo */
        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }

        .logo-animate {
            animation: float 3s ease-in-out infinite;
        }

        /* Pulse Animation for Status */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .status-pulse {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* Gradient Animation */
        @keyframes gradientShift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .animated-gradient {
            background-size: 200% 200%;
            animation: gradientShift 15s ease infinite;
        }
    </style>

    <!-- Main Container with Gradient Background -->
    <div class="min-h-screen flex flex-col lg:flex-row">
        
        <!-- Left Panel - Branding & Welcome (40% width) -->
        <div class="lg:w-2/5 bg-gradient-to-br from-gray-900 via-black to-red-900 animated-gradient flex flex-col items-center justify-center p-8 lg:p-12 relative overflow-hidden">
            
            <!-- Decorative Elements -->
            <div class="absolute top-0 left-0 w-full h-full opacity-10">
                <div class="absolute top-10 left-10 w-40 h-40 bg-red-600 rounded-full filter blur-3xl"></div>
                <div class="absolute bottom-10 right-10 w-60 h-60 bg-black rounded-full filter blur-3xl"></div>
                <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-80 h-80 bg-red-800 rounded-full filter blur-3xl opacity-20"></div>
            </div>
            
            <!-- Logo & Company Info -->
            <div class="relative z-10 text-center">
                <div class="mb-8 logo-animate">
                    <div class="relative inline-block">
                        <!-- Glow Effect -->
                        <div class="absolute inset-0 bg-gradient-to-r from-red-500/30 to-white/20 rounded-full blur-2xl"></div>
                        
                        <!-- Logo Container -->
                        <div class="relative w-28 h-28 bg-white rounded-2xl shadow-2xl flex items-center justify-center transform hover:scale-110 transition-transform duration-300 border-2 border-white/20">
                            <img src="{{ asset('images/iconims.png') }}"
                                alt="Logo IMS"
                                class="w-20 h-20 object-contain filter drop-shadow-2xl">   
                        </div>
                    </div>
                </div>
                
                <!-- Company Name -->
                <h1 class="text-4xl lg:text-5xl font-black text-white mb-4 tracking-tight">
                    INKA <span class="text-red-500">Multi Solusi</span>
                </h1>
                
                <!-- Tagline -->
                <p class="text-lg text-gray-300 mb-8 max-w-md mx-auto">
                    Join Our Partnership Network
                </p>
                
                <!-- Features List -->
                <div class="space-y-4 text-left max-w-sm mx-auto">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-red-600/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <span class="text-gray-300">Access to Partnership Opportunities</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-red-600/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <span class="text-gray-300">Secure Vendor Dashboard</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-red-600/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="text-gray-300">Fast Verification Process</span>
                    </div>
                </div>
            </div>
            
            <!-- Footer Text -->
            <div class="absolute bottom-8 left-8 text-sm text-gray-500">
                © {{ date('Y') }} IMS. All rights reserved.
            </div>
        </div>

        <!-- Right Panel - Register Form (60% width) -->
        <div class="lg:w-3/5 flex items-center justify-center p-6 lg:p-12 bg-gradient-to-br from-gray-50 to-gray-100">
            <div class="w-full max-w-2xl">
                
                <!-- Welcome Header -->
                <div class="mb-8">
                    <h2 class="text-3xl lg:text-4xl font-bold text-gray-900 mb-2">Create Account</h2>
                    <p class="text-gray-600 text-lg">Join as a vendor partner</p>
                    <div class="w-24 h-1 bg-gradient-to-r from-red-600 to-black rounded-full mt-4"></div>
                </div>

                <!-- Register Card - Wider Layout -->
                <div class="bg-white/90 backdrop-blur-sm border border-gray-200 shadow-2xl rounded-2xl p-8 lg:p-10">
                    
                    <form method="POST" action="{{ route('register') }}" class="space-y-6">
                        @csrf

                        <!-- Personal Information Section -->
                        <div class="border-b border-gray-200 pb-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Name -->
                                <div class="space-y-2 md:col-span-2">
                                    <x-input-label for="name" :value="__('Full Name')" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                        <x-text-input id="name" 
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('name') border-red-500 @enderror" 
                                            type="text" 
                                            name="name" 
                                            :value="old('name')" 
                                            placeholder="John Doe"
                                            required autofocus autocomplete="name" />
                                    </div>
                                    <x-input-error :messages="$errors->get('name')" class="text-sm text-red-600 mt-1" />
                                </div>

                                <!-- Email Address -->
                                <div class="space-y-2 md:col-span-2">
                                    <x-input-label for="email" :value="__('Email Address')" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m0 0l4 4m-4-4l4-4m6 8a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h4l4 4v-4h6z"></path>
                                            </svg>
                                        </div>
                                        <x-text-input id="email" 
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('email') border-red-500 @enderror" 
                                            type="email" 
                                            name="email" 
                                            :value="old('email')" 
                                            placeholder="your@email.com"
                                            required autocomplete="username" />
                                    </div>
                                    <x-input-error :messages="$errors->get('email')" class="text-sm text-red-600 mt-1" />
                                </div>

                                <!-- Password & Confirm Password -->
                                <div class="space-y-2">
                                    <x-input-label for="password" :value="__('Password')" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                            </svg>
                                        </div>
                                        <x-text-input id="password" 
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('password') border-red-500 @enderror"
                                            type="password"
                                            name="password"
                                            placeholder="••••••••"
                                            required autocomplete="new-password" />
                                    </div>
                                    <x-input-error :messages="$errors->get('password')" class="text-sm text-red-600 mt-1" />
                                </div>

                                <div class="space-y-2">
                                    <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                            </svg>
                                        </div>
                                        <x-text-input id="password_confirmation" 
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('password_confirmation') border-red-500 @enderror"
                                            type="password"
                                            name="password_confirmation"
                                            placeholder="••••••••"
                                            required autocomplete="new-password" />
                                    </div>
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="text-sm text-red-600 mt-1" />
                                </div>
                            </div>
                        </div>

                        <!-- Personal Details Section -->
                        <div class="border-b border-gray-200 pb-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Personal Details</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Tanggal Lahir -->
                                <div class="space-y-2">
                                    <x-input-label value="Date of Birth" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        </div>
                                        <x-text-input type="date" 
                                            name="tanggal_lahir" 
                                            value="{{ old('tanggal_lahir') }}"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('tanggal_lahir') border-red-500 @enderror" 
                                            required />
                                    </div>
                                    <x-input-error :messages="$errors->get('tanggal_lahir')" class="text-sm text-red-600 mt-1" />
                                </div>

                                <!-- Tempat Lahir -->
                                <div class="space-y-2">
                                    <x-input-label value="Place of Birth" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            </svg>
                                        </div>
                                        <x-text-input type="text" 
                                            name="tempat_lahir" 
                                            value="{{ old('tempat_lahir') }}"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('tempat_lahir') border-red-500 @enderror" 
                                            placeholder="Jakarta"
                                            required />
                                    </div>
                                    <x-input-error :messages="$errors->get('tempat_lahir')" class="text-sm text-red-600 mt-1" />
                                </div>

                                <!-- Nomor HP -->
                                <div class="space-y-2 md:col-span-2">
                                    <x-input-label value="Phone Number" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                                            </svg>
                                        </div>
                                        <x-text-input type="text" 
                                            name="nomor_hp" 
                                            value="{{ old('nomor_hp') }}"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('nomor_hp') border-red-500 @enderror" 
                                            placeholder="+62 812-3456-7890"
                                            required />
                                    </div>
                                    <x-input-error :messages="$errors->get('nomor_hp')" class="text-sm text-red-600 mt-1" />
                                </div>
                            </div>
                        </div>

                        <!-- Address Section -->
                        <div class="border-b border-gray-200 pb-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Address Information</h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- Alamat -->
                                <div class="space-y-2 md:col-span-2">
                                    <x-input-label value="Address" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                            </svg>
                                        </div>
                                        <x-text-input type="text" 
                                            name="alamat" 
                                            value="{{ old('alamat') }}"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('alamat') border-red-500 @enderror" 
                                            placeholder="Jl. Contoh No. 123"
                                            required />
                                    </div>
                                    <x-input-error :messages="$errors->get('alamat')" class="text-sm text-red-600 mt-1" />
                                </div>

                                <!-- Kota -->
                                <div class="space-y-2">
                                    <x-input-label value="City" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                            </svg>
                                        </div>
                                        <x-text-input type="text" 
                                            name="kota" 
                                            value="{{ old('kota') }}"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('kota') border-red-500 @enderror" 
                                            placeholder="Jakarta"
                                            required />
                                    </div>
                                    <x-input-error :messages="$errors->get('kota')" class="text-sm text-red-600 mt-1" />
                                </div>

                                <!-- Country -->
                                <div class="space-y-2">
                                    <x-input-label value="Country" class="text-sm font-semibold text-gray-700" />
                                    <div class="relative">
                                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                            <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <x-text-input type="text" 
                                            name="country" 
                                            value="{{ old('country') }}"
                                            class="block w-full pl-10 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors @error('country') border-red-500 @enderror" 
                                            placeholder="Indonesia"
                                            required />
                                    </div>
                                    <x-input-error :messages="$errors->get('country')" class="text-sm text-red-600 mt-1" />
                                </div>
                            </div>
                        </div>

                        <!-- Terms & Conditions -->
                        <div class="flex items-center">
                            <input id="terms" type="checkbox" 
                                class="w-4 h-4 rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500 transition-colors cursor-pointer"
                                name="terms" required>
                            <label for="terms" class="ml-2 text-sm text-gray-600">
                                I agree to the 
                                <a href="#" class="text-red-600 hover:text-red-800 font-semibold">Terms of Service</a> 
                                and 
                                <a href="#" class="text-red-600 hover:text-red-800 font-semibold">Privacy Policy</a>
                            </label>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-between pt-4">
                            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors">
                                <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Already have an account?
                            </a>

                            <button type="submit" 
                                class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                                </svg>
                                {{ __('Create Account') }}
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Security Badge -->
                <div class="mt-6 flex items-center justify-center space-x-2 text-sm text-gray-400">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                    </svg>
                    <span>Your information is protected by 256-bit encryption</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Override Laravel default styles -->
    <style>
        /* Override any indigo colors */
        .text-indigo-600, .focus\:ring-indigo-500:focus {
            --tw-text-opacity: 1;
            color: #dc2626 !important;
        }
        
        .focus\:ring-indigo-500:focus {
            --tw-ring-color: #dc2626 !important;
        }
        
        .border-indigo-600 {
            border-color: #dc2626 !important;
        }
        
        .bg-indigo-50 {
            background-color: #fee2e2 !important;
        }

        /* Ensure checkbox uses red */
        input[type="checkbox"]:checked {
            background-color: #dc2626 !important;
            border-color: #dc2626 !important;
        }

        /* Custom focus ring */
        .focus\:ring-indigo-500:focus {
            --tw-ring-opacity: 1;
            --tw-ring-color: rgb(220 38 38 / var(--tw-ring-opacity)) !important;
        }

        /* Custom button gradient */
        .bg-indigo-600 {
            background: linear-gradient(135deg, #dc2626, #b91c1c) !important;
        }

        .hover\:bg-indigo-700:hover {
            background: linear-gradient(135deg, #b91c1c, #991b1b) !important;
        }

        /* Custom link colors */
        .text-indigo-600 {
            color: #dc2626 !important;
        }

        .hover\:text-indigo-900:hover {
            color: #7f1d1d !important;
        }

        /* Responsive adjustments */
        @media (max-width: 1024px) {
            .lg\:w-2\/5, .lg\:w-3\/5 {
                width: 100%;
            }
            
            .min-h-screen {
                min-height: 100vh;
            }
        }
    </style>
</x-guest-layout>