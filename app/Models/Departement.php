<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Departement extends Model
{
    use LogsActivity;

    protected $table = 'departements';

    protected $fillable = ['code', 'nom'];

    public function filieres(): HasMany
    {
        return $this->hasMany(Filiere::class);
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['code', 'nom'])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('referentiel');
    }
}
