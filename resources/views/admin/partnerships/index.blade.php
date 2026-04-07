<x-app-layout>
    <div class="min-h-screen bg-gradient-to-br from-gray-50 to-gray-100 py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <div class="p-3 bg-gradient-to-r from-red-600 to-black rounded-xl shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">Partnership Requests</h1>
                            <p class="text-sm text-gray-600">Manage all vendor partnership requests</p>
                        </div>
                    </div>
                </div>
                
                <!-- Stats (clickable: filter by status) -->
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mt-6">
                    <a href="{{ route('admin.partnerships.index', request()->only('search')) }}" 
                       class="bg-white rounded-xl shadow-md p-4 border-l-4 border-red-600 hover:shadow-lg transition {{ !request('status') ? 'ring-2 ring-red-500 ring-offset-2' : '' }}">
                        <p class="text-sm text-gray-600">Total</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $totalCount }}</p>
                    </a>
                    <a href="{{ route('admin.partnerships.index', ['status' => 'pending'] + request()->except('status')) }}" 
                       class="bg-white rounded-xl shadow-md p-4 border-l-4 border-yellow-500 hover:shadow-lg transition {{ request('status') === 'pending' ? 'ring-2 ring-yellow-500 ring-offset-2' : '' }}">
                        <p class="text-sm text-gray-600">Pending</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $pendingCount }}</p>
                    </a>
                    <a href="{{ route('admin.partnerships.index', ['status' => 'approved'] + request()->except('status')) }}" 
                       class="bg-white rounded-xl shadow-md p-4 border-l-4 border-green-600 hover:shadow-lg transition {{ request('status') === 'approved' ? 'ring-2 ring-green-500 ring-offset-2' : '' }}">
                        <p class="text-sm text-gray-600">Approved</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $approvedCount }}</p>
                    </a>
                    <a href="{{ route('admin.partnerships.index', ['status' => 'rejected'] + request()->except('status')) }}" 
                       class="bg-white rounded-xl shadow-md p-4 border-l-4 border-red-600 hover:shadow-lg transition {{ request('status') === 'rejected' ? 'ring-2 ring-red-500 ring-offset-2' : '' }}">
                        <p class="text-sm text-gray-600">Rejected</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $rejectedCount }}</p>
                    </a>
                </div>
            </div>

            <!-- Search & filter bar -->
            <div class="mb-6 flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
                <form method="GET" action="{{ route('admin.partnerships.index') }}" class="flex flex-1 w-full sm:max-w-md gap-2">
                    @if(request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    <input type="search" name="search" value="{{ request('search') }}" placeholder="Search vendor, title, description..."
                           class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500 text-gray-900">
                    <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded-lg hover:bg-gray-800 transition font-medium whitespace-nowrap">
                        Search
                    </button>
                    @if(request('search') || request('status'))
                        <a href="{{ route('admin.partnerships.index') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 transition font-medium whitespace-nowrap">
                            Clear
                        </a>
                    @endif
                </form>
                <p class="text-sm text-gray-600">
                    @if(request('status'))
                        <span class="font-medium">Filter: {{ ucfirst(request('status')) }}</span>
                        @if(request('search'))
                            · Search: "{{ request('search') }}"
                        @endif
                    @elseif(request('search'))
                        <span class="font-medium">Search: "{{ request('search') }}"</span>
                    @else
                        <span>Showing all</span>
                    @endif
                    — {{ $partnerships->total() }} {{ Str::plural('request', $partnerships->total()) }}
                    @if($partnerships->total() > 0)
                        (page {{ $partnerships->currentPage() }} of {{ $partnerships->lastPage() }})
                    @endif
                </p>
            </div>
            
            <!-- Table -->
            <div class="bg-white rounded-2xl shadow-xl border border-gray-200 overflow-hidden">
                <div class="px-6 py-4 bg-gradient-to-r from-gray-900 to-black border-b border-gray-800 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
                    <h2 class="text-lg font-semibold text-white">
                        @if(request('status'))
                            {{ ucfirst(request('status')) }} Requests
                        @else
                            All Partnership Requests
                        @endif
                    </h2>
                    <span class="text-gray-300 text-sm">10 per page</span>
                </div>
                
                <div class="overflow-x-auto">
                    @if($partnerships->isEmpty())
                        <div class="px-6 py-12 text-center">
                            <svg class="mx-auto w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            <p class="mt-4 text-gray-600 font-medium">No partnership requests found.</p>
                            <p class="text-sm text-gray-500 mt-1">
                                @if(request('search') || request('status'))
                                    Try changing the filter or search term.
                                @else
                                    There are no partnership requests yet.
                                @endif
                            </p>
                            <a href="{{ route('admin.partnerships.index') }}" class="inline-block mt-4 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition text-sm font-medium">
                                Clear filters
                            </a>
                        </div>
                    @else
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Vendor</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Title</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Submitted</th>
                                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-700 uppercase">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($partnerships as $partnership)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="w-8 h-8 bg-gradient-to-br from-red-600 to-black rounded-full flex items-center justify-center">
                                            <span class="text-white text-xs font-bold">{{ substr($partnership->vendor->nama_perusahaan ?? 'NA', 0, 1) }}</span>
                                        </div>
                                        <span class="ml-2 font-medium text-gray-900">{{ $partnership->vendor->nama_perusahaan ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $partnership->judul_kerjasama }}</td>
                                <td class="px-6 py-4">
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full 
                                        @if($partnership->status == 'pending') bg-yellow-100 text-yellow-800
                                        @elseif($partnership->status == 'approved') bg-green-100 text-green-800
                                        @else bg-red-100 text-red-800 @endif">
                                        {{ ucfirst($partnership->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">{{ $partnership->created_at->format('d M Y') }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-2">
                                        <a href="{{ route('admin.partnerships.show', $partnership) }}" 
                                           class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-100 transition text-sm">
                                            View
                                        </a>
                                        <a href="{{ route('admin.partnerships.edit', $partnership) }}" 
                                           class="px-3 py-1 bg-amber-50 text-amber-600 rounded-lg hover:bg-amber-100 transition text-sm">
                                            Edit
                                        </a>
                                        @if($partnership->request_file)
                                        <a href="{{ route('admin.partnership.download-request', $partnership->id) }}" 
                                           class="px-3 py-1 bg-green-50 text-green-600 rounded-lg hover:bg-green-100 transition text-sm">
                                            Doc
                                        </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @endif
                </div>
                
                @if($partnerships->hasPages())
                <!-- Pagination (Next / Previous + page numbers, query string preserved) -->
                <div class="px-6 py-4 border-t border-gray-200 flex flex-wrap items-center justify-between gap-2">
                    <p class="text-sm text-gray-600">
                        Showing {{ $partnerships->firstItem() ?? 0 }}–{{ $partnerships->lastItem() ?? 0 }} of {{ $partnerships->total() }}
                    </p>
                    <nav class="flex items-center gap-1">
                        {{ $partnerships->withQueryString()->links() }}
                    </nav>
                </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>