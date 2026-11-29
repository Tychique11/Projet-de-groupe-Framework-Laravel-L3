<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnneeAcademique extends Model
{
    protected $table = 'annees_academiques';

    protected $fillable = ['libelle', 'annee_debut', 'annee_fin'];

    public function pvs(): HasMany
    {
        return $this->hasMany(Pv::class);
    }
}