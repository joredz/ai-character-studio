<?php

namespace App\Services\Scene;

use App\Models\Scene;
use App\Services\ComfyUI\ComfyClient;
use Illuminate\Support\Facades\Storage;

class SceneImporter
{
    public function __construct(
        protected ComfyClient $comfy
    ) {}

    public function import(Scene $scene): void
    {
        if (!$scene->prompt_id) {
            return;
        }

        $history = $this->comfy->history(
            $scene->prompt_id
        );

        $run = $history[$scene->prompt_id] ?? null;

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
                    'scenes/'
                    . $scene->id
                    . '/'
                    . $image['filename'];

                Storage::disk('public')
                    ->put(
                        $path,
                        $contents
                    );

                $scene->update([
                    'image_path' => $path,
                    'status' => 'completed',
                ]);

                return;
            }
        }
    }
}
