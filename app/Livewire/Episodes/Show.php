<?php

namespace App\Livewire\Episodes;

use App\Models\Episode;
use App\Services\Scene\SceneGenerator;
use App\Services\Scene\SceneImporter;
use Livewire\Component;

class Show extends Component
{
    public Episode $episode;

    public function mount(
        Episode $episode
    ) {
        $this->episode = $episode;
    }

    public function generateScenes()
    {
        $this->episode->scenes()->delete();

        $paragraphs = collect(
            preg_split(
                '/\r\n\r\n|\n\n/',
                $this->episode->script
            )
        )->filter();

        foreach ($paragraphs as $index => $paragraph) {

            $this->episode->scenes()->create([
                'scene_number' => $index + 1,
                'description' => trim($paragraph),
            ]);
        }

        $this->episode->refresh();
    }

    public function buildPrompts()
    {
        foreach (
            $this->episode->scenes
            as $scene
        ) {

            $scene->update([

                'image_prompt' =>

                'anime cinematic scene, ' .

                    $scene->description .

                    ', masterpiece, best quality,

                dramatic lighting,

                highly detailed',

            ]);
        }

        $this->episode->refresh();
    }

    public function generateImages(
        SceneGenerator $generator
    ) {
        foreach (
            $this->episode->scenes
            as $scene
        ) {

            $response =
                $generator->generate(
                    $scene
                );

            $scene->update([
                'prompt_id' =>
                $response['prompt_id'],
                'status' =>
                'generating',
            ]);
        }

        $this->episode->refresh();
    }

    public function syncScenes(
        SceneImporter $importer
    ) {
        foreach (
            $this->episode->scenes
            as $scene
        ) {

            if (
                $scene->status === 'generating'
            ) {
                $importer->import(
                    $scene
                );
            }
        }

        $this->episode->refresh();
    }

    public function render()
    {
        return view(
            'livewire.episodes.show'
        )->layout('layouts.app');
    }
}
