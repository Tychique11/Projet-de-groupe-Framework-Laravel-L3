<?php

use App\Enums\Cycle;
use App\Enums\RoleNom;
use App\Models\Departement;
use App\Models\Filiere;
use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Spatie\Activitylog\Models\Activity;

function creerFilierePourTest(string $code): Filiere
{
    $departement = Departement::query()->firstOrCreate(
        ['code' => 'TST'],
        ['nom' => 'Département de test']
    );

    return Filiere::query()->create([
        'departement_id' => $departement->id,
        'code' => $code,
        'nom' => 'Filière '.$code,
        'cycle' => Cycle::Licence->value,
        'actif' => true,
    ]);
}

it('refuse la zone admin aux chefs de departement', function () {
    $chef = User::factory()->create(['role' => RoleNom::ChefDepartement]);

    $this->actingAs($chef)->get(route('admin.utilisateurs.index'))->assertForbidden();
    $this->actingAs($chef)->get(route('admin.audit.index'))->assertForbidden();
    $this->actingAs($chef)->post(route('admin.utilisateurs.store'), [])->assertForbidden();

    expect(Gate::forUser($chef)->allows('gerer-utilisateurs'))->toBeFalse();
    expect(Gate::forUser($chef)->allows('voir-audit'))->toBeFalse();
});

it('autorise le directeur adjoint sur les gates admin', function () {
    $da = User::factory()->create(['role' => RoleNom::Da]);

    expect(Gate::forUser($da)->allows('gerer-utilisateurs'))->toBeTrue();
    expect(Gate::forUser($da)->allows('gerer-referentiels'))->toBeTrue();
    expect(Gate::forUser($da)->allows('voir-audit'))->toBeTrue();
    expect(Gate::forUser($da)->allows('voir-corbeille'))->toBeTrue();
});

