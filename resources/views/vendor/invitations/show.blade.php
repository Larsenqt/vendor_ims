<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('vendor.invitations.index') }}" class="p-2 hover:bg-gray-200 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Invitation Details</h1>
                    </div>
                </div>
                
                <span class="px-4 py-2 text-sm font-semibold rounded-full
                    @if($invitation->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($invitation->status == 'accepted') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800 @endif">
                    {{ ucfirst($invitation->status) }}
                </span>
            </div>

            <!-- Main Card -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <!-- Header -->
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <h2 class="text-lg font-semibold text-white">{{ $invitation->title }}</h2>
                </div>
                
                <!-- Content -->
                <div class="p-6 space-y-6">
                    <!-- Meta Info -->
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <p class="text-xs text-gray-500">Sent By</p>
                            <p class="font-medium">{{ $invitation->sender->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Sent Date</p>
                            <p class="font-medium">{{ $invitation->created_at->format('d F Y H:i') }}</p>
                        </div>
                    </div>

                    <!-- Message -->
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Message</p>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-gray-700 whitespace-pre-line">{{ $invitation->message }}</p>
                        </div>
                    </div>

                    <!-- Document -->
                    @if($invitation->document_path)
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Attachment</p>
                        <div class="flex items-center space-x-3">
                            <!-- View Button -->
                            <a href="{{ route('vendor.invitations.view-document', $invitation) }}" 
                               target="_blank"
                               class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                View Document
                            </a>
                            
                            <!-- Download Button -->
                            <a href="{{ route('vendor.invitations.download-document', $invitation) }}" 
                               class="inline-flex items-center px-4 py-2 bg-green-50 text-green-700 rounded-lg hover:bg-green-100">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                </svg>
                                Download
                            </a>
                            
                            <span class="text-sm text-gray-500">{{ $invitation->document_name }}</span>
                        </div>
                    </div>
                    @endif

<!-- Response Form (only for pending invitations) -->
@if($invitation->status == 'pending')
<div class="border-t border-gray-200 pt-6">
    <h3 class="text-lg font-semibold text-gray-900 mb-4">Respond to Invitation</h3>
    
    <div class="grid grid-cols-1 gap-6">
        <!-- Accept Form -->
        <form action="{{ route('vendor.invitations.accept', $invitation) }}" 
              method="POST" 
              enctype="multipart/form-data"
              class="bg-green-50 rounded-lg p-6 border border-green-200">
            @csrf
            <h4 class="font-semibold text-green-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                Accept Invitation & Create Cooperation Request
            </h4>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Response Message (Optional)
                </label>
                <textarea name="response_message" 
                          rows="3" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm"
                          placeholder="Add a message to your acceptance..."></textarea>
            </div>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Additional Document (Optional)
                </label>
                <input type="file" 
                       name="additional_document" 
                       accept=".pdf,.doc,.docx"
                       class="w-full text-sm">
                <p class="text-xs text-gray-500 mt-1">You can upload additional supporting documents</p>
            </div>
            
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 mb-4">
                <p class="text-sm text-blue-800 flex items-start">
                    <svg class="w-5 h-5 mr-2 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>
                        By accepting, a cooperation request will be automatically created using the invitation details.
                        You can track its status in the Cooperation menu.
                    </span>
                </p>
            </div>
            
            <button type="submit" 
                    class="w-full px-4 py-3 bg-green-600 text-white font-semibold rounded-lg hover:bg-green-700 transition">
                Accept & Create Cooperation Request
            </button>
        </form>

        <!-- Reject Form -->
        <form action="{{ route('vendor.invitations.reject', $invitation) }}" 
              method="POST" 
              class="bg-red-50 rounded-lg p-6 border border-red-200">
            @csrf
            <h4 class="font-semibold text-red-800 mb-4 flex items-center">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
                Reject Invitation
            </h4>
            
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">
                    Response Message (Optional)
                </label>
                <textarea name="response_message" 
                          rows="3" 
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg text-sm"
                          placeholder="Add a message..."></textarea>
            </div>
            
            <button type="submit" 
                    class="w-full px-4 py-3 bg-red-600 text-white font-semibold rounded-lg hover:bg-red-700 transition">
                Reject Invitation
            </button>
        </form>
    </div>
</div>
@endif

<!-- Link to Cooperation Request (if exists) -->
@if($invitation->cooperation_request_id)
<div class="bg-blue-50 rounded-lg p-4 border border-blue-200">
    <div class="flex items-center justify-between">
        <div class="flex items-center">
            <svg class="w-5 h-5 text-blue-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
            <div>
                <p class="font-medium text-gray-900">Cooperation Request Created</p>
                <p class="text-sm text-gray-600">This invitation has been converted to a cooperation request.</p>
            </div>
        </div>
        <a href="{{ route('vendor.cooperation.show', $invitation->cooperation_request_id) }}" 
           class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
            View Cooperation Request
        </a>
    </div>
</div>
@endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>