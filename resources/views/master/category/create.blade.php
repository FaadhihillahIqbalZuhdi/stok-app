<form id="formMaster" action="{{ route('category.store') }}" method="POST">
    @csrf

    <div class="my-4">
        <label class="block text-base font-medium mb-1">Nama Kategori</label>
        <input type="text" name="name" placeholder="Masukkan nama barang" 
                class="w-full text-xs border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black">
    </div>
    <div class="mb-4">
        <label class="block text-base font-medium mb-1">Persentase Penyimpanan</label>
        <input type="number" step="0.01" name="holding_percentage" placeholder="Masukkan persentase penyimpanan barang"
                class="w-full text-xs border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black">
    </div>
    
    <div class="flex justify-end">
        <button class="bg-black text-white px-4 py-2 rounded round-lg text-sm">
            Simpan
        </button>
    </div>
</form>