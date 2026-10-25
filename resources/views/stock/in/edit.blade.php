<form id="formStock" action="{{ route('in.update', $stockIn->id) }}" method="POST"> 
    @csrf
    @method('PUT')

    <input type="hidden" name="user_id" value="{{ $user->id }}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Left Side -->
        <div>
            <h2 class="text-xl font-semibold mb-4">Edit Stock Masuk</h2>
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
                    <input type="date" name="transaction_date"
                        value="{{ old('transaction_date', $stockIn->transaction_date) }}"
                        class="w-full border text-sm rounded-lg px-3 py-2" required>
                </div>
            </div>

            <!-- Notes -->
            <div>
                <h3 class="text-base font-semibold mb-3">Catatan</h3>
                <textarea name="note" rows="4" placeholder="Masukkan catatan (tidak wajib diisi)"
                    class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black">{{ old('note', $stockIn->note) }}</textarea>
            </div>
        </div>

        <!-- Right Side -->
         <div>
            <div>
                <h3 class="text-base font-semibold mb-3">Jumlah Stok Masuk</h3>
                <div class="border rounded-lg p-4 max-h-[600px] overflow-y-auto">
                     @foreach($materials as $material)
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-sm">{{ $material->material_name }}</span>
                            <input type="number" min="0" name="adjustment[{{ $material->id }}]"
                                value="{{ old('adjustment.'.$material->id, $qty[$material->id] ?? 0) }}"
                                class="w-20 border rounded px-2 py-1 text-sm">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="bg-black text-white px-4 py-2 rounded-lg text-sm">
            Simpan
        </button>
    </div>

</form>