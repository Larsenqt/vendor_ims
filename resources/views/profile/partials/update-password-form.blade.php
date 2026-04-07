<section>
    <header class="mb-6">
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>
        <p class="mt-1 text-sm text-gray-600">
            {{ __('Ensure your account is using a long, random password to stay secure.') }}
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('put')

        <!-- Current Password Field -->
        <div>
            <x-input-label for="current_password" :value="__('Current Password')" class="text-sm font-semibold text-gray-700" />
            <div class="relative mt-1">
                <!-- SVG Icon dengan margin kanan yang cukup -->
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="min-width: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <!-- Input dengan padding kiri yang cukup besar untuk menghindari SVG -->
                <x-text-input 
                    id="current_password" 
                    name="current_password" 
                    type="password" 
                    class="mt-1 block w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors" 
                    autocomplete="current-password" 
                    placeholder="Enter current password"
                    style="padding-left: 3rem !important;"
                />
            </div>
            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
            
            <!-- Password strength indicator (optional) -->
            <div class="mt-2 text-xs text-gray-500 flex items-center">
                <svg class="h-3 w-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Minimum 8 characters</span>
            </div>
        </div>

        <!-- New Password Field -->
        <div>
            <x-input-label for="password" :value="__('New Password')" class="text-sm font-semibold text-gray-700" />
            <div class="relative mt-1">
                <!-- SVG Icon dengan margin kanan yang cukup -->
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="min-width: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <!-- Input dengan padding kiri yang cukup besar untuk menghindari SVG -->
                <x-text-input 
                    id="password" 
                    name="password" 
                    type="password" 
                    class="mt-1 block w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors" 
                    autocomplete="new-password" 
                    placeholder="Enter new password"
                    style="padding-left: 3rem !important;"
                />
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
            
            <!-- Password requirements -->
            <div class="mt-2 grid grid-cols-2 gap-2 text-xs">
                <div class="flex items-center text-gray-500">
                    <svg class="h-3 w-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Min. 8 characters</span>
                </div>
                <div class="flex items-center text-gray-500">
                    <svg class="h-3 w-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>One uppercase</span>
                </div>
                <div class="flex items-center text-gray-500">
                    <svg class="h-3 w-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>One number</span>
                </div>
                <div class="flex items-center text-gray-500">
                    <svg class="h-3 w-3 mr-1 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>One special char</span>
                </div>
            </div>
        </div>

        <!-- Confirm Password Field -->
        <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-sm font-semibold text-gray-700" />
            <div class="relative mt-1">
                <!-- SVG Icon dengan margin kanan yang cukup -->
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="min-width: 20px;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                    </svg>
                </div>
                <!-- Input dengan padding kiri yang cukup besar untuk menghindari SVG -->
                <x-text-input 
                    id="password_confirmation" 
                    name="password_confirmation" 
                    type="password" 
                    class="mt-1 block w-full pl-12 pr-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-red-500 focus:border-red-500 transition-colors" 
                    autocomplete="new-password" 
                    placeholder="Confirm new password"
                    style="padding-left: 3rem !important;"
                />
            </div>
            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
            
            <!-- Password match indicator (will be shown via JavaScript) -->
            <div id="password-match-indicator" class="mt-2 text-xs hidden">
                <div class="flex items-center">
                    <svg class="h-3 w-3 mr-1 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <span class="text-green-600">Passwords match</span>
                </div>
            </div>
        </div>

        <!-- Submit Button and Status -->
        <div class="flex items-center gap-4 pt-4">
            <button type="submit" class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold rounded-lg shadow-lg hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-all transform hover:scale-105">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                {{ __('Update Password') }}
            </button>

            @if (session('status') === 'password-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-green-600 bg-green-50 px-4 py-2 rounded-lg flex items-center"
                >
                    <svg class="h-4 w-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ __('Saved.') }}
                </p>
            @endif
        </div>
    </form>

    <!-- JavaScript for password match validation -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('password_confirmation');
            const matchIndicator = document.getElementById('password-match-indicator');
            
            if (password && confirmPassword && matchIndicator) {
                function checkPasswordMatch() {
                    if (confirmPassword.value.length > 0) {
                        if (password.value === confirmPassword.value) {
                            matchIndicator.classList.remove('hidden');
                            matchIndicator.querySelector('span').textContent = 'Passwords match';
                            matchIndicator.querySelector('svg').classList.add('text-green-500');
                            matchIndicator.querySelector('span').classList.add('text-green-600');
                        } else {
                            matchIndicator.classList.remove('hidden');
                            matchIndicator.querySelector('span').textContent = 'Passwords do not match';
                            matchIndicator.querySelector('svg').classList.remove('text-green-500');
                            matchIndicator.querySelector('svg').classList.add('text-red-500');
                            matchIndicator.querySelector('span').classList.remove('text-green-600');
                            matchIndicator.querySelector('span').classList.add('text-red-600');
                        }
                    } else {
                        matchIndicator.classList.add('hidden');
                    }
                }
                
                password.addEventListener('input', checkPasswordMatch);
                confirmPassword.addEventListener('input', checkPasswordMatch);
            }
        });
    </script>
</section>

<!-- Custom CSS untuk memastikan padding cukup -->
<style>
    /* Memastikan input memiliki padding kiri yang cukup untuk SVG */
    .pl-12 {
        padding-left: 3rem !important;
    }
    
    /* Memastikan SVG tidak menghalangi teks */
    .absolute svg {
        min-width: 20px;
    }
    
    /* Style untuk input yang lebih baik */
    input[type="password"] {
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
        font-size: 0.95rem;
        border-radius: 0.75rem;
    }
    
    /* Style untuk focus state */
    input[type="password"]:focus {
        box-shadow: 0 0 0 3px rgba(220, 38, 38, 0.1);
        border-color: #dc2626;
        outline: none;
    }
    
    /* Style untuk placeholder */
    input[type="password"]::placeholder {
        color: #9ca3af;
        font-size: 0.9rem;
        font-weight: 300;
    }
    
    /* Style untuk password strength indicators */
    .grid-cols-2 {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    
    /* Hover effect untuk requirements */
    .grid-cols-2 div {
        transition: all 0.2s ease;
    }
    
    .grid-cols-2 div:hover {
        color: #dc2626;
    }
    
    /* Style untuk match indicator */
    #password-match-indicator {
        transition: all 0.3s ease;
    }
    
    #password-match-indicator:not(.hidden) {
        animation: slideDown 0.3s ease;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Style untuk button */
    button[type="submit"] {
        transition: all 0.3s ease;
    }
    
    button[type="submit"]:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(220, 38, 38, 0.4);
    }
    
    /* Style untuk success message */
    .bg-green-50 {
        background-color: #f0fdf4;
        border: 1px solid #86efac;
    }
    
    .text-green-600 {
        color: #16a34a;
    }
</style>