<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VendorInvitation;
use App\Models\Vendor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminInvitationController extends Controller
{
    /**
     * Display a listing of all invitations
     */
    public function index(Request $request)
    {
        $query = VendorInvitation::with(['vendor', 'sender'])
            ->latest();

        // Filter by status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search by vendor name, title, or sender
        if ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                  ->orWhere('message', 'like', $term)
                  ->orWhereHas('vendor', function ($vendor) use ($term) {
                      $vendor->where('nama_perusahaan', 'like', $term);
                  })
                  ->orWhereHas('sender', function ($sender) use ($term) {
                      $sender->where('name', 'like', $term);
                  });
            });
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $invitations = $query->paginate(15)->withQueryString();

        // Stats - FIXED: Only count pending for notifications
        $stats = [
            'total' => VendorInvitation::count(),
            'pending' => VendorInvitation::where('status', 'pending')->count(),
            'accepted' => VendorInvitation::where('status', 'accepted')->count(),
            'rejected' => VendorInvitation::where('status', 'rejected')->count(),
            'total_documents' => VendorInvitation::whereNotNull('document_path')->count(),
        ];

        // Monthly stats for chart
        $monthlyStats = VendorInvitation::selectRaw('
                DATE_FORMAT(created_at, "%Y-%m") as month,
                COUNT(*) as total,
                SUM(CASE WHEN status = "pending" THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = "accepted" THEN 1 ELSE 0 END) as accepted,
                SUM(CASE WHEN status = "rejected" THEN 1 ELSE 0 END) as rejected
            ')
            ->where('created_at', '>=', now()->subMonths(6))
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        // Share pending count with all views for sidebar notification
        view()->share('pendingInvitationsCount', $stats['pending']);

        return view('admin.invitations.index', compact('invitations', 'stats', 'monthlyStats'));
    }

    /**
     * Show invitation details
     */
    public function show(VendorInvitation $invitation)
    {
        $invitation->load(['vendor', 'sender']);
        
        // Share pending count with all views for sidebar notification
        $pendingInvitationsCount = VendorInvitation::where('status', 'pending')->count();
        view()->share('pendingInvitationsCount', $pendingInvitationsCount);
        
        return view('admin.invitations.show', compact('invitation'));
    }

    /**
     * Edit invitation (admin can edit any invitation)
     */
    public function edit(VendorInvitation $invitation)
    {
        $invitation->load(['vendor', 'sender']);
        $vendors = Vendor::orderBy('nama_perusahaan')->get(['id', 'nama_perusahaan']);
        $staff = User::whereIn('role', ['staff', 'admin'])->orderBy('name')->get(['id', 'name']);
        
        return view('admin.invitations.edit', compact('invitation', 'vendors', 'staff'));
    }

    /**
     * Update invitation
     */
    public function update(Request $request, VendorInvitation $invitation)
    {
        $request->validate([
            'vendor_id' => 'required|exists:vendors,id',
            'invited_by' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
            'status' => 'required|in:pending,accepted,rejected',
            'response_message' => 'nullable|string|max:5000',
            'responded_at' => 'nullable|date',
            'document' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        // Handle document upload if new file is provided
        if ($request->hasFile('document')) {
            // Delete old document
            if ($invitation->document_path) {
                Storage::disk('public')->delete($invitation->document_path);
            }
            
            $file = $request->file('document');
            $documentName = time() . '_' . $file->getClientOriginalName();
            $documentPath = $file->storeAs('invitations', $documentName, 'public');
            
            $invitation->document_name = $file->getClientOriginalName();
            $invitation->document_path = $documentPath;
        }

        $invitation->update([
            'vendor_id' => $request->vendor_id,
            'invited_by' => $request->invited_by,
            'title' => $request->title,
            'message' => $request->message,
            'status' => $request->status,
            'response_message' => $request->response_message,
            'responded_at' => $request->responded_at ?: ($request->status !== 'pending' ? now() : null),
        ]);

        return redirect()
            ->route('admin.invitations.show', $invitation)
            ->with('success', 'Invitation updated successfully.');
    }

    /**
     * Delete invitation (admin can delete any invitation)
     */
    public function destroy(VendorInvitation $invitation)
    {
        // Delete document if exists
        if ($invitation->document_path) {
            Storage::disk('public')->delete($invitation->document_path);
        }

        $vendorName = $invitation->vendor->nama_perusahaan ?? 'Unknown';
        $invitation->delete();

        return redirect()
            ->route('admin.invitations.index')
            ->with('success', "Invitation to {$vendorName} deleted successfully.");
    }

    /**
     * Bulk delete invitations
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:vendor_invitations,id',
        ]);

        $invitations = VendorInvitation::whereIn('id', $request->ids)->get();
        $count = $invitations->count();

        // Delete documents
        foreach ($invitations as $invitation) {
            if ($invitation->document_path) {
                Storage::disk('public')->delete($invitation->document_path);
            }
        }

        VendorInvitation::whereIn('id', $request->ids)->delete();

        return redirect()
            ->route('admin.invitations.index')
            ->with('success', "{$count} invitations deleted successfully.");
    }

    /**
     * Export invitations data
     */
    public function export(Request $request)
    {
        $query = VendorInvitation::with(['vendor', 'sender']);

        // Apply filters
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $invitations = $query->get();

        // Generate CSV
        $filename = 'invitations_export_' . now()->format('Y-m-d_His') . '.csv';
        $handle = fopen('php://output', 'w');
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        // Headers
        fputcsv($handle, [
            'ID', 'Vendor', 'Sent By', 'Title', 'Status', 
            'Response', 'Created At', 'Responded At', 'Has Document'
        ]);

        // Data
        foreach ($invitations as $inv) {
            fputcsv($handle, [
                $inv->id,
                $inv->vendor->nama_perusahaan ?? 'N/A',
                $inv->sender->name ?? 'N/A',
                $inv->title,
                $inv->status,
                $inv->response_message ?? '-',
                $inv->created_at->format('Y-m-d H:i'),
                $inv->responded_at ? $inv->responded_at->format('Y-m-d H:i') : '-',
                $inv->document_path ? 'Yes' : 'No',
            ]);
        }

        fclose($handle);
        exit;
    }

    /**
     * Download invitation document
     */
    public function downloadDocument(VendorInvitation $invitation)
    {
        if (!$invitation->document_path || !Storage::disk('public')->exists($invitation->document_path)) {
            return back()->with('error', 'Document not found.');
        }

        return Storage::disk('public')->download(
            $invitation->document_path,
            $invitation->document_name ?? 'invitation_document.pdf'
        );
    }

    /**
     * Force change status (admin override)
     */
    public function forceStatus(Request $request, VendorInvitation $invitation)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
            'response_message' => 'nullable|string|max:5000',
        ]);

        $invitation->update([
            'status' => $request->status,
            'response_message' => $request->response_message,
            'responded_at' => now(),
        ]);

        return back()->with('success', "Invitation status changed to {$request->status}.");
    }
}