<h2 class="text-xl font-semibold mb-4">Detail Stock Keluar</h2>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 ml-4">
    <div>
        <div class="mb-6">
            <h3 class="text-base font-semibold mb-3">Informasi</h3>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">User Name</label>
                <input type="text" value="{{ ucfirst($usage->user->name) }}"
                    class="w-full text-sm border rounded px-3 py-2 bg-gray-100" readonly>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Type</label>
                <input type="text" value="{{ ucfirst($usage->type) }}"
                    class="w-full text-sm border rounded px-3 py-2 bg-gray-100" readonly>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Date</label>
                <input type="text" value="{{ \Carbon\Carbon::parse($usage->usage_date)->format('d/m/Y') }}"
                    class="w-full text-sm border rounded px-3 py-2 bg-gray-100" readonly>
            </div>
        </div>
    </div>

    <!-- Right Side -->
    <div>
        @if($usage->type == 'production')
            <h3 class="text-base font-semibold mb-2">Menu Terjual</h3>
            <div class="border rounded-lg p-4 max-h-[500px] overflow-y-auto mb-3">
                @foreach($menuGroups as $category => $menus)
                    @if($menus->isNotEmpty())
                        <div class="mb-2">
                            <h4 class="font-medium text-sm mb-2">{{ $category }}</h4>
                            @foreach($menus as $item)
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm">{{ $item->menu->menu_name }}</span>
                                    <span class="text-sm border rounded px-3 py-1 min-w-[90px] text-right">{{ $item->quantity }} menu</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                @endforeach
            </div>
        @endif
        <h3 class="text-base font-semibold mb-2">
            {{ $usage->type == 'production' ? 'Bahan Digunakan' : 'Bahan Terbuang' }}
        </h3>
        <div class="border rounded-lg p-4 max-h-[650px] overflow-y-auto">
            @forelse($usage->material as $item)
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm">{{ $item->material->material_name }}</span>
                    <span class="border rounded px-3 py-1 min-w-[100px] text-right text-sm">
                        {{ $item->qty_out }} {{ $item->material->unit->symbol }}
                    </span>
                </div>
            @empty
                <p class="text-center text-gray-500">Tidak ada material.</p>
            @endforelse
        </div>
    </div>
</div>