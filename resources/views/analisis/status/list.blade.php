<div class="flex-1 p-4">
    <!-- Search -->
    <div class="flex items-center gap-2 mb-4">
        <form action="{{ route('analisis.menu', 'status') }}" method="GET" class="flex w-full gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search nama bahan"
                class="flex-1 px-4 py-2 text-sm rounded-lg border focus:outline-none focus:ring-2 focus:ring-black">

            <button type="submit" class="px-4 py-2 border rounded-lg text-sm">Search</button>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">No</th>
                    <th class="px-4 py-3 text-[#2b4031] text-sm text-center">Nama Bahan</th>
                    <th class="px-4 py-3 text-[#2b4031] text-sm text-center">Stok Sekarang</th>
                    <th class="px-4 py-3 text-[#2b4031] text-sm text-center">Safety Stok</th>
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">Reorder</th>
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">Status</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse ($data as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-2 py-4 text-center">{{ $loop->iteration }}</td>
                        <td class="px-3 py-4 text-center">
                            {{ ucwords($item->material->material_name ?? '-') }}
                        </td>
                        <td class="px-4 py-4 text-center">
                            {{ rtrim(rtrim(number_format($item->material->current_stock, 2, '.', ''), '0'), '.') }} {{ $item->material->unit->symbol ?? '-' }}
                        </td>
                        <td class=" py-4 text-center">
                            {{ rtrim(rtrim(number_format($item->safety_stock, 2, '.', ''), '0'), '.') }} {{ $item->material->unit->symbol ?? '-' }}
                        </td>
                        <td class="px-4 py-4 text-center">
                            {{ rtrim(rtrim(number_format($item->reorder_point, 2, '.', ''), '0'), '.') }} {{ $item->material->unit->symbol ?? '-' }}
                        </td>
                        <td class="px-4 py-4 text-center">
                            @if($item->material->current_stock > $item->reorder_point)
                                <span class="inline-flex items-center w-3 h-3 rounded-full bg-green-500"></span>
                            @elseif(
                                $item->material->current_stock > $item->safety_stock && 
                                $item->material->current_stock <= $item->reorder_point
                            )
                                <span class="inline-flex items-center w-3 h-3 rounded-full bg-yellow-500"></span>
                            @else
                                <span class="inline-flex items-center w-3 h-3 rounded-full bg-red-500"></span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"
                            class="px-6 py-6 text-center text-gray-500">
                            Silahkan melakukan perhitungan EOQ terlebih dahulu.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($data->hasPages())
        <div class="flex justify-center py-6">
            <div class="flex border border-gray-400 rounded overflow-hidden">

                {{-- Previous --}}
                @if($data->onFirstPage())
                    <span class="p-2 text-xs text-gray-400 border-r">&lt;&lt;</span>
                @else
                    <a href="{{ $data->previousPageUrl() }}"
                    class="p-2 text-xs hover:bg-gray-100 border-r">
                        &lt;&lt;
                    </a>
                @endif

                {{-- Maksimal 3 halaman --}}
                @php
                    $start = max(1, $data->currentPage() - 1);
                    $end = min($data->lastPage(), $start + 2);

                    if ($end - $start < 2) {
                        $start = max(1, $end - 2);
                    }
                @endphp

                @for($i = $start; $i <= $end; $i++)
                    <a href="{{ $data->url($i) }}"
                    class="px-4 py-2 text-xs border-r
                    {{ $i == $data->currentPage()
                        ? 'bg-black text-white'
                        : 'hover:bg-gray-300' }}">
                        {{ $i }}
                    </a>
                @endfor

                {{-- Next --}}
                @if($data->hasMorePages())
                    <a href="{{ $data->nextPageUrl() }}"
                    class="p-2 text-xs hover:bg-gray-100">
                        &gt;&gt;
                    </a>
                @else
                    <span class="p-2 text-xs text-gray-400">
                        &gt;&gt;
                    </span>
                @endif

            </div>
        </div>
    @endif
</div>