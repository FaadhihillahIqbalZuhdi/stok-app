<form id="formStock" action="{{ route('out.store') }}" method="POST">
    @csrf
    <input type="hidden" name="user_id" value="{{ $user->id }}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Left Side -->
        <div>
            <h2 class="text-xl font-semibold mb-6">Stock Keluar</h2>
            <!-- User Info -->
            <div class="mb-6">
                <h3 class="text-base font-semibold mb-3">Informasi User</h3>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">User Name</label>
                    <input type="text"
                        value="{{ $user->name }}"
                        class="w-full border text-sm rounded-lg px-3 py-2 bg-gray-100" readonly>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Date</label>
                    <input type="date" name="usage_date" value="{{ old('usage_date') }}"
                        class="w-full border text-sm rounded-lg px-3 py-2" required>
                </div>
            </div>

            <!-- Transaksi -->
            <div>
                <h3 class="text-base font-semibold mb-3">Tipe Transaksi</h3>
                <div class="space-y-3">
                    <label class="transaction-option cursor-pointer border border-gray-300 rounded-lg px-4 py-2 flex gap-3">
                        <input type="radio" name="type" value="production" checked>
                        <div>
                            <div class="font-medium">Production</div>
                            <div class="text-xs text-gray-500">Stock keluar berdasarkan menu terjual</div>
                        </div>
                    </label>
                    <label class="transaction-option cursor-pointer border border-gray-300 rounded-lg px-4 py-2 flex gap-3">
                        <input type="radio" name="type" value="adjustment">
                        <div>
                            <div class="font-medium">Adjustment</div>
                            <div class="text-xs text-gray-500">Input material keluar manual</div>
                        </div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Right Side -->
        <div>
            <div id="productionSection">
                <h3 class="text-base font-semibold mb-3">Menu Terjual</h3>
                <div class="border rounded-lg p-4 max-h-[600px] overflow-y-auto">
                    @foreach(['espresso based','milk based','fresh drink','manual brew','snack','food'] as $category)
                        <div class="mb-5">
                            <h4 class="font-medium text-sm mb-2 capitalize">{{ $category }}</h4>
                            <div class="space-y-2">
                                @foreach($menus as $menu)
                                    @if(strtolower($menu->category)==$category)
                                        <div class="flex justify-between items-center">
                                            <span class="p-2 text-sm">{{ $menu->menu_name }}</span>
                                            <input type="number" name="menus[{{ $menu->id }}]" min="0" value="0"
                                                class="w-20 border rounded px-2 py-1 text-sm">
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div id="adjustmentSection" class="hidden">
                <h3 class="text-base font-semibold mb-3">Stock Keluar Manual</h3>
                <div class="border rounded-lg p-4 max-h-[600px] overflow-y-auto">
                    @foreach($materials as $material)
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-sm">{{ $material->material_name }}</span>
                            <input type="number" name="adjustment[{{ $material->id }}]" min="0" value="0"
                                class="w-20 border rounded px-2 py-1 text-sm">
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <div class="flex justify-end mt-6">
        <button type="submit"
            class="bg-black text-white px-4 py-2 rounded-lg text-sm">
            Simpan
        </button>
    </div>
</form>