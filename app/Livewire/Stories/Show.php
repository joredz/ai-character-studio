<?php

namespace App\Livewire\Stories;

use App\Models\Character;
use App\Models\Story;
use Livewire\Component;

class Show extends Component
{
    public Story $story;

    public ?int $selectedCharacter = null;

    public function mount(
        Story $story
    ) {
        $this->story = $story;
    }

    public function attachCharacter()
    {
        if (!$this->selectedCharacter) {
            return;
        }

        $this->story
            ->characters()
            ->syncWithoutDetaching([
                $this->selectedCharacter
            ]);

        $this->story->refresh();
    }

    public function render()
    {
        return view(
            'livewire.stories.show',
            [
                'characters' => auth()
                    ->user()
                    ->characters()
                    ->get(),
            ]
        )->layout('layouts.app');
    }
}
