<div class="flex-1">
    <div class="mb-4">
        <form action="{{ route('master.menu', 'material') }}" method="GET" class="flex items-center justify-between">
            <div class="flex items-center gap-2 w-1/3">
                <div class="relative flex-1">
                    <select name="category" onchange="this.form.submit()"
                        class="w-full appearance-none px-4 py-2 pr-10 rounded-lg text-sm border focus:outline-none focus:ring-2 focus:ring-black">

                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-chevron-down text-gray-500 text-xs"></i>
                    </div>
                </div>

                <!-- Reset Filter -->
                @if(request('category'))
                    <a href="{{ route('master.menu', ['material', 'search' => request('search')]) }}"
                        class="px-6 py-2 bg-[#2b4031] text-white text-sm font-medium rounded-lg whitespace-nowrap ">
                        Reset
                    </a>
                @endif

            </div>

            <!-- KANAN -->
            <div class="w-2/5">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search material..."
                        class="w-full px-4 py-2 pr-12 text-sm rounded-lg border focus:outline-none focus:ring-2 focus:ring-black">

                    <button type="submit" class="absolute inset-y-0 right-0 flex items-center px-4 text-gray-500 hover:text-black">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- List -->
    <div class="space-y-2">
        @if ($data->isEmpty())
            <div class="bg-white p-4 rounded-xl shadow text-center text-gray-500">
                Data material tidak ditemukan.
            </div>
        @else
            @foreach ($data as $item)
            <div class="list-card bg-white p-4 rounded-xl shadow flex items-center justify-between
                {{ $loop->index >= 10 ? 'hidden' : '' }}">
                <a href="#"
                    class="flex justify-between flex-1 btnDetailMaster"
                    data-url="{{ route('material.show', $item->id) }}">

                    <div class="ml-4">
                        <h3 class="font-semibold text-[#2b4031]">{{ $item->material_name }}</h3>
                        <p class="text-sm text-gray-500">
                            Rp {{ number_format($item->purchase_price ?? 0, 0, ',', '.') }} per Kg
                        </p>
                    </div>

                    <div class="text-right text-sm text-gray-500">
                        <p>Kategori · {{ $item->category->name }}</p>
                        <p>Stok : {{ rtrim(rtrim(number_format($item->current_stock, 2, '.', ''), '0'), '.') }} {{ $item->unit->name }}</p>
                    </div>
                </a>

                <!-- DROPDOWN -->
                <div class="relative ml-2">
                    <button class="btnMenu p-2 hover:bg-gray-100 rounded">
                        <i class="fa-solid fa-ellipsis-vertical"></i>
                    </button>

                    <div class="dropdownMenu hidden absolute right-0 mt-2 w-32 bg-white border rounded-lg shadow">
                        <a href="#"
                        class="block px-4 py-2 hover:bg-gray-100 btnEditMaster"
                        data-url="{{ route('material.edit', $item->id) }}">
                        Edit
                        </a>

                        <a href="#"
                        class="block px-4 py-2 text-red-500 hover:bg-gray-100 btnDeleteMaster"
                        data-url="{{ route('material.destroy', $item->id) }}">
                        Hapus
                        </a>
                    </div>
                </div>
            </div>
            @endforeach

            @if(count($data) > 10)
            <div class="text-center py-4">
                <button id="viewAllButton" onclick="showAll()" class="px-6 py-2 bg-[#2b4031] text-sm text-white rounded-lg">
                    Show All
                </button>
                <button id="hideButton" onclick="hideExtra()" class="hidden px-6 py-2 bg-[#2b4031] text-sm text-white rounded-lg">
                    Hide List
                </button>
            </div>
            @endif
        @endif
    </div>
</div>