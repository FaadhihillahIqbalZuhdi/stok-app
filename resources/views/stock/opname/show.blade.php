<h2 class="text-xl font-semibold mb-4">Detail Stock Opname</h2>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 ml-4">
    <div>
        <div class="mb-6">
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">User Name</label>
                <input type="text" value="{{ ucfirst($opname->user->name) }}"
                    class="w-full text-sm border rounded px-3 py-2 bg-gray-100" readonly>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Tanggal</label>
                <input type="text" value="{{ \Carbon\Carbon::parse($opname->opname_date)->format('d/m/Y') }}"
                    class="w-full text-sm border rounded px-3 py-2 bg-gray-100" readonly>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Nama Bahan</label>
                <input type="text" value="{{ ucfirst($opname->material->material_name) }}"
                    class="w-full text-sm border rounded px-3 py-2 bg-gray-100" readonly>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Stok Sistem</label>
                <input type="text" value="{{ $opname->system_stock }} {{ $opname->material->unit->symbol }}"
                    class="w-full text-sm border rounded px-3 py-2 bg-gray-100" readonly>
            </div>
        </div>
    </div>

    <!-- Right Side -->
    <div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Stok Fisik</label>
            <input type="text" value="{{ $opname->actual_stock }} {{ $opname->material->unit->symbol }}"
                class="w-full text-sm border rounded px-3 py-2 bg-gray-100" readonly>
        </div>
        <div class="mb-4">
            <label class="block text-sm font-medium mb-1">Selisih</label>
            <input type="text" value="{{ $opname->difference }} {{ $opname->material->unit->symbol }}"
                class="w-full text-sm border rounded px-3 py-2 bg-gray-100" readonly>
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Catatan</label>
            <input type="text" value="{{ $opname->note }}"
                class="w-full text-sm border rounded px-3 py-2 bg-gray-100" readonly>
        </div>
    </div>
</div>