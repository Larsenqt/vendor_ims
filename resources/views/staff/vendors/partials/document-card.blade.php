<div class="bg-gray-50 rounded-xl border border-gray-200 overflow-hidden hover:shadow-lg transition-all group {{ $archived ?? false ? 'opacity-75' : '' }}">
    <div class="px-4 py-3 bg-gradient-to-r from-gray-100 to-gray-50 border-b border-gray-200">
        <div class="flex items-center justify-between">
            <span class="text-sm font-semibold text-gray-800 uppercase">{{ str_replace('_', ' ', $doc->type) }}</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-medium
                @if($doc->status === 'approved') bg-green-100 text-green-700 border border-green-200
                @elseif($doc->status === 'rejected') bg-red-100 text-red-700 border border-red-200
                @else bg-yellow-100 text-yellow-700 border border-yellow-200 @endif">
                {{ ucfirst($doc->status) }}
            </span>
        </div>
    </div>
    <div class="p-4">
        @if($doc->document_number)
            <p class="text-xs text-gray-600 mb-2"><span class="font-medium">No:</span> {{ $doc->document_number }}</p>
        @endif
        <p class="text-xs text-gray-500 mb-3">{{ $doc->created_at->format('d M Y') }}</p>
        
        @if($archived ?? false)
            <div class="text-center text-xs text-gray-400 py-1">
                <span class="inline-flex items-center">
                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8" />
                    </svg>
                    Archived
                </span>
            </div>
        @else
            <div class="flex items-center space-x-2">
                <a href="{{ route('staff.vendors.' . $type . '.view', $doc) }}" target="_blank"
                   class="flex-1 text-center text-xs font-medium py-1.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">View</a>
                <a href="{{ route('staff.vendors.' . $type . '.download', $doc) }}"
                   class="flex-1 text-center text-xs font-medium py-1.5 bg-white border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-100 transition">Download</a>
            </div>
            @if($doc->status === 'pending')
                <div class="mt-3 pt-2 border-t border-gray-200 flex justify-center space-x-4">
                    <form action="{{ route('staff.vendors.' . $type . '.approve', $doc) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs text-green-600 hover:text-green-800 font-medium">Approve</button>
                    </form>
                    <span class="text-gray-300">|</span>
                    <form action="{{ route('staff.vendors.' . $type . '.reject', $doc) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-medium">Reject</button>
                    </form>
                </div>
            @endif
        @endif
    </div>
</div>