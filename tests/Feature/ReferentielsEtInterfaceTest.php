<?php

use App\Enums\RoleNom;
use App\Models\Filiere;
use App\Models\Pv;
use App\Models\SousFiliere;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

it('livre uniquement les filieres IG, STAT et PLAN avec AIP et ARI', function () {
    $this->seed();

    $codes = Filiere::query()->where('actif', true)->pluck('code')->sort()->values()->all();

    expect($codes)->toBe(['IG', 'PLAN', 'STAT'])
        ->and(Filiere::query()->count())->toBe(3)
        ->and(SousFiliere::query()->where('actif', true)->pluck('code')->sort()->values()->all())->toBe(['AIP', 'ARI']);

    $ig = Filiere::query()->where('code', 'IG')->firstOrFail();

    expect($ig->sousFilieres()->pluck('code')->sort()->values()->all())->toBe(['AIP', 'ARI'])
        ->and($ig->cycle->value)->toBe('LICENCE_PRO');
});

it('cree les comptes CD avec leurs filieres et le bon perimetre', function () {
    $this->seed();

    $cds = User::query()->where('role', RoleNom::ChefDepartement)->with('filieres')->get();

    expect($cds)->toHaveCount(3)
        ->and($cds->pluck('name')->sort()->values()->all())->toBe([
            'Aminatou Yebadokpo',
            'Comlan Maurice',
            'Koffi Ahouansou',
        ]);

    $comlan = $cds->firstWhere('name', 'Comlan Maurice');
    $stat = $cds->firstWhere('name', 'Koffi Ahouansou');
    $plan = $cds->firstWhere('name', 'Aminatou Yebadokpo');

    $ig = Filiere::query()->where('code', 'IG')->firstOrFail();
    $statFiliere = Filiere::query()->where('code', 'STAT')->firstOrFail();
    $planFiliere = Filiere::query()->where('code', 'PLAN')->firstOrFail();

    expect($comlan->filieres->pluck('id')->all())->toBe([$ig->id])
        ->and($stat->filieres->pluck('id')->all())->toBe([$statFiliere->id])
        ->and($plan->filieres->pluck('id')->all())->toBe([$planFiliere->id])
        ->and($cds->every(fn (User $utilisateur) => $utilisateur->is_active))->toBeTrue();

    $pvIg = Pv::factory()->create(['filiere_id' => $ig->id]);
    $pvStat = Pv::factory()->create(['filiere_id' => $statFiliere->id]);

    expect(Pv::accessiblePar($stat)->pluck('id')->all())->toBe([$pvStat->id])
        ->and(Pv::accessiblePar($comlan)->pluck('id')->all())->toBe([$pvIg->id])
        ->and(Gate::forUser($stat)->allows('view', $pvIg))->toBeFalse()
        ->and(Gate::forUser($stat)->allows('view', $pvStat))->toBeTrue()
        ->and(Gate::forUser($stat)->allows('gerer-referentiels'))->toBeFalse()
        ->and(Gate::forUser($stat)->allows('gerer-utilisateurs'))->toBeFalse()
        ->and(Gate::forUser($stat)->allows('voir-audit'))->toBeFalse()
        ->and(Gate::forUser($stat)->allows('voir-corbeille'))->toBeFalse();

    $this->actingAs($stat)->get(route('admin.utilisateurs.index'))->assertForbidden();
});

it('retire les regles et les conseils de toutes les pages', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertDontSee('Règles à respecter', false)
        ->assertDontSee('Pas d\'inscription', false);

    $da = User::factory()->create(['role' => RoleNom::Da]);

    $this->actingAs($da)->get(route('dashboard'))
        ->assertOk()
        ->assertDontSee('Règles à respecter', false)
        ->assertDontSee('Format exact', false);
});

it('allege la barre du haut et le menu lateral', function () {
    $da = User::factory()->create(['role' => RoleNom::Da]);

    $this->actingAs($da)->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Afficher ou masquer le menu', false)
        ->assertSee('Compte de '.$da->name, false)
        ->assertDontSee('Espace de gestion des procès-verbaux', false)
        ->assertDontSee('Directeur adjoint</span>', false)
        ->assertDontSee('>Navigation<', false)
        ->assertDontSee('>Administration<', false)
        ->assertDontSee('Dépôt multiple</a>', false)
        ->assertDontSee('>Départements<', false);
});

it('retire les boutons de depot de la recherche', function () {
    $da = User::factory()->create(['role' => RoleNom::Da]);

    $this->actingAs($da)->get(route('pv.index'))
        ->assertOk()
        ->assertSee('Rechercher un PV', false)
        ->assertDontSee('Actions de la recherche', false)
        ->assertDontSee('>Dépôt multiple</a>', false);
});
