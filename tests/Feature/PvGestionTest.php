<?php

use App\Enums\Cycle;
use App\Enums\RoleNom;
use App\Models\AnneeAcademique;
use App\Models\Filiere;
use App\Models\Niveau;
use App\Models\Pv;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

function creerReferentielsGestionPv(): array
{
    $annee = AnneeAcademique::firstOrCreate(
        ['libelle' => '2025-2026'],
        ['annee_debut' => 2025, 'annee_fin' => 2026]
    );

    $filiere = Filiere::firstOrCreate(
        ['code' => 'IG', 'cycle' => Cycle::Licence->value],
        ['nom' => 'Informatique de Gestion', 'actif' => true]
    );

    $niveau = Niveau::firstOrCreate(
        ['code' => 'L3'],
        ['libelle' => 'Licence 3', 'cycle' => Cycle::Licence->value, 'ordre' => 7]
    );

    return [$annee, $filiere, $niveau];
}

function donneesDepotPv(AnneeAcademique $annee, Filiere $filiere, Niveau $niveau, string $groupe, UploadedFile $fichier): array
{
    return [
        'annee_academique_id' => $annee->id,
        'filiere_id' => $filiere->id,
        'niveau_id' => $niveau->id,
        'groupe' => $groupe,
        'date_deliberation' => '2025-02-14',
        'fichier' => $fichier,
    ];
}

it('depose un PV en JSON et signale un fichier deja present', function () {
    Storage::fake('pv');

    [$annee, $filiere, $niveau] = creerReferentielsGestionPv();
    $da = User::factory()->create(['role' => RoleNom::Da]);
    $fichier = UploadedFile::fake()->create('IG_L3_B_2025-02-14.pdf', 120, 'application/pdf');
    $hash = hash_file('sha256', $fichier->getRealPath());

    Pv::factory()->create([
        'annee_academique_id' => $annee->id,
        'filiere_id' => $filiere->id,
        'niveau_id' => $niveau->id,
        'groupe' => 'A',
        'date_deliberation' => '2025-02-14',
        'fichier_hash' => $hash,
        'created_by' => $da->id,
    ]);

    $reponse = $this->actingAs($da)
        ->postJson(route('pv.store'), donneesDepotPv($annee, $filiere, $niveau, 'B', $fichier))
        ->assertCreated()
        ->assertJsonPath('message', 'Le PV a été déposé.')
        ->assertJsonPath('avertissement', 'Un fichier identique existe déjà dans l’application.');

    $pv = Pv::query()->findOrFail($reponse->json('id'));

    expect($reponse->json('url'))->toBe(route('pv.show', $pv))
        ->and(Storage::disk('pv')->exists($pv->fichier_path))->toBeTrue()
        ->and(Pv::query()->count())->toBe(2);
});

it('refuse un second PV pour la meme classe', function () {
    Storage::fake('pv');

    [$annee, $filiere, $niveau] = creerReferentielsGestionPv();
    $da = User::factory()->create(['role' => RoleNom::Da]);

    Pv::factory()->create([
        'annee_academique_id' => $annee->id,
        'filiere_id' => $filiere->id,
        'niveau_id' => $niveau->id,
        'groupe' => 'A',
        'created_by' => $da->id,
    ]);

    $this->actingAs($da)
        ->postJson(route('pv.store'), donneesDepotPv(
            $annee,
            $filiere,
            $niveau,
            'A',
            UploadedFile::fake()->create('IG_L3_A_2025-02-14.pdf', 120, 'application/pdf')
        ))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('annee_academique_id');

    expect(Pv::query()->count())->toBe(1);
});

it('refuse un type de fichier non autorise', function () {
    Storage::fake('pv');

    [$annee, $filiere, $niveau] = creerReferentielsGestionPv();
    $da = User::factory()->create(['role' => RoleNom::Da]);

    $this->actingAs($da)
        ->postJson(route('pv.store'), donneesDepotPv(
            $annee,
            $filiere,
            $niveau,
            'A',
            UploadedFile::fake()->create('pv.txt', 10, 'text/plain')
        ))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('fichier');
});

it('refuse un fichier de plus de 20 Mo', function () {
    Storage::fake('pv');

    [$annee, $filiere, $niveau] = creerReferentielsGestionPv();
    $da = User::factory()->create(['role' => RoleNom::Da]);

    $this->actingAs($da)
        ->postJson(route('pv.store'), donneesDepotPv(
            $annee,
            $filiere,
            $niveau,
            'A',
            UploadedFile::fake()->create('gros.pdf', 20481, 'application/pdf')
        ))
        ->assertUnprocessable()
        ->assertJsonValidationErrors('fichier');
});

