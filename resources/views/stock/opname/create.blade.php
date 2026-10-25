<form id="formStock" action="{{ route('opname.store') }}" method="POST">
    @csrf
    <input type="hidden" name="user_id" value="{{ $user->id }}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Left Side -->
        <div>
            <h2 class="text-xl font-semibold mb-4">Stock Opname</h2>
            <!-- User Info -->
            <div class="mb-6">
                <h3 class="text-base font-semibold mb-3">Informasi User</h3>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">User Name</label>
                    <input type="text"
                        value="{{ $user->name }}"
                        class="w-full border text-sm rounded-lg px-3 py-2 bg-gray-100" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Date</label>
                    <input type="date" name="opname_date" value="{{ old('opname_date') }}"
                        class="w-full border text-sm rounded-lg px-3 py-2" required>
                </div>
            </div>
        </div>

        <!-- Right Side -->
        <div>
            <h3 class="text-base font-semibold mb-3 mt-10">Informasi Stock</h3>
            <label class="block text-sm font-medium mb-2">Nama Bahan</label>
            <div class="relative mb-4">
                <select name="material_id"
                    class="w-full appearance-none border border-gray-300 rounded-lg px-3 py-2 pr-10 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-black focus:border-black"
                    required>
                    <option value="">Pilih Bahan</option>
                    @foreach($materials as $material)
                        <option value="{{ $material->id }}">
                            {{ ucwords($material->material_name) }}
                        </option>
                    @endforeach
                </select>
                <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                    <i class="fa-solid fa-chevron-down text-gray-500 text-xs"></i>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Stock Gudang</label>
                <input type="number" name="actual_stock" step="0.01" min="0" placeholder="Jumlah stock bahan di gudang" 
                    class="w-full border text-xs rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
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