<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-center space-x-4">
                    <div class="p-3 bg-gradient-to-r from-red-600 to-black rounded-xl shadow-lg">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900">Invitation Management</h1>
                        <p class="text-sm text-gray-600">Manage all vendor invitations (admin full control)</p>
                    </div>
                </div>
                
                <div class="flex space-x-2">
                    <a href="{{ route('admin.invitations.export') }}?{{ http_build_query(request()->all()) }}" 
                       class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Export CSV
                    </a>
                </div>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-blue-600">
                    <p class="text-sm text-gray-600">Total</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-yellow-500">
                    <p class="text-sm text-gray-600">Pending</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['pending'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-green-600">
                    <p class="text-sm text-gray-600">Accepted</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['accepted'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-red-600">
                    <p class="text-sm text-gray-600">Rejected</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['rejected'] }}</p>
                </div>
                <div class="bg-white rounded-xl shadow-md p-4 border-l-4 border-purple-600">
                    <p class="text-sm text-gray-600">Documents</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_documents'] }}</p>
                </div>
            </div>

            <!-- Filter Form -->
            <div class="bg-white rounded-xl shadow-md p-4 mb-6">
                <form method="GET" class="flex flex-wrap gap-4">
                    <div class="flex-1 min-w-[200px]">
                        <input type="search" 
                               name="search" 
                               value="{{ request('search') }}"
                               placeholder="Search by vendor, title, sender..." 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-red-500">
                    </div>
                    
                    <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="all">All Status</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                        <option value="accepted" {{ request('status') == 'accepted' ? 'selected' : '' }}>Accepted</option>
                        <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                    </select>

                    <input type="date" 
                           name="date_from" 
                           value="{{ request('date_from') }}"
                           class="px-4 py-2 border border-gray-300 rounded-lg"
                           placeholder="From">

                    <input type="date" 
                           name="date_to" 
                           value="{{ request('date_to') }}"
                           class="px-4 py-2 border border-gray-300 rounded-lg"
                           placeholder="To">

                    <button type="submit" class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700">
                        Filter
                    </button>
                    
                    @if(request()->anyFilled(['search', 'status', 'date_from', 'date_to']))
                        <a href="{{ route('admin.invitations.index') }}" 
                           class="px-6 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            <!-- Bulk Actions -->
            <div class="mb-4 hidden" id="bulkActions">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 flex items-center justify-between">
                    <span class="text-sm text-blue-800">
                        <span id="selectedCount">0</span> item(s) selected
                    </span>
                    <div class="flex space-x-2">
                        <button onclick="confirmBulkDelete()" 
                                class="px-4 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700">
                            Delete Selected
                        </button>
                        <button onclick="clearSelection()" 
                                class="px-4 py-2 bg-gray-200 text-gray-700 text-sm rounded-lg hover:bg-gray-300">
                            Cancel
                        </button>
                    </div>
                </div>
            </div>

            <!-- Invitations Table -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-white">All Invitations (Admin View)</h3>
                        <span class="text-xs text-gray-400">Total: {{ $invitations->total() }}</span>
                    </div>
                </div>
                
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 w-10">
                                    <input type="checkbox" id="selectAll" class="rounded border-gray-300">
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">ID</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Vendor</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Sent By</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Doc</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($invitations as $inv)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <input type="checkbox" class="select-item rounded border-gray-300" value="{{ $inv->id }}">
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">#{{ $inv->id }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-br from-red-600 to-black rounded-full flex items-center justify-center">
                                            <span class="text-white text-xs font-bold">{{ substr($inv->vendor->nama_perusahaan ?? '?', 0, 1) }}</span>
                                        </div>
                                        <span class="ml-2 font-medium text-gray-900">{{ $inv->vendor->nama_perusahaan ?? 'Deleted' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600 max-w-xs truncate">{{ $inv->title }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $inv->sender->name ?? 'Unknown' }}</td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $inv->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full
                                        @if($inv->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($inv->status == 'accepted') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($inv->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if($inv->document_path)
                                        <span class="text-green-600">✓</span>
                                    @else
                                        <span class="text-gray-300">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex space-x-2">
                                        <a href="{{ route('admin.invitations.show', $inv) }}" 
                                           class="p-1 text-blue-600 hover:text-blue-800" title="View">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0zM2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </a>
                                        <a href="{{ route('admin.invitations.edit', $inv) }}" 
                                           class="p-1 text-green-600 hover:text-green-800" title="Edit">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.invitations.destroy', $inv) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Delete this invitation? This action cannot be undone.')"
                                              class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1 text-red-600 hover:text-red-800" title="Delete">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="9" class="px-6 py-12 text-center text-gray-500">
                                    No invitations found.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($invitations->hasPages())
                <div class="px-6 py-4 border-t border-gray-200">
                    {{ $invitations->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Bulk Delete Form -->
    <form id="bulkDeleteForm" action="{{ route('admin.invitations.bulk-destroy') }}" method="POST" style="display: none;">
        @csrf
        <input type="hidden" name="ids" id="bulkIds">
    </form>

    <script>
        // Select All functionality
        document.getElementById('selectAll').addEventListener('change', function(e) {
            document.querySelectorAll('.select-item').forEach(cb => cb.checked = e.target.checked);
            updateBulkActions();
        });

        document.querySelectorAll('.select-item').forEach(cb => {
            cb.addEventListener('change', updateBulkActions);
        });

        function updateBulkActions() {
            const selected = document.querySelectorAll('.select-item:checked');
            const count = selected.length;
            
            if (count > 0) {
                document.getElementById('bulkActions').classList.remove('hidden');
                document.getElementById('selectedCount').textContent = count;
            } else {
                document.getElementById('bulkActions').classList.add('hidden');
            }
        }

        function confirmBulkDelete() {
            const selected = document.querySelectorAll('.select-item:checked');
            const ids = Array.from(selected).map(cb => cb.value);
            
            if (confirm(`Delete ${ids.length} invitation(s)? This action cannot be undone.`)) {
                document.getElementById('bulkIds').value = JSON.stringify(ids);
                document.getElementById('bulkDeleteForm').submit();
            }
        }

        function clearSelection() {
            document.querySelectorAll('.select-item:checked').forEach(cb => cb.checked = false);
            document.getElementById('selectAll').checked = false;
            updateBulkActions();
        }
    </script>
</x-app-layout>