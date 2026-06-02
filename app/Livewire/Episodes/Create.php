<?php

namespace App\Livewire\Episodes;

use App\Models\Story;
use Livewire\Component;

class Create extends Component
{
    public Story $story;

    public string $title = '';

    public string $script = '';

    public function mount(
        Story $story
    ) {
        $this->story = $story;
    }

    public function save()
    {
        $episode = $this->story
            ->episodes()
            ->create([
                'episode_number' =>
                $this->story
                    ->episodes()
                    ->count() + 1,

                'title' => $this->title,

                'script' => $this->script,
            ]);

        return redirect()->route(
            'episodes.show',
            $episode
        );
    }

    public function render()
    {
        return view(
            'livewire.episodes.create'
        )->layout('layouts.app');
    }
}
