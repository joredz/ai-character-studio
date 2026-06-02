<div>

    <div class="flex items-center justify-between mb-6">

        <h1 class="text-2xl font-bold">
            Characters
        </h1>

        <a
            href="{{ route('characters.create') }}"
            class="px-4 py-2 bg-black text-white rounded-lg hover:bg-gray-800">
            Generate Character
        </a>

    </div>

    @if($characters->count())

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        @foreach($characters as $character)

        <div class="border rounded-lg overflow-hidden bg-white shadow-sm">

            @if(!empty($character->expressions))

            <img
                src="{{ Storage::url($character->expressions[0]) }}"
                class="w-full h-64 object-cover">

            @else

            <div class="w-full h-64 bg-gray-100 flex items-center justify-center">
                No Image
            </div>

            @endif

            <div class="p-4">

                <h2 class="font-semibold text-lg">
                    {{ $character->name }}
                </h2>

                <p class="text-sm text-gray-500">
                    {{ ucfirst($character->status) }}
                </p>

                <div class="mt-4 flex gap-3">

                    <a
                        href="{{ route('characters.show', $character) }}"
                        class="text-blue-600 hover:underline">
                        View
                    </a>

                    @if($character->status !== 'completed')

                    <button
                        wire:click="import({{ $character->id }})"
                        class="text-green-600 hover:underline">
                        Import
                    </button>

                    @endif

                </div>

            </div>

        </div>

        @endforeach

    </div>

    @else

    <div class="border rounded-lg p-10 text-center">

        <h2 class="text-lg font-semibold">
            No Characters Yet
        </h2>

        <p class="text-gray-500 mt-2">
            Click Generate Character to create your first character.
        </p>

    </div>

    @endif

</div>