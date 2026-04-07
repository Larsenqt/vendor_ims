<x-app-layout>
    <!-- Custom Styles -->
    <style>
        /* Import Font */
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

        /* Custom Scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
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
            border-color: #dc2626 !important;
        }

        /* Smooth Transitions */
        button, a, input, .card {
            transition: all 0.2s ease-in-out;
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

        /* Pulse Animation */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.7; }
        }

        .pulse-animation {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>



    <div class="py-12 bg-gradient-to-br from-gray-50 to-gray-100 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Success Message (if any) -->
            @if(session('success'))
                <div class="mb-4">
                    <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 rounded-lg shadow-sm p-4">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <div class="ml-3">
                                <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Update Profile Information Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden transform transition-all duration-300 hover:shadow-2xl">
                <!-- Card Header -->
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-red-500/20 rounded-lg">
                                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white">Profile Information</h3>
                        </div>
                        <span class="text-xs text-gray-400">Update your personal details</span>
                    </div>
                </div>
                
                <!-- Card Body -->
                <div class="p-6 sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>
                </div>
            </div>

            <!-- Update Password Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden transform transition-all duration-300 hover:shadow-2xl">
                <!-- Card Header -->
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-red-500/20 rounded-lg">
                                <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white">Update Password</h3>
                        </div>
                        <span class="text-xs text-gray-400">Ensure your account is secure</span>
                    </div>
                </div>
                
                <!-- Card Body -->
                <div class="p-6 sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.update-password-form')
                    </div>
                </div>
            </div>

            <!-- Delete Account Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden transform transition-all duration-300 hover:shadow-2xl">
                <!-- Card Header -->
                <div class="px-6 py-4 bg-gradient-to-r from-red-600 to-red-800 border-b border-red-900">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="p-2 bg-white/20 rounded-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </div>
                            <h3 class="text-lg font-semibold text-white">Delete Account</h3>
                        </div>
                        <span class="text-xs text-red-200">⚠️ Irreversible action</span>
                    </div>
                </div>
                
                <!-- Card Body -->
                <div class="p-6 sm:p-8">
                    <div class="max-w-xl">
                        @include('profile.partials.delete-user-form')
                    </div>
                </div>
            </div>

            <!-- Additional Information Card -->
            <div class="bg-gradient-to-r from-gray-900 to-black rounded-xl shadow-lg p-5">
                <div class="flex items-start space-x-4">
                    <div class="flex-shrink-0">
                        <div class="w-10 h-10 bg-red-500/20 rounded-lg flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h4 class="text-sm font-semibold text-white">Account Security Tips</h4>
                        <p class="text-xs text-gray-300 mt-1">
                            • Use a strong password with at least 8 characters, including numbers and symbols.<br>
                            • Enable two-factor authentication for additional security.<br>
                            • Regularly update your password and never share it with others.<br>
                            • Review your account activity periodically for any suspicious behavior.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Override Laravel Default Styles -->
    <style>
        /* Override any indigo colors to red */
        .text-indigo-600, .focus\:ring-indigo-500:focus {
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
        
        .bg-indigo-600 {
            background: #dc2626 !important;
        }
        
        .hover\:bg-indigo-700:hover {
            background: #b91c1c !important;
        }
        
        .text-indigo-600 {
            color: #dc2626 !important;
        }
        
        .hover\:text-indigo-900:hover {
            color: #7f1d1d !important;
        }

        /* Style form inputs */
        input[type="text"], 
        input[type="email"], 
        input[type="password"], 
        input[type="tel"],
        textarea,
        select {
            border-color: #e5e7eb;
            border-radius: 0.75rem;
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
        }
        
        input[type="text"]:focus, 
        input[type="email"]:focus, 
        input[type="password"]:focus, 
        input[type="tel"]:focus,
        textarea:focus,
        select:focus {
            border-color: #dc2626;
            box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        }

        /* Style buttons */
        button[type="submit"] {
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        
        .bg-indigo-600 {
            background: linear-gradient(135deg, #dc2626, #b91c1c) !important;
        }
        
        .bg-indigo-600:hover {
            background: linear-gradient(135deg, #b91c1c, #991b1b) !important;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(220, 38, 38, 0.3);
        }

        /* Style delete button */
        .bg-red-600 {
            background: #dc2626 !important;
        }
        
        .bg-red-600:hover {
            background: #b91c1c !important;
        }

        /* Style cancel buttons */
        .bg-white.border-gray-300 {
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
        }
        
        .bg-white.border-gray-300:hover {
            border-color: #dc2626;
            color: #dc2626;
        }

        /* Style form labels */
        label {
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
            display: block;
        }

        /* Style form sections */
        .max-w-xl {
            width: 100%;
        }

        /* Style form help text */
        .text-gray-500.text-sm {
            color: #6b7280;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        /* Style form errors */
        .text-red-600 {
            color: #dc2626 !important;
            font-size: 0.875rem;
            margin-top: 0.25rem;
        }

        /* Card hover effects */
        .shadow-xl {
            transition: all 0.3s ease;
        }
        
        .shadow-xl:hover {
            transform: translateY(-2px);
        }
    </style>
</x-app-layout>