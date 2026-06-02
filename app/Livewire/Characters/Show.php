<?php

namespace App\Livewire\Characters;

use App\Models\Character;
use App\Services\Character\CharacterGenerator;
use App\Services\Character\CharacterImporter;
use Livewire\Component;

class Show extends Component
{
    public Character $character;

    public function mount(Character $character)
    {
        abort_unless(
            $character->user_id === auth()->id(),
            403
        );

        $this->character = $character;
    }

    public function regenerate(
        CharacterGenerator $generator
    ) {
        $this->character->update([
            'status' => 'generating',
            'reference_image' => null,
            'expressions' => [],
        ]);

        $generator->generate(
            $this->character
        );

        $this->character->refresh();
    }

    public function sync(
        CharacterImporter $importer
    ) {
        if (
            $this->character->status !== 'generating'
        ) {
            return;
        }

        $importer->import(
            $this->character
        );

        $this->character->refresh();
    }

    public function render()
    {
        return view(
            'livewire.characters.show'
        )->layout('layouts.app');
    }
}
