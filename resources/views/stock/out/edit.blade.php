<form id="formStock" action="{{ route('out.update', $usage->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="user_id" value="{{ $user->id }}">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

        <!-- Left Side -->
        <div>
            <h2 class="text-xl font-semibold mb-6">Edit Stock Keluar</h2>
            <div class="mb-6">
                <h3 class="text-base font-semibold mb-3">Informasi User</h3>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">User Name</label>
                    <input type="text" value="{{ $user->name }}"
                        class="w-full border text-sm rounded-lg px-3 py-2 bg-gray-100" readonly>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Date</label>
                    <input type="date" name="usage_date" value="{{ old('usage_date',$usage->usage_date) }}"
                        class="w-full border text-sm rounded-lg px-3 py-2"
                        required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-1">Tipe</label>
                    <input type="text" value="{{ $usage->type }}"
                        class="w-full border text-sm rounded-lg px-3 py-2 bg-gray-100" readonly>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium mb-2">Description</label>
                <textarea name="description" rows="4"
                    class="w-full border rounded-lg px-3 py-2">{{ old('description',$usage->description) }}</textarea>
            </div>
        </div>

        <!-- Right Side -->
        <div>
            @if($usage->type=='production')
                <h3 class="text-base font-semibold mb-3">Menu Terjual</h3>
                <div class="border rounded-lg p-4 max-h-[600px] overflow-y-auto">
                    @foreach(['espresso based','milk based','fresh drink','manual brew','snack','food'] as $category)
                        <div class="mb-5">
                            <h4 class="font-medium text-sm mb-2 capitalize">{{ $category }}</h4>
                            <div class="space-y-2">
                                @foreach($menus as $menu)
                                    @if(strtolower($menu->category)==$category)
                                        <div class="flex justify-between items-center">
                                            <span class="text-sm">{{ $menu->menu_name }}</span>
                                            <input type="number" min="0" name="menus[{{ $menu->id }}]" 
                                                value="{{ old('menus.'.$menu->id,$menuQty[$menu->id] ?? 0) }}"
                                                class="w-20 border rounded px-2 py-1 text-sm">
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($usage->type=='adjustment')
                <h3 class="text-base font-semibold mb-3">Stock Keluar Manual</h3>
                <div class="border rounded-lg p-4 max-h-[600px] overflow-y-auto">
                    @foreach($materials as $material)
                        <div class="flex justify-between items-center mb-3">
                            <span class="text-sm">
                                {{ $material->material_name }}
                            </span>
                            <input type="number" min="0" name="adjustment[{{ $material->id }}]"
                                value="{{ old('adjustment.'.$material->id,$materialQty[$material->id] ?? 0) }}"
                                class="w-20 border rounded px-2 py-1 text-sm">
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <div class="flex justify-end">
        <button type="submit" class="bg-black text-white px-4 py-2 rounded-lg text-sm">
            Simpan
        </button>
    </div>
</form>