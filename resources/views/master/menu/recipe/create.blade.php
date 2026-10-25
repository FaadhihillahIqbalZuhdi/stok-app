<div class="max-h-[80vh] overflow-y-auto pr-2">
    <div class="mb-6">
        <p class="text-base font-semibold text-gray-500">
            {{ $menu->name }}
        </p>
    </div>

    <!-- FORM -->
    <form id="formRecipe"action="{{ route('recipe.store', $menu->id) }}"method="POST">
        @csrf
        <div id="RecipeWrapper" class="space-y-2">
            <div class="recipeItem grid grid-cols-12 gap-4 items-end">
                <!-- MATERIAL -->
                <div class="col-span-8">
                    <select name="materials[0][material_id]" class="w-full border rounded-lg px-4 py-3 text-xm bg-white" required>
                        <option value="">Pilih Material</option>
                        @foreach ($materials as $material)
                            <option value="{{ $material->id }}">
                                {{ $material->material_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <!-- QUANTITY -->
                <div class="col-span-3">
                    <input type="number" step="0.01" min="0.01" name="materials[0][quantity]"
                        class="w-full border rounded-lg px-4 py-3 text-xm" placeholder="Qty" required>
                </div>
                
                <!-- DELETE BUTTON -->
                <div class="col-span-1">
                    <button 
                        type="button"
                        class="btnRemoveRecipe w-full text-red-500 px-2 py-3 rounded-lg">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- BUTTON -->
        <div class="flex my-4">
            <button id="btnAddRecipe" class="px-2 py-1 rounded-lg border text-sm bg-gray-200 hover:bg-gray-800 hover:text-white">
                <i class="fa-solid fa-plus"></i>
            </button>
        </div>

        <div class="flex justify-end">
            <button class="bg-black text-white px-4 py-2 rounded-lg text-sm">
                Simpan
            </button>
        </div>

    </form>
</div>