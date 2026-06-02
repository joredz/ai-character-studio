<?php

namespace App\Services\Character;

use App\Models\Character;
use App\Services\ComfyUI\ComfyClient;

class CharacterGenerator
{
    public function __construct(
        protected ComfyClient $comfy
    ) {}

    public function generate(Character $character)
    {
        $workflow = json_decode(
            file_get_contents(
                storage_path(
                    'app/workflows/character_sheet_flux.json'
                )
            ),
            true
        );


        $this->replacePrompt(
            $workflow,
            $character->appearance_prompt
        );

        $response = $this->comfy->queue($workflow);

        $character->update([
            'prompt_id' => $response['prompt_id'],
            'status' => 'generating',
        ]);


        return $response;
    }

    protected function replacePrompt(
        array &$workflow,
        string $prompt
    ): void {

        if (isset($workflow['157'])) {

            $workflow['157']['inputs']['text']
                = $prompt;
        }
    }
}
