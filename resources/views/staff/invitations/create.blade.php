<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8 flex items-center space-x-4">
                <a href="{{ route('staff.invitations.index') }}" class="p-2 hover:bg-gray-200 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">New Invitation</h1>
                    <p class="text-sm text-gray-600">Send partnership invitation to vendor</p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <h2 class="text-lg font-semibold text-white">Invitation Details</h2>
                </div>
                
                <form method="POST" action="{{ route('staff.invitations.store') }}" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf
                    
                    <!-- Vendor Selection -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Select Vendor <span class="text-red-500">*</span>
                        </label>
                        <select name="vendor_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                            <option value="">Choose vendor...</option>
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}" {{ old('vendor_id') == $vendor->id ? 'selected' : '' }}>
                                    {{ $vendor->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                        @error('vendor_id') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Title -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Invitation Title <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               name="title" 
                               value="{{ old('title') }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500"
                               placeholder="e.g., Partnership Proposal, Event Invitation, etc.">
                        @error('title') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Message -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Message <span class="text-red-500">*</span>
                        </label>
                        <textarea name="message" 
                                  rows="6"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500"
                                  placeholder="Write your invitation message here...">{{ old('message') }}</textarea>
                        @error('message') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Document Attachment -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Attachment Document (Optional)
                        </label>
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4">
                            <input type="file" 
                                   name="document" 
                                   accept=".pdf,.doc,.docx"
                                   class="w-full text-sm">
                            <p class="text-xs text-gray-500 mt-1">Max 5MB. Format: PDF, DOC, DOCX</p>
                        </div>
                        @error('document') <p class="text-red-600 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-4 pt-4 border-t border-gray-200">
                        <a href="{{ route('staff.invitations.index') }}" 
                           class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-8 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold rounded-lg shadow-lg hover:from-red-700 hover:to-red-800">
                            Send Invitation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>