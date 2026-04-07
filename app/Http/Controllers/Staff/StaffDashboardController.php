<?php
// app/Http/Controllers/Staff/StaffDashboardController.php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CooperationRequest;
use App\Models\Vendor;
use App\Models\VendorLegalDocument;
use App\Models\VendorSupportDocument;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use App\Mail\VendorWillExpireMail;

class StaffDashboardController extends Controller
{
    public function dashboard()
    {
        // Cache stats untuk 5 menit (300 detik) agar tidak query berulang
        $stats = Cache::remember('staff_dashboard_stats', 300, function () {
            return $this->getDashboardStats();
        });

        // Chart data - cache lebih lama (15 menit) karena jarang berubah
        $chartData = Cache::remember('staff_dashboard_charts', 900, function () {
            return $this->getChartData();
        });

        // Recent activities - tidak di-cache atau cache pendek (1 menit)
        $recentData = $this->getRecentActivities();

        return view('staff.dashboard', array_merge(
            $stats,
            $chartData,
            $recentData,
            [
                'staffInfo' => [
                    'name' => auth()->user()->name,
                    'email' => auth()->user()->email,
                    'join_date' => auth()->user()->created_at,
                ]
            ]
        ));
    }

    /**
     * Get dashboard stats dengan query optimal
     */
    private function getDashboardStats()
    {
        // Gunakan raw query untuk menghitung semua stat sekaligus
        $vendorStats = Vendor::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status_verifikasi = 'draft' THEN 1 ELSE 0 END) as draft,
            SUM(CASE WHEN status_verifikasi = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status_verifikasi = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status_verifikasi = 'rejected' THEN 1 ELSE 0 END) as rejected
        ")->first();

        // Cooperation stats
        $cooperationStats = CooperationRequest::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
        ")->first();