it('deconnecte un compte inactif', function () {
    $chef = User::factory()->create(['is_active' => false]);

    $this->actingAs($chef)
        ->get('/')
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

it('permet au directeur adjoint de creer un compte chef de departement affecte a une filiere', function () {
    $da = User::factory()->create(['role' => RoleNom::Da]);
    $filiere = creerFilierePourTest('AAA');

    $this->actingAs($da)->post(route('admin.utilisateurs.store'), [
        'name' => 'Nouveau Chef',
        'email' => 'nouveau.chef@eneam.bj',
        'password' => 'MotDePasse123!',
        'password_confirmation' => 'MotDePasse123!',
        'telephone' => '0102030405',
        'filieres' => [$filiere->id],
    ])->assertRedirect(route('admin.utilisateurs.index'))->assertSessionHas('succes');

    $chef = User::query()->where('email', 'nouveau.chef@eneam.bj')->firstOrFail();

    expect($chef->name)->toBe('Nouveau Chef')
        ->and($chef->role)->toBe(RoleNom::ChefDepartement)
        ->and($chef->is_active)->toBeTrue()
        ->and($chef->created_by)->toBe($da->id)
        ->and($chef->filieres()->pluck('filieres.id')->all())->toBe([$filiere->id]);

    $this->assertDatabaseHas('activity_log', [
        'log_name' => 'utilisateur',
        'event' => 'compte_cree',
        'causer_id' => $da->id,
        'subject_type' => User::class,
        'subject_id' => $chef->id,
    ]);
});

it('refuse une adresse email deja utilisee', function () {
    $da = User::factory()->create(['role' => RoleNom::Da]);
    $filiere = creerFilierePourTest('AAA');
    $existant = User::factory()->create();

    $this->actingAs($da)->post(route('admin.utilisateurs.store'), [
        'name' => 'Doublon',
        'email' => $existant->email,
        'password' => 'MotDePasse123!',
        'password_confirmation' => 'MotDePasse123!',
        'filieres' => [$filiere->id],
    ])->assertSessionHasErrors('email');

    expect(User::query()->where('email', $existant->email)->count())->toBe(1);
});

it('permet de modifier les filieres affectees et journalise le changement', function () {
    $da = User::factory()->create(['role' => RoleNom::Da]);
    $chef = User::factory()->create(['role' => RoleNom::ChefDepartement]);
    $premiere = creerFilierePourTest('AAA');
    $deuxieme = creerFilierePourTest('BBB');
    $chef->filieres()->attach($premiere->id);

    $this->actingAs($da)->put(route('admin.utilisateurs.update', $chef), [
        'name' => $chef->name,
        'email' => $chef->email,
        'telephone' => null,
        'filieres' => [$deuxieme->id],
    ])->assertRedirect(route('admin.utilisateurs.index'))->assertSessionHas('succes');

    expect($chef->filieres()->pluck('filieres.id')->all())->toBe([$deuxieme->id]);

    $journal = Activity::query()->where('event', 'filieres_modifiees')->firstOrFail();
    expect($journal->properties['avant'])->toBe([$premiere->id])
        ->and($journal->properties['apres'])->toBe([$deuxieme->id]);
});

it('permet de desactiver puis de restaurer un compte chef de departement', function () {
    $da = User::factory()->create(['role' => RoleNom::Da]);
    $chef = User::factory()->create(['role' => RoleNom::ChefDepartement]);

    $this->actingAs($da)
        ->from(route('admin.utilisateurs.index'))
        ->patch(route('admin.utilisateurs.basculer', $chef))
        ->assertRedirect(route('admin.utilisateurs.index'))
        ->assertSessionHas('succes');

    expect($chef->fresh()->is_active)->toBeFalse();
    $this->assertDatabaseHas('activity_log', ['event' => 'compte_bascule', 'subject_id' => $chef->id]);

    $this->actingAs($da)->delete(route('admin.utilisateurs.destroy', $chef))
        ->assertRedirect(route('admin.utilisateurs.index'));

    expect(User::onlyTrashed()->find($chef->id))->not->toBeNull();
    $this->assertDatabaseHas('activity_log', ['event' => 'compte_supprime', 'subject_id' => $chef->id]);

    $this->actingAs($da)
        ->from(route('admin.utilisateurs.index'))
        ->patch(route('admin.utilisateurs.restaurer', $chef->id))
        ->assertRedirect(route('admin.utilisateurs.index'));

    expect(User::query()->find($chef->id)->is_active)->toBeFalse();
    $this->assertDatabaseHas('activity_log', ['event' => 'compte_restaure', 'subject_id' => $chef->id]);
});

it('protege le compte du directeur adjoint contre la modification', function () {
    $da = User::factory()->create(['role' => RoleNom::Da]);
    $filiere = creerFilierePourTest('AAA');

    $this->actingAs($da)->patch(route('admin.utilisateurs.basculer', $da))->assertForbidden();
    $this->actingAs($da)->delete(route('admin.utilisateurs.destroy', $da))->assertForbidden();
    $this->actingAs($da)->put(route('admin.utilisateurs.update', $da), [
        'name' => 'Modifié',
        'email' => $da->email,
        'filieres' => [$filiere->id],
    ])->assertForbidden();

    expect($da->fresh()->is_active)->toBeTrue();
});

it('filtre le journal d audit par utilisateur et par evenement', function () {
    $da = User::factory()->create(['role' => RoleNom::Da]);
    $chef = User::factory()->create(['role' => RoleNom::ChefDepartement]);

    event(new Login('web', $da, false));
    event(new Login('web', $chef, false));
    event(new Failed('web', null, ['email' => 'inconnu@eneam.bj', 'password' => 'secret']));

    $dossier = sys_get_temp_dir().'/pv-audit-views-'.uniqid();
    File::makeDirectory($dossier.'/admin/audit', 0777, true);
    File::put($dossier.'/admin/audit/index.blade.php', 'TOTAL={{ $activites->total() }} EVENEMENT={{ $criteres["event"] ?? "" }}');

    try {
        View::addLocation($dossier);

        $this->actingAs($da)->get(route('admin.audit.index', [
            'causer_id' => $chef->id,
            'event' => 'connexion_reussie',
        ]))->assertOk()->assertSeeText('TOTAL=1')->assertSeeText('EVENEMENT=connexion_reussie');
    } finally {
        File::deleteDirectory($dossier);
    }

    expect(Activity::query()->where('event', 'connexion_echouee')->count())->toBe(1);
    $echec = Activity::query()->where('event', 'connexion_echouee')->firstOrFail();
    expect($echec->causer_id)->toBeNull()
        ->and($echec->properties['email'])->toBe('inconnu@eneam.bj')
        ->and(json_encode($echec->properties))->not->toContain('secret');
});
