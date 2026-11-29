<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class SousFiliere extends Model
{
    use LogsActivity, SoftDeletes;

    protected $table = 'sous_filieres';

    protected $fillable = ['filiere_id', 'code', 'nom', 'actif'];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    public function pvs(): HasMany
    {
        return $this->hasMany(Pv::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['filiere_id', 'code', 'nom', 'actif'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('referentiel');
    }
}
