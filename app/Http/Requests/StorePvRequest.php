<?php

namespace App\Http\Requests;

use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Pv;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Unique;

class StorePvRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('create', Pv::class);
    }

    public function rules(): array
    {
        $reglesFiliere = ['required', 'integer', 'exists:filieres,id'];
        $utilisateur = $this->user();

        if ($utilisateur !== null && ! $utilisateur->estDa()) {
            $reglesFiliere[] = Rule::in($utilisateur->idsFilieresAutorisees());
        }

        return [
            'annee_academique_id' => [
                'required',
                'integer',
                'exists:annees_academiques,id',
                $this->regleUnicite(),
            ],
            'filiere_id' => $reglesFiliere,
            'sous_filiere_id' => [
                'nullable',
                'integer',
                Rule::exists('sous_filieres', 'id')->where('filiere_id', $this->input('filiere_id')),
            ],
            'niveau_id' => [
                'required',
                'integer',
                'exists:niveaux,id',
                $this->regleCycle(),
            ],
            'groupe' => ['nullable', 'string', 'max:10', Rule::in(['A', 'B', 'C', 'D', 'E', 'F'])],
            'date_deliberation' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
            'observations' => ['nullable', 'string'],
            'fichier' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:20480'],
        ];
    }

    public function messages(): array
    {
        return [
            'annee_academique_id.required' => 'L’année académique est obligatoire.',
            'annee_academique_id.integer' => 'L’année académique est invalide.',
            'annee_academique_id.exists' => 'L’année académique sélectionnée n’existe pas.',
            'annee_academique_id.unique' => 'Un PV existe déjà pour cette classe.',
            'filiere_id.required' => 'La filière est obligatoire.',
            'filiere_id.integer' => 'La filière est invalide.',
            'filiere_id.exists' => 'La filière sélectionnée n’existe pas.',
            'filiere_id.in' => 'Vous n’êtes pas autorisé à déposer un PV pour cette filière.',
            'sous_filiere_id.integer' => 'La sous-filière est invalide.',
            'sous_filiere_id.exists' => 'La sous-filière ne correspond pas à la filière choisie.',
            'niveau_id.required' => 'Le niveau est obligatoire.',
            'niveau_id.integer' => 'Le niveau est invalide.',
            'niveau_id.exists' => 'Le niveau sélectionné n’existe pas.',
            'groupe.string' => 'Le groupe est invalide.',
            'groupe.max' => 'Le groupe est invalide.',
            'groupe.in' => 'Le groupe doit être compris entre A et F.',
            'date_deliberation.required' => 'La date de délibération est obligatoire.',
            'date_deliberation.date_format' => 'La date de délibération doit être au format AAAA-MM-JJ.',
            'date_deliberation.before_or_equal' => 'La date de délibération ne peut pas être dans le futur.',
            'observations.string' => 'Les observations sont invalides.',
            'fichier.required' => 'Le fichier est obligatoire.',
            'fichier.file' => 'Le fichier est invalide.',
            'fichier.mimes' => 'Le fichier doit être un PDF, un JPG ou un PNG.',
            'fichier.max' => 'Le fichier ne doit pas dépasser 20 Mo.',
        ];
    }

    protected function pvIgnore(): ?int
    {
        return null;
    }

    private function regleUnicite(): Unique
    {
        $regle = Rule::unique('pvs', 'annee_academique_id')
            ->where(function ($requete) {
                $requete->where('filiere_id', $this->input('filiere_id'))
                    ->where('niveau_id', $this->input('niveau_id'))
                    ->whereNull('deleted_at');

                if ($this->filled('sous_filiere_id')) {
                    $requete->where('sous_filiere_id', $this->input('sous_filiere_id'));
                } else {
                    $requete->whereNull('sous_filiere_id');
                }

                if ($this->filled('groupe')) {
                    $requete->where('groupe', $this->input('groupe'));
                } else {
                    $requete->whereNull('groupe');
                }
            });

        $ignore = $this->pvIgnore();

        if ($ignore !== null) {
            $regle->ignore($ignore);
        }

        return $regle;
    }

    private function regleCycle(): Closure
    {
        return function ($attribut, $valeur, $fail) {
            $filiere = Filiere::query()->find($this->input('filiere_id'));
            $niveau = Niveau::query()->find($valeur);

            if ($filiere !== null && $niveau !== null && $filiere->cycle->value !== $niveau->cycle->value) {
                $fail('Le niveau doit correspondre au cycle de la filière.');
            }
        };
    }
}
