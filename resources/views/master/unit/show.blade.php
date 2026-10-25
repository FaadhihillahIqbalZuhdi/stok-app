<h2 class="text-xl font-semibold mb-4">Detail Kategori</h2>

<div class="space-y-3 text-sm flex-1">        
    <table class="w-full text-left border-collapse">
        <tbody class="text-sm">
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Nama Unit</td>
                <td class="py-2 ">:</td>
                <td class="py-2">{{ $unit->name ?? '-' }}</td>
            </tr>
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Simbol Unit</td>
                <td class="py-2 ">:</td>
                <td class="py-2">{{ $unit->symbol ?? '-' }}</td>
            </tr>
        </tbody>
    </table>
</div>