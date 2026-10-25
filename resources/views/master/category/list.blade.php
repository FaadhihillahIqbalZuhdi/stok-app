<div class="flex-1">
    <!-- Search -->
    <div class="flex items-center gap-2 mb-4">
        <form action="{{ route('master.menu', 'category') }}" method="GET" class="flex w-full gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search kategori"
                class="flex-1 px-4 py-2 rounded-lg border focus:outline-none focus:ring-2 focus:ring-black">

            <button type="submit" class="px-4 py-2 border rounded-lg text-sm">Search</button>
        </form>
    </div>

    <!-- List -->
    <div class="space-y-3">
        @if ($data->isEmpty())
            <div class="bg-white p-4 rounded-xl shadow text-center text-gray-500">
                Data kategori tidak ditemukan.
            </div>
        @else
            @foreach ($data as $item)
            <div class="bg-white p-4 rounded-xl shadow flex items-center justify-between">
                <a href="#" class="flex justify-between flex-1 btnDetailMaster"
                    data-url="{{ route('category.show', $item->id) }}">

                    <div class="ml-4">
                        <h3 class="font-semibold text-[#2b4031]">{{ $item->name }}</h3>
                        <p class="text-xs text-gray-500">
                            Nama Kategori
                        </p>
                    </div>

                    <div class="text-right text-sm text-[#2b4031]">
                        <p class="mt-3">
                            Penyimpanan · {{ rtrim(rtrim(number_format($item->holding_percentage, 2, '.', ''), '0'), '.') }} %
                        </p>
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
                        data-url="{{ route('category.edit', $item->id) }}">
                        Edit
                        </a>

                        <a href="#"
                        class="block px-4 py-2 text-red-500 hover:bg-gray-100 btnDeleteMaster"
                        data-url="{{ route('category.destroy', $item->id) }}">
                        Hapus
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        @endif
    </div>
</div>