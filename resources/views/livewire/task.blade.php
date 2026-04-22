<div class="max-w-xl mx-auto mt-10">

    <h1 class="text-2xl font-bold mb-4">LaraTask Ulya Panwasusana_241226004 🔥</h1>

    {{-- SEARCH --}}
    <input type="text"
        wire:model.live="search"
        placeholder="Cari tugas..."
        class="border p-2 w-full mb-3">

    {{-- INPUT --}}
    <input type="text"
        wire:model="title"
        wire:keydown.enter.prevent="addTask"
        placeholder="Tambah tugas..."
        class="border p-2 w-full mb-2">

    @error('title')
    <p class="text-red-500">{{ $message }}</p>
    @enderror

    <button wire:click="addTask"
        class="bg-blue-500 text-white px-4 py-2 mb-4">
        Tambah
    </button>

    {{-- LIST --}}
    @forelse($tasks as $task)
    <div class="flex justify-between border p-2 mb-2">

        <span
            wire:click="toggle({{ $task->id }})"
            class="cursor-pointer {{ $task->is_completed ? 'line-through text-gray-400' : '' }}">
            {{ $task->title }}
        </span>

        <button wire:click="delete({{ $task->id }})"
            class="text-red-500">
            Hapus
        </button>

    </div>
    @empty
    <p class="text-gray-500">Tidak ada tugas</p>
    @endforelse

</div>