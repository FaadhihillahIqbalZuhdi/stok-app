<form id="formStock" action="{{ route('opname.update', $stockOpname->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="user_id" value="{{ $user->id }}">
    <input type="hidden" name="material_id" value="{{ $stockOpname->material_id }}">

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Left Side -->
        <div>
            <h2 class="text-xl font-semibold mb-3">Edit Stock Opname</h2>
            <div class="mb-6">
                <h3 class="text-base font-semibold mb-3">Informasi User</h3>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">User Name</label>
                    <input type="text" value="{{ $user->name }}"
                        class="w-full border text-sm rounded-lg px-3 py-2 bg-gray-100" readonly>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Date</label>
                    <input type="date" name="opname_date"
                        value="{{ old('opname_date', $stockOpname->opname_date) }}"
                        class="w-full border text-sm rounded-lg px-3 py-2" required>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Bahan</label>
                    <input type="text"
                        value="{{ ucwords($stockOpname->material->material_name) }}"
                        class="w-full border text-sm rounded-lg px-3 py-2 bg-gray-100" readonly>
                </div>
            </div>
        </div>

        <!-- Right Side -->
        <div>
            <h3 class="text-base font-semibold mb-3 mt-10">Informasi Stock</h3>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Stock Sistem</label>
                <input type="number" value="{{ $stockOpname->system_stock }}"
                    class="w-full border text-sm rounded-lg px-3 py-2 bg-gray-100" readonly>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Stock Gudang</label>
                <input type="number" name="actual_stock" step="0.01" min="0"
                    value="{{ old('actual_stock', $stockOpname->actual_stock) }}"
                    class="w-full border text-sm rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
            </div>
        </div>
    </div>

    <div class="flex justify-end mt-6">
        <button type="submit"
            class="bg-black text-white px-4 py-2 rounded-lg text-sm">
            Simpan
        </button>
    </div>
</form>