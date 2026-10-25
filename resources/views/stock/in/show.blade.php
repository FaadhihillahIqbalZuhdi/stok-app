<h2 class="text-xl font-semibold mb-4">Detail Stock Masuk</h2>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 ml-4">

    <!-- Left Side -->
    <div>
        <div class="mb-6">
            <h3 class="text-base font-semibold mb-3">Informasi</h3>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">User Name</label>
                <input type="text"
                    value="{{ ucfirst($stockIn->user->name) }}"
                    class="w-full text-sm border rounded px-3 py-2 bg-gray-100"
                    readonly>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Transaction Code</label>
                <input type="text"
                    value="{{ $stockIn->transaction_code }}"
                    class="w-full text-sm border rounded px-3 py-2 bg-gray-100"
                    readonly>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium mb-1">Transaction Date</label>
                <input type="text"
                    value="{{ \Carbon\Carbon::parse($stockIn->transaction_date)->format('d/m/Y') }}"
                    class="w-full text-sm border rounded px-3 py-2 bg-gray-100"
                    readonly>
            </div>

            @if($stockIn->note)
                <div>
                    <label class="block text-sm font-medium mb-1">Catatan</label>
                    <textarea
                        class="w-full text-sm border rounded px-3 py-2 bg-gray-100"
                        rows="3"
                        readonly>{{ $stockIn->note }}</textarea>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Side -->
    <div>
        <h3 class="text-base font-semibold mb-3">Bahan Masuk</h3>

        <div class="border rounded-lg p-4 max-h-[650px] overflow-y-auto">
            @forelse($stockIn->detail as $item)
                <div class="flex justify-between items-center mb-2">
                    <p class="text-sm font-medium">
                        {{ $item->material->material_name }}
                    </p>

                    <span class="text-sm font-medium border rounded px-3 py-1 min-w-[100px] text-right">
                        {{ $item->quantity }}
                        {{ $item->material->unit->symbol }}
                    </span>
                </div>
            @empty
                <p class="text-sm text-gray-500 text-center">
                    Tidak ada material.
                </p>
            @endforelse
        </div>
    </div>

</div>