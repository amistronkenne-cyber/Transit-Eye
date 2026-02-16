<?php

namespace App\Observers;

use Illuminate\Support\Str;
use App\Models\Package;

class PackageObserver
{
    /**
     * Handle the Package "created" event.
     */
    public function creating(Package $package)
    {
        //Générer un code type : TE-2026-AB12
        $date = now()->format('Y');
        $random = strtoupper(Str::random(4));
        $package->tracking_code = "TE-{$date}-{$random}";
    }

    /**
     * Handle the Package "updated" event.
     */
    public function updated(Package $package): void
    {
        //
    }

    /**
     * Handle the Package "deleted" event.
     */
    public function deleted(Package $package): void
    {
        //
    }

    /**
     * Handle the Package "restored" event.
     */
    public function restored(Package $package): void
    {
        //
    }

    /**
     * Handle the Package "force deleted" event.
     */
    public function forceDeleted(Package $package): void
    {
        //
    }
}
