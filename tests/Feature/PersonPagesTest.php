<?php

use App\Models\Person;
use Livewire\Livewire;

use function Pest\Laravel\get;

it('displays the home page with people', function () {
    Person::factory()->create(['name' => 'Alice', 'emoji' => '🦄']);

    test()->withSession(['onboarding_seen' => true])
        ->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Alice')
        ->assertSee('🦄');
});

it('redirects to onboarding when no people exist and onboarding not seen', function () {
    get(route('home'))
        ->assertRedirect(route('onboarding'));
});

it('displays empty state on home page when no people exist but onboarding seen', function () {
    test()->withSession(['onboarding_seen' => true])
        ->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Nessuna persona ancora');
});

it('displays the person detail page', function () {
    $person = Person::factory()->create([
        'name' => 'Bob',
        'emoji' => '🎈',
        'birth_date' => '1990-05-15',
    ]);

    get(route('person.show', $person))
        ->assertSuccessful()
        ->assertSee('Bob')
        ->assertSee('🎈');
});

it('displays the create person page', function () {
    get(route('person.create'))
        ->assertSuccessful()
        ->assertSee('Aggiungi una');
});

it('can create a new person', function () {
    Livewire::test('pages::person.create')
        ->set('name', 'Charlie')
        ->set('birth_date', '1995-03-20')
        ->set('emoji', '🐸')
        ->call('save')
        ->assertRedirect(route('people.index'));

    expect(Person::where('name', 'Charlie')->exists())->toBeTrue();
});

it('validates required fields when creating a person', function () {
    Livewire::test('pages::person.create')
        ->set('name', '')
        ->set('birth_date', '')
        ->call('save')
        ->assertHasErrors(['name', 'birth_date']);
});

it('validates birth date is before today', function () {
    Livewire::test('pages::person.create')
        ->set('name', 'Future Person')
        ->set('birth_date', now()->addDay()->format('Y-m-d'))
        ->set('emoji', '🎂')
        ->call('save')
        ->assertHasErrors(['birth_date']);
});

it('can delete a person from the detail page', function () {
    $person = Person::factory()->create(['name' => 'ToDelete']);

    Livewire::test('pages::person.show', ['person' => $person])
        ->call('handleDialogButton', 1)
        ->assertRedirect(route('home'));

    expect(Person::where('name', 'ToDelete')->exists())->toBeFalse();
});

it('does not delete when cancel is pressed', function () {
    $person = Person::factory()->create(['name' => 'KeepMe']);

    Livewire::test('pages::person.show', ['person' => $person])
        ->call('handleDialogButton', 0);

    expect(Person::where('name', 'KeepMe')->exists())->toBeTrue();
});

it('can edit a person name and birth date', function () {
    $person = Person::factory()->create([
        'name' => 'OldName',
        'birth_date' => '1990-01-01',
    ]);

    Livewire::test('pages::person.show', ['person' => $person])
        ->call('startEditing')
        ->assertSet('editing', true)
        ->assertSet('editName', 'OldName')
        ->set('editName', 'NewName')
        ->set('editBirthDate', '1995-06-15')
        ->call('saveEdit')
        ->assertSet('editing', false);

    $person->refresh();
    expect($person->name)->toBe('NewName');
    expect($person->birth_date->format('Y-m-d'))->toBe('1995-06-15');
});

it('validates edit fields', function () {
    $person = Person::factory()->create();

    Livewire::test('pages::person.show', ['person' => $person])
        ->call('startEditing')
        ->set('editName', '')
        ->set('editBirthDate', '')
        ->call('saveEdit')
        ->assertHasErrors(['editName', 'editBirthDate']);
});

it('can cancel editing', function () {
    $person = Person::factory()->create(['name' => 'Original']);

    Livewire::test('pages::person.show', ['person' => $person])
        ->call('startEditing')
        ->set('editName', 'Changed')
        ->call('cancelEdit')
        ->assertSet('editing', false);

    expect($person->fresh()->name)->toBe('Original');
});

it('displays the people list page', function () {
    Person::factory()->create(['name' => 'Marco', 'emoji' => '☕']);

    get(route('people.index'))
        ->assertSuccessful()
        ->assertSee('Marco')
        ->assertSee('☕');
});

it('can reorder people', function () {
    $a = Person::factory()->create(['sort_order' => 0]);
    $b = Person::factory()->create(['sort_order' => 1]);

    Livewire::test('pages::people.index')
        ->call('reorder', $b->id, $a->id);

    expect($b->fresh()->sort_order)->toBe(0);
    expect($a->fresh()->sort_order)->toBe(1);
});

it('displays the milestones page', function () {
    Person::factory()->create(['birth_date' => '1990-01-01']);

    get(route('milestones.index'))
        ->assertSuccessful()
        ->assertSee('Numeri');
});

it('displays the onboarding page', function () {
    get(route('onboarding'))
        ->assertSuccessful()
        ->assertSee('unbirthday');
});

it('onboarding start sets session and redirects to create', function () {
    Livewire::test('pages::onboarding')
        ->call('start')
        ->assertRedirect(route('person.create'));

    expect(session('onboarding_seen'))->toBeTrue();
});

it('displays the share page', function () {
    $person = Person::factory()->create(['birth_date' => '1990-01-01']);

    get(route('person.share', $person))
        ->assertSuccessful()
        ->assertSee('Scegli lo');
});

it('can switch share card style', function () {
    $person = Person::factory()->create(['birth_date' => '1990-01-01']);

    Livewire::test('pages::person.share', ['person' => $person])
        ->assertSet('style', 'poster')
        ->call('setStyle', 'story')
        ->assertSet('style', 'story')
        ->call('setStyle', 'ticket')
        ->assertSet('style', 'ticket');
});

it('displays the settings page', function () {
    get(route('settings'))
        ->assertSuccessful()
        ->assertSee('preferenze');
});

it('can change locale from settings', function () {
    Livewire::test('pages::settings')
        ->call('setLocale', 'en')
        ->assertSet('locale', 'en');

    expect(session('locale'))->toBe('en');
});

it('can toggle notifications in settings', function () {
    Livewire::test('pages::settings')
        ->call('toggleNotifications')
        ->assertSet('notifications', false);
});
