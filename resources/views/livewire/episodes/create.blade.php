<div>

    <h1 class="text-2xl font-bold mb-6">
        Create Episode
    </h1>

    <form wire:submit="save">

        <input
            wire:model="title"
            placeholder="Episode Title"
            class="w-full border rounded p-2 mb-4">

        <textarea
            wire:model="script"
            rows="15"
            placeholder="Episode Script"
            class="w-full border rounded p-2 mb-4"></textarea>

        <button
            class="px-4 py-2 bg-black text-white rounded">
            Create Episode
        </button>

    </form>

</div>