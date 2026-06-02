<div class="max-w-3xl">

    <h1 class="text-2xl font-bold mb-6">
        Create Character
    </h1>

    <form wire:submit="generate">

        <div class="mb-4">
            <label>Name</label>

            <input
                type="text"
                wire:model="name"
                class="w-full border rounded">
        </div>

        <div class="mb-4">
            <label>Prompt</label>

            <textarea
                wire:model="appearance_prompt"
                rows="8"
                class="w-full border rounded"></textarea>
        </div>

        <button
            type="submit"
            class="px-4 py-2 bg-black text-white rounded">
            Generate Character
        </button>

    </form>

</div>