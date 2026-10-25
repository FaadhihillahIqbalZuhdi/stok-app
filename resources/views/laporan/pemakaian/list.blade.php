<div class="flex-1 p-4">
    <div class="mb-4">
        <form action="{{ route('laporan.menu', 'pemakaian') }}" method="GET" class="flex items-center justify-between">
            <div class="flex items-center gap-2 w-1/3">
                <div class="relative flex-1">
                    <select name="usage" onchange="this.form.submit()"
                        class="w-full appearance-none px-4 py-2 pr-10 rounded-lg text-sm border focus:outline-none focus:ring-2 focus:ring-black">

                        <option value="">Pilih Tipe Penggunaan</option>
                        @foreach($usages as $item)
                            <option value="{{ $item->type }}" {{ request('usage') == $item->type ? 'selected' : '' }}>
                                {{ $item->type }}
                            </option>
                        @endforeach
                    </select>

                    <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-chevron-down text-gray-500 text-xs"></i>
                    </div>
                </div>

                <!-- Reset Filter -->
                @if(request('usage'))
                    <a href="{{ route('laporan.menu', ['pemakaian', 'search' => request('search')]) }}"
                        class="px-6 py-2 bg-[#2b4031] text-white text-sm font-medium rounded-lg whitespace-nowrap ">
                        Reset
                    </a>
                @endif

            </div>

            <!-- KANAN -->
            <div class="w-2/5">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search tanggal penggunaan atau user"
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
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">No</th>
                    <th class="px-2 py-3 text-[#2b4031] text-sm text-center">Tanggal</th>
                    <th class="px-6 py-3 text-[#2b4031] text-sm text-center">User</th>
                    <th class="py-3 text-sm text-[#2b4031] text-center">Tipe Penggunaan</th>
                    <th class="px-2 py-3 text-[#2b4031] text-sm text-center">Menu Terjual</th>
                    <th class="px-4 py-3 text-[#2b4031] text-sm text-center">Bahan Keluar</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse ($data as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 text-center">{{ $loop->iteration }}</td>
                        <td class="px-2 py-4 text-center">
                            <a href="#" class="btnDetailLaporan" data-url="{{ route('pemakaian.show', $item->id) }}">
                                {{ \Carbon\Carbon::parse($item->usage_date)->format('d/m/Y') }}
                            </a>
                        </td>
                        <td class="px-6 py-4 text-center">
                            {{ ucwords($item->user->name ?? '-') }}
                        </td>
                        <td class="py-4 text-center">
                            {{ ucwords($item->type) }}
                        </td>
                        <td class="py-2 text-center">
                            {{ $item->menu->sum('quantity') ?? 0 }} menu
                        </td>
                        <td class="px-4 py-4 text-center">
                            {{ $item->material->sum('qty_out') ?? 0 }} gr
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"
                            class="px-6 py-6 text-center text-gray-500">
                            Data laporan penggunaan tidak ditemukan.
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