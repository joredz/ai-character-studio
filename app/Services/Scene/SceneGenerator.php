<?php

namespace App\Services\Scene;

use App\Models\Scene;
use App\Services\ComfyUI\ComfyClient;

class SceneGenerator
{
    public function __construct(
        protected ComfyClient $comfy
    ) {}

    public function generate(Scene $scene)
    {
        $workflow = json_decode(
            file_get_contents(
                storage_path(
                    'app/workflows/scene_flux.json'
                )
            ),
            true
        );

        $prompt = $scene->image_prompt
            ?: $scene->description;

        if (isset($workflow['157'])) {
            $workflow['157']['inputs']['text']
                = $prompt;
        }

        return $this->comfy->queue(
            $workflow
        );
    }
}
