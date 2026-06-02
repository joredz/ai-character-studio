<?php

namespace App\Livewire\Stories;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view(
            'livewire.stories.index',
            [
                'stories' => auth()
                    ->user()
                    ->stories()
                    ->withCount('episodes')
                    ->latest()
                    ->get(),
            ]
        )->layout('layouts.app');
    }
}
