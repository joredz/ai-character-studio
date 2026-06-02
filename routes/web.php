<?php

use App\Livewire\Episodes\Create as EpisodesCreate;
use App\Livewire\Episodes\Show as EpisodesShow;
use App\Livewire\Stories\Create;
use App\Livewire\Stories\Show;
use Illuminate\Support\Facades\Route;
use App\Models\Character;
use App\Services\Character\CharacterGenerator;
use App\Services\Character\CharacterImporter;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

require __DIR__ . '/auth.php';

Route::get('/test-character', function (
    CharacterGenerator $generator
) {
    $character = Character::firstOrFail();

    return $generator->generate($character);
});
Route::get('/test-history', function (
    \App\Services\ComfyUI\ComfyClient $comfy
) {

    return $comfy->history(
        '5417cdbf-6054-4fee-9550-5c79a263a07d'
    );
});

Route::middleware(['auth'])->group(function () {

    Route::get(
        '/characters',
        \App\Livewire\Characters\Index::class
    )->name('characters.index');

    Route::get(
        '/characters/create',
        \App\Livewire\Characters\Create::class
    )->name('characters.create');

    Route::get(
        '/characters/{character}',
        \App\Livewire\Characters\Show::class
    )->name('characters.show');

    Route::get(
        '/stories',
        \App\Livewire\Stories\Index::class
    )->name('stories.index');

    Route::get(
        '/stories/create',
        \App\Livewire\Stories\Create::class
    )->name('stories.create');

    Route::get(
        '/stories/{story}',
        \App\Livewire\Stories\Show::class
    )->name('stories.show');

    Route::get(
        '/stories/{story}/episodes/create',
        EpisodesCreate::class
    )->name('episodes.create');

    Route::get(
        '/episodes/{episode}',
        EpisodesShow::class
    )->name('episodes.show');

    Route::get('/test-import', function (
        CharacterImporter $importer
    ) {
        return $importer->import(
            Character::latest()->first()
        );
    });
});
