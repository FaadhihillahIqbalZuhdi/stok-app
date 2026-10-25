<h2 class="text-xl text-[#2b4031] font-semibold mb-4">Edit Kategori</h2>

<form id="formMaster" action="{{ route('category.update', $category->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block text-sm mb-1">Nama Kategori</label>
        <input type="text" name="name" value="{{ $category->name }}"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black transition" required>
    </div>
    <div class="mb-4">
        <label class="block text-sm mb-1">Persentase Penyimpanan</label>
        <input type="number" step="0.01" name="holding_percentage" value="{{ $category->holding_percentage }}"
            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-black transition" required>
    </div>

    <!-- Button -->
    <div class="flex justify-end gap-2">
        <button type="submit"
            class="px-4 py-2 bg-[#2b4031] text-white rounded round-lg text-sm">
            Simpan
        </button>
    </div>
</form>