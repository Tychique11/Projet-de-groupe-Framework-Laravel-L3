<?php

use App\Enums\Cycle;
use App\Enums\RoleNom;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\Pv;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

function creerFiliereAutorisationPv(string $code): Filiere
{
    $departement = Departement::query()->firstOrCreate(
        ['code' => 'PVTEST'],
        ['nom' => 'Département PV test']
    );

    return Filiere::query()->create([
        'departement_id' => $departement->id,
        'code' => $code,
        'nom' => 'Filière '.$code,
        'cycle' => Cycle::Licence->value,
        'actif' => true,
    ]);
}

it('redirige les visiteurs non connectes vers la connexion', function () {
    $this->get(route('pv.index'))->assertRedirect(route('login'));
});

it('limite les PV aux filieres affectees au chef de departement', function () {
    $da = User::factory()->create(['role' => RoleNom::Da]);
    $chef = User::factory()->create(['role' => RoleNom::ChefDepartement]);
    $sansFiliere = User::factory()->create(['role' => RoleNom::ChefDepartement]);

    $autorisee = creerFiliereAutorisationPv('CCC');
    $interdite = creerFiliereAutorisationPv('DDD');
    $chef->filieres()->attach($autorisee->id);

    $pvAutorise = Pv::factory()->create([
        'filiere_id' => $autorisee->id,
        'created_by' => $chef->id,
    ]);
    $pvInterdit = Pv::factory()->create([
        'filiere_id' => $interdite->id,
        'created_by' => $chef->id,
    ]);

    expect(Gate::forUser($chef)->allows('view', $pvAutorise))->toBeTrue()
        ->and(Gate::forUser($chef)->allows('view', $pvInterdit))->toBeFalse()
        ->and(Gate::forUser($chef)->allows('update', $pvInterdit))->toBeFalse()
        ->and(Gate::forUser($chef)->allows('delete', $pvInterdit))->toBeFalse()
        ->and(Gate::forUser($da)->allows('view', $pvInterdit))->toBeTrue()
        ->and(Gate::forUser($chef)->allows('create', Pv::class))->toBeTrue()
        ->and(Gate::forUser($sansFiliere)->allows('create', Pv::class))->toBeFalse()
        ->and(Gate::forUser($chef)->allows('restore', $pvAutorise))->toBeFalse()
        ->and(Gate::forUser($da)->allows('restore', $pvAutorise))->toBeTrue()
        ->and(Gate::forUser($da)->allows('forceDelete', $pvAutorise))->toBeFalse();

    expect(Pv::accessiblePar($chef)->pluck('id')->all())->toBe([$pvAutorise->id]);
    expect(Pv::accessiblePar($da)->count())->toBe(2);
});
