<?php

namespace App\Console\Commands;

use App\Models\Tender;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Kavenegar;
use Carbon\Carbon;

class SendTenderDeadlineNotifications extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tender:send-deadline-notifications';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send SMS notifications 2 days before tender proposal deadlines';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Calculate the target date (2 days from now)
        $targetDate = Carbon::now()->addDays(2)->toDateString();

        // Find all tenders with proposal_deadline matching target date and status = in_progress
        $tenders = Tender::where('proposal_deadline', $targetDate)
            ->where('status', 'in_progress')
            ->get();

        if ($tenders->isEmpty()) {
            $this->info("No tenders with deadline on {$targetDate}");
            Log::info("Tender deadline check: No tenders found for {$targetDate}");
            return 0;
        }

        $this->info("Found {$tenders->count()} tender(s) with deadline on {$targetDate}");

        // Fixed admin numbers to receive SMS
        $adminNumbers = ['09917737109' , '09177137401','09177272978'];

        foreach ($tenders as $tender) {
            $this->info("Processing: {$tender->title}");

            foreach ($adminNumbers as $number) {
                try {
                    // Prepare tender title for token20 (max 8 spaces)
                    $tenderTitle = !empty(trim($tender->title))
                        ? trim($tender->title)
                        : 'نامشخص';
                    
                    // Count spaces in tender title
                    $spaceCount = substr_count($tenderTitle, ' ');
                    
                    // If more than 8 spaces, truncate and add "..."
                    if ($spaceCount > 8) {
                        $words = explode(' ', $tenderTitle);
                        $tenderTitle = implode(' ', array_slice($words, 0, 9)) . '...';
                    }

                    // Prepare employer for token10 (max 5 spaces)
                    $employer = !empty(trim($tender->employer))
                        ? trim($tender->employer)
                        : 'نامشخص';
                    
                    // Count spaces in employer
                    $employerSpaceCount = substr_count($employer, ' ');
                    
                    // If more than 5 spaces, truncate and add "..."
                    if ($employerSpaceCount > 5) {
                        $words = explode(' ', $employer);
                        $employer = implode(' ', array_slice($words, 0, 6)) . '...';
                    }

                    $deadline = \Morilog\Jalali\Jalalian::fromCarbon(Carbon::parse($tender->proposal_deadline))
                        ->format('Y/m/d');

                    // Send SMS using Kavenegar VerifyLookup with template
                    // Template: tender-deadline-reminder
                    // Uses: token20 for title, token10 for employer, token for deadline
                    Kavenegar::VerifyLookup(
                        $number,
                        $deadline,      // token
                        $employer,      // token10
                        $tenderTitle,   // token20
                        "tender-deadline-reminder"
                    );

                    $this->info("✓ SMS sent to {$number}");
                    Log::info("Tender deadline SMS sent", [
                        'tender_id' => $tender->id,
                        'phone' => $number,
                        'deadline' => $tender->proposal_deadline
                    ]);

                } catch (\Exception $e) {
                    $this->error("✗ Failed to send SMS to {$number}: " . $e->getMessage());
                    Log::error("Tender deadline SMS failed", [
                        'tender_id' => $tender->id,
                        'phone' => $number,
                        'error' => $e->getMessage()
                    ]);
                }
            }
        }

        $this->info("Tender deadline notifications completed!");
        return 0;
    }
}

