<form id="formMaster" action="{{ route('unit.store') }}" method="POST">
    @csrf

    <div class="my-4">
        <label class="block text-base font-medium mb-1">Nama Unit</label>
        <input type="text" name="name" placeholder="Masukkan nama barang" 
                class="w-full text-xs border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black">
    </div>
    <div class="my-4">
        <label class="block text-base font-medium mb-1">Simbol Unit</label>
        <input type="text" name="symbol" placeholder="Masukkan simbol unit/singkatan" 
                class="w-full text-xs border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-black">
    </div>
    
    <div class="flex justify-end">
        <button class="bg-black text-white px-4 py-2 rounded round-lg text-sm">
            Simpan
        </button>
    </div>
</form>