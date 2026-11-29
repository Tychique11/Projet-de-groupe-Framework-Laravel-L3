<?php

namespace App\Models;

use App\Enums\Cycle;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Filiere extends Model
{
    use LogsActivity, SoftDeletes;

    protected $table = 'filieres';

    protected $fillable = [
        'departement_id',
        'code',
        'nom',
        'cycle',
        'annee_debut',
        'annee_fin',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'cycle' => Cycle::class,
            'actif' => 'boolean',
        ];
    }

    public function departement(): BelongsTo
    {
        return $this->belongsTo(Departement::class);
    }

    public function sousFilieres(): HasMany
    {
        return $this->hasMany(SousFiliere::class);
    }

    public function pvs(): HasMany
    {
        return $this->hasMany(Pv::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'filiere_user')->withTimestamps();
    }

    public function scopeActives(Builder $query): Builder
    {
        return $query->where('actif', true);
    }

    public function getLibelleCompletAttribute(): string
    {
        return $this->nom.' ('.$this->cycle->libelle().')';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['departement_id', 'code', 'nom', 'cycle', 'annee_debut', 'annee_fin', 'actif'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('referentiel');
    }
}
