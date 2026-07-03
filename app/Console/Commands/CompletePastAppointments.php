<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use Illuminate\Console\Command;

class CompletePastAppointments extends Command
{
    protected $signature = 'appointments:complete-past';

    protected $description = 'Mark past confirmed/pending appointments as completed';

    public function handle(): int
    {
        $updated = Appointment::markPastAsCompleted();

        $this->info("Marked {$updated} appointment(s) as completed.");

        return self::SUCCESS;
    }
}
