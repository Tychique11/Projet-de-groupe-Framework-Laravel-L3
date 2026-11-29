<?php

namespace App\Models;

use App\Enums\Cycle;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Niveau extends Model
{
    protected $table = 'niveaux';

    protected $fillable = ['code', 'libelle', 'cycle', 'ordre'];

    protected function casts(): array
    {
        return [
            'cycle' => Cycle::class,
        ];
    }

    public function pvs(): HasMany
    {
        return $this->hasMany(Pv::class);
    }
}
