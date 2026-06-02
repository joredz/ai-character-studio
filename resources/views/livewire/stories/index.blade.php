<div>

    <div class="flex items-center justify-between mb-6">

        <h1 class="text-2xl font-bold">
            Stories
        </h1>

        <a
            href="{{ route('stories.create') }}"
            class="px-4 py-2 bg-black text-white rounded">
            Create Story
        </a>

    </div>

    @if($stories->isEmpty())

    <div class="border rounded-lg p-10 text-center">

        <h2 class="text-lg font-semibold">
            No Stories Yet
        </h2>

        <p class="text-gray-500 mt-2">
            Create your first story.
        </p>

    </div>

    @else

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @foreach($stories as $story)

        <div class="border rounded-lg p-4">

            <h2 class="font-semibold text-lg">
                {{ $story->title }}
            </h2>

            <p class="text-gray-500 mt-2">
                {{ $story->genre }}
            </p>

            <p class="mt-3 line-clamp-3">
                {{ $story->summary }}
            </p>

            <div class="mt-4 flex justify-between">

                <span class="text-sm text-gray-500">
                    {{ $story->episodes_count }} Episodes
                </span>

                <a
                    href="{{ route('stories.show', $story) }}"
                    class="text-blue-600">
                    View
                </a>

            </div>

        </div>

        @endforeach

    </div>

    @endif

</div>