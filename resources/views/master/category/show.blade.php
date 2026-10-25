<h2 class="text-xl text-[#2b4031] font-semibold mb-4">Detail Kategori</h2>

<div class="space-y-3 text-sm flex-1">        
    <table class="w-full text-left border-collapse">
        <tbody class="text-sm">
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Nama Kategori</td>
                <td class="py-2 px-2">:</td>
                <td class="py-2">{{ $category->name ?? '-' }}</td>
            </tr>
            <tr class="border-b border-transparent">
                <td class="py-2 font-medium">Persentase Penyimpanan</td>
                <td class="py-2 px-2">:</td>
                <td class="py-2">{{ rtrim(rtrim(number_format($category->holding_percentage, 2, '.', ''), '0'), '.') }} %</td>
            </tr>
        </tbody>
    </table>
</div>