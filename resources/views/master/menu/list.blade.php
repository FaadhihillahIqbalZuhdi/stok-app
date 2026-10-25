<div class="flex-1">
    <!-- Search -->
    <div class="mb-4">
        <form action="{{ route('master.menu', 'menu') }}" method="GET" class="flex items-center justify-between">
            <div class="flex items-center gap-2 w-1/3">
                <div class="relative flex-1">
                    <select name="category" onchange="this.form.submit()"
                        class="w-full appearance-none px-4 py-2 pr-10 rounded-lg text-sm border focus:outline-none focus:ring-2 focus:ring-black">

                        <option value="">Semua Kategori</option>
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" {{ request('category') == $key ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>

                    <div class="absolute inset-y-0 right-3 flex items-center pointer-events-none">
                        <i class="fa-solid fa-chevron-down text-gray-500 text-xs"></i>
                    </div>
                </div>

                <!-- Reset Filter -->
                @if(request('category'))
                    <a href="{{ route('master.menu', ['menu', 'search' => request('search')]) }}"
                        class="px-6 py-2 bg-[#2b4031] text-white text-sm font-medium rounded-lg whitespace-nowrap ">
                        Reset
                    </a>
                @endif

            </div>

            <!-- KANAN -->
            <div class="w-2/5">
                <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search menu"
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
                Data menu tidak ditemukan.
            </div>
        @else
            @foreach ($data as $item)
            <div class="list-card bg-white p-4 rounded-xl shadow flex items-center justify-between
                {{ $loop->index >= 10 ? 'hidden' : '' }}">
                <a href="{{ route('recipe.show', $item->id) }}"
                    class="flex items-center flex-1">

                    <div class="flex items-center gap-4 flex-1">
                        <div class="w-12 h-12 bg-gray-200 rounded-lg flex items-center justify-center">
                            @if($item->category == 'espresso_based')
                                <i class="fa-solid fa-whiskey-glass"></i>
                            @elseif ($item->category == 'milk_based')
                                <i class="fa-solid fa-utensils text-gray-500 text-lg"></i>
                            @elseif ($item->category == 'fresh drink')
                                <i class="fa-solid fa-utensils text-gray-500 text-lg"></i>
                            @elseif ($item->category == 'manual brew')
                                <i class="fa-solid fa-mug-hot text-lg"></i>
                            @elseif ($item->category == 'snack')
                                <i class="fa-solid fa-utensils text-gray-500 text-lg"></i>
                            @else
                                <i class="fa-solid fa-utensils text-gray-500 text-lg"></i>
                            @endif
                        </div>

                        <div>
                            <h3 class="font-semibold text-[#2b4031]">{{ $item->menu_name }}</h3>
                            <p class="text-sm text-gray-500">Harga Menu : Rp {{ number_format($item->selling_price ?? 0, 0, ',', '.') }}</p>
                        </div>
                    </div>
                    <div class="text-right text-sm text-gray-500">
                        <p>Kategori · {{ ucfirst($item->category) }}</p>
                    </div>

                </a>

                <!-- Delete Button -->
                <div class="ml-3">
                    <button 
                        class="btnDeleteMenu p-2 hover:bg-gray-100 rounded"
                        data-url="{{ route('menu.destroy', $item->id) }}">
                        
                        <i class="fa-solid fa-trash text-red-400"></i>
                    </button>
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