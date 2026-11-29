<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class AnneeAcademique extends Model
{
    use LogsActivity;

    protected $table = 'annees_academiques';

    protected $fillable = ['libelle', 'annee_debut', 'annee_fin'];

    public function pvs(): HasMany
    {
        return $this->hasMany(Pv::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['libelle', 'annee_debut', 'annee_fin'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('referentiel');
    }
}
