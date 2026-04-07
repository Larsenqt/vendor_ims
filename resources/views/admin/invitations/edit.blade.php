<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8 flex items-center space-x-4">
                <a href="{{ route('admin.invitations.show', $invitation) }}" class="p-2 hover:bg-gray-200 rounded-lg">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Edit Invitation</h1>
                    <p class="text-sm text-gray-600">Admin can edit all invitation data</p>
                </div>
            </div>

            <!-- Form Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <h2 class="text-lg font-semibold text-white">Edit Invitation #{{ $invitation->id }}</h2>
                </div>
                
                <form method="POST" action="{{ route('admin.invitations.update', $invitation) }}" enctype="multipart/form-data" class="p-6 space-y-6">
                    @csrf
                    @method('PUT')
                    
                    <!-- Vendor Selection -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Vendor</label>
                        <select name="vendor_id" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            @foreach($vendors as $vendor)
                                <option value="{{ $vendor->id }}" {{ $invitation->vendor_id == $vendor->id ? 'selected' : '' }}>
                                    {{ $vendor->nama_perusahaan }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sender Selection -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Sent By (Staff/Admin)</label>
                        <select name="invited_by" required class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            @foreach($staff as $user)
                                <option value="{{ $user->id }}" {{ $invitation->invited_by == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->role }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Title -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Title</label>
                        <input type="text" 
                               name="title" 
                               value="{{ old('title', $invitation->title) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>

                    <!-- Message -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
                        <textarea name="message" 
                                  rows="6"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{ old('message', $invitation->message) }}</textarea>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                            <option value="pending" {{ $invitation->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="accepted" {{ $invitation->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                            <option value="rejected" {{ $invitation->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                        </select>
                    </div>

                    <!-- Response Message -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Response Message</label>
                        <textarea name="response_message" 
                                  rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg">{{ old('response_message', $invitation->response_message) }}</textarea>
                    </div>

                    <!-- Responded At -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Responded At</label>
                        <input type="datetime-local" 
                               name="responded_at" 
                               value="{{ old('responded_at', $invitation->responded_at?->format('Y-m-d\TH:i')) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    </div>

                    <!-- Current Document -->
                    @if($invitation->document_path)
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Current Document</label>
                        <div class="flex items-center space-x-2">
                            <span class="text-sm">{{ $invitation->document_name }}</span>
                            <a href="{{ route('admin.invitations.download-document', $invitation) }}" 
                               class="text-blue-600 hover:text-blue-800 text-sm">Download</a>
                        </div>
                    </div>
                    @endif

                    <!-- New Document -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Replace Document (Optional)</label>
                        <input type="file" 
                               name="document" 
                               accept=".pdf,.doc,.docx"
                               class="w-full text-sm">
                    </div>

                    <!-- Submit Buttons -->
                    <div class="flex justify-end space-x-4 pt-4 border-t border-gray-200">
                        <a href="{{ route('admin.invitations.show', $invitation) }}" 
                           class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="px-8 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold rounded-lg shadow-lg hover:from-red-700 hover:to-red-800">
                            Update Invitation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>