it('journalise la consultation et le telechargement d un PV', function () {
    Storage::fake('pv');

    [$annee, $filiere, $niveau] = creerReferentielsGestionPv();
    $da = User::factory()->create(['role' => RoleNom::Da]);
    $pv = Pv::factory()->create([
        'annee_academique_id' => $annee->id,
        'filiere_id' => $filiere->id,
        'niveau_id' => $niveau->id,
        'created_by' => $da->id,
    ]);

    Storage::disk('pv')->put($pv->fichier_path, '%PDF-1.4 consultation');

    $this->actingAs($da)->get(route('pv.apercu', $pv))->assertOk();
    $this->actingAs($da)->get(route('pv.telecharger', $pv))->assertOk();

    expect(DB::table('activity_log')
        ->where('subject_type', Pv::class)
        ->whereIn('event', ['consulté', 'téléchargé'])
        ->count())->toBe(2);
});

it('supprime puis restaure un PV sans supprimer le fichier', function () {
    Storage::fake('pv');

    [$annee, $filiere, $niveau] = creerReferentielsGestionPv();
    $da = User::factory()->create(['role' => RoleNom::Da]);
    $pv = Pv::factory()->create([
        'annee_academique_id' => $annee->id,
        'filiere_id' => $filiere->id,
        'niveau_id' => $niveau->id,
        'created_by' => $da->id,
    ]);

    Storage::disk('pv')->put($pv->fichier_path, '%PDF-1.4 suppression');

    $this->actingAs($da)->delete(route('pv.destroy', $pv))->assertRedirect(route('pv.index'));
    $this->assertSoftDeleted('pvs', ['id' => $pv->id]);

    expect(Storage::disk('pv')->exists($pv->fichier_path))->toBeTrue()
        ->and(Pv::onlyTrashed()->whereKey($pv->id)->exists())->toBeTrue();

    $this->actingAs($da)->patch(route('pv.restaurer', $pv->id))->assertRedirect(route('pv.corbeille'));

    expect(Pv::query()->whereKey($pv->id)->exists())->toBeTrue();
});

it('remplace le fichier lors d une modification et supprime l ancien', function () {
    Storage::fake('pv');

    [$annee, $filiere, $niveau] = creerReferentielsGestionPv();
    $da = User::factory()->create(['role' => RoleNom::Da]);
    $pv = Pv::factory()->create([
        'annee_academique_id' => $annee->id,
        'filiere_id' => $filiere->id,
        'niveau_id' => $niveau->id,
        'groupe' => 'A',
        'created_by' => $da->id,
    ]);

    $ancienChemin = $pv->fichier_path;
    Storage::disk('pv')->put($ancienChemin, '%PDF-1.4 ancien');

    $this->actingAs($da)
        ->put(route('pv.update', $pv), donneesDepotPv(
            $annee,
            $filiere,
            $niveau,
            'B',
            UploadedFile::fake()->create('IG_L3_B_2025-02-14.pdf', 120, 'application/pdf')
        ))
        ->assertRedirect(route('pv.show', $pv));

    $pv->refresh();

    expect(Storage::disk('pv')->exists($ancienChemin))->toBeFalse()
        ->and(Storage::disk('pv')->exists($pv->fichier_path))->toBeTrue()
        ->and($pv->fichier_nom_original)->toBe('IG_L3_B_2025-02-14.pdf');
});

it('traite plusieurs depots JSON successifs comme le depot multiple', function () {
    Storage::fake('pv');

    [$annee, $filiere, $niveau] = creerReferentielsGestionPv();
    $da = User::factory()->create(['role' => RoleNom::Da]);

    $this->actingAs($da);

    foreach (['A', 'B', 'C'] as $groupe) {
        $this->postJson(route('pv.store'), donneesDepotPv(
            $annee,
            $filiere,
            $niveau,
            $groupe,
            UploadedFile::fake()->create('IG_L3_'.$groupe.'_2025-02-14.pdf', 120, 'application/pdf')
        ))->assertCreated();
    }

    expect(Pv::query()->count())->toBe(3)
        ->and(Pv::query()->pluck('groupe')->sort()->values()->all())->toBe(['A', 'B', 'C']);
});
