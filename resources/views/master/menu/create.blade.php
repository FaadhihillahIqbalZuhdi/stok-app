<form id="formMaster" action="{{ route('menu.store') }}" method="POST">
    @csrf

    <div class="my-4">
        <label class="block text-base font-medium mb-1">Nama Menu</label>
        <input type="text" name="menu_name" placeholder="Masukkan nama menu" 
                class="w-full text-sm border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black" required>
    </div>
    <div class="mb-4">
        <label class="block text-base font-medium mb-1">Kategori Menu</label>
        <div class="relative">
            <select name="category"
                class="w-full appearance-none text-sm border rounded-lg px-3 py-2 pr-10 bg-white
                    focus:outline-none focus:ring-2 focus:ring-black transition duration-200" required>
                
                <option value="espresso based">Espresso Based</option>
                <option value="milk based">Milk Based</option>
                <option value="fresh drink">Fresh Drink</option>
                <option value="manual brew">Manual Brew</option>
                <option value="snack">Snack</option>
                <option value="food">Food</option>
            </select>

            <!-- Icon Dropdown -->
            <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                <i class="fa-solid fa-chevron-down text-gray-500 text-xs"></i>
            </div>
        </div>
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Harga Menu</label>
        <input type="number" name="selling_price" step="0.01" min="0" placeholder="Masukkan harga menu" 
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