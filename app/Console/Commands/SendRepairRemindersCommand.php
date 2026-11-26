<?php

namespace App\Console\Commands;

use App\Mail\RepairFollowUpReminderMail;
use App\Models\ActivityLog;
use App\Models\Diagnosis;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class SendRepairRemindersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'techsoepair:send-repair-reminders 
                            {--days=7 : Jumlah hari pasca diagnosis untuk mengirimkan pengingat}
                            {--dry-run : Simulasi pengecekan tanpa mengirimkan email}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirimkan email pengingat konfirmasi perbaikan otomatis untuk pelaporan dampak SDG 12';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $days = (int) $this->option('days');
        $isDryRun = (bool) $this->option('dry-run');

        $cutoffDate = now()->subDays($days);

        $this->info("Mencari diagnosis selesai sebelum {$cutoffDate->toDateString()} yang belum memiliki konfirmasi perbaikan...");

        $diagnoses = Diagnosis::query()
            ->where('status', 'completed')
            ->whereNull('follow_up_sent_at')
            ->where('created_at', '<=', $cutoffDate)
            ->whereDoesntHave('repairConfirmation')
            ->with(['user', 'device', 'category'])
            ->get();

        if ($diagnoses->isEmpty()) {
            $this->info('Tidak ada diagnosis yang memerlukan pengingat saat ini.');
            return self::SUCCESS;
        }

        $this->info("Ditemukan {$diagnoses->count()} diagnosis yang memenuhi syarat pengingat tindak lanjut.");

        $sentCount = 0;
        foreach ($diagnoses as $diagnosis) {
            $user = $diagnosis->user;
            if (!$user || empty($user->email)) {
                $this->warn("Diagnosis #{$diagnosis->id} dilewati karena pengguna tidak memiliki alamat email valid.");
                continue;
            }

            if ($isDryRun) {
                $this->line("[DRY-RUN] Akan dikirimkan pengingat ke {$user->email} untuk {$diagnosis->device->brand} {$diagnosis->device->model}");
                $sentCount++;
                continue;
            }

            try {
                Mail::to($user->email)->send(new RepairFollowUpReminderMail($diagnosis));

                $diagnosis->update([
                    'follow_up_sent_at' => now(),
                ]);

                $sentCount++;
                $this->info("[SENT] Email pengingat terkirim ke {$user->email} (Diagnosis #{$diagnosis->id})");
            } catch (\Throwable $e) {
                $this->error("Gagal mengirim email ke {$user->email}: {$e->getMessage()}");
                Log::error("Failed sending repair follow-up email to {$user->email}: " . $e->getMessage());
            }
        }

        if (!$isDryRun && $sentCount > 0) {
            ActivityLog::log(
                'send_followup_reminders',
                'sustainability',
                "Mengirimkan {$sentCount} email pengingat tindak lanjut status perbaikan SDG 12."
            );
        }

        $this->info("Proses selesai. Total email diproses: {$sentCount}");

        return self::SUCCESS;
    }
}
