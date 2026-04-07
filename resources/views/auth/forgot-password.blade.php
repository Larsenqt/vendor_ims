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
                    Secure Password Recovery
                </p>
                
                <!-- Features List -->
                <div class="space-y-4 text-left max-w-sm mx-auto">
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-red-600/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            </svg>
                        </div>
                        <span class="text-gray-300">Secure & Encrypted</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-red-600/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <span class="text-gray-300">Instant Email Delivery</span>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="w-8 h-8 bg-red-600/20 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <span class="text-gray-300">Quick & Easy Recovery</span>
                    </div>
                </div>
            </div>
            
            <!-- Footer Text -->
            <div class="absolute bottom-8 left-8 text-sm text-gray-500">
                © {{ date('Y') }} IMS. All rights reserved.
            </div>
        </div>

        <!-- Right Panel - Forgot Password Form (60% width) -->
        <div class="lg:w-3/5 flex items-center justify-center p-6 lg:p-12 bg-gradient-to-br from-gray-50 to-gray-100">
            <div class="w-full max-w-2xl">
                
                <!-- Welcome Header -->
                <div class="mb-8">
                    <div class="flex items-center space-x-3">
                        <div class="p-2 bg-gradient-to-r from-red-600 to-black rounded-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-3xl lg:text-4xl font-bold text-gray-900">Reset Password</h2>
                            <p class="text-gray-600 text-lg">We'll send you a recovery link</p>
                        </div>
                    </div>
                    <div class="w-24 h-1 bg-gradient-to-r from-red-600 to-black rounded-full mt-4"></div>
                </div>

                <!-- Info Message -->
                <div class="mb-6 bg-gradient-to-r from-blue-50 to-indigo-50 border-l-4 border-blue-500 rounded-lg p-4">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm text-blue-700">
                                {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Session Status with Red Theme -->
                @if(session('status'))
                    <div class="mb-6 status-pulse">
                        <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-600 rounded-lg shadow-sm p-4">
                            <div class="flex items-center">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm font-medium text-green-800">{{ session('status') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Forgot Password Card -->
                <div class="bg-white/90 backdrop-blur-sm border border-gray-200 shadow-2xl rounded-2xl p-8 lg:p-10">
                    
                    <form method="POST" action="{{ route('password.email') }}" class="space-y-6">
                        @csrf

                        <!-- Email Address -->
                        <div class="space-y-2">
                            <x-input-label for="email" :value="__('Email Address')" class="text-sm font-semibold text-gray-700" />
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8m0 0l4 4m-4-4l4-4m6 8a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v10a2 2 0 002 2h4l4 4v-4h6z"></path>
                                    </svg>
                                </div>
                                <x-text-input id="email" 
                                    class="block w-full pl-12 pr-4 py-4 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors text-base @error('email') border-red-500 @enderror" 
                                    type="email" 
                                    name="email" 
                                    :value="old('email')" 
                                    placeholder="your@email.com"
                                    required autofocus />
                            </div>
                            <x-input-error :messages="$errors->get('email')" class="text-sm text-red-600 mt-1" />
                            
                            <!-- Email Hint -->
                            <p class="text-xs text-gray-400 mt-1">
                                Enter the email address associated with your account.
                            </p>
                        </div>

                        <!-- Form Actions -->
                        <div class="flex items-center justify-between pt-4">
                            <a href="{{ route('login') }}" class="text-sm text-gray-600 hover:text-gray-900 transition-colors group">
                                <svg class="w-4 h-4 inline mr-1 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                                </svg>
                                Back to Login
                            </a>

                            <button type="submit" 
                                class="inline-flex items-center px-8 py-4 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-[1.02] transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                </svg>
                                {{ __('Send Reset Link') }}
                            </button>
                        </div>
                    </form>

                    <!-- Additional Help -->
                    <div class="mt-6 pt-6 border-t border-gray-200">
                        <div class="flex items-center justify-center space-x-2 text-sm">
                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="text-gray-500">Need help? Contact support at</span>
                            <a href="mailto:support@ims.co.id" class="text-red-600 hover:text-red-800 font-semibold">support@ims.co.id</a>
                        </div>
                    </div>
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