<div>

    <h1 class="text-3xl font-bold mb-6">
        {{ $story->title }}
    </h1>

    <div class="mb-6">

        <select
            wire:model="selectedCharacter"
            class="border rounded p-2">

            <option value="">
                Select Character
            </option>

            @foreach($characters as $character)

            <option
                value="{{ $character->id }}">
                {{ $character->name }}
            </option>

            @endforeach

        </select>

        <button
            wire:click="attachCharacter"
            class="ml-2 px-4 py-2 bg-black text-white rounded">
            Add Character
        </button>

    </div>

    <div class="grid grid-cols-4 gap-4">

        @foreach($story->characters as $character)

        <div class="border rounded p-4">

            @if($character->reference_image)

            <img
                src="{{ Storage::url(
                            $character->reference_image
                        ) }}"
                class="rounded">

            @endif

            <h2 class="mt-2 font-semibold">
                {{ $character->name }}
            </h2>

        </div>

        @endforeach

    </div>

    <div class="mt-8">

        <div class="flex justify-between items-center mb-4">

            <h2 class="text-2xl font-bold">
                Episodes
            </h2>

            <a
                href="{{ route('episodes.create', $story) }}"
                class="px-4 py-2 bg-black text-white rounded">
                Create Episode
            </a>

        </div>

        @forelse($story->episodes as $episode)

        <div class="border rounded p-4 mb-3">

            <div class="flex justify-between">

                <div>

                    <h3 class="font-semibold">
                        Episode {{ $episode->episode_number }}
                    </h3>

                    <p>
                        {{ $episode->title }}
                    </p>

                </div>

                <a
                    href="{{ route('episodes.show', $episode) }}"
                    class="text-blue-600">
                    View
                </a>

            </div>

        </div>

        @empty

        <div class="border rounded p-4">

            No episodes yet.

        </div>

        @endforelse

    </div>

</div>