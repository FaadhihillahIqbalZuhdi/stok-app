<form id="formMaster" action="{{ route('material.store') }}" method="POST">
    @csrf

    <div class="my-4">
        <label class="block text-base font-medium mb-1">Nama Bahan</label>
        <input type="text" name="material_name" placeholder="Masukkan nama bahan" 
            class="w-full text-sm border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Kategori</label>
        <div class="relative">
            <select name="category_id"
                class="w-full appearance-none text-sm border rounded-lg px-3 py-2 pr-10 bg-white focus:outline-none focus:ring-2 focus:ring-black" required>
                <option value="">Pilih Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ ucwords($category->name) }}</option>
                @endforeach
            </select>
            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-chevron-down text-gray-500 text-xs"></i>
            </div>
        </div>
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Unit Bahan</label>
        <div class="relative">
            <select name="unit_id"
                class="w-full appearance-none text-sm border rounded-lg px-3 py-2 pr-10 bg-white focus:outline-none focus:ring-2 focus:ring-black" required>
                <option value="">Pilih Unit</option>
                @foreach($units as $unit)
                    <option value="{{ $unit->id }}">{{ ucwords($unit->name) }}</option>
                @endforeach
            </select>
            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-chevron-down text-gray-500 text-xs"></i>
            </div>
        </div>
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Harga Bahan <span class="text-red-500 text-xs text-right">*kg</span></label>
        <input type="number" name="purchase_price" step="0.01" min="0" placeholder="Masukkan harga bahan per Kg" 
            class="w-full text-sm border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Lama Pengiriman</label>
        <input type="number" name="lead_time" min="0" placeholder="Masukkan lama pengiriman (hari)" 
            class="w-full text-sm border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Biaya Pengiriman</label>
        <input type="number" name="ordering_cost" step="0.01" min="0" placeholder="Masukkan biaya untuk pembelian (ex: transportasi, dll)" 
            class="w-full text-sm border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Deskripsi</label>
        <textarea name="description" rows="4" placeholder="Masukkan deskripsi bahan (tidak wajib diisi)" 
            class="w-full text-sm border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black">
        </textarea>
    </div>
    
    <div class="flex justify-end">
        <button class="bg-black text-white px-4 py-2 rounded round-lg text-sm">
            Simpan
        </button>
    </div>
</form>