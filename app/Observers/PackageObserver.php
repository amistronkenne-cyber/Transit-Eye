<?php

namespace App\Observers;

use Illuminate\Support\Str;
use App\Models\Package;

class PackageObserver
{
    /**
     * Handle the Package "created" event.
     */
    /**
     * Handle the Package "creating" event.
     */
    public function creating(Package $package)
    {
        // On remplace 'tracking_code' par 'code_suivi'
        // pour correspondre exactement à ta base de données
        $date = now()->format('Y');
        $random = strtoupper(Str::random(4));

        $package->code_suivi = "TE-{$date}-{$random}";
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
