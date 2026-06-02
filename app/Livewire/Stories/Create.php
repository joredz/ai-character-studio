<?php

namespace App\Livewire\Stories;

use Livewire\Component;

class Create extends Component
{
    public string $title = '';

    public string $summary = '';

    public string $genre = '';

    public function save()
    {
        $story = auth()
            ->user()
            ->stories()
            ->create([
                'title' => $this->title,
                'summary' => $this->summary,
                'genre' => $this->genre,
            ]);

        return redirect()->route(
            'stories.show',
            $story
        );
    }

    public function render()
    {
        return view(
            'livewire.stories.create'
        )->layout('layouts.app');
    }
}
