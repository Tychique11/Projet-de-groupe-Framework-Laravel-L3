<?php

namespace App\Models\Concerns;

trait TracksAuthor
{
    protected static function bootTracksAuthor(): void
    {
        static::creating(function ($modele) {
            if (auth()->check() && $modele->created_by === null) {
                $modele->created_by = auth()->id();
            }
        });

        static::updating(function ($modele) {
            if (auth()->check()) {
                $modele->updated_by = auth()->id();
            }
        });

        static::deleting(function ($modele) {
            if (auth()->check() && ! $modele->isForceDeleting()) {
                $modele->deleted_by = auth()->id();
                $modele->saveQuietly();
            }
        });

        static::restoring(function ($modele) {
            $modele->deleted_by = null;
        });
    }
}
