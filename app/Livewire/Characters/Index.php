<?php

namespace App\Livewire\Characters;

use App\Models\Character;
use App\Services\Character\CharacterImporter;
use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.characters.index', [
            'characters' => auth()
                ->user()
                ->characters()
                ->latest()
                ->get()
        ])->layout('layouts.app');
    }

    public function import(
        Character $character,
        CharacterImporter $importer
    ) {
        $importer->import($character);
    }
}
