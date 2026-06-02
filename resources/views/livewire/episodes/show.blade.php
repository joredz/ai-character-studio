<div wire:poll.10s="syncScenes">

    <div class="flex justify-between items-center mb-6">

        <h1 class="text-3xl font-bold">
            {{ $episode->title }}
        </h1>

        <div class="flex gap-2">

            <button
                wire:click="generateScenes"
                class="px-4 py-2 bg-black text-white rounded">
                Generate Scenes
            </button>

            <button
                wire:click="buildPrompts"
                class="px-4 py-2 bg-gray-800 text-white rounded">
                Build Prompts
            </button>

            <button
                wire:click="generateImages"
                class="px-4 py-2 bg-blue-600 text-white rounded">
                Generate Images
            </button>

        </div>

    </div>

    <div class="mb-8 whitespace-pre-wrap">
        {{ $episode->script }}
    </div>

    <div>

        <h2 class="text-2xl font-bold mb-4">
            Scenes
        </h2>

        @forelse($episode->scenes as $scene)

        <div class="border rounded p-4 mb-4">

            <div class="flex justify-between">

                <h3 class="font-semibold">
                    Scene {{ $scene->scene_number }}
                </h3>

                <span>
                    {{ $scene->status ?? 'draft' }}
                </span>

            </div>

            <p class="mt-2">
                {{ $scene->description }}
            </p>

            @if($scene->image_prompt)

            <div class="mt-4 p-3 bg-gray-100 rounded">

                <strong>Prompt:</strong>

                <div class="mt-2 text-sm">
                    {{ $scene->image_prompt }}
                </div>

            </div>

            @endif

            @if($scene->image_path)

            <img
                src="{{ Storage::url($scene->image_path) }}"
                class="mt-4 rounded shadow max-w-md">

            @endif

        </div>

        @empty

        <div class="border rounded p-4">

            No scenes generated.

        </div>

        @endforelse

    </div>

</div>