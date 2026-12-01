<?php

use App\Models\Egilea;
use App\Models\Generoa;
use App\Models\Liburua;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    Storage::fake('public');
});

/**
 * @return array<string, mixed>
 */
function liburuDatuak(array $gainidatzi = []): array
{
    return array_merge([
        'izenburua' => 'Obabakoak',
        'isbn' => '9788475680000',
        'orrialdeak' => 400,
        'prezioa' => '19.90',
        'eskuragarri' => '1',
        'generoa_id' => Generoa::factory()->create()->id,
        'egilea_id' => Egilea::factory()->create()->id,
    ], $gainidatzi);
}

test('guests are redirected to login', function () {
    $this->get(route('liburuak.index'))->assertRedirect(route('login'));
});

test('any logged in user can list and see books', function () {
    $liburua = Liburua::factory()->create(['izenburua' => 'Bi anai']);

    $this->actingAs(User::factory()->create())
        ->get(route('liburuak.index'))
        ->assertOk()
        ->assertSee('Bi anai')
        ->assertSee($liburua->generoa->izena)
        ->assertSee($liburua->egilea->izena);

    $this->actingAs(User::factory()->create())
        ->get(route('liburuak.show', $liburua))
        ->assertOk()
        ->assertSee($liburua->isbn);
});

test('show returns 404 for a missing book', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('liburuak.show', 999))
        ->assertNotFound();
});

test('regular users are forbidden from saving books', function () {
    $user = User::factory()->create();
    $liburua = Liburua::factory()->create();

    $this->actingAs($user)->post(route('liburuak.store'), liburuDatuak())->assertForbidden();
    $this->actingAs($user)->put(route('liburuak.update', $liburua), liburuDatuak())->assertForbidden();

    expect(Liburua::count())->toBe(1)
        ->and($liburua->fresh()->izenburua)->toBe($liburua->izenburua);
});

test('admin sees the create and edit forms', function () {
    $admin = User::factory()->admin()->create();
    Generoa::factory()->create(['izena' => 'Poesia']);
    Egilea::factory()->create(['izena' => 'Kirmen Uribe']);
    $liburua = Liburua::factory()->create();

    $this->actingAs($admin)->get(route('liburuak.create'))->assertOk()->assertSee('Poesia')->assertSee('Kirmen Uribe');
    $this->actingAs($admin)->get(route('liburuak.edit', $liburua))->assertOk()->assertSee($liburua->izenburua);
});

test('admin creates a book with a cover image', function () {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('liburuak.store'), liburuDatuak([
            'azala' => UploadedFile::fake()->image('azala.jpg'),
        ]))
        ->assertRedirect(route('liburuak.index'))
        ->assertSessionHas('success');

    $liburua = Liburua::sole();

    expect($liburua->izenburua)->toBe('Obabakoak')
        ->and($liburua->eskuragarri)->toBeTrue()
        ->and($liburua->azala)->toStartWith('liburuak/');

    Storage::disk('public')->assertExists($liburua->azala);
});

test('admin creates a book without a cover image', function () {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('liburuak.store'), liburuDatuak(['eskuragarri' => '0']))
        ->assertRedirect(route('liburuak.index'));

    expect(Liburua::sole())
        ->azala->toBeNull()
        ->eskuragarri->toBeFalse();
});

test('store rejects invalid data', function (array $datuak, string $eremua) {
    $this->actingAs(User::factory()->admin()->create())
        ->post(route('liburuak.store'), liburuDatuak($datuak))
        ->assertSessionHasErrors($eremua);

    expect(Liburua::count())->toBe(0);
})->with([
    'missing title' => [['izenburua' => ''], 'izenburua'],
    'missing author' => [['egilea_id' => ''], 'egilea_id'],
    'unknown author' => [['egilea_id' => 999], 'egilea_id'],
    'zero pages' => [['orrialdeak' => 0], 'orrialdeak'],
    'negative price' => [['prezioa' => -1], 'prezioa'],
    'unknown genre' => [['generoa_id' => 999], 'generoa_id'],
    'not an image' => [['azala' => UploadedFile::fake()->create('dokumentua.pdf', 10, 'application/pdf')], 'azala'],
    'image too big' => [['azala' => UploadedFile::fake()->image('handia.jpg')->size(3000)], 'azala'],
]);

test('store rejects a duplicated isbn', function () {
    Liburua::factory()->create(['isbn' => '9788475680000']);

    $this->actingAs(User::factory()->admin()->create())
        ->post(route('liburuak.store'), liburuDatuak())
        ->assertSessionHasErrors('isbn');
});

test('admin updates a book keeping its own isbn and its cover', function () {
    $liburua = Liburua::factory()->create(['isbn' => '9788475680000', 'azala' => 'liburuak/zaharra.jpg']);
    Storage::disk('public')->put('liburuak/zaharra.jpg', 'x');

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('liburuak.update', $liburua), liburuDatuak(['izenburua' => 'Izenburu berria']))
        ->assertSessionHasNoErrors()
        ->assertRedirect(route('liburuak.index'));

    expect($liburua->fresh())
        ->izenburua->toBe('Izenburu berria')
        ->azala->toBe('liburuak/zaharra.jpg');
});

test('updating the cover deletes the old image from disk', function () {
    $liburua = Liburua::factory()->create(['azala' => 'liburuak/zaharra.jpg']);
    Storage::disk('public')->put('liburuak/zaharra.jpg', 'x');

    $this->actingAs(User::factory()->admin()->create())
        ->put(route('liburuak.update', $liburua), liburuDatuak([
            'isbn' => $liburua->isbn,
            'azala' => UploadedFile::fake()->image('berria.png'),
        ]))
        ->assertSessionHasNoErrors();

    $liburua->refresh();

    Storage::disk('public')->assertMissing('liburuak/zaharra.jpg');
    Storage::disk('public')->assertExists($liburua->azala);
});

test('admin deletes a book and its cover', function () {
    $liburua = Liburua::factory()->create(['azala' => 'liburuak/azala.jpg']);
    Storage::disk('public')->put('liburuak/azala.jpg', 'x');

    $this->actingAs(User::factory()->admin()->create())
        ->delete(route('liburuak.destroy', $liburua))
        ->assertRedirect(route('liburuak.index'));

    $this->assertModelMissing($liburua);
    Storage::disk('public')->assertMissing('liburuak/azala.jpg');
});

test('a genre with books cannot be deleted', function () {
    $liburua = Liburua::factory()->create();

    expect(fn () => $liburua->generoa->delete())->toThrow(QueryException::class);
});

test('deleting an author keeps their books without author', function () {
    $liburua = Liburua::factory()->create();

    $liburua->egilea->delete();

    expect($liburua->fresh())->not->toBeNull()
        ->egilea_id->toBeNull();

    $this->actingAs(User::factory()->create())
        ->get(route('liburuak.show', $liburua))
        ->assertOk()
        ->assertSee('Ezezaguna');
});
