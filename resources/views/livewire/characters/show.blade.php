<div wire:poll.10s="sync">

    <div class="flex justify-between items-center mb-6">

        <div>

            <h1 class="text-3xl font-bold">
                {{ $character->name }}
            </h1>

            <div class="mt-2">

                @if($character->status === 'completed')

                <span class="text-green-600">
                    Completed
                </span>

                @elseif($character->status === 'generating')

                <span class="text-yellow-600">
                    Generating...
                </span>

                @else

                <span>
                    Draft
                </span>

                @endif

            </div>

        </div>

        <button
            wire:click="regenerate"
            wire:loading.attr="disabled"
            class="px-4 py-2 bg-black text-white rounded">
            Regenerate
        </button>

    </div>

    <div class="mb-6">

        <h2 class="font-semibold mb-2">
            Prompt
        </h2>

        <p>
            {{ $character->appearance_prompt }}
        </p>

    </div>

    @if(!empty($character->expressions))

    <div class="grid grid-cols-4 gap-4">

        @foreach($character->expressions as $image)

        <img
            src="{{ Storage::url($image) }}"
            class="rounded shadow">

        @endforeach

    </div>

    @endif

</div>