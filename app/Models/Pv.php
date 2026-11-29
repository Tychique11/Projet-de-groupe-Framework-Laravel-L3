<?php

namespace App\Models;

use App\Models\Concerns\TracksAuthor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Pv extends Model
{
    use HasFactory, LogsActivity, SoftDeletes, TracksAuthor;

    protected $table = 'pvs';

    protected $fillable = [
        'annee_academique_id',
        'filiere_id',
        'sous_filiere_id',
        'niveau_id',
        'groupe',
        'date_deliberation',
        'fichier_path',
        'fichier_nom_original',
        'fichier_mime',
        'fichier_taille',
        'fichier_hash',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'date_deliberation' => 'date',
            'fichier_taille' => 'integer',
        ];
    }

    public function anneeAcademique(): BelongsTo
    {
        return $this->belongsTo(AnneeAcademique::class);
    }

    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class)->withTrashed();
    }

    public function sousFiliere(): BelongsTo
    {
        return $this->belongsTo(SousFiliere::class)->withTrashed();
    }

    public function niveau(): BelongsTo
    {
        return $this->belongsTo(Niveau::class);
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function modificateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by')->withTrashed();
    }

    public function suppresseur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'deleted_by')->withTrashed();
    }

    public function scopeAccessiblePar(Builder $requete, User $utilisateur): Builder
    {
        if ($utilisateur->estDa()) {
            return $requete;
        }

        return $requete->whereIn('filiere_id', $utilisateur->idsFilieresAutorisees());
    }

    public function scopeFiltrer(Builder $requete, array $criteres): Builder
    {
        $colonnes = [
            'annee_academique_id',
            'filiere_id',
            'sous_filiere_id',
            'niveau_id',
            'groupe',
        ];

        foreach ($colonnes as $colonne) {
            if (isset($criteres[$colonne]) && $criteres[$colonne] !== '') {
                $requete->where($colonne, $criteres[$colonne]);
            }
        }

        return $requete;
    }

    protected function fichierTailleLisible(): Attribute
    {
        return Attribute::get(function () {
            $octets = (int) $this->fichier_taille;

            if ($octets >= 1048576) {
                return number_format($octets / 1048576, 1, ',', ' ').' Mo';
            }

            return number_format($octets / 1024, 0, ',', ' ').' Ko';
        });
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'annee_academique_id',
                'filiere_id',
                'sous_filiere_id',
                'niveau_id',
                'groupe',
                'date_deliberation',
                'fichier_nom_original',
                'observations',
            ])
            ->logOnlyDirty()
            ->dontLogEmptyChanges()
            ->useLogName('pv')
            ->setDescriptionForEvent(fn (string $evenement) => match ($evenement) {
                'created' => 'PV créé',
                'updated' => 'PV modifié',
                'deleted' => 'PV supprimé',
                'restored' => 'PV restauré',
                default => 'PV '.$evenement,
            });
    }
}
