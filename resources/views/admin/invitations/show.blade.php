<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <a href="{{ route('admin.invitations.index') }}" class="p-2 hover:bg-gray-200 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Invitation Details (Admin)</h1>
                        <p class="text-sm text-gray-600">ID: #{{ $invitation->id }}</p>
                    </div>
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('admin.invitations.edit', $invitation) }}" 
                       class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Edit
                    </a>
                    <form action="{{ route('admin.invitations.destroy', $invitation) }}" 
                          method="POST" 
                          onsubmit="return confirm('Delete this invitation? This action cannot be undone.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                            Delete
                        </button>
                    </form>
                </div>
            </div>

            <!-- Status Badge -->
            <div class="mb-6">
                <span class="px-4 py-2 text-sm font-semibold rounded-full
                    @if($invitation->status == 'pending') bg-yellow-100 text-yellow-800
                    @elseif($invitation->status == 'accepted') bg-green-100 text-green-800
                    @else bg-red-100 text-red-800 @endif">
                    Status: {{ ucfirst($invitation->status) }}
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
                    <!-- Info Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-xs text-gray-500">Vendor</p>
                            <p class="font-semibold text-gray-900">{{ $invitation->vendor->nama_perusahaan ?? 'Deleted Vendor' }}</p>
                            <p class="text-xs text-gray-500 mt-2">Vendor ID: #{{ $invitation->vendor_id }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-xs text-gray-500">Sent By</p>
                            <p class="font-semibold text-gray-900">{{ $invitation->sender->name ?? 'Unknown' }}</p>
                            <p class="text-xs text-gray-500 mt-2">{{ $invitation->sender->email ?? '' }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-xs text-gray-500">Created At</p>
                            <p class="font-semibold text-gray-900">{{ $invitation->created_at->format('d F Y H:i') }}</p>
                        </div>
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-xs text-gray-500">Last Updated</p>
                            <p class="font-semibold text-gray-900">{{ $invitation->updated_at->format('d F Y H:i') }}</p>
                        </div>
                        @if($invitation->responded_at)
                        <div class="bg-gray-50 rounded-lg p-4">
                            <p class="text-xs text-gray-500">Responded At</p>
                            <p class="font-semibold text-gray-900">{{ $invitation->responded_at->format('d F Y H:i') }}</p>
                        </div>
                        @endif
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
                        <a href="{{ route('admin.invitations.download-document', $invitation) }}" 
                           class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            {{ $invitation->document_name }}
                        </a>
                    </div>
                    @endif

                    <!-- Response -->
                    @if($invitation->response_message)
                    <div>
                        <p class="text-xs font-semibold text-gray-500 uppercase mb-2">Response Message</p>
                        <div class="bg-gray-50 rounded-lg p-4 border-l-4 border-{{ $invitation->status == 'accepted' ? 'green' : 'red' }}-500">
                            <p class="text-gray-700">{{ $invitation->response_message }}</p>
                        </div>
                    </div>
                    @endif

                    <!-- Admin Actions -->
                    <div class="border-t border-gray-200 pt-6">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4">Admin Actions</h3>
                        
                        <div class="bg-yellow-50 rounded-lg p-4 border border-yellow-200">
                            <h4 class="font-semibold text-yellow-800 mb-2">Force Change Status</h4>
                            <form action="{{ route('admin.invitations.force-status', $invitation) }}" method="POST" class="space-y-3">
                                @csrf
                                <div class="flex space-x-3">
                                    <select name="status" class="px-3 py-2 border border-gray-300 rounded-lg">
                                        <option value="pending" {{ $invitation->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="accepted" {{ $invitation->status == 'accepted' ? 'selected' : '' }}>Accepted</option>
                                        <option value="rejected" {{ $invitation->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                    </select>
                                    <button type="submit" class="px-4 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700">
                                        Update Status
                                    </button>
                                </div>
                                <textarea name="response_message" 
                                          rows="2" 
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                                          placeholder="Response message (optional)">{{ $invitation->response_message }}</textarea>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>