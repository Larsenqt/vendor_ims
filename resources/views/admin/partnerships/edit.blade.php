<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <a href="{{ route('admin.partnerships.index') }}" class="p-2 hover:bg-gray-200 rounded-lg transition">
                            <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                            </svg>
                        </a>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Edit Partnership Request</h1>
                            <p class="text-sm text-gray-600">Update status and details</p>
                        </div>
                    </div>
                    <a href="{{ route('admin.partnerships.show', $partnership) }}" 
                       class="px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition text-sm font-medium">
                        View Details
                    </a>
                </div>
            </div>

            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-800 rounded-xl flex items-center">
                    <svg class="w-5 h-5 mr-2 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 text-red-800 rounded-xl">
                    <p class="font-semibold mb-2">Please fix the following errors:</p>
                    <ul class="list-disc list-inside text-sm space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <form action="{{ route('admin.partnerships.update', $partnership) }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <!-- Read-only info -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                        <h2 class="text-lg font-semibold text-white">Request Information</h2>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="flex items-center p-4 bg-gray-50 rounded-lg">
                            <div class="w-12 h-12 bg-gradient-to-br from-red-600 to-black rounded-full flex items-center justify-center">
                                <span class="text-white font-bold text-lg">{{ substr($partnership->vendor->nama_perusahaan ?? 'NA', 0, 1) }}</span>
                            </div>
                            <div class="ml-4">
                                <h3 class="font-bold text-gray-900">{{ $partnership->vendor->nama_perusahaan ?? 'N/A' }}</h3>
                                <p class="text-sm text-gray-500">Vendor · Submitted {{ $partnership->created_at->format('d M Y') }}</p>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Partnership Title</label>
                            <p class="font-semibold text-gray-900">{{ $partnership->judul_kerjasama }}</p>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">Description</label>
                            <div class="p-4 bg-gray-50 rounded-lg">
                                <p class="text-gray-700">{{ $partnership->deskripsi ?? 'No description provided' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Editable fields -->
                <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                    <div class="px-6 py-4 bg-gradient-to-r from-red-600 to-red-800 border-b border-red-900">
                        <h2 class="text-lg font-semibold text-white">Update Status</h2>
                    </div>
                    <div class="p-6 space-y-6">
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select name="status" id="status" required
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-gray-900">
                                <option value="pending" {{ old('status', $partnership->status) === 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $partnership->status) === 'approved' ? 'selected' : '' }}>Approved</option>
                                <option value="rejected" {{ old('status', $partnership->status) === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            </select>
                        </div>

                        <div id="rejection-reason-wrap" class="{{ old('status', $partnership->status) === 'rejected' ? '' : 'hidden' }}">
                            <label for="rejection_reason" class="block text-sm font-medium text-gray-700 mb-2">Rejection Reason (optional)</label>
                            <textarea name="rejection_reason" id="rejection_reason" rows="3"
                                      placeholder="Reason for rejection if applicable..."
                                      class="w-full rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-gray-900">{{ old('rejection_reason', $partnership->rejection_reason) }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3">
                    <a href="{{ route('admin.partnerships.index') }}" 
                       class="px-5 py-2.5 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition font-medium">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-5 py-2.5 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-lg hover:from-red-700 hover:to-red-800 shadow-lg transition font-medium">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('status').addEventListener('change', function() {
            var wrap = document.getElementById('rejection-reason-wrap');
            wrap.classList.toggle('hidden', this.value !== 'rejected');
        });
    </script>
</x-app-layout>