        // Document stats dengan single query per tabel
        $legalStats = VendorLegalDocument::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) as new_today,
            SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 ELSE 0 END) as new_week
        ")->first();

        $supportStats = VendorSupportDocument::selectRaw("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
            SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) as new_today,
            SUM(CASE WHEN created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY) THEN 1 ELSE 0 END) as new_week
        ")->first();

        return [
            'vendorStats' => [
                'total' => $vendorStats->total,
                'draft' => $vendorStats->draft,
                'pending' => $vendorStats->pending,
                'approved' => $vendorStats->approved,
                'rejected' => $vendorStats->rejected,
            ],
            'cooperationStats' => [
                'total' => $cooperationStats->total,
                'pending' => $cooperationStats->pending,
                'approved' => $cooperationStats->approved,
                'rejected' => $cooperationStats->rejected,
            ],
            'documentStats' => [
                'legal' => [
                    'total' => $legalStats->total,
                    'pending' => $legalStats->pending,
                    'approved' => $legalStats->approved,
                    'rejected' => $legalStats->rejected,
                    'new_today' => $legalStats->new_today,
                    'new_week' => $legalStats->new_week,
                ],
                'support' => [
                    'total' => $supportStats->total,
                    'pending' => $supportStats->pending,
                    'approved' => $supportStats->approved,
                    'rejected' => $supportStats->rejected,
                    'new_today' => $supportStats->new_today,
                    'new_week' => $supportStats->new_week,
                ],
                'total_pending' => $legalStats->pending + $supportStats->pending,
                'total_documents' => $legalStats->total + $supportStats->total,
            ],
        ];
    }

    /**
     * Get chart data dengan aggregasi bulanan
     */
    private function getChartData()
    {
        // Pastikan Carbon menggunakan format yang benar
        $sixMonthsAgo = Carbon::now()->subMonths(6)->startOfMonth();

        // Monthly partnership requests
        $monthlyRequests = CooperationRequest::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', $sixMonthsAgo)
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->keyBy(function($item) {
                return $item->year . '-' . $item->month;
            });

        // Monthly legal documents
        $monthlyLegal = VendorLegalDocument::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', $sixMonthsAgo)
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->keyBy(function($item) {
                return $item->year . '-' . $item->month;
            });

        // Monthly support documents
        $monthlySupport = VendorSupportDocument::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month'),
                DB::raw('COUNT(*) as total')
            )
            ->where('created_at', '>=', $sixMonthsAgo)
            ->groupBy('year', 'month')
            ->orderBy('year', 'asc')
            ->orderBy('month', 'asc')
            ->get()
            ->keyBy(function($item) {
                return $item->year . '-' . $item->month;
            });

        // Generate 6 months period
        $chartMonths = [];
        $chartData = [];
        $docChartLegal = [];
        $docChartSupport = [];

        for ($i = 5; $i >= 0; $i--) {
            // PERBAIKAN: Gunakan int untuk parameter
            $date = Carbon::now()->subMonths((int)$i);
            $key = $date->year . '-' . $date->month;
            $monthName = $date->format('M Y');
            
            $chartMonths[] = $monthName;
            $chartData[] = (int)($monthlyRequests[$key]->total ?? 0);
            $docChartLegal[] = (int)($monthlyLegal[$key]->total ?? 0);
            $docChartSupport[] = (int)($monthlySupport[$key]->total ?? 0);
        }

        // Debugging: log data chart
        \Log::info('Chart Data:', [
            'chartMonths' => $chartMonths,
            'chartData' => $chartData,
            'docChartLegal' => $docChartLegal,
            'docChartSupport' => $docChartSupport,
        ]);

        // Get stats untuk chart status
        $vendorStats = $this->getVendorStats();
        $legalStats = $this->getLegalStats();
        $supportStats = $this->getSupportStats();
        $cooperationStats = $this->getCooperationStats();

        return [
            'chartMonths' => $chartMonths,
            'chartData' => $chartData,
            'docChartLegal' => $docChartLegal,
            'docChartSupport' => $docChartSupport,
            'vendorStatusData' => [
                (int)($vendorStats->draft ?? 0),
                (int)($vendorStats->pending ?? 0),
                (int)($vendorStats->approved ?? 0),
                (int)($vendorStats->rejected ?? 0),
            ],
            'documentStatusData' => [
                (int)(($legalStats->pending ?? 0) + ($supportStats->pending ?? 0)),
                (int)(($legalStats->approved ?? 0) + ($supportStats->approved ?? 0)),
                (int)(($legalStats->rejected ?? 0) + ($supportStats->rejected ?? 0)),
            ],
            'cooperationStatusData' => [
                (int)($cooperationStats->pending ?? 0),
                (int)($cooperationStats->approved ?? 0),
                (int)($cooperationStats->rejected ?? 0),
            ],
        ];
    }

    /**
     * Cek vendor yang akan expired dan kirim notifikasi
     */
    public function checkExpiringVendors(Request $request)
    {
        // PERBAIKAN: Pastikan days adalah integer
        $days = (int)$request->get('days', 30);
        
        // Cari vendor yang akan expired dalam X hari ke depan
        $expiringVendors = Vendor::where('status_verifikasi', 'approved')
            ->where('vendor_status', 'active')
            ->where('expired_at', '>', now())
            ->where('expired_at', '<=', now()->addDays($days))
            ->where('is_archived', false)
            ->with('user')
            ->get();
        
        $results = [];
        $sentCount = 0;
        $skipCount = 0;
        
        foreach ($expiringVendors as $vendor) {
            $daysLeft = (int) now()->diffInDays($vendor->expired_at);
            $lastSent = $vendor->last_notification_sent;
            
            // Cek apakah perlu dikirim (belum pernah dikirim atau sudah lebih dari 7 hari)
            $shouldSend = false;
            $reason = '';
            
            if (!$lastSent) {
                $shouldSend = true;
                $reason = 'Belum pernah dikirim';
            } elseif ($lastSent->diffInDays(now()) >= 7) {
                $shouldSend = true;
                $reason = 'Terakhir dikirim ' . $lastSent->diffForHumans();
            } else {
                $reason = 'Terakhir dikirim ' . $lastSent->diffForHumans() . ' (minimal 7 hari)';
                $skipCount++;
            }
            
            $result = [
                'vendor' => $vendor,
                'days_left' => $daysLeft,
                'last_sent' => $lastSent,
                'should_send' => $shouldSend,
                'reason' => $reason,
                'sent' => false
            ];
            
            if ($shouldSend && $vendor->user && $vendor->user->email) {
                try {
                    Mail::to($vendor->user->email)->send(new VendorWillExpireMail($vendor, $daysLeft));
                    
                    // Update last_notification_sent
                    $vendor->last_notification_sent = now();
                    $vendor->save();
                    
                    $result['sent'] = true;
                    $sentCount++;
                    
                } catch (\Exception $e) {
                    $result['error'] = $e->getMessage();
                }
            } elseif (!$vendor->user || !$vendor->user->email) {
                $result['reason'] = 'Email tidak ditemukan';
                $skipCount++;
            }
            
            $results[] = $result;
        }
        
        // Return view dengan hasil
        return view('staff.expiring-vendors', [
            'expiringVendors' => $expiringVendors,
            'results' => $results,
            'sentCount' => $sentCount,
            'skipCount' => $skipCount,
            'days' => $days,
            'totalFound' => $expiringVendors->count(),
        ]);
    }
    
    /**
     * Preview vendor yang akan expired (tanpa mengirim email)
     */
    public function previewExpiringVendors(Request $request)
    {
        // PERBAIKAN: Pastikan days adalah integer
        $days = (int)$request->get('days', 30);
        
        $expiringVendors = Vendor::where('status_verifikasi', 'approved')
            ->where('vendor_status', 'active')
            ->where('expired_at', '>', now())
            ->where('expired_at', '<=', now()->addDays($days))
            ->where('is_archived', false)
            ->with('user')
            ->orderBy('expired_at', 'asc')
            ->get();
        
        return view('staff.expiring-vendors-preview', [
            'expiringVendors' => $expiringVendors,
            'days' => $days,
            'totalFound' => $expiringVendors->count(),
        ]);
    }
    
    /**
     * Kirim email ke vendor tertentu
     */
    public function sendVendorNotification(Request $request, $vendorId)
    {
        $vendor = Vendor::with('user')->findOrFail($vendorId);
        
        if (!$vendor->user || !$vendor->user->email) {
            return redirect()->back()->with('error', 'Email tidak ditemukan untuk vendor ini.');
        }
        
        $daysLeft = (int) now()->diffInDays($vendor->expired_at);
        
        try {
            Mail::to($vendor->user->email)->send(new VendorWillExpireMail($vendor, $daysLeft));
            
            $vendor->last_notification_sent = now();
            $vendor->save();
            
            return redirect()->back()->with('success', "Notifikasi berhasil dikirim ke {$vendor->nama_perusahaan}");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', "Gagal mengirim notifikasi: " . $e->getMessage());
        }
    }

    /**
     * Get recent activities dengan limit dan select spesifik
     */
    private function getRecentActivities()
    {
        $recentVendors = Vendor::select('id', 'nama_perusahaan', 'status_verifikasi', 'created_at', 'kota')
            ->latest()
            ->limit(5)
            ->get();

        $recentCooperations = CooperationRequest::select('id', 'judul_kerjasama', 'status', 'created_at', 'vendor_id')
            ->with(['vendor' => function($query) {
                $query->select('id', 'nama_perusahaan');
            }])
            ->latest()
            ->limit(5)
            ->get();

        $recentDocuments = $this->getRecentDocuments(5);

        return [
            'recentVendors' => $recentVendors,
            'recentCooperations' => $recentCooperations,
            'recentDocuments' => $recentDocuments,
        ];
    }

    /**
     * Get recent documents dengan union query
     */
    private function getRecentDocuments($limit = 5)
    {
        $legalQuery = VendorLegalDocument::select(
                'id',
                DB::raw("'legal' as type"),
                'type as doc_type',
                'vendor_id',
                'status',
                'created_at'
            )
            ->with(['vendor' => function($query) {
                $query->select('id', 'nama_perusahaan');
            }]);

        $supportQuery = VendorSupportDocument::select(
                'id',
                DB::raw("'support' as type"),
                'type as doc_type',
                'vendor_id',
                'status',
                'created_at'
            )
            ->with(['vendor' => function($query) {
                $query->select('id', 'nama_perusahaan');
            }]);

        $documents = $legalQuery->union($supportQuery)
            ->orderBy('created_at', 'desc')
            ->limit($limit)
            ->get();

        return $documents->map(function($doc) {
            return [
                'id' => $doc->id,
                'type' => $doc->type,
                'doc_type' => $doc->doc_type,
                'vendor_name' => $doc->vendor->nama_perusahaan ?? 'Unknown',
                'status' => $doc->status,
                'created_at' => $doc->created_at,
            ];
        });
    }

    private function getVendorStats()
    {
        return Vendor::selectRaw("
            SUM(CASE WHEN status_verifikasi = 'draft' THEN 1 ELSE 0 END) as draft,
            SUM(CASE WHEN status_verifikasi = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status_verifikasi = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status_verifikasi = 'rejected' THEN 1 ELSE 0 END) as rejected
        ")->first();
    }

    private function getCooperationStats()
    {
        return CooperationRequest::selectRaw("
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
        ")->first();
    }

    private function getLegalStats()
    {
        return VendorLegalDocument::selectRaw("
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
        ")->first();
    }

    private function getSupportStats()
    {
        return VendorSupportDocument::selectRaw("
            SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
            SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
            SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
        ")->first();
    }
}