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
        input:focus {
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
    </style>

    <!-- Main Container with Gradient Background -->
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gradient-to-br from-gray-50 to-gray-100 font-['Inter']">
        
        <!-- Logo Section with Red & Black Theme -->
        <div class="mb-8 text-center logo-animate">
            <div class="relative inline-block">
                <!-- Glow Effect -->
                <div class="absolute inset-0 bg-gradient-to-r from-red-600/20 to-black/20 rounded-full blur-xl"></div>
                
                <!-- Logo Container -->
                <div class="relative w-24 h-24 bg-white rounded-2xl shadow-xl flex items-center justify-center transform hover:scale-105 transition-transform duration-300">
                    
                    <img src="{{ asset('images/iconims.png') }}"
                        alt="Logo IMS"
                        class="w-20 h-20 object-contain">
                        
                </div>
            </div>
            
            <!-- Company Name -->
            <div class="mt-4">
                <span class="text-2xl font-bold bg-gradient-to-r from-red-600 to-black bg-clip-text text-transparent">
                    INKA Multi Solusi
                </span>
                <p class="text-sm text-gray-500 mt-1">Welcome back! Please login to your account</p>
            </div>
        </div>

        <!-- Session Status with Red Theme -->
        @if(session('status'))
            <div class="w-full sm:max-w-md mb-4 status-pulse">
                <div class="bg-gradient-to-r from-red-50 to-orange-50 border-l-4 border-red-600 rounded-lg shadow-sm p-4">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-red-800">{{ session('status') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Login Card -->
        <div class="w-full sm:max-w-md px-8 py-8 bg-white/80 backdrop-blur-sm border border-gray-200 shadow-2xl rounded-2xl sm:rounded-2xl">
            
            <!-- Decorative Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-bold text-gray-900">Sign In</h2>
                    <div class="flex space-x-1">
                        <span class="w-2 h-2 bg-red-600 rounded-full"></span>
                        <span class="w-2 h-2 bg-black rounded-full"></span>
                        <span class="w-2 h-2 bg-red-600 rounded-full"></span>
                    </div>
                </div>
                <div class="w-20 h-1 bg-gradient-to-r from-red-600 to-black rounded-full mt-2"></div>
            </div>

            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf

                <!-- Email Address -->
                <div class="space-y-2">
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
                            required autofocus autocomplete="username" />
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="text-sm text-red-600 mt-1" />
                </div>

                <!-- Password -->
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
                            required autocomplete="current-password" />
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="text-sm text-red-600 mt-1" />
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                    <label for="remember_me" class="flex items-center cursor-pointer group">
                        <input id="remember_me" type="checkbox" 
                            class="rounded border-gray-300 text-red-600 shadow-sm focus:ring-red-500 transition-colors cursor-pointer"
                            name="remember">
                        <span class="ml-2 text-sm text-gray-600 group-hover:text-gray-900 transition-colors">
                            {{ __('Remember me') }}
                        </span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm text-red-600 hover:text-red-800 font-medium transition-colors" href="{{ route('password.request') }}">
                            {{ __('Forgot password?') }}
                        </a>
                    @endif
                </div>

                <!-- Login Button -->
                <div class="pt-2">
                    <button type="submit" 
                        class="w-full flex justify-center items-center px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path>
                        </svg>
                        {{ __('Sign in to your account') }}
                    </button>
                </div>

                <!-- Register Link -->
                @if (Route::has('register'))
                    <div class="text-center pt-4 border-t border-gray-200">
                        <p class="text-sm text-gray-600">
                            Don't have an account? 
                            <a href="{{ route('register') }}" class="font-semibold text-red-600 hover:text-red-800 transition-colors">
                                Register here
                                <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </p>
                    </div>
                @endif
            </form>

            <!-- Security Badge -->
            <div class="mt-6 flex items-center justify-center space-x-2 text-xs text-gray-400">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
                <span>Your information is securely encrypted</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-8 text-center text-sm text-gray-500">
            <p>© {{ date('Y') }} INKA Multi Solusi. All rights reserved.</p>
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
    </style>
</x-guest-layout>