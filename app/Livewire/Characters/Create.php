<?php

namespace App\Livewire\Characters;

use App\Models\Character;
use App\Services\Character\CharacterGenerator;
use Livewire\Component;

class Create extends Component
{
    public string $name = '';

    public string $appearance_prompt = '';

    public function generate(
        CharacterGenerator $generator
    ) {
        $character = auth()->user()
            ->characters()
            ->create([
                'name' => $this->name,
                'appearance_prompt' => $this->appearance_prompt,
                'status' => 'draft',
            ]);

        $generator->generate($character);

        session()->flash(
            'success',
            'Character generation started.'
        );

        return redirect()
            ->route('characters.index');
    }

    public function render()
    {
        return view(
            'livewire.characters.create'
        )->layout('layouts.app');
    }
}
