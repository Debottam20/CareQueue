<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Models\Doctor;
use App\Models\Patient;
use App\Models\TimeSlot;
use App\Models\User;
use Illuminate\Console\Command;

class SyncTableAutoIncrements extends Command
{
    protected $signature = 'ids:sync';

    protected $description = 'Sync AUTO_INCREMENT values to reuse deleted ID gaps';

    public function handle(): int
    {
        $models = [
            User::class,
            Patient::class,
            Doctor::class,
            Appointment::class,
            TimeSlot::class,
        ];

        foreach ($models as $model) {
            $model::syncAutoIncrement();
            $this->line(sprintf(
                '%s: next ID will be %d',
                (new $model)->getTable(),
                $model::nextAvailableId()
            ));
        }

        $this->info('AUTO_INCREMENT values synced.');

        return self::SUCCESS;
    }
}
