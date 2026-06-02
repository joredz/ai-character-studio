<div>

    <h1 class="text-2xl font-bold mb-6">
        Create Story
    </h1>

    <form wire:submit="save">

        <input
            wire:model="title"
            placeholder="Title"
            class="w-full border rounded p-2 mb-4">

        <textarea
            wire:model="summary"
            placeholder="Story Idea"
            rows="6"
            class="w-full border rounded p-2 mb-4"></textarea>

        <input
            wire:model="genre"
            placeholder="Genre"
            class="w-full border rounded p-2 mb-4">

        <button
            class="px-4 py-2 bg-black text-white rounded">
            Create Story
        </button>

    </form>

</div>