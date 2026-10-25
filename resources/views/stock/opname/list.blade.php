<div class="flex-1 p-4">
    <div class="mb-4">
        <form action="{{ route('stock.menu', 'opname') }}" method="GET" class="flex items-center justify-between">
            <div class="flex items-center gap-2 w-1/3">
                <div class="relative flex-1">
                    <select name="material" onchange="this.form.submit()"
                        class="w-full appearance-none px-4 py-2 pr-10 rounded-lg text-sm border focus:outline-none focus:ring-2 focus:ring-black">

                        <option value="">Pilih Nama Bahan</option>
                        @foreach($materials as $item)
                            <option value="{{ $item->id }}" {{ request('material') == $item->id ? 'selected' : '' }}>
                                {{ $item->material_name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-chevron-down text-gray-500 text-xs"></i>
                    </div>
                </div>

                <!-- Reset Filter -->
                @if(request('material'))
                    <a href="{{ route('stock.menu', ['opname', 'search' => request('search')]) }}"
                        class="px-6 py-2 bg-[#2b4031] text-white text-sm font-medium rounded-lg whitespace-nowrap ">
                        Reset
                    </a>
                @endif
            </div>

            <!-- KANAN -->
            <div class="w-2/5">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search nama bahan atau tanggal"
                        class="w-full px-4 py-2 pr-12 text-sm rounded-lg border focus:outline-none focus:ring-2 focus:ring-black">

                    <button type="submit" class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-500 hover:text-black">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-xl shadow">
        <table class="w-full text-sm text-left">
            <thead class="bg-gray-100 border-b">
                <tr>
                    <th class="px-4 py-3 text-[#2b4031] text-sm text-center">No</th>
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">Tanggal</th>
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">User</th>
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">Nama Bahan</th>
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">Stok Sistem</th>
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">Stok Fisik</th>
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">Selisih</th>
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">Status</th>
                    <th class="px-1 py-3"></th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse ($data as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4 text-center">{{ $loop->iteration }}</td>
                        <td class="px-6 py-4 text-center">
                            <a href="#"
                                class="btnDetailStock" data-url="{{ route('opname.show', $item->id) }}">
                                {{ \Carbon\Carbon::parse($item->opname_date)->format('d/m/Y') }}
                            </a>
                        </td>

                        <td class="px-6 py-4 text-center">
                            {{ Str::title($item->user->name) }}
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{ $item->material->material_name ?? '-' }}
                        </td>
                        <td class="px-3 py-4 text-center">
                            {{ rtrim(rtrim(number_format($item->system_stock, 2, '.', ''), '0'), '.') }} {{ $item->material->unit->symbol }}
                        </td>
                        <td class="px-3 py-4 text-center">
                            {{ rtrim(rtrim(number_format($item->actual_stock, 2, '.', ''), '0'), '.') }} {{ $item->material->unit->symbol }}
                        </td>
                        <td class="px-3 py-4 text-center">
                            {{ rtrim(rtrim(number_format(abs($item->difference), 2, '.', ''), '0'), '.') }} {{ $item->material->unit->symbol }}
                        </td>
                        <td class="px-3 py-4 text-center">
                            @if($item->note === 'Sesuai')
                                <span class="inline-flex items-center w-3 h-3 rounded-full bg-green-500"></span>
                            @elseif($item->note === 'Tidak Sesuai')
                                <span class="inline-flex items-center w-3 h-3 rounded-full bg-red-500"></span>
                            @else
                                -
                            @endif
                        </td>

                        <td class="px-2 py-4 text-right">
                            <div class="relative inline-block">
                                <button
                                    class="btnMenu p-2 hover:bg-gray-100 rounded">
                                    <i class="fa-solid fa-ellipsis-vertical"></i>
                                </button>

                                <div
                                    class="dropdownMenu hidden absolute text-left right-0 mt-2 w-32 bg-white border rounded-lg shadow z-10">
                                    <a href="#"
                                        class="block px-4 py-2 hover:bg-gray-100 btnEditStock"
                                        data-url="{{ route('opname.edit', $item->id) }}">
                                        Edit
                                    </a>

                                    <a href="#"
                                        class="block px-4 py-2 text-red-500 hover:bg-gray-100 btnDeleteStock"
                                        data-url="{{ route('opname.destroy', $item->id) }}">
                                        Hapus
                                    </a>
                                </div>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9"
                            class="px-6 py-6 text-center text-gray-500">
                            Data stock opname tidak ditemukan.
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