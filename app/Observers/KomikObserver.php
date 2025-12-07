<?php

namespace App\Observers;

use App\Models\Komik;
use Illuminate\Support\Str;

class KomikObserver
{
    public function creating(Komik $komik)
    {
        $komik->slug = Str::slug($komik->title);
    }
    public function created(Komik $komik): void
    {
        if ($komik->isDirty('title')) {
            $komik->slug = Str::slug($komik->title);
        }
    }

    /**
     * Handle the Komik "updated" event.
     */
    public function updated(Komik $komik): void
    {
        //
    }

    /**
     * Handle the Komik "deleted" event.
     */
    public function deleted(Komik $komik): void
    {
        //
    }

    /**
     * Handle the Komik "restored" event.
     */
    public function restored(Komik $komik): void
    {
        //
    }

    /**
     * Handle the Komik "force deleted" event.
     */
    public function forceDeleted(Komik $komik): void
    {
        //
    }
}