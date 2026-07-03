<?php

namespace App\Models\Concerns;

use Illuminate\Support\Facades\DB;

trait ReusesDeletedIds
{
    public static function bootReusesDeletedIds(): void
    {
        static::creating(function ($model) {
            if (! $model->getIncrementing()) {
                return;
            }

            $keyName = $model->getKeyName();

            if ($model->getAttribute($keyName) !== null) {
                return;
            }

            $model->setAttribute($keyName, static::nextAvailableId());
        });

        static::deleted(function () {
            if (! (new static)->getIncrementing()) {
                return;
            }

            static::syncAutoIncrement();
        });
    }

    public static function nextAvailableId(): int
    {
        $instance = new static;
        $keyName = $instance->getKeyName();

        $ids = static::query()
            ->orderBy($keyName)
            ->pluck($keyName);

        $next = 1;

        foreach ($ids as $id) {
            if ((int) $id > $next) {
                return $next;
            }

            $next = (int) $id + 1;
        }

        return $next;
    }

    public static function syncAutoIncrement(): void
    {
        $table = (new static)->getTable();
        $next = static::nextAvailableId();

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `{$table}` AUTO_INCREMENT = {$next}");
        }
    }
}
