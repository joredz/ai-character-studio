<?php

namespace App\Services\ComfyUI;

use Illuminate\Support\Facades\Http;

class ComfyClient
{
    public function queue(array $workflow): array
    {
        return Http::post(
            config('services.comfyui.url') . '/prompt',
            [
                'prompt' => $workflow,
            ]
        )->json();
    }

    public function history(string $promptId): array
    {
        return Http::get(
            config('services.comfyui.url') . "/history/{$promptId}"
        )->json();
    }

    public function image(
        string $filename,
        string $subfolder = '',
        string $type = 'output'
    ) {
        return Http::get(
            config('services.comfyui.url') . '/view',
            [
                'filename' => $filename,
                'subfolder' => $subfolder,
                'type' => $type,
            ]
        )->body();
    }
}
