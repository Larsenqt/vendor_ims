<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CooperationRequest;
use App\Models\CooperationDocument;
use Illuminate\Http\Request;

class AdminPartnershipController extends Controller
{
    public function index(Request $request)
    {
        $query = CooperationRequest::with('vendor')->latest();

        if ($request->filled('status') && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }


        if ($request->filled('search')) {
            $term = '%' . $request->search . '%';
            $query->where(function ($q) use ($term) {
                $q->where('judul_kerjasama', 'like', $term)
                    ->orWhere('deskripsi', 'like', $term)
                    ->orWhereHas('vendor', function ($q2) use ($term) {
                        $q2->where('nama_perusahaan', 'like', $term);
                    });
            });
        }

        $partnerships = $query->paginate(10)->withQueryString();

        $totalCount = CooperationRequest::count();
        $pendingCount = CooperationRequest::where('status', 'pending')->count();
        $approvedCount = CooperationRequest::where('status', 'approved')->count();
        $rejectedCount = CooperationRequest::where('status', 'rejected')->count();

        return view('admin.partnerships.index', compact(
            'partnerships',
            'totalCount',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }

    public function show(CooperationRequest $partnership)
    {
        $partnership->load('vendor','documents');

        return view('admin.partnerships.show', compact('partnership'));
    }

    public function edit(CooperationRequest $partnership)
    {
        $partnership->load('vendor');

        return view('admin.partnerships.edit', compact('partnership'));
    }

    public function update(Request $request, CooperationRequest $partnership)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'rejection_reason' => 'nullable|string|max:1000',
        ]);

        $partnership->status = $validated['status'];
        $partnership->rejection_reason = $validated['rejection_reason'] ?? null;

        if ($validated['status'] === 'approved') {
            $partnership->approved_by = auth()->id();
            $partnership->approved_at = now();
        } else {
            $partnership->approved_by = null;
            $partnership->approved_at = null;
            if ($validated['status'] !== 'rejected') {
                $partnership->rejection_reason = null;
            }
        }

        $partnership->save();

        return redirect()->route('admin.partnerships.show', $partnership)->with('success', 'Partnership request updated successfully.');
    }

    public function destroy(CooperationRequest $partnership)
    {
        $partnership->delete();

        return back()->with('success','Deleted');
    }

    public function downloadRequest($id)
    {
        $data = CooperationRequest::findOrFail($id);

        return response()->download(
            storage_path('app/public/'.$data->request_file)
        );
    }

    public function downloadDocument($id)
    {
        $doc = CooperationDocument::findOrFail($id);

        return response()->download(
            storage_path('app/public/'.$doc->file_path)
        );
    }
}