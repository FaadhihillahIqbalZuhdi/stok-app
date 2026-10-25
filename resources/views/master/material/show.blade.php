<h2 class="text-xl font-semibold mb-4">Detail Material</h2>

<div class="space-y-3 text-sm flex-1">        
    <table class="w-full text-left border-collapse">
        <tbody class="text-sm">
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Kode Bahan</td>
                <td class="py-2 px-2">:</td>
                <td class="py-2">{{ $material->material_code ?? '-' }}</td>
            </tr>
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Nama Bahan</td>
                <td class="py-2 px-2">:</td>
                <td class="py-2">{{ $material->material_name ?? '-' }}</td>
            </tr>
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Kategori Bahan</td>
                <td class="py-2 px-2">:</td>
                <td class="py-2">{{ $material->category->name ?? '-' }}</td>
            </tr>
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Harga Bahan</td>
                <td class="py-2 px-2">:</td>
                <td class="py-2">Rp {{ number_format($material->purchase_price ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Stock Bahan</td>
                <td class="py-2 px-2">:</td>
                <td class="py-2">{{ rtrim(rtrim(number_format($material->current_stock, 2, '.', ''), '0'), '.') }} {{ $material->unit->symbol ?? '-' }}</td>
            </tr>
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Lama Waktu Pengiriman</td>
                <td class="py-2 px-2">:</td>
                <td class="py-2">{{ $material->lead_time }} hari</td>
            </tr>
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Biaya Pengiriman</td>
                <td class="py-2 px-2">:</td>
                <td class="py-2">Rp {{ number_format($material->ordering_cost ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Biaya Penyimpanan</td>
                <td class="py-2 px-2">:</td>
                <td class="py-2">Rp {{ number_format($material->holding_cost ?? 0, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
    <div class="mt-6">
        <h3 class="text-sm font-semibold mb-2">Deskripsi</h3>
        <div class="border border-gray-500 rounded-lg bg-white p-4 min-h-[120px]">
            @if(!empty($material->description))
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $material->description }}</p>
            @else
                <p class="text-sm italic text-gray-700">Tidak ada deskripsi.</p>
            @endif
        </div>
    </div>
</div>