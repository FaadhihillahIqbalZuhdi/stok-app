<h2 class="text-xl font-semibold mb-4">Edit Kategori</h2>

<form id="formMaster" action="{{ route('unit.update', $unit->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block text-sm mb-1">Nama Unit</label>
        <input type="text" name="name" value="{{ $unit->name }}"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black transition" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm mb-1">Simbol Unit</label>
        <input type="text" name="symbol" value="{{ $unit->symbol }}"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black transition" required>
    </div>

    <!-- Button -->
    <div class="flex justify-end gap-2">
        <button type="submit"
            class="px-4 py-2 bg-black text-white rounded round-lg text-sm">
            Simpan
        </button>
    </div>
</form>