<?php

namespace App\Console\Commands;

use App\Models\Vendor;
use App\Models\VendorLegalDocument;
use App\Models\VendorSupportDocument;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\VendorExpiredMail;
use App\Mail\VendorWillExpireMail;
use App\Mail\VendorExpiredStaffNotification;

class CheckExpiredVendors extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'vendors:check-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check expired vendors and update their status';

    /**
     * Execute the console command.
     */
public function handle()
{
    $this->info('Checking expired vendors...');
    
    $expiredCount = 0;
    $willExpireCount = 0;

    $expiredVendors = Vendor::expired()->get();
    foreach ($expiredVendors as $vendor) {
        $this->processExpiredVendor($vendor);
        $expiredCount++;
    }

    $willExpireVendors = Vendor::willExpire()->get();
    foreach ($willExpireVendors as $vendor) {
        $sent = $this->sendWillExpireNotification($vendor); // ← terima return value
        if ($sent) $willExpireCount++; // ← hanya naik jika benar-benar terkirim
    }

    $this->info("Processed {$expiredCount} expired vendors.");
    $this->info("Sent {$willExpireCount} will-expire notifications.");
    $this->info('Expired vendors check completed.');
    
    return Command::SUCCESS;
}


    /**
     * Process expired vendor
     */
    private function processExpiredVendor(Vendor $vendor)
    {
        try {
            $this->info("Processing expired vendor: {$vendor->nama_perusahaan} (ID: {$vendor->id})");

            // 1. Arsipkan semua dokumen
            $vendor->archiveAllDocuments('Vendor registration expired');

            // 2. Ubah status menjadi pending
            $vendor->status_verifikasi = 'pending';
            $vendor->save();

            // 3. Kirim email notifikasi ke vendor
            try {
                if ($vendor->user && $vendor->user->email) {
                    Mail::to($vendor->user->email)->send(new VendorExpiredMail($vendor));
                    $this->info("Expired email sent to vendor: {$vendor->user->email}");
                }
            } catch (\Exception $e) {
                Log::error("Failed to send expired email to vendor {$vendor->id}: " . $e->getMessage());
            }

            // 4. Kirim notifikasi ke staff (opsional)
            try {
                // Bisa kirim ke semua staff atau ke staff tertentu
                // Mail::to('staff@example.com')->send(new VendorExpiredStaffNotification($vendor));
            } catch (\Exception $e) {
                Log::error("Failed to send staff notification for vendor {$vendor->id}: " . $e->getMessage());
            }

            Log::info("Vendor {$vendor->id} has been expired and set to pending", [
                'vendor_name' => $vendor->nama_perusahaan,
                'expired_at' => $vendor->expired_at,
                'documents_archived' => true
            ]);

        } catch (\Exception $e) {
            Log::error("Error processing expired vendor {$vendor->id}: " . $e->getMessage());
            $this->error("Error processing vendor {$vendor->id}: " . $e->getMessage());
        }
    }

private function sendWillExpireNotification(Vendor $vendor): bool // ← return bool
{
    if ($vendor->last_notification_sent && 
        $vendor->last_notification_sent->diffInDays(now()) < 7) {
        $this->line("  [SKIP] {$vendor->nama_perusahaan} - notif sudah dikirim baru-baru ini");
        return false;
    }

    try {
        $daysLeft = (int) now()->diffInDays($vendor->expired_at);
        
        $this->line("  [INFO] {$vendor->nama_perusahaan} - expires in {$daysLeft} days");

        // Hapus kondisi in_array saat testing, kembalikan saat production
        // if (in_array($daysLeft, [30, 14, 7, 3, 1])) {
        
            if (!$vendor->user || !$vendor->user->email) {
                $this->warn("  [WARN] No email for vendor {$vendor->id}");
                return false;
            }

            Mail::to($vendor->user->email)->send(new VendorWillExpireMail($vendor, $daysLeft));
            
            $vendor->last_notification_sent = now();
            $vendor->save();
            
            $this->info("  [SENT] Email → {$vendor->user->email} (T-{$daysLeft} days)");
            return true;

        // }

        // $this->line("  [SKIP] {$daysLeft} days - not in notification schedule");
        // return false;

    } catch (\Exception $e) {
        $this->error("  [ERROR] " . $e->getMessage()); // ← tampilkan error di console
        Log::error("Failed to send will expire email to vendor {$vendor->id}: " . $e->getMessage());
        return false;
    }
}
}