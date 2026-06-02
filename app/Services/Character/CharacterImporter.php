<?php

namespace App\Services\Character;

use App\Models\Character;
use App\Services\ComfyUI\ComfyClient;
use Illuminate\Support\Facades\Storage;

class CharacterImporter
{
    public function __construct(
        protected ComfyClient $comfy
    ) {}

    public function import(
        Character $character
    ): void {

        if (!$character->prompt_id) {
            return;
        }

        $history = $this->comfy->history(
            $character->prompt_id
        );

        $run = $history[$character->prompt_id] ?? null;

        if (!$run) {
            return;
        }

        if (
            !data_get(
                $run,
                'status.completed'
            )
        ) {
            return;
        }

        $outputs = data_get(
            $run,
            'outputs',
            []
        );

        $saved = [];

        foreach ($outputs as $output) {

            foreach (
                ($output['images'] ?? [])
                as $image
            ) {

                $contents =
                    $this->comfy->image(
                        $image['filename'],
                        $image['subfolder'] ?? '',
                        $image['type'] ?? 'output'
                    );

                $path =
                    'characters/'
                    . $character->id
                    . '/'
                    . $image['filename'];

                Storage::disk('public')
                    ->put(
                        $path,
                        $contents
                    );

                $saved[] = $path;
            }
        }

        $character->update([
            'reference_image' =>
            $saved[0] ?? null,

            'expressions' => $saved,

            'status' => 'completed',
        ]);
    }
}